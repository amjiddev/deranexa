<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class CachePerformanceMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $startTime = microtime(true);
        
        // Track cache hits/misses during request
        $originalCacheHits = $this->getCacheHits();
        
        $response = $next($request);
        
        $endTime = microtime(true);
        $executionTime = round(($endTime - $startTime) * 1000, 2);
        
        // Calculate cache performance
        $cacheHits = $this->getCacheHits() - $originalCacheHits;
        
        // Add performance headers in development
        if (app()->environment('local', 'development')) {
            $response->headers->set('X-Cache-Performance-Time', $executionTime . 'ms');
            $response->headers->set('X-Cache-Hits', $cacheHits);
            $response->headers->set('X-Cache-Driver', config('cache.default'));
        }
        
        // Log slow requests
        if ($executionTime > 1000) { // Log requests over 1 second
            Log::warning('Slow request detected', [
                'url' => $request->fullUrl(),
                'method' => $request->method(),
                'execution_time' => $executionTime,
                'cache_hits' => $cacheHits,
                'memory_usage' => $this->formatBytes(memory_get_peak_usage(true)),
            ]);
        }
        
        return $response;
    }
    
    /**
     * Get cache hits count (simplified implementation)
     * In production, you might want to use a more sophisticated cache monitoring
     */
    private function getCacheHits(): int
    {
        // This is a simplified implementation
        // In a real application, you might want to use Redis INFO command
        // or implement a cache event listener to track hits/misses
        return Cache::get('cache_hits_counter', 0);
    }
    
    /**
     * Format bytes to human readable format
     */
    private function formatBytes($size, $precision = 2)
    {
        $base = log($size, 1024);
        $suffixes = array('B', 'KB', 'MB', 'GB', 'TB');

        return round(pow(1024, $base - floor($base)), $precision) . ' ' . $suffixes[floor($base)];
    }
}