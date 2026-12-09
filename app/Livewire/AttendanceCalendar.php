<?php

namespace App\Livewire;

use App\Models\Attendance;
use App\Services\AttendanceCalendarService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class AttendanceCalendar extends Component
{
    public $userId;
    public $currentMonth;
    public $currentYear;
    public $viewMode = 'calendar'; // calendar or table
    public $calendarData = [];
    public $summary = [];
    public $selectedDate = null;
    public $dayDetails = null;
    public $loading = false;
    public $error = null;

    // Edit properties
    public $canEdit = false;
    public $editingDate = null;
    public $editStatus = 'present';
    public $editClockIn = null;
    public $editClockOut = null;
    public $editNotes = null;

    public function mount($userId = null, $month = null, $year = null, $canEdit = false)
    {
        $this->userId = $userId ?? Auth::id();
        $this->currentMonth = $month ?? now()->month;
        $this->currentYear = $year ?? now()->year;
        $this->canEdit = $canEdit && Auth::user()->hasAnyRole(['super_admin', 'admin']);
        
        $this->loadCalendar();
    }

    public function loadCalendar()
    {
        $this->loading = true;
        $this->error = null;

        try {
            $service = app(AttendanceCalendarService::class);
            $data = $service->getCalendarData($this->userId, $this->currentMonth, $this->currentYear);

            $this->calendarData = $data['calendar'] ?? [];
            $this->summary = $data['summary'] ?? [];
        } catch (\Exception $e) {
            $this->error = 'Error: ' . $e->getMessage();
        }

        $this->loading = false;
    }

    public function previousMonth()
    {
        $date = Carbon::createFromDate($this->currentYear, $this->currentMonth, 1)
            ->subMonth();

        $this->currentMonth = $date->month;
        $this->currentYear = $date->year;
        $this->loadCalendar();
    }

    public function nextMonth()
    {
        $date = Carbon::createFromDate($this->currentYear, $this->currentMonth, 1)
            ->addMonth();

        $this->currentMonth = $date->month;
        $this->currentYear = $date->year;
        $this->loadCalendar();
    }

    public function goToToday()
    {
        $now = now();
        $this->currentMonth = $now->month;
        $this->currentYear = $now->year;
        $this->loadCalendar();
    }

    public function selectDate($date)
    {
        $this->selectedDate = $date;
        $this->loadDayDetails($date);
    }

    public function loadDayDetails($date)
    {
        try {
            $service = app(AttendanceCalendarService::class);
            $this->dayDetails = $service->getDayDetails($this->userId, $date);
        } catch (\Exception $e) {
            $this->error = 'Error loading day details: ' . $e->getMessage();
        }
    }

    public function editDate($date)
    {
        if (!$this->canEdit || !Auth::user()->hasAnyRole(['super_admin', 'admin'])) {
            return;
        }

        $this->editingDate = $date;
        $attendance = Attendance::where('user_id', $this->userId)
            ->where('date', $date)
            ->first();

        if ($attendance) {
            $this->editStatus = $attendance->status;
            $this->editClockIn = $attendance->clock_in?->format('H:i');
            $this->editClockOut = $attendance->clock_out?->format('H:i');
            $this->editNotes = $attendance->notes;
        } else {
            $this->editStatus = 'present';
            $this->editClockIn = null;
            $this->editClockOut = null;
            $this->editNotes = null;
        }
    }

    public function saveAttendance()
    {
        if (!$this->canEdit || !Auth::user()->hasAnyRole(['super_admin', 'admin'])) {
            $this->error = 'Unauthorized';
            return;
        }

        try {
            $attendance = Attendance::updateOrCreate(
                [
                    'user_id' => $this->userId,
                    'date' => $this->editingDate,
                ],
                [
                    'status' => $this->editStatus,
                    'clock_in' => $this->editClockIn ? Carbon::parse($this->editingDate . ' ' . $this->editClockIn) : null,
                    'clock_out' => $this->editClockOut ? Carbon::parse($this->editingDate . ' ' . $this->editClockOut) : null,
                    'notes' => $this->editNotes,
                ]
            );

            $attendance->updateCalculatedFields();

            // Clear cache for this user
            $service = app(AttendanceCalendarService::class);
            $service->clearCache($this->userId, $this->editingDate);

            $this->editingDate = null;
            $this->loadCalendar();

            session()->flash('success', 'Attendance updated successfully');
        } catch (\Exception $e) {
            $this->error = 'Error saving attendance: ' . $e->getMessage();
        }
    }

    public function toggleViewMode()
    {
        $this->viewMode = $this->viewMode === 'calendar' ? 'table' : 'calendar';
    }

    public function getStatusColor($status)
    {
        return match($status) {
            'present'   => '#10b981',
            'absent'    => '#ef4444',
            'late'      => '#f59e0b',
            'on_leave'  => '#3b82f6',
            'half_day'  => '#8b5cf6',
            default     => '#6b7280',
        };
    }

    public function render()
    {
        return view('livewire.attendance-calendar');
    }
}
