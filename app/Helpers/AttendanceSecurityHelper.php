<?php

namespace App\Helpers;

use App\Models\Attendance;
use App\Models\AttendanceAuditLog;
use Carbon\Carbon;

class AttendanceSecurityHelper
{
    /**
     * Check for duplicate clock-in (within 5 minutes).
     */
    public static function detectDuplicateClockIn($userId): ?string
    {
        $lastClockIn = Attendance::where('user_id', $userId)
            ->where('clock_in', '!=', null)
            ->where('date', today())
            ->orderBy('clock_in', 'desc')
            ->first();

        if ($lastClockIn && $lastClockIn->clock_out === null) {
            $timeDiff = now()->diffInMinutes($lastClockIn->clock_in);
            if ($timeDiff < 5) {
                return "Duplicate clock-in detected. Last clock-in was {$timeDiff} minute(s) ago";
            }
        }

        return null;
    }

    /**
     * Check for suspicious multiple locations.
     */
    public static function detectMultipleLocations($userId, $maxMinutes = 30): ?string
    {
        $recentLogs = AttendanceAuditLog::forUser($userId)
            ->where('created_at', '>=', now()->subMinutes($maxMinutes))
            ->where('action', 'clock_in')
            ->get();

        if ($recentLogs->count() > 1) {
            $ips = $recentLogs->pluck('ip_address')->unique();
            if ($ips->count() > 1) {
                return "Multiple clock-ins detected from different IPs within {$maxMinutes} minutes";
            }
        }

        return null;
    }

    /**
     * Flag suspicious activity and log it.
     */
    public static function flagSuspiciousActivity(
        $userId,
        $action,
        $reason,
        $entityType = null,
        $entityId = null
    ): void {
        AttendanceAuditLog::log(
            $userId,
            $action,
            $entityType,
            $entityId,
            null,
            null,
            $reason,
            true,
            $reason
        );
    }

    /**
     * Check for unusual attendance patterns.
     */
    public static function detectAnomalousPatterns($userId, $days = 30): array
    {
        $records = Attendance::where('user_id', $userId)
            ->where('date', '>=', now()->subDays($days))
            ->orderBy('date', 'asc')
            ->get();

        $patterns = [];

        // Check for consistent early arrivals
        $earlyArrivals = $records->filter(function ($r) {
            $settingTime = \App\Models\AttendanceSetting::getInstance()->standard_start_time;
            return $r->clock_in && $r->clock_in->format('H:i') < $settingTime;
        })->count();

        if ($earlyArrivals > $records->count() * 0.8) {
            $patterns['early_arrivals'] = "Employee consistently arrives early ({$earlyArrivals} out of {$records->count()} days)";
        }

        // Check for consistent late arrivals
        $lateArrivals = $records->where('status', 'late')->count();
        if ($lateArrivals > $records->count() * 0.5) {
            $patterns['late_pattern'] = "Frequent late arrivals ({$lateArrivals} out of {$records->count()} days)";
        }

        // Check for unusual working hours
        $avgHours = $records->avg('total_hours');
        $excessiveHours = $records->filter(function ($r) use ($avgHours) {
            return ($r->total_hours ?? 0) > $avgHours + 4;
        })->count();

        if ($excessiveHours > $records->count() * 0.3) {
            $patterns['excessive_hours'] = "Frequent overtime detected ({$excessiveHours} days with excessive hours)";
        }

        // Check for irregular patterns
        $absences = $records->where('status', 'absent')->count();
        if ($absences > $records->count() * 0.4) {
            $patterns['high_absences'] = "High absence rate ({$absences} out of {$records->count()} days)";
        }

        return $patterns;
    }

    /**
     * Validate clock-in/out times for security.
     */
    public static function validateClockTimes($clockIn, $clockOut, &$errors = []): bool
    {
        if ($clockIn && $clockOut && $clockIn >= $clockOut) {
            $errors[] = 'Clock out time must be after clock in time';
            return false;
        }

        // Check for unreasonable working hours (e.g., more than 20 hours)
        if ($clockIn && $clockOut) {
            $hours = (new Carbon($clockOut))->diffInHours(new Carbon($clockIn));
            if ($hours > 20) {
                $errors[] = 'Working more than 20 hours in a day is not allowed';
                return false;
            }
        }

        return true;
    }

    /**
     * Get attendance risk score for an employee.
     */
    public static function calculateRiskScore($userId): float
    {
        $score = 0;
        $maxScore = 100;

        // Suspicious activity in audit logs
        $suspiciousCount = AttendanceAuditLog::forUser($userId)
            ->suspicious()
            ->where('created_at', '>=', now()->subDays(30))
            ->count();
        $score += min($suspiciousCount * 10, 30);

        // Anomalous patterns
        $patterns = self::detectAnomalousPatterns($userId, 30);
        $score += count($patterns) * 15;

        // Recent corrections
        $corrections = \App\Models\AttendanceRequest::forUser($userId)
            ->where('status', 'approved')
            ->where('approved_at', '>=', now()->subDays(30))
            ->count();
        $score += min($corrections * 5, 20);

        // Recent rejections
        $rejections = \App\Models\AttendanceRequest::forUser($userId)
            ->where('status', 'rejected')
            ->where('created_at', '>=', now()->subDays(30))
            ->count();
        $score += $rejections * 10;

        return min($score, $maxScore);
    }

    /**
     * Get risk level based on score.
     */
    public static function getRiskLevel(float $score): string
    {
        if ($score < 20) {
            return 'low';
        } elseif ($score < 50) {
            return 'medium';
        } elseif ($score < 75) {
            return 'high';
        } else {
            return 'critical';
        }
    }
}
