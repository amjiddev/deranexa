<?php

namespace App\Listeners;

use App\Events\ProjectRequestReceived;
use App\Jobs\SendProjectRequestAdminEmail;
use App\Jobs\SendProjectRequestClientEmail;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;

/**
 * Listener: Send Project Request Emails
 * 
 * This listener dispatches queued jobs to send emails to:
 * 1. All admin/super_admin users
 * 2. The client who submitted the project request
 */
class SendProjectRequestEmails implements ShouldQueue
{
    public $queue = 'listeners';

    /**
     * Handle the event.
     */
    public function handle(ProjectRequestReceived $event): void
    {
        $projectRequest = $event->projectRequest;

        \Log::info('SendProjectRequestEmails listener triggered', [
            'request_id' => $projectRequest->id,
        ]);

        // Dispatch admin emails
        $admins = User::role(['admin', 'super_admin'])->get();

        foreach ($admins as $admin) {
            SendProjectRequestAdminEmail::dispatch($projectRequest, $admin);
        }

        \Log::info('Dispatched admin emails for project request', [
            'request_id' => $projectRequest->id,
            'admin_count' => $admins->count(),
        ]);

        // Dispatch client confirmation email
        SendProjectRequestClientEmail::dispatch($projectRequest);

        \Log::info('Dispatched client confirmation email', [
            'request_id' => $projectRequest->id,
            'client_email' => $projectRequest->email,
        ]);
    }

    /**
     * Handle a job failure.
     */
    public function failed(ProjectRequestReceived $event, \Throwable $exception): void
    {
        \Log::error('SendProjectRequestEmails listener failed', [
            'request_id' => $event->projectRequest->id,
            'error' => $exception->getMessage(),
        ]);
    }
}
