<?php

namespace App\Http\Controllers\API;

use App\Models\AttendanceAuditLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuditLogController extends \App\Http\Controllers\Controller
{
    /**
     * Get audit logs.
     */
    public function getAuditLogs(Request $request): JsonResponse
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

            $query = AttendanceAuditLog::with('user', 'performedBy');

            // Filters
            if ($userId = $request->get('user_id')) {
                $query->where('user_id', $userId);
            }

            if ($action = $request->get('action')) {
                $query->where('action', $action);
            }

            if ($startDate = $request->get('start_date')) {
                $query->where('created_at', '>=', $startDate);
            }

            if ($endDate = $request->get('end_date')) {
                $query->where('created_at', '<=', $endDate . ' 23:59:59');
            }

            $logs = $query->orderBy('created_at', 'desc')->paginate(50);

            return response()->json([
                'success' => true,
                'data' => $logs->map(fn($log) => [
                    'id' => $log->id,
                    'user_name' => $log->user->name,
                    'action' => $log->getActionLabel(),
                    'summary' => $log->getSummary(),
                    'performed_by' => $log->performedBy?->name,
                    'ip_address' => $log->ip_address,
                    'device_type' => $log->device_type,
                    'flagged' => $log->flagged_as_suspicious,
                    'reason' => $log->suspicious_reason,
                    'created_at' => $log->created_at->toIso8601String(),
                ]),
                'pagination' => [
                    'total' => $logs->total(),
                    'current_page' => $logs->currentPage(),
                    'per_page' => $logs->perPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch audit logs: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get suspicious activity.
     */
    public function getSuspiciousActivity(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();

            // Check permission
            if (!$user->hasRole('super_admin')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Only Super Admin can view suspicious activity',
                ], 403);
            }

            $logs = AttendanceAuditLog::suspicious()
                ->with('user', 'performedBy')
                ->orderBy('created_at', 'desc')
                ->paginate(50);

            return response()->json([
                'success' => true,
                'data' => $logs->map(fn($log) => [
                    'id' => $log->id,
                    'user_name' => $log->user->name,
                    'action' => $log->getActionLabel(),
                    'reason' => $log->suspicious_reason,
                    'ip_address' => $log->ip_address,
                    'device_type' => $log->device_type,
                    'created_at' => $log->created_at->toIso8601String(),
                ]),
                'pagination' => [
                    'total' => $logs->total(),
                    'current_page' => $logs->currentPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch suspicious activity: ' . $e->getMessage(),
            ], 500);
        }
    }
}
