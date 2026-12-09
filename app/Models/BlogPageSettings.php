<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class BlogPageSettings extends Model
{
    protected $fillable = [
        'hero_title',
        'hero_description',
        'hero_image',
        'hero_mobile_image',
        'faq_enabled',
    ];

    protected function casts(): array
    {
        return [
            'faq_enabled' => 'boolean',
        ];
    }

    public static function getInstance(): static
    {
        try {
            // Ensure table exists
            if (!Schema::hasTable('blog_page_settings')) {
                static::createTableIfNotExists();
            }
            
            // Try to get or create record
            $settings = static::first();
            if (!$settings) {
                $settings = static::create([
                    'hero_title' => 'Our Blog',
                    'hero_description' => 'Insights and expertise from our team',
                ]);
            }
            
            return $settings;
        } catch (\Exception $e) {
            // Fall back to default instance if there's any error
            return new static([
                'hero_title' => 'Our Blog',
                'hero_description' => 'Insights and expertise from our team',
            ]);
        }
    }

    public static function createTableIfNotExists(): void
    {
        if (!Schema::hasTable('blog_page_settings')) {
            Schema::create('blog_page_settings', function ($table) {
                $table->id();
                $table->string('hero_title')->nullable();
                $table->text('hero_description')->nullable();
                $table->string('hero_image')->nullable();
                $table->string('hero_mobile_image')->nullable();
                $table->timestamps();
            });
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
