<?php

// Load the Laravel bootstrap
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';

// Run the migration
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$exit = $kernel->call('migrate', ['--database' => 'deranexa']);

echo $exit === 0 ? 'Migration completed successfully!' : 'Migration failed with exit code: ' . $exit;
?>
