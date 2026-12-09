<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Change working_hours column from text to json
        Schema::table('contact_page_settings', function (Blueprint $table) {
            // For MySQL, we need to modify the column
            DB::statement('ALTER TABLE contact_page_settings MODIFY working_hours JSON NULL');
        });
    }

    public function down(): void
    {
        Schema::table('contact_page_settings', function (Blueprint $table) {
            DB::statement('ALTER TABLE contact_page_settings MODIFY working_hours LONGTEXT NULL');
        });
    }
};
