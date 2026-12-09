<?php

namespace App\Jobs;

use App\Mail\ProjectRequestClientMail;
use App\Models\ProjectRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

/**
 * Job: Send Project Request Confirmation Email to Client
 * 
 * This job sends a confirmation email to the client who submitted
 * a project request form.
 * 
 * Queue: emails
 * Timeout: 30 seconds
 * Retries: 3 times
 */
class SendProjectRequestClientEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $backoff = 60;
    public $timeout = 30;
    public $deleteWhenMissingModels = true;

    public function __construct(
        public ProjectRequest $projectRequest
    ) {
        $this->onQueue('emails');
    }

    public function handle(): void
    {
        try {
            \Log::info('Sending client confirmation email for project request', [
                'to' => $this->projectRequest->email,
                'request_id' => $this->projectRequest->id,
            ]);

            Mail::to($this->projectRequest->email)->send(new ProjectRequestClientMail($this->projectRequest));

            \Log::info('✓ Client confirmation email sent successfully', [
                'email' => $this->projectRequest->email,
                'request_id' => $this->projectRequest->id,
            ]);
        } catch (\Exception $e) {
            \Log::error('✗ Failed to send client confirmation email', [
                'email' => $this->projectRequest->email,
                'request_id' => $this->projectRequest->id,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    public function failed(\Throwable $exception): void
    {
        \Log::error('✗ Project request client email job failed permanently', [
            'email' => $this->projectRequest->email,
            'request_id' => $this->projectRequest->id,
            'error' => $exception->getMessage(),
        ]);
    }
}
