<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

$tables = ['leave_balances', 'leave_requests', 'attendance_requests', 'attendance_audit_logs', 'attendance_breaks'];

foreach ($tables as $table) {
    echo "\n═══════════════════════════════════════\n";
    echo "TABLE: $table\n";
    echo "═══════════════════════════════════════\n";
    
    try {
        $columns = DB::select("DESCRIBE $table");
        foreach ($columns as $col) {
            echo "  • " . $col->Field . " (" . $col->Type . ")\n";
        }
    } catch (\Exception $e) {
        echo "  ❌ Table does not exist\n";
    }
}
