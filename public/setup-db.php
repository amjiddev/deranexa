<?php
/**
 * Database Setup - Direct Connection
 * Access via: http://localhost:8000/setup-db.php
 */

// Direct database connection
$host = '127.0.0.1';
$db = 'deranexa';
$user = 'root';
$pass = '';
$error_message = null;
$success_count = 0;
$skip_count = 0;
$output = '';

try {
    $conn = new mysqli($host, $user, $pass, $db);
    
    if ($conn->connect_error) {
        $error_message = "Connection failed: " . $conn->connect_error;
    } else {
        $queries = [
            // Services table
            "ALTER TABLE services ADD COLUMN hero_image VARCHAR(255) NULL AFTER description" => "Add hero_image to services",
            "ALTER TABLE services ADD COLUMN hero_description LONGTEXT NULL AFTER hero_image" => "Add hero_description to services",
            
            // Sub-services table
            "ALTER TABLE sub_services ADD COLUMN hero_image VARCHAR(255) NULL AFTER description" => "Add hero_image to sub_services",
            "ALTER TABLE sub_services ADD COLUMN hero_description LONGTEXT NULL AFTER hero_image" => "Add hero_description to sub_services",

            // Blog table
            "ALTER TABLE blogs ADD COLUMN hero_image VARCHAR(255) NULL AFTER thumbnail" => "Add hero_image to blogs",
        ];

        $output .= "Executing database queries...\n";
        $output .= str_repeat("=", 60) . "\n\n";

        foreach ($queries as $query => $description) {
            $conn->query($query);
            
            // Check if the query was successful or if column already exists
            if ($conn->errno == 0) {
                $output .= "✅ $description\n";
                $success_count++;
            } elseif ($conn->errno == 1060) {
                // Column already exists
                $output .= "⏭️  $description (already exists)\n";
                $skip_count++;
            } else {
                $output .= "❌ $description - Error: " . $conn->error . "\n";
            }
        }

        $output .= "\n" . str_repeat("=", 60) . "\n";
        $output .= "\n✅ Setup Complete!\n";
        $output .= "Added/Updated: $success_count columns\n";
        $output .= "Already existed: $skip_count columns\n\n";
        $output .= "📋 Next steps:\n";
        $output .= "1. Delete this file (setup-db.php)\n";
        $output .= "2. Go to http://localhost:8000/admin/services/1/edit\n";
        $output .= "3. Upload hero image and add description\n";
        $output .= "4. Click Update Service\n";
        $output .= "5. Hero data should now save!\n";

        $conn->close();
    }
} catch (Exception $e) {
    $error_message = "Fatal Error: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Database Setup</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #0a0a0a; color: #fff; }
        h1 { color: #c9a96e; }
        .success { color: #4caf50; font-weight: bold; }
        .error { color: #f44336; font-weight: bold; }
        .info { color: #2196F3; }
        pre { background: #1a1a1a; padding: 15px; border-radius: 4px; }
    </style>
</head>
<body>
    <h1>🔧 Direct Database Setup</h1>
    <?php if ($error_message): ?>
        <div class="error">
            ❌ ERROR: <?php echo $error_message; ?>
        </div>
    <?php else: ?>
        <pre><?php echo $output; ?></pre>
    <?php endif; ?>
</body>
</html>
