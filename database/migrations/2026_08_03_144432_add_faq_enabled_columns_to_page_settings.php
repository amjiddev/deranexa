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
        Schema::table('landing_page_settings', function (Blueprint $table) {
            $table->boolean('faq_enabled')->default(false)->after('updated_at');
        });

        Schema::table('blog_page_settings', function (Blueprint $table) {
            $table->boolean('faq_enabled')->default(false)->after('updated_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('landing_page_settings', function (Blueprint $table) {
            $table->dropColumn('faq_enabled');
        });

        Schema::table('blog_page_settings', function (Blueprint $table) {
            $table->dropColumn('faq_enabled');
        });
    }
};
