<?php

namespace Database\Factories;

use App\Models\RaceCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<RaceCategory>
 */
class RaceCategoryFactory extends Factory
{
    protected $model = RaceCategory::class;

    public function definition(): array
    {
        $distance = fake()->randomElement([5, 10, 21]);

        return [
            'name_bn' => $distance.' কিমি',
            'slug' => Str::slug($distance.'km-'.fake()->unique()->numberBetween(1, 99999)),
            'distance_km' => $distance,
            'fee' => $distance * 100,
            'quota' => null,
            'is_active' => true,
            'sort_order' => $distance,
        ];
    }
}
