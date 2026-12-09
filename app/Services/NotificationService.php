<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;

class NotificationService
{
    /**
     * Create a contact inquiry notification
     */
    public static function notifyContactInquiry($contactId, $name, $email)
    {
        $adminUsers = User::whereHas('roles', function ($query) {
            $query->whereIn('name', ['super_admin', 'admin']);
        })->get();

        foreach ($adminUsers as $user) {
            Notification::create([
                'user_id' => $user->id,
                'type' => 'contact_inquiry',
                'title' => 'New Contact Inquiry',
                'message' => "New contact inquiry from {$name} ({$email})",
                'action_url' => route('admin.inquiries.contact.index'),
                'related_id' => $contactId,
                'icon' => 'fa-envelope',
                'is_read' => false,
            ]);
        }
    }

    /**
     * Create a project request notification
     */
    public static function notifyProjectRequest($projectId, $name, $budget = null)
    {
        $adminUsers = User::whereHas('roles', function ($query) {
            $query->whereIn('name', ['super_admin', 'admin']);
        })->get();

        $message = "New project request from {$name}";
        if ($budget) {
            $message .= " (Budget: {$budget})";
        }

        foreach ($adminUsers as $user) {
            Notification::create([
                'user_id' => $user->id,
                'type' => 'project_request',
                'title' => 'New Project Request',
                'message' => $message,
                'action_url' => route('admin.inquiries.project.index'),
                'related_id' => $projectId,
                'icon' => 'fa-briefcase',
                'is_read' => false,
            ]);
        }
    }

    /**
     * Create a question notification
     */
    public static function notifyQuestion($questionId, $name, $question = null)
    {
        $adminUsers = User::whereHas('roles', function ($query) {
            $query->whereIn('name', ['super_admin', 'admin']);
        })->get();

        $message = "New question from {$name}";
        if ($question) {
            $message = "New question: " . substr($question, 0, 100);
        }

        foreach ($adminUsers as $user) {
            Notification::create([
                'user_id' => $user->id,
                'type' => 'question',
                'title' => 'New Question',
                'message' => $message,
                'action_url' => route('admin.inquiries.questions.index'),
                'related_id' => $questionId,
                'icon' => 'fa-question-circle',
                'is_read' => false,
            ]);
        }
    }

    /**
     * Create a newsletter subscription notification
     */
    public static function notifyNewsletterSubscription($newsletterId, $email)
    {
        $adminUsers = User::whereHas('roles', function ($query) {
            $query->whereIn('name', ['super_admin', 'admin']);
        })->get();

        foreach ($adminUsers as $user) {
            Notification::create([
                'user_id' => $user->id,
                'type' => 'newsletter_subscription',
                'title' => 'New Newsletter Subscription',
                'message' => "New newsletter subscriber: {$email}",
                'action_url' => route('dashboard'),
                'related_id' => $newsletterId,
                'icon' => 'fa-envelope-open',
                'is_read' => false,
            ]);
        }
    }
}
