<?php

use App\Helpers\SettingsHelper;
use App\Helpers\SeoHelper;

if (!function_exists('setting')) {
    /**
     * Get a setting value from GeneralSetting.
     * 
     * Example:
     *   setting('site_name')
     *   setting('social_links.facebook')
     * 
     * @param string $key The setting key
     * @param mixed $default Default value if not found
     * @return mixed
     */
    function setting(string $key, mixed $default = null): mixed
    {
        return SettingsHelper::get($key, $default);
    }
}

if (!function_exists('seo_title')) {
    /**
     * Generate SEO title for page
     * 
     * @param string $pageTitle
     * @return string
     */
    function seo_title(string $pageTitle = ''): string
    {
        return SeoHelper::title($pageTitle);
    }
}

if (!function_exists('seo_description')) {
    /**
     * Generate meta description (150-160 chars)
     * 
     * @param string $description
     * @return string
     */
    function seo_description(string $description = ''): string
    {
        return SeoHelper::description($description);
    }
}

if (!function_exists('seo_keywords')) {
    /**
     * Get SEO keywords
     * 
     * @param string $keywords
     * @return string
     */
    function seo_keywords(string $keywords = ''): string
    {
        return SeoHelper::keywords($keywords);
    }
}

if (!function_exists('seo_og_image')) {
    /**
     * Get Open Graph image URL
     * 
     * @param string $image
     * @return string
     */
    function seo_og_image(string $image = ''): string
    {
        return SeoHelper::ogImage($image);
    }
}

if (!function_exists('seo_canonical')) {
    /**
     * Get canonical URL
     * 
     * @param string $url
     * @return string
     */
    function seo_canonical(string $url = ''): string
    {
        return SeoHelper::canonical($url);
    }
}

if (!function_exists('image_url')) {
    /**
     * Get URL for an image stored in public disk
     * 
     * @param string $path Image path relative to storage/app/public
     * @return string
     */
    function image_url(string $path): string
    {
        if (empty($path)) {
            return '';
        }
        return asset('storage/' . $path);
    }
}

if (!function_exists('image_size')) {
    /**
     * Get image size preset configuration
     * 
     * @param string $preset Preset name (thumbnail, medium, large, etc.)
     * @return array|null
     */
    function image_size(string $preset): ?array
    {
        return \App\Services\ImageService::getSize($preset);
    }
}

if (!function_exists('get_image_sizes')) {
    /**
     * Get all image size presets
     * 
     * @return array
     */
    function get_image_sizes(): array
    {
        return \App\Services\ImageService::getAllSizes();
    }
}

if (!function_exists('image_placeholder')) {
    /**
     * Get a placeholder image URL
     * 
     * @param int $width
     * @param int $height
     * @param string $text Optional text
     * @return string
     */
    function image_placeholder(int $width = 300, int $height = 300, string $text = ''): string
    {
        $text = urlencode($text ?: $width . 'x' . $height);
        return "https://via.placeholder.com/{$width}x{$height}?text={$text}";
    }
}


if (!function_exists('cache_remember')) {
    /**
     * Cache remember helper
     * 
     * @param string $key Cache key
     * @param callable $callback Callback to execute
     * @param int $ttl Time to live in seconds
     * @return mixed
     */
    function cache_remember(string $key, callable $callback, int $ttl = 86400): mixed
    {
        return \App\Services\CacheService::remember($key, $callback, $ttl);
    }
}

if (!function_exists('cache_forget')) {
    /**
     * Forget cache key
     * 
     * @param string $key Cache key
     * @return bool
     */
    function cache_forget(string $key): bool
    {
        return \App\Services\CacheService::forget($key);
    }
}

if (!function_exists('cache_stats')) {
    /**
     * Get cache statistics
     * 
     * @return array
     */
    function cache_stats(): array
    {
        return \App\Services\CacheService::getStats();
    }
}

if (!function_exists('cache_flush_all')) {
    /**
     * Clear all cache
     * 
     * @return bool
     */
    function cache_flush_all(): bool
    {
        return \App\Services\CacheService::flush();
    }
}

if (!function_exists('cache_warmup')) {
    /**
     * Warm up application cache
     * 
     * @return array
     */
    function cache_warmup(): array
    {
        return \App\Services\CacheService::warmup();
    }
}

if (!function_exists('query_cache')) {
    /**
     * Get cached query results
     * 
     * @param string $type Type of content (services, testimonials, etc)
     * @return mixed
     */
    function query_cache(string $type): mixed
    {
        return match ($type) {
            'services' => \App\Services\QueryCacheService::getServicesWithSubservices(),
            'testimonials' => \App\Services\QueryCacheService::getTestimonials(),
            'blog_categories' => \App\Services\QueryCacheService::getBlogCategories(),
            'portfolio_categories' => \App\Services\QueryCacheService::getPortfolioCategories(),
            'kpi' => \App\Services\QueryCacheService::getKpiSections(),
            'brands' => \App\Services\QueryCacheService::getBrands(),
            'portfolio' => \App\Services\QueryCacheService::getPortfolioItems(),
            'settings' => \App\Services\QueryCacheService::getGeneralSettings(),
            default => null,
        };
    }
}
