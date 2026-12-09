<?php

namespace App\Observers;

use App\Models\Category;
use App\Services\CacheService;

class CategoryObserver
{
    /**
     * Handle the Category "created" event.
     */
    public function created(Category $category): void
    {
        $this->clearCategoryCaches($category);
    }

    /**
     * Handle the Category "updated" event.
     */
    public function updated(Category $category): void
    {
        $this->clearCategoryCaches($category);
    }

    /**
     * Handle the Category "deleted" event.
     */
    public function deleted(Category $category): void
    {
        $this->clearCategoryCaches($category);
    }

    /**
     * Handle the Category "restored" event.
     */
    public function restored(Category $category): void
    {
        $this->clearCategoryCaches($category);
    }

    /**
     * Handle the Category "force deleted" event.
     */
    public function forceDeleted(Category $category): void
    {
        $this->clearCategoryCaches($category);
    }

    /**
     * Clear category-related caches
     */
    private function clearCategoryCaches(Category $category): void
    {
        $cachesToClear = [];

        if ($category->type === 'blog') {
            $cachesToClear[] = CacheService::CACHE_KEYS['blog_categories'];
        }

        if ($category->type === 'portfolio') {
            $cachesToClear[] = CacheService::CACHE_KEYS['portfolio_categories'];
        }

        if (!empty($cachesToClear)) {
            CacheService::forgetMultiple($cachesToClear);
        }
    }
}