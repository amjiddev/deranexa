<?php

namespace App\Mail;

use App\Models\ContactInquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactInquiryAdminMail extends Mailable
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
            subject: '📧 New Contact Inquiry - ' . $this->contactInquiry->getFullName(),
            from: env('MAIL_FROM_ADDRESS'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-inquiry-admin',
            with: [
                'contactInquiry' => $this->contactInquiry,
            ],
        );
    }
}
