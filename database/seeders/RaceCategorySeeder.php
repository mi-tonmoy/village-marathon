<?php

namespace Database\Seeders;

use App\Models\RaceCategory;
use Illuminate\Database\Seeder;

class RaceCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name_bn' => '৫ কিমি', 'slug' => '5km', 'distance_km' => 5, 'fee' => 500, 'sort_order' => 1],
            ['name_bn' => '১০ কিমি', 'slug' => '10km', 'distance_km' => 10, 'fee' => 800, 'sort_order' => 2],
            ['name_bn' => '২১ কিমি', 'slug' => '21km', 'distance_km' => 21, 'fee' => 1200, 'sort_order' => 3],
        ];

        foreach ($categories as $category) {
            RaceCategory::query()->firstOrCreate(
                ['slug' => $category['slug']],
                $category + ['is_active' => true, 'quota' => null],
            );
        }
    }
}
