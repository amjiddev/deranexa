<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceSetting extends Model
{
    protected $fillable = [
        'standard_start_time',
        'standard_end_time',
        'break_duration_minutes',
        'grace_period_minutes',
        'overtime_threshold_hours',
        'min_work_hours',
        'max_work_hours',
        'auto_clockout_enabled',
        'auto_clockout_time',
        'auto_clockout_reminder',
        'auto_clockout_reminder_minutes',
        'gps_tracking_enabled',
        'office_geofence_radius_meters',
        'ip_tracking_enabled',
        'weekend_days',
        'notifications_config',
    ];

    protected $casts = [
        'weekend_days'           => 'array',
        'notifications_config'   => 'array',
        'auto_clockout_enabled'  => 'boolean',
        'auto_clockout_reminder' => 'boolean',
        'gps_tracking_enabled'   => 'boolean',
        'ip_tracking_enabled'    => 'boolean',
    ];

    /**
     * Get singleton instance.
     */
    public static function getInstance(): self
    {
        $instance = self::first();
        
        if (!$instance) {
            $instance = self::create([
                'weekend_days' => ['0', '6'], // Sunday and Saturday
            ]);
        }
        
        // Ensure weekend_days has default if null
        if (!$instance->weekend_days) {
            $instance->update(['weekend_days' => ['0', '6']]);
        }
        
        return $instance;
    }

    /**
     * Check if day is weekend.
     */
    public function isWeekend($dayOfWeek): bool
    {
        return in_array((string) $dayOfWeek, $this->weekend_days ?? []);
    }

    /**
     * Get weekend days as array.
     */
    public function getWeekendDaysLabel(): string
    {
        $days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
        $labels = [];

        foreach ($this->weekend_days ?? [] as $day) {
            $labels[] = $days[(int) $day];
        }

        return implode(', ', $labels);
    }
}
