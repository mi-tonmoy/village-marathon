<?php

namespace Tests\Feature;

use App\Models\Registration;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StatusLookupTest extends TestCase
{
    use RefreshDatabase;

    public function test_lookup_returns_registration_with_bib(): void
    {
        $this->seed(SettingSeeder::class);

        $registration = Registration::factory()->approved()->create([
            'phone' => '01712345678',
            'registration_code' => 'VM27-0001',
            'bib_number' => '12345',
        ]);

        $this->post('/status', [
            'phone' => '01712345678',
        ])->assertOk()->assertSee('12345')->assertSee($registration->full_name);
    }

    public function test_lookup_unknown_phone_redirects_back_with_error(): void
    {
        $this->seed(SettingSeeder::class);
        Registration::factory()->create(['phone' => '01712345678', 'registration_code' => 'VM27-0002']);

        $this->post('/status', [
            'phone' => '01899999999',
        ])->assertSessionHas('error');
    }
}
