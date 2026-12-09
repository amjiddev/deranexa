<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';

use Illuminate\Support\Facades\DB;

try {
    echo "<h1>Creating team_page_settings table...</h1>";
    
    // Check if table exists
    $check = DB::select("SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'team_page_settings'");
    
    if (count($check) > 0) {
        echo "<p style='color: orange;'><strong>Table already exists</strong></p>";
    } else {
        echo "<p>Creating table...</p>";
        
        DB::statement("
            CREATE TABLE team_page_settings (
                id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                hero_title VARCHAR(255) DEFAULT 'Meet Our Team',
                hero_description LONGTEXT DEFAULT 'Talented professionals dedicated to your success',
                hero_image VARCHAR(255) NULL,
                show_hero TINYINT(1) DEFAULT 1,
                items_per_page INT DEFAULT 12,
                display_layout VARCHAR(255) DEFAULT 'grid',
                sections_config JSON NULL,
                created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                INDEX idx_updated_at (updated_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
        
        echo "<p style='color: green;'><strong>✓ Table created successfully!</strong></p>";
    }
    
    // Check for records
    $records = DB::select("SELECT COUNT(*) as count FROM team_page_settings");
    $count = $records[0]->count;
    
    if ($count == 0) {
        echo "<p>Inserting default record...</p>";
        
        DB::insert("
            INSERT INTO team_page_settings 
            (hero_title, hero_description, show_hero, items_per_page, display_layout, created_at, updated_at) 
            VALUES 
            ('Meet Our Team', 'Talented professionals dedicated to your success', 1, 12, 'grid', NOW(), NOW())
        ");
        
        echo "<p style='color: green;'><strong>✓ Default record inserted!</strong></p>";
    } else {
        echo "<p style='color: green;'><strong>✓ Record already exists (" . $count . " record(s))</strong></p>";
    }
    
    // Show table data
    echo "<h2>Table Data:</h2>";
    $data = DB::select("SELECT * FROM team_page_settings");
    
    if (count($data) > 0) {
        echo "<pre style='background: #f5f5f5; padding: 10px;'>";
        echo json_encode($data, JSON_PRETTY_PRINT);
        echo "</pre>";
    }
    
    echo "<p><strong style='color: green;'>✓ All done! The table is ready.</strong></p>";
    echo "<p><a href='/admin/team-page'>Go to Team Page Settings</a></p>";
    
} catch (\Exception $e) {
    echo "<p style='color: red;'><strong>ERROR:</strong> " . $e->getMessage() . "</p>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}

?>
