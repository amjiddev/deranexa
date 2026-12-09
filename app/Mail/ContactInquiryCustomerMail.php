<?php

namespace App\Mail;

use App\Models\ContactInquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactInquiryCustomerMail extends Mailable
{
    use Queueable, SerializesModels;

    public ContactInquiry $contactInquiry;

    public function __construct(ContactInquiry $contactInquiry)
    {
        $this->contactInquiry = $contactInquiry;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'We Received Your Message - ' . setting('site_name', 'DeraNexa'),
            from: env('MAIL_FROM_ADDRESS'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-inquiry-customer',
            with: [
                'contactInquiry' => $this->contactInquiry,
            ],
        );
    }
}
