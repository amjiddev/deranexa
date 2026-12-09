<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fix the Home / Landing Page CMS save failure (HTTP 500):
 *
 *   SQLSTATE[42S22]: Column not found: 1054 Unknown column
 *   'hero_primary_cta_text' in 'SET' — Admin\LandingPageController@update
 *
 * The live `landing_page_settings` table was created before some of these
 * columns existed (or the creating migration never ran against it), so the
 * admin update — which mass-assigns every validated field — failed on the
 * first missing column and the hero image upload was lost with it.
 *
 * This migration adds, idempotently, EVERY column the landing-page admin
 * form can save (see App\Models\LandingPageSettings::$fillable and
 * Admin\LandingPageController::update()). Each column is only added when
 * it does not already exist, so the migration is safe to run on a database
 * that already has some (or all) of them, and safe to re-run.
 */
return new class extends Migration
{
    /**
     * column => [type, options]
     *
     * @var array<string, array{0: string, 1: array}>
     */
    protected array $columns = [
        // Hero Section
        'hero_title'                   => ['string', ['nullable' => true]],
        'hero_description'             => ['text', ['nullable' => true]],
        'hero_image'                   => ['string', ['nullable' => true]],
        'hero_primary_cta_text'        => ['string', ['nullable' => true]],
        'hero_primary_cta_link'        => ['string', ['nullable' => true]],
        'hero_secondary_cta_text'      => ['string', ['nullable' => true]],
        'hero_secondary_cta_link'      => ['string', ['nullable' => true]],
        'show_hero'                    => ['boolean', ['default' => true]],

        // KPI Section
        'show_kpi'                     => ['boolean', ['default' => true]],
        'kpi_section_title'            => ['string', ['nullable' => true]],
        'kpi_section_description'      => ['text', ['nullable' => true]],
        'kpi_ids'                      => ['json', ['nullable' => true]],

        // Services Section
        'show_services'                => ['boolean', ['default' => true]],
        'services_section_title'       => ['string', ['nullable' => true]],
        'services_section_description' => ['text', ['nullable' => true]],
        'services_ids'                 => ['json', ['nullable' => true]],

        // Portfolio Section
        'show_portfolio'               => ['boolean', ['default' => true]],
        'portfolio_section_title'      => ['string', ['nullable' => true]],
        'portfolio_section_description' => ['text', ['nullable' => true]],
        'portfolio_ids'                => ['json', ['nullable' => true]],

        // Testimonials Section
        'show_testimonials'            => ['boolean', ['default' => true]],
        'testimonials_section_title'   => ['string', ['nullable' => true]],
        'testimonials_section_description' => ['text', ['nullable' => true]],
        'testimonials_count'           => ['integer', ['default' => 6]],

        // Brands Section
        'show_brands'                  => ['boolean', ['default' => true]],
        'brands_section_title'         => ['string', ['nullable' => true]],
        'brands_section_description'   => ['text', ['nullable' => true]],

        // FAQ Section
        'show_faq'                     => ['boolean', ['default' => true]],
        'faq_section_title'            => ['string', ['nullable' => true]],
        'faq_section_description'      => ['text', ['nullable' => true]],
        'faq_items'                    => ['json', ['nullable' => true]],
        'faq_enabled'                  => ['boolean', ['default' => false]],

        // CTA Section
        'cta_section_title'            => ['string', ['nullable' => true]],
        'cta_section_description'      => ['text', ['nullable' => true]],
        'cta_button_text'              => ['string', ['nullable' => true]],
        'cta_button_link'              => ['string', ['nullable' => true]],

        // General
        'sections_config'              => ['json', ['nullable' => true]],
    ];

    public function up(): void
    {
        if (!Schema::hasTable('landing_page_settings')) {
            return;
        }

        Schema::table('landing_page_settings', function (Blueprint $table) {
            foreach ($this->columns as $column => [$type, $options]) {
                if (Schema::hasColumn('landing_page_settings', $column)) {
                    continue;
                }

                $definition = $table->{$type}($column);

                if ($options['nullable'] ?? false) {
                    $definition->nullable();
                }

                if (array_key_exists('default', $options)) {
                    $definition->default($options['default']);
                }
            }
        });
    }

    public function down(): void
    {
        // Intentionally a no-op: these columns are part of the settings
        // schema and must not be dropped by rolling this fix back.
    }
};
