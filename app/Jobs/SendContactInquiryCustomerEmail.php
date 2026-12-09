<?php

namespace App\Jobs;

use App\Mail\ContactInquiryCustomerMail;
use App\Models\ContactInquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

/**
 * Job: Send Contact Inquiry Confirmation Email to Customer
 * 
 * This job sends a confirmation email to the customer who submitted
 * a contact inquiry form.
 * 
 * Queue: emails
 * Timeout: 30 seconds
 * Retries: 3 times
 */
class SendContactInquiryCustomerEmail implements ShouldQueue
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
        public ContactInquiry $contactInquiry
    ) {
        $this->onQueue('emails');
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            \Log::info('Sending customer confirmation email for contact inquiry', [
                'to' => $this->contactInquiry->email,
                'inquiry_id' => $this->contactInquiry->id,
                'job_id' => $this->job->getJobId(),
            ]);

            Mail::to($this->contactInquiry->email)->send(new ContactInquiryCustomerMail($this->contactInquiry));

            \Log::info('✓ Customer confirmation email sent successfully', [
                'email' => $this->contactInquiry->email,
                'inquiry_id' => $this->contactInquiry->id,
            ]);
        } catch (\Exception $e) {
            \Log::error('✗ Failed to send customer confirmation email', [
                'email' => $this->contactInquiry->email,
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
        \Log::error('✗ Contact inquiry customer email job failed permanently', [
            'email' => $this->contactInquiry->email,
            'inquiry_id' => $this->contactInquiry->id,
            'error' => $exception->getMessage(),
            'attempts' => $this->attempts(),
        ]);
    }
}
