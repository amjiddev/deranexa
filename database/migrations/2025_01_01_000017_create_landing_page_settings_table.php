<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('landing_page_settings', function (Blueprint $table) {
            $table->id();

            // ── Hero Section ────────────────────────────────────
            $table->string('hero_title')->nullable();
            $table->text('hero_description')->nullable();
            $table->string('hero_image')->nullable();
            $table->string('hero_primary_cta_text')->nullable();
            $table->string('hero_primary_cta_link')->nullable();
            $table->string('hero_secondary_cta_text')->nullable();
            $table->string('hero_secondary_cta_link')->nullable();
            $table->boolean('show_hero')->default(true);

            // ── KPI Section ─────────────────────────────────────
            $table->boolean('show_kpi')->default(true);
            $table->string('kpi_section_title')->nullable();
            $table->text('kpi_section_description')->nullable();
            $table->json('kpi_ids')->nullable(); // Array of selected KPI IDs

            // ── Services Section ────────────────────────────────
            $table->boolean('show_services')->default(true);
            $table->string('services_section_title')->nullable();
            $table->text('services_section_description')->nullable();
            $table->json('services_ids')->nullable(); // Array of selected service IDs

            // ── Portfolio Section ───────────────────────────────
            $table->boolean('show_portfolio')->default(true);
            $table->string('portfolio_section_title')->nullable();
            $table->text('portfolio_section_description')->nullable();
            $table->json('portfolio_ids')->nullable(); // Array of selected portfolio IDs

            // ── Testimonials Section ────────────────────────────
            $table->boolean('show_testimonials')->default(true);
            $table->string('testimonials_section_title')->nullable();
            $table->text('testimonials_section_description')->nullable();
            $table->integer('testimonials_count')->default(6);

            // ── Brands Section ──────────────────────────────────
            $table->boolean('show_brands')->default(true);
            $table->string('brands_section_title')->nullable();
            $table->text('brands_section_description')->nullable();

            // ── FAQ Section ─────────────────────────────────────
            $table->boolean('show_faq')->default(true);
            $table->string('faq_section_title')->nullable();
            $table->text('faq_section_description')->nullable();
            $table->json('faq_items')->nullable(); // Array of FAQ items (question + answer)

            // ── CTA Section ─────────────────────────────────────
            $table->string('cta_section_title')->nullable();
            $table->text('cta_section_description')->nullable();
            $table->string('cta_button_text')->nullable();
            $table->string('cta_button_link')->nullable();

            // ── General ──────────────────────────────────────────
            $table->json('sections_config')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('landing_page_settings');
    }
};
