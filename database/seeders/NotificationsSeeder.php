<?php

namespace Database\Seeders;

use App\Models\Notification;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NotificationsSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing notifications first
        DB::table('notifications')->truncate();

        $now = now();
        
        $notifications = [
            [
                'user_id' => 1,
                'type' => 'contact_inquiry',
                'title' => 'New Contact Inquiry from John Smith',
                'message' => 'Interested in web development services',
                'action_url' => '/admin/inquiries/contact',
                'related_id' => 1,
                'icon' => 'fa-envelope',
                'is_read' => false,
                'created_at' => $now->copy()->subMinutes(5),
                'updated_at' => $now->copy()->subMinutes(5),
            ],
            [
                'user_id' => 1,
                'type' => 'contact_inquiry',
                'title' => 'New Contact Inquiry from Sarah Johnson',
                'message' => 'Looking for SEO optimization services',
                'action_url' => '/admin/inquiries/contact',
                'related_id' => 2,
                'icon' => 'fa-envelope',
                'is_read' => false,
                'created_at' => $now->copy()->subMinutes(15),
                'updated_at' => $now->copy()->subMinutes(15),
            ],
            [
                'user_id' => 1,
                'type' => 'project_request',
                'title' => 'New Project Request from James Wilson',
                'message' => 'Website redesign - Budget: $10k-$25k',
                'action_url' => '/admin/inquiries/project',
                'related_id' => 1,
                'icon' => 'fa-project-diagram',
                'is_read' => false,
                'created_at' => $now->copy()->subMinutes(25),
                'updated_at' => $now->copy()->subMinutes(25),
            ],
            [
                'user_id' => 1,
                'type' => 'project_request',
                'title' => 'New Project Request from Lisa Anderson',
                'message' => 'E-commerce platform - Budget: $25k-$50k',
                'action_url' => '/admin/inquiries/project',
                'related_id' => 2,
                'icon' => 'fa-project-diagram',
                'is_read' => false,
                'created_at' => $now->copy()->subMinutes(35),
                'updated_at' => $now->copy()->subMinutes(35),
            ],
            [
                'user_id' => 1,
                'type' => 'question',
                'title' => 'New Question from Alex Thompson',
                'message' => 'What is your typical turnaround time?',
                'action_url' => '/admin/inquiries/questions',
                'related_id' => 1,
                'icon' => 'fa-question-circle',
                'is_read' => true,
                'created_at' => $now->copy()->subHours(1),
                'updated_at' => $now->copy()->subHours(1),
            ],
            [
                'user_id' => 1,
                'type' => 'question',
                'title' => 'New Question from Patricia Robinson',
                'message' => 'Do you provide post-launch support?',
                'action_url' => '/admin/inquiries/questions',
                'related_id' => 2,
                'icon' => 'fa-question-circle',
                'is_read' => true,
                'created_at' => $now->copy()->subHours(2),
                'updated_at' => $now->copy()->subHours(2),
            ],
            [
                'user_id' => 1,
                'type' => 'email_subscription',
                'title' => '5 New Newsletter Subscriptions',
                'message' => 'New subscribers joined your mailing list',
                'action_url' => '/admin/settings/general',
                'related_id' => null,
                'icon' => 'fa-envelope-open',
                'is_read' => true,
                'created_at' => $now->copy()->subHours(3),
                'updated_at' => $now->copy()->subHours(3),
            ],
        ];

        foreach ($notifications as $notification) {
            Notification::create($notification);
        }
    }
}
