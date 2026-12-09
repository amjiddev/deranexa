<?php

namespace App\Observers;

use App\Models\Blog;
use App\Services\CacheService;

class BlogObserver
{
    /**
     * Handle the Blog "created" event.
     */
    public function created(Blog $blog): void
    {
        $this->clearBlogCaches();
    }

    /**
     * Handle the Blog "updated" event.
     */
    public function updated(Blog $blog): void
    {
        $this->clearBlogCaches();
    }

    /**
     * Handle the Blog "deleted" event.
     */
    public function deleted(Blog $blog): void
    {
        $this->clearBlogCaches();
    }

    /**
     * Handle the Blog "restored" event.
     */
    public function restored(Blog $blog): void
    {
        $this->clearBlogCaches();
    }

    /**
     * Handle the Blog "force deleted" event.
     */
    public function forceDeleted(Blog $blog): void
    {
        $this->clearBlogCaches();
    }

    /**
     * Clear blog-related caches
     */
    private function clearBlogCaches(): void
    {
        CacheService::forgetMultiple([
            'recent_blog_posts_6',
            'recent_blog_posts_3',
            'recent_blog_posts_12',
        ]);
    }
}