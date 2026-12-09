<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\ContactInquiriesDataTable;
use App\DataTables\ProjectRequestDataTable;
use App\DataTables\QuestionsDataTable;
use App\Http\Controllers\Controller;
use App\Models\ContactInquiry;
use App\Models\ProjectRequest;
use App\Models\Question;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InquiryController extends Controller
{
    // ── Contact Inquiries ──────────────────────────────────────
    public function contactIndex(ContactInquiriesDataTable $dt): View|JsonResponse
    {
        return $dt->render('admin.inquiries.contact.index');
    }

    public function contactShow(ContactInquiry $inquiry): View
    {
        return view('admin.inquiries.contact.show', compact('inquiry'));
    }

    public function contactUpdateStatus(Request $request, ContactInquiry $inquiry): RedirectResponse
    {
        $inquiry->update(['status' => $request->validate(['status' => 'required|in:new,read,replied,closed'])['status']]);
        return back()->with('success', 'Status updated.');
    }

    public function contactDestroy(ContactInquiry $inquiry): RedirectResponse
    {
        $inquiry->delete();
        return redirect()->route('admin.inquiries.contact.index')->with('success', 'Inquiry deleted.');
    }

    // ── Project Requests ───────────────────────────────────────
    public function projectIndex(ProjectRequestDataTable $dt): View|JsonResponse
    {
        return $dt->render('admin.inquiries.projects.index');
    }

    public function projectShow(ProjectRequest $project): View
    {
        return view('admin.inquiries.projects.show', compact('project'));
    }

    public function projectUpdateStatus(Request $request, ProjectRequest $project): RedirectResponse
    {
        $project->update(['status' => $request->validate(['status' => 'required|in:new,reviewing,accepted,rejected'])['status']]);
        return back()->with('success', 'Status updated.');
    }

    public function projectDestroy(ProjectRequest $project): RedirectResponse
    {
        $project->delete();
        return redirect()->route('admin.inquiries.projects.index')->with('success', 'Project request deleted.');
    }

    // ── Questions ──────────────────────────────────────────────
    public function questionIndex(QuestionsDataTable $dt): View|JsonResponse
    {
        return $dt->render('admin.inquiries.questions.index');
    }

    public function questionShow(Question $question): View
    {
        return view('admin.inquiries.questions.show', compact('question'));
    }

    public function questionDestroy(Question $question): RedirectResponse
    {
        $question->delete();
        return redirect()->route('admin.inquiries.questions.index')->with('success', 'Question deleted.');
    }
}
