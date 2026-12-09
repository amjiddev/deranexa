<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Testimonial>
 */
class TestimonialFactory extends Factory
{
    public function definition(): array
    {
        $titles = ['CEO', 'CTO', 'CMO', 'Director', 'Founder', 'Manager', 'VP of Technology', 'Head of Marketing'];

        return [
            'customer_name' => fake()->name(),
            'title'         => fake()->randomElement($titles),
            'company'       => fake()->company(),
            'review'        => fake()->paragraphs(1, true),
            'rating'        => fake()->numberBetween(4, 5),
            'image'         => null,
            'order'         => fake()->numberBetween(0, 20),
            'status'        => 'active',
        ];
    }
}
