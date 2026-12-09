<?php

namespace App\Livewire;

use App\Models\ProjectRequest;
use App\Services\NotificationService;
use App\Services\ProjectRequestMailService;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

class ProjectRequestFormComponent extends Component
{
    use WithFileUploads;

    #[Validate('required|string|min:2|max:255')]
    public string $company_name = '';

    #[Validate('required|string|min:2|max:255')]
    public string $contact_person = '';

    #[Validate('required|email|max:255')]
    public string $email = '';

    #[Validate('required|string|min:10|regex:/^[\d\+\-\s\(\)]+$/')]
    public string $phone = '';

    #[Validate('required|string|min:10|max:1000')]
    public string $project_description = '';

    #[Validate('required|string|in:website,mobile_app,consulting,marketing,other')]
    public string $project_type = '';

    #[Validate('required|string|in:low,medium,high')]
    public string $budget_range = '';

    #[Validate('required|string|in:urgent,1_month,3_months,flexible')]
    public string $timeline = '';

    #[Validate('nullable|file|mimes:pdf,doc,docx|max:10240')]
    public $attachment = null;

    public bool $isSubmitting = false;

    public function submit()
    {
        $this->isSubmitting = true;

        try {
            $validated = $this->validate();

            $attachmentPath = null;
            if ($this->attachment) {
                $attachmentPath = $this->attachment->store('project-requests', 'public');
            }

            $projectRequest = ProjectRequest::create([
                'name' => $this->contact_person,
                'contact_person' => $this->contact_person,
                'email' => $this->email,
                'phone' => $this->phone,
                'company' => $this->company_name,
                'project_description' => $this->project_description,
                'project_type' => $this->project_type,
                'budget_range' => $this->budget_range,
                'timeline' => $this->timeline,
                'file_attachment' => $attachmentPath,
                'status' => 'open',
                'ip_address' => request()->ip(),
            ]);

            Log::info('Project request created', ['id' => $projectRequest->id, 'email' => $projectRequest->email]);

            // Create notification
            NotificationService::notifyProjectRequest($projectRequest->id, $this->contact_person, $this->budget_range);

            ProjectRequestMailService::sendProjectRequestEmails($projectRequest);

            $this->reset();
            $this->dispatch('project-submitted', ['message' => 'Thank you for your project request!']);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::warning('Project validation failed', ['errors' => $e->errors()]);
            // Extract all validation error messages
            $errorMessages = [];
            foreach ($e->errors() as $field => $messages) {
                $errorMessages = array_merge($errorMessages, $messages);
            }
            $errorText = implode(' ', $errorMessages);
            $this->dispatch('project-error', ['message' => $errorText ?: 'Please fill in all required fields correctly.']);
        } catch (\Exception $e) {
            Log::error('Project submission error', ['error' => $e->getMessage()]);
            $this->dispatch('project-error', ['message' => $e->getMessage() ?: 'An error occurred. Please try again.']);
        } finally {
            $this->isSubmitting = false;
        }
    }

    public function render()
    {
        return view('livewire.project-request-form-component');
    }
}
