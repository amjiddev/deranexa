<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class TermsAndConditions extends Model
{
    protected $table = 'terms_and_conditions';

    protected $fillable = [
        'title',
        'hero_image',
        'description',
        'content',
        'published_date',
        'version',
    ];

    protected function casts(): array
    {
        return [
            'published_date' => 'datetime',
        ];
    }

    // ── Cache Key ──────────────────────────────────────────
    const CACHE_KEY = 'terms_and_conditions';
    const CACHE_TTL = 86400; // 24 hours

    /**
     * Get the single document, creating it if it doesn't exist.
     */
    public static function getInstance(): static
    {
        return static::firstOrCreate([], [
            'title' => 'Terms and Conditions',
            'content' => '<p>Your terms and conditions content here.</p>',
            'version' => '1.0',
            'published_date' => now(),
        ]);
    }

    /**
     * Get cached document or retrieve from database.
     */
    public static function getCached()
    {
        // Bypass caching to prevent serialization issues
        // Legal pages are not accessed frequently enough to require caching
        return static::getInstance();
    }

    /**
     * Clear the cache when document is updated.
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
     * Get published date formatted.
     */
    public function getPublishedDateFormatted(): string
    {
        return $this->published_date->format('M d, Y H:i');
    }
}
