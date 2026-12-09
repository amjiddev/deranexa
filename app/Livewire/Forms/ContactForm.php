<?php

namespace App\Livewire\Forms;

use Livewire\Attributes\Validate;
use Livewire\Form;

class ContactForm extends Form
{
    #[Validate('required|string|min:2|max:255')]
    public string $name = '';

    #[Validate('required|email|max:255')]
    public string $email = '';

    #[Validate('required|string|min:10|regex:/^[\d\+\-\s\(\)]+$/')]
    public string $phone = '';

    #[Validate('required|string|min:10|max:1000')]
    public string $message = '';

    #[Validate('nullable|file|mimes:pdf,doc,docx,txt|max:5120')]
    public $attachment = null;

    public bool $has_file = false;

    public function submit()
    {
        return $this->validate();
    }
}
