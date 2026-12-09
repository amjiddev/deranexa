<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Cache;

class AttendanceCalendarService
{
    /**
     * Get calendar data for a user and month - PERFORMANCE OPTIMIZED.
     */
    public function getCalendarData(int $userId, int $month, int $year): array
    {
        $cacheKey = "attendance_calendar_{$userId}_{$month}_{$year}";

        return Cache::remember($cacheKey, now()->addHour(), function () use ($userId, $month, $year) {
            $startDate = Carbon::createFromDate($year, $month, 1);
            $endDate = $startDate->clone()->endOfMonth();

            // Get all attendances for the month - OPTIMIZED
            $attendancesCollection = Attendance::where('user_id', $userId)
                ->betweenDates($startDate->toDateString(), $endDate->toDateString())
                ->select(['id', 'user_id', 'date', 'clock_in', 'clock_out', 'total_hours', 'status', 'break_duration'])
                ->orderBy('date')
                ->get();

            // Build attendance map manually (faster than closure keyBy)
            $attendances = [];
            foreach ($attendancesCollection as $attendance) {
                $dateKey = $attendance->date->format('Y-m-d');
                $attendances[$dateKey] = $attendance;
            }

            // Build calendar data
            $calendarData = [];
            $period = CarbonPeriod::create($startDate, $endDate);

            foreach ($period as $date) {
                $dateString = $date->toDateString();
                $attendance = $attendances[$dateString] ?? null;

                $calendarData[] = [
                    'date'        => $dateString,
                    'day'         => $date->format('l'),
                    'dayOfMonth'  => $date->day,
                    'isWeekend'   => $date->isWeekend(),
                    'status'      => $attendance?->status ?? 'absent',
                    'statusLabel' => $this->getStatusLabel($attendance),
                    'clockIn'     => $attendance?->clock_in?->format('H:i:s'),
                    'clockOut'    => $attendance?->clock_out?->format('H:i:s'),
                    'totalHours'  => $attendance?->total_hours ?? 0,
                    'breakDuration' => number_format($attendance?->break_duration ?? 0, 2),
                    'hasRecord'   => $attendance !== null,
                ];
            }

            // Calculate summary from already-fetched data (no second DB query)
            $summary = $this->calculateSummaryFromCollection($attendancesCollection);

            return [
                'calendar'  => $calendarData,
                'summary'   => $summary,
                'month'     => $month,
                'year'      => $year,
                'monthName' => $startDate->format('F'),
            ];
        });
    }

    /**
     * Get detailed attendance for a specific date.
     */
    public function getDayDetails(int $userId, string $date): ?array
    {
        $attendance = Attendance::where('user_id', $userId)
            ->where('date', $date)
            ->with('breaks')
            ->first();

        if (!$attendance) {
            return null;
        }

        return [
            'id'            => $attendance->id,
            'date'          => $attendance->date->toDateString(),
            'day'           => $attendance->date->format('l'),
            'status'        => $attendance->status,
            'statusLabel'   => $this->getStatusLabel($attendance),
            'clockIn'       => $attendance->clock_in?->toIso8601String(),
            'clockOut'      => $attendance->clock_out?->toIso8601String(),
            'totalHours'    => $attendance->total_hours,
            'breakDuration' => $attendance->break_duration,
            'breaks'        => $attendance->breaks->map(fn($b) => [
                'breakStart' => $b->break_start->toIso8601String(),
                'breakEnd'   => $b->break_end?->toIso8601String(),
                'duration'   => $b->getFormattedDuration(),
                'reason'     => $b->reason,
            ]),
            'notes'         => $attendance->notes,
        ];
    }

    /**
     * Calculate summary from already-fetched collection (no DB query).
     */
    private function calculateSummaryFromCollection($attendances): array
    {
        $presentDays = 0;
        $absentDays = 0;
        $lateDays = 0;
        $leaveDays = 0;
        $halfDays = 0;
        $totalHours = 0;

        foreach ($attendances as $attendance) {
            match ($attendance->status) {
                'present' => $presentDays++,
                'absent' => $absentDays++,
                'late' => $lateDays++,
                'on_leave' => $leaveDays++,
                'half_day' => $halfDays++,
                default => null,
            };

            $totalHours += (float) ($attendance->total_hours ?? 0);
        }

        $workingDays = $presentDays + $lateDays + $halfDays;
        $avgHours = $workingDays > 0 ? round($totalHours / $workingDays, 2) : 0;

        return [
            'presentDays'      => $presentDays,
            'absentDays'       => $absentDays,
            'lateDays'         => $lateDays,
            'leaveDays'        => $leaveDays,
            'halfDays'         => $halfDays,
            'totalWorkingDays' => $workingDays,
            'totalHours'       => round($totalHours, 2),
            'averageHours'     => $avgHours,
        ];
    }

    /**
     * Get status label without triggering N+1 queries.
     */
    private function getStatusLabel(?Attendance $attendance): string
    {
        if (!$attendance) {
            return 'Absent';
        }

        return match ($attendance->status) {
            'present' => $attendance->clock_out ? 'Present' : 'Clocked In',
            'absent' => 'Absent',
            'late' => 'Late',
            'on_leave' => 'On Leave',
            'half_day' => 'Half Day',
            default => 'Unknown',
        };
    }

    /**
     * Clear cache for a user's attendance.
     */
    public function clearCache(int $userId, ?string $date = null): void
    {
        if ($date) {
            $carbon = Carbon::parse($date);
            $month = $carbon->month;
            $year = $carbon->year;
            Cache::forget("attendance_calendar_{$userId}_{$month}_{$year}");
        } else {
            // Clear all months (brute force for now)
            for ($m = 1; $m <= 12; $m++) {
                Cache::forget("attendance_calendar_{$userId}_{$m}_" . now()->year);
                Cache::forget("attendance_calendar_{$userId}_{$m}_" . (now()->year - 1));
            }
        }
    }
}
