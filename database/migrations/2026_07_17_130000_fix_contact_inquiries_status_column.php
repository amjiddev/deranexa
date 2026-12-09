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
        if (Schema::hasTable('contact_inquiries') && Schema::hasColumn('contact_inquiries', 'status')) {
            // Step 1: allow both old and new values so updates succeed
            DB::statement("ALTER TABLE contact_inquiries MODIFY COLUMN status ENUM('new','unread','read','replied','closed') NOT NULL DEFAULT 'new'");

            // Step 2: migrate existing 'new' values to 'unread'
            DB::statement("UPDATE contact_inquiries SET status = 'unread' WHERE status = 'new'");

            // Step 3: remove 'new' and set default to 'unread'
            DB::statement("ALTER TABLE contact_inquiries MODIFY COLUMN status ENUM('unread','read','replied','closed') NOT NULL DEFAULT 'unread'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // We won't revert programmatically - manual rollback can be done if needed
    }
};
