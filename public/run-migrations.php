<?php
/**
 * Manual Migration Runner
 * Access via: http://localhost:8000/run-migrations.php
 * Delete this file after running!
 */

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

?>
<!DOCTYPE html>
<html>
<head>
    <title>Migration Runner</title>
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
    <h1>🔧 Database Migration Runner</h1>
    <pre>
<?php

try {
    echo "Starting migrations...\n";
    echo str_repeat("=", 60) . "\n\n";

    // Add hero_image and hero_description to services table
    if (!Schema::hasColumn('services', 'hero_image')) {
        Schema::table('services', function ($table) {
            $table->string('hero_image')->nullable()->after('description');
            $table->text('hero_description')->nullable()->after('hero_image');
        });
        echo "✅ Added hero_image and hero_description to services table\n";
    } else {
        echo "⏭️  services table already has hero columns\n";
    }

    // Add hero_image and hero_description to sub_services table
    if (!Schema::hasColumn('sub_services', 'hero_image')) {
        Schema::table('sub_services', function ($table) {
            $table->string('hero_image')->nullable()->after('description');
            $table->text('hero_description')->nullable()->after('hero_image');
        });
        echo "✅ Added hero_image and hero_description to sub_services table\n";
    } else {
        echo "⏭️  sub_services table already has hero columns\n";
    }

    echo "\n" . str_repeat("=", 60) . "\n";
    echo "\n✅ SUCCESS! All migrations completed.\n\n";
    echo "📋 Next steps:\n";
    echo "1. Delete this file (run-migrations.php)\n";
    echo "2. Go to http://localhost:8000/admin/services\n";
    echo "3. Create or edit services with hero images\n";
    echo "4. Same for sub-services\n";

} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    echo "\nStack trace:\n" . $e->getTraceAsString() . "\n";
}

?>
    </pre>
</body>
</html>
