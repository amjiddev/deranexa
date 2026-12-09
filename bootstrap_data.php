<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

$kernel->bootstrap();

try {
    echo "Creating basic application data...\n";
    
    // Test database connection
    DB::connection()->getPdo();
    echo "✅ Database connected\n";
    
    // Create General Settings
    $generalSettings = \App\Models\GeneralSetting::firstOrCreate([], [
        'site_name' => 'DeraNexa',
        'site_email' => 'info@deranexa.com',
        'site_phone' => '+1 (555) 123-4567',
        'site_address' => '123 Business Street, City, State 12345',
        'meta_title' => 'DeraNexa - Premium Digital Solutions',
        'meta_description' => 'Leading provider of web development, mobile apps, and digital marketing solutions.',
        'meta_keywords' => 'web development, mobile apps, digital marketing, UI/UX design',
    ]);
    
    echo "✅ General settings created\n";
    
    // Create Landing Page Settings
    $landingSettings = \App\Models\LandingPageSettings::firstOrCreate([], [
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
    
    echo "✅ Landing page settings created\n";
    
    // Clear cache
    Cache::flush();
    echo "✅ Cache cleared\n";
    
    echo "🎉 Setup complete! Visit http://localhost:8000\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "Stack trace:\n";
    echo $e->getTraceAsString() . "\n";
}