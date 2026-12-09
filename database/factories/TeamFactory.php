<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Team>
 */
class TeamFactory extends Factory
{
    public function definition(): array
    {
        $positions    = ['CEO', 'CTO', 'CMO', 'Lead Developer', 'UX Designer', 'Marketing Strategist', 'Business Analyst', 'Project Manager', 'Data Scientist', 'DevOps Engineer'];
        $socialPlatforms = ['linkedin', 'twitter', 'github'];

        $socialLinks = [];
        foreach (fake()->randomElements($socialPlatforms, 2) as $platform) {
            $socialLinks[$platform] = 'https://' . $platform . '.com/' . fake()->userName();
        }

        return [
            'full_name'    => fake()->name(),
            'position'     => fake()->randomElement($positions),
            'bio'          => fake()->paragraph(3),
            'email'        => fake()->safeEmail(),
            'phone'        => fake()->boolean(60) ? fake()->phoneNumber() : null,
            'photo'        => null,
            'social_links' => $socialLinks,
            'order'        => fake()->numberBetween(0, 20),
            'status'       => 'active',
        ];
    }
}
