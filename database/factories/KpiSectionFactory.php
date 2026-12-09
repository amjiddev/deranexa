<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\KpiSection>
 */
class KpiSectionFactory extends Factory
{
    public function definition(): array
    {
        $icons = ['fa-trophy', 'fa-users', 'fa-project-diagram', 'fa-star', 'fa-handshake', 'fa-globe', 'fa-clock', 'fa-chart-bar'];
        $counts = ['250+', '98%', '12+', '40+', '500+', '100%', '15+', '200+'];

        return [
            'title'           => ucwords(fake()->words(3, true)),
            'description'     => fake()->sentence(8),
            'count'           => fake()->randomElement($counts),
            'icon'            => fake()->randomElement($icons),
            'show_on_landing' => true,
            'order'           => fake()->numberBetween(0, 10),
        ];
    }
}
