<?php

namespace App\Livewire;

use App\Models\AttendanceRequest;
use Illuminate\Contracts\Pagination\Paginator;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class PendingApprovalsComponent extends Component
{
    use WithPagination;

    #[Url]
    public $status = 'pending';

    #[Url]
    public $search = '';

    public $perPage = 15;

    public $selectedRequest = null;
    public $showApprovalModal = false;
    public $approvalComment = '';
    public $rejectionReason = '';
    public $isApproving = false;
    public $isRejecting = false;

    public function render()
    {
        $requests = $this->getRequests();

        return view('livewire.pending-approvals-component', [
            'requests' => $requests,
            'totalCount' => AttendanceRequest::pending()->count(),
        ]);
    }

    private function getRequests(): Paginator
    {
        $query = AttendanceRequest::with('user', 'approver')
            ->where('status', $this->status);

        if ($this->search) {
            $query->whereHas('user', function ($q) {
                $q->where('name', 'like', "%{$this->search}%")
                  ->orWhere('email', 'like', "%{$this->search}%");
            });
        }

        return $query->orderBy('created_at', 'desc')
            ->paginate($this->perPage);
    }

    public function selectRequest($requestId)
    {
        $this->selectedRequest = AttendanceRequest::with('user', 'approver')->find($requestId);
        $this->showApprovalModal = true;
    }

    public function closeModal()
    {
        $this->showApprovalModal = false;
        $this->selectedRequest = null;
        $this->approvalComment = '';
        $this->rejectionReason = '';
        $this->isApproving = false;
        $this->isRejecting = false;
    }

    public function approve()
    {
        if (!$this->selectedRequest) {
            return;
        }

        $this->isApproving = true;

        try {
            $this->selectedRequest->approve(auth()->id(), $this->approvalComment);

            // Create notification
            \App\Models\AttendanceNotification::notify(
                $this->selectedRequest->user_id,
                'approval',
                'Attendance Correction Approved',
                'Your attendance correction request for ' . $this->selectedRequest->attendance_date->format('M d, Y') . ' has been approved.'
            );

            $this->dispatch('notify', message: 'Request approved successfully!', type: 'success');
            $this->closeModal();
            $this->dispatch('$refresh');
        } catch (\Exception $e) {
            $this->dispatch('notify', message: 'Error: ' . $e->getMessage(), type: 'error');
        } finally {
            $this->isApproving = false;
        }
    }

    public function reject()
    {
        if (!$this->selectedRequest) {
            return;
        }

        $this->validate([
            'rejectionReason' => 'required|string|min:5|max:500',
        ]);

        $this->isRejecting = true;

        try {
            $this->selectedRequest->reject(auth()->id(), $this->rejectionReason);

            // Create notification
            \App\Models\AttendanceNotification::notify(
                $this->selectedRequest->user_id,
                'rejection',
                'Attendance Correction Rejected',
                'Your attendance correction request for ' . $this->selectedRequest->attendance_date->format('M d, Y') . ' has been rejected: ' . substr($this->rejectionReason, 0, 50) . '...'
            );

            $this->dispatch('notify', message: 'Request rejected successfully!', type: 'success');
            $this->closeModal();
            $this->dispatch('$refresh');
        } catch (\Exception $e) {
            $this->dispatch('notify', message: 'Error: ' . $e->getMessage(), type: 'error');
        } finally {
            $this->isRejecting = false;
        }
    }

    public function filterByStatus($status)
    {
        $this->status = $status;
        $this->resetPage();
    }

    public function updated($property)
    {
        if (in_array($property, ['search'])) {
            $this->resetPage();
        }
    }
}
