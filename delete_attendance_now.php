<?php
/**
 * Direct Deletion Script - Run once to delete all attendance data
 * Access via: http://localhost:8000/delete_attendance_now.php
 */

// Load Laravel
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Attendance;
use App\Models\AttendanceBreak;

try {
    echo "<!DOCTYPE html>";
    echo "<html>";
    echo "<head><title>Delete Attendance Data</title></head>";
    echo "<body style='font-family: Arial; padding: 20px; background: #1a1a1a; color: #fff;'>";
    echo "<div style='max-width: 600px; margin: 0 auto;'>";
    
    // Count records
    $attendanceCount = Attendance::count();
    $breaksCount = AttendanceBreak::count();
    
    echo "<h1 style='color: #c9a96e;'>🗑️ DELETE ALL ATTENDANCE DATA</h1>";
    echo "<hr>";
    
    echo "<p><strong>Records Found:</strong></p>";
    echo "<ul>";
    echo "<li>Attendance Records: <strong>$attendanceCount</strong></li>";
    echo "<li>Break Records: <strong>$breaksCount</strong></li>";
    echo "</ul>";
    
    if ($attendanceCount === 0 && $breaksCount === 0) {
        echo "<p style='color: #90EE90; font-size: 16px;'><strong>✅ No records to delete!</strong></p>";
        echo "</div></body></html>";
        exit;
    }
    
    // Delete breaks first (foreign key constraint)
    echo "<p><strong>Starting deletion...</strong></p>";
    $deletedBreaks = AttendanceBreak::query()->delete();
    echo "<p style='color: #90EE90;'>✅ Deleted <strong>$deletedBreaks</strong> break records</p>";
    
    // Delete attendances
    $deletedAttendance = Attendance::query()->delete();
    echo "<p style='color: #90EE90;'>✅ Deleted <strong>$deletedAttendance</strong> attendance records</p>";
    
    // Verify
    $remainingAttendance = Attendance::count();
    $remainingBreaks = AttendanceBreak::count();
    $remaining = $remainingAttendance + $remainingBreaks;
    
    echo "<hr>";
    
    if ($remaining === 0) {
        echo "<p style='color: #90EE90; font-size: 18px; font-weight: bold;'>✅ SUCCESS! ALL ATTENDANCE DATA DELETED!</p>";
        echo "<ul style='color: #90EE90;'>";
        echo "<li>✅ My Attendance: CLEARED</li>";
        echo "<li>✅ Team Attendance: CLEARED</li>";
        echo "<li>✅ Attendance Reports: CLEARED</li>";
        echo "<li>✅ Attendance Breaks: CLEARED</li>";
        echo "</ul>";
    } else {
        echo "<p style='color: #FF6B6B; font-weight: bold;'>⚠️ Warning: $remaining records still exist!</p>";
        echo "<ul>";
        echo "<li>Remaining Attendance: $remainingAttendance</li>";
        echo "<li>Remaining Breaks: $remainingBreaks</li>";
        echo "</ul>";
    }
    
    echo "<hr>";
    echo "<p style='color: #888;'><small>You can now access the attendance pages without errors.</small></p>";
    echo "</div></body></html>";
    
} catch (\Exception $e) {
    echo "<h1 style='color: #FF6B6B;'>❌ ERROR</h1>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}
