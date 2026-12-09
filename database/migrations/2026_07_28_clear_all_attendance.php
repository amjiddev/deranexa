<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations - DELETE ALL ATTENDANCE DATA
     */
    public function up(): void
    {
        // Get counts before deletion
        $attendanceCount = DB::table('attendances')->count();
        $breaksCount = DB::table('attendance_breaks')->count();

        echo "\n=== CLEARING ALL ATTENDANCE DATA ===\n";
        echo "Attendance records: $attendanceCount\n";
        echo "Break records: $breaksCount\n\n";

        // Delete breaks first (foreign key constraint)
        DB::table('attendance_breaks')->delete();
        echo "✅ Deleted attendance_breaks\n";

        // Delete attendances
        DB::table('attendances')->delete();
        echo "✅ Deleted attendances\n";

        // Verify
        $remaining = DB::table('attendances')->count() + DB::table('attendance_breaks')->count();
        echo "\nRemaining records: $remaining\n";
        echo "✅ ALL ATTENDANCE DATA CLEARED!\n\n";
    }

    /**
     * Reverse the migrations - RESTORE from backup
     */
    public function down(): void
    {
        // This migration is not reversible as it's destructive
        echo "\n⚠️  This migration cannot be reversed!\n";
        echo "Attendance data has been permanently deleted.\n\n";
    }
};
