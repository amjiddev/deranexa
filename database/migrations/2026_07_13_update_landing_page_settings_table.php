<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('landing_page_settings', function (Blueprint $table) {
            // Add KPI Section fields
            if (!Schema::hasColumn('landing_page_settings', 'kpi_section_title')) {
                $table->string('kpi_section_title')->nullable()->after('show_kpi');
                $table->text('kpi_section_description')->nullable()->after('kpi_section_title');
                $table->json('kpi_ids')->nullable()->after('kpi_section_description');
            }

            // Add Services Section fields
            if (!Schema::hasColumn('landing_page_settings', 'services_section_title')) {
                $table->string('services_section_title')->nullable()->after('show_services');
                $table->text('services_section_description')->nullable()->after('services_section_title');
                $table->json('services_ids')->nullable()->after('services_section_description');
            }

            // Add Portfolio Section fields
            if (!Schema::hasColumn('landing_page_settings', 'portfolio_section_title')) {
                $table->string('portfolio_section_title')->nullable()->after('show_portfolio');
                $table->text('portfolio_section_description')->nullable()->after('portfolio_section_title');
                $table->json('portfolio_ids')->nullable()->after('portfolio_section_description');
            }

            // Add Testimonials Section fields
            if (!Schema::hasColumn('landing_page_settings', 'testimonials_section_title')) {
                $table->string('testimonials_section_title')->nullable()->after('show_testimonials');
                $table->text('testimonials_section_description')->nullable()->after('testimonials_section_title');
                $table->integer('testimonials_count')->default(6)->after('testimonials_section_description');
            }

            // Add Brands Section fields
            if (!Schema::hasColumn('landing_page_settings', 'brands_section_title')) {
                $table->string('brands_section_title')->nullable()->after('show_brands');
                $table->text('brands_section_description')->nullable()->after('brands_section_title');
            }

            // Add FAQ Section fields
            if (!Schema::hasColumn('landing_page_settings', 'faq_section_title')) {
                $table->string('faq_section_title')->nullable()->after('show_faq');
                $table->text('faq_section_description')->nullable()->after('faq_section_title');
                $table->json('faq_items')->nullable()->after('faq_section_description');
            }

            // Rename CTA fields to match new naming convention
            if (Schema::hasColumn('landing_page_settings', 'cta_text')) {
                $table->renameColumn('cta_text', 'hero_primary_cta_text');
            }
            if (Schema::hasColumn('landing_page_settings', 'cta_link')) {
                $table->renameColumn('cta_link', 'hero_primary_cta_link');
            }
            if (Schema::hasColumn('landing_page_settings', 'cta_secondary_text')) {
                $table->renameColumn('cta_secondary_text', 'hero_secondary_cta_text');
            }
            if (Schema::hasColumn('landing_page_settings', 'cta_secondary_link')) {
                $table->renameColumn('cta_secondary_link', 'hero_secondary_cta_link');
            }

            // Add CTA Section fields
            if (!Schema::hasColumn('landing_page_settings', 'cta_section_title')) {
                $table->string('cta_section_title')->nullable()->after('hero_secondary_cta_link');
                $table->text('cta_section_description')->nullable()->after('cta_section_title');
                $table->string('cta_button_text')->nullable()->after('cta_section_description');
                $table->string('cta_button_link')->nullable()->after('cta_button_text');
            }
        });
    }

    public function down(): void
    {
        Schema::table('landing_page_settings', function (Blueprint $table) {
            // Drop added columns
            $columns = [
                'kpi_section_title', 'kpi_section_description', 'kpi_ids',
                'services_section_title', 'services_section_description', 'services_ids',
                'portfolio_section_title', 'portfolio_section_description', 'portfolio_ids',
                'testimonials_section_title', 'testimonials_section_description', 'testimonials_count',
                'brands_section_title', 'brands_section_description',
                'faq_section_title', 'faq_section_description', 'faq_items',
                'cta_section_title', 'cta_section_description', 'cta_button_text', 'cta_button_link'
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('landing_page_settings', $column)) {
                    $table->dropColumn($column);
                }
            }

            // Rename columns back
            if (Schema::hasColumn('landing_page_settings', 'hero_primary_cta_text')) {
                $table->renameColumn('hero_primary_cta_text', 'cta_text');
            }
            if (Schema::hasColumn('landing_page_settings', 'hero_primary_cta_link')) {
                $table->renameColumn('hero_primary_cta_link', 'cta_link');
            }
            if (Schema::hasColumn('landing_page_settings', 'hero_secondary_cta_text')) {
                $table->renameColumn('hero_secondary_cta_text', 'cta_secondary_text');
            }
            if (Schema::hasColumn('landing_page_settings', 'hero_secondary_cta_link')) {
                $table->renameColumn('hero_secondary_cta_link', 'cta_secondary_link');
            }
        });
    }
};
