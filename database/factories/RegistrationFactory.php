<?php

namespace Database\Factories;

use App\Models\RaceCategory;
use App\Models\Registration;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Registration>
 */
class RegistrationFactory extends Factory
{
    protected $model = Registration::class;

    public function definition(): array
    {
        return [
            'registration_code' => 'VM27-'.str_pad((string) fake()->unique()->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT).'-'.Str::lower(Str::random(3)),
            'full_name' => fake()->name(),
            'phone' => '017'.fake()->unique()->numerify('########'),
            'email' => fake()->unique()->safeEmail(),
            'gender' => fake()->randomElement(['male', 'female', 'other']),
            'dob' => fake()->dateTimeBetween('-50 years', '-12 years')->format('Y-m-d'),
            'nid' => null,
            'address' => fake()->address(),
            'emergency_name' => fake()->name(),
            'emergency_phone' => '018'.fake()->unique()->numerify('########'),
            'race_category_id' => RaceCategory::factory(),
            'tshirt_size' => fake()->randomElement(['S', 'M', 'L', 'XL', 'XXL']),
            'amount' => 500,
            'bkash_sender_number' => '019'.fake()->unique()->numerify('########'),
            'bkash_trx_id' => strtoupper(Str::random(10)),
            'payment_status' => 'pending',
            'consent' => true,
            'event_year' => 2027,
        ];
    }

    public function approved(): static
    {
        return $this->state(fn () => ['payment_status' => 'approved']);
    }

    public function rejected(): static
    {
        return $this->state(fn () => ['payment_status' => 'rejected']);
    }
}
