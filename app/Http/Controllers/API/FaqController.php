<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\JsonResponse;

class FaqController extends Controller
{
    /**
     * Get all active FAQs for public display.
     */
    public function index(): JsonResponse
    {
        $faqs = Faq::active()->ordered()->get(['id', 'question', 'answer']);

        return response()->json([
            'success' => true,
            'data' => $faqs,
        ]);
    }
}
