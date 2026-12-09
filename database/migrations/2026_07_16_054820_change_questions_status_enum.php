<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Change the enum column to varchar, then update values, then change back to enum
        Schema::table('questions', function (Blueprint $table) {
            // Modify the column to be a string first to allow any value
            DB::statement("ALTER TABLE questions CHANGE status status VARCHAR(50) DEFAULT 'unanswered'");
            
            // Update existing 'new' values to 'unanswered'
            DB::statement("UPDATE questions SET status = 'unanswered' WHERE status = 'new'");
            DB::statement("UPDATE questions SET status = 'unanswered' WHERE status = 'closed'");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            // This is not easily reversible, so we'll just keep the new format
            // or revert to enum if needed
        });
    }
};
