<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Portfolio;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $portfolioCategories = Category::where('type', 'portfolio')->get()->keyBy('name');

        $projects = [
            [
                'title'           => 'E-Commerce Platform Redesign',
                'category'        => 'Web Development',
                'client_name'     => 'Prestige Retail Co.',
                'description'     => 'Complete redesign and development of a high-traffic e-commerce platform, resulting in a 65% increase in conversion rate and 120% uplift in mobile revenue.',
                'completion_date' => '2024-08-15',
            ],
            [
                'title'           => 'Corporate Brand Identity System',
                'category'        => 'Brand Identity',
                'client_name'     => 'Nexus Capital Group',
                'description'     => 'Developed a comprehensive brand identity system including logo, typography, colour palette, and brand guidelines for a leading investment firm.',
                'completion_date' => '2024-06-20',
            ],
            [
                'title'           => 'Enterprise Cloud Migration',
                'category'        => 'IT Infrastructure',
                'client_name'     => 'Horizon Manufacturing',
                'description'     => 'Migrated a legacy on-premise infrastructure to a fully managed cloud environment, reducing operational costs by 45% and improving uptime to 99.98%.',
                'completion_date' => '2024-04-10',
            ],
            [
                'title'           => 'National SEO & Content Campaign',
                'category'        => 'Digital Marketing',
                'client_name'     => 'Apex Legal Services',
                'description'     => 'Executed a 12-month SEO and content strategy that grew organic traffic by 380% and positioned the client as the top-ranked firm in their practice areas.',
                'completion_date' => '2024-03-01',
            ],
            [
                'title'           => 'Mobile Banking Application',
                'category'        => 'Mobile Applications',
                'client_name'     => 'Sterling Finance',
                'description'     => 'Designed and developed a secure, intuitive mobile banking application with biometric authentication, real-time notifications, and advanced analytics.',
                'completion_date' => '2023-12-05',
            ],
            [
                'title'           => 'Investment Portal UI/UX Overhaul',
                'category'        => 'UI/UX Design',
                'client_name'     => 'Pinnacle Investments',
                'description'     => 'Completely redesigned the user experience for a complex investment management portal, reducing task completion time by 50% and boosting user satisfaction scores.',
                'completion_date' => '2023-09-18',
            ],
        ];

        foreach ($projects as $project) {
            $category = $portfolioCategories->get($project['category']);

            Portfolio::firstOrCreate(
                ['slug' => Str::slug($project['title'])],
                [
                    'title'            => $project['title'],
                    'slug'             => Str::slug($project['title']),
                    'category_id'      => $category?->id,
                    'description'      => $project['description'],
                    'thumbnail'        => null,
                    'client_name'      => $project['client_name'],
                    'project_url'      => null,
                    'completion_date'  => $project['completion_date'],
                    'meta_title'       => $project['title'] . ' | DeraNexa',
                    'meta_description' => substr($project['description'], 0, 160),
                    'status'           => 'active',
                ]
            );
        }
    }
}
