<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Responsive hero images: add a separate mobile (portrait) hero image
 * column for the `terms_and_conditions` table.
 *
 * The desktop hero image stays as-is. When `hero_mobile_image` /
 * `background_mobile_image` is set, screens <= 768px use it instead of
 * the desktop image (see resources/views/components/hero.blade.php);
 * when it is empty the desktop image is used, so pages without a mobile
 * image keep working unchanged.
 *
 * Idempotent: the column is only added when it does not already exist.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('terms_and_conditions')) {
            return;
        }

        if (Schema::hasColumn('terms_and_conditions', 'hero_mobile_image')) {
            return;
        }

        Schema::table('terms_and_conditions', function (Blueprint $table) {
            $table->string('hero_mobile_image')->nullable();
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('terms_and_conditions') && Schema::hasColumn('terms_and_conditions', 'hero_mobile_image')) {
            Schema::table('terms_and_conditions', function (Blueprint $table) {
                $table->dropColumn('hero_mobile_image');
            });
        }
    }
};
