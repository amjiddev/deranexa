<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\ContactInquiriesDataTable;
use App\Http\Controllers\Controller;
use App\Models\ContactInquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactInquiryController extends Controller
{
    public function index(ContactInquiriesDataTable $dt): View|JsonResponse
    {
        return $dt->render('admin.inquiries.contact.index');
    }

    public function show(ContactInquiry $inquiry): View
    {
        if ($inquiry->isUnread()) {
            $inquiry->markAsRead();
        }
        return view('admin.inquiries.contact.show', compact('inquiry'));
    }

    public function updateStatus(Request $request, ContactInquiry $inquiry): RedirectResponse
    {
        $v = $request->validate([
            'status' => ['required', 'in:read,unread,open,resolved'],
        ]);

        $inquiry->update($v);

        return redirect()->back()
            ->with('success', 'Inquiry status updated successfully.');
    }

    public function destroy(ContactInquiry $inquiry): RedirectResponse
    {
        $inquiry->delete();

        return redirect()->route('admin.inquiries.contact.index')
            ->with('success', 'Inquiry deleted successfully.');
    }

    public function bulkUpdateStatus(Request $request): JsonResponse
    {
        $v = $request->validate([
            'ids' => ['required', 'array'],
            'status' => ['required', 'in:read,unread,open,resolved'],
        ]);

        ContactInquiry::whereIn('id', $v['ids'])->update(['status' => $v['status']]);

        return response()->json(['success' => true, 'message' => 'Status updated for selected inquiries.']);
    }
}
