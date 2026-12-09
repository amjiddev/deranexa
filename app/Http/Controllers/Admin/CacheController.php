<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\CacheService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Cache Controller
 * 
 * Manage application cache from admin panel
 */
class CacheController extends Controller
{
    /**
     * Show cache management page
     */
    public function index(): View
    {
        $stats = CacheService::getStats();
        $cacheKeys = CacheService::CACHE_KEYS;

        // Check which keys are in use
        $keysStatus = [];
        foreach ($cacheKeys as $name => $key) {
            $keysStatus[$name] = [
                'name' => $name,
                'key' => $key,
                'cached' => CacheService::has($key),
            ];
        }

        return view('admin.cache.index', compact('stats', 'keysStatus'));
    }

    /**
     * Clear all cache
     */
    public function clearAll(): RedirectResponse
    {
        CacheService::flush();
        return redirect()->route('admin.cache.index')
            ->with('success', 'All cache cleared successfully');
    }

    /**
     * Clear settings cache
     */
    public function clearSettings(): RedirectResponse
    {
        $settingsTypes = ['general', 'landing_page', 'about_page', 'contact_page'];
        
        foreach ($settingsTypes as $type) {
            CacheService::forgetSettings($type);
        }

        return redirect()->route('admin.cache.index')
            ->with('success', 'Settings cache cleared successfully');
    }

    /**
     * Clear content cache
     */
    public function clearContent(): RedirectResponse
    {
        $contentTypes = [
            'services_with_subservices',
            'testimonials',
            'blog_categories',
            'portfolio_categories',
            'kpi_sections',
            'brands',
            'portfolio_items',
        ];

        foreach ($contentTypes as $type) {
            CacheService::forgetContent($type);
        }

        return redirect()->route('admin.cache.index')
            ->with('success', 'Content cache cleared successfully');
    }

    /**
     * Clear specific cache key
     */
    public function clearKey(Request $request): RedirectResponse
    {
        $request->validate([
            'key' => ['required', 'string', 'in:' . implode(',', array_keys(CacheService::CACHE_KEYS))],
        ]);

        $key = $request->input('key');
        $cacheKey = CacheService::CACHE_KEYS[$key];

        CacheService::forget($cacheKey);

        return redirect()->route('admin.cache.index')
            ->with('success', "Cache key '{$key}' cleared successfully");
    }

    /**
     * Refresh specific cache
     */
    public function refreshKey(Request $request): RedirectResponse
    {
        $request->validate([
            'key' => ['required', 'string', 'in:' . implode(',', array_keys(CacheService::CACHE_KEYS))],
        ]);

        $key = $request->input('key');
        $cacheKey = CacheService::CACHE_KEYS[$key];

        // Clear and regenerate
        CacheService::forget($cacheKey);

        return redirect()->route('admin.cache.index')
            ->with('success', "Cache key '{$key}' refreshed successfully");
    }
}
