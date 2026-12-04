<?php

namespace Tests\Feature;

use Database\Seeders\RaceCategorySeeder;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SettingSeeder::class);
        $this->seed(RaceCategorySeeder::class);
    }

    public function test_home_page_renders(): void
    {
        $this->get('/')->assertOk()->assertSee('ভিলেজ ম্যারাথন');
    }

    public function test_other_public_pages_render(): void
    {
        foreach (['/about', '/contact', '/register', '/status', '/gallery', '/faq', '/login'] as $path) {
            $this->get($path)->assertOk();
        }
    }
}
