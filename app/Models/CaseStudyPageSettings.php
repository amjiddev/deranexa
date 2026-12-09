<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class CaseStudyPageSettings extends Model
{
    protected $fillable = [
        'hero_title',
        'hero_description',
        'hero_image',
    ];

    protected $table = 'case_study_page_settings';

    public static function getInstance(): static
    {
        try {
            if (!Schema::hasTable('case_study_page_settings')) {
                return new static([
                    'hero_title' => 'Case Studies',
                    'hero_description' => 'In-depth analysis of our successful projects',
                ]);
            }
            return static::firstOrCreate([], [
                'hero_title' => 'Case Studies',
                'hero_description' => 'In-depth analysis of our successful projects',
            ]);
        } catch (\Exception $e) {
            return new static([
                'hero_title' => 'Case Studies',
                'hero_description' => 'In-depth analysis of our successful projects',
            ]);
        }
    }

    public function getHeroImageUrl(): ?string
    {
        if (!$this->hero_image) {
            return null;
        }
        return asset('storage/' . $this->hero_image);
    }
}
