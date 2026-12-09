<?php

namespace App\Http\Controllers\API;

use App\Models\AttendanceSetting;
use App\Models\AttendanceHoliday;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceSettingsController extends \App\Http\Controllers\Controller
{
    /**
     * Get all settings.
     */
    public function getSettings(): JsonResponse
    {
        try {
            $user = Auth::user();

            // Check permission
            if (!$user->hasRole('super_admin')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 403);
            }

            $settings = AttendanceSetting::getInstance();

            return response()->json([
                'success' => true,
                'data' => [
                    'workHours' => [
                        'startTime' => $settings->standard_start_time,
                        'endTime' => $settings->standard_end_time,
                        'gracePeriod' => $settings->grace_period_minutes,
                        'breakDuration' => $settings->break_duration_minutes,
                    ],
                    'thresholds' => [
                        'overtimeThreshold' => $settings->overtime_threshold_hours,
                        'minWorkHours' => $settings->min_work_hours,
                        'maxWorkHours' => $settings->max_work_hours,
                    ],
                    'autoClockout' => [
                        'enabled' => $settings->auto_clockout_enabled,
                        'time' => $settings->auto_clockout_time,
                        'reminderEnabled' => $settings->auto_clockout_reminder,
                        'reminderMinutes' => $settings->auto_clockout_reminder_minutes,
                    ],
                    'tracking' => [
                        'gpsEnabled' => $settings->gps_tracking_enabled,
                        'geofenceRadius' => $settings->office_geofence_radius_meters,
                        'ipTrackingEnabled' => $settings->ip_tracking_enabled,
                    ],
                    'weekends' => $settings->weekend_days,
                    'weekendLabel' => $settings->getWeekendDaysLabel(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch settings: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update settings.
     */
    public function updateSettings(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();

            // Check permission
            if (!$user->hasRole('super_admin')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 403);
            }

            $validated = $request->validate([
                'workHours.startTime' => 'nullable|date_format:H:i',
                'workHours.endTime' => 'nullable|date_format:H:i',
                'workHours.gracePeriod' => 'nullable|integer|min:0|max:60',
                'workHours.breakDuration' => 'nullable|integer|min:15|max:180',
                'thresholds.overtimeThreshold' => 'nullable|numeric|min:0|max:16',
                'thresholds.minWorkHours' => 'nullable|numeric|min:0|max:12',
                'thresholds.maxWorkHours' => 'nullable|numeric|min:4|max:24',
                'autoClockout.enabled' => 'boolean',
                'autoClockout.time' => 'nullable|date_format:H:i',
                'autoClockout.reminderEnabled' => 'boolean',
                'autoClockout.reminderMinutes' => 'nullable|integer|min:5|max:120',
                'tracking.gpsEnabled' => 'boolean',
                'tracking.geofenceRadius' => 'nullable|integer|min:50|max:1000',
                'tracking.ipTrackingEnabled' => 'boolean',
                'weekends' => 'array|min:1',
                'weekends.*' => 'string|in:0,1,2,3,4,5,6',
            ]);

            $settings = AttendanceSetting::getInstance();

            // Update work hours
            if (isset($validated['workHours'])) {
                $settings->update([
                    'standard_start_time' => $validated['workHours']['startTime'] ?? $settings->standard_start_time,
                    'standard_end_time' => $validated['workHours']['endTime'] ?? $settings->standard_end_time,
                    'grace_period_minutes' => $validated['workHours']['gracePeriod'] ?? $settings->grace_period_minutes,
                    'break_duration_minutes' => $validated['workHours']['breakDuration'] ?? $settings->break_duration_minutes,
                ]);
            }

            // Update thresholds
            if (isset($validated['thresholds'])) {
                $settings->update([
                    'overtime_threshold_hours' => $validated['thresholds']['overtimeThreshold'] ?? $settings->overtime_threshold_hours,
                    'min_work_hours' => $validated['thresholds']['minWorkHours'] ?? $settings->min_work_hours,
                    'max_work_hours' => $validated['thresholds']['maxWorkHours'] ?? $settings->max_work_hours,
                ]);
            }

            // Update auto-clockout
            if (isset($validated['autoClockout'])) {
                $settings->update([
                    'auto_clockout_enabled' => $validated['autoClockout']['enabled'],
                    'auto_clockout_time' => $validated['autoClockout']['time'] ?? $settings->auto_clockout_time,
                    'auto_clockout_reminder' => $validated['autoClockout']['reminderEnabled'],
                    'auto_clockout_reminder_minutes' => $validated['autoClockout']['reminderMinutes'] ?? $settings->auto_clockout_reminder_minutes,
                ]);
            }

            // Update tracking
            if (isset($validated['tracking'])) {
                $settings->update([
                    'gps_tracking_enabled' => $validated['tracking']['gpsEnabled'],
                    'office_geofence_radius_meters' => $validated['tracking']['geofenceRadius'] ?? $settings->office_geofence_radius_meters,
                    'ip_tracking_enabled' => $validated['tracking']['ipTrackingEnabled'],
                ]);
            }

            // Update weekends
            if (isset($validated['weekends'])) {
                $settings->update([
                    'weekend_days' => $validated['weekends'],
                ]);
            }

            $settings->refresh();

            return response()->json([
                'success' => true,
                'message' => 'Settings updated successfully',
                'data' => [
                    'weekendLabel' => $settings->getWeekendDaysLabel(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update settings: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get holidays.
     */
    public function getHolidays(): JsonResponse
    {
        try {
            $holidays = AttendanceHoliday::orderBy('date', 'asc')->get();

            return response()->json([
                'success' => true,
                'data' => $holidays->map(fn($holiday) => [
                    'id' => $holiday->id,
                    'date' => $holiday->date->toDateString(),
                    'name' => $holiday->name,
                    'type' => $holiday->type,
                    'description' => $holiday->description,
                ]),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch holidays: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Add holiday.
     */
    public function addHoliday(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();

            // Check permission
            if (!$user->hasRole('super_admin')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 403);
            }

            $validated = $request->validate([
                'date' => 'required|date|unique:attendance_holidays',
                'name' => 'required|string|max:100',
                'type' => 'required|in:national,company,regional',
                'description' => 'nullable|string|max:500',
            ]);

            $holiday = AttendanceHoliday::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Holiday added successfully',
                'data' => [
                    'id' => $holiday->id,
                    'date' => $holiday->date->toDateString(),
                    'name' => $holiday->name,
                    'type' => $holiday->type,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to add holiday: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete holiday.
     */
    public function deleteHoliday($id): JsonResponse
    {
        try {
            $user = Auth::user();

            // Check permission
            if (!$user->hasRole('super_admin')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 403);
            }

            $holiday = AttendanceHoliday::findOrFail($id);
            $holiday->delete();

            return response()->json([
                'success' => true,
                'message' => 'Holiday deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete holiday: ' . $e->getMessage(),
            ], 500);
        }
    }
}
