<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\RaceCategory;
use App\Models\Registration;
use App\Models\User;
use Database\Seeders\RaceCategorySeeder;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPagesTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SettingSeeder::class);
        $this->seed(RaceCategorySeeder::class);
        $this->admin = User::factory()->create(['is_admin' => true]);
    }

    public function test_admin_registration_pages_render(): void
    {
        $registration = Registration::factory()->create();

        $this->actingAs($this->admin)->get(route('admin.registrations.index'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.registrations.show', $registration))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.registrations.edit', $registration))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.registrations.export.pdf'))->assertOk();
    }

    public function test_admin_settings_categories_and_messages_pages_render(): void
    {
        $category = RaceCategory::first();
        ContactMessage::create(['name' => 'রহিম', 'email' => 'a@b.com', 'message' => 'হ্যালো']);

        $this->actingAs($this->admin)->get(route('admin.settings.edit'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.categories.index'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.categories.create'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.categories.edit', $category))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.messages.index'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.messages.show', ContactMessage::first()))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.admins.index'))->assertOk();
    }
}
