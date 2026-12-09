-- Delete ALL Attendance Data
-- This script will delete all attendance records and breaks

-- First, get the count of records to be deleted
SELECT 
    (SELECT COUNT(*) FROM attendances) as attendance_count,
    (SELECT COUNT(*) FROM attendance_breaks) as breaks_count;

-- Delete breaks first (foreign key)
DELETE FROM attendance_breaks;

-- Delete attendances  
DELETE FROM attendances;

-- Verify deletion
SELECT 
    (SELECT COUNT(*) FROM attendances) as attendance_count,
    (SELECT COUNT(*) FROM attendance_breaks) as breaks_count;

-- Show message
SELECT "✅ ALL ATTENDANCE DATA DELETED!" as status;
