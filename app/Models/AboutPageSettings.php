<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class AboutPageSettings extends Model
{
    protected $fillable = [
        'hero_title',
        'hero_description',
        'hero_image',
        'hero_mobile_image',
        'welcome_title',
        'welcome_description',
        'welcome_image',
        'engagement_title',
        'engagement_subtitle',
        'engagement_content',
        'values_title',
        'values_subtitle',
        'values_content',
        'values_description',
        'values_bottom_message',
        'show_team',
        'team_title',
        'team_subtitle',
    ];

    protected function casts(): array
    {
        return [
            'values_content' => 'array',
            'show_team'      => 'boolean',
        ];
    }

    public static function getInstance(): static
    {
        try {
            if (!Schema::hasTable('about_page_settings')) {
                return new static([
                    'hero_title' => 'About DeraNexa',
                ]);
            }
            return static::firstOrCreate([], [
                'hero_title' => 'About DeraNexa',
            ]);
        } catch (\Exception $e) {
            return new static([
                'hero_title' => 'About DeraNexa',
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

    public function getWelcomeImageUrl(): ?string
    {
        if (!$this->welcome_image) {
            return null;
        }
        return asset('storage/' . $this->welcome_image);
    }

    public function getValuesContentItems(): array
    {
        if (is_array($this->values_content)) {
            return $this->values_content;
        }

        if (is_string($this->values_content)) {
            $decoded = json_decode($this->values_content, true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        return [];
    }
}
