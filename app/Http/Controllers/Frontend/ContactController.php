<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\QuestionReceivedMail;
use App\Models\ContactInquiry;
use App\Models\ContactPageSettings;
use App\Models\ProjectRequest;
use App\Models\Question;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ContactController extends Controller
{
    /**
     * Display contact page.
     */
    public function index(): View
    {
        $settings = ContactPageSettings::getCached();
        return view('frontend.contact', compact('settings'));
    }

    /**
     * Submit contact form via AJAX.
     */
    public function submitContact(Request $request): JsonResponse
    {
        $v = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            'email_subscribed' => ['nullable', 'boolean'],
            'terms_agreed' => ['required', 'accepted'],
            'g-recaptcha-response' => ['required'],
        ]);

        // Verify reCAPTCHA v3
        $recaptchaResponse = $v['g-recaptcha-response'];
        if (!$this->verifyRecaptcha($recaptchaResponse)) {
            return response()->json([
                'success' => false,
                'message' => 'reCAPTCHA verification failed. Please try again.',
            ], 422);
        }

        // Create inquiry
        $inquiry = ContactInquiry::create([
            'first_name' => $v['first_name'],
            'last_name' => $v['last_name'],
            'phone' => $v['phone'],
            'email' => $v['email'],
            'company' => $v['company'],
            'message' => $v['message'],
            'terms_agreed' => true,
            'status' => 'unread',
            'email_subscribed' => $v['email_subscribed'] ?? false,
        ]);

        // Create notification
        NotificationService::notifyContactInquiry($inquiry->id, $v['first_name'] . ' ' . $v['last_name'], $v['email']);

        // Send email notification to admin/superadmin users
        try {
            \App\Services\ContactInquiryMailService::sendAdminEmails($inquiry);
        } catch (\Exception $e) {
            \Log::error('Failed to send contact inquiry notification emails', [
                'error' => $e->getMessage(),
                'inquiry_id' => $inquiry->id,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Thank you for your message! We\'ll get back to you shortly.',
        ]);
    }

    /**
     * Submit project request form via AJAX.
     */
    public function submitProjectRequest(Request $request): JsonResponse
    {
        $v = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'project_description' => ['required', 'string', 'min:20', 'max:5000'],
            'budget_range' => ['required', 'string', 'in:under_5k,5k_10k,10k_25k,25k_50k,50k_plus'],
            'timeline' => ['required', 'string', 'in:immediate,1_month,2_3_months,3_6_months,flexible'],
            'file_attachment' => ['nullable', 'file', 'max:10240', 'mimes:pdf,doc,docx,xls,xlsx,txt'],
            'g-recaptcha-response' => ['required'],
        ]);

        // Verify reCAPTCHA v3
        $recaptchaResponse = $v['g-recaptcha-response'];
        if (!$this->verifyRecaptcha($recaptchaResponse)) {
            return response()->json([
                'success' => false,
                'message' => 'reCAPTCHA verification failed. Please try again.',
            ], 422);
        }

        // Handle file upload
        if ($request->hasFile('file_attachment')) {
            $v['file_attachment'] = $request->file('file_attachment')->store('project-requests', 'public');
        }

        // Create project request
        $project = ProjectRequest::create([
            'name' => $v['name'],
            'email' => $v['email'],
            'company' => $v['company'],
            'project_description' => $v['project_description'],
            'budget_range' => $v['budget_range'],
            'timeline' => $v['timeline'],
            'file_attachment' => $v['file_attachment'] ?? null,
            'status' => 'open',
        ]);

        \Log::info('Project request created from ContactController', [
            'id' => $project->id,
            'email' => $project->email,
        ]);

        // Create notification
        NotificationService::notifyProjectRequest($project->id, $v['name'], $v['budget_range']);

        // Send emails
        \App\Services\ProjectRequestMailService::sendProjectRequestEmails($project);

        return response()->json([
            'success' => true,
            'message' => 'Thank you for your project request! We\'ll review it and contact you soon.',
        ]);
    }

    /**
     * Submit question form via AJAX.
     */
    public function submitQuestion(Request $request): JsonResponse
    {
        try {
            $v = $request->validate([
                'name' => ['required', 'string', 'max:100'],
                'email' => ['required', 'email', 'max:255'],
                'question' => ['required', 'string', 'min:10', 'max:2000'],
                'g-recaptcha-response' => ['nullable', 'string'],
            ]);

            // Double-submission prevention: check if exact same data was submitted very recently
            $recentQuestion = Question::where('email', $v['email'])
                ->where('question', $v['question'])
                ->where('name', $v['name'])
                ->where('created_at', '>=', now()->subSeconds(10))
                ->first();

            if ($recentQuestion) {
                return response()->json([
                    'success' => false,
                    'message' => 'This question was just submitted. Please wait before submitting again.',
                ], 422);
            }

            // Create question
            $question = Question::create([
                'name' => $v['name'],
                'email' => $v['email'],
                'question' => $v['question'],
            ]);

            // Create notification
            NotificationService::notifyQuestion($question->id, $v['name'], $v['question']);

            // Send email notification to admin/superadmin users
            try {
                $adminEmails = \App\Models\User::role(['admin', 'super_admin'])
                    ->pluck('email')
                    ->toArray();
                
                // Fallback: send to site email if no admins exist
                if (empty($adminEmails)) {
                    $siteEmail = setting('site_email');
                    if ($siteEmail) {
                        $adminEmails = [$siteEmail];
                    }
                }
                
                if (!empty($adminEmails)) {
                    Mail::to($adminEmails)->send(new QuestionReceivedMail($question));
                    \Log::info('Question notification email sent', [
                        'question_id' => $question->id,
                        'to' => $adminEmails,
                    ]);
                } else {
                    \Log::warning('No admin emails or site email configured for question notification', [
                        'question_id' => $question->id,
                    ]);
                }
            } catch (\Exception $e) {
                \Log::error('Failed to send question notification email', [
                    'error' => $e->getMessage(),
                    'question_id' => $question->id,
                ]);
            }

            // Send confirmation email to customer
            try {
                $customerEmail = $v['email'];
                if ($customerEmail) {
                    // Send simple text confirmation email
                    Mail::raw(
                        "Hi {$v['name']},\n\n" .
                        "Thank you for your question! We've received your inquiry and our team will get back to you as soon as possible.\n\n" .
                        "Your Question:\n{$v['question']}\n\n" .
                        "We typically respond within 24 hours.\n\n" .
                        "Best regards,\n" . setting('site_name', 'DeraNexa'),
                        function ($message) use ($customerEmail) {
                            $message->to($customerEmail)
                                    ->subject('We Received Your Question - ' . setting('site_name', 'DeraNexa'));
                        }
                    );
                    \Log::info('Question confirmation email sent to customer', [
                        'question_id' => $question->id,
                        'to' => $customerEmail,
                    ]);
                }
            } catch (\Exception $e) {
                \Log::error('Failed to send question confirmation email to customer', [
                    'error' => $e->getMessage(),
                    'question_id' => $question->id,
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Thank you for your question! We\'ll answer it as soon as possible.',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Please fill in all required fields.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Question submission error', [
                'error' => $e->getMessage(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'An error occurred. Please try again.',
            ], 500);
        }
    }

    /**
     * Verify reCAPTCHA v3 token.
     */
    private function verifyRecaptcha(string $token): bool
    {
        $secretKey = config('services.recaptcha.secret_key');

        if (!$secretKey) {
            // If no secret key configured, skip verification (for development)
            return true;
        }

        try {
            $response = \Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $secretKey,
                'response' => $token,
            ]);

            $result = $response->json();

            // Success if score is above 0.5 (reCAPTCHA v3)
            return $result['success'] && ($result['score'] ?? 0) > 0.5;
        } catch (\Exception $e) {
            // On error, allow submission (fail open for user experience)
            return true;
        }
    }
}
