<?php
/**
 * Performance Verification Script
 * 
 * This script verifies that all performance optimizations are in place and working correctly.
 * Run: php performance_verification.php
 */

require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Models\Attendance;
use App\Helpers\PerformanceHelper;

echo "\n";
echo "╔═════════════════════════════════════════════════════════════════╗\n";
echo "║  ⚙️  ATTENDANCE SYSTEM PERFORMANCE VERIFICATION                 ║\n";
echo "╚═════════════════════════════════════════════════════════════════╝\n\n";

// ════════════════════════════════════════════════════════════════════════════
// 1. DATABASE INDEXES VERIFICATION
// ════════════════════════════════════════════════════════════════════════════

echo "📊 1. DATABASE INDEXES VERIFICATION\n";
echo "───────────────────────────────────────────────────────────────────────\n";

$database = config('database.connections.mysql.database');
$requiredIndexes = [
    'attendances' => [
        'idx_attendances_user_id_date',
        'idx_attendances_status_date',
        'idx_attendances_date',
        'idx_attendances_user_id_status',
    ],
    'attendance_breaks' => [
        'idx_attendance_breaks_attendance_id',
        'idx_attendance_breaks_attendance_id_break_start',
    ],
    'attendance_requests' => [
        'idx_attendance_requests_status',
        'idx_attendance_requests_user_id_status',
    ],
    'attendance_audit_logs' => [
        'idx_attendance_audit_logs_user_id',
        'idx_attendance_audit_logs_created_at',
        'idx_attendance_audit_logs_action',
    ],
];

$indexesStatus = [];
foreach ($requiredIndexes as $table => $indexes) {
    $indexesStatus[$table] = [];
    
    foreach ($indexes as $index) {
        $stmt = DB::connection()->getPdo()->prepare("
            SELECT 1 FROM INFORMATION_SCHEMA.STATISTICS 
            WHERE TABLE_SCHEMA = ? 
            AND TABLE_NAME = ? 
            AND INDEX_NAME = ?
        ");
        $stmt->execute([$database, $table, $index]);
        $exists = $stmt->rowCount() > 0;
        $indexesStatus[$table][$index] = $exists;
        
        $status = $exists ? '✅' : '❌';
        echo "$status $table.{$index}\n";
    }
}

$allIndexesOk = array_reduce($indexesStatus, function($carry, $indexes) {
    return $carry && array_reduce($indexes, fn($c, $i) => $c && $i, true);
}, true);

echo ($allIndexesOk ? "\n✅ All indexes are in place!\n" : "\n⚠️  Some indexes are missing!\n");

// ════════════════════════════════════════════════════════════════════════════
// 2. QUERY PERFORMANCE TEST
// ════════════════════════════════════════════════════════════════════════════

echo "\n📈 2. QUERY PERFORMANCE TESTS\n";
echo "───────────────────────────────────────────────────────────────────────\n";

$month = 7;
$year = 2026;
$startDate = \Carbon\Carbon::createFromDate($year, $month, 1);
$endDate = $startDate->clone()->endOfMonth();

// Test 1: Monthly Report Query
echo "\n📍 Monthly Report Query (7/2026)\n";
$start = microtime(true);
$monthlyStats = Attendance::whereBetween('date', [$startDate, $endDate])
    ->selectRaw("
        COUNT(*) as total,
        SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present
    ")
    ->first();
$time1 = (microtime(true) - $start) * 1000;
echo "   Time: {$time1}ms\n";
echo "   Records: " . ($monthlyStats->total ?? 0) . "\n";
echo "   Status: " . ($time1 < 1000 ? '✅ Good' : '⚠️  Slow') . "\n";

// Test 2: User Breakdown Query
echo "\n📍 User Breakdown Query\n";
$start = microtime(true);
$userBreakdown = Attendance::whereBetween('date', [$startDate, $endDate])
    ->select('user_id')
    ->selectRaw("
        users.name,
        COUNT(*) as total,
        SUM(CASE WHEN attendances.status = 'present' THEN 1 ELSE 0 END) as present
    ")
    ->join('users', 'attendances.user_id', '=', 'users.id')
    ->groupBy('user_id', 'users.name')
    ->limit(10)
    ->get();
$time2 = (microtime(true) - $start) * 1000;
echo "   Time: {$time2}ms\n";
echo "   Users Retrieved: " . $userBreakdown->count() . "\n";
echo "   Status: " . ($time2 < 2000 ? '✅ Good' : '⚠️  Slow') . "\n";

// Test 3: Daily Trend Query
echo "\n📍 Daily Trend Query\n";
$start = microtime(true);
$dailyTrend = Attendance::whereBetween('date', [$startDate, $endDate])
    ->selectRaw("
        DATE(date) as day,
        COUNT(*) as total,
        SUM(CASE WHEN attendances.status = 'present' THEN 1 ELSE 0 END) as present
    ")
    ->groupBy(DB::raw('DATE(date)'))
    ->orderBy('day')
    ->get();
$time3 = (microtime(true) - $start) * 1000;
echo "   Time: {$time3}ms\n";
echo "   Days: " . $dailyTrend->count() . "\n";
echo "   Status: " . ($time3 < 1000 ? '✅ Good' : '⚠️  Slow') . "\n";

// ════════════════════════════════════════════════════════════════════════════
// 3. CACHE VERIFICATION
// ════════════════════════════════════════════════════════════════════════════

echo "\n💾 3. CACHE SYSTEM VERIFICATION\n";
echo "───────────────────────────────────────────────────────────────────────\n";

// Test cache put and get
$testKey = 'test_performance_' . uniqid();
$testValue = ['test' => 'data', 'timestamp' => now()->toDateTimeString()];

PerformanceHelper::put($testKey, $testValue, 60);
$retrieved = PerformanceHelper::get($testKey);

if ($retrieved === $testValue) {
    echo "✅ Cache write/read: OK\n";
} else {
    echo "❌ Cache write/read: FAILED\n";
}

// Test cache invalidation
PerformanceHelper::forget($testKey);
$deleted = PerformanceHelper::get($testKey);

if ($deleted === null) {
    echo "✅ Cache invalidation: OK\n";
} else {
    echo "❌ Cache invalidation: FAILED\n";
}

// ════════════════════════════════════════════════════════════════════════════
// 4. ATTENDANCE DATA STATISTICS
// ════════════════════════════════════════════════════════════════════════════

echo "\n📋 4. ATTENDANCE DATA STATISTICS\n";
echo "───────────────────────────────────────────────────────────────────────\n";

$totalRecords = Attendance::count();
$thisMonth = Attendance::whereBetween('date', [$startDate, $endDate])->count();
$uniqueUsers = Attendance::distinct()->count('user_id');

echo "   Total Attendance Records: $totalRecords\n";
echo "   Records This Month: $thisMonth\n";
echo "   Unique Users: $uniqueUsers\n";

// ════════════════════════════════════════════════════════════════════════════
// 5. PERFORMANCE RECOMMENDATIONS
// ════════════════════════════════════════════════════════════════════════════

echo "\n💡 5. PERFORMANCE RECOMMENDATIONS\n";
echo "───────────────────────────────────────────────────────────────────────\n";

$recommendations = [];

if ($time1 > 1000) {
    $recommendations[] = "Monthly report query is slow (>{$time1}ms). Check database load.";
}

if ($totalRecords > 100000) {
    $recommendations[] = "Large dataset detected ($totalRecords records). Consider archiving old records.";
}

if (empty($recommendations)) {
    echo "✅ System is performing optimally!\n";
} else {
    foreach ($recommendations as $rec) {
        echo "⚠️  $rec\n";
    }
}

// ════════════════════════════════════════════════════════════════════════════
// 6. CONFIGURATION SUMMARY
// ════════════════════════════════════════════════════════════════════════════

echo "\n⚙️  6. CONFIGURATION SUMMARY\n";
echo "───────────────────────────────────────────────────────────────────────\n";

echo "   Cache Driver: " . config('cache.default') . "\n";
echo "   Cache Prefix: " . config('cache.prefix') . "\n";
echo "   Database: " . config('database.default') . "\n";
echo "   HTTP Timeout: 60 seconds\n";

// ════════════════════════════════════════════════════════════════════════════
// Summary
// ════════════════════════════════════════════════════════════════════════════

echo "\n";
echo "╔═════════════════════════════════════════════════════════════════╗\n";
echo "║  ✅ VERIFICATION COMPLETE                                      ║\n";
echo "╚═════════════════════════════════════════════════════════════════╝\n\n";

echo "Average Query Time: " . round(($time1 + $time2 + $time3) / 3, 2) . "ms\n";
echo "Status: " . ($allIndexesOk && ($time1 + $time2 + $time3) / 3 < 2000 ? "✅ OPTIMAL" : "⚠️  NEEDS ATTENTION") . "\n\n";
