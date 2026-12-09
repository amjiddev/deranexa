<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('portfolio_page_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('portfolio_page_settings', 'hero_title')) {
                $table->string('hero_title')->nullable()->after('page_title');
            }
            if (!Schema::hasColumn('portfolio_page_settings', 'hero_description')) {
                $table->text('hero_description')->nullable()->after('hero_title');
            }
            if (!Schema::hasColumn('portfolio_page_settings', 'hero_image')) {
                $table->string('hero_image')->nullable()->after('hero_description');
            }
        });
    }

    public function down(): void
    {
        Schema::table('portfolio_page_settings', function (Blueprint $table) {
            $table->dropColumn(['hero_title', 'hero_description', 'hero_image']);
        });
    }
};
