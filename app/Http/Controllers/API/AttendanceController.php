<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    /**
     * Get today's attendance status.
     */
    public function todayStatus(Request $request): JsonResponse
    {
        $user = Auth::user();
        $today = now()->toDateString();

        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->first();

        if (!$attendance) {
            return response()->json([
                'success' => true,
                'status'  => 'not_clocked_in',
                'message' => 'Not clocked in today',
            ]);
        }

        return response()->json([
            'success'        => true,
            'status'         => $attendance->getStatusLabel(),
            'is_clocked_in'  => $attendance->isClockedIn(),
            'is_on_break'    => $attendance->isOnBreak(),
            'clock_in'       => $attendance->clock_in,
            'clock_out'      => $attendance->clock_out,
            'total_hours'    => $attendance->total_hours,
            'break_duration' => $attendance->break_duration,
            'elapsed_time'   => $attendance->getElapsedTimeString(),
        ]);
    }

    /**
     * Clock in the user.
     */
    public function clockIn(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();
            $today = now()->toDateString();

            // Check if already clocked in today
            $existingAttendance = Attendance::where('user_id', $user->id)
                ->whereDate('date', $today)
                ->first();

            if ($existingAttendance && $existingAttendance->isClockedIn()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Already clocked in today',
                ], 409);
            }

            if ($existingAttendance && $existingAttendance->isClockedOut()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Already clocked out today. Cannot clock in again.',
                ], 409);
            }

            // Create or update attendance record
            $attendance = Attendance::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'date'    => $today,
                ],
                [
                    'status' => 'present',
                ]
            );

            $attendance->update([
                'clock_in'       => now(),
                'ip_address_in'  => $request->ip(),
                'device_type'    => $request->header('User-Agent'),
                'location_in'    => $this->getLocationData($request),
            ]);

            return response()->json([
                'success'   => true,
                'message'   => 'Clocked in successfully',
                'clock_in'  => $attendance->clock_in,
                'timestamp' => $attendance->clock_in->toIso8601String(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to clock in: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Clock out the user.
     */
    public function clockOut(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();
            $today = now()->toDateString();

            $attendance = Attendance::where('user_id', $user->id)
                ->whereDate('date', $today)
                ->first();

            if (!$attendance) {
                return response()->json([
                    'success' => false,
                    'message' => 'No clock in record found for today',
                ], 404);
            }

            if (!$attendance->isClockedIn()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Not currently clocked in',
                ], 409);
            }

            // End any ongoing break
            if ($attendance->isOnBreak()) {
                $attendance->endBreak();
            }

            // Update attendance
            $attendance->update([
                'clock_out'      => now(),
                'ip_address_out' => $request->ip(),
                'location_out'   => $this->getLocationData($request),
            ]);

            // Calculate working hours
            $attendance->updateCalculatedFields();

            return response()->json([
                'success'      => true,
                'message'      => 'Clocked out successfully',
                'clock_out'    => $attendance->clock_out,
                'total_hours'  => $attendance->total_hours,
                'break_duration' => $attendance->break_duration,
                'timestamp'    => $attendance->clock_out->toIso8601String(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to clock out: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Start a break.
     */
    public function breakStart(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'reason' => 'nullable|string|max:255',
            ]);

            $user = Auth::user();
            $today = now()->toDateString();

            $attendance = Attendance::where('user_id', $user->id)
                ->whereDate('date', $today)
                ->first();

            if (!$attendance || !$attendance->isClockedIn()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Not clocked in',
                ], 409);
            }

            if ($attendance->isOnBreak()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Already on break',
                ], 409);
            }

            $break = $attendance->startBreak($request->reason);

            return response()->json([
                'success'      => true,
                'message'      => 'Break started',
                'break_start'  => $break->break_start,
                'timestamp'    => $break->break_start->toIso8601String(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to start break: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * End a break.
     */
    public function breakEnd(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();
            $today = now()->toDateString();

            $attendance = Attendance::where('user_id', $user->id)
                ->whereDate('date', $today)
                ->first();

            if (!$attendance || !$attendance->isClockedIn()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Not clocked in',
                ], 409);
            }

            if (!$attendance->isOnBreak()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Not on break',
                ], 409);
            }

            $break = $attendance->endBreak();

            return response()->json([
                'success'      => true,
                'message'      => 'Break ended',
                'break_end'    => $break->break_end,
                'duration'     => $break->getFormattedDuration(),
                'timestamp'    => $break->break_end->toIso8601String(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to end break: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get user's attendance records.
     */
    public function myAttendance(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'start_date' => 'nullable|date',
                'end_date'   => 'nullable|date',
                'per_page'   => 'nullable|integer|min:1|max:100',
            ]);

            $user = Auth::user();
            $perPage = $request->get('per_page', 30);

            $query = Attendance::where('user_id', $user->id);

            if ($request->has('start_date') && $request->has('end_date')) {
                $query->betweenDates(
                    $request->get('start_date'),
                    $request->get('end_date')
                );
            }

            $attendance = $query->orderBy('date', 'desc')
                ->paginate($perPage);

            return response()->json([
                'success' => true,
                'data'    => $attendance->map(fn($att) => [
                    'id'            => $att->id,
                    'date'          => $att->date,
                    'clock_in'      => $att->clock_in,
                    'clock_out'     => $att->clock_out,
                    'total_hours'   => $att->total_hours,
                    'break_duration' => $att->break_duration,
                    'status'        => $att->status,
                    'status_label'  => $this->getStatusLabelFromStatus($att->status, $att->clock_in, $att->clock_out),
                ]),
                'pagination' => [
                    'total'        => $attendance->total(),
                    'per_page'     => $attendance->perPage(),
                    'current_page' => $attendance->currentPage(),
                    'last_page'    => $attendance->lastPage(),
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
     * Get location data from request (placeholder for GPS).
     */
    private function getLocationData(Request $request): ?array
    {
        $latitude = $request->get('latitude');
        $longitude = $request->get('longitude');

        if ($latitude && $longitude) {
            return [
                'latitude'  => (float) $latitude,
                'longitude' => (float) $longitude,
                'accuracy'  => (float) $request->get('accuracy', 0),
                'timestamp' => now()->toIso8601String(),
            ];
        }

        return null;
    }

    /**
     * Get status label without making database queries.
     */
    private function getStatusLabelFromStatus($status, $clockIn, $clockOut): ?string
    {
        if (!$status) {
            return 'Absent';
        }

        return match ($status) {
            'present' => $clockOut ? 'Present' : 'Clocked In',
            'absent' => 'Absent',
            'late' => 'Late',
            'on_leave' => 'On Leave',
            'half_day' => 'Half Day',
            default => 'Unknown',
        };
    }
}
