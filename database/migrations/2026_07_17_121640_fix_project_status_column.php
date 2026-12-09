<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Check if table exists and has status column
        if (Schema::hasTable('project_requests') && Schema::hasColumn('project_requests', 'status')) {
            // Step 1: Modify ENUM to include ALL possible values (old + new) to allow updates without truncation
            DB::statement("ALTER TABLE project_requests MODIFY COLUMN status ENUM('open', 'in_review', 'quoted', 'rejected', 'new', 'reviewing', 'accepted') NOT NULL DEFAULT 'open'");
            
            // Step 2: Update old status values to new ones
            DB::statement("UPDATE project_requests SET status = 'open' WHERE status = 'new'");
            DB::statement("UPDATE project_requests SET status = 'in_review' WHERE status = 'reviewing'");
            DB::statement("UPDATE project_requests SET status = 'quoted' WHERE status = 'accepted'");
            
            // Step 3: Remove old values from enum - keep only new ones
            DB::statement("ALTER TABLE project_requests MODIFY COLUMN status ENUM('open', 'in_review', 'quoted', 'rejected') NOT NULL DEFAULT 'open'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert won't be necessary since we're fixing the column
    }
};
