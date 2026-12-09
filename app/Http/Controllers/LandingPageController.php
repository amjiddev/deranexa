<?php

namespace App\Http\Controllers;

use App\Models\LandingPageSettings;
use App\Models\Faq;
use Illuminate\View\View;

class LandingPageController extends Controller
{
    /**
     * Display the landing page with all cached sections.
     */
    public function index(): View
    {
        // Get cached landing page settings
        $settings = LandingPageSettings::getCached();

        // Prepare section data
        $data = [
            'settings' => $settings,
            'hero' => $this->getHeroData($settings),
            'kpis' => $settings->show_kpi ? $settings->getKpiItems() : collect(),
            'services' => $settings->show_services ? $settings->getServices() : collect(),
            'portfolios' => $settings->show_portfolio ? $settings->getPortfolios() : collect(),
            'testimonials' => $settings->show_testimonials ? $settings->getTestimonials() : collect(),
            'brands' => $settings->show_brands ? $settings->getBrands() : collect(),
            'faqItems' => $settings->show_faq ? $settings->getFaqItems() : [],
            'faqs' => $settings->show_faq ? Faq::active()->ordered()->get() : collect(),
        ];

        return view('frontend.landing', $data);
    }

    /**
     * Prepare hero section data.
     */
    private function getHeroData(LandingPageSettings $settings): array
    {
        return [
            'title' => $settings->hero_title,
            'description' => $settings->hero_description,
            'image' => $settings->hero_image,
            'primary_cta' => [
                'text' => $settings->hero_primary_cta_text,
                'link' => $settings->hero_primary_cta_link,
            ],
            'secondary_cta' => [
                'text' => $settings->hero_secondary_cta_text,
                'link' => $settings->hero_secondary_cta_link,
            ],
        ];
    }
}
