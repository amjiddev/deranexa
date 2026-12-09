<?php
/**
 * Setup script to create team_page_settings table
 * Access via: http://localhost:8000/setup-team-page.php
 */

// Bootstrap Laravel
require __DIR__ . '/../bootstrap/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);

// Make a request to the migration endpoint
$request = \Illuminate\Http\Request::create('/dev/migrations/create-team-page-settings', 'GET');
$response = $kernel->handle($request);

echo $response->getContent();
