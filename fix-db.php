<?php
// Direct database connection
$conn = new mysqli("127.0.0.1", "root", "", "deranexa");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected successfully!\n\n";

// Check and add columns to services table
echo "=== Checking services table ===\n";
$result = $conn->query("DESCRIBE services");
$columns = [];
while ($row = $result->fetch_assoc()) {
    $columns[] = $row['Field'];
}

echo "Has hero_image: " . (in_array('hero_image', $columns) ? "YES\n" : "NO\n");
echo "Has hero_description: " . (in_array('hero_description', $columns) ? "YES\n" : "NO\n");

if (!in_array('hero_image', $columns)) {
    echo "Adding hero_image column...\n";
    $conn->query("ALTER TABLE services ADD COLUMN hero_image VARCHAR(255) NULL AFTER description");
    if ($conn->error) {
        echo "Error: " . $conn->error . "\n";
    } else {
        echo "SUCCESS\n";
    }
}

if (!in_array('hero_description', $columns)) {
    echo "Adding hero_description column...\n";
    $conn->query("ALTER TABLE services ADD COLUMN hero_description LONGTEXT NULL AFTER hero_image");
    if ($conn->error) {
        echo "Error: " . $conn->error . "\n";
    } else {
        echo "SUCCESS\n";
    }
}

// Check and add columns to sub_services table
echo "\n=== Checking sub_services table ===\n";
$result = $conn->query("DESCRIBE sub_services");
$columns = [];
while ($row = $result->fetch_assoc()) {
    $columns[] = $row['Field'];
}

echo "Has hero_image: " . (in_array('hero_image', $columns) ? "YES\n" : "NO\n");
echo "Has hero_description: " . (in_array('hero_description', $columns) ? "YES\n" : "NO\n");

if (!in_array('hero_image', $columns)) {
    echo "Adding hero_image column...\n";
    $conn->query("ALTER TABLE sub_services ADD COLUMN hero_image VARCHAR(255) NULL AFTER description");
    if ($conn->error) {
        echo "Error: " . $conn->error . "\n";
    } else {
        echo "SUCCESS\n";
    }
}

if (!in_array('hero_description', $columns)) {
    echo "Adding hero_description column...\n";
    $conn->query("ALTER TABLE sub_services ADD COLUMN hero_description LONGTEXT NULL AFTER hero_image");
    if ($conn->error) {
        echo "Error: " . $conn->error . "\n";
    } else {
        echo "SUCCESS\n";
    }
}

echo "\n=== FINAL VERIFICATION ===\n";

// Verify services
$result = $conn->query("DESCRIBE services");
$columns = [];
while ($row = $result->fetch_assoc()) {
    $columns[] = $row['Field'];
}
echo "Services - hero_image: " . (in_array('hero_image', $columns) ? "YES\n" : "NO\n");
echo "Services - hero_description: " . (in_array('hero_description', $columns) ? "YES\n" : "NO\n");

// Verify sub_services
$result = $conn->query("DESCRIBE sub_services");
$columns = [];
while ($row = $result->fetch_assoc()) {
    $columns[] = $row['Field'];
}
echo "Sub_services - hero_image: " . (in_array('hero_image', $columns) ? "YES\n" : "NO\n");
echo "Sub_services - hero_description: " . (in_array('hero_description', $columns) ? "YES\n" : "NO\n");

$conn->close();
?>
