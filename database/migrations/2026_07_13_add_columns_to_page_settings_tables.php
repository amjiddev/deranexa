<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add columns to services_page_settings
        Schema::table('services_page_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('services_page_settings', 'hero_image')) {
                $table->string('hero_image')->nullable();
                $table->string('section_title')->nullable();
                $table->text('section_description')->nullable();
            }
        });

        // Add columns to portfolio_page_settings
        Schema::table('portfolio_page_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('portfolio_page_settings', 'hero_image')) {
                $table->string('hero_image')->nullable();
                $table->string('section_title')->nullable();
                $table->text('section_description')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('services_page_settings', function (Blueprint $table) {
            if (Schema::hasColumn('services_page_settings', 'hero_image')) {
                $table->dropColumn(['hero_image', 'section_title', 'section_description']);
            }
        });

        Schema::table('portfolio_page_settings', function (Blueprint $table) {
            if (Schema::hasColumn('portfolio_page_settings', 'hero_image')) {
                $table->dropColumn(['hero_image', 'section_title', 'section_description']);
            }
        });
    }
};
