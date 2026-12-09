<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('general_settings', function (Blueprint $table) {
            $table->string('google_analytics_id', 100)->nullable();
            $table->string('clarity_project_id', 100)->nullable();
            $table->string('adsense_client_id', 100)->nullable();
            $table->string('adsense_slot_homepage', 100)->nullable();
            $table->string('adsense_slot_sidebar', 100)->nullable();
            $table->string('adsense_slot_footer', 100)->nullable();
            $table->string('og_image')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('general_settings', function (Blueprint $table) {
            $table->dropColumn([
                'google_analytics_id',
                'clarity_project_id',
                'adsense_client_id',
                'adsense_slot_homepage',
                'adsense_slot_sidebar',
                'adsense_slot_footer',
                'og_image',
            ]);
        });
    }
};
