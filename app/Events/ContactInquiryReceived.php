<?php

namespace App\Events;

use App\Models\ContactInquiry;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Event: Contact Inquiry Received
 * 
 * Fired when a new contact inquiry is submitted through the contact form.
 * 
 * Listeners:
 * - SendContactInquiryEmails
 * - CreateContactInquiryNotification
 * - LogContactInquiry
 */
class ContactInquiryReceived
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(
        public ContactInquiry $contactInquiry
    ) {
        //
    }
}
