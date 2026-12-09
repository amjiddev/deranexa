<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('about_page_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('about_page_settings', 'team_subtitle')) {
                $table->string('team_subtitle')->nullable()->after('team_title');
            }
        });
    }

    public function down(): void
    {
        Schema::table('about_page_settings', function (Blueprint $table) {
            if (Schema::hasColumn('about_page_settings', 'team_subtitle')) {
                $table->dropColumn('team_subtitle');
            }
        });
    }
};
