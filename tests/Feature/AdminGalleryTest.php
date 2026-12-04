<?php

namespace Tests\Feature;

use App\Models\GalleryImage;
use App\Models\User;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminGalleryTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SettingSeeder::class);
        $this->admin = User::factory()->create(['is_admin' => true]);
    }

    public function test_public_gallery_shows_only_active_images(): void
    {
        Storage::fake('public');

        GalleryImage::create(['path' => 'gallery/a.jpg', 'title' => 'দৃশ্যমান ছবি', 'sort_order' => 1, 'is_active' => true]);
        GalleryImage::create(['path' => 'gallery/b.jpg', 'title' => 'লুকানো ছবি', 'sort_order' => 2, 'is_active' => false]);

        $this->get('/gallery')
            ->assertOk()
            ->assertSee('দৃশ্যমান ছবি')
            ->assertDontSee('লুকানো ছবি');
    }

    public function test_admin_can_view_gallery_index(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.gallery.index'))
            ->assertOk()
            ->assertSee('নতুন ছবি যোগ করুন');
    }

    public function test_admin_flash_message_renders_left_aligned(): void
    {
        $response = $this->actingAs($this->admin)
            ->withSession(['success' => 'পরীক্ষামূলক বার্তা'])
            ->get(route('admin.gallery.index'));

        $response->assertOk()->assertSee('পরীক্ষামূলক বার্তা');

        $this->assertStringNotContainsString(
            'mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8',
            $response->getContent(),
        );
    }

    public function test_admin_can_upload_multiple_gallery_images(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin)
            ->post(route('admin.gallery.store'), [
                'images' => [
                    UploadedFile::fake()->create('moment-1.jpg', 64, 'image/jpeg'),
                    UploadedFile::fake()->create('moment-2.png', 64, 'image/png'),
                ],
            ])
            ->assertRedirect(route('admin.gallery.index'));

        $this->assertDatabaseCount('gallery_images', 2);
        Storage::disk('public')->assertExists(GalleryImage::query()->first()->path);
    }

    public function test_admin_can_delete_a_gallery_image(): void
    {
        Storage::fake('public');

        $image = GalleryImage::create(['path' => 'gallery/x.jpg', 'title' => 'X', 'sort_order' => 1, 'is_active' => true]);

        $this->actingAs($this->admin)
            ->delete(route('admin.gallery.destroy', $image))
            ->assertRedirect(route('admin.gallery.index'));

        $this->assertDatabaseCount('gallery_images', 0);
    }

    public function test_non_admin_cannot_access_gallery_admin(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)
            ->get(route('admin.gallery.index'))
            ->assertForbidden();
    }
}
