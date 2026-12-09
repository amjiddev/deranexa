<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\SubService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'title'           => 'IT Solutions',
                'icon'            => 'fa-server',
                'description'     => 'End-to-end IT infrastructure, cloud services, and managed technology solutions designed for enterprise resilience and scalability.',
                'show_on_landing' => true,
                'order'           => 1,
                'sub_services'    => [
                    ['title' => 'Cloud Infrastructure',   'icon' => 'fa-cloud',          'order' => 1],
                    ['title' => 'Network Management',     'icon' => 'fa-network-wired',  'order' => 2],
                    ['title' => 'IT Helpdesk Support',    'icon' => 'fa-headset',        'order' => 3],
                    ['title' => 'Data Backup & Recovery', 'icon' => 'fa-database',       'order' => 4],
                ],
            ],
            [
                'title'           => 'Digital Marketing',
                'icon'            => 'fa-chart-line',
                'description'     => 'Data-driven digital marketing strategies encompassing SEO, paid media, social media, and content marketing for measurable growth.',
                'show_on_landing' => true,
                'order'           => 2,
                'sub_services'    => [
                    ['title' => 'Search Engine Optimisation', 'icon' => 'fa-search',       'order' => 1],
                    ['title' => 'Pay-Per-Click Advertising',  'icon' => 'fa-ad',           'order' => 2],
                    ['title' => 'Social Media Marketing',     'icon' => 'fa-share-alt',    'order' => 3],
                    ['title' => 'Content Marketing',          'icon' => 'fa-pen-nib',      'order' => 4],
                ],
            ],
            [
                'title'           => 'Business Consulting',
                'icon'            => 'fa-briefcase',
                'description'     => 'Strategic advisory, process optimisation, and market analysis from seasoned consultants who deliver actionable, high-impact results.',
                'show_on_landing' => true,
                'order'           => 3,
                'sub_services'    => [
                    ['title' => 'Strategic Planning',      'icon' => 'fa-chess',          'order' => 1],
                    ['title' => 'Process Optimisation',    'icon' => 'fa-cogs',           'order' => 2],
                    ['title' => 'Market Research',         'icon' => 'fa-binoculars',     'order' => 3],
                    ['title' => 'Financial Advisory',      'icon' => 'fa-chart-pie',      'order' => 4],
                ],
            ],
            [
                'title'           => 'Web Development',
                'icon'            => 'fa-code',
                'description'     => 'Bespoke web applications, e-commerce platforms, and APIs engineered for performance, security, and long-term scalability.',
                'show_on_landing' => true,
                'order'           => 4,
                'sub_services'    => [
                    ['title' => 'Custom Web Applications', 'icon' => 'fa-laptop-code',   'order' => 1],
                    ['title' => 'E-Commerce Solutions',    'icon' => 'fa-shopping-cart', 'order' => 2],
                    ['title' => 'API Development',         'icon' => 'fa-plug',          'order' => 3],
                    ['title' => 'CMS Development',         'icon' => 'fa-th-large',      'order' => 4],
                ],
            ],
            [
                'title'           => 'Brand Identity',
                'icon'            => 'fa-palette',
                'description'     => 'Premium brand strategy, visual identity design, and creative direction that positions your brand as an industry authority.',
                'show_on_landing' => true,
                'order'           => 5,
                'sub_services'    => [
                    ['title' => 'Logo & Visual Identity', 'icon' => 'fa-paint-brush',   'order' => 1],
                    ['title' => 'Brand Strategy',         'icon' => 'fa-lightbulb',     'order' => 2],
                    ['title' => 'Marketing Collateral',   'icon' => 'fa-file-image',    'order' => 3],
                    ['title' => 'UI/UX Design',           'icon' => 'fa-drafting-compass', 'order' => 4],
                ],
            ],
            [
                'title'           => 'Cybersecurity',
                'icon'            => 'fa-shield-alt',
                'description'     => 'Comprehensive security audits, penetration testing, and compliance frameworks that protect your assets and ensure business continuity.',
                'show_on_landing' => true,
                'order'           => 6,
                'sub_services'    => [
                    ['title' => 'Security Audits',        'icon' => 'fa-search-plus',  'order' => 1],
                    ['title' => 'Penetration Testing',    'icon' => 'fa-bug',          'order' => 2],
                    ['title' => 'Compliance Management',  'icon' => 'fa-clipboard-check', 'order' => 3],
                    ['title' => 'Incident Response',      'icon' => 'fa-fire-extinguisher', 'order' => 4],
                ],
            ],
        ];

        foreach ($services as $serviceData) {
            $subServicesData = $serviceData['sub_services'];
            unset($serviceData['sub_services']);

            $service = Service::firstOrCreate(
                ['slug' => Str::slug($serviceData['title'])],
                array_merge($serviceData, [
                    'meta_title'       => $serviceData['title'] . ' | DeraNexa',
                    'meta_description' => substr($serviceData['description'], 0, 160),
                    'status'           => 'active',
                ])
            );

            foreach ($subServicesData as $sub) {
                SubService::firstOrCreate(
                    ['slug' => Str::slug($sub['title']) . '-' . $service->id],
                    array_merge($sub, [
                        'service_id'      => $service->id,
                        'description'     => "Professional {$sub['title']} services tailored to your business needs.",
                        'show_on_landing' => false,
                        'status'          => 'active',
                    ])
                );
            }
        }
    }
}
