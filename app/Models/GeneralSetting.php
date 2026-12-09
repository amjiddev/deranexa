<?php

namespace App\Models;

use App\Support\LlmsContentGenerator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class GeneralSetting extends Model
{
    protected $fillable = [
        'site_name',
        'site_email',
        'phone',
        'address',
        'logo',
        'favicon',
        'social_links',
        'meta_keywords',
        'meta_description',
        'robots_txt',
        'llms_txt',
        'schema_markup',
        'google_site_verification',
        'bing_site_verification',
        'google_analytics_id',
        'clarity_project_id',
        'adsense_client_id',
        'adsense_slot_homepage',
        'adsense_slot_sidebar',
        'adsense_slot_footer',
        'og_image',
    ];

    protected function casts(): array
    {
        return [
            'social_links' => 'array',
        ];
    }

    // ── Cache Key ──────────────────────────────────────────
    const CACHE_KEY = 'general_settings';

    const CACHE_TTL = 86400; // 24 hours

    /**
     * Get the single settings record, creating it if it doesn't exist.
     *
     * @return static
     */
    public static function getInstance(): static
    {
        return static::firstOrCreate([], [
            'site_name' => 'DeraNexa',
            'site_email' => 'info@example.com',
            'meta_keywords' => 'business, services, solutions',
            'meta_description' => 'Premium digital solutions for your business',
        ]);
    }

    /**
     * Get cached settings or retrieve from database.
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
                'site_name' => 'DeraNexa',
                'site_email' => 'info@example.com',
                'meta_keywords' => 'business, services, solutions',
                'meta_description' => 'Premium digital solutions for your business',
            ]);
            cache()->put($cacheKey, $settings, $ttl);

            return $settings;
        } catch (\Exception $e) {
            // If creation fails, return a new unsaved instance with defaults
            return new static([
                'site_name' => 'DeraNexa',
                'site_email' => 'info@example.com',
                'meta_keywords' => 'business, services, solutions',
                'meta_description' => 'Premium digital solutions for your business',
            ]);
        }
    }

    /**
     * Clear the cache when settings are updated.
     */
    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
        Cache::forget('seo_analytics.public_homepage');
        LlmsContentGenerator::clearCache();
    }

    /**
     * Boot the model - hook into saved event to clear cache.
     */
    protected static function booted(): void
    {
        static::saved(fn() => static::clearCache());
        static::updated(fn() => static::clearCache());
    }

    // ── Methods ────────────────────────────────────────────

    /**
     * Get logo URL.
     */
    public function getLogoUrl(): ?string
    {
        return $this->logo ? asset('storage/' . $this->logo) : null;
    }

    /**
     * Get favicon URL.
     */
    public function getFaviconUrl(): ?string
    {
        return $this->favicon ? asset('storage/' . $this->favicon) : null;
    }

    /**
     * Check if has logo.
     */
    public function hasLogo(): bool
    {
        return !empty($this->logo);
    }

    /**
     * Check if has favicon.
     */
    public function hasFavicon(): bool
    {
        return !empty($this->favicon);
    }

    /**
     * Get social link.
     */
    public function getSocialLink(string $platform): ?string
    {
        return $this->social_links[$platform] ?? null;
    }

    /**
     * Get all social links.
     */
    public function getAllSocialLinks(): array
    {
        return $this->social_links ?? [];
    }

    /**
     * Check if has social links.
     */
    public function hasSocialLinks(): bool
    {
        return !empty($this->social_links);
    }

    /**
     * Check if has specific social link.
     */
    public function hasSocialLink(string $platform): bool
    {
        return !empty($this->social_links[$platform] ?? null);
    }
}
