<?php

namespace App\Http\Controllers\API;

use App\Models\Attendance;
use App\Models\AttendanceRequest;
use App\Models\AttendanceNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceApprovalsController extends \App\Http\Controllers\Controller
{
    /**
     * Submit a correction request.
     */
    public function submitRequest(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'attendance_date'    => 'required|date|before_or_equal:today',
                'requested_clock_in' => 'nullable|date_format:Y-m-d H:i:s',
                'requested_clock_out' => 'nullable|date_format:Y-m-d H:i:s',
                'type'               => 'required|in:clock_in,clock_out,both',
                'reason'             => 'required|string|min:10|max:500',
            ]);

            $user = Auth::user();
            $date = $request->get('attendance_date');

            // Get current attendance record
            $attendance = Attendance::where('user_id', $user->id)
                ->where('date', $date)
                ->first();

            if (!$attendance) {
                return response()->json([
                    'success' => false,
                    'message' => 'No attendance record found for this date',
                ], 404);
            }

            // Create request
            $correctionRequest = AttendanceRequest::create([
                'user_id'             => $user->id,
                'attendance_date'     => $date,
                'current_clock_in'    => $attendance->clock_in,
                'current_clock_out'   => $attendance->clock_out,
                'requested_clock_in'  => $request->get('requested_clock_in'),
                'requested_clock_out' => $request->get('requested_clock_out'),
                'type'                => $request->get('type'),
                'reason'              => $request->get('reason'),
                'status'              => 'pending',
            ]);

            // Notify admins/managers
            $this->notifyApprovers($user, $correctionRequest);

            return response()->json([
                'success' => true,
                'message' => 'Correction request submitted successfully',
                'requestId' => $correctionRequest->id,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to submit request: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get pending requests.
     */
    public function getPending(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();

            // Check permission
            if (!$user->hasAnyRole(['super_admin', 'admin', 'manager'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 403);
            }

            $query = AttendanceRequest::with('user', 'approver')
                ->pending();

            // Managers can only see their team's requests
            if ($user->hasRole('manager')) {
                // This would need team assignment logic
                // For now, show all pending
            }

            $perPage = $request->get('per_page', 15);
            $requests = $query->orderBy('created_at', 'desc')
                ->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => $requests->map(fn($req) => [
                    'id'              => $req->id,
                    'employee'        => $req->user->name,
                    'employeeEmail'   => $req->user->email,
                    'date'            => $req->attendance_date->toDateString(),
                    'currentClockIn'  => $req->current_clock_in?->format('H:i:s'),
                    'currentClockOut' => $req->current_clock_out?->format('H:i:s'),
                    'requestedClockIn' => $req->requested_clock_in?->format('H:i:s'),
                    'requestedClockOut' => $req->requested_clock_out?->format('H:i:s'),
                    'type'            => $req->getTypeLabel(),
                    'reason'          => $req->reason,
                    'status'          => $req->status,
                ]),
                'pagination' => [
                    'total'        => $requests->total(),
                    'per_page'     => $requests->perPage(),
                    'current_page' => $requests->currentPage(),
                    'last_page'    => $requests->lastPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch requests: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get user's requests.
     */
    public function getUserRequests(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();

            $query = AttendanceRequest::where('user_id', $user->id);

            if ($status = $request->get('status')) {
                $query->where('status', $status);
            }

            $requests = $query->orderBy('created_at', 'desc')
                ->paginate(15);

            return response()->json([
                'success' => true,
                'data' => $requests->map(fn($req) => [
                    'id'              => $req->id,
                    'date'            => $req->attendance_date->toDateString(),
                    'type'            => $req->getTypeLabel(),
                    'reason'          => $req->reason,
                    'status'          => $req->status,
                    'approverComment' => $req->approver_comment,
                    'approvedAt'      => $req->approved_at?->toIso8601String(),
                ]),
                'pagination' => [
                    'total'        => $requests->total(),
                    'current_page' => $requests->currentPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch requests: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Approve a request.
     */
    public function approve(Request $request, $id): JsonResponse
    {
        try {
            $request->validate([
                'comment' => 'nullable|string|max:500',
            ]);

            $user = Auth::user();

            // Check permission
            if (!$user->hasAnyRole(['super_admin', 'admin', 'manager'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 403);
            }

            $correctionRequest = AttendanceRequest::findOrFail($id);

            if ($correctionRequest->status !== 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'Request already processed',
                ], 409);
            }

            $correctionRequest->approve($user->id, $request->get('comment'));

            // Notify employee
            AttendanceNotification::notify(
                $correctionRequest->user_id,
                'approval',
                'Attendance Correction Approved',
                'Your attendance correction request for ' . $correctionRequest->attendance_date->format('M d, Y') . ' has been approved.'
            );

            return response()->json([
                'success' => true,
                'message' => 'Request approved successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to approve request: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Reject a request.
     */
    public function reject(Request $request, $id): JsonResponse
    {
        try {
            $request->validate([
                'comment' => 'required|string|min:5|max:500',
            ]);

            $user = Auth::user();

            // Check permission
            if (!$user->hasAnyRole(['super_admin', 'admin', 'manager'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 403);
            }

            $correctionRequest = AttendanceRequest::findOrFail($id);

            if ($correctionRequest->status !== 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'Request already processed',
                ], 409);
            }

            $correctionRequest->reject($user->id, $request->get('comment'));

            // Notify employee
            AttendanceNotification::notify(
                $correctionRequest->user_id,
                'rejection',
                'Attendance Correction Rejected',
                'Your attendance correction request for ' . $correctionRequest->attendance_date->format('M d, Y') . ' has been rejected.'
            );

            return response()->json([
                'success' => true,
                'message' => 'Request rejected successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to reject request: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get notifications.
     */
    public function getNotifications(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();

            $query = AttendanceNotification::where('user_id', $user->id);

            if ($request->boolean('unread_only')) {
                $query->unread();
            }

            $notifications = $query->orderBy('created_at', 'desc')
                ->paginate(20);

            return response()->json([
                'success' => true,
                'unreadCount' => AttendanceNotification::where('user_id', $user->id)->unread()->count(),
                'data' => $notifications->map(fn($notif) => [
                    'id'        => $notif->id,
                    'type'      => $notif->type,
                    'title'     => $notif->title,
                    'message'   => $notif->message,
                    'read'      => $notif->read,
                    'actionUrl' => $notif->action_url,
                    'createdAt' => $notif->created_at->toIso8601String(),
                ]),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch notifications: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Mark notification as read.
     */
    public function markNotificationAsRead($id): JsonResponse
    {
        try {
            $user = Auth::user();

            $notification = AttendanceNotification::findOrFail($id);

            // Verify ownership
            if ($notification->user_id !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 403);
            }

            $notification->markAsRead();

            return response()->json([
                'success' => true,
                'message' => 'Notification marked as read',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to mark notification: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Notify approvers about the request.
     */
    private function notifyApprovers($user, $correctionRequest): void
    {
        // Get admins and managers
        $approvers = \App\Models\User::role(['admin', 'super_admin', 'manager'])
            ->get();

        foreach ($approvers as $approver) {
            AttendanceNotification::notify(
                $approver->id,
                'approval',
                'New Attendance Correction Request',
                "{$user->name} has submitted an attendance correction request for " . $correctionRequest->attendance_date->format('M d, Y'),
                ['requestId' => $correctionRequest->id],
                route('admin.attendance.reports')
            );
        }
    }
}
