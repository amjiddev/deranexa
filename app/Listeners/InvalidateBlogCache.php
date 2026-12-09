<?php

namespace App\Listeners;

use App\Events\BlogPublished;
use App\Services\CacheService;
use Illuminate\Contracts\Queue\ShouldQueue;

/**
 * Listener: Invalidate Blog Cache
 * 
 * Clears blog-related cache when a blog is published.
 */
class InvalidateBlogCache implements ShouldQueue
{
    public $queue = 'listeners';

    /**
     * Handle the event.
     */
    public function handle(BlogPublished $event): void
    {
        \Log::info('Invalidating blog cache', [
            'blog_id' => $event->blog->id,
            'title' => $event->blog->title,
        ]);

        try {
            // Clear blog-related caches
            CacheService::forgetContent('blogs');
            CacheService::forget('blog_categories');
            CacheService::forget("blog:{$event->blog->id}");
            CacheService::forget("blog:{$event->blog->slug}");

            \Log::info('✓ Blog cache invalidated successfully');
        } catch (\Exception $e) {
            \Log::error('Failed to invalidate blog cache', [
                'error' => $e->getMessage(),
            ]);
        }
    }
}
