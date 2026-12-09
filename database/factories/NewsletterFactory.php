<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Newsletter>
 */
class NewsletterFactory extends Factory
{
    public function definition(): array
    {
        return [
            'email'  => fake()->unique()->safeEmail(),
            'status' => fake()->randomElement(['subscribed', 'subscribed', 'subscribed', 'unsubscribed']),
        ];
    }

    public function subscribed(): static
    {
        return $this->state(['status' => 'subscribed']);
    }

    public function unsubscribed(): static
    {
        return $this->state(['status' => 'unsubscribed']);
    }
}
