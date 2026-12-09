<?php

namespace App\Livewire;

use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ClockInModal extends Component
{
    public $showModal = false;
    public $workLocation = 'office';  // office or home
    public $todayAttendance = null;
    public $currentStatus = null;  // clocked_out, clocked_in, on_break
    public $clockInTime = null;
    public $clockOutTime = null;
    public $breakTime = 0;
    public $hoursWorked = 0;

    public function mount()
    {
        $this->loadTodayAttendance();
    }

    public function loadTodayAttendance()
    {
        $this->todayAttendance = Attendance::where('user_id', Auth::id())
            ->where('date', today())
            ->first();

        if ($this->todayAttendance) {
            $this->clockInTime = $this->todayAttendance->clock_in?->format('H:i:s');
            $this->clockOutTime = $this->todayAttendance->clock_out?->format('H:i:s');
            $this->breakTime = $this->todayAttendance->break_duration ?? 0;
            $this->hoursWorked = $this->todayAttendance->total_hours ?? 0;

            // Determine current status
            if ($this->todayAttendance->clock_out) {
                $this->currentStatus = 'clocked_out';
            } elseif ($this->todayAttendance->clock_in) {
                // Check if on break
                $ongoingBreak = $this->todayAttendance->breaks()
                    ->whereNull('break_end')
                    ->exists();

                $this->currentStatus = $ongoingBreak ? 'on_break' : 'clocked_in';
            }
        } else {
            $this->currentStatus = 'clocked_out';
        }
    }

    public function openModal()
    {
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
    }

    public function clockIn()
    {
        $user = Auth::user();

        // Check if already clocked in
        $todayAttendance = Attendance::where('user_id', $user->id)
            ->where('date', today())
            ->first();

        if ($todayAttendance && $todayAttendance->clock_in) {
            session()->flash('error', 'Already clocked in for today');
            return;
        }

        // Create or update attendance
        $attendance = Attendance::updateOrCreate(
            ['user_id' => $user->id, 'date' => today()],
            [
                'clock_in' => now(),
                'status' => 'present',
                'location_in' => ['type' => $this->workLocation, 'address' => ''],
            ]
        );

        $this->loadTodayAttendance();
        session()->flash('success', 'Clocked in successfully!');
        $this->closeModal();
    }

    public function startBreak()
    {
        if (!$this->todayAttendance) {
            session()->flash('error', 'Please clock in first');
            return;
        }

        $this->todayAttendance->startBreak('Lunch Break');
        $this->loadTodayAttendance();
        session()->flash('success', 'Break started');
    }

    public function endBreak()
    {
        if (!$this->todayAttendance) {
            session()->flash('error', 'No active break');
            return;
        }

        $this->todayAttendance->endBreak();
        $this->loadTodayAttendance();
        session()->flash('success', 'Break ended');
    }

    public function clockOut()
    {
        if (!$this->todayAttendance) {
            session()->flash('error', 'Please clock in first');
            return;
        }

        $this->todayAttendance->update([
            'clock_out' => now(),
        ]);

        $this->todayAttendance->updateCalculatedFields();
        $this->loadTodayAttendance();
        session()->flash('success', 'Clocked out successfully!');
        $this->closeModal();
    }

    public function hydrate()
    {
        $this->loadTodayAttendance();
    }

    public function render()
    {
        return view('livewire.clock-in-modal');
    }
}
