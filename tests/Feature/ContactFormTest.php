<?php

namespace Tests\Feature;

use App\Models\ContactInquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_page_loads()
    {
        $response = $this->get('/contact');

        $response->assertStatus(200);
        $response->assertViewIs('frontend.contact');
    }

    public function test_contact_form_submission_with_valid_data()
    {
        Mail::fake();

        $contactData = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '+1234567890',
            'subject' => 'Test Subject',
            'message' => 'This is a test message.',
            'company' => 'Test Company',
        ];

        $response = $this->post('/contact', $contactData);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('contact_inquiries', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'subject' => 'Test Subject',
        ]);
    }

    public function test_contact_form_validation_required_fields()
    {
        $response = $this->post('/contact', []);

        $response->assertSessionHasErrors([
            'name',
            'email',
            'subject',
            'message',
        ]);
    }

    public function test_contact_form_validation_email_format()
    {
        $contactData = [
            'name' => 'John Doe',
            'email' => 'invalid-email',
            'subject' => 'Test Subject',
            'message' => 'Test message',
        ];

        $response = $this->post('/contact', $contactData);

        $response->assertSessionHasErrors('email');
    }

    public function test_contact_form_validation_phone_format()
    {
        $contactData = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => 'invalid-phone',
            'subject' => 'Test Subject',
            'message' => 'Test message',
        ];

        $response = $this->post('/contact', $contactData);

        $response->assertSessionHasErrors('phone');
    }

    public function test_contact_form_prevents_spam_submissions()
    {
        $contactData = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'subject' => 'Test Subject',
            'message' => 'This is a test message.',
        ];

        // Submit form multiple times quickly
        $this->post('/contact', $contactData);
        $response = $this->post('/contact', $contactData);

        // Should be rate limited
        $response->assertStatus(429);
    }

    public function test_project_request_form_submission()
    {
        $projectData = [
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'phone' => '+1234567890',
            'company' => 'Smith Inc',
            'project_type' => 'web_development',
            'budget' => '$10,000 - $25,000',
            'timeline' => '3-6 months',
            'description' => 'We need a new website for our business.',
        ];

        $response = $this->post('/project-request', $projectData);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('project_requests', [
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'project_type' => 'web_development',
        ]);
    }

    public function test_newsletter_subscription()
    {
        $response = $this->post('/newsletter/subscribe', [
            'email' => 'subscriber@example.com',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('newsletters', [
            'email' => 'subscriber@example.com',
            'status' => 'subscribed',
        ]);
    }

    public function test_newsletter_prevents_duplicate_subscriptions()
    {
        // First subscription
        $this->post('/newsletter/subscribe', [
            'email' => 'subscriber@example.com',
        ]);

        // Duplicate subscription
        $response = $this->post('/newsletter/subscribe', [
            'email' => 'subscriber@example.com',
        ]);

        $response->assertSessionHasErrors('email');
    }
}