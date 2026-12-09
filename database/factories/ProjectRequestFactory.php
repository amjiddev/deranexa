<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProjectRequest>
 */
class ProjectRequestFactory extends Factory
{
    public function definition(): array
    {
        $budgets   = ['Under $5K', '$5K – $15K', '$15K – $50K', '$50K – $100K', '$100K+', 'To be discussed'];
        $timelines = ['1 month', '2–3 months', '3–6 months', '6–12 months', 'Ongoing', 'Flexible'];

        return [
            'name'                => fake()->name(),
            'email'               => fake()->safeEmail(),
            'company'             => fake()->boolean(70) ? fake()->company() : null,
            'project_description' => fake()->paragraphs(2, true),
            'budget_range'        => fake()->randomElement($budgets),
            'timeline'            => fake()->randomElement($timelines),
            'file_attachment'     => null,
            'status'              => fake()->randomElement(['new', 'new', 'reviewing', 'accepted']),
        ];
    }
}
