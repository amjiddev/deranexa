<?php
// Run this file directly with: php AddHeroColumns.php

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo "Adding hero columns to database...\n\n";

try {
    // Services table
    if (!Schema::hasColumn('services', 'hero_image')) {
        DB::statement('ALTER TABLE services ADD hero_image VARCHAR(255) NULL AFTER description');
        echo "✅ Added hero_image to services\n";
    } else {
        echo "✓ hero_image already exists in services\n";
    }
    
    if (!Schema::hasColumn('services', 'hero_description')) {
        DB::statement('ALTER TABLE services ADD hero_description LONGTEXT NULL AFTER hero_image');
        echo "✅ Added hero_description to services\n";
    } else {
        echo "✓ hero_description already exists in services\n";
    }
    
    // Sub-services table
    if (!Schema::hasColumn('sub_services', 'hero_image')) {
        DB::statement('ALTER TABLE sub_services ADD hero_image VARCHAR(255) NULL AFTER description');
        echo "✅ Added hero_image to sub_services\n";
    } else {
        echo "✓ hero_image already exists in sub_services\n";
    }
    
    if (!Schema::hasColumn('sub_services', 'hero_description')) {
        DB::statement('ALTER TABLE sub_services ADD hero_description LONGTEXT NULL AFTER hero_image');
        echo "✅ Added hero_description to sub_services\n";
    } else {
        echo "✓ hero_description already exists in sub_services\n";
    }

    // Blogs table
    if (!Schema::hasColumn('blogs', 'hero_image')) {
        DB::statement('ALTER TABLE blogs ADD hero_image VARCHAR(255) NULL AFTER thumbnail');
        echo "✅ Added hero_image to blogs\n";
    } else {
        echo "✓ hero_image already exists in blogs\n";
    }
    
    echo "\n✅ All columns added successfully!\n";
    echo "You can now upload hero images for blogs, services, and sub-services.\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
