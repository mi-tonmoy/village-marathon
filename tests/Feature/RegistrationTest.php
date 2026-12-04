<?php

namespace Tests\Feature;

use App\Models\RaceCategory;
use App\Models\Registration;
use App\Services\RegistrationService;
use App\Services\SettingService;
use Database\Seeders\SettingSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    private RaceCategory $category;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SettingSeeder::class);
        $this->category = RaceCategory::factory()->create(['fee' => 500]);
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'full_name' => 'রহিম উদ্দিন',
            'phone' => '01712345678',
            'email' => 'rahim@example.com',
            'gender' => 'male',
            'dob' => '1995-05-10',
            'nid' => '1234567890',
            'address' => 'কুয়াদা বাজার, মনিরামপুর',
            'emergency_name' => 'করিম উদ্দিন',
            'emergency_phone' => '01812345678',
            'race_category_id' => $this->category->id,
            'tshirt_size' => 'L',
            'bkash_sender_number' => '01712345678',
            'bkash_trx_id' => 'TRX123456',
            'consent' => '1',
        ], $overrides);
    }

    public function test_registration_is_stored_as_pending_with_code(): void
    {
        $response = $this->post('/register', $this->payload());

        $registration = Registration::first();

        $this->assertNotNull($registration);
        $this->assertSame('pending', $registration->payment_status);
        $this->assertSame(500, $registration->amount);
        $this->assertStringStartsWith('VM', $registration->registration_code);
        $response->assertRedirect(route('register.success', $registration->registration_code));
    }

    public function test_duplicate_phone_is_rejected(): void
    {
        Registration::factory()->create(['phone' => '01712345678']);

        $this->post('/register', $this->payload(['email' => 'new@example.com', 'bkash_trx_id' => 'UNIQUE1']))
            ->assertSessionHasErrors('phone');
    }

    public function test_duplicate_trx_id_is_rejected(): void
    {
        Registration::factory()->create(['bkash_trx_id' => 'TRX123456']);

        $this->post('/register', $this->payload(['phone' => '01799998888', 'email' => 'new2@example.com']))
            ->assertSessionHasErrors('bkash_trx_id');
    }

    public function test_registration_closes_when_capacity_is_full(): void
    {
        app(SettingService::class)->set('capacity', 1);
        Registration::factory()->create(['payment_status' => 'approved']);

        $this->post('/register', $this->payload())->assertSessionHasErrors('registration');
        $this->assertSame(1, Registration::count());
    }

    public function test_registration_form_shows_closed_notice_when_full(): void
    {
        app(SettingService::class)->set('capacity', 1);
        Registration::factory()->create();

        $this->get('/register')->assertOk()->assertSee('রেজিস্ট্রেশন বন্ধ');
    }

    public function test_same_phone_can_register_in_different_year(): void
    {
        Registration::factory()->create(['event_year' => 2027, 'phone' => '01712345678']);
        Registration::factory()->create(['event_year' => 2028, 'phone' => '01712345678']);

        $this->assertSame(2, Registration::count());
        $this->assertSame(2027, Registration::where('event_year', 2027)->value('event_year'));
        $this->assertSame(2028, Registration::where('event_year', 2028)->value('event_year'));
    }

    public function test_same_phone_blocked_in_same_year(): void
    {
        Registration::factory()->create(['event_year' => 2027, 'phone' => '01712345678']);

        $this->expectException(QueryException::class);
        Registration::factory()->create(['event_year' => 2027, 'phone' => '01712345678']);
    }

    public function test_capacity_is_per_year(): void
    {
        app(SettingService::class)->set('capacity', 1);
        app(SettingService::class)->set('event_year', 2027);
        Registration::factory()->create(['event_year' => 2027, 'payment_status' => 'approved']);

        $this->assertTrue(app(RegistrationService::class)->capacity()['is_full']);

        app(SettingService::class)->set('event_year', 2028);
        $this->assertFalse(app(RegistrationService::class)->capacity()['is_full']);
    }

    public function test_re_registration_after_soft_delete_is_allowed(): void
    {
        Registration::factory()->create([
            'event_year' => 2027,
            'phone' => '01712345678',
            'email' => 'rahim@example.com',
        ])->delete();

        $this->post('/register', $this->payload())->assertRedirect();

        $this->assertSame(1, Registration::count());
        $this->assertSame('01712345678', Registration::first()->phone);
        $this->assertSame('rahim@example.com', Registration::first()->email);
    }
}
