<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\DB;

class SetupAboutPage extends Component
{
    public $status = 'idle';
    public $message = '';

    public function addWelcomeImageColumn()
    {
        try {
            // Check if column already exists
            $columns = DB::select("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'about_page_settings' AND TABLE_SCHEMA = DATABASE()");
            $columnNames = array_column($columns, 'COLUMN_NAME');
            
            if (in_array('welcome_image', $columnNames)) {
                $this->status = 'success';
                $this->message = 'Column already exists!';
                return;
            }

            // Add the column
            DB::statement("ALTER TABLE about_page_settings ADD COLUMN welcome_image VARCHAR(255) NULL AFTER welcome_description");

            $this->status = 'success';
            $this->message = 'welcome_image column added to about_page_settings table successfully!';
        } catch (\Exception $e) {
            $this->status = 'error';
            $this->message = 'Error: ' . $e->getMessage();
        }
    }

    public function render()
    {
        return view('livewire.setup-about-page');
    }
}
