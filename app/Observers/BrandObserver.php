<?php

namespace App\Observers;

use App\Models\BrandWeCarry;
use App\Services\CacheService;

class BrandObserver
{
    public function created(BrandWeCarry $brand): void
    {
        CacheService::forgetContent('brands');
    }

    public function updated(BrandWeCarry $brand): void
    {
        CacheService::forgetContent('brands');
    }

    public function deleted(BrandWeCarry $brand): void
    {
        CacheService::forgetContent('brands');
    }

    public function restored(BrandWeCarry $brand): void
    {
        CacheService::forgetContent('brands');
    }

    public function forceDeleted(BrandWeCarry $brand): void
    {
        CacheService::forgetContent('brands');
    }
}
