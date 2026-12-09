<?php

namespace App\Events;

use App\Models\Blog;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Event: Blog Published
 * 
 * Fired when a blog post is published (status changed to 'published').
 * 
 * Listeners:
 * - InvalidateBlogCache
 * - UpdateSitemap
 * - NotifySubscribers (if newsletter integration exists)
 */
class BlogPublished
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(
        public Blog $blog
    ) {
        //
    }
}
