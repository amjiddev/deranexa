<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('landing_page_settings', function (Blueprint $table) {
            // Add show_hero column after hero_image if it doesn't exist
            if (!Schema::hasColumn('landing_page_settings', 'show_hero')) {
                $table->boolean('show_hero')->default(true)->after('hero_image');
            }
        });
    }

    public function down(): void
    {
        Schema::table('landing_page_settings', function (Blueprint $table) {
            if (Schema::hasColumn('landing_page_settings', 'show_hero')) {
                $table->dropColumn('show_hero');
            }
        });
    }
};
