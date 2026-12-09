<?php

namespace App\Jobs;

use App\Mail\ProjectRequestAdminMail;
use App\Models\ProjectRequest;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

/**
 * Job: Send Project Request Email to Admin
 * 
 * This job sends project request notification emails to a specific admin user.
 * 
 * Queue: emails
 * Timeout: 30 seconds
 * Retries: 3 times
 */
class SendProjectRequestAdminEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $backoff = 60;
    public $timeout = 30;
    public $deleteWhenMissingModels = true;

    public function __construct(
        public ProjectRequest $projectRequest,
        public User $admin
    ) {
        $this->onQueue('emails');
    }

    public function handle(): void
    {
        try {
            \Log::info('Sending admin notification email for project request', [
                'to' => $this->admin->email,
                'admin_name' => $this->admin->name,
                'request_id' => $this->projectRequest->id,
            ]);

            Mail::to($this->admin->email)->send(new ProjectRequestAdminMail($this->projectRequest));

            \Log::info('✓ Admin email sent successfully for project request', [
                'email' => $this->admin->email,
                'request_id' => $this->projectRequest->id,
            ]);
        } catch (\Exception $e) {
            \Log::error('✗ Failed to send admin email for project request', [
                'email' => $this->admin->email,
                'request_id' => $this->projectRequest->id,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    public function failed(\Throwable $exception): void
    {
        \Log::error('✗ Project request admin email job failed permanently', [
            'email' => $this->admin->email,
            'request_id' => $this->projectRequest->id,
            'error' => $exception->getMessage(),
        ]);
    }
}
