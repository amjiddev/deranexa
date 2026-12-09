<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Question>
 */
class QuestionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'     => fake()->name(),
            'email'    => fake()->safeEmail(),
            'question' => fake()->paragraph(),
            'status'   => fake()->randomElement(['new', 'new', 'answered']),
        ];
    }

    public function unanswered(): static
    {
        return $this->state(['status' => 'new']);
    }
}
