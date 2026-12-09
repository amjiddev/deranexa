<?php

$logFile = __DIR__ . '/../storage/logs/laravel.log';

if (!file_exists($logFile)) {
    echo "Log file not found";
    exit;
}

$lines = file($logFile);
$lastLines = array_slice($lines, -100);  // Last 100 lines

?>
<!DOCTYPE html>
<html>
<head>
    <title>Laravel Logs</title>
    <style>
        body { font-family: monospace; background: #1e1e1e; color: #d4d4d4; padding: 20px; }
        pre { background: #252526; padding: 10px; border-radius: 4px; overflow-x: auto; }
        .error { color: #f48771; }
        .info { color: #6a9955; }
        .debug { color: #9cdcfe; }
    </style>
</head>
<body>
    <h1>Laravel Logs (Last 100 lines)</h1>
    <pre><?php 
    foreach ($lastLines as $line) {
        // Simple color coding
        if (strpos($line, 'ERROR') !== false || strpos($line, 'error') !== false) {
            echo '<span class="error">' . htmlspecialchars($line) . '</span>';
        } elseif (strpos($line, 'INFO') !== false || strpos($line, 'TEAM PAGE') !== false) {
            echo '<span class="info">' . htmlspecialchars($line) . '</span>';
        } else {
            echo htmlspecialchars($line);
        }
    }
    ?></pre>
    <p><a href="?">Refresh</a></p>
</body>
</html>
