<?php

namespace App\Observers;

use App\Models\KpiSection;
use App\Services\CacheService;

class KpiObserver
{
    public function created(KpiSection $kpi): void
    {
        CacheService::forgetContent('kpi_sections');
    }

    public function updated(KpiSection $kpi): void
    {
        CacheService::forgetContent('kpi_sections');
    }

    public function deleted(KpiSection $kpi): void
    {
        CacheService::forgetContent('kpi_sections');
    }

    public function restored(KpiSection $kpi): void
    {
        CacheService::forgetContent('kpi_sections');
    }

    public function forceDeleted(KpiSection $kpi): void
    {
        CacheService::forgetContent('kpi_sections');
    }
}
