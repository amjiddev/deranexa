<?php

namespace App\Services;

use App\Events\ProjectRequestReceived;
use App\Models\ProjectRequest;

/**
 * Project Request Mail Service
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
class ProjectRequestMailService
{
    /**
     * Dispatch project request received event.
     * 
     * This method fires an event that triggers queued listeners
     * to send emails to admins and the client.
     */
    public static function sendProjectRequestEmails(ProjectRequest $projectRequest): void
    {
        try {
            \Log::info('Dispatching ProjectRequestReceived event', [
                'request_id' => $projectRequest->id,
                'email' => $projectRequest->email,
            ]);

            // Fire the event - listeners will handle email dispatch
            event(new ProjectRequestReceived($projectRequest));

            \Log::info('✓ ProjectRequestReceived event dispatched', [
                'request_id' => $projectRequest->id,
            ]);
        } catch (\Exception $e) {
            \Log::error('✗ Failed to dispatch ProjectRequestReceived event', [
                'request_id' => $projectRequest->id,
                'error' => $e->getMessage(),
            ]);
            
            // Don't throw - we don't want to break the user's request
            // The event system will handle retries
        }
    }

    /**
     * Legacy method - deprecated but kept for backward compatibility.
     * 
     * @deprecated Use sendProjectRequestEmails() instead which dispatches events.
     */
    public static function sendClientEmail(ProjectRequest $projectRequest): void
    {
        self::sendProjectRequestEmails($projectRequest);
    }

    /**
     * Legacy method - deprecated but kept for backward compatibility.
     * 
     * @deprecated Use sendProjectRequestEmails() instead which dispatches events.
     */
    public static function sendAdminEmails(ProjectRequest $projectRequest): void
    {
        // This is now handled by the ProjectRequestReceived event
        // No need to call separately
    }
}
