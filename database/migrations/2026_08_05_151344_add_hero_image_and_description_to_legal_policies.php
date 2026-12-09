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
        // Add fields to privacy_policies table
        if (Schema::hasTable('privacy_policies')) {
            Schema::table('privacy_policies', function (Blueprint $table) {
                if (!Schema::hasColumn('privacy_policies', 'hero_image')) {
                    $table->string('hero_image')->nullable()->after('title');
                }
                if (!Schema::hasColumn('privacy_policies', 'description')) {
                    $table->text('description')->nullable()->after('hero_image');
                }
            });
        }

        // Add fields to terms_and_conditions table
        if (Schema::hasTable('terms_and_conditions')) {
            Schema::table('terms_and_conditions', function (Blueprint $table) {
                if (!Schema::hasColumn('terms_and_conditions', 'hero_image')) {
                    $table->string('hero_image')->nullable()->after('title');
                }
                if (!Schema::hasColumn('terms_and_conditions', 'description')) {
                    $table->text('description')->nullable()->after('hero_image');
                }
            });
        }

        // Add fields to disclaimers table
        if (Schema::hasTable('disclaimers')) {
            Schema::table('disclaimers', function (Blueprint $table) {
                if (!Schema::hasColumn('disclaimers', 'hero_image')) {
                    $table->string('hero_image')->nullable()->after('title');
                }
                if (!Schema::hasColumn('disclaimers', 'description')) {
                    $table->text('description')->nullable()->after('hero_image');
                }
            });
        }

        // Add fields to cookie_policies table
        if (Schema::hasTable('cookie_policies')) {
            Schema::table('cookie_policies', function (Blueprint $table) {
                if (!Schema::hasColumn('cookie_policies', 'hero_image')) {
                    $table->string('hero_image')->nullable()->after('title');
                }
                if (!Schema::hasColumn('cookie_policies', 'description')) {
                    $table->text('description')->nullable()->after('hero_image');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop fields from privacy_policies table
        if (Schema::hasTable('privacy_policies')) {
            Schema::table('privacy_policies', function (Blueprint $table) {
                $table->dropColumn(['hero_image', 'description']);
            });
        }

        // Drop fields from terms_and_conditions table
        if (Schema::hasTable('terms_and_conditions')) {
            Schema::table('terms_and_conditions', function (Blueprint $table) {
                $table->dropColumn(['hero_image', 'description']);
            });
        }

        // Drop fields from disclaimers table
        if (Schema::hasTable('disclaimers')) {
            Schema::table('disclaimers', function (Blueprint $table) {
                $table->dropColumn(['hero_image', 'description']);
            });
        }

        // Drop fields from cookie_policies table
        if (Schema::hasTable('cookie_policies')) {
            Schema::table('cookie_policies', function (Blueprint $table) {
                $table->dropColumn(['hero_image', 'description']);
            });
        }
    }
};
