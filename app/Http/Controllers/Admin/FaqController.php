<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqController extends Controller
{
    /**
     * Display a listing of FAQs.
     */
    public function index(): View
    {
        return view('admin.modules.faqs.index');
    }

    /**
     * Get all FAQs for API.
     */
    public function list(): JsonResponse
    {
        $faqs = Faq::ordered()->get();

        return response()->json([
            'success' => true,
            'data' => $faqs,
        ]);
    }

    /**
     * Store a newly created FAQ.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'max:1000'],
            'answer' => ['required', 'string'],
            'is_active' => ['boolean'],
            'order' => ['nullable', 'integer', 'min:0'],
        ]);

        // If order is not provided, set it to the max + 1
        if (!isset($validated['order'])) {
            $validated['order'] = (Faq::max('order') ?? -1) + 1;
        }

        $faq = Faq::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'FAQ created successfully.',
            'data' => $faq,
        ], 201);
    }

    /**
     * Display the specified FAQ.
     */
    public function show(Faq $faq): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $faq,
        ]);
    }

    /**
     * Update the specified FAQ.
     */
    public function update(Request $request, Faq $faq): JsonResponse
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'max:1000'],
            'answer' => ['required', 'string'],
            'is_active' => ['boolean'],
            'order' => ['nullable', 'integer', 'min:0'],
        ]);

        $faq->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'FAQ updated successfully.',
            'data' => $faq,
        ]);
    }

    /**
     * Remove the specified FAQ.
     */
    public function destroy(Faq $faq): JsonResponse
    {
        $faq->delete();

        return response()->json([
            'success' => true,
            'message' => 'FAQ deleted successfully.',
        ]);
    }

    /**
     * Toggle FAQ active status.
     */
    public function toggleActive(Faq $faq): JsonResponse
    {
        $faq->toggleActive();

        return response()->json([
            'success' => true,
            'message' => 'FAQ status updated successfully.',
            'data' => $faq,
        ]);
    }

    /**
     * Reorder FAQs.
     */
    public function reorder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'faqs' => ['required', 'array'],
            'faqs.*.id' => ['required', 'exists:faqs,id'],
            'faqs.*.order' => ['required', 'integer', 'min:0'],
        ]);

        foreach ($validated['faqs'] as $faqData) {
            Faq::where('id', $faqData['id'])->update(['order' => $faqData['order']]);
        }

        return response()->json([
            'success' => true,
            'message' => 'FAQs reordered successfully.',
        ]);
    }
}
