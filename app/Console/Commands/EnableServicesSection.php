<?php

namespace App\Console\Commands;

use App\Models\LandingPageSettings;
use Illuminate\Console\Command;

class EnableServicesSection extends Command
{
    protected $signature = 'app:enable-services-section';
    protected $description = 'Enable the services section on the landing page';

    public function handle()
    {
        try {
            $settings = LandingPageSettings::getInstance();
            $settings->update(['show_services' => true]);
            
            LandingPageSettings::clearCache();
            
            $this->info('Services section enabled successfully!');
            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('Error enabling services section: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
