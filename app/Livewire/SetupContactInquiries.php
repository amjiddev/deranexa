<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\DB;

class SetupContactInquiries extends Component
{
    public $status = 'idle';
    public $message = '';

    public function addEmailSubscribedColumn()
    {
        try {
            // Check if column already exists
            $columns = DB::select("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'contact_inquiries' AND TABLE_SCHEMA = DATABASE()");
            $columnNames = array_column($columns, 'COLUMN_NAME');
            
            if (in_array('email_subscribed', $columnNames)) {
                $this->status = 'success';
                $this->message = 'Column already exists!';
                return;
            }

            // Add the column
            DB::statement("ALTER TABLE contact_inquiries ADD COLUMN email_subscribed BOOLEAN DEFAULT 0 AFTER status");

            $this->status = 'success';
            $this->message = 'email_subscribed column added to contact_inquiries table successfully!';
        } catch (\Exception $e) {
            $this->status = 'error';
            $this->message = 'Error: ' . $e->getMessage();
        }
    }

    public function render()
    {
        return view('livewire.setup-contact-inquiries');
    }
}
