<?php

namespace App\Observers;

use App\Models\Service;
use App\Services\CacheService;

class ServiceObserver
{
    /**
     * Handle the Service "created" event.
     */
    public function created(Service $service): void
    {
        $this->clearServiceCaches();
    }

    /**
     * Handle the Service "updated" event.
     */
    public function updated(Service $service): void
    {
        $this->clearServiceCaches();
    }

    /**
     * Handle the Service "deleted" event.
     */
    public function deleted(Service $service): void
    {
        $this->clearServiceCaches();
    }

    /**
     * Handle the Service "restored" event.
     */
    public function restored(Service $service): void
    {
        $this->clearServiceCaches();
    }

    /**
     * Handle the Service "force deleted" event.
     */
    public function forceDeleted(Service $service): void
    {
        $this->clearServiceCaches();
    }

    /**
     * Clear all service-related caches
     */
    private function clearServiceCaches(): void
    {
        CacheService::forgetMultiple([
            CacheService::CACHE_KEYS['services_with_subservices'],
            'featured_services',
        ]);
    }
}