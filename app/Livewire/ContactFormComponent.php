<?php

namespace App\Livewire;

use App\Livewire\Forms\ContactForm;
use App\Models\ContactInquiry;
use App\Services\ContactInquiryMailService;
use App\Services\NotificationService;
use Livewire\Component;
use Livewire\WithFileUploads;

class ContactFormComponent extends Component
{
    use WithFileUploads;

    public ContactForm $form;
    public bool $isSubmitting = false;

    public function mount()
    {
        $this->form->reset();
    }

    public function submit()
    {
        $this->isSubmitting = true;

        try {
            $validated = $this->form->submit();

            // Handle file upload
            $attachmentPath = null;
            if ($this->form->attachment) {
                $attachmentPath = $this->form->attachment->store('contact-attachments', 'public');
            }

            // Create contact inquiry
            // Split name into first and last name
            $nameParts = explode(' ', $validated['name'], 2);
            $firstName = $nameParts[0] ?? '';
            $lastName = $nameParts[1] ?? '';
            
            $inquiry = ContactInquiry::create([
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'message' => $validated['message'],
                'attachment' => $attachmentPath,
                'ip_address' => request()->ip(),
                'status' => 'unread',
            ]);

            // Create notification
            NotificationService::notifyContactInquiry($inquiry->id, $validated['name'], $validated['email']);

            // Send email notification to admin/superadmin users
            try {
                ContactInquiryMailService::sendAdminEmails($inquiry);
            } catch (\Exception $e) {
                \Log::error('Failed to send contact inquiry notification emails', [
                    'error' => $e->getMessage(),
                    'inquiry_id' => $inquiry->id,
                ]);
            }

            // Send customer confirmation email
            try {
                ContactInquiryMailService::sendCustomerEmail($inquiry);
            } catch (\Exception $e) {
                \Log::error('Failed to send customer confirmation email', [
                    'error' => $e->getMessage(),
                    'inquiry_id' => $inquiry->id,
                ]);
            }

            // Reset form
            $this->form->reset();
            $this->dispatch('contact-submitted', message: 'Thank you! We will get back to you soon.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Extract all validation error messages
            $errorMessages = [];
            foreach ($e->errors() as $field => $messages) {
                $errorMessages = array_merge($errorMessages, $messages);
            }
            $errorText = implode(' ', $errorMessages);
            $this->dispatch('contact-error', message: $errorText ?: 'Please check your input and try again.');
        } catch (\Exception $e) {
            $this->dispatch('contact-error', message: $e->getMessage() ?: 'An error occurred. Please try again.');
        } finally {
            $this->isSubmitting = false;
        }
    }

    public function render()
    {
        return view('livewire.contact-form-component');
    }
}
