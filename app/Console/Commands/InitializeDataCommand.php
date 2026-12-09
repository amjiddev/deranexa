<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\LandingPageSettings;
use App\Models\GeneralSetting;

class InitializeDataCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:init-data';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Initialize basic application data';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Initializing basic application data...');

        try {
            // Initialize General Settings
            $generalSettings = GeneralSetting::firstOrCreate([], [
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

            $this->info('✅ General settings created/updated');

            // Initialize Landing Page Settings
            $landingSettings = LandingPageSettings::firstOrCreate([], [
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

            $this->info('✅ Landing page settings created/updated');

            // Clear cache
            cache()->flush();
            $this->info('✅ Cache cleared');

            $this->info('🎉 Application data initialized successfully!');
            $this->newLine();
            $this->info('You can now visit: http://localhost:8000');

            return Command::SUCCESS;

        } catch (\Exception $e) {
            $this->error('❌ Failed to initialize data: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}