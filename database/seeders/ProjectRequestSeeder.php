<?php

namespace Database\Seeders;

use App\Models\ProjectRequest;
use Illuminate\Database\Seeder;

class ProjectRequestSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'name' => 'James Wilson',
                'email' => 'james.wilson@example.com',
                'company' => 'Wilson Marketing Group',
                'project_description' => 'We need a complete website redesign with new branding. Current site is outdated. Need modern, mobile-responsive design.',
                'budget_range' => '10k_25k',
                'timeline' => '3_6_months',
                'file_attachment' => null,
                'status' => 'open',
            ],
            [
                'name' => 'Lisa Anderson',
                'email' => 'lisa.anderson@example.com',
                'company' => 'Fashion Forward LLC',
                'project_description' => 'E-commerce platform for clothing brand. Need integration with inventory management, payment gateways, and marketing tools.',
                'budget_range' => '25k_50k',
                'timeline' => 'flexible',
                'file_attachment' => null,
                'status' => 'open',
            ],
            [
                'name' => 'Robert Taylor',
                'email' => 'robert.taylor@example.com',
                'company' => 'Healthcare Solutions',
                'project_description' => 'Custom CRM system for patient management. Needs HIPAA compliance and integration with existing EHR systems.',
                'budget_range' => '50k_plus',
                'timeline' => '3_6_months',
                'file_attachment' => null,
                'status' => 'in_review',
            ],
            [
                'name' => 'Jennifer Lee',
                'email' => 'jennifer.lee@example.com',
                'company' => 'Real Estate Pro',
                'project_description' => 'Property listing website with advanced search, virtual tours, and CRM integration.',
                'budget_range' => '5k_10k',
                'timeline' => '1_month',
                'file_attachment' => null,
                'status' => 'open',
            ],
            [
                'name' => 'Christopher Davis',
                'email' => 'chris.davis@example.com',
                'company' => 'Tech Startup XYZ',
                'project_description' => 'SaaS platform MVP. Need full-stack development with React frontend and Node.js backend.',
                'budget_range' => '25k_50k',
                'timeline' => '2_3_months',
                'file_attachment' => null,
                'status' => 'quoted',
            ],
        ];

        foreach ($projects as $project) {
            ProjectRequest::create($project);
        }
    }
}
