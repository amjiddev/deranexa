<?php

namespace Database\Factories;

use App\Models\CaseStudy;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CaseStudyDownload>
 */
class CaseStudyDownloadFactory extends Factory
{
    public function definition(): array
    {
        return [
            'case_study_id' => CaseStudy::factory(),
            'ip_address'    => fake()->ipv4(),
            'user_agent'    => fake()->userAgent(),
            'downloaded_at' => fake()->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
