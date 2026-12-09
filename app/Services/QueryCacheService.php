<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cache;

/**
 * Query Cache Service
 * 
 * Provides optimized query methods with caching and eager loading
 */
class QueryCacheService
{
    /**
     * Get services with subservices - cached
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getServicesWithSubservices()
    {
        return CacheService::rememberContent('services_with_subservices', function () {
            return \App\Models\Service::with('subServices')
                ->active()
                ->orderBy('order', 'asc')
                ->get();
        });
    }

    /**
     * Get active testimonials - cached
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getTestimonials()
    {
        return CacheService::rememberContent('testimonials', function () {
            return \App\Models\Testimonial::where('status', 'active')
                ->orderBy('order', 'asc')
                ->orderBy('created_at', 'desc')
                ->get();
        });
    }

    /**
     * Get blog categories - cached
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getBlogCategories()
    {
        return CacheService::rememberContent('blog_categories', function () {
            return \App\Models\Category::where('type', 'blog')
                ->active()
                ->orderBy('name', 'asc')
                ->get();
        });
    }

    /**
     * Get portfolio categories - cached
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getPortfolioCategories()
    {
        return CacheService::rememberContent('portfolio_categories', function () {
            return \App\Models\Category::where('type', 'portfolio')
                ->whereNull('deleted_at')
                ->orderBy('name', 'asc')
                ->get();
        });
    }

    /**
     * Get KPI sections - cached
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getKpiSections()
    {
        return CacheService::rememberContent('kpi_sections', function () {
            return \App\Models\KpiSection::where('show_on_landing', true)
                ->orderBy('order', 'asc')
                ->get();
        });
    }

    /**
     * Get brands - cached
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getBrands()
    {
        return CacheService::rememberContent('brands', function () {
            return \App\Models\BrandWeCarry::where('status', 'active')
                ->orderBy('order', 'asc')
                ->get();
        });
    }

    /**
     * Get portfolio items - cached
     * Portfolio feature now uses CaseStudy model
     * 
     * @param int|null $limit
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getPortfolioItems($limit = null)
    {
        $cacheKey = $limit ? "portfolio_items_limit_{$limit}" : 'portfolio_items';
        
        return CacheService::rememberContent($cacheKey, function () use ($limit) {
            $query = \App\Models\CaseStudy::where('status', 'active')
                ->orderByDesc('created_at');
                
            if ($limit) {
                $query->limit($limit);
            }
            
            return $query->get();
        });
    }

    /**
     * Get about page settings - cached
     * 
     * @return mixed
     */
    public static function getAboutPageSettings()
    {
        return CacheService::rememberContent('about_page_settings', function () {
            return \App\Models\AboutPageSettings::getInstance();
        });
    }

    /**
     * Get contact page settings - cached
     * 
     * @return mixed
     */
    public static function getContactPageSettings()
    {
        return CacheService::rememberContent('contact_page_settings', function () {
            return \App\Models\ContactPageSettings::getInstance();
        });
    }

    /**
     * Get featured services for landing page
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getFeaturedServices()
    {
        return CacheService::rememberContent('featured_services', function () {
            return \App\Models\Service::with('subServices')
                ->active()
                ->where('show_on_landing', true)
                ->orderBy('order', 'asc')
                ->get();
        });
    }

    /**
     * Get recent blog posts - cached
     * 
     * @param int $limit
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getRecentBlogPosts($limit = 6)
    {
        $cacheKey = "recent_blog_posts_{$limit}";
        
        return CacheService::rememberContent($cacheKey, function () use ($limit) {
            return \App\Models\Blog::with('category')
                ->where('status', 'published')
                ->orderBy('created_at', 'desc')
                ->limit($limit)
                ->get();
        });
    }

    /**
     * Get team members - cached
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getTeamMembers()
    {
        return CacheService::rememberContent('team_members', function () {
            return \App\Models\Team::where('status', 'active')
                ->orderBy('order', 'asc')
                ->get();
        });
    }

    /**
     * Optimize query with eager loading
     * 
     * @param Builder $query
     * @param array $relations Relations to eager load
     * @return Builder
     */
    public static function withRelations(Builder $query, array $relations): Builder
    {
        return $query->with($relations);
    }

    /**
     * Optimize query by limiting columns
     * 
     * @param Builder $query
     * @param array $columns Columns to select
     * @return Builder
     */
    public static function selectColumns(Builder $query, array $columns): Builder
    {
        return $query->select($columns);
    }

    /**
     * Get chunk of records for large datasets
     * 
     * @param Builder $query
     * @param int $chunkSize Chunk size
     * @param callable $callback Callback for each chunk
     * @return void
     */
    public static function chunk(Builder $query, int $chunkSize, callable $callback): void
    {
        $query->chunk($chunkSize, $callback);
    }

    /**
     * Count with cache
     * 
     * @param string $cacheKey Cache key
     * @param Builder $query Query builder
     * @return int
     */
    public static function cachedCount(string $cacheKey, Builder $query): int
    {
        return CacheService::remember($cacheKey, function () use ($query) {
            return $query->count();
        }, 3600); // 1 hour cache for counts
    }

    /**
     * Get first result with cache
     * 
     * @param string $cacheKey Cache key
     * @param Builder $query Query builder
     * @return mixed
     */
    public static function cachedFirst(string $cacheKey, Builder $query)
    {
        return CacheService::remember($cacheKey, function () use ($query) {
            return $query->first();
        });
    }

    /**
     * Get all results with cache
     * 
     * @param string $cacheKey Cache key
     * @param Builder $query Query builder
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function cachedGet(string $cacheKey, Builder $query)
    {
        return CacheService::remember($cacheKey, function () use ($query) {
            return $query->get();
        });
    }
}
