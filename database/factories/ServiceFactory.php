<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Service>
 */
class ServiceFactory extends Factory
{
    public function definition(): array
    {
        $icons = ['fa-server', 'fa-code', 'fa-chart-line', 'fa-briefcase', 'fa-shield-alt', 'fa-palette', 'fa-cloud', 'fa-mobile-alt'];
        $title = fake()->unique()->words(3, true);

        return [
            'title'            => ucwords($title),
            'slug'             => Str::slug($title) . '-' . fake()->unique()->numberBetween(1, 9999),
            'description'      => fake()->paragraphs(2, true),
            'thumbnail'        => null,
            'icon'             => fake()->randomElement($icons),
            'show_on_landing'  => fake()->boolean(60),
            'order'            => fake()->numberBetween(0, 20),
            'meta_title'       => ucwords($title) . ' | DeraNexa',
            'meta_description' => fake()->sentence(15),
            'status'           => 'active',
        ];
    }

    public function inactive(): static
    {
        return $this->state(['status' => 'inactive']);
    }
}
