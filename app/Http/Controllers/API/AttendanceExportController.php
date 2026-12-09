<?php

namespace App\Http\Controllers\API;

use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AttendanceExportController extends \App\Http\Controllers\Controller
{
    /**
     * Export attendance data to CSV.
     */
    public function exportToCsv(Request $request)
    {
        try {
            $user = Auth::user();

            // Check permission
            if (!$user->hasAnyRole(['super_admin', 'admin', 'manager'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 403);
            }

            $startDate = $request->get('start_date', now()->subMonth()->toDateString());
            $endDate = $request->get('end_date', now()->toDateString());
            $userId = $request->get('user_id');

            $query = Attendance::with('user')
                ->whereBetween('date', [$startDate, $endDate]);

            if ($userId) {
                $query->where('user_id', $userId);
            }

            $records = $query->get();

            // Create CSV content
            $headers = [
                'Employee Name',
                'Email',
                'Date',
                'Day',
                'Clock In',
                'Clock Out',
                'Total Hours',
                'Break Duration',
                'Status',
                'Leave Type',
            ];

            $rows = $records->map(function ($record) {
                return [
                    $record->user->name,
                    $record->user->email,
                    $record->date->format('Y-m-d'),
                    $record->date->format('l'),
                    $record->clock_in?->format('H:i:s'),
                    $record->clock_out?->format('H:i:s'),
                    $record->total_hours ?? '-',
                    $record->break_duration ?? '-',
                    $record->status,
                    $record->leave_type ?? '-',
                ];
            });

            // Generate CSV
            $filename = 'attendance_' . now()->format('Y-m-d_His') . '.csv';
            $callback = function () use ($headers, $rows) {
                $file = fopen('php://output', 'w');
                fputcsv($file, $headers);

                foreach ($rows as $row) {
                    fputcsv($file, $row);
                }

                fclose($file);
            };

            return response()->stream($callback, 200, [
                'Content-Type' => 'text/csv',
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
     * Export attendance data to Excel.
     */
    public function exportToExcel(Request $request)
    {
        try {
            $user = Auth::user();

            // Check permission
            if (!$user->hasAnyRole(['super_admin', 'admin', 'manager'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 403);
            }

            $startDate = $request->get('start_date', now()->subMonth()->toDateString());
            $endDate = $request->get('end_date', now()->toDateString());
            $userId = $request->get('user_id');

            $query = Attendance::with('user')
                ->whereBetween('date', [$startDate, $endDate]);

            if ($userId) {
                $query->where('user_id', $userId);
            }

            $records = $query->get();

            // Return JSON for frontend to handle Excel export
            return response()->json([
                'success' => true,
                'data' => $records->map(function ($record) {
                    return [
                        'employee_name' => $record->user->name,
                        'email' => $record->user->email,
                        'date' => $record->date->format('Y-m-d'),
                        'day' => $record->date->format('l'),
                        'clock_in' => $record->clock_in?->format('H:i:s'),
                        'clock_out' => $record->clock_out?->format('H:i:s'),
                        'total_hours' => $record->total_hours ?? 0,
                        'break_duration' => $record->break_duration ?? 0,
                        'status' => $record->status,
                        'leave_type' => $record->leave_type ?? '-',
                    ];
                }),
                'filename' => 'attendance_' . now()->format('Y-m-d_His') . '.xlsx',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to export: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Export attendance data to PDF.
     */
    public function exportToPdf(Request $request)
    {
        try {
            $user = Auth::user();

            // Check permission
            if (!$user->hasAnyRole(['super_admin', 'admin', 'manager'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 403);
            }

            $startDate = $request->get('start_date', now()->subMonth()->toDateString());
            $endDate = $request->get('end_date', now()->toDateString());
            $userId = $request->get('user_id');

            $query = Attendance::with('user')
                ->whereBetween('date', [$startDate, $endDate]);

            if ($userId) {
                $query->where('user_id', $userId);
            }

            $records = $query->get();

            // Return data for frontend PDF generation (using jsPDF or similar)
            $summary = [
                'total_records' => $records->count(),
                'total_hours' => $records->sum('total_hours'),
                'average_hours' => $records->avg('total_hours'),
                'present_days' => $records->where('status', 'present')->count(),
                'absent_days' => $records->where('status', 'absent')->count(),
                'late_days' => $records->where('status', 'late')->count(),
                'on_leave_days' => $records->whereNotNull('leave_type')->count(),
            ];

            return response()->json([
                'success' => true,
                'data' => $records->map(function ($record) {
                    return [
                        'employee_name' => $record->user->name,
                        'email' => $record->user->email,
                        'date' => $record->date->format('d M Y'),
                        'day' => $record->date->format('l'),
                        'clock_in' => $record->clock_in?->format('H:i'),
                        'clock_out' => $record->clock_out?->format('H:i'),
                        'total_hours' => round($record->total_hours ?? 0, 2),
                        'break_duration' => $record->break_duration ?? 0,
                        'status' => ucfirst($record->status),
                        'leave_type' => $record->leave_type ? ucwords(str_replace('_', ' ', $record->leave_type)) : '-',
                    ];
                }),
                'summary' => $summary,
                'report_period' => "{$startDate} to {$endDate}",
                'generated_at' => now()->format('Y-m-d H:i:s'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to export: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get export analytics.
     */
    public function getExportAnalytics(Request $request)
    {
        try {
            $user = Auth::user();

            // Check permission
            if (!$user->hasAnyRole(['super_admin', 'admin', 'manager'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 403);
            }

            $startDate = $request->get('start_date', now()->subMonth()->toDateString());
            $endDate = $request->get('end_date', now()->toDateString());

            $records = Attendance::with('user')
                ->whereBetween('date', [$startDate, $endDate])
                ->get();

            $byDepartment = [];
            $byStatus = [];
            $byLeaveType = [];

            foreach ($records as $record) {
                $dept = $record->user->department ?? 'Unassigned';
                if (!isset($byDepartment[$dept])) {
                    $byDepartment[$dept] = ['present' => 0, 'absent' => 0, 'late' => 0, 'total_hours' => 0];
                }

                $status = $record->status ?? 'absent';
                $byDepartment[$dept][$status]++;
                $byDepartment[$dept]['total_hours'] += $record->total_hours ?? 0;

                // By status
                if (!isset($byStatus[$status])) {
                    $byStatus[$status] = 0;
                }
                $byStatus[$status]++;

                // By leave type
                if ($record->leave_type) {
                    if (!isset($byLeaveType[$record->leave_type])) {
                        $byLeaveType[$record->leave_type] = 0;
                    }
                    $byLeaveType[$record->leave_type]++;
                }
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'by_department' => $byDepartment,
                    'by_status' => $byStatus,
                    'by_leave_type' => $byLeaveType,
                    'summary' => [
                        'total_records' => $records->count(),
                        'unique_employees' => $records->unique('user_id')->count(),
                        'date_range' => "{$startDate} to {$endDate}",
                    ],
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch analytics: ' . $e->getMessage(),
            ], 500);
        }
    }
}
