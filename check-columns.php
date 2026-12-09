<?php

// Load Laravel
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';

use Illuminate\Support\Facades\DB;

// Check if hero_image and hero_description columns exist
$servicesColumns = DB::select("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'services' AND TABLE_SCHEMA = DATABASE()");
$subServicesColumns = DB::select("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'sub_services' AND TABLE_SCHEMA = DATABASE()");

$servicesColumnNames = array_column($servicesColumns, 'COLUMN_NAME');
$subServicesColumnNames = array_column($subServicesColumns, 'COLUMN_NAME');

echo "=== SERVICES TABLE COLUMNS ===\n";
echo "Total columns: " . count($servicesColumnNames) . "\n";
echo "Has hero_image: " . (in_array('hero_image', $servicesColumnNames) ? 'YES' : 'NO') . "\n";
echo "Has hero_description: " . (in_array('hero_description', $servicesColumnNames) ? 'YES' : 'NO') . "\n\n";

echo "=== SUB_SERVICES TABLE COLUMNS ===\n";
echo "Total columns: " . count($subServicesColumnNames) . "\n";
echo "Has hero_image: " . (in_array('hero_image', $subServicesColumnNames) ? 'YES' : 'NO') . "\n";
echo "Has hero_description: " . (in_array('hero_description', $subServicesColumnNames) ? 'YES' : 'NO') . "\n\n";

if (!in_array('hero_image', $servicesColumnNames)) {
    echo "RUNNING MIGRATION FOR SERVICES TABLE...\n";
    DB::statement("ALTER TABLE services ADD COLUMN hero_image VARCHAR(255) NULL AFTER description");
    echo "Added hero_image column to services table\n";
}

if (!in_array('hero_description', $servicesColumnNames)) {
    DB::statement("ALTER TABLE services ADD COLUMN hero_description LONGTEXT NULL AFTER hero_image");
    echo "Added hero_description column to services table\n";
}

if (!in_array('hero_image', $subServicesColumnNames)) {
    echo "RUNNING MIGRATION FOR SUB_SERVICES TABLE...\n";
    DB::statement("ALTER TABLE sub_services ADD COLUMN hero_image VARCHAR(255) NULL AFTER description");
    echo "Added hero_image column to sub_services table\n";
}

if (!in_array('hero_description', $subServicesColumnNames)) {
    DB::statement("ALTER TABLE sub_services ADD COLUMN hero_description LONGTEXT NULL AFTER hero_image");
    echo "Added hero_description column to sub_services table\n";
}

// Verify
$servicesColumns2 = DB::select("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'services' AND TABLE_SCHEMA = DATABASE()");
$subServicesColumns2 = DB::select("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'sub_services' AND TABLE_SCHEMA = DATABASE()");

$servicesColumnNames2 = array_column($servicesColumns2, 'COLUMN_NAME');
$subServicesColumnNames2 = array_column($subServicesColumns2, 'COLUMN_NAME');

echo "\n=== VERIFICATION ===\n";
echo "Services - hero_image: " . (in_array('hero_image', $servicesColumnNames2) ? 'YES ✓' : 'NO ✗') . "\n";
echo "Services - hero_description: " . (in_array('hero_description', $servicesColumnNames2) ? 'YES ✓' : 'NO ✗') . "\n";
echo "SubServices - hero_image: " . (in_array('hero_image', $subServicesColumnNames2) ? 'YES ✓' : 'NO ✗') . "\n";
echo "SubServices - hero_description: " . (in_array('hero_description', $subServicesColumnNames2) ? 'YES ✓' : 'NO ✗') . "\n";
