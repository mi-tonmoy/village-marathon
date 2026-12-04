<?php

namespace Tests\Feature;

use App\Mail\BibIssuedMail;
use App\Models\Registration;
use App\Models\User;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminRegistrationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SettingSeeder::class);
        $this->admin = User::factory()->create(['is_admin' => true]);
    }

    public function test_admin_can_approve_a_registration(): void
    {
        $registration = Registration::factory()->create();

        $this->actingAs($this->admin)
            ->post(route('admin.registrations.approve', $registration))
            ->assertRedirect();

        $registration->refresh();
        $this->assertSame('approved', $registration->payment_status);
        $this->assertSame($this->admin->id, $registration->approved_by);
        $this->assertNotNull($registration->approved_at);
    }

    public function test_admin_can_reject_with_reason(): void
    {
        $registration = Registration::factory()->create();

        $this->actingAs($this->admin)
            ->post(route('admin.registrations.reject', $registration), ['rejection_reason' => 'ভুল TrxID'])
            ->assertRedirect();

        $registration->refresh();
        $this->assertSame('rejected', $registration->payment_status);
        $this->assertSame('ভুল TrxID', $registration->rejection_reason);
    }

    public function test_reject_requires_a_reason(): void
    {
        $registration = Registration::factory()->create();

        $this->actingAs($this->admin)
            ->post(route('admin.registrations.reject', $registration), [])
            ->assertSessionHasErrors('rejection_reason');
    }

    public function test_admin_can_send_bib_to_approved_registration(): void
    {
        Mail::fake();
        $registration = Registration::factory()->approved()->create();

        $this->actingAs($this->admin)
            ->post(route('admin.registrations.send-bib', $registration))
            ->assertRedirect();

        $registration->refresh();
        $this->assertMatchesRegularExpression('/^\d{5}$/', (string) $registration->bib_number);
        $this->assertNotNull($registration->bib_sent_at);
        Mail::assertSent(BibIssuedMail::class);
    }

    public function test_bib_is_not_sent_for_pending_registration(): void
    {
        Mail::fake();
        $registration = Registration::factory()->create(['payment_status' => 'pending']);

        $this->actingAs($this->admin)
            ->post(route('admin.registrations.send-bib', $registration))
            ->assertSessionHas('error');

        $this->assertNull($registration->fresh()->bib_number);
        Mail::assertNothingSent();
    }

    public function test_bib_regeneration_changes_number(): void
    {
        Mail::fake();
        $registration = Registration::factory()->approved()->create(['bib_number' => '11111']);

        $this->actingAs($this->admin)
            ->post(route('admin.registrations.regenerate-bib', $registration));

        $this->assertNotSame('11111', $registration->fresh()->bib_number);
    }

    public function test_bulk_approve(): void
    {
        $registrations = Registration::factory()->count(3)->create();

        $this->actingAs($this->admin)
            ->post(route('admin.registrations.bulk'), [
                'action' => 'approve',
                'ids' => $registrations->pluck('id')->all(),
            ])
            ->assertRedirect();

        $this->assertSame(3, Registration::where('payment_status', 'approved')->count());
    }

    public function test_csv_export_returns_streamed_download(): void
    {
        Registration::factory()->count(2)->create();

        $response = $this->actingAs($this->admin)->get(route('admin.registrations.export.csv'));

        $response->assertOk();
        $this->assertStringContainsString('text/csv', $response->headers->get('content-type'));
    }

    public function test_admin_can_soft_delete_registration(): void
    {
        $registration = Registration::factory()->create();

        $this->actingAs($this->admin)
            ->delete(route('admin.registrations.destroy', $registration))
            ->assertRedirect(route('admin.registrations.index'));

        $this->assertSoftDeleted($registration);
    }

    public function test_admin_index_filters_by_year(): void
    {
        Registration::factory()->create(['event_year' => 2027, 'phone' => '01711111111']);
        Registration::factory()->create(['event_year' => 2028, 'phone' => '01722222222']);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.registrations.index', ['year' => 2027]));

        $response->assertOk();
        $response->assertSee('০১৭১১১১১১১১');
        $response->assertDontSee('০১৭২২২২২২২২');
    }
}
