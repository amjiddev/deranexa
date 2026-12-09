<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class MigrationUtilController extends Controller
{
    /**
     * Add hero columns to services and sub_services tables
     */
    public function addHeroColumns()
    {
        try {
            // Check and add to services table
            if (!$this->columnExists('services', 'hero_image')) {
                DB::statement("ALTER TABLE services ADD COLUMN hero_image VARCHAR(255) NULL AFTER description");
            }
            
            if (!$this->columnExists('services', 'hero_description')) {
                DB::statement("ALTER TABLE services ADD COLUMN hero_description LONGTEXT NULL AFTER hero_image");
            }

            // Check and add to sub_services table
            if (!$this->columnExists('sub_services', 'hero_image')) {
                DB::statement("ALTER TABLE sub_services ADD COLUMN hero_image VARCHAR(255) NULL AFTER description");
            }
            
            if (!$this->columnExists('sub_services', 'hero_description')) {
                DB::statement("ALTER TABLE sub_services ADD COLUMN hero_description LONGTEXT NULL AFTER hero_image");
            }

            return response()->json([
                'success' => true,
                'message' => 'Hero columns added successfully to services and sub_services tables',
                'services_hero_image' => $this->columnExists('services', 'hero_image'),
                'services_hero_description' => $this->columnExists('services', 'hero_description'),
                'sub_services_hero_image' => $this->columnExists('sub_services', 'hero_image'),
                'sub_services_hero_description' => $this->columnExists('sub_services', 'hero_description'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Check if a column exists in a table
     */
    private function columnExists($table, $column): bool
    {
        $columns = DB::select("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = ? AND TABLE_SCHEMA = DATABASE()", [$table]);
        $columnNames = array_column($columns, 'COLUMN_NAME');
        return in_array($column, $columnNames);
    }

    /**
     * Create team_page_settings table
     */
    public function createTeamPageSettingsTable()
    {
        try {
            // Check if table already exists
            $tables = DB::select("SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'team_page_settings'");
            
            if (!empty($tables)) {
                return response()->json([
                    'success' => true,
                    'message' => 'team_page_settings table already exists',
                ]);
            }

            // Create the table
            DB::statement("
                CREATE TABLE team_page_settings (
                    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    hero_title VARCHAR(255) DEFAULT 'Meet Our Team',
                    hero_description LONGTEXT DEFAULT 'Talented professionals dedicated to your success',
                    hero_image VARCHAR(255) NULL,
                    show_hero TINYINT(1) DEFAULT 1,
                    items_per_page INT DEFAULT 12,
                    display_layout VARCHAR(255) DEFAULT 'grid',
                    sections_config JSON NULL,
                    created_at TIMESTAMP NULL,
                    updated_at TIMESTAMP NULL,
                    INDEX idx_updated_at (updated_at)
                )
            ");

            return response()->json([
                'success' => true,
                'message' => 'team_page_settings table created successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }
}
