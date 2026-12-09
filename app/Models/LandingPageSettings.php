<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class LandingPageSettings extends Model
{
    protected $fillable = [
        // Hero Section
        'hero_title',
        'hero_description',
        'hero_image',
        'hero_mobile_image',
        'hero_primary_cta_text',
        'hero_primary_cta_link',
        'hero_secondary_cta_text',
        'hero_secondary_cta_link',
        'show_hero',

        // KPI Section
        'show_kpi',
        'kpi_section_title',
        'kpi_section_description',
        'kpi_ids',

        // Services Section
        'show_services',
        'services_section_title',
        'services_section_description',
        'services_ids',

        // Portfolio Section
        'show_portfolio',
        'portfolio_section_title',
        'portfolio_section_description',
        'portfolio_ids',

        // Testimonials Section
        'show_testimonials',
        'testimonials_section_title',
        'testimonials_section_description',
        'testimonials_count',

        // Brands Section
        'show_brands',
        'brands_section_title',
        'brands_section_description',

        // FAQ Section
        'show_faq',
        'faq_section_title',
        'faq_section_description',
        'faq_items',
        'faq_enabled',

        // CTA Section
        'cta_section_title',
        'cta_section_description',
        'cta_button_text',
        'cta_button_link',

        // General
        'sections_config',
    ];

    protected function casts(): array
    {
        return [
            'show_hero'          => 'boolean',
            'show_kpi'           => 'boolean',
            'show_services'      => 'boolean',
            'show_portfolio'     => 'boolean',
            'show_testimonials'  => 'boolean',
            'show_brands'        => 'boolean',
            'show_faq'           => 'boolean',
            'faq_enabled'        => 'boolean',
            'kpi_ids'            => 'array',
            'services_ids'       => 'array',
            'portfolio_ids'      => 'array',
            'faq_items'          => 'array',
            'testimonials_count' => 'integer',
            'sections_config'    => 'array',
        ];
    }

    // ── Cache Key ──────────────────────────────────────────
    const CACHE_KEY = 'landing_page_settings';
    const CACHE_TTL = 86400; // 24 hours

    /**
     * Get the single settings record, creating it if it doesn't exist.
     */
    public static function getInstance(): static
    {
        return static::firstOrCreate([], [
            'hero_title' => 'Elevate Your Business with DeraNexa',
            'hero_description' => 'Premium digital solutions for modern enterprises',
            'show_hero' => true,
            'show_kpi' => true,
            'show_services' => true,
            'show_portfolio' => true,
            'show_testimonials' => true,
            'show_brands' => true,
            'show_faq' => true,
        ]);
    }

    /**
     * Get cached settings or retrieve from database.
     * 
     * @return static
     */
    public static function getCached(): static
    {
        $cacheKey = self::CACHE_KEY;
        $ttl = self::CACHE_TTL;
        
        // Try to get from cache
        $cached = cache()->get($cacheKey);
        if ($cached && $cached instanceof static) {
            return $cached;
        }
        
        // Try to get from database
        try {
            $settings = static::first();
            if ($settings) {
                cache()->put($cacheKey, $settings, $ttl);
                return $settings;
            }
        } catch (\Exception $e) {
            // Database error, continue to create default
        }
        
        // Create default settings if none exist
        try {
            $settings = static::create([
                'hero_title' => 'Elevate Your Business with DeraNexa',
                'hero_description' => 'Premium digital solutions for modern enterprises',
                'show_hero' => true,
                'show_kpi' => true,
                'show_services' => true,
                'show_portfolio' => true,
                'show_testimonials' => true,
                'show_brands' => true,
                'show_faq' => true,
            ]);
            cache()->put($cacheKey, $settings, $ttl);
            return $settings;
        } catch (\Exception $e) {
            // If creation fails, return a new unsaved instance with defaults
            return new static([
                'hero_title' => 'Elevate Your Business with DeraNexa',
                'hero_description' => 'Premium digital solutions for modern enterprises',
                'show_hero' => true,
                'show_kpi' => true,
                'show_services' => true,
                'show_portfolio' => true,
                'show_testimonials' => true,
                'show_brands' => true,
                'show_faq' => true,
            ]);
        }
    }

    /**
     * Clear the cache when settings are updated.
     */
    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Boot the model - hook into saved event to clear cache.
     */
    protected static function booted(): void
    {
        static::saved(fn() => static::clearCache());
        static::updated(fn() => static::clearCache());
    }

    /**
     * Get hero image URL.
     */
    public function getHeroImageUrl(): ?string
    {
        return $this->hero_image ? asset('storage/' . $this->hero_image) : null;
    }

    /**
     * Get mobile (portrait) hero image URL, for screens <= 768px.
     * Returns null when no mobile image is set — callers fall back
     * to the desktop hero image.
     */
    public function getHeroMobileImageUrl(): ?string
    {
        return $this->hero_mobile_image ? asset('storage/' . $this->hero_mobile_image) : null;
    }

    /**
     * Get KPI items as collection.
     */
    public function getKpiItems()
    {
        if (!$this->kpi_ids || count($this->kpi_ids) === 0) {
            return collect();
        }

        return KpiSection::whereIn('id', $this->kpi_ids)
            ->where('show_on_landing', true)
            ->get();
    }

    /**
     * Get selected services.
     */
    public function getServices()
    {
        if (!$this->services_ids || count($this->services_ids) === 0) {
            return collect();
        }

        return Service::whereIn('id', $this->services_ids)
            ->where('status', 'active')
            ->limit(6)
            ->get();
    }

    /**
     * Get selected portfolios.
     */
    public function getPortfolios()
    {
        if (!$this->portfolio_ids || count($this->portfolio_ids) === 0) {
            return collect();
        }

        return CaseStudy::whereIn('id', $this->portfolio_ids)
            ->where('status', 'active')
            ->limit(6)
            ->get();
    }

    /**
     * Get testimonials for display.
     */
    public function getTestimonials()
    {
        return Testimonial::where('status', 'active')
            ->limit($this->testimonials_count ?? 6)
            ->get();
    }

    /**
     * Get brands.
     */
    public function getBrands()
    {
        return BrandWeCarry::where('status', 'active')
            ->orderBy('order')
            ->get();
    }

    /**
     * Get FAQ items.
     */
    public function getFaqItems(): array
    {
        return $this->faq_items ?? [];
    }
}

