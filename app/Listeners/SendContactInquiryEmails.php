<?php

namespace App\Listeners;

use App\Events\ContactInquiryReceived;
use App\Jobs\SendContactInquiryAdminEmail;
use App\Jobs\SendContactInquiryCustomerEmail;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;

/**
 * Listener: Send Contact Inquiry Emails
 * 
 * This listener dispatches queued jobs to send emails to:
 * 1. All admin/super_admin users
 * 2. The customer who submitted the inquiry
 * 
 * The listener itself should queue for better performance.
 */
class SendContactInquiryEmails implements ShouldQueue
{
    /**
     * The name of the queue the job should be sent to.
     *
     * @var string|null
     */
    public $queue = 'listeners';

    /**
     * Handle the event.
     */
    public function handle(ContactInquiryReceived $event): void
    {
        $contactInquiry = $event->contactInquiry;

        \Log::info('SendContactInquiryEmails listener triggered', [
            'inquiry_id' => $contactInquiry->id,
        ]);

        // Dispatch admin emails
        $admins = User::role(['admin', 'super_admin'])->get();

        foreach ($admins as $admin) {
            SendContactInquiryAdminEmail::dispatch($contactInquiry, $admin);
        }

        \Log::info('Dispatched admin emails for contact inquiry', [
            'inquiry_id' => $contactInquiry->id,
            'admin_count' => $admins->count(),
        ]);

        // Dispatch customer confirmation email
        SendContactInquiryCustomerEmail::dispatch($contactInquiry);

        \Log::info('Dispatched customer confirmation email', [
            'inquiry_id' => $contactInquiry->id,
            'customer_email' => $contactInquiry->email,
        ]);
    }

    /**
     * Handle a job failure.
     */
    public function failed(ContactInquiryReceived $event, \Throwable $exception): void
    {
        \Log::error('SendContactInquiryEmails listener failed', [
            'inquiry_id' => $event->contactInquiry->id,
            'error' => $exception->getMessage(),
        ]);
    }
}
