<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BrandWeCarry;
use App\Models\KpiSection;
use App\Models\LandingPageSettings;
use App\Models\CaseStudy;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class LandingPageController extends Controller
{
    /**
     * Show the landing page CMS form.
     */
    public function edit(): View
    {
        $settings = LandingPageSettings::getInstance();

        // Load all available data for multi-select fields
        $availableKpis = KpiSection::where('show_on_landing', true)->get();
        $availableServices = Service::where('status', 'active')->get();
        $availablePortfolios = CaseStudy::where('status', 'active')->get();
        $availableTestimonials = Testimonial::where('status', 'active')->get();
        $availableBrands = BrandWeCarry::where('status', 'active')->get();

        // Get currently selected IDs
        $selectedKpis = $settings->kpi_ids ?? [];
        $selectedServices = $settings->services_ids ?? [];
        $selectedPortfolios = $settings->portfolio_ids ?? [];

        return view('admin.landing-page.edit', compact(
            'settings',
            'availableKpis',
            'availableServices',
            'availablePortfolios',
            'availableTestimonials',
            'availableBrands',
            'selectedKpis',
            'selectedServices',
            'selectedPortfolios'
        ));
    }

    /**
     * Update landing page settings.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            // Hero Section
            'hero_title'                 => ['nullable', 'string', 'max:255'],
            'hero_description'           => ['nullable', 'string'],
            'hero_image'                 => ['nullable', 'image', 'max:5120'], // 5MB
            'hero_mobile_image'          => ['nullable', 'image', 'max:5120'], // 5MB
            'hero_primary_cta_text'      => ['nullable', 'string', 'max:100'],
            'hero_secondary_cta_text'    => ['nullable', 'string', 'max:100'],
            'show_hero'                  => ['nullable', 'in:on,1,true'],

            // KPI Section
            'show_kpi'                   => ['nullable', 'in:on,1,true'],
            'kpi_section_title'          => ['nullable', 'string', 'max:255'],
            'kpi_section_description'    => ['nullable', 'string'],
            'kpi_ids'                    => ['nullable', 'array'],
            'kpi_ids.*'                  => ['integer', 'exists:kpi_sections,id'],

            // Services Section
            'show_services'              => ['nullable', 'in:on,1,true'],
            'services_section_title'     => ['nullable', 'string', 'max:255'],
            'services_section_description' => ['nullable', 'string'],
            'services_ids'               => ['nullable', 'array', 'max:6'],
            'services_ids.*'             => ['integer', 'exists:services,id'],

            // Portfolio Section
            'show_portfolio'             => ['nullable', 'in:on,1,true'],
            'portfolio_section_title'    => ['nullable', 'string', 'max:255'],
            'portfolio_section_description' => ['nullable', 'string'],
            'portfolio_ids'              => ['nullable', 'array', 'max:6'],
            'portfolio_ids.*'            => ['integer', 'exists:case_studies,id'],

            // Testimonials Section
            'show_testimonials'          => ['nullable', 'in:on,1,true'],
            'testimonials_section_title' => ['nullable', 'string', 'max:255'],
            'testimonials_section_description' => ['nullable', 'string'],
            'testimonials_count'         => ['nullable', 'integer', 'min:1', 'max:20'],

            // Brands Section
            'show_brands'                => ['nullable', 'in:on,1,true'],
            'brands_section_title'       => ['nullable', 'string', 'max:255'],
            'brands_section_description' => ['nullable', 'string'],

            // FAQ Section
            'show_faq'                   => ['nullable', 'in:on,1,true'],
            'faq_section_title'          => ['nullable', 'string', 'max:255'],
            'faq_section_description'    => ['nullable', 'string'],
            'faq_items'                  => ['nullable', 'array'],
            'faq_enabled'                => ['nullable', 'in:0,1'],

            // CTA Section
            'cta_section_title'          => ['nullable', 'string', 'max:255'],
            'cta_section_description'    => ['nullable', 'string'],
            'cta_button_text'            => ['nullable', 'string', 'max:100'],
            'cta_button_link'            => ['nullable', 'url'],
        ]);

        // Convert checkbox values (on/1/true) to proper boolean
        $booleanFields = [
            'show_hero', 'show_kpi', 'show_services', 'show_portfolio', 
            'show_testimonials', 'show_brands', 'show_faq'
        ];
        
        foreach ($booleanFields as $field) {
            $validated[$field] = !empty($validated[$field]);
        }

        // Handle faq_enabled separately (checkbox value is 0 or 1)
        $validated['faq_enabled'] = (bool) ($validated['faq_enabled'] ?? false);

        // Handle hero image upload
        if ($request->hasFile('hero_image')) {
            $path = $request->file('hero_image')->store('landing-page', 'public');
            $validated['hero_image'] = $path;
        }

        // Handle mobile hero image upload (shown on screens <= 768px)
        if ($request->hasFile('hero_mobile_image')) {
            $path = $request->file('hero_mobile_image')->store('landing-page', 'public');
            $validated['hero_mobile_image'] = $path;
        }

        // Parse FAQ items if present
        if ($request->has('faq_questions') && $request->has('faq_answers')) {
            $faqItems = [];
            $questions = $request->input('faq_questions', []);
            $answers = $request->input('faq_answers', []);

            foreach ($questions as $idx => $question) {
                if (!empty($question) && !empty($answers[$idx] ?? null)) {
                    $faqItems[] = [
                        'question' => $question,
                        'answer' => $answers[$idx],
                    ];
                }
            }
            $validated['faq_items'] = $faqItems;
        }

        // Default testimonials count
        if (!$validated['testimonials_count']) {
            $validated['testimonials_count'] = 6;
        }

        // Get or create settings and update
        $settings = LandingPageSettings::getInstance();

        // Defence in depth for the 2026-12-09 HTTP 500: the live
        // landing_page_settings table was missing columns the form saves
        // (e.g. hero_primary_cta_text), which made $settings->update()
        // throw a QueryException and lose the hero image upload. The
        // migration 2026_12_09_000001 adds the missing columns, but if the
        // table ever drifts again, only save columns that actually exist
        // instead of failing the whole request.
        $existingColumns = Schema::getColumnListing('landing_page_settings');
        $validated = array_intersect_key($validated, array_flip($existingColumns));

        $settings->update($validated);

        // Cache will be cleared automatically via the model's booted() method
        return redirect()->back()
            ->with('success', 'Landing page settings updated successfully.');
    }

    /**
     * Toggle a specific section's visibility.
     */
    public function toggleSection(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'section' => ['required', 'string', 'in:hero,kpi,services,portfolio,testimonials,brands,faq'],
        ]);

        $settings = LandingPageSettings::getInstance();
        $showField = 'show_' . $validated['section'];

        $settings->update([
            $showField => !$settings->{$showField},
        ]);

        $status = $settings->{$showField} ? 'shown' : 'hidden';

        return redirect()->back()
            ->with('success', ucfirst($validated['section']) . ' section ' . $status . '.');
    }

    /**
     * Publish/unpublish landing page.
     */
    public function publish(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'published' => ['boolean'],
        ]);

        $settings = LandingPageSettings::getInstance();
        $settings->update([
            'sections_config' => array_merge(
                $settings->sections_config ?? [],
                ['published' => $validated['published']]
            ),
        ]);

        $status = $validated['published'] ? 'published' : 'unpublished';

        return redirect()->back()
            ->with('success', 'Landing page ' . $status . '.');
    }
}

