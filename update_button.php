<?php
$file = 'resources/views/components/portfolio.blade.php';
$content = file_get_contents($file);
$updated = str_replace(
    "{{ $portfolio->website_url ? 'Visit' : 'Read' }}",
    "{{ $portfolio->website_url ? 'Visit Website' : 'View Case Study' }}",
    $content
);
file_put_contents($file, $updated);
echo "Updated portfolio button text!\n";
