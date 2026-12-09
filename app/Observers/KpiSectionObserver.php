<?php

namespace App\Observers;

use App\Models\KpiSection;
use App\Services\CacheService;

class KpiSectionObserver
{
    /**
     * Handle the KpiSection "created" event.
     */
    public function created(KpiSection $kpiSection): void
    {
        $this->clearKpiCaches();
    }

    /**
     * Handle the KpiSection "updated" event.
     */
    public function updated(KpiSection $kpiSection): void
    {
        $this->clearKpiCaches();
    }

    /**
     * Handle the KpiSection "deleted" event.
     */
    public function deleted(KpiSection $kpiSection): void
    {
        $this->clearKpiCaches();
    }

    /**
     * Handle the KpiSection "restored" event.
     */
    public function restored(KpiSection $kpiSection): void
    {
        $this->clearKpiCaches();
    }

    /**
     * Handle the KpiSection "force deleted" event.
     */
    public function forceDeleted(KpiSection $kpiSection): void
    {
        $this->clearKpiCaches();
    }

    /**
     * Clear KPI-related caches
     */
    private function clearKpiCaches(): void
    {
        CacheService::forget(CacheService::CACHE_KEYS['kpi_sections']);
    }
}