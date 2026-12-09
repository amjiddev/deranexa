<?php

// This file deletes all attendance data when accessed via web
// Route: http://localhost:8000/delete-attendance

use App\Models\Attendance;
use App\Models\AttendanceBreak;
use Illuminate\Support\Facades\DB;

return [
    'DELETE_ALL_ATTENDANCE' => function () {
        echo "<h1>🗑️ DELETE ALL ATTENDANCE</h1>";
        
        $attendanceCount = Attendance::count();
        $breaksCount = AttendanceBreak::count();
        
        echo "<p><strong>Found:</strong></p>";
        echo "<ul>";
        echo "<li>$attendanceCount attendance records</li>";
        echo "<li>$breaksCount break records</li>";
        echo "</ul>";
        
        if ($attendanceCount === 0 && $breaksCount === 0) {
            echo "<p style='color: green;'><strong>✅ No records to delete!</strong></p>";
            return;
        }
        
        // Delete
        echo "<p><strong>Deleting...</strong></p>";
        
        AttendanceBreak::query()->delete();
        echo "<p style='color: green;'>✅ Deleted $breaksCount break records</p>";
        
        Attendance::query()->delete();
        echo "<p style='color: green;'>✅ Deleted $attendanceCount attendance records</p>";
        
        // Verify
        $remaining = Attendance::count() + AttendanceBreak::count();
        
        if ($remaining === 0) {
            echo "<p style='color: green; font-size: 18px;'><strong>✅ SUCCESS! ALL ATTENDANCE DATA DELETED!</strong></p>";
            echo "<ul style='color: green;'>";
            echo "<li>My Attendance: CLEARED</li>";
            echo "<li>Team Attendance: CLEARED</li>";
            echo "<li>Attendance Reports: CLEARED</li>";
            echo "<li>Attendance Breaks: CLEARED</li>";
            echo "</ul>";
        } else {
            echo "<p style='color: red;'>⚠️ Warning: $remaining records still exist!</p>";
        }
    }
];
