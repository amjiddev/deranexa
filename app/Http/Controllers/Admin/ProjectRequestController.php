<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\ProjectRequestDataTable;
use App\Http\Controllers\Controller;
use App\Models\ProjectRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProjectRequestController extends Controller
{
    public function index(ProjectRequestDataTable $dt): View|JsonResponse
    {
        return $dt->render('admin.inquiries.project.index');
    }

    public function show(ProjectRequest $project): View
    {
        // Mark as seen (only if the seen_at column exists in the database)
        try {
            $project->markAsSeen();
        } catch (\Exception $e) {
            // Column might not exist yet if migration hasn't run
            // Silently fail - admin can still view the request
        }
        
        return view('admin.inquiries.project.show', compact('project'));
    }

    public function updateStatus(Request $request, ProjectRequest $project): RedirectResponse
    {
        $v = $request->validate([
            'status' => ['required', 'in:open,in_review,quoted,rejected'],
        ]);

        $project->update($v);

        return redirect()->back()
            ->with('success', 'Project request status updated successfully.');
    }

    public function destroy(ProjectRequest $project): RedirectResponse
    {
        if ($project->file_attachment) {
            Storage::disk('public')->delete($project->file_attachment);
        }

        $project->delete();

        return redirect()->route('admin.inquiries.project.index')
            ->with('success', 'Project request deleted successfully.');
    }

    public function bulkUpdateStatus(Request $request): JsonResponse
    {
        $v = $request->validate([
            'ids' => ['required', 'array'],
            'status' => ['required', 'in:open,in_review,quoted,rejected'],
        ]);

        ProjectRequest::whereIn('id', $v['ids'])->update(['status' => $v['status']]);

        return response()->json(['success' => true, 'message' => 'Status updated for selected project requests.']);
    }
}
