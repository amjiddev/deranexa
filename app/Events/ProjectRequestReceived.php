<?php

namespace App\Events;

use App\Models\ProjectRequest;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Event: Project Request Received
 * 
 * Fired when a new project request is submitted.
 * 
 * Listeners:
 * - SendProjectRequestEmails
 * - CreateProjectRequestNotification
 * - LogProjectRequest
 */
class ProjectRequestReceived
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(
        public ProjectRequest $projectRequest
    ) {
        //
    }
}
