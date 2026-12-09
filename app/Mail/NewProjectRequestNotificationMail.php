<?php

namespace App\Mail;

use App\Models\ProjectRequest;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class NewProjectRequestNotificationMail extends Mailable
{
    public function __construct(public ProjectRequest $projectRequest)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '🎯 New Project Request Received - DeraNexa Admin',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.new-project-request-notification',
        );
    }
}
