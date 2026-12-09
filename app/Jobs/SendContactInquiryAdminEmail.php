<?php

namespace App\Jobs;

use App\Mail\ContactInquiryAdminMail;
use App\Models\ContactInquiry;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

/**
 * Job: Send Contact Inquiry Email to Admin
 * 
 * This job sends contact inquiry notification emails to a specific admin user.
 * It's dispatched for each admin individually to allow for proper retry logic.
 * 
 * Queue: emails
 * Timeout: 30 seconds
 * Retries: 3 times
 */
class SendContactInquiryAdminEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The number of times the job may be attempted.
     *
     * @var int
     */
    public $tries = 3;

    /**
     * The number of seconds to wait before retrying the job.
     *
     * @var int
     */
    public $backoff = 60;

    /**
     * The number of seconds the job can run before timing out.
     *
     * @var int
     */
    public $timeout = 30;

    /**
     * Delete the job if its models no longer exist.
     *
     * @var bool
     */
    public $deleteWhenMissingModels = true;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public ContactInquiry $contactInquiry,
        public User $admin
    ) {
        $this->onQueue('emails');
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            \Log::info('Sending admin notification email for contact inquiry', [
                'to' => $this->admin->email,
                'admin_name' => $this->admin->name,
                'inquiry_id' => $this->contactInquiry->id,
                'job_id' => $this->job->getJobId(),
            ]);

            Mail::to($this->admin->email)->send(new ContactInquiryAdminMail($this->contactInquiry));

            \Log::info('✓ Admin email sent successfully for contact inquiry', [
                'email' => $this->admin->email,
                'name' => $this->admin->name,
                'inquiry_id' => $this->contactInquiry->id,
            ]);
        } catch (\Exception $e) {
            \Log::error('✗ Failed to send admin email for contact inquiry', [
                'email' => $this->admin->email,
                'name' => $this->admin->name,
                'inquiry_id' => $this->contactInquiry->id,
                'error' => $e->getMessage(),
                'attempt' => $this->attempts(),
            ]);

            // Re-throw to trigger retry logic
            throw $e;
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        \Log::error('✗ Contact inquiry admin email job failed permanently', [
            'email' => $this->admin->email,
            'inquiry_id' => $this->contactInquiry->id,
            'error' => $exception->getMessage(),
            'attempts' => $this->attempts(),
        ]);
    }
}
