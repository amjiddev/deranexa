<?php

namespace App\Console\Commands;

use App\Models\Attendance;
use App\Models\AttendanceBreak;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DeleteAllAttendanceCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'attendance:deleteall {--force : Force delete without confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete ALL attendance records, breaks, and reports';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->warn("=== DELETE ALL ATTENDANCE DATA ===\n");

        // Count current records
        $attendanceCount = Attendance::count();
        $breaksCount = AttendanceBreak::count();

        if ($attendanceCount === 0 && $breaksCount === 0) {
            $this->info("✅ No records to delete!");
            return;
        }

        $this->line("Found:");
        $this->line("  - {$attendanceCount} attendance records");
        $this->line("  - {$breaksCount} break records");

        $force = $this->option('force');

        if (!$force && !$this->confirm("\n⚠️  This will DELETE ALL attendance data. Are you sure?")) {
            $this->info("❌ Deletion cancelled.");
            return;
        }

        $this->info("\n🔄 Deleting...\n");

        // Delete breaks first (foreign key)
        if ($breaksCount > 0) {
            AttendanceBreak::query()->delete();
            $this->info("✅ Deleted {$breaksCount} break records");
        }

        // Delete attendances
        if ($attendanceCount > 0) {
            Attendance::query()->delete();
            $this->info("✅ Deleted {$attendanceCount} attendance records");
        }

        // Verify deletion
        $remaining = Attendance::count() + AttendanceBreak::count();
        
        if ($remaining === 0) {
            $this->info("\n✅ ALL ATTENDANCE DATA DELETED!");
            $this->info("   - Attendance records: CLEARED");
            $this->info("   - Break records: CLEARED");
            $this->info("   - Team attendance: CLEARED");
            $this->info("   - Attendance reports: CLEARED");
        } else {
            $this->error("⚠️  Warning: {$remaining} records still exist!");
        }
    }
}
