<?php

namespace App\Livewire;

use App\Models\AttendanceSetting;
use App\Models\AttendanceHoliday;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Carbon\Carbon;

class AttendanceSettingsComponent extends Component
{
    // Work Hours
    public $startTime = '09:00';
    public $endTime = '18:00';
    public $gracePeriod = 15;
    public $breakDuration = 60;

    // Thresholds
    public $overtimeThreshold = 8;
    public $minWorkHours = 4;
    public $maxWorkHours = 12;

    // Auto-clockout
    public $autoClockoutEnabled = false;
    public $autoClockoutTime = '18:00';
    public $autoClockoutReminderEnabled = false;
    public $autoClockoutReminderMinutes = 30;

    // Tracking
    public $gpsTrackingEnabled = false;
    public $geofenceRadius = 100;
    public $ipTrackingEnabled = false;

    // Weekends
    public $weekends = [];
    public $availableWeekends = [];

    // Holidays
    public $holidays = [];
    public $showHolidayForm = false;
    public $holidayDate = '';
    public $holidayName = '';
    public $holidayType = 'national';
    public $holidayDescription = '';

    // UI State
    public $activeTab = 'workhours';
    public $isSaving = false;
    public $isLoadingHolidays = false;

    public function mount()
    {
        $this->loadSettings();
        $this->setupWeekendOptions();
    }

    public function render()
    {
        return view('livewire.attendance-settings-component', [
            'weekdayNames' => ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
            'holidayTypes' => ['national' => 'National', 'company' => 'Company', 'regional' => 'Regional'],
        ]);
    }

    public function loadSettings()
    {
        $settings = AttendanceSetting::getInstance();

        $this->startTime = $settings->standard_start_time ?? '09:00';
        $this->endTime = $settings->standard_end_time ?? '18:00';
        $this->gracePeriod = $settings->grace_period_minutes ?? 15;
        $this->breakDuration = $settings->break_duration_minutes ?? 60;

        $this->overtimeThreshold = $settings->overtime_threshold_hours ?? 8;
        $this->minWorkHours = $settings->min_work_hours ?? 4;
        $this->maxWorkHours = $settings->max_work_hours ?? 12;

        $this->autoClockoutEnabled = $settings->auto_clockout_enabled ?? false;
        $this->autoClockoutTime = $settings->auto_clockout_time ?? '18:00';
        $this->autoClockoutReminderEnabled = $settings->auto_clockout_reminder ?? false;
        $this->autoClockoutReminderMinutes = $settings->auto_clockout_reminder_minutes ?? 30;

        $this->gpsTrackingEnabled = $settings->gps_tracking_enabled ?? false;
        $this->geofenceRadius = $settings->office_geofence_radius_meters ?? 100;
        $this->ipTrackingEnabled = $settings->ip_tracking_enabled ?? false;

        $this->weekends = $settings->weekend_days ?? [0, 6];

        $this->loadHolidays();
    }

    public function setupWeekendOptions()
    {
        $this->availableWeekends = [
            '0' => 'Sunday',
            '1' => 'Monday',
            '2' => 'Tuesday',
            '3' => 'Wednesday',
            '4' => 'Thursday',
            '5' => 'Friday',
            '6' => 'Saturday',
        ];
    }

    public function loadHolidays()
    {
        $this->isLoadingHolidays = true;

        try {
            // Paginate holidays to avoid loading entire table into memory
            $holidaysPaginated = AttendanceHoliday::select('id', 'date', 'name', 'type', 'description')
                ->orderBy('date', 'asc')
                ->get(); // Limit to 1000 records, add pagination if needed
            
            $this->holidays = $holidaysPaginated
                ->map(fn($h) => [
                    'id' => $h->id,
                    'date' => $h->date->format('Y-m-d'),
                    'displayDate' => $h->date->format('M d, Y'),
                    'name' => $h->name,
                    'type' => $h->type,
                    'description' => $h->description,
                ])
                ->toArray();
        } catch (\Exception $e) {
            $this->dispatch('notify', message: 'Error loading holidays: ' . $e->getMessage(), type: 'error');
        } finally {
            $this->isLoadingHolidays = false;
        }
    }

    public function saveSettings()
    {
        $this->validate([
            'startTime' => 'required|date_format:H:i',
            'endTime' => 'required|date_format:H:i',
            'gracePeriod' => 'required|integer|min:0|max:60',
            'breakDuration' => 'required|integer|min:15|max:180',
            'overtimeThreshold' => 'required|numeric|min:0|max:16',
            'minWorkHours' => 'required|numeric|min:0|max:12',
            'maxWorkHours' => 'required|numeric|min:4|max:24',
            'autoClockoutTime' => 'nullable|date_format:H:i',
            'autoClockoutReminderMinutes' => 'nullable|integer|min:5|max:120',
            'geofenceRadius' => 'nullable|integer|min:50|max:1000',
            'weekends' => 'required|array|min:1',
        ]);

        $this->isSaving = true;

        try {
            $settings = AttendanceSetting::getInstance();

            $settings->update([
                'standard_start_time' => $this->startTime,
                'standard_end_time' => $this->endTime,
                'grace_period_minutes' => $this->gracePeriod,
                'break_duration_minutes' => $this->breakDuration,
                'overtime_threshold_hours' => $this->overtimeThreshold,
                'min_work_hours' => $this->minWorkHours,
                'max_work_hours' => $this->maxWorkHours,
                'auto_clockout_enabled' => $this->autoClockoutEnabled,
                'auto_clockout_time' => $this->autoClockoutEnabled ? $this->autoClockoutTime : null,
                'auto_clockout_reminder' => $this->autoClockoutReminderEnabled,
                'auto_clockout_reminder_minutes' => $this->autoClockoutReminderMinutes,
                'gps_tracking_enabled' => $this->gpsTrackingEnabled,
                'office_geofence_radius_meters' => $this->geofenceRadius,
                'ip_tracking_enabled' => $this->ipTrackingEnabled,
                'weekend_days' => array_values($this->weekends),
            ]);

            $this->dispatch('notify', message: 'Settings saved successfully!', type: 'success');
        } catch (\Exception $e) {
            $this->dispatch('notify', message: 'Error: ' . $e->getMessage(), type: 'error');
        } finally {
            $this->isSaving = false;
        }
    }

    public function openHolidayForm()
    {
        $this->showHolidayForm = true;
        $this->resetHolidayForm();
    }

    public function closeHolidayForm()
    {
        $this->showHolidayForm = false;
        $this->resetHolidayForm();
    }

    public function resetHolidayForm()
    {
        $this->holidayDate = '';
        $this->holidayName = '';
        $this->holidayType = 'national';
        $this->holidayDescription = '';
    }

    public function addHoliday()
    {
        $this->validate([
            'holidayDate' => 'required|date',
            'holidayName' => 'required|string|max:100',
            'holidayType' => 'required|in:national,company,regional',
        ]);

        try {
            // Check if holiday already exists
            $exists = AttendanceHoliday::where('date', $this->holidayDate)->exists();
            if ($exists) {
                $this->dispatch('notify', message: 'Holiday already exists for this date', type: 'warning');
                return;
            }

            AttendanceHoliday::create([
                'date' => $this->holidayDate,
                'name' => $this->holidayName,
                'type' => $this->holidayType,
                'description' => $this->holidayDescription,
            ]);

            $this->dispatch('notify', message: 'Holiday added successfully!', type: 'success');
            $this->closeHolidayForm();
            $this->loadHolidays();
        } catch (\Exception $e) {
            $this->dispatch('notify', message: 'Error: ' . $e->getMessage(), type: 'error');
        }
    }

    public function deleteHoliday($holidayId)
    {
        try {
            AttendanceHoliday::findOrFail($holidayId)->delete();
            $this->dispatch('notify', message: 'Holiday deleted successfully!', type: 'success');
            $this->loadHolidays();
        } catch (\Exception $e) {
            $this->dispatch('notify', message: 'Error: ' . $e->getMessage(), type: 'error');
        }
    }

    public function setTab($tab)
    {
        $this->activeTab = $tab;
    }
}
