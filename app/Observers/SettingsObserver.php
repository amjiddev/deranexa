<?php

namespace App\Observers;

use App\Services\CacheService;
use Illuminate\Database\Eloquent\Model;

class SettingsObserver
{
    /**
     * Handle the model "created" event.
     */
    public function created(Model $model): void
    {
        $this->clearSettingsCaches($model);
    }

    /**
     * Handle the model "updated" event.
     */
    public function updated(Model $model): void
    {
        $this->clearSettingsCaches($model);
    }

    /**
     * Handle the model "deleted" event.
     */
    public function deleted(Model $model): void
    {
        $this->clearSettingsCaches($model);
    }

    /**
     * Handle the model "restored" event.
     */
    public function restored(Model $model): void
    {
        $this->clearSettingsCaches($model);
    }

    /**
     * Handle the model "force deleted" event.
     */
    public function forceDeleted(Model $model): void
    {
        $this->clearSettingsCaches($model);
    }

    /**
     * Clear settings-related caches based on model type
     */
    private function clearSettingsCaches(Model $model): void
    {
        $modelClass = get_class($model);
        $cacheKey = null;

        switch ($modelClass) {
            case 'App\Models\GeneralSetting':
                $cacheKey = CacheService::CACHE_KEYS['general_settings'];
                break;
            case 'App\Models\LandingPageSettings':
                $cacheKey = CacheService::CACHE_KEYS['landing_page_settings'];
                break;
            case 'App\Models\AboutPageSettings':
                $cacheKey = CacheService::CACHE_KEYS['about_page_settings'];
                break;
            case 'App\Models\ContactPageSettings':
                $cacheKey = CacheService::CACHE_KEYS['contact_page_settings'];
                break;
        }

        if ($cacheKey) {
            CacheService::forget($cacheKey);
        }
    }
}