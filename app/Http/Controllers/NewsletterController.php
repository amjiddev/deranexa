<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscription;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    /**
     * Subscribe to newsletter.
     */
    public function subscribe(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ], [
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.max' => 'Email address is too long.',
        ]);

        // Normalize email
        $email = strtolower(trim($validated['email']));

        // Check if already subscribed
        $existing = NewsletterSubscription::where('email', $email)->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'You are already subscribed to our newsletter.',
            ], 422);
        }

        // Create new subscription
        NewsletterSubscription::create([
            'email' => $email,
            'status' => 'active',
            'subscribed_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Thank you for subscribing! Check your inbox for updates.',
        ]);
    }
}
