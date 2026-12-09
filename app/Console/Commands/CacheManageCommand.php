<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\CacheService;

class CacheManageCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cache:manage {action : Action to perform (stats, clear-settings, clear-models, clear-all, warmup)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Manage application cache (view stats, clear specific cache types)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $action = $this->argument('action');

        return match ($action) {
            'stats' => $this->showStats(),
            'clear-settings' => $this->clearSettings(),
            'clear-models' => $this->clearModels(),
            'clear-all' => $this->clearAll(),
            'warmup' => $this->warmup(),
            default => $this->invalidAction(),
        };
    }

    /**
     * Show cache statistics
     */
    private function showStats(): int
    {
        $this->call('cache:stats');
        return Command::SUCCESS;
    }

    /**
     * Clear settings cache
     */
    private function clearSettings(): int
    {
        $this->info('🧹 Clearing settings cache...');
        
        CacheService::clearSettingsCaches();

        $this->info('✅ Settings cache cleared successfully');
        return Command::SUCCESS;
    }

    /**
     * Clear model/content cache
     */
    private function clearModels(): int
    {
        $this->info('🧹 Clearing model/content cache...');
        
        CacheService::clearModelCaches();

        $this->info('✅ Model cache cleared successfully');
        return Command::SUCCESS;
    }

    /**
     * Clear all cache
     */
    private function clearAll(): int
    {
        if (!$this->confirm('⚠️  Are you sure you want to clear ALL cache?')) {
            $this->info('❌ Cancelled');
            return Command::SUCCESS;
        }

        $this->info('🧹 Clearing all cache...');
        CacheService::flush();
        $this->info('✅ All cache cleared successfully');
        return Command::SUCCESS;
    }

    /**
     * Warm up cache
     */
    private function warmup(): int
    {
        $this->call('cache:warmup');
        return Command::SUCCESS;
    }

    /**
     * Invalid action
     */
    private function invalidAction(): int
    {
        $this->error('❌ Invalid action. Available actions: stats, clear-settings, clear-models, clear-all, warmup');
        
        $this->newLine();
        $this->info('Available commands:');
        $this->line('  • stats          - Show cache statistics');
        $this->line('  • clear-settings - Clear settings cache only');
        $this->line('  • clear-models   - Clear model/content cache only');  
        $this->line('  • clear-all      - Clear all cache');
        $this->line('  • warmup         - Warm up all cache');
        
        return Command::FAILURE;
    }
}
