<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\CacheService;

class CacheStatsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cache:stats';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Display cache statistics and status';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('📊 Application Cache Statistics');
        $this->newLine();

        try {
            $stats = CacheService::getStats();

            // General cache info
            $this->info("🔧 Cache Driver: " . $stats['driver']);
            $this->info("🔑 Total Cache Keys: " . $stats['keys_count']);
            $this->newLine();

            // Cache keys status table
            $tableData = [];
            $totalSize = 0;

            foreach ($stats['cache_keys'] as $name => $info) {
                $status = $info['exists'] ? '✅ Cached' : '❌ Missing';
                $size = $info['exists'] ? $this->formatBytes($info['size']) : '-';
                $totalSize += $info['size'];

                $tableData[] = [
                    'name' => $name,
                    'key' => $info['key'],
                    'status' => $status,
                    'size' => $size,
                ];
            }

            $this->table(
                ['Cache Name', 'Cache Key', 'Status', 'Size'],
                $tableData
            );

            $this->newLine();
            $this->info("📦 Total Cache Size: " . $this->formatBytes($totalSize));

            // Cache health check
            $cachedCount = collect($stats['cache_keys'])->where('exists', true)->count();
            $healthPercentage = round(($cachedCount / $stats['keys_count']) * 100, 1);

            if ($healthPercentage >= 80) {
                $this->info("💚 Cache Health: {$healthPercentage}% - Excellent");
            } elseif ($healthPercentage >= 60) {
                $this->warn("💛 Cache Health: {$healthPercentage}% - Good");
            } else {
                $this->error("💔 Cache Health: {$healthPercentage}% - Poor (Consider running cache:warmup)");
            }

            return Command::SUCCESS;

        } catch (\Exception $e) {
            $this->error('❌ Failed to get cache statistics: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }

    /**
     * Format bytes to human readable format
     */
    private function formatBytes($size, $precision = 2)
    {
        $base = log($size, 1024);
        $suffixes = array('B', 'KB', 'MB', 'GB', 'TB');

        return round(pow(1024, $base - floor($base)), $precision) . ' ' . $suffixes[floor($base)];
    }
}