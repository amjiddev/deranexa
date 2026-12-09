<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BrandWeCarry>
 */
class BrandWeCarryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'brand_name'  => fake()->company(),
            'logo'        => null,
            'website_url' => fake()->boolean(80) ? fake()->url() : null,
            'order'       => fake()->numberBetween(0, 20),
            'status'      => 'active',
        ];
    }
}
