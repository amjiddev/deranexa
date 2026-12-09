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
        foreach (['services', 'sub_services'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                if (!Schema::hasColumn($tableName, 'hero_image')) {
                    $table->string('hero_image', 255)->nullable()->after('description');
                }

                if (!Schema::hasColumn($tableName, 'hero_description')) {
                    $table->text('hero_description')->nullable()->after('hero_image');
                }

                if (!Schema::hasColumn($tableName, 'card_image')) {
                    $table->string('card_image', 255)->nullable()->after('hero_description');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach (['services', 'sub_services'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                $columns = [];

                if (Schema::hasColumn($tableName, 'hero_image')) {
                    $columns[] = 'hero_image';
                }

                if (Schema::hasColumn($tableName, 'hero_description')) {
                    $columns[] = 'hero_description';
                }

                if (Schema::hasColumn($tableName, 'card_image')) {
                    $columns[] = 'card_image';
                }

                if (!empty($columns)) {
                    $table->dropColumn($columns);
                }
            });
        }
    }
};
