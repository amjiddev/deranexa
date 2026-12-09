<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Responsive hero images: add a separate mobile (portrait) hero image
 * column for the `privacy_policies` table.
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
        if (!Schema::hasTable('privacy_policies')) {
            return;
        }

        if (Schema::hasColumn('privacy_policies', 'hero_mobile_image')) {
            return;
        }

        Schema::table('privacy_policies', function (Blueprint $table) {
            $table->string('hero_mobile_image')->nullable();
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('privacy_policies') && Schema::hasColumn('privacy_policies', 'hero_mobile_image')) {
            Schema::table('privacy_policies', function (Blueprint $table) {
                $table->dropColumn('hero_mobile_image');
            });
        }
    }
};
