<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Service;
use App\Models\SubService;
use App\Models\Portfolio;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Testimonial;
use App\Models\Team;
use App\Models\BrandWeCarry;
use App\Models\KpiSection;
use App\Models\GeneralSetting;
use App\Models\LandingPageSettings;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class TestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create roles and permissions
        $this->createRolesAndPermissions();

        // Create users
        $this->createUsers();

        // Create categories
        $this->createCategories();

        // Create services
        $this->createServices();

        // Create portfolios
        $this->createPortfolios();

        // Create blog posts
        $this->createBlogs();

        // Create testimonials
        $this->createTestimonials();

        // Create team members
        $this->createTeamMembers();

        // Create brands
        $this->createBrands();

        // Create KPI sections
        $this->createKpiSections();

        // Create settings
        $this->createSettings();
    }

    private function createRolesAndPermissions(): void
    {
        // Create permissions
        $permissions = [
            'view_admin_panel',
            'manage_users',
            'manage_services',
            'manage_portfolios',
            'manage_blogs',
            'manage_settings',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin']);
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $editor = Role::firstOrCreate(['name' => 'editor']);

        // Assign permissions to roles
        $superAdmin->givePermissionTo($permissions);
        $admin->givePermissionTo([
            'view_admin_panel',
            'manage_services',
            'manage_portfolios',
            'manage_blogs',
        ]);
        $editor->givePermissionTo([
            'view_admin_panel',
            'manage_blogs',
        ]);
    }

    private function createUsers(): void
    {
        // Super Admin
        $superAdmin = User::firstOrCreate(
            ['email' => ''],
            [
                'name' => 'Super Administrator',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'status' => 'active',
            ]
        );
        $superAdmin->assignRole('super_admin');

        // Admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@deranexa.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'status' => 'active',
            ]
        );
        $admin->assignRole('admin');

        // Editor
        $editor = User::firstOrCreate(
            ['email' => 'editor@deranexa.com'],
            [
                'name' => 'Content Editor',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'status' => 'active',
            ]
        );
        $editor->assignRole('editor');

        // Regular users for testing
        User::factory()->count(10)->create();
    }

    private function createCategories(): void
    {
        // Service categories (if needed)
        Category::factory()->count(5)->create(['type' => 'service']);

        // Portfolio categories
        $portfolioCategories = [
            'Web Development',
            'Mobile Apps',
            'UI/UX Design',
            'E-commerce',
            'Branding',
        ];

        foreach ($portfolioCategories as $index => $name) {
            Category::firstOrCreate(
                ['name' => $name, 'type' => 'portfolio'],
                [
                    'slug' => \Str::slug($name),
                    'description' => "Projects related to {$name}",
                    'status' => 'active',
                    'order' => $index + 1,
                ]
            );
        }

        // Blog categories
        $blogCategories = [
            'Technology',
            'Web Development',
            'Digital Marketing',
            'Case Studies',
            'Industry News',
        ];

        foreach ($blogCategories as $index => $name) {
            Category::firstOrCreate(
                ['name' => $name, 'type' => 'blog'],
                [
                    'slug' => \Str::slug($name),
                    'description' => "Articles about {$name}",
                    'status' => 'active',
                    'order' => $index + 1,
                ]
            );
        }
    }

    private function createServices(): void
    {
        $services = [
            [
                'title' => 'Web Development',
                'description' => 'Custom web applications and websites',
                'icon' => 'fas fa-code',
                'show_on_landing' => true,
            ],
            [
                'title' => 'Mobile App Development',
                'description' => 'Native and cross-platform mobile applications',
                'icon' => 'fas fa-mobile-alt',
                'show_on_landing' => true,
            ],
            [
                'title' => 'UI/UX Design',
                'description' => 'User interface and experience design',
                'icon' => 'fas fa-palette',
                'show_on_landing' => true,
            ],
            [
                'title' => 'Digital Marketing',
                'description' => 'SEO, SEM, and social media marketing',
                'icon' => 'fas fa-bullhorn',
                'show_on_landing' => false,
            ],
        ];

        foreach ($services as $index => $serviceData) {
            $service = Service::firstOrCreate(
                ['title' => $serviceData['title']],
                array_merge($serviceData, [
                    'slug' => \Str::slug($serviceData['title']),
                    'status' => 'active',
                    'order' => $index + 1,
                ])
            );

            // Create sub-services
            SubService::factory()->count(rand(2, 4))->create(['service_id' => $service->id]);
        }
    }

    private function createPortfolios(): void
    {
        $categories = Category::where('type', 'portfolio')->get();

        foreach ($categories as $category) {
            Portfolio::factory()->count(rand(3, 6))->create([
                'category_id' => $category->id,
                'status' => 'active',
            ]);
        }
    }

    private function createBlogs(): void
    {
        $categories = Category::where('type', 'blog')->get();
        $authors = User::role(['admin', 'editor'])->get();

        foreach ($categories as $category) {
            Blog::factory()->count(rand(5, 8))->create([
                'category_id' => $category->id,
                'author_id' => $authors->random()->id,
                'status' => 'published',
            ]);
        }

        // Create some draft posts
        Blog::factory()->count(5)->create([
            'category_id' => $categories->random()->id,
            'author_id' => $authors->random()->id,
            'status' => 'draft',
        ]);
    }

    private function createTestimonials(): void
    {
        $testimonials = [
            [
                'client_name' => 'John Smith',
                'client_position' => 'CEO',
                'client_company' => 'Tech Innovations Inc',
                'content' => 'DeraNexa delivered an exceptional web application that exceeded our expectations.',
                'rating' => 5,
            ],
            [
                'client_name' => 'Sarah Johnson',
                'client_position' => 'Marketing Director',
                'client_company' => 'Digital Solutions Ltd',
                'content' => 'Outstanding service and professional team. Highly recommended!',
                'rating' => 5,
            ],
            [
                'client_name' => 'Michael Brown',
                'client_position' => 'Founder',
                'client_company' => 'StartupXYZ',
                'content' => 'The mobile app they developed transformed our business operations.',
                'rating' => 5,
            ],
        ];

        foreach ($testimonials as $index => $testimonialData) {
            Testimonial::firstOrCreate(
                ['client_name' => $testimonialData['client_name']],
                array_merge($testimonialData, [
                    'status' => 'active',
                    'order' => $index + 1,
                ])
            );
        }
    }

    private function createTeamMembers(): void
    {
        Team::factory()->count(8)->create(['status' => 'active']);
    }

    private function createBrands(): void
    {
        BrandWeCarry::factory()->count(12)->create(['status' => 'active']);
    }

    private function createKpiSections(): void
    {
        $kpis = [
            ['title' => 'Projects Completed', 'value' => '150+', 'icon' => 'fas fa-project-diagram'],
            ['title' => 'Happy Clients', 'value' => '100+', 'icon' => 'fas fa-smile'],
            ['title' => 'Years Experience', 'value' => '10+', 'icon' => 'fas fa-calendar-alt'],
            ['title' => 'Team Members', 'value' => '25+', 'icon' => 'fas fa-users'],
        ];

        foreach ($kpis as $index => $kpiData) {
            KpiSection::firstOrCreate(
                ['title' => $kpiData['title']],
                array_merge($kpiData, [
                    'status' => 'active',
                    'order' => $index + 1,
                ])
            );
        }
    }

    private function createSettings(): void
    {
        // General Settings
        GeneralSetting::firstOrCreate([], [
            'site_name' => 'DeraNexa',
            'site_email' => 'info@deranexa.com',
            'site_phone' => '+1 (555) 123-4567',
            'site_address' => '123 Business Street, City, State 12345',
            'meta_title' => 'DeraNexa - Premium Digital Solutions',
            'meta_description' => 'Leading provider of web development, mobile apps, and digital marketing solutions.',
            'meta_keywords' => 'web development, mobile apps, digital marketing, UI/UX design',
            'social_links' => [
                'facebook' => 'https://facebook.com/deranexa',
                'twitter' => 'https://twitter.com/deranexa',
                'linkedin' => 'https://linkedin.com/company/deranexa',
                'instagram' => 'https://instagram.com/deranexa',
            ],
        ]);

        // Landing Page Settings
        LandingPageSettings::firstOrCreate([], [
            'hero_title' => 'Elevate Your Business with DeraNexa',
            'hero_description' => 'We create innovative digital solutions that drive growth and success for your business.',
            'hero_primary_cta_text' => 'Get Started',
            'hero_primary_cta_link' => '/contact',
            'hero_secondary_cta_text' => 'View Our Work',
            'hero_secondary_cta_link' => '/portfolio',
            'show_hero' => true,
            'show_kpi' => true,
            'show_services' => true,
            'show_portfolio' => true,
            'show_testimonials' => true,
            'show_brands' => true,
            'show_faq' => true,
        ]);
    }
}