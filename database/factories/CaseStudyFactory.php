<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CaseStudy>
 */
class CaseStudyFactory extends Factory
{
    public function definition(): array
    {
        $industries = ['Technology', 'Healthcare', 'Finance', 'Retail', 'Manufacturing', 'Education', 'Real Estate', 'Logistics'];
        $title      = fake()->unique()->words(5, true);

        return [
            'title'            => ucwords($title),
            'slug'             => Str::slug($title) . '-' . fake()->unique()->numberBetween(1, 9999),
            'industry'         => fake()->randomElement($industries),
            'description'      => fake()->paragraph(2),
            'content'          => implode("\n\n", fake()->paragraphs(8)),
            'thumbnail'        => null,
            'meta_title'       => ucwords($title) . ' | DeraNexa',
            'meta_description' => fake()->sentence(18),
            'file_download'    => null,
            'download_count'   => fake()->numberBetween(0, 500),
            'status'           => 'active',
        ];
    }

    public function inactive(): static
    {
        return $this->state(['status' => 'inactive']);
    }
}
