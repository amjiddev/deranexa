<?php

namespace App\Traits;

use App\Services\CacheService;
use Illuminate\Database\Eloquent\Collection;

trait Cacheable
{
    /**
     * Cache a query result
     *
     * @param string $key
     * @param callable $callback
     * @param int|null $ttl
     * @return mixed
     */
    public static function cached(string $key, callable $callback, int $ttl = null): mixed
    {
        return CacheService::remember($key, $callback, $ttl ?? CacheService::DEFAULT_TTL);
    }

    /**
     * Get all active records (cached)
     *
     * @param string|null $cacheKey
     * @return Collection
     */
    public static function getAllCached(string $cacheKey = null): Collection
    {
        $key = $cacheKey ?? static::class . '_all_active';
        
        return static::cached($key, function () {
            return static::where('status', 'active')
                ->orderBy('order', 'asc')
                ->orderBy('created_at', 'desc')
                ->get();
        });
    }

    /**
     * Get featured/highlighted records (cached)
     *
     * @param string|null $cacheKey
     * @return Collection
     */
    public static function getFeaturedCached(string $cacheKey = null): Collection
    {
        $key = $cacheKey ?? static::class . '_featured';
        
        return static::cached($key, function () {
            return static::where('status', 'active')
                ->where('featured', true)
                ->orderBy('order', 'asc')
                ->get();
        });
    }

    /**
     * Clear model's related caches
     *
     * @param array $additionalKeys
     * @return void
     */
    public static function clearModelCache(array $additionalKeys = []): void
    {
        $keys = [
            static::class . '_all_active',
            static::class . '_featured',
            ...$additionalKeys
        ];

        CacheService::forgetMultiple($keys);
    }

    /**
     * Boot the trait
     */
    protected static function bootCacheable(): void
    {
        // Auto-clear cache when model is saved or deleted
        static::saved(function ($model) {
            $model->clearRelatedCache();
        });

        static::deleted(function ($model) {
            $model->clearRelatedCache();
        });
    }

    /**
     * Clear caches related to this specific model instance
     * Override this method in models to define specific cache keys
     */
    protected function clearRelatedCache(): void
    {
        static::clearModelCache();
    }

    /**
     * Get cache key for this model instance
     *
     * @param string $suffix
     * @return string
     */
    protected function getCacheKey(string $suffix = ''): string
    {
        $baseKey = static::class . '_' . $this->getKey();
        return $suffix ? $baseKey . '_' . $suffix : $baseKey;
    }

    /**
     * Cache this model instance
     *
     * @param string $suffix
     * @param int|null $ttl
     * @return static
     */
    public function cacheInstance(string $suffix = '', int $ttl = null): static
    {
        $key = $this->getCacheKey($suffix);
        CacheService::remember($key, fn() => $this, $ttl ?? CacheService::DEFAULT_TTL);
        return $this;
    }

    /**
     * Get cached instance by ID
     *
     * @param mixed $id
     * @param string $suffix
     * @return static|null
     */
    public static function getCachedById($id, string $suffix = ''): ?static
    {
        $key = static::class . '_' . $id . ($suffix ? '_' . $suffix : '');
        
        return CacheService::remember($key, function () use ($id) {
            return static::find($id);
        });
    }
}