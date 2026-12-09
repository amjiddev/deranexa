<?php
/**
 * CLI Script to delete all attendance data
 * Run: php delete_attendance_cli.php
 */

// Load Laravel
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Attendance;
use App\Models\AttendanceBreak;
use Illuminate\Support\Facades\DB;

try {
    echo "\n";
    echo "╔════════════════════════════════════════════════╗\n";
    echo "║  🗑️  DELETE ALL ATTENDANCE DATA               ║\n";
    echo "╚════════════════════════════════════════════════╝\n\n";
    
    // Count records
    $attendanceCount = Attendance::count();
    $breaksCount = AttendanceBreak::count();
    
    echo "📊 Records Found:\n";
    echo "  • Attendance Records: $attendanceCount\n";
    echo "  • Break Records: $breaksCount\n\n";
    
    if ($attendanceCount === 0 && $breaksCount === 0) {
        echo "✅ No records to delete!\n\n";
        exit(0);
    }
    
    // Delete using DB to disable foreign key checks temporarily
    DB::statement('SET FOREIGN_KEY_CHECKS=0');
    
    echo "🔄 Starting deletion...\n\n";
    
    // Delete breaks first
    $deletedBreaks = AttendanceBreak::query()->delete();
    echo "✅ Deleted $deletedBreaks break records\n";
    
    // Delete attendances
    $deletedAttendance = Attendance::query()->delete();
    echo "✅ Deleted $deletedAttendance attendance records\n";
    
    // Re-enable foreign key checks
    DB::statement('SET FOREIGN_KEY_CHECKS=1');
    
    // Verify
    $remainingAttendance = Attendance::count();
    $remainingBreaks = AttendanceBreak::count();
    $remaining = $remainingAttendance + $remainingBreaks;
    
    echo "\n";
    echo "═══════════════════════════════════════════════════\n";
    
    if ($remaining === 0) {
        echo "✅ SUCCESS! ALL ATTENDANCE DATA DELETED!\n";
        echo "═══════════════════════════════════════════════════\n\n";
        echo "Cleared:\n";
        echo "  ✅ My Attendance\n";
        echo "  ✅ Team Attendance\n";
        echo "  ✅ Attendance Reports\n";
        echo "  ✅ Attendance Breaks\n\n";
    } else {
        echo "⚠️  Warning: $remaining records still exist!\n";
        echo "═══════════════════════════════════════════════════\n\n";
        echo "Remaining:\n";
        echo "  • Attendance: $remainingAttendance\n";
        echo "  • Breaks: $remainingBreaks\n\n";
        exit(1);
    }
    
} catch (\Exception $e) {
    echo "\n❌ ERROR: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
    exit(1);
}
