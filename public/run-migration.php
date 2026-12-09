<?php
/**
 * Direct table creation for team_page_settings
 * Access via: http://localhost:8000/run-migration.php
 */

try {
    // Bootstrap Laravel and get DB connection
    require __DIR__ . '/../bootstrap/autoload.php';
    $app = require __DIR__ . '/../bootstrap/app.php';
    
    // Get the database connection
    $db = $app->make('db');
    
    // Check if table exists
    $tables = $db->select("SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'team_page_settings'");
    
    if (!empty($tables)) {
        echo json_encode([
            'success' => true,
            'message' => 'team_page_settings table already exists',
        ]);
        exit;
    }
    
    // Create the table
    $db->statement("
        CREATE TABLE team_page_settings (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            hero_title VARCHAR(255) DEFAULT 'Meet Our Team',
            hero_description LONGTEXT DEFAULT 'Talented professionals dedicated to your success',
            hero_image VARCHAR(255) NULL,
            show_hero TINYINT(1) DEFAULT 1,
            items_per_page INT DEFAULT 12,
            display_layout VARCHAR(255) DEFAULT 'grid',
            sections_config JSON NULL,
            created_at TIMESTAMP NULL,
            updated_at TIMESTAMP NULL,
            INDEX idx_updated_at (updated_at)
        )
    ");
    
    // Insert default record
    $db->insert("INSERT INTO team_page_settings (hero_title, hero_description, show_hero, items_per_page, display_layout, created_at, updated_at) VALUES (?, ?, ?, ?, ?, NOW(), NOW())", 
        ['Meet Our Team', 'Talented professionals dedicated to your success', 1, 12, 'grid']
    );
    
    echo json_encode([
        'success' => true,
        'message' => 'team_page_settings table created successfully and initialized with default data',
    ]);
    
} catch (\Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine(),
    ]);
}
