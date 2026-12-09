<?php

namespace App\Services;

use App\Events\ContactInquiryReceived;
use App\Models\ContactInquiry;

/**
 * Contact Inquiry Mail Service
 * 
 * This service now dispatches events instead of directly sending emails.
 * The events trigger queued listeners which dispatch queued jobs.
 * 
 * This approach provides:
 * - Non-blocking HTTP responses
 * - Automatic retries on failure
 * - Better error handling
 * - Scalable email processing
 */
class ContactInquiryMailService
{
    /**
     * Dispatch contact inquiry received event.
     * 
     * This method fires an event that triggers queued listeners
     * to send emails to admins and the customer.
     */
    public static function sendEmails(ContactInquiry $contactInquiry): void
    {
        try {
            \Log::info('Dispatching ContactInquiryReceived event', [
                'inquiry_id' => $contactInquiry->id,
                'email' => $contactInquiry->email,
            ]);

            // Fire the event - listeners will handle email dispatch
            event(new ContactInquiryReceived($contactInquiry));

            \Log::info('✓ ContactInquiryReceived event dispatched', [
                'inquiry_id' => $contactInquiry->id,
            ]);
        } catch (\Exception $e) {
            \Log::error('✗ Failed to dispatch ContactInquiryReceived event', [
                'inquiry_id' => $contactInquiry->id,
                'error' => $e->getMessage(),
            ]);
            
            // Don't throw - we don't want to break the user's request
            // The event system will handle retries
        }
    }

    /**
     * Legacy method - deprecated but kept for backward compatibility.
     * 
     * @deprecated Use sendEmails() instead which dispatches events.
     */
    public static function sendAdminEmails(ContactInquiry $contactInquiry): void
    {
        self::sendEmails($contactInquiry);
    }

    /**
     * Legacy method - deprecated but kept for backward compatibility.
     * 
     * @deprecated Use sendEmails() instead which dispatches events.
     */
    public static function sendCustomerEmail(ContactInquiry $contactInquiry): void
    {
        // This is now handled by the ContactInquiryReceived event
        // No need to call separately
    }
}
