<?php

// Load Laravel
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';

use Illuminate\Support\Facades\DB;

echo "=== DELETE ALL ATTENDANCE DATA ===\n\n";

// Count records
$attendanceCount = DB::table('attendances')->count();
$breaksCount = DB::table('attendance_breaks')->count();

echo "Found:\n";
echo "  - $attendanceCount attendance records\n";
echo "  - $breaksCount break records\n\n";

if ($attendanceCount === 0 && $breaksCount === 0) {
    echo "✅ No records to delete!\n";
    exit(0);
}

// Delete
echo "Deleting...\n";

// Delete breaks first
if ($breaksCount > 0) {
    DB::table('attendance_breaks')->delete();
    echo "✅ Deleted $breaksCount break records\n";
}

// Delete attendances
if ($attendanceCount > 0) {
    DB::table('attendances')->delete();
    echo "✅ Deleted $attendanceCount attendance records\n";
}

// Verify
$remaining = DB::table('attendances')->count() + DB::table('attendance_breaks')->count();

if ($remaining === 0) {
    echo "\n✅ SUCCESS! ALL ATTENDANCE DATA DELETED!\n";
    echo "  - Attendance records: CLEARED\n";
    echo "  - Break records: CLEARED\n";
    echo "  - Team attendance: CLEARED\n";
    echo "  - Attendance reports: CLEARED\n";
} else {
    echo "\n⚠️  Warning: $remaining records still exist!\n";
}

exit(0);
