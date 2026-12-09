<?php
/**
 * Execute team page table migration
 * Run this once via browser: http://localhost:8000/exec-migration.php
 */

// Suppress output buffering
ob_start();

try {
    // Bootstrap Laravel
    define('LARAVEL_START', microtime(true));
    require __DIR__ . '/../vendor/autoload.php';
    $app = require __DIR__ . '/../bootstrap/app.php';
    
    // Bind the kernel
    $kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
    
    // Register the migration call
    $app['events']->dispatch(new \Illuminate\Console\Events\CommandStarting(
        'migrate:fresh', []
    ));
    
    // Get DB instance directly
    $connection = $app['db']->connection();
    
    // Check if table exists
    $tables = $connection->select("SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'team_page_settings'");
    
    if (!empty($tables)) {
        $output = [
            'status' => 'info',
            'message' => 'Table already exists',
        ];
    } else {
        // Create table
        $connection->statement("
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
        
        // Insert default data
        $connection->insert("
            INSERT INTO team_page_settings 
            (hero_title, hero_description, show_hero, items_per_page, display_layout, created_at, updated_at) 
            VALUES (?, ?, ?, ?, ?, NOW(), NOW())
        ", [
            'Meet Our Team',
            'Talented professionals dedicated to your success',
            1,
            12,
            'grid'
        ]);
        
        $output = [
            'status' => 'success',
            'message' => 'team_page_settings table created and initialized successfully',
        ];
    }
    
    ob_end_clean();
    header('Content-Type: application/json');
    echo json_encode($output, JSON_PRETTY_PRINT);
    
} catch (\Exception $e) {
    ob_end_clean();
    header('Content-Type: application/json');
    header('HTTP/1.1 500 Internal Server Error');
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine(),
        'trace' => $e->getTraceAsString(),
    ], JSON_PRETTY_PRINT);
}
