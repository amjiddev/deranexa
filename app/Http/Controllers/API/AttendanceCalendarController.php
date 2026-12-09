<?php

namespace App\Http\Controllers\API;

use App\Models\Attendance;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AttendanceCalendarController extends \App\Http\Controllers\Controller
{
    /**
     * Get calendar data for a specific month and user.
     */
    public function getCalendar(Request $request, $userId, $month, $year): JsonResponse
    {
        try {
            $user = Auth::user();
            $requestedUser = User::select('id', 'name', 'email')->findOrFail($userId);

            // Check permission
            if (!$this->canViewAttendance($user, $requestedUser)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 403);
            }

            $service = app(\App\Services\AttendanceCalendarService::class);
            $data = $service->getCalendarData($requestedUser->id, $month, $year);

            return response()->json([
                'success'      => true,
                'calendar'     => $data['calendar'],
                'summary'      => $data['summary'],
                'month'        => $data['month'],
                'year'         => $data['year'],
                'monthName'    => $data['monthName'],
                'user'         => [
                    'id'   => $requestedUser->id,
                    'name' => $requestedUser->name,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch calendar: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get detailed attendance for a specific date.
     */
    public function getDayDetails(Request $request, $userId, $date): JsonResponse
    {
        try {
            $user = Auth::user();
            $requestedUser = User::select('id', 'name')->findOrFail($userId);

            // Check permission
            if (!$this->canViewAttendance($user, $requestedUser)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 403);
            }

            $service = app(\App\Services\AttendanceCalendarService::class);
            $attendance = $service->getDayDetails($requestedUser->id, $date);

            if (!$attendance) {
                return response()->json([
                    'success' => true,
                    'attendance' => null,
                    'message' => 'No attendance record for this date',
                ]);
            }

            return response()->json([
                'success'    => true,
                'attendance' => $attendance,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch day details: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get monthly summary statistics.
     */
    public function getMonthlySummary(Request $request, $userId, $month, $year): JsonResponse
    {
        try {
            $user = Auth::user();
            $requestedUser = User::select('id', 'name')->findOrFail($userId);

            // Check permission
            if (!$this->canViewAttendance($user, $requestedUser)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 403);
            }

            $startDate = Carbon::createFromDate($year, $month, 1);
            $endDate = $startDate->clone()->endOfMonth();

            $summary = $this->calculateMonthlySummary($requestedUser->id, $startDate->toDateString(), $endDate->toDateString());

            return response()->json([
                'success' => true,
                'summary' => $summary,
                'month'   => $month,
                'year'    => $year,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch summary: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get team members based on user role.
     */
    public function getTeam(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();

            $query = User::select('id', 'name', 'email', 'status', 'avatar', 'primary_role')
                ->where('status', 'active')
                ->with(['roles' => function ($q) {
                    $q->select('id', 'name');
                }])
                ->orderBy('name');

            // Filter based on role
            if ($user->hasRole('manager')) {
                // Managers see their team members only
                // For now, show all active users. In a real app, you'd have team assignments
                // You can modify this to filter by team_id or manager_id
            } elseif (!$user->hasAnyRole(['super_admin', 'admin'])) {
                // Only Super Admin and Admin can see the team page
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 403);
            }

            $team = $query->get()->map(fn($u) => [
                'id'    => $u->id,
                'name'  => $u->name,
                'email' => $u->email,
                'role'  => $u->primary_role,
                'avatar' => $u->avatar,
            ]);

            return response()->json([
                'success' => true,
                'team'    => $team,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch team: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get attendance records for a user with filters.
     */
    public function getUserAttendance(Request $request, $userId): JsonResponse
    {
        try {
            $request->validate([
                'start_date' => 'nullable|date',
                'end_date'   => 'nullable|date',
                'status'     => 'nullable|in:present,absent,late,on_leave,half_day',
                'per_page'   => 'nullable|integer|min:1|max:100',
            ]);

            $user = Auth::user();
            $requestedUser = User::select('id', 'name')->findOrFail($userId);

            // Check permission
            if (!$this->canViewAttendance($user, $requestedUser)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 403);
            }

            $query = Attendance::where('user_id', $requestedUser->id)
                ->with(['breaks' => function ($q) {
                    $q->select('id', 'attendance_id', 'break_start', 'break_end', 'reason');
                }]);

            if ($request->has('start_date') && $request->has('end_date')) {
                $query->betweenDates(
                    $request->get('start_date'),
                    $request->get('end_date')
                );
            }

            if ($request->has('status')) {
                $query->byStatus($request->get('status'));
            }

            $perPage = $request->get('per_page', 30);
            $attendance = $query->orderBy('date', 'desc')->paginate($perPage);

            return response()->json([
                'success' => true,
                'data'    => $attendance->map(fn($att) => [
                    'id'            => $att->id,
                    'date'          => $att->date->toDateString(),
                    'day'           => $att->date->format('l'),
                    'clockIn'       => $att->clock_in?->format('H:i:s'),
                    'clockOut'      => $att->clock_out?->format('H:i:s'),
                    'totalHours'    => $att->total_hours,
                    'breakDuration' => $att->break_duration,
                    'status'        => $att->status,
                    'statusLabel'   => $this->getStatusLabelFromStatus($att->status, $att->clock_in, $att->clock_out),
                ]),
                'pagination' => [
                    'total'        => $attendance->total(),
                    'perPage'      => $attendance->perPage(),
                    'currentPage'  => $attendance->currentPage(),
                    'lastPage'     => $attendance->lastPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch attendance: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Export attendance as CSV.
     */
    public function exportAttendance(Request $request, $userId)
    {
        try {
            $request->validate([
                'start_date' => 'nullable|date',
                'end_date'   => 'nullable|date',
            ]);

            $user = Auth::user();
            $requestedUser = User::select('id', 'name')->findOrFail($userId);

            // Check permission - only Super Admin, Admin, Manager can export
            if (!$user->hasAnyRole(['super_admin', 'admin', 'manager'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 403);
            }

            $query = Attendance::where('user_id', $requestedUser->id)
                ->with(['breaks' => function ($q) {
                    $q->select('id', 'attendance_id', 'break_start', 'break_end', 'reason');
                }]);

            if ($request->has('start_date') && $request->has('end_date')) {
                $query->betweenDates(
                    $request->get('start_date'),
                    $request->get('end_date')
                );
            }

            $records = $query->orderBy('date')->get();

            // Generate CSV
            $filename = "attendance_{$requestedUser->name}_{now()->format('Y-m-d')}.csv";
            $handle = fopen('php://memory', 'w');

            // Headers
            fputcsv($handle, [
                'Date',
                'Day',
                'Clock In',
                'Clock Out',
                'Total Hours',
                'Break Duration',
                'Status',
            ]);

            // Data
            foreach ($records as $record) {
                fputcsv($handle, [
                    $record->date->toDateString(),
                    $record->date->format('l'),
                    $record->clock_in?->format('H:i:s') ?? '-',
                    $record->clock_out?->format('H:i:s') ?? '-',
                    $record->total_hours ?? '-',
                    $record->break_duration ?? '-',
                    $record->status,
                ]);
            }

            rewind($handle);
            $content = stream_get_contents($handle);
            fclose($handle);

            return response($content, 200, [
                'Content-Type'        => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to export: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get status label without making database queries.
     */
    private function getStatusLabelFromStatus($status, $clockIn, $clockOut): ?string
    {
        if (!$status) {
            return null;
        }

        // Don't check isOnBreak() as it queries database
        // For calendar view, just use the status directly
        return match ($status) {
            'late'      => 'Late',
            'absent'    => 'Absent',
            'on_leave'  => 'On Leave',
            'half_day'  => 'Half Day',
            default     => 'Present',
        };
    }

    /**
     * Calculate monthly summary statistics using database aggregation.
     */
    private function calculateMonthlySummary($userId, $startDate, $endDate)
    {
        $stats = Attendance::where('user_id', $userId)
            ->betweenDates($startDate, $endDate)
            ->selectRaw("
                SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present_days,
                SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent_days,
                SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late_days,
                SUM(CASE WHEN status = 'on_leave' THEN 1 ELSE 0 END) as leave_days,
                SUM(CASE WHEN status = 'half_day' THEN 1 ELSE 0 END) as half_days,
                SUM(total_hours) as total_hours
            ")
            ->first();

        $presentDays = (int)($stats->present_days ?? 0);
        $absentDays = (int)($stats->absent_days ?? 0);
        $lateDays = (int)($stats->late_days ?? 0);
        $leaveDays = (int)($stats->leave_days ?? 0);
        $halfDays = (int)($stats->half_days ?? 0);
        $totalHours = (float)($stats->total_hours ?? 0);

        $workingDays = $presentDays + $lateDays + $halfDays;
        $avgHours = $workingDays > 0 ? round($totalHours / $workingDays, 2) : 0;

        return [
            'presentDays'     => $presentDays,
            'absentDays'      => $absentDays,
            'lateDays'        => $lateDays,
            'leaveDays'       => $leaveDays,
            'halfDays'        => $halfDays,
            'totalWorkingDays' => $workingDays,
            'totalHours'      => round($totalHours, 2),
            'averageHours'    => $avgHours,
        ];
    }

    /**
     * Check if user can view attendance.
     */
    private function canViewAttendance($user, $requestedUser): bool
    {
        // Super Admin can view all
        if ($user->hasRole('super_admin')) {
            return true;
        }

        // Admin can view all
        if ($user->hasRole('admin')) {
            return true;
        }

        // Manager can view team members (for now, assume all users)
        if ($user->hasRole('manager')) {
            return true;
        }

        // Users can only view their own
        return $user->id === $requestedUser->id;
    }
}
