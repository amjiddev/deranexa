<?php

namespace Database\Seeders;

use App\Models\ContactInquiry;
use Illuminate\Database\Seeder;

class ContactInquirySeeder extends Seeder
{
    public function run(): void
    {
        $inquiries = [
            [
                'first_name' => 'John',
                'last_name' => 'Smith',
                'email' => 'john.smith@example.com',
                'phone' => '+1-555-0101',
                'company' => 'Tech Solutions Inc',
                'message' => 'We are interested in your web development services. Could you provide more information about your process?',
                'terms_agreed' => true,
                'status' => 'unread',
            ],
            [
                'first_name' => 'Sarah',
                'last_name' => 'Johnson',
                'email' => 'sarah.johnson@example.com',
                'phone' => '+1-555-0102',
                'company' => 'Digital Marketing Pro',
                'message' => 'Looking for SEO optimization services. Please contact us with pricing details.',
                'terms_agreed' => true,
                'status' => 'unread',
            ],
            [
                'first_name' => 'Michael',
                'last_name' => 'Brown',
                'email' => 'michael.brown@example.com',
                'phone' => '+1-555-0103',
                'company' => 'E-Commerce Ventures',
                'message' => 'We need help redesigning our online store. Current platform: WooCommerce. Budget: $15,000',
                'terms_agreed' => true,
                'status' => 'replied',
            ],
            [
                'first_name' => 'Emma',
                'last_name' => 'Williams',
                'email' => 'emma.williams@example.com',
                'phone' => '+1-555-0104',
                'company' => '',
                'message' => 'Hi, I\'m a freelancer looking for partnership opportunities. I specialize in UI/UX design.',
                'terms_agreed' => true,
                'status' => 'unread',
            ],
            [
                'first_name' => 'David',
                'last_name' => 'Martinez',
                'email' => 'david.martinez@example.com',
                'phone' => '+1-555-0105',
                'company' => 'StartUp Academy',
                'message' => 'We need a mobile app developed for our educational platform. Looking for experienced team.',
                'terms_agreed' => true,
                'status' => 'replied',
            ],
        ];

        foreach ($inquiries as $inquiry) {
            ContactInquiry::create($inquiry);
        }
    }
}
