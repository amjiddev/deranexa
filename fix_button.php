<?php
$file = 'resources/views/components/portfolio.blade.php';
$content = file_get_contents($file);

// Replace the button text with correct format
$search = "{{ \$portfolio->website_url ? 'Visit' : 'Read' }}";
$replace = "{{ \$portfolio->website_url ? 'Visit Website' : 'View Case Study' }}";

$updated = str_replace($search, $replace, $content);

if ($updated !== $content) {
    file_put_contents($file, $updated);
    echo "Portfolio button text updated successfully!\n";
} else {
    echo "No changes made - string not found\n";
    echo "Looking for: " . $search . "\n";
}
