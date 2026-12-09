<?php

namespace Database\Seeders;

use App\Models\Question;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        $questions = [
            [
                'name' => 'Alex Thompson',
                'email' => 'alex.thompson@example.com',
                'question' => 'What is your typical turnaround time for a standard website project?',
                'status' => 'unanswered',
            ],
            [
                'name' => 'Patricia Robinson',
                'email' => 'patricia.robinson@example.com',
                'question' => 'Do you provide post-launch support and maintenance services?',
                'status' => 'unanswered',
            ],
            [
                'name' => 'Mark Garcia',
                'email' => 'mark.garcia@example.com',
                'question' => 'What technologies do you primarily work with for web development?',
                'status' => 'unanswered',
            ],
            [
                'name' => 'Helen White',
                'email' => 'helen.white@example.com',
                'question' => 'Can you help with migrating our existing website to a new platform?',
                'status' => 'unanswered',
            ],
            [
                'name' => 'Thomas Miller',
                'email' => 'thomas.miller@example.com',
                'question' => 'Do you offer discounts for retainer-based services or long-term contracts?',
                'status' => 'unanswered',
            ],
            [
                'name' => 'Catherine Moore',
                'email' => 'catherine.moore@example.com',
                'question' => 'What is your policy on intellectual property rights for custom development?',
                'status' => 'unanswered',
            ],
            [
                'name' => 'Richard Jackson',
                'email' => 'richard.jackson@example.com',
                'question' => 'How do you approach SEO optimization in your development process?',
                'status' => 'unanswered',
            ],
        ];

        foreach ($questions as $question) {
            Question::create($question);
        }
    }
}
