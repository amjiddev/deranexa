<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Helper function to check if index exists
        $hasIndex = function ($table, $indexName) {
            try {
                $pdo = DB::connection()->getPdo();
                $stmt = $pdo->query("SELECT * FROM INFORMATION_SCHEMA.STATISTICS WHERE TABLE_NAME = '$table' AND INDEX_NAME = '$indexName'");
                return $stmt->rowCount() > 0;
            } catch (\Exception $e) {
                return false;
            }
        };

        // Add missing composite index for attendance_requests filtering
        if (Schema::hasTable('attendance_requests')) {
            if (!$hasIndex('attendance_requests', 'idx_attendance_requests_status_created_at')) {
                Schema::table('attendance_requests', function (Blueprint $table) {
                    $table->index(['status', 'created_at'], 'idx_attendance_requests_status_created_at');
                });
            }
        }

        // Add standalone date index for audit logs range queries
        if (Schema::hasTable('attendance_audit_logs')) {
            if (!$hasIndex('attendance_audit_logs', 'idx_attendance_audit_logs_created_at')) {
                Schema::table('attendance_audit_logs', function (Blueprint $table) {
                    $table->index(['created_at'], 'idx_attendance_audit_logs_created_at');
                });
            }
        }

        // Add index for leave balance queries by user and year
        if (Schema::hasTable('leave_balances')) {
            if (!$hasIndex('leave_balances', 'idx_leave_balances_user_id_year')) {
                Schema::table('leave_balances', function (Blueprint $table) {
                    $table->index(['user_id', 'year'], 'idx_leave_balances_user_id_year');
                });
            }
        }

        // Add index for leave request status and date
        if (Schema::hasTable('leave_requests')) {
            if (!$hasIndex('leave_requests', 'idx_leave_requests_status_dates')) {
                Schema::table('leave_requests', function (Blueprint $table) {
                    $table->index(['status', 'start_date', 'end_date'], 'idx_leave_requests_status_dates');
                });
            }
        }

        // Add index for attendance breaks by attendance_id
        if (Schema::hasTable('attendance_breaks')) {
            if (!$hasIndex('attendance_breaks', 'idx_attendance_breaks_attendance_id_created_at')) {
                Schema::table('attendance_breaks', function (Blueprint $table) {
                    $table->index(['attendance_id', 'created_at'], 'idx_attendance_breaks_attendance_id_created_at');
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $hasIndex = function ($table, $indexName) {
            try {
                $pdo = DB::connection()->getPdo();
                $stmt = $pdo->query("SELECT * FROM INFORMATION_SCHEMA.STATISTICS WHERE TABLE_NAME = '$table' AND INDEX_NAME = '$indexName'");
                return $stmt->rowCount() > 0;
            } catch (\Exception $e) {
                return false;
            }
        };

        if (Schema::hasTable('attendance_requests') && $hasIndex('attendance_requests', 'idx_attendance_requests_status_created_at')) {
            Schema::table('attendance_requests', function (Blueprint $table) {
                $table->dropIndex('idx_attendance_requests_status_created_at');
            });
        }

        if (Schema::hasTable('attendance_audit_logs') && $hasIndex('attendance_audit_logs', 'idx_attendance_audit_logs_created_at')) {
            Schema::table('attendance_audit_logs', function (Blueprint $table) {
                $table->dropIndex('idx_attendance_audit_logs_created_at');
            });
        }

        if (Schema::hasTable('leave_balances') && $hasIndex('leave_balances', 'idx_leave_balances_user_id_year')) {
            Schema::table('leave_balances', function (Blueprint $table) {
                $table->dropIndex('idx_leave_balances_user_id_year');
            });
        }

        if (Schema::hasTable('leave_requests') && $hasIndex('leave_requests', 'idx_leave_requests_status_dates')) {
            Schema::table('leave_requests', function (Blueprint $table) {
                $table->dropIndex('idx_leave_requests_status_dates');
            });
        }

        if (Schema::hasTable('attendance_breaks') && $hasIndex('attendance_breaks', 'idx_attendance_breaks_attendance_id_created_at')) {
            Schema::table('attendance_breaks', function (Blueprint $table) {
                $table->dropIndex('idx_attendance_breaks_attendance_id_created_at');
            });
        }
    }
};
