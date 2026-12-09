<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add composite index for attendance queries by user and date
        Schema::table('attendances', function (Blueprint $table) {
            if (!Schema::hasTable('attendances')) {
                return;
            }
            
            // Check if index already exists before creating
            try {
                $table->index(['user_id', 'date']);
                $table->index(['status', 'date']);
            } catch (\Exception $e) {
                // Index might already exist
            }
        });

        // Add indexes for attendance breaks
        Schema::table('attendance_breaks', function (Blueprint $table) {
            if (!Schema::hasTable('attendance_breaks')) {
                return;
            }
            
            try {
                $table->index(['attendance_id', 'break_start']);
            } catch (\Exception $e) {
                // Index might already exist
            }
        });

        // Add indexes for leave requests
        Schema::table('leave_requests', function (Blueprint $table) {
            if (!Schema::hasTable('leave_requests')) {
                return;
            }
            
            try {
                $table->index(['user_id', 'status']);
                $table->index(['approver_id', 'status']);
            } catch (\Exception $e) {
                // Index might already exist
            }
        });

        // Add indexes for attendance audit logs
        Schema::table('attendance_audit_logs', function (Blueprint $table) {
            if (!Schema::hasTable('attendance_audit_logs')) {
                return;
            }
            
            try {
                $table->index(['user_id', 'action']);
                $table->index(['flagged_as_suspicious', 'created_at']);
            } catch (\Exception $e) {
                // Index might already exist
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'date']);
            $table->dropIndex(['status', 'date']);
        });

        Schema::table('attendance_breaks', function (Blueprint $table) {
            $table->dropIndex(['attendance_id', 'break_start']);
        });

        Schema::table('leave_requests', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'status']);
            $table->dropIndex(['approver_id', 'status']);
        });

        Schema::table('attendance_audit_logs', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'action']);
            $table->dropIndex(['flagged_as_suspicious', 'created_at']);
        });
    }
};
