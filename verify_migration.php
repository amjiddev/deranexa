<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Check if table exists
$hasTable = \Illuminate\Support\Facades\Schema::hasTable('case_study_page_settings');

echo "Table 'case_study_page_settings' exists: " . ($hasTable ? 'YES' : 'NO') . "\n";

if ($hasTable) {
    // Get the instance
    $instance = \App\Models\CaseStudyPageSettings::getInstance();
    echo "Instance retrieved successfully!\n";
    echo "Hero Title: " . $instance->hero_title . "\n";
    echo "Hero Description: " . $instance->hero_description . "\n";
}
?>
