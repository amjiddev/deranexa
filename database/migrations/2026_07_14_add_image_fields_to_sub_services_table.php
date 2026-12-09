<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * This migration adds missing image columns to the sub_services table.
     * All columns are added as nullable to avoid breaking existing records.
     */
    public function up(): void
    {
        Schema::table('sub_services', function (Blueprint $table) {
            // Add hero_image column if it doesn't exist
            if (!Schema::hasColumn('sub_services', 'hero_image')) {
                $table->string('hero_image', 255)->nullable()
                    ->comment('Hero section background image path')
                    ->after('description');
            }

            // Add hero_description column if it doesn't exist
            if (!Schema::hasColumn('sub_services', 'hero_description')) {
                $table->text('hero_description')->nullable()
                    ->comment('Hero section description text')
                    ->after('hero_image');
            }

            // Add card_image column if it doesn't exist
            if (!Schema::hasColumn('sub_services', 'card_image')) {
                $table->string('card_image', 255)->nullable()
                    ->comment('Card display image path')
                    ->after('hero_description');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sub_services', function (Blueprint $table) {
            $columns = [];
            
            if (Schema::hasColumn('sub_services', 'hero_image')) {
                $columns[] = 'hero_image';
            }
            if (Schema::hasColumn('sub_services', 'hero_description')) {
                $columns[] = 'hero_description';
            }
            if (Schema::hasColumn('sub_services', 'card_image')) {
                $columns[] = 'card_image';
            }
            
            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
