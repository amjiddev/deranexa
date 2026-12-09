<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'name'        => ucwords($name),
            'slug'        => Str::slug($name) . '-' . fake()->unique()->numberBetween(1, 9999),
            'description' => fake()->sentence(),
            'type'        => fake()->randomElement(['portfolio', 'blog']),
            'order'       => fake()->numberBetween(0, 20),
        ];
    }

    public function forPortfolio(): static
    {
        return $this->state(['type' => 'portfolio']);
    }

    public function forBlog(): static
    {
        return $this->state(['type' => 'blog']);
    }
}
