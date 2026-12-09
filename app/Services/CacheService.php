<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Collection;

/**
 * Cache Service
 * 
 * Centralized cache management for all application caching operations.
 * Provides convenient methods for cache operations with consistent TTL.
 */
class CacheService
{
    /**
     * Default cache TTL (1 day = 86400 seconds)
     */
    const DEFAULT_TTL = 86400;

    /**
     * Cache key constants
     */
    const CACHE_KEYS = [
        'general_settings' => 'general_settings',
        'landing_page_settings' => 'landing_page_settings',
        'about_page_settings' => 'about_page_settings',
        'contact_page_settings' => 'contact_page_settings',
        'services_with_subservices' => 'services_with_subservices',
        'testimonials' => 'testimonials',
        'blog_categories' => 'blog_categories',
        'portfolio_categories' => 'portfolio_categories',
        'kpi_sections' => 'kpi_sections',
        'brands' => 'brands',
        'portfolio_items' => 'portfolio_items',
    ];

    /**
     * Get cached value or execute callback
     * 
     * @param string $key Cache key
     * @param callable $callback Callback to execute if cache miss
     * @param int $ttl Time to live in seconds
     * @return mixed
     */
    public static function remember(string $key, callable $callback, int $ttl = self::DEFAULT_TTL)
    {
        return Cache::remember($key, $ttl, $callback);
    }

    /**
     * Cache content with default TTL
     * 
     * @param string $key Cache key
     * @param callable $callback Callback to execute if cache miss
     * @return mixed
     */
    public static function rememberContent(string $key, callable $callback)
    {
        return self::remember($key, $callback, self::DEFAULT_TTL);
    }

    /**
     * Get cached value
     * 
     * @param string $key Cache key
     * @param mixed $default Default value if not cached
     * @return mixed
     */
    public static function get(string $key, $default = null)
    {
        return Cache::get($key, $default);
    }

    /**
     * Put value in cache
     * 
     * @param string $key Cache key
     * @param mixed $value Value to cache
     * @param int $ttl Time to live in seconds
     * @return void
     */
    public static function put(string $key, $value, int $ttl = self::DEFAULT_TTL)
    {
        Cache::put($key, $value, $ttl);
    }

    /**
     * Forget specific cache key
     * 
     * @param string $key Cache key
     * @return bool
     */
    public static function forget(string $key): bool
    {
        return Cache::forget($key);
    }

    /**
     * Forget multiple cache keys
     * 
     * @param array $keys Array of cache keys
     * @return void
     */
    public static function forgetMultiple(array $keys): void
    {
        foreach ($keys as $key) {
            Cache::forget($key);
        }
    }

    /**
     * Check if key exists in cache
     * 
     * @param string $key Cache key
     * @return bool
     */
    public static function has(string $key): bool
    {
        return Cache::has($key);
    }

    /**
     * Clear all application cache
     * 
     * @return bool
     */
    public static function flush(): bool
    {
        return Cache::flush();
    }

    /**
     * Clear specific tag cache
     * 
     * @param string $tag Cache tag
     * @return void
     */
    public static function flushTag(string $tag): void
    {
        try {
            Cache::tags($tag)->flush();
        } catch (\Exception $e) {
            // If tags not supported, clear all
            self::flush();
        }
    }

    /**
     * Increment cached value
     * 
     * @param string $key Cache key
     * @param int $value Value to increment
     * @return int
     */
    public static function increment(string $key, int $value = 1): int
    {
        return Cache::increment($key, $value);
    }

    /**
     * Decrement cached value
     * 
     * @param string $key Cache key
     * @param int $value Value to decrement
     * @return int
     */
    public static function decrement(string $key, int $value = 1): int
    {
        return Cache::decrement($key, $value);
    }

    /**
     * Cache with tags
     * 
     * @param array $tags Array of tags
     * @param string $key Cache key
     * @param callable $callback Callback to execute
     * @param int $ttl Time to live
     * @return mixed
     */
    public static function rememberWithTags(array $tags, string $key, callable $callback, int $ttl = self::DEFAULT_TTL)
    {
        try {
            return Cache::tags($tags)->remember($key, $ttl, $callback);
        } catch (\Exception $e) {
            // Fallback if tags not supported
            return self::remember($key, $callback, $ttl);
        }
    }

    /**
     * Get all cache keys matching pattern
     * 
     * @param string $pattern Pattern to match
     * @return array
     */
    public static function getKeysByPattern(string $pattern): array
    {
        $keys = [];
        
        foreach (self::CACHE_KEYS as $key) {
            if (strpos($key, $pattern) !== false && self::has($key)) {
                $keys[] = $key;
            }
        }
        
        return $keys;
    }

    /**
     * Cache settings data
     * 
     * @param string $type Type of settings (general, landing, contact, etc)
     * @param callable $callback Callback to fetch data
     * @return mixed
     */
    public static function rememberSettings(string $type, callable $callback)
    {
        $key = "{$type}_settings";
        
        return self::remember($key, $callback, self::DEFAULT_TTL);
    }

    /**
     * Invalidate settings cache
     * 
     * @param string $type Type of settings
     * @return bool
     */
    public static function forgetSettings(string $type): bool
    {
        return self::forget("{$type}_settings");
    }

    /**
     * Invalidate content cache
     * 
     * @param string $type Type of content
     * @return bool
     */
    public static function forgetContent(string $type): bool
    {
        $key = "{$type}";
        
        if (!isset(self::CACHE_KEYS[$key])) {
            $key = "{$type}_items";
        }
        
        return self::forget($key);
    }

    /**
     * Get cache statistics
     * 
     * @return array
     */
    public static function getStats(): array
    {
        $stats = [
            'driver' => config('cache.default'),
            'keys_count' => count(self::CACHE_KEYS),
            'cache_keys' => [],
        ];

        foreach (self::CACHE_KEYS as $name => $key) {
            $stats['cache_keys'][$name] = [
                'key' => $key,
                'exists' => Cache::has($key),
                'size' => Cache::has($key) ? strlen(serialize(Cache::get($key))) : 0,
            ];
        }

        return $stats;
    }

    /**
     * Warm up cache by executing all cache keys
     * 
     * @return array
     */
    public static function warmup(): array
    {
        $warmed = [];
        
        // Warm up general settings
        $warmed['general_settings'] = \App\Models\GeneralSetting::getCached();
        
        // Warm up landing page settings
        $warmed['landing_page_settings'] = \App\Models\LandingPageSettings::getCached();
        
        // Warm up services with subservices
        $warmed['services_with_subservices'] = \App\Services\QueryCacheService::getServicesWithSubservices();
        
        // Warm up testimonials
        $warmed['testimonials'] = \App\Services\QueryCacheService::getTestimonials();
        
        // Warm up categories
        $warmed['blog_categories'] = \App\Services\QueryCacheService::getBlogCategories();
        $warmed['portfolio_categories'] = \App\Services\QueryCacheService::getPortfolioCategories();
        
        // Warm up KPI sections
        $warmed['kpi_sections'] = \App\Services\QueryCacheService::getKpiSections();
        
        return $warmed;
    }

    /**
     * Clear all model-related caches
     * 
     * @return void
     */
    public static function clearModelCaches(): void
    {
        self::forgetMultiple([
            self::CACHE_KEYS['services_with_subservices'],
            self::CACHE_KEYS['testimonials'],
            self::CACHE_KEYS['blog_categories'],
            self::CACHE_KEYS['portfolio_categories'],
            self::CACHE_KEYS['kpi_sections'],
            self::CACHE_KEYS['brands'],
            self::CACHE_KEYS['portfolio_items'],
        ]);
    }

    /**
     * Clear settings caches
     * 
     * @return void
     */
    public static function clearSettingsCaches(): void
    {
        self::forgetMultiple([
            self::CACHE_KEYS['general_settings'],
            self::CACHE_KEYS['landing_page_settings'],
            self::CACHE_KEYS['about_page_settings'],
            self::CACHE_KEYS['contact_page_settings'],
        ]);
    }
}

