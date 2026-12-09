<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('general_settings', function (Blueprint $table) {
            // Add hero image columns for main pages
            if (!Schema::hasColumn('general_settings', 'blog_hero_image')) {
                $table->string('blog_hero_image')->nullable()->after('meta_description');
            }
            if (!Schema::hasColumn('general_settings', 'services_hero_image')) {
                $table->string('services_hero_image')->nullable()->after('blog_hero_image');
            }
            if (!Schema::hasColumn('general_settings', 'portfolio_hero_image')) {
                $table->string('portfolio_hero_image')->nullable()->after('services_hero_image');
            }
        });
    }

    public function down(): void
    {
        Schema::table('general_settings', function (Blueprint $table) {
            $columns = ['blog_hero_image', 'services_hero_image', 'portfolio_hero_image'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('general_settings', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
