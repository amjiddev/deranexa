<?php

namespace App\Livewire;

use App\Models\Attendance;
use App\Models\AttendanceRequest;
use Livewire\Component;

class RequestCorrectionComponent extends Component
{
    public $userId;
    public $selectedDate = null;
    public $selectedAttendance = null;

    public $showModal = false;
    public $requestType = 'both';
    public $requestedClockIn = '';
    public $requestedClockOut = '';
    public $reason = '';
    public $isSubmitting = false;

    public function mount($userId)
    {
        $this->userId = $userId;
    }

    public function render()
    {
        return view('livewire.request-correction-component');
    }

    public function selectDate($date)
    {
        $this->selectedDate = $date;
        $this->selectedAttendance = Attendance::where('user_id', $this->userId)
            ->where('date', $date)
            ->first();

        if (!$this->selectedAttendance) {
            $this->dispatch('notify', message: 'No attendance record found for this date', type: 'error');
            return;
        }

        // Check if a pending request already exists for this date
        $existingRequest = AttendanceRequest::where('user_id', $this->userId)
            ->where('attendance_date', $date)
            ->where('status', 'pending')
            ->first();

        if ($existingRequest) {
            $this->dispatch('notify', message: 'A pending request already exists for this date', type: 'warning');
            return;
        }

        // Pre-fill with current times
        $this->requestedClockIn = $this->selectedAttendance->clock_in?->format('H:i') ?? '';
        $this->requestedClockOut = $this->selectedAttendance->clock_out?->format('H:i') ?? '';
        $this->requestType = 'both';
        $this->reason = '';

        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->selectedDate = null;
        $this->selectedAttendance = null;
        $this->requestType = 'both';
        $this->requestedClockIn = '';
        $this->requestedClockOut = '';
        $this->reason = '';
    }

    public function submitRequest()
    {
        $this->validate([
            'requestType' => 'required|in:clock_in,clock_out,both',
            'reason' => 'required|string|min:10|max:500',
        ]);

        // Validate time fields based on type
        if ($this->requestType === 'clock_in' || $this->requestType === 'both') {
            $this->validate([
                'requestedClockIn' => 'required|date_format:H:i',
            ]);
        }

        if ($this->requestType === 'clock_out' || $this->requestType === 'both') {
            $this->validate([
                'requestedClockOut' => 'required|date_format:H:i',
            ]);
        }

        $this->isSubmitting = true;

        try {
            $dateString = \Carbon\Carbon::parse($this->selectedDate)->format('Y-m-d');
            $requestedClockInFull = null;
            $requestedClockOutFull = null;

            if ($this->requestType === 'clock_in' || $this->requestType === 'both') {
                $requestedClockInFull = \Carbon\Carbon::parse($dateString . ' ' . $this->requestedClockIn)->format('Y-m-d H:i:s');
            }

            if ($this->requestType === 'clock_out' || $this->requestType === 'both') {
                $requestedClockOutFull = \Carbon\Carbon::parse($dateString . ' ' . $this->requestedClockOut)->format('Y-m-d H:i:s');
            }

            // Create the request
            $correctionRequest = AttendanceRequest::create([
                'user_id' => $this->userId,
                'attendance_date' => $dateString,
                'current_clock_in' => $this->selectedAttendance->clock_in,
                'current_clock_out' => $this->selectedAttendance->clock_out,
                'requested_clock_in' => $requestedClockInFull,
                'requested_clock_out' => $requestedClockOutFull,
                'type' => $this->requestType,
                'reason' => $this->reason,
                'status' => 'pending',
            ]);

            // Notify approvers
            $this->notifyApprovers($correctionRequest);

            $this->dispatch('notify', message: 'Request submitted successfully! Pending admin approval.', type: 'success');
            $this->closeModal();
            $this->dispatch('$refresh');
        } catch (\Exception $e) {
            $this->dispatch('notify', message: 'Error: ' . $e->getMessage(), type: 'error');
        } finally {
            $this->isSubmitting = false;
        }
    }

    private function notifyApprovers($correctionRequest)
    {
        $approvers = \App\Models\User::role(['admin', 'super_admin', 'manager'])
            ->get();

        $user = \App\Models\User::find($this->userId);

        foreach ($approvers as $approver) {
            \App\Models\AttendanceNotification::notify(
                $approver->id,
                'approval',
                'New Attendance Correction Request',
                "{$user->name} has submitted an attendance correction request for " . \Carbon\Carbon::parse($correctionRequest->attendance_date)->format('M d, Y'),
                ['requestId' => $correctionRequest->id],
                route('admin.attendance.reports')
            );
        }
    }
}
