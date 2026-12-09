<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Blog>
 */
class BlogFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(6, false);
        $tags  = fake()->randomElements(['technology', 'marketing', 'consulting', 'design', 'development', 'business', 'strategy', 'innovation'], fake()->numberBetween(1, 4));

        return [
            'title'            => rtrim($title, '.'),
            'slug'             => Str::slug($title) . '-' . fake()->unique()->numberBetween(1, 9999),
            'category_id'      => Category::factory()->forBlog(),
            'content'          => implode("\n\n", fake()->paragraphs(6)),
            'thumbnail'        => null,
            'author_id'        => User::factory(),
            'published_date'   => fake()->boolean(80) ? fake()->dateTimeBetween('-2 years', 'now') : null,
            'meta_title'       => rtrim($title, '.') . ' | DeraNexa',
            'meta_description' => fake()->sentence(20),
            'tags'             => $tags,
            'status'           => fake()->randomElement(['draft', 'published', 'published', 'published']),
        ];
    }

    public function published(): static
    {
        return $this->state([
            'status'         => 'published',
            'published_date' => fake()->dateTimeBetween('-1 year', 'now'),
        ]);
    }

    public function draft(): static
    {
        return $this->state([
            'status'         => 'draft',
            'published_date' => null,
        ]);
    }
}
