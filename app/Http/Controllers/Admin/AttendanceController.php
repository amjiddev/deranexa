<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    /**
     * Display user's own attendance records (My Attendance).
     */
    public function myAttendance(Request $request): View
    {
        $user = auth()->user();
        $currentMonth = $request->get('month', now()->month);
        $currentYear = $request->get('year', now()->year);

        return view('admin.attendance.my-attendance', compact('user', 'currentMonth', 'currentYear'));
    }

    /**
     * Display team attendance records (Team Attendance).
     */
    public function teamAttendance(Request $request): View
    {
        $user = auth()->user();

        $currentMonth = $request->get('month', now()->month);
        $currentYear = $request->get('year', now()->year);
        $selectedUserId = $request->get('user_id', $user->id);

        // Get team members
        $teamMembers = User::where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        return view('admin.attendance.team-attendance', compact(
            'user',
            'currentMonth',
            'currentYear',
            'selectedUserId',
            'teamMembers'
        ));
    }

    /**
     * Display pending attendance correction requests.
     */
    public function pendingApprovals(Request $request): View
    {
        return view('admin.attendance.pending-approvals');
    }

    /**
     * Display attendance reports.
     */
    public function reports(Request $request): View
    {
        return view('admin.attendance.reports');
    }

    /**
     * Display attendance settings.
     */
    public function settings(): View
    {
        return view('admin.attendance.settings');
    }
}
