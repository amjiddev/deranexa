<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations - Add composite indexes for attendance queries.
     */
    public function up(): void
    {
        // Check if indexes already exist using raw SQL
        $indexExists = DB::select("SHOW INDEX FROM attendances WHERE Key_name = 'attendances_user_date_status_idx'");
        
        if (empty($indexExists)) {
            DB::statement('CREATE INDEX attendances_user_date_status_idx ON attendances (user_id, date, status)');
        }

        $statusIndexExists = DB::select("SHOW INDEX FROM attendances WHERE Key_name = 'attendances_status_date_idx'");
        
        if (empty($statusIndexExists)) {
            DB::statement('CREATE INDEX attendances_status_date_idx ON attendances (status, date)');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropIndex('attendances_user_date_status_idx');
            $table->dropIndex('attendances_status_date_idx');
        });
    }
};
