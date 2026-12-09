<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Simply insert test notifications for user 1 (usually the first admin)
        $now = now();
        
        DB::table('notifications')->insert([
            [
                'user_id' => 1,
                'type' => 'contact_inquiry',
                'title' => 'New Contact Inquiry',
                'message' => 'From John Smith (john@example.com)',
                'action_url' => '/admin/inquiries/contact',
                'related_id' => 1,
                'icon' => 'fa-envelope',
                'is_read' => false,
                'created_at' => $now->copy()->subMinutes(5),
                'updated_at' => $now->copy()->subMinutes(5),
            ],
            [
                'user_id' => 1,
                'type' => 'project_request',
                'title' => 'New Project Request',
                'message' => 'From Acme Corporation',
                'action_url' => '/admin/inquiries/project',
                'related_id' => 1,
                'icon' => 'fa-project-diagram',
                'is_read' => false,
                'created_at' => $now->copy()->subMinutes(15),
                'updated_at' => $now->copy()->subMinutes(15),
            ],
            [
                'user_id' => 1,
                'type' => 'question',
                'title' => 'New Question Submitted',
                'message' => 'How do you handle hosting?',
                'action_url' => '/admin/inquiries/questions',
                'related_id' => 1,
                'icon' => 'fa-question-circle',
                'is_read' => true,
                'created_at' => $now->copy()->subHours(1),
                'updated_at' => $now->copy()->subHours(1),
            ],
            [
                'user_id' => 1,
                'type' => 'email_subscription',
                'title' => 'New Newsletter Subscription',
                'message' => 'john@example.com',
                'action_url' => '/admin/settings/general',
                'related_id' => 1,
                'icon' => 'fa-envelope-open',
                'is_read' => true,
                'created_at' => $now->copy()->subHours(2),
                'updated_at' => $now->copy()->subHours(2),
            ],
            [
                'user_id' => 1,
                'type' => 'blog_post',
                'title' => 'New Blog Post Published',
                'message' => 'Digital Marketing Trends 2026',
                'action_url' => '/admin/blog',
                'related_id' => 1,
                'icon' => 'fa-pen-alt',
                'is_read' => false,
                'created_at' => $now->copy()->subHours(3),
                'updated_at' => $now->copy()->subHours(3),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('notifications')->truncate();
    }
};
