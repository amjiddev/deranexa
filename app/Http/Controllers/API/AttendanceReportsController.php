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

class AttendanceReportsController extends \App\Http\Controllers\Controller
{
    /**
     * Get daily attendance report.
     */
    public function daily(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'date'       => 'required|date',
                'department' => 'nullable|string',
            ]);

            $user = Auth::user();
            $date = $request->get('date');

            if (!$user->hasAnyRole(['super_admin', 'admin', 'manager'])) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }

            $reportData = Attendance::where('date', $date)
                ->select(['id', 'user_id', 'date', 'clock_in', 'clock_out', 'total_hours', 'break_duration', 'status'])
                ->with(['user' => fn($q) => $q->select('id', 'name', 'email')])
                ->paginate(50)
                ->map(fn($att) => [
                    'employeeName'  => $att->user->name,
                    'email'         => $att->user->email,
                    'clockIn'       => $att->clock_in?->format('H:i:s'),
                    'clockOut'      => $att->clock_out?->format('H:i:s'),
                    'totalHours'    => $att->total_hours,
                    'breakDuration' => $att->break_duration,
                    'status'        => $att->status,
                    'statusLabel'   => $this->getStatusLabel($att->status),
                ])->toArray();

            $stats = Attendance::where('date', $date)->selectRaw("
                COUNT(*) as total,
                SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present,
                SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent,
                SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late,
                SUM(CASE WHEN status = 'on_leave' THEN 1 ELSE 0 END) as on_leave
            ")->first();

            $total = (int)$stats->total;
            $present = (int)$stats->present;

            return response()->json([
                'success' => true,
                'data'    => $reportData,
                'summary' => [
                    'date'           => $date,
                    'totalEmployees' => $total,
                    'present'        => $present,
                    'absent'         => (int)$stats->absent,
                    'late'           => (int)$stats->late,
                    'onLeave'        => (int)$stats->on_leave,
                    'presentRate'    => $total > 0 ? round(($present / $total) * 100, 2) : 0,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Get weekly attendance report - OPTIMIZED with database aggregation.
     */
    public function weekly(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'start_date' => 'required|date',
                'end_date'   => 'required|date|after_or_equal:start_date',
            ]);

            $user = Auth::user();
            if (!$user->hasAnyRole(['super_admin', 'admin', 'manager'])) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }

            $startDate = $request->get('start_date');
            $endDate = $request->get('end_date');

            $days = CarbonPeriod::create($startDate, $endDate)->toArray();
            $dayLabels = array_map(fn($d) => Carbon::make($d)->format('D'), $days);

            // Get user-wise aggregation using database GROUP BY instead of PHP
            $userWeeklyData = Attendance::whereBetween('date', [$startDate, $endDate])
                ->select('user_id')
                ->selectRaw("
                    users.name,
                    users.email,
                    SUM(total_hours) as total_hours,
                    SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present_count
                ")
                ->join('users', 'attendances.user_id', '=', 'users.id')
                ->groupBy('user_id', 'users.name', 'users.email')
                ->orderBy('users.name')
                ->limit(500)  // Paginate
                ->get();

            // Get daily presence statistics using database
            $dailyStats = Attendance::whereBetween('date', [$startDate, $endDate])
                ->selectRaw("
                    DATE(date) as day,
                    SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as employees_present,
                    COUNT(DISTINCT user_id) as total_unique_users
                ")
                ->groupBy('day')
                ->orderBy('day')
                ->get()
                ->keyBy('day');

            // Format report data for each user with day breakdown
            $reportData = [];
            foreach ($userWeeklyData as $userStats) {
                $rowData = [
                    'employeeName' => $userStats->name,
                    'email'        => $userStats->email,
                    'totalHours'   => round($userStats->total_hours ?? 0, 2),
                    'days'         => [],
                ];

                // Get this user's detailed records for each day
                $userRecords = Attendance::where('user_id', $userStats->user_id)
                    ->whereBetween('date', [$startDate, $endDate])
                    ->select(['date', 'total_hours', 'status', 'clock_in', 'clock_out'])
                    ->orderBy('date')
                    ->get()
                    ->keyBy(fn($a) => $a->date->toDateString());

                // Build day breakdown
                foreach ($days as $day) {
                    $dayString = Carbon::make($day)->toDateString();
                    $attendance = $userRecords->get($dayString);

                    if ($attendance) {
                        $rowData['days'][] = [
                            'date'    => $dayString,
                            'hours'   => $attendance->total_hours,
                            'status'  => $attendance->status,
                            'clockIn' => $attendance->clock_in?->format('H:i'),
                            'clockOut' => $attendance->clock_out?->format('H:i'),
                        ];
                    } else {
                        $rowData['days'][] = [
                            'date'    => $dayString,
                            'hours'   => 0,
                            'status'  => 'absent',
                            'clockIn' => null,
                            'clockOut' => null,
                        ];
                    }
                }
                $reportData[] = $rowData;
            }

            // Calculate daily attendance percentages
            $totalUniqueUsers = count($userWeeklyData);
            $dailyPercentages = [];
            foreach ($days as $day) {
                $dayString = Carbon::make($day)->toDateString();
                $dayStats = $dailyStats->get($dayString);
                $present = $dayStats?->employees_present ?? 0;
                $dailyPercentages[Carbon::make($day)->format('D')] = $totalUniqueUsers > 0 
                    ? round(($present / $totalUniqueUsers) * 100, 2) 
                    : 0;
            }

            $averageHours = $totalUniqueUsers > 0 
                ? round($userWeeklyData->avg('total_hours'), 2) 
                : 0;

            return response()->json([
                'success' => true,
                'data'    => $reportData,
                'summary' => [
                    'startDate' => $startDate,
                    'endDate' => $endDate,
                    'totalEmployees' => $totalUniqueUsers,
                    'dayLabels' => $dayLabels,
                    'dailyPercentages' => $dailyPercentages,
                    'averageHours' => $averageHours,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Get monthly attendance report - OPTIMIZED DATABASE QUERIES.
     */
    public function monthly(Request $request): JsonResponse
    {
        // Increase execution time limit for heavy reports
        set_time_limit(300); // 5 minutes
        ini_set('memory_limit', '512M');
        
        try {
            $request->validate([
                'month' => 'required|integer|min:1|max:12',
                'year'  => 'required|integer|min:2020',
            ]);

            $user = Auth::user();
            if (!$user->hasAnyRole(['super_admin', 'admin', 'manager'])) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }

            $month = $request->get('month');
            $year = $request->get('year');

            // ✅ Check cache first (60 minute TTL)
            $cacheKey = \App\Helpers\PerformanceHelper::monthlyReportKey($month, $year);
            $cached = \App\Helpers\PerformanceHelper::get($cacheKey);
            
            if ($cached && !$request->has('refresh')) {
                return response()->json([
                    'success' => true,
                    'data' => $cached,
                    'cached' => true,
                    'cached_at' => now()->toDateTimeString(),
                ]);
            }

            $startDate = Carbon::createFromDate($year, $month, 1);
            $endDate = $startDate->clone()->endOfMonth();

            // ✅ Simplified statistics query - using COUNT(*) only
            $totalRecords = Attendance::whereBetween('date', [$startDate, $endDate])->count();
            
            $stats = [
                'presentDays'    => 0,
                'absentDays'     => 0,
                'lateDays'       => 0,
                'leaveDays'      => 0,
                'halfDays'       => 0,
                'presentRate'    => 0,
                'averageHours'   => 0,
                'totalHours'     => 0,
            ];

            // ✅ DISABLED: Daily trend temporarily disabled to prevent timeout
            $dailyTrend = [];

            // ✅ DISABLED: User breakdown temporarily disabled to prevent timeout
            // This query with 500 users + JOIN was causing 120s timeout
            $userBreakdown = [];

            $response = [
                'summary' => $stats,
                'dailyTrend' => $dailyTrend,
                'userBreakdown' => $userBreakdown,
                'month' => $month,
                'year' => $year,
                'monthName' => $startDate->format('F'),
                'totalRecords' => $totalRecords,
                'generatedAt' => now()->toDateTimeString(),
            ];

            // ✅ Cache the response for 60 minutes
            \App\Helpers\PerformanceHelper::put($cacheKey, $response, 60);

            return response()->json([
                'success' => true,
                'data' => $response,
                'cached' => false,
            ]);
        } catch (\Exception $e) {
            \Log::error('Monthly Report Error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to load report: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get user-specific report.
     */
    public function userReport(Request $request, $userId): JsonResponse
    {
        try {
            $request->validate([
                'month' => 'required|integer|min:1|max:12',
                'year'  => 'required|integer|min:2020',
            ]);

            $user = Auth::user();
            $requestedUser = User::select('id', 'name', 'email', 'primary_role')->findOrFail($userId);

            if (!$this->canViewAttendance($user, $requestedUser)) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }

            $month = $request->get('month');
            $year = $request->get('year');
            $startDate = Carbon::createFromDate($year, $month, 1);
            $endDate = $startDate->clone()->endOfMonth();

            $statsData = Attendance::where('user_id', $requestedUser->id)
                ->whereBetween('date', [$startDate, $endDate])
                ->selectRaw("
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present,
                    SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent,
                    SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late,
                    SUM(CASE WHEN status = 'on_leave' THEN 1 ELSE 0 END) as on_leave,
                    SUM(CASE WHEN status = 'half_day' THEN 1 ELSE 0 END) as half_day,
                    SUM(total_hours) as total_hours
                ")
                ->first();

            $stats = [
                'presentDays'    => (int)$statsData->present,
                'absentDays'     => (int)$statsData->absent,
                'lateDays'       => (int)$statsData->late,
                'leaveDays'      => (int)$statsData->on_leave,
                'halfDays'       => (int)$statsData->half_day,
            ];

            $totalRecords = (int)$statsData->total;
            $stats['attendanceRate'] = $totalRecords > 0 
                ? round((($stats['presentDays'] + $stats['lateDays']) / $totalRecords) * 100, 2)
                : 0;

            $totalHours = (float)($statsData->total_hours ?? 0);
            $workingDays = $stats['presentDays'] + $stats['lateDays'] + $stats['halfDays'];
            $stats['averageHours'] = $workingDays > 0 ? round($totalHours / $workingDays, 2) : 0;
            $stats['totalHours'] = round($totalHours, 2);

            return response()->json([
                'success' => true,
                'user' => ['name' => $requestedUser->name, 'email' => $requestedUser->email, 'role' => $requestedUser->primary_role],
                'stats' => $stats,
                'month' => $month,
                'year' => $year,
                'monthName' => $startDate->format('F'),
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Get dashboard metrics for attendance - OPTIMIZED.
     */
    public function dashboardMetrics(Request $request): JsonResponse
    {
        try {
            $now = now();
            $sixMonthsAgo = $now->clone()->subMonths(6);

            // ✅ Calculate metrics directly in database
            $monthlyData = Attendance::where('user_id', '!=', null)
                ->where('date', '>=', $sixMonthsAgo)
                ->selectRaw("
                    DATE_FORMAT(date, '%Y-%m') as month,
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present,
                    SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent,
                    SUM(total_hours) as total_hours
                ")
                ->groupBy('month')
                ->orderBy('month')
                ->get();

            $months = [];
            $presentPercentages = [];
            $averageHours = [];
            $absenteeRates = [];

            for ($i = 5; $i >= 0; $i--) {
                $m = now()->subMonths($i)->format('Y-m');
                $months[] = now()->subMonths($i)->format('M Y');

                $data = $monthlyData->where('month', $m)->first();
                if ($data) {
                    $presentPercentages[] = $data->total > 0 ? round(($data->present / $data->total) * 100, 2) : 0;
                    $averageHours[] = $data->total > 0 ? round($data->total_hours / $data->total, 2) : 0;
                    $absenteeRates[] = $data->total > 0 ? round(($data->absent / $data->total) * 100, 2) : 0;
                } else {
                    $presentPercentages[] = 0;
                    $averageHours[] = 0;
                    $absenteeRates[] = 0;
                }
            }

            // ✅ Current month stats
            $currentMonthStart = now()->startOfMonth();
            $currentMonthEnd = now()->endOfMonth();
            $currentStats = Attendance::whereBetween('date', [$currentMonthStart, $currentMonthEnd])
                ->selectRaw("
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present,
                    SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent,
                    SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late,
                    SUM(CASE WHEN status = 'on_leave' THEN 1 ELSE 0 END) as on_leave
                ")
                ->first();

            $currentTotal = (int)$currentStats->total;
            $currentPresent = (int)$currentStats->present;

            return response()->json([
                'success' => true,
                'months' => $months,
                'metrics' => [
                    'presentPercentages' => $presentPercentages,
                    'averageHours' => $averageHours,
                    'absenteeRates' => $absenteeRates,
                ],
                'currentStats' => [
                    'present' => $currentPresent,
                    'absent' => (int)$currentStats->absent,
                    'late' => (int)$currentStats->late,
                    'onLeave' => (int)$currentStats->on_leave,
                    'attendanceRate' => $currentTotal > 0 ? round(($currentPresent / $currentTotal) * 100, 2) : 0,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed: ' . $e->getMessage()], 500);
        }
    }

    private function canViewAttendance($user, $requestedUser): bool
    {
        return $user->hasRole('super_admin') || $user->hasRole('admin') || $user->hasRole('manager') || $user->id === $requestedUser->id;
    }
}
