<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ContactInquiry>
 */
class ContactInquiryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'first_name'   => fake()->firstName(),
            'last_name'    => fake()->lastName(),
            'phone'        => fake()->boolean(70) ? fake()->phoneNumber() : null,
            'email'        => fake()->safeEmail(),
            'company'      => fake()->boolean(60) ? fake()->company() : null,
            'message'      => fake()->paragraphs(2, true),
            'terms_agreed' => true,
            'status'       => fake()->randomElement(['new', 'new', 'new', 'read', 'replied']),
        ];
    }

    public function new(): static
    {
        return $this->state(['status' => 'new']);
    }
}
