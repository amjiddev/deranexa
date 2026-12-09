<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\Category;
use App\Models\Portfolio;
use App\Models\BrandWeCarry;
use App\Models\KpiSection;
use App\Models\Blog;
use App\Models\Team;
use App\Models\GeneralSetting;
use App\Models\LandingPageSettings;
use App\Observers\ServiceObserver;
use App\Observers\TestimonialObserver;
use App\Observers\CategoryObserver;
use App\Observers\PortfolioObserver;
use App\Observers\BrandWeCarryObserver;
use App\Observers\KpiSectionObserver;
use App\Observers\BlogObserver;
use App\Observers\TeamObserver;
use App\Observers\SettingsObserver;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Fix MySQL key length issue for older MySQL versions
        \Illuminate\Database\Schema\Builder::defaultStringLength(191);
        
        // Use utf8 to support longer indexes
        \Illuminate\Database\Schema\Builder::morphUsingUlids();

        // Super-admin bypasses ALL Gate checks (permissions, policies, etc.)
        Gate::before(function ($user, $ability) {
            if ($user->hasRole('super_admin')) {
                return true;
            }
        });

        // Use Bootstrap 5 pagination views
        \Illuminate\Pagination\Paginator::useBootstrapFive();

        // Register model observers for cache invalidation
        Service::observe(ServiceObserver::class);
        Testimonial::observe(TestimonialObserver::class);
        Category::observe(CategoryObserver::class);
        Portfolio::observe(PortfolioObserver::class);
        BrandWeCarry::observe(BrandWeCarryObserver::class);
        KpiSection::observe(KpiSectionObserver::class);
        Blog::observe(BlogObserver::class);
        Team::observe(TeamObserver::class);
        
        // Settings models observers
        GeneralSetting::observe(SettingsObserver::class);
        LandingPageSettings::observe(SettingsObserver::class);

        // Register event listeners for optimized queue processing
        \Illuminate\Support\Facades\Event::listen(
            \App\Events\ContactInquiryReceived::class,
            \App\Listeners\SendContactInquiryEmails::class
        );
        
        \Illuminate\Support\Facades\Event::listen(
            \App\Events\ProjectRequestReceived::class,
            \App\Listeners\SendProjectRequestEmails::class
        );
        
        \Illuminate\Support\Facades\Event::listen(
            \App\Events\BlogPublished::class,
            \App\Listeners\InvalidateBlogCache::class
        );
    }
}
