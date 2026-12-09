<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\QuestionsDataTable;
use App\Http\Controllers\Controller;
use App\Models\Question;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuestionController extends Controller
{
    public function index(QuestionsDataTable $dt): View|JsonResponse
    {
        return $dt->render('admin.inquiries.questions.index');
    }

    public function show(Question $question): View
    {
        $question->markAsSeen();
        return view('admin.inquiries.questions.show', compact('question'));
    }

    public function updateStatus(Request $request, Question $question): RedirectResponse
    {
        $v = $request->validate([
            'status' => ['required', 'in:unanswered,answered'],
        ]);

        $question->update($v);

        return redirect()->back()
            ->with('success', 'Question status updated successfully.');
    }

    public function destroy(Question $question): RedirectResponse
    {
        $question->delete();

        return redirect()->route('admin.inquiries.questions.index')
            ->with('success', 'Question deleted successfully.');
    }

    public function bulkUpdateStatus(Request $request): JsonResponse
    {
        $v = $request->validate([
            'ids' => ['required', 'array'],
            'status' => ['required', 'in:unanswered,answered'],
        ]);

        Question::whereIn('id', $v['ids'])->update(['status' => $v['status']]);

        return response()->json(['success' => true, 'message' => 'Status updated for selected questions.']);
    }
}
