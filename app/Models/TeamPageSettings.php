<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class TeamPageSettings extends Model
{
    protected $fillable = [
        // Hero Section
        'hero_title',
        'hero_description',
        'hero_image',
        'hero_mobile_image',
        'show_hero',

        // Team Display
        'items_per_page',
        'display_layout',

        // General
        'sections_config',
    ];

    protected function casts(): array
    {
        return [
            'show_hero'       => 'boolean',
            'items_per_page'  => 'integer',
            'sections_config' => 'array',
        ];
    }

    // ── Cache Key ──────────────────────────────────────────
    const CACHE_KEY = 'team_page_settings';
    const CACHE_TTL = 86400; // 24 hours

    /**
     * Get the single settings record, creating it if it doesn't exist.
     */
    public static function getInstance(): static
    {
        try {
            return static::firstOrCreate([], [
                'hero_title'       => 'Meet Our Team',
                'hero_description' => 'Talented professionals dedicated to your success',
                'show_hero'        => true,
                'items_per_page'   => 12,
                'display_layout'   => 'grid',
            ]);
        } catch (\Exception $e) {
            // Table doesn't exist yet - return new instance with defaults
            return new static([
                'hero_title'       => 'Meet Our Team',
                'hero_description' => 'Talented professionals dedicated to your success',
                'show_hero'        => true,
                'items_per_page'   => 12,
                'display_layout'   => 'grid',
            ]);
        }
    }

    /**
     * Get cached settings or retrieve from database.
     * 
     * @return static
     */
    public static function getCached(): static
    {
        $cacheKey = self::CACHE_KEY;
        $ttl = self::CACHE_TTL;
        
        // Try to get from cache
        $cached = cache()->get($cacheKey);
        if ($cached && $cached instanceof static) {
            return $cached;
        }
        
        // Try to get from database
        try {
            $settings = static::first();
            if ($settings) {
                cache()->put($cacheKey, $settings, $ttl);
                return $settings;
            }
        } catch (\Exception $e) {
            // Database error, continue to create default
        }
        
        // Create default settings if none exist
        try {
            $settings = static::create([
                'hero_title'       => 'Meet Our Team',
                'hero_description' => 'Talented professionals dedicated to your success',
                'show_hero'        => true,
                'items_per_page'   => 12,
                'display_layout'   => 'grid',
            ]);
            cache()->put($cacheKey, $settings, $ttl);
            return $settings;
        } catch (\Exception $e) {
            // If creation fails, return a new unsaved instance with defaults
            return new static([
                'hero_title'       => 'Meet Our Team',
                'hero_description' => 'Talented professionals dedicated to your success',
                'show_hero'        => true,
                'items_per_page'   => 12,
                'display_layout'   => 'grid',
            ]);
        }
    }

    /**
     * Clear the cache when settings are updated.
     */
    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Boot the model - hook into saved event to clear cache.
     */
    protected static function booted(): void
    {
        static::saved(fn() => static::clearCache());
        static::updated(fn() => static::clearCache());
    }

    /**
     * Get hero image URL.
     */
    public function getHeroImageUrl(): ?string
    {
        return $this->hero_image ? asset('storage/' . $this->hero_image) : null;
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
