<?php

namespace App\Http\Controllers\API;

use App\Models\LeaveRequest;
use App\Models\LeaveBalance;
use App\Models\AttendanceAuditLog;
use App\Models\AttendanceNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class LeaveManagementController extends \App\Http\Controllers\Controller
{
    /**
     * Get leave balance for user.
     */
    public function getLeaveBalance($userId = null): JsonResponse
    {
        try {
            $userId = $userId ?? Auth::id();
            $year = now()->year;

            $balance = LeaveBalance::firstOrCreate(
                ['user_id' => $userId, 'year' => $year],
                [
                    'annual_balance' => 20,
                    'sick_balance' => 10,
                    'personal_balance' => 5,
                ]
            );

            return response()->json([
                'success' => true,
                'data' => [
                    'year' => $year,
                    'balance' => $balance->getBalanceArray(),
                    'utilization' => $balance->getUtilizationPercentage(),
                    'total_available' => $balance->getTotalAvailableLeave(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch leave balance: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Submit leave request.
     */
    public function submitLeaveRequest(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'start_date' => 'required|date|after_or_equal:today',
                'end_date' => 'required|date|after_or_equal:start_date',
                'type' => 'required|in:annual,sick,personal,public_holiday,other',
                'reason' => 'required|string|min:5|max:500',
                'attachment' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            ]);

            $user = Auth::user();
            $startDate = new \DateTime($validated['start_date']);
            $endDate = new \DateTime($validated['end_date']);
            $daysRequested = $startDate->diff($endDate)->days + 1;

            // Check for overlapping leaves
            if (LeaveRequest::forUser($user->id)
                ->where('status', 'approved')
                ->inDateRange($validated['start_date'], $validated['end_date'])
                ->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Leave already exists for these dates',
                ], 409);
            }

            // Check balance
            $balance = LeaveBalance::where('user_id', $user->id)
                ->where('year', now()->year)
                ->first();

            if (!$balance) {
                $balance = LeaveBalance::create([
                    'user_id' => $user->id,
                    'year' => now()->year,
                ]);
            }

            $availableBalance = match($validated['type']) {
                'annual' => $balance->getAvailableAnnualLeave(),
                'sick' => $balance->getAvailableSickLeave(),
                'personal' => $balance->getAvailablePersonalLeave(),
                default => 0,
            };

            if ($daysRequested > $availableBalance && $validated['type'] !== 'public_holiday') {
                return response()->json([
                    'success' => false,
                    'message' => "Insufficient {$validated['type']} leave balance. Available: {$availableBalance} days",
                ], 422);
            }

            // Handle attachment
            $attachmentPath = null;
            if ($request->hasFile('attachment')) {
                $attachmentPath = $request->file('attachment')->store('leave-attachments');
            }

            // Create leave request
            $leaveRequest = LeaveRequest::create([
                'user_id' => $user->id,
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'type' => $validated['type'],
                'reason' => $validated['reason'],
                'days_requested' => $daysRequested,
                'attachment_path' => $attachmentPath,
            ]);

            // Log action
            AttendanceAuditLog::log(
                $user->id,
                'leave_request',
                'leave_request',
                $leaveRequest->id,
                null,
                [
                    'type' => $validated['type'],
                    'days' => $daysRequested,
                    'dates' => "{$validated['start_date']} to {$validated['end_date']}",
                ],
                'Leave request submitted'
            );

            // Notify approvers
            $this->notifyApprovers($user, $leaveRequest);

            return response()->json([
                'success' => true,
                'message' => 'Leave request submitted successfully',
                'requestId' => $leaveRequest->id,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to submit leave request: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get leave requests for user.
     */
    public function getUserLeaveRequests(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();

            $query = LeaveRequest::forUser($user->id);

            if ($status = $request->get('status')) {
                $query->where('status', $status);
            }

            $requests = $query->orderBy('created_at', 'desc')->paginate(15);

            return response()->json([
                'success' => true,
                'data' => $requests->map(fn($req) => [
                    'id' => $req->id,
                    'type' => $req->getTypeLabel(),
                    'start_date' => $req->start_date->toDateString(),
                    'end_date' => $req->end_date->toDateString(),
                    'days' => $req->days_requested,
                    'reason' => $req->reason,
                    'status' => $req->status,
                    'approver_name' => $req->approver?->name,
                    'approver_comment' => $req->approver_comment,
                    'approved_at' => $req->approved_at?->toIso8601String(),
                ]),
                'pagination' => [
                    'total' => $requests->total(),
                    'current_page' => $requests->currentPage(),
                    'per_page' => $requests->perPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch leave requests: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get pending leave requests for approval.
     */
    public function getPendingLeaveRequests(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();

            if (!$user->hasAnyRole(['super_admin', 'admin', 'manager'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 403);
            }

            $query = LeaveRequest::pending()->with('user', 'approver');

            $requests = $query->orderBy('created_at', 'desc')->paginate(15);

            return response()->json([
                'success' => true,
                'data' => $requests->map(fn($req) => [
                    'id' => $req->id,
                    'employee' => $req->user->name,
                    'employee_email' => $req->user->email,
                    'type' => $req->getTypeLabel(),
                    'start_date' => $req->start_date->toDateString(),
                    'end_date' => $req->end_date->toDateString(),
                    'days' => $req->days_requested,
                    'reason' => $req->reason,
                    'status' => $req->status,
                ]),
                'pagination' => [
                    'total' => $requests->total(),
                    'current_page' => $requests->currentPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch pending requests: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Approve leave request.
     */
    public function approveLeaveRequest(Request $request, $id): JsonResponse
    {
        try {
            $request->validate([
                'comment' => 'nullable|string|max:500',
            ]);

            $user = Auth::user();

            if (!$user->hasAnyRole(['super_admin', 'admin', 'manager'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 403);
            }

            $leaveRequest = LeaveRequest::findOrFail($id);

            if ($leaveRequest->status !== 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'Request already processed',
                ], 409);
            }

            $leaveRequest->approve($user->id, $request->get('comment'));

            // Log action
            AttendanceAuditLog::log(
                $leaveRequest->user_id,
                'leave_approval',
                'leave_request',
                $leaveRequest->id,
                null,
                ['status' => 'approved'],
                'Leave request approved by ' . $user->name
            );

            // Notify employee
            AttendanceNotification::notify(
                $leaveRequest->user_id,
                'leave_approved',
                'Leave Request Approved',
                'Your leave request for ' . $leaveRequest->start_date->format('M d') . ' to ' . $leaveRequest->end_date->format('M d, Y') . ' has been approved.'
            );

            return response()->json([
                'success' => true,
                'message' => 'Leave request approved',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to approve request: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Reject leave request.
     */
    public function rejectLeaveRequest(Request $request, $id): JsonResponse
    {
        try {
            $request->validate([
                'comment' => 'required|string|min:5|max:500',
            ]);

            $user = Auth::user();

            if (!$user->hasAnyRole(['super_admin', 'admin', 'manager'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 403);
            }

            $leaveRequest = LeaveRequest::findOrFail($id);

            if ($leaveRequest->status !== 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'Request already processed',
                ], 409);
            }

            $leaveRequest->reject($user->id, $request->get('comment'));

            // Log action
            AttendanceAuditLog::log(
                $leaveRequest->user_id,
                'leave_rejection',
                'leave_request',
                $leaveRequest->id,
                null,
                ['status' => 'rejected'],
                'Leave request rejected by ' . $user->name
            );

            // Notify employee
            AttendanceNotification::notify(
                $leaveRequest->user_id,
                'leave_rejected',
                'Leave Request Rejected',
                'Your leave request for ' . $leaveRequest->start_date->format('M d') . ' has been rejected.'
            );

            return response()->json([
                'success' => true,
                'message' => 'Leave request rejected',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to reject request: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Mark attendance as on leave for approved dates.
     */
    public function markAttendanceAsLeave(LeaveRequest $leaveRequest): JsonResponse
    {
        try {
            $startDate = $leaveRequest->start_date;
            $endDate = $leaveRequest->end_date;

            // Update attendance records for all dates in range
            \App\Models\Attendance::where('user_id', $leaveRequest->user_id)
                ->whereBetween('date', [$startDate, $endDate])
                ->update(['leave_type' => $leaveRequest->type]);

            return response()->json([
                'success' => true,
                'message' => 'Attendance marked as leave',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to mark attendance: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Notify approvers about leave request.
     */
    private function notifyApprovers($user, $leaveRequest): void
    {
        $approvers = \App\Models\User::role(['admin', 'super_admin', 'manager'])->get();

        foreach ($approvers as $approver) {
            AttendanceNotification::notify(
                $approver->id,
                'leave_request',
                'New Leave Request',
                "{$user->name} has submitted a leave request for " . $leaveRequest->start_date->format('M d, Y'),
                ['requestId' => $leaveRequest->id],
                route('admin.leaves.pending')
            );
        }
    }
}
