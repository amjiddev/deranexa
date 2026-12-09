<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

/**
 * Attendance Performance Optimization Migration
 * 
 * This migration ensures all necessary indexes are in place for optimal query performance.
 * It includes:
 * - Composite indexes for date-based queries
 * - User + date indexes for user-specific reports
 * - Status indexes for filtering
 * - Audit log indexes for security monitoring
 */
return new class extends Migration
{
    /**
     * Check if an index exists in the database.
     */
    private function hasIndex(string $table, string $indexName): bool
    {
        try {
            $pdo = DB::connection()->getPdo();
            $database = config('database.connections.mysql.database');
            $stmt = $pdo->prepare("
                SELECT 1 FROM INFORMATION_SCHEMA.STATISTICS 
                WHERE TABLE_SCHEMA = ? 
                AND TABLE_NAME = ? 
                AND INDEX_NAME = ?
            ");
            $stmt->execute([$database, $table, $indexName]);
            return $stmt->rowCount() > 0;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // ── Attendance Table Indexes ─────────────────────────────

        if (Schema::hasTable('attendances')) {
            // Composite index for user and date queries (most common)
            if (!$this->hasIndex('attendances', 'idx_attendances_user_id_date')) {
                Schema::table('attendances', function (Blueprint $table) {
                    $table->index(['user_id', 'date'], 'idx_attendances_user_id_date');
                });
            }

            // Index for status filtering
            if (!$this->hasIndex('attendances', 'idx_attendances_status_date')) {
                Schema::table('attendances', function (Blueprint $table) {
                    $table->index(['status', 'date'], 'idx_attendances_status_date');
                });
            }

            // Index for month/year range queries (for monthly reports)
            if (!$this->hasIndex('attendances', 'idx_attendances_date')) {
                Schema::table('attendances', function (Blueprint $table) {
                    $table->index(['date'], 'idx_attendances_date');
                });
            }

            // Index for clock in/out queries
            if (!$this->hasIndex('attendances', 'idx_attendances_user_id_status')) {
                Schema::table('attendances', function (Blueprint $table) {
                    $table->index(['user_id', 'status'], 'idx_attendances_user_id_status');
                });
            }
        }

        // ── Attendance Breaks Indexes ────────────────────────────

        if (Schema::hasTable('attendance_breaks')) {
            // Index for break queries by attendance
            if (!$this->hasIndex('attendance_breaks', 'idx_attendance_breaks_attendance_id')) {
                Schema::table('attendance_breaks', function (Blueprint $table) {
                    $table->index(['attendance_id'], 'idx_attendance_breaks_attendance_id');
                });
            }

            // Composite index for time range queries
            if (!$this->hasIndex('attendance_breaks', 'idx_attendance_breaks_attendance_id_break_start')) {
                Schema::table('attendance_breaks', function (Blueprint $table) {
                    $table->index(['attendance_id', 'break_start'], 'idx_attendance_breaks_attendance_id_break_start');
                });
            }
        }

        // ── Attendance Requests Indexes ──────────────────────────

        if (Schema::hasTable('attendance_requests')) {
            // Index for status queries
            if (!$this->hasIndex('attendance_requests', 'idx_attendance_requests_status')) {
                Schema::table('attendance_requests', function (Blueprint $table) {
                    $table->index(['status'], 'idx_attendance_requests_status');
                });
            }

            // Composite index for user and status
            if (!$this->hasIndex('attendance_requests', 'idx_attendance_requests_user_id_status')) {
                Schema::table('attendance_requests', function (Blueprint $table) {
                    $table->index(['user_id', 'status'], 'idx_attendance_requests_user_id_status');
                });
            }

            // Index for status and created_at (for filtering new requests)
            if (!$this->hasIndex('attendance_requests', 'idx_attendance_requests_status_created_at')) {
                Schema::table('attendance_requests', function (Blueprint $table) {
                    $table->index(['status', 'created_at'], 'idx_attendance_requests_status_created_at');
                });
            }
        }

        // ── Attendance Audit Logs Indexes ────────────────────────

        if (Schema::hasTable('attendance_audit_logs')) {
            // Index for user-specific audit logs
            if (!$this->hasIndex('attendance_audit_logs', 'idx_attendance_audit_logs_user_id')) {
                Schema::table('attendance_audit_logs', function (Blueprint $table) {
                    $table->index(['user_id'], 'idx_attendance_audit_logs_user_id');
                });
            }

            // Index for created_at (for time range queries)
            if (!$this->hasIndex('attendance_audit_logs', 'idx_attendance_audit_logs_created_at')) {
                Schema::table('attendance_audit_logs', function (Blueprint $table) {
                    $table->index(['created_at'], 'idx_attendance_audit_logs_created_at');
                });
            }

            // Index for suspicious activity
            if (!$this->hasIndex('attendance_audit_logs', 'idx_attendance_audit_logs_flagged')) {
                Schema::table('attendance_audit_logs', function (Blueprint $table) {
                    $table->index(['flagged_as_suspicious', 'created_at'], 'idx_attendance_audit_logs_flagged');
                });
            }

            // Index for action type queries
            if (!$this->hasIndex('attendance_audit_logs', 'idx_attendance_audit_logs_action')) {
                Schema::table('attendance_audit_logs', function (Blueprint $table) {
                    $table->index(['action'], 'idx_attendance_audit_logs_action');
                });
            }
        }

        // ── Leave Requests Indexes ───────────────────────────────

        if (Schema::hasTable('leave_requests')) {
            // Index for status queries
            if (!$this->hasIndex('leave_requests', 'idx_leave_requests_status')) {
                Schema::table('leave_requests', function (Blueprint $table) {
                    $table->index(['status'], 'idx_leave_requests_status');
                });
            }

            // Index for user-specific leave requests
            if (!$this->hasIndex('leave_requests', 'idx_leave_requests_user_id')) {
                Schema::table('leave_requests', function (Blueprint $table) {
                    $table->index(['user_id'], 'idx_leave_requests_user_id');
                });
            }

            // Composite index for status and dates
            if (!$this->hasIndex('leave_requests', 'idx_leave_requests_status_dates')) {
                Schema::table('leave_requests', function (Blueprint $table) {
                    $table->index(['status', 'start_date', 'end_date'], 'idx_leave_requests_status_dates');
                });
            }
        }

        // ── Leave Balances Indexes ───────────────────────────────

        if (Schema::hasTable('leave_balances')) {
            // Index for user + year queries
            if (!$this->hasIndex('leave_balances', 'idx_leave_balances_user_id_year')) {
                Schema::table('leave_balances', function (Blueprint $table) {
                    $table->index(['user_id', 'year'], 'idx_leave_balances_user_id_year');
                });
            }

            // Index for user-specific queries
            if (!$this->hasIndex('leave_balances', 'idx_leave_balances_user_id')) {
                Schema::table('leave_balances', function (Blueprint $table) {
                    $table->index(['user_id'], 'idx_leave_balances_user_id');
                });
            }
        }

        // ── Users Table Index ────────────────────────────────────

        if (Schema::hasTable('users')) {
            // Index for email lookups
            if (!$this->hasIndex('users', 'idx_users_email')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->index(['email'], 'idx_users_email');
                });
            }
        }

        // Log migration completion
        \Log::info('Attendance Performance Optimization Migration Completed', [
            'timestamp' => now()->toDateTimeString(),
            'indexes_created' => 'All performance indexes verified/created',
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $indexesToDrop = [
            ['table' => 'attendances', 'index' => 'idx_attendances_user_id_date'],
            ['table' => 'attendances', 'index' => 'idx_attendances_status_date'],
            ['table' => 'attendances', 'index' => 'idx_attendances_date'],
            ['table' => 'attendances', 'index' => 'idx_attendances_user_id_status'],
            ['table' => 'attendance_breaks', 'index' => 'idx_attendance_breaks_attendance_id'],
            ['table' => 'attendance_breaks', 'index' => 'idx_attendance_breaks_attendance_id_break_start'],
            ['table' => 'attendance_requests', 'index' => 'idx_attendance_requests_status'],
            ['table' => 'attendance_requests', 'index' => 'idx_attendance_requests_user_id_status'],
            ['table' => 'attendance_requests', 'index' => 'idx_attendance_requests_status_created_at'],
            ['table' => 'attendance_audit_logs', 'index' => 'idx_attendance_audit_logs_user_id'],
            ['table' => 'attendance_audit_logs', 'index' => 'idx_attendance_audit_logs_created_at'],
            ['table' => 'attendance_audit_logs', 'index' => 'idx_attendance_audit_logs_flagged'],
            ['table' => 'attendance_audit_logs', 'index' => 'idx_attendance_audit_logs_action'],
            ['table' => 'leave_requests', 'index' => 'idx_leave_requests_status'],
            ['table' => 'leave_requests', 'index' => 'idx_leave_requests_user_id'],
            ['table' => 'leave_requests', 'index' => 'idx_leave_requests_status_dates'],
            ['table' => 'leave_balances', 'index' => 'idx_leave_balances_user_id_year'],
            ['table' => 'leave_balances', 'index' => 'idx_leave_balances_user_id'],
        ];

        foreach ($indexesToDrop as $item) {
            if (Schema::hasTable($item['table'])) {
                try {
                    Schema::table($item['table'], function (Blueprint $table) use ($item) {
                        $table->dropIndex($item['index']);
                    });
                } catch (\Exception $e) {
                    // Index might not exist
                }
            }
        }
    }
};
