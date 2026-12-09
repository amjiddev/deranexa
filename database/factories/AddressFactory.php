<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Address>
 */
class AddressFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id'       => User::factory(),
            'address_line1' => fake()->streetAddress(),
            'address_line2' => fake()->boolean(30) ? fake()->secondaryAddress() : null,
            'city'          => fake()->city(),
            'state'         => fake()->state(),
            'zip_code'      => fake()->postcode(),
            'country'       => fake()->countryCode(),
            'type'          => fake()->randomElement(['billing', 'shipping', 'other']),
        ];
    }

    public function billing(): static
    {
        return $this->state(['type' => 'billing']);
    }

    public function shipping(): static
    {
        return $this->state(['type' => 'shipping']);
    }
}
