<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\DB;

class SetupTeamPage extends Component
{
    public $status = 'idle';
    public $message = '';

    public function createTable()
    {
        try {
            // Check if table already exists
            $tables = DB::select("SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'team_page_settings'");
            
            if (!empty($tables)) {
                $this->status = 'success';
                $this->message = 'Table already exists!';
                return;
            }

            // Create table
            DB::statement("
                CREATE TABLE team_page_settings (
                    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    hero_title VARCHAR(255) DEFAULT 'Meet Our Team',
                    hero_description LONGTEXT DEFAULT 'Talented professionals dedicated to your success',
                    hero_image VARCHAR(255) NULL,
                    hero_mobile_image VARCHAR(255) NULL,
                    show_hero TINYINT(1) DEFAULT 1,
                    items_per_page INT DEFAULT 12,
                    display_layout VARCHAR(255) DEFAULT 'grid',
                    sections_config JSON NULL,
                    created_at TIMESTAMP NULL,
                    updated_at TIMESTAMP NULL,
                    INDEX idx_updated_at (updated_at)
                )
            ");

            // Insert default record
            DB::insert("
                INSERT INTO team_page_settings 
                (hero_title, hero_description, show_hero, items_per_page, display_layout, created_at, updated_at) 
                VALUES (?, ?, ?, ?, ?, NOW(), NOW())
            ", [
                'Meet Our Team',
                'Talented professionals dedicated to your success',
                1,
                12,
                'grid'
            ]);

            $this->status = 'success';
            $this->message = 'Team page settings table created successfully!';
        } catch (\Exception $e) {
            $this->status = 'error';
            $this->message = 'Error: ' . $e->getMessage();
        }
    }

    public function render()
    {
        return view('livewire.setup-team-page');
    }
}
