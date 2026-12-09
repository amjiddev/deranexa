<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class ContactPageSettings extends Model
{
    protected $fillable = [
        'hero_title',
        'hero_description',
        'hero_image',
        'hero_mobile_image',
        'form_title',
        'form_description',
        'working_hours',
        'google_map_embed',
    ];

    protected function casts(): array
    {
        return [
            'working_hours' => 'array',
        ];
    }

    // ── Cache Key ──────────────────────────────────────────
    const CACHE_KEY = 'contact_page_settings';
    const CACHE_TTL = 86400; // 24 hours

    /**
     * Get the single settings record, creating it if it doesn't exist.
     */
    public static function getInstance(): static
    {
        return static::firstOrCreate([], [
            'hero_title' => 'Get In Touch',
            'hero_description' => 'We\'d love to hear from you. Contact us today.',
            'form_title' => 'Send us a Message',
            'form_description' => 'Fill out the form below and we\'ll get back to you as soon as possible.',
        ]);
    }

    /**
     * Get cached settings or retrieve from database.
     */
    public static function getCached(): static
    {
        return static::getInstance();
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

    /**
     * Check if has working hours.
     */
    public function hasWorkingHours(): bool
    {
        return !empty($this->working_hours);
    }

    /**
     * Get working hours formatted.
     */
    public function getWorkingHoursFormatted(): array
    {
        $hours = $this->working_hours;
        
        // If null or empty, return empty array
        if (empty($hours)) {
            return [];
        }
        
        // If it's a string (JSON string not yet parsed), try to decode it
        if (is_string($hours)) {
            $decoded = json_decode($hours, true);
            return is_array($decoded) ? $decoded : [];
        }
        
        // If it's already an array, return it
        if (is_array($hours)) {
            return $hours;
        }
        
        // Otherwise return empty array
        return [];
    }

    /**
     * Check if has Google Map embed.
     */
    public function hasGoogleMap(): bool
    {
        return !empty($this->google_map_embed);
    }

    /**
     * Get Google Map embed HTML.
     */
    public function getGoogleMapHtml(): ?string
    {
        return $this->google_map_embed;
    }
}
