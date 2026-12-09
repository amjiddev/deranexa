<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\NewsletterSubscriptionDataTable;
use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscription;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsletterSubscriptionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(NewsletterSubscriptionDataTable $dt): View|JsonResponse
    {
        return $dt->render('admin.inquiries.newsletter.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(NewsletterSubscription $newsletter): View
    {
        return view('admin.inquiries.newsletter.show', compact('newsletter'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(NewsletterSubscription $newsletter): RedirectResponse
    {
        $newsletter->delete();

        return redirect()->route('admin.inquiries.newsletter.index')
            ->with('success', 'Newsletter subscription deleted successfully.');
    }

    /**
     * Toggle subscription status.
     */
    public function toggleStatus(NewsletterSubscription $newsletter): JsonResponse
    {
        $newsletter->toggleStatus();

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully.',
            'status' => $newsletter->status,
            'badge' => $newsletter->statusBadge,
        ]);
    }

    /**
     * Bulk delete subscriptions.
     */
    public function bulkDelete(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['exists:newsletter_subscriptions,id'],
        ]);

        $count = NewsletterSubscription::whereIn('id', $validated['ids'])->delete();

        return response()->json([
            'success' => true,
            'message' => "{$count} subscription(s) deleted successfully.",
        ]);
    }

    /**
     * Export subscriptions to CSV.
     */
    public function exportCsv(Request $request)
    {
        $query = NewsletterSubscription::query();

        // Apply filters if present
        if ($status = $request->input('status')) {
            if ($status === 'active') {
                $query->active();
            } elseif ($status === 'inactive') {
                $query->inactive();
            }
        }

        if ($sort = $request->input('sort')) {
            if ($sort === 'newest') {
                $query->newest();
            } elseif ($sort === 'oldest') {
                $query->oldest();
            }
        }

        $subscriptions = $query->get();

        $filename = 'newsletter_subscriptions_' . date('Y-m-d_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($subscriptions) {
            $file = fopen('php://output', 'w');
            
            // Add CSV headers
            fputcsv($file, ['Email', 'Status', 'Subscribed Date', 'Created Date']);
            
            // Add data rows
            foreach ($subscriptions as $subscription) {
                fputcsv($file, [
                    $subscription->email,
                    ucfirst($subscription->status),
                    $subscription->subscribed_at ? $subscription->subscribed_at->format('Y-m-d H:i:s') : '-',
                    $subscription->created_at->format('Y-m-d H:i:s'),
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
