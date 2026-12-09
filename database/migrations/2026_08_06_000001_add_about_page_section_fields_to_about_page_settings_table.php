<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('about_page_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('about_page_settings', 'engagement_title')) {
                $table->string('engagement_title')->nullable()->after('engagement_content');
            }
            if (!Schema::hasColumn('about_page_settings', 'engagement_subtitle')) {
                $table->string('engagement_subtitle')->nullable()->after('engagement_title');
            }
            if (!Schema::hasColumn('about_page_settings', 'values_title')) {
                $table->string('values_title')->nullable()->after('values_description');
            }
            if (!Schema::hasColumn('about_page_settings', 'values_subtitle')) {
                $table->string('values_subtitle')->nullable()->after('values_title');
            }
            if (!Schema::hasColumn('about_page_settings', 'values_bottom_message')) {
                $table->text('values_bottom_message')->nullable()->after('values_subtitle');
            }
        });
    }

    public function down(): void
    {
        Schema::table('about_page_settings', function (Blueprint $table) {
            if (Schema::hasColumn('about_page_settings', 'engagement_title')) {
                $table->dropColumn('engagement_title');
            }
            if (Schema::hasColumn('about_page_settings', 'engagement_subtitle')) {
                $table->dropColumn('engagement_subtitle');
            }
            if (Schema::hasColumn('about_page_settings', 'values_title')) {
                $table->dropColumn('values_title');
            }
            if (Schema::hasColumn('about_page_settings', 'values_subtitle')) {
                $table->dropColumn('values_subtitle');
            }
            if (Schema::hasColumn('about_page_settings', 'values_bottom_message')) {
                $table->dropColumn('values_bottom_message');
            }
        });
    }
};
