<?php

namespace App\Observers;

use App\Models\Testimonial;
use App\Services\CacheService;

class TestimonialObserver
{
    /**
     * Handle the Testimonial "created" event.
     */
    public function created(Testimonial $testimonial): void
    {
        $this->clearTestimonialCaches();
    }

    /**
     * Handle the Testimonial "updated" event.
     */
    public function updated(Testimonial $testimonial): void
    {
        $this->clearTestimonialCaches();
    }

    /**
     * Handle the Testimonial "deleted" event.
     */
    public function deleted(Testimonial $testimonial): void
    {
        $this->clearTestimonialCaches();
    }

    /**
     * Handle the Testimonial "restored" event.
     */
    public function restored(Testimonial $testimonial): void
    {
        $this->clearTestimonialCaches();
    }

    /**
     * Handle the Testimonial "force deleted" event.
     */
    public function forceDeleted(Testimonial $testimonial): void
    {
        $this->clearTestimonialCaches();
    }

    /**
     * Clear testimonial-related caches
     */
    private function clearTestimonialCaches(): void
    {
        CacheService::forget(CacheService::CACHE_KEYS['testimonials']);
    }
}