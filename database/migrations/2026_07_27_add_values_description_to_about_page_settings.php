<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('about_page_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('about_page_settings', 'values_description')) {
                $table->text('values_description')->nullable()->after('values_content');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('about_page_settings', function (Blueprint $table) {
            if (Schema::hasColumn('about_page_settings', 'values_description')) {
                $table->dropColumn('values_description');
            }
        });
    }
};
