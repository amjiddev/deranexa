<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\CacheService;

class CacheWarmupCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cache:warmup 
                          {--force : Force cache warmup even if cache exists}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Warm up application cache by pre-loading all cache keys';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔥 Warming up application cache...');

        $startTime = microtime(true);

        try {
            // Clear existing cache if force flag is used
            if ($this->option('force')) {
                $this->warn('Force flag detected - clearing existing cache first...');
                CacheService::flush();
            }

            // Warm up cache
            $warmedItems = CacheService::warmup();

            $endTime = microtime(true);
            $executionTime = round(($endTime - $startTime) * 1000, 2);

            $this->newLine();
            $this->info('✅ Cache warmup completed successfully!');
            $this->info("⏱️  Execution time: {$executionTime}ms");
            $this->info("📦 Warmed up " . count($warmedItems) . " cache keys:");

            // Display warmed cache keys
            $this->newLine();
            foreach ($warmedItems as $key => $data) {
                $size = is_countable($data) ? count($data) : (is_string($data) ? strlen($data) : 1);
                $this->line("   • {$key}: {$size} items");
            }

            $this->newLine();
            $this->info('🚀 Application cache is now warmed up and ready!');

            return Command::SUCCESS;

        } catch (\Exception $e) {
            $this->error('❌ Cache warmup failed: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}