<?php

namespace App\Observers;

use App\Models\Portfolio;
use App\Services\CacheService;

class PortfolioObserver
{
    /**
     * Handle the Portfolio "created" event.
     */
    public function created(Portfolio $portfolio): void
    {
        $this->clearPortfolioCaches();
    }

    /**
     * Handle the Portfolio "updated" event.
     */
    public function updated(Portfolio $portfolio): void
    {
        $this->clearPortfolioCaches();
    }

    /**
     * Handle the Portfolio "deleted" event.
     */
    public function deleted(Portfolio $portfolio): void
    {
        $this->clearPortfolioCaches();
    }

    /**
     * Handle the Portfolio "restored" event.
     */
    public function restored(Portfolio $portfolio): void
    {
        $this->clearPortfolioCaches();
    }

    /**
     * Handle the Portfolio "force deleted" event.
     */
    public function forceDeleted(Portfolio $portfolio): void
    {
        $this->clearPortfolioCaches();
    }

    /**
     * Clear portfolio-related caches
     */
    private function clearPortfolioCaches(): void
    {
        CacheService::forgetMultiple([
            CacheService::CACHE_KEYS['portfolio_items'],
            'portfolio_items_limit_6',
            'portfolio_items_limit_12',
            'portfolio_items_limit_3',
        ]);
    }
}