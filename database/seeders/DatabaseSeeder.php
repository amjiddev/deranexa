<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            // 1. Settings (no dependencies)
            SettingsSeeder::class,

            // 2. Roles & Permissions (must be before user seeders that assign roles)
            RolesPermissionsSeeder::class,

            // 3. Users (UserSeeder only creates factory demo users now; admin users are in RolesPermissionsSeeder)
            UserSeeder::class,

            // 4. Taxonomy
            CategorySeeder::class,

            // 5. Core content
            ServiceSeeder::class,
            PortfolioSeeder::class,
            BlogSeeder::class,
            TeamSeeder::class,
            TestimonialSeeder::class,
            BrandWeCarrySeeder::class,
            KpiSectionSeeder::class,
            CaseStudySeeder::class,

            // 6. Legal pages
            LegalSeeder::class,

            // 7. Contact & Communication
            ContactInquirySeeder::class,
            ProjectRequestSeeder::class,
            QuestionSeeder::class,
            NewsletterSeeder::class,
            NotificationsSeeder::class,
        ]);
    }
}
