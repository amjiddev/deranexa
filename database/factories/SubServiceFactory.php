<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SubService>
 */
class SubServiceFactory extends Factory
{
    public function definition(): array
    {
        $icons = ['fa-cog', 'fa-tools', 'fa-database', 'fa-network-wired', 'fa-lock', 'fa-bug', 'fa-sitemap', 'fa-code-branch'];
        $title = fake()->unique()->words(3, true);

        return [
            'title'           => ucwords($title),
            'slug'            => Str::slug($title) . '-' . fake()->unique()->numberBetween(1, 9999),
            'service_id'      => Service::factory(),
            'description'     => fake()->paragraph(),
            'icon'            => fake()->randomElement($icons),
            'show_on_landing' => fake()->boolean(40),
            'order'           => fake()->numberBetween(0, 20),
            'status'          => 'active',
        ];
    }
}
