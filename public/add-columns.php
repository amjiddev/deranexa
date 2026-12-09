<?php
/**
 * Direct Column Addition Script
 * Access via: http://localhost:8000/add-columns.php
 */

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Database Columns</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #0a0a0a; color: #fff; }
        h1 { color: #c9a96e; }
        .success { color: #4caf50; }
        .error { color: #f44336; }
        .info { color: #2196F3; }
        pre { background: #1a1a1a; padding: 15px; border-radius: 4px; overflow-x: auto; }
    </style>
</head>
<body>
    <h1>🔧 Adding Database Columns Directly</h1>
    <pre>
<?php

try {
    echo "Adding columns to database...\n";
    echo str_repeat("=", 60) . "\n\n";

    // Check if columns exist in services table
    $servicesColumns = DB::select("SHOW COLUMNS FROM services");
    $hasHeroImageServices = false;
    $hasHeroDescriptionServices = false;
    
    foreach ($servicesColumns as $col) {
        if ($col->Field === 'hero_image') $hasHeroImageServices = true;
        if ($col->Field === 'hero_description') $hasHeroDescriptionServices = true;
    }

    // Add hero_image to services if needed
    if (!$hasHeroImageServices) {
        DB::statement("ALTER TABLE services ADD COLUMN hero_image VARCHAR(255) NULL AFTER description");
        echo "✅ Added hero_image column to services table\n";
    } else {
        echo "⏭️  hero_image already exists in services table\n";
    }

    // Add hero_description to services if needed
    if (!$hasHeroDescriptionServices) {
        DB::statement("ALTER TABLE services ADD COLUMN hero_description LONGTEXT NULL AFTER hero_image");
        echo "✅ Added hero_description column to services table\n";
    } else {
        echo "⏭️  hero_description already exists in services table\n";
    }

    // Check if columns exist in sub_services table
    $subServicesColumns = DB::select("SHOW COLUMNS FROM sub_services");
    $hasHeroImageSubServices = false;
    $hasHeroDescriptionSubServices = false;
    
    foreach ($subServicesColumns as $col) {
        if ($col->Field === 'hero_image') $hasHeroImageSubServices = true;
        if ($col->Field === 'hero_description') $hasHeroDescriptionSubServices = true;
    }

    // Add hero_image to sub_services if needed
    if (!$hasHeroImageSubServices) {
        DB::statement("ALTER TABLE sub_services ADD COLUMN hero_image VARCHAR(255) NULL AFTER description");
        echo "✅ Added hero_image column to sub_services table\n";
    } else {
        echo "⏭️  hero_image already exists in sub_services table\n";
    }

    // Add hero_description to sub_services if needed
    if (!$hasHeroDescriptionSubServices) {
        DB::statement("ALTER TABLE sub_services ADD COLUMN hero_description LONGTEXT NULL AFTER hero_image");
        echo "✅ Added hero_description column to sub_services table\n";
    } else {
        echo "⏭️  hero_description already exists in sub_services table\n";
    }

    echo "\n" . str_repeat("=", 60) . "\n";
    echo "\n✅ SUCCESS! All columns are now in the database.\n\n";
    echo "📋 Next steps:\n";
    echo "1. Delete this file (add-columns.php)\n";
    echo "2. Go to http://localhost:8000/admin/services/1/edit\n";
    echo "3. Upload a hero image and add description\n";
    echo "4. Click Update Service\n";
    echo "5. The hero image and description should now save!\n";

} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    echo "\nStack trace:\n" . $e->getTraceAsString() . "\n";
}

?>
    </pre>
</body>
</html>
