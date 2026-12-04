<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\SettingService;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingsTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'event_name' => 'ভিলেজ ম্যারাথন ২০২৭',
            'event_year' => '2027',
            'event_date' => '১ মার্চ, ২০২৭',
            'event_date_iso' => '2027-03-01',
            'event_venue' => 'কুয়াদা বাজার, মনিরামপুর, যশোর',
            'event_route' => 'গ্রামীণ মেঠোপথ',
            'capacity' => '250',
            'bkash_number' => '01916006886',
            'bkash_instructions' => 'সেন্ড মানি করুন',
            'contact_email' => 'contact@villagemarathon.org',
            'contact_phone' => '+৮৮০ ১৯১৬ ০০৬ ৮৮৬',
            'contact_address' => 'কুয়াদা বাজার, মনিরামপুর, যশোর',
            'registration_open' => '1',
        ], $overrides);
    }

    public function test_admin_can_update_settings(): void
    {
        $this->seed(SettingSeeder::class);
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->put(route('admin.settings.update'), $this->payload())
            ->assertRedirect(route('admin.settings.edit'));

        $settings = app(SettingService::class);
        $settings->flush();
        $this->assertSame(250, $settings->int('capacity'));
        $this->assertTrue($settings->bool('registration_open'));
    }

    public function test_registration_open_can_be_turned_off(): void
    {
        $this->seed(SettingSeeder::class);
        $admin = User::factory()->create(['is_admin' => true]);

        $payload = $this->payload();
        unset($payload['registration_open']);

        $this->actingAs($admin)->put(route('admin.settings.update'), $payload)->assertRedirect();

        $settings = app(SettingService::class);
        $settings->flush();
        $this->assertFalse($settings->bool('registration_open'));
    }
}
