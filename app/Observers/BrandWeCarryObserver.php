<?php

namespace App\Observers;

use App\Models\BrandWeCarry;
use App\Services\CacheService;

class BrandWeCarryObserver
{
    /**
     * Handle the BrandWeCarry "created" event.
     */
    public function created(BrandWeCarry $brand): void
    {
        $this->clearBrandCaches();
    }

    /**
     * Handle the BrandWeCarry "updated" event.
     */
    public function updated(BrandWeCarry $brand): void
    {
        $this->clearBrandCaches();
    }

    /**
     * Handle the BrandWeCarry "deleted" event.
     */
    public function deleted(BrandWeCarry $brand): void
    {
        $this->clearBrandCaches();
    }

    /**
     * Handle the BrandWeCarry "restored" event.
     */
    public function restored(BrandWeCarry $brand): void
    {
        $this->clearBrandCaches();
    }

    /**
     * Handle the BrandWeCarry "force deleted" event.
     */
    public function forceDeleted(BrandWeCarry $brand): void
    {
        $this->clearBrandCaches();
    }

    /**
     * Clear brand-related caches
     */
    private function clearBrandCaches(): void
    {
        CacheService::forget(CacheService::CACHE_KEYS['brands']);
    }
}