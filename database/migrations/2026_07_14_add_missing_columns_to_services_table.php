<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Adds all missing columns to the services table that are referenced in the Service model and controllers.
     * All image columns are nullable to ensure backward compatibility.
     */
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            // Add hero_image column if it doesn't exist
            if (!Schema::hasColumn('services', 'hero_image')) {
                $table->string('hero_image', 255)->nullable()
                    ->comment('Hero section background image path')
                    ->after('description');
            }

            // Add hero_description column if it doesn't exist
            if (!Schema::hasColumn('services', 'hero_description')) {
                $table->text('hero_description')->nullable()
                    ->comment('Hero section description text')
                    ->after('hero_image');
            }

            // Add card_image column if it doesn't exist
            if (!Schema::hasColumn('services', 'card_image')) {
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
        Schema::table('services', function (Blueprint $table) {
            $columns = [];
            
            if (Schema::hasColumn('services', 'hero_image')) {
                $columns[] = 'hero_image';
            }
            if (Schema::hasColumn('services', 'hero_description')) {
                $columns[] = 'hero_description';
            }
            if (Schema::hasColumn('services', 'card_image')) {
                $columns[] = 'card_image';
            }
            
            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
