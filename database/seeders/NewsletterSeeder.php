<?php

namespace Database\Seeders;

use App\Models\Newsletter;
use Illuminate\Database\Seeder;

class NewsletterSeeder extends Seeder
{
    public function run(): void
    {
        $emails = [
            'subscriber1@example.com',
            'subscriber2@example.com',
            'subscriber3@example.com',
            'subscriber4@example.com',
            'subscriber5@example.com',
            'subscriber6@example.com',
            'subscriber7@example.com',
            'subscriber8@example.com',
            'subscriber9@example.com',
            'subscriber10@example.com',
            'john.doe@example.com',
            'jane.smith@example.com',
            'business@company.com',
        ];

        foreach ($emails as $email) {
            Newsletter::firstOrCreate(['email' => $email]);
        }
    }
}
