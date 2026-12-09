<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class ServicesPageSettings extends Model
{
    protected $fillable = [
        'page_title',
        'page_description',
        'layout_type',
        'services_per_page',
        'hero_title',
        'hero_description',
        'hero_image',
        'hero_mobile_image',
    ];

    public static function getInstance(): static
    {
        try {
            if (!Schema::hasTable('services_page_settings')) {
                // Table doesn't exist yet, return a default instance
                return new static([
                    'hero_title' => 'Our Services',
                    'hero_description' => 'End-to-end solutions tailored to accelerate your growth',
                ]);
            }
            return static::firstOrCreate([], [
                'hero_title' => 'Our Services',
                'hero_description' => 'End-to-end solutions tailored to accelerate your growth',
            ]);
        } catch (\Exception $e) {
            // Fall back to default instance if there's any error
            return new static([
                'hero_title' => 'Our Services',
                'hero_description' => 'End-to-end solutions tailored to accelerate your growth',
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

    /**
     * Get mobile (portrait) hero image URL, for screens <= 768px.
     * Returns null when no mobile image is set — callers fall back
     * to the desktop hero image.
     */
    public function getHeroMobileImageUrl(): ?string
    {
        return $this->hero_mobile_image ? asset('storage/' . $this->hero_mobile_image) : null;
    }
}
