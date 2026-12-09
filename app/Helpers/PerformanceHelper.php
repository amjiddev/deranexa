<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

/**
 * Performance Helper - Cache and optimization utilities
 * 
 * Provides helper functions for caching, query optimization, and performance monitoring
 */
class PerformanceHelper
{
    /**
     * Cache key prefix for attendance data
     */
    private const CACHE_PREFIX = 'attendance_';
    
    /**
     * Default cache duration (60 minutes)
     */
    private const DEFAULT_CACHE_DURATION = 3600;

    /**
     * Remember a value in cache or execute a callback.
     * 
     * Usage: PerformanceHelper::remember('monthly_report_7_2026', fn() => query)
     * 
     * @param string $key Cache key
     * @param callable $callback Function to execute if not cached
     * @param int $minutes Cache duration in minutes
     * @return mixed
     */
    public static function remember(string $key, callable $callback, int $minutes = 60): mixed
    {
        $cacheKey = self::CACHE_PREFIX . $key;
        return Cache::remember($cacheKey, $minutes * 60, $callback);
    }

    /**
     * Get a cached value.
     * 
     * @param string $key Cache key
     * @param mixed $default Default value if not found
     * @return mixed
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        $cacheKey = self::CACHE_PREFIX . $key;
        return Cache::get($cacheKey, $default);
    }

    /**
     * Store a value in cache.
     * 
     * @param string $key Cache key
     * @param mixed $value Value to cache
     * @param int $minutes Cache duration in minutes
     * @return bool
     */
    public static function put(string $key, mixed $value, int $minutes = 60): bool
    {
        $cacheKey = self::CACHE_PREFIX . $key;
        return Cache::put($cacheKey, $value, $minutes * 60);
    }

    /**
     * Forget a cached value.
     * 
     * Usage: PerformanceHelper::forget('monthly_report_7_2026')
     * 
     * @param string $key Cache key
     * @return bool
     */
    public static function forget(string $key): bool
    {
        $cacheKey = self::CACHE_PREFIX . $key;
        return Cache::forget($cacheKey);
    }

    /**
     * Forget all attendance-related cache.
     * 
     * Usage: PerformanceHelper::forgetAll()
     * 
     * @return void
     */
    public static function forgetAll(): void
    {
        Cache::tags(['attendance'])->flush();
    }

    /**
     * Generate cache key for monthly report.
     * 
     * @param int $month
     * @param int $year
     * @return string
     */
    public static function monthlyReportKey(int $month, int $year): string
    {
        return "monthly_report_{$month}_{$year}";
    }

    /**
     * Generate cache key for weekly report.
     * 
     * @param string $startDate
     * @param string $endDate
     * @return string
     */
    public static function weeklyReportKey(string $startDate, string $endDate): string
    {
        return "weekly_report_{$startDate}_{$endDate}";
    }

    /**
     * Generate cache key for daily report.
     * 
     * @param string $date
     * @return string
     */
    public static function dailyReportKey(string $date): string
    {
        return "daily_report_{$date}";
    }

    /**
     * Generate cache key for user report.
     * 
     * @param int $userId
     * @param int $month
     * @param int $year
     * @return string
     */
    public static function userReportKey(int $userId, int $month, int $year): string
    {
        return "user_report_{$userId}_{$month}_{$year}";
    }

    /**
     * Invalidate cache when new attendance is created.
     * 
     * This should be called in the Attendance model's "created" event.
     * 
     * @param \App\Models\Attendance $attendance
     * @return void
     */
    public static function invalidateOnCreate(\App\Models\Attendance $attendance): void
    {
        // Invalidate monthly report for the attendance date
        if ($attendance->date) {
            $month = $attendance->date->month;
            $year = $attendance->date->year;
            self::forget(self::monthlyReportKey($month, $year));
            self::forget(self::dailyReportKey($attendance->date->toDateString()));
        }

        // Invalidate weekly report
        if ($attendance->date) {
            $weekStart = $attendance->date->startOfWeek()->toDateString();
            $weekEnd = $attendance->date->endOfWeek()->toDateString();
            self::forget(self::weeklyReportKey($weekStart, $weekEnd));
        }

        // Invalidate user report
        if ($attendance->user_id && $attendance->date) {
            $month = $attendance->date->month;
            $year = $attendance->date->year;
            self::forget(self::userReportKey($attendance->user_id, $month, $year));
        }
    }

    /**
     * Invalidate cache when attendance is updated.
     * 
     * @param \App\Models\Attendance $attendance
     * @return void
     */
    public static function invalidateOnUpdate(\App\Models\Attendance $attendance): void
    {
        self::invalidateOnCreate($attendance);
    }

    /**
     * Invalidate cache when attendance is deleted.
     * 
     * @param \App\Models\Attendance $attendance
     * @return void
     */
    public static function invalidateOnDelete(\App\Models\Attendance $attendance): void
    {
        self::invalidateOnCreate($attendance);
    }

    /**
     * Get execution time of a callback in milliseconds.
     * 
     * Usage: $time = PerformanceHelper::measureTime(fn() => query)
     * 
     * @param callable $callback
     * @return float Time in milliseconds
     */
    public static function measureTime(callable $callback): float
    {
        $start = microtime(true);
        $callback();
        $end = microtime(true);
        return ($end - $start) * 1000; // Convert to milliseconds
    }

    /**
     * Log slow queries (queries taking longer than threshold).
     * 
     * @param string $query
     * @param float $executionTime Time in milliseconds
     * @param float $threshold Threshold in milliseconds (default: 1000ms)
     * @return void
     */
    public static function logSlowQuery(string $query, float $executionTime, float $threshold = 1000): void
    {
        if ($executionTime > $threshold) {
            \Log::warning('Slow Query Detected', [
                'query' => $query,
                'execution_time_ms' => $executionTime,
                'threshold_ms' => $threshold,
            ]);
        }
    }

    /**
     * Get cache stats.
     * 
     * @return array
     */
    public static function getCacheStats(): array
    {
        return [
            'driver' => config('cache.default'),
            'prefix' => config('cache.prefix'),
            'ttl' => self::DEFAULT_CACHE_DURATION,
        ];
    }
}
