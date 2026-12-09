<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Portfolio>
 */
class PortfolioFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->words(4, true);

        return [
            'title'            => ucwords($title),
            'slug'             => Str::slug($title) . '-' . fake()->unique()->numberBetween(1, 9999),
            'category_id'      => Category::factory()->forPortfolio(),
            'description'      => fake()->paragraphs(2, true),
            'thumbnail'        => null,
            'client_name'      => fake()->company(),
            'project_url'      => fake()->boolean(70) ? fake()->url() : null,
            'completion_date'  => fake()->dateTimeBetween('-3 years', 'now')->format('Y-m-d'),
            'meta_title'       => ucwords($title) . ' | DeraNexa',
            'meta_description' => fake()->sentence(18),
            'status'           => 'active',
        ];
    }
}
