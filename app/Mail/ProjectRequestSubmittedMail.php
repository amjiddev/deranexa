<?php

namespace App\Mail;

use App\Models\ProjectRequest;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ProjectRequestSubmittedMail extends Mailable
{
    public function __construct(public ProjectRequest $projectRequest)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Project Request Has Been Submitted - DeraNexa',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.project-request-submitted',
        );
    }
}
