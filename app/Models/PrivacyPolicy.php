<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class PrivacyPolicy extends Model
{
    protected $table = 'privacy_policies';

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
    const CACHE_KEY = 'privacy_policy';
    const CACHE_TTL = 86400; // 24 hours

    /**
     * Get the single document, creating it if it doesn't exist.
     */
    public static function getInstance(): static
    {
        return static::firstOrCreate([], [
            'title' => 'Privacy Policy',
            'content' => '<p>Your privacy policy content here.</p>',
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
