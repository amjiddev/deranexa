<?php

namespace App\Mail;

use App\Models\ProjectRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ProjectRequestAdminMail extends Mailable
{
    use Queueable, SerializesModels;

    public ProjectRequest $projectRequest;

    public function __construct(ProjectRequest $projectRequest)
    {
        $this->projectRequest = $projectRequest;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '🎯 New Project Request - ' . $this->projectRequest->name,
            from: env('MAIL_FROM_ADDRESS'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.project-request-admin',
            with: [
                'projectRequest' => $this->projectRequest,
            ],
        );
    }
}
