<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';

use Illuminate\Support\Facades\DB;

?>
<!DOCTYPE html>
<html>
<head>
    <title>Full Diagnostic</title>
    <style>
        body { font-family: Arial; margin: 20px; background: #f5f5f5; }
        .section { background: white; padding: 20px; margin: 20px 0; border-radius: 4px; }
        .error { color: red; font-weight: bold; }
        .success { color: green; font-weight: bold; }
        .warning { color: orange; font-weight: bold; }
        pre { background: #1e1e1e; color: #d4d4d4; padding: 10px; overflow-x: auto; }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #f0f0f0; }
    </style>
</head>
<body>
    <h1>🔍 Team Page Settings - Full Diagnostic</h1>

    <div class="section">
        <h2>1️⃣ Database Connection</h2>
        <?php
        try {
            $result = DB::select("SELECT 1 as connected");
            echo "<p class='success'>✓ Database connected successfully</p>";
            echo "<p>Database: " . env('DB_DATABASE') . "</p>";
            echo "<p>Host: " . env('DB_HOST') . "</p>";
        } catch (\Exception $e) {
            echo "<p class='error'>✗ Database connection failed: " . $e->getMessage() . "</p>";
        }
        ?>
    </div>

    <div class="section">
        <h2>2️⃣ Team Page Settings Table</h2>
        <?php
        try {
            $tables = DB::select("SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'team_page_settings'");
            
            if (count($tables) > 0) {
                echo "<p class='success'>✓ Table EXISTS</p>";
                
                // Show table structure
                $columns = DB::select("DESCRIBE team_page_settings");
                echo "<h3>Table Structure:</h3>";
                echo "<table>";
                echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
                foreach ($columns as $col) {
                    echo "<tr>";
                    echo "<td>" . $col->Field . "</td>";
                    echo "<td>" . $col->Type . "</td>";
                    echo "<td>" . $col->Null . "</td>";
                    echo "<td>" . $col->Key . "</td>";
                    echo "<td>" . ($col->Default ?? 'null') . "</td>";
                    echo "</tr>";
                }
                echo "</table>";
                
                // Show data
                $data = DB::select("SELECT * FROM team_page_settings");
                echo "<h3>Data in Table:</h3>";
                echo "<p>Records: <strong>" . count($data) . "</strong></p>";
                
                if (count($data) > 0) {
                    echo "<table>";
                    $firstRow = (array)$data[0];
                    echo "<tr>";
                    foreach (array_keys($firstRow) as $key) {
                        echo "<th>" . $key . "</th>";
                    }
                    echo "</tr>";
                    
                    foreach ($data as $row) {
                        echo "<tr>";
                        foreach ((array)$row as $value) {
                            $display = is_null($value) ? '<em>NULL</em>' : (strlen((string)$value) > 50 ? substr((string)$value, 0, 50) . '...' : (string)$value);
                            echo "<td>" . htmlspecialchars($display) . "</td>";
                        }
                        echo "</tr>";
                    }
                    echo "</table>";
                } else {
                    echo "<p class='warning'>⚠ No records in table</p>";
                }
            } else {
                echo "<p class='error'>✗ Table DOES NOT EXIST</p>";
                echo "<p>Let me try to create it...</p>";
                
                try {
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
                    
                    echo "<p class='success'>✓ Table created successfully!</p>";
                    
                    // Insert default record
                    DB::insert("
                        INSERT INTO team_page_settings 
                        (hero_title, hero_description, show_hero, items_per_page, display_layout, created_at, updated_at) 
                        VALUES 
                        ('Meet Our Team', 'Talented professionals dedicated to your success', 1, 12, 'grid', NOW(), NOW())
                    ");
                    
                    echo "<p class='success'>✓ Default record inserted!</p>";
                    
                } catch (\Exception $createError) {
                    echo "<p class='error'>✗ Failed to create table: " . $createError->getMessage() . "</p>";
                }
            }
        } catch (\Exception $e) {
            echo "<p class='error'>Error checking table: " . $e->getMessage() . "</p>";
        }
        ?>
    </div>

    <div class="section">
        <h2>3️⃣ TeamPageSettings Model Test</h2>
        <?php
        try {
            $settings = \App\Models\TeamPageSettings::getInstance();
            echo "<p class='success'>✓ Model loaded successfully</p>";
            echo "<p>ID: " . ($settings->id ?? 'N/A') . "</p>";
            echo "<p>Hero Title: " . htmlspecialchars($settings->hero_title) . "</p>";
            echo "<p>Hero Image: " . ($settings->hero_image ?: '<em>NULL</em>') . "</p>";
            echo "<pre>" . json_encode($settings->toArray(), JSON_PRETTY_PRINT) . "</pre>";
        } catch (\Exception $e) {
            echo "<p class='error'>✗ Model error: " . $e->getMessage() . "</p>";
        }
        ?>
    </div>

    <div class="section">
        <h2>4️⃣ Storage & Filesystem</h2>
        <?php
        $teamPageDir = storage_path('app/public/team-page');
        echo "<p>Team page directory: " . $teamPageDir . "</p>";
        echo "<p>Exists: " . (is_dir($teamPageDir) ? '<span class="success">✓ YES</span>' : '<span class="error">✗ NO</span>') . "</p>";
        echo "<p>Writable: " . (is_writable($teamPageDir) ? '<span class="success">✓ YES</span>' : '<span class="error">✗ NO</span>') . "</p>";
        
        if (is_dir($teamPageDir)) {
            $files = scandir($teamPageDir);
            $images = array_filter($files, fn($f) => preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $f));
            echo "<p>Images in directory: " . count($images) . "</p>";
            if (count($images) > 0) {
                echo "<ul>";
                foreach ($images as $img) {
                    echo "<li>" . $img . "</li>";
                }
                echo "</ul>";
            }
        }
        ?>
    </div>

    <div class="section">
        <h2>5️⃣ Public Storage Symlink</h2>
        <?php
        $link = public_path('storage');
        echo "<p>Link path: " . $link . "</p>";
        if (is_link($link)) {
            echo "<p><span class='success'>✓ Is a symlink</span></p>";
            echo "<p>Points to: " . readlink($link) . "</p>";
        } elseif (is_dir($link)) {
            echo "<p><span class='warning'>⚠ Is a directory (not a symlink)</span></p>";
        } else {
            echo "<p><span class='error'>✗ Does not exist</span></p>";
        }
        ?>
    </div>

    <div class="section">
        <h2>✅ Next Steps</h2>
        <ol>
            <li><a href="/admin/team-page">Go to Team Page Settings</a></li>
            <li>Try uploading a hero image</li>
            <li>Click "Save Changes"</li>
            <li>Check <a href="/check-team-db.php">Database Check</a> to verify if image path was saved</li>
        </ol>
    </div>

</body>
</html>
