<?php

namespace App\Livewire;

use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class AttendanceWidget extends Component
{
    public $todayAttendance = null;
    public $status = 'not_clocked_in';
    public $elapsedTime = '00:00:00';
    public $isClockedIn = false;
    public $isOnBreak = false;
    public $totalHours = 0;
    public $breakDuration = 0;
    public $clockInTime = null;
    public $clockOutTime = null;

    public function mount()
    {
        $this->loadTodayAttendance();
    }

    public function loadTodayAttendance()
    {
        $user = Auth::user();
        $today = now()->toDateString();

        $this->todayAttendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->first();

        if ($this->todayAttendance) {
            $this->status = $this->todayAttendance->getStatusLabel();
            $this->isClockedIn = $this->todayAttendance->isClockedIn();
            $this->isOnBreak = $this->todayAttendance->isOnBreak();
            $this->totalHours = $this->todayAttendance->total_hours;
            $this->breakDuration = $this->todayAttendance->break_duration;
            $this->clockInTime = $this->todayAttendance->clock_in?->format('H:i:s');
            $this->clockOutTime = $this->todayAttendance->clock_out?->format('H:i:s');
            $this->elapsedTime = $this->todayAttendance->getElapsedTimeString();
        } else {
            $this->status = 'Not Clocked In';
            $this->isClockedIn = false;
            $this->isOnBreak = false;
            $this->totalHours = 0;
            $this->breakDuration = 0;
        }
    }

    public function clockIn()
    {
        try {
            $user = Auth::user();
            $today = now()->toDateString();

            $existingAttendance = Attendance::where('user_id', $user->id)
                ->whereDate('date', $today)
                ->first();

            if ($existingAttendance && $existingAttendance->isClockedIn()) {
                $this->dispatch('notify', type: 'error', message: 'Already clocked in today');
                return;
            }

            if ($existingAttendance && $existingAttendance->isClockedOut()) {
                $this->dispatch('notify', type: 'error', message: 'Already clocked out today. Cannot clock in again.');
                return;
            }

            $attendance = Attendance::firstOrCreate(
                ['user_id' => $user->id, 'date' => $today],
                ['status' => 'present']
            );

            $attendance->update([
                'clock_in'      => now(),
                'ip_address_in' => request()->ip(),
                'device_type'   => request()->header('User-Agent'),
            ]);

            $this->dispatch('notify', type: 'success', message: 'Clocked in successfully');
            $this->loadTodayAttendance();
        } catch (\Exception $e) {
            $this->dispatch('notify', type: 'error', message: 'Failed to clock in: ' . $e->getMessage());
        }
    }

    public function clockOut()
    {
        try {
            $user = Auth::user();
            $today = now()->toDateString();

            $attendance = Attendance::where('user_id', $user->id)
                ->whereDate('date', $today)
                ->first();

            if (!$attendance) {
                $this->dispatch('notify', type: 'error', message: 'No clock in record found for today');
                return;
            }

            if (!$attendance->isClockedIn()) {
                $this->dispatch('notify', type: 'error', message: 'Not currently clocked in');
                return;
            }

            if ($attendance->isOnBreak()) {
                $attendance->endBreak();
            }

            $attendance->update([
                'clock_out'      => now(),
                'ip_address_out' => request()->ip(),
            ]);

            $attendance->updateCalculatedFields();

            $this->dispatch('notify', type: 'success', message: 'Clocked out successfully');
            $this->loadTodayAttendance();
        } catch (\Exception $e) {
            $this->dispatch('notify', type: 'error', message: 'Failed to clock out: ' . $e->getMessage());
        }
    }

    public function breakStart()
    {
        try {
            $user = Auth::user();
            $today = now()->toDateString();

            $attendance = Attendance::where('user_id', $user->id)
                ->whereDate('date', $today)
                ->first();

            if (!$attendance || !$attendance->isClockedIn()) {
                $this->dispatch('notify', type: 'error', message: 'Not clocked in');
                return;
            }

            if ($attendance->isOnBreak()) {
                $this->dispatch('notify', type: 'error', message: 'Already on break');
                return;
            }

            $attendance->startBreak('Break');

            $this->dispatch('notify', type: 'success', message: 'Break started');
            $this->loadTodayAttendance();
        } catch (\Exception $e) {
            $this->dispatch('notify', type: 'error', message: 'Failed to start break: ' . $e->getMessage());
        }
    }

    public function breakEnd()
    {
        try {
            $user = Auth::user();
            $today = now()->toDateString();

            $attendance = Attendance::where('user_id', $user->id)
                ->whereDate('date', $today)
                ->first();

            if (!$attendance || !$attendance->isClockedIn()) {
                $this->dispatch('notify', type: 'error', message: 'Not clocked in');
                return;
            }

            if (!$attendance->isOnBreak()) {
                $this->dispatch('notify', type: 'error', message: 'Not on break');
                return;
            }

            $attendance->endBreak();
            // Refresh the model to get the updated break_duration
            $attendance->refresh();

            $this->dispatch('notify', type: 'success', message: 'Break ended');
            $this->loadTodayAttendance();
        } catch (\Exception $e) {
            $this->dispatch('notify', type: 'error', message: 'Failed to end break: ' . $e->getMessage());
        }
    }

    #[On('refreshAttendance')]
    public function refresh()
    {
        $this->loadTodayAttendance();
    }

    public function render()
    {
        return view('livewire.attendance-widget');
    }
}
