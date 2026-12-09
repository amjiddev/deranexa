<?php

namespace App\Jobs;

use App\Services\CacheService;
use App\Services\QueryCacheService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

/**
 * Job: Warm Application Cache
 * 
 * This job warms up frequently accessed data in the cache to improve
 * initial page load performance after deployment or cache flush.
 * 
 * Queue: default
 * Timeout: 300 seconds (5 minutes)
 * Retries: 1 time
 */
class WarmCache implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 1;
    public $timeout = 300;

    public function __construct()
    {
        $this->onQueue('default');
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            \Log::info('Starting cache warming process...');

            $startTime = microtime(true);
            $warmedCount = 0;

            // Warm general settings
            try {
                \App\Models\GeneralSetting::first();
                $warmedCount++;
                \Log::debug('✓ Warmed: General Settings');
            } catch (\Exception $e) {
                \Log::warning('Failed to warm general settings', ['error' => $e->getMessage()]);
            }

            // Warm landing page settings
            try {
                \App\Models\LandingPageSettings::first();
                $warmedCount++;
                \Log::debug('✓ Warmed: Landing Page Settings');
            } catch (\Exception $e) {
                \Log::warning('Failed to warm landing page settings', ['error' => $e->getMessage()]);
            }

            // Warm about page settings
            try {
                \App\Models\AboutPageSettings::first();
                $warmedCount++;
                \Log::debug('✓ Warmed: About Page Settings');
            } catch (\Exception $e) {
                \Log::warning('Failed to warm about page settings', ['error' => $e->getMessage()]);
            }

            // Warm contact page settings
            try {
                \App\Models\ContactPageSettings::first();
                $warmedCount++;
                \Log::debug('✓ Warmed: Contact Page Settings');
            } catch (\Exception $e) {
                \Log::warning('Failed to warm contact page settings', ['error' => $e->getMessage()]);
            }

            // Warm services with subservices
            try {
                if (class_exists(\App\Services\QueryCacheService::class)) {
                    QueryCacheService::getServicesWithSubservices();
                    $warmedCount++;
                    \Log::debug('✓ Warmed: Services with Subservices');
                }
            } catch (\Exception $e) {
                \Log::warning('Failed to warm services', ['error' => $e->getMessage()]);
            }

            // Warm testimonials
            try {
                if (class_exists(\App\Services\QueryCacheService::class)) {
                    QueryCacheService::getTestimonials();
                    $warmedCount++;
                    \Log::debug('✓ Warmed: Testimonials');
                }
            } catch (\Exception $e) {
                \Log::warning('Failed to warm testimonials', ['error' => $e->getMessage()]);
            }

            // Warm blog categories
            try {
                if (class_exists(\App\Services\QueryCacheService::class)) {
                    QueryCacheService::getBlogCategories();
                    $warmedCount++;
                    \Log::debug('✓ Warmed: Blog Categories');
                }
            } catch (\Exception $e) {
                \Log::warning('Failed to warm blog categories', ['error' => $e->getMessage()]);
            }

            // Warm portfolio categories
            try {
                if (class_exists(\App\Services\QueryCacheService::class)) {
                    QueryCacheService::getPortfolioCategories();
                    $warmedCount++;
                    \Log::debug('✓ Warmed: Portfolio Categories');
                }
            } catch (\Exception $e) {
                \Log::warning('Failed to warm portfolio categories', ['error' => $e->getMessage()]);
            }

            // Warm KPI sections
            try {
                if (class_exists(\App\Services\QueryCacheService::class)) {
                    QueryCacheService::getKpiSections();
                    $warmedCount++;
                    \Log::debug('✓ Warmed: KPI Sections');
                }
            } catch (\Exception $e) {
                \Log::warning('Failed to warm KPI sections', ['error' => $e->getMessage()]);
            }

            // Warm brands
            try {
                \App\Models\BrandWeCarry::where('status', 'active')->get();
                $warmedCount++;
                \Log::debug('✓ Warmed: Brands');
            } catch (\Exception $e) {
                \Log::warning('Failed to warm brands', ['error' => $e->getMessage()]);
            }

            // Warm team members
            try {
                \App\Models\Team::where('status', 'active')->orderBy('order')->get();
                $warmedCount++;
                \Log::debug('✓ Warmed: Team Members');
            } catch (\Exception $e) {
                \Log::warning('Failed to warm team members', ['error' => $e->getMessage()]);
            }

            $duration = round((microtime(true) - $startTime) * 1000, 2);

            \Log::info('✓ Cache warming completed', [
                'items_warmed' => $warmedCount,
                'duration_ms' => $duration,
            ]);
        } catch (\Exception $e) {
            \Log::error('✗ Cache warming failed', [
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        \Log::error('✗ Cache warming job failed', [
            'error' => $exception->getMessage(),
        ]);
    }
}
