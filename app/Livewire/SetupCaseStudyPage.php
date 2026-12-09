<?php

namespace App\Livewire;

use App\Models\CaseStudyPageSettings;
use Livewire\Component;
use Livewire\WithFileUploads;

class SetupCaseStudyPage extends Component
{
    use WithFileUploads;

    public $settings;
    public $hero_title;
    public $hero_description;
    public $hero_image;
    public $hero_image_new;
    public $hero_mobile_image;
    public $hero_mobile_image_new;
    public $message = '';

    public function mount()
    {
        $this->settings = CaseStudyPageSettings::getInstance();
        $this->hero_title = $this->settings->hero_title;
        $this->hero_description = $this->settings->hero_description;
        $this->hero_image = $this->settings->hero_image;
        $this->hero_mobile_image = $this->settings->hero_mobile_image;
    }

    public function saveSettings()
    {
        $this->validate([
            'hero_title' => 'required|string|max:255',
            'hero_description' => 'nullable|string',
            'hero_image_new' => 'nullable|image|max:5120',
            'hero_mobile_image_new' => 'nullable|image|max:5120',
        ]);

        $data = [
            'hero_title' => $this->hero_title,
            'hero_description' => $this->hero_description,
        ];

        if ($this->hero_image_new) {
            $path = $this->hero_image_new->store('page-settings', 'public');
            $data['hero_image'] = $path;
            $this->hero_image = $path;
            $this->hero_image_new = null;
        }

        if ($this->hero_mobile_image_new) {
            $path = $this->hero_mobile_image_new->store('page-settings', 'public');
            $data['hero_mobile_image'] = $path;
            $this->hero_mobile_image = $path;
            $this->hero_mobile_image_new = null;
        }

        CaseStudyPageSettings::getInstance()->update($data);
        $this->message = 'Case Studies page settings saved successfully!';
        
        // Clear message after 5 seconds
        $this->dispatch('clearMessage');
    }

    public function removeImage()
    {
        $this->hero_image = null;
        $this->hero_image_new = null;
        CaseStudyPageSettings::getInstance()->update(['hero_image' => null]);
        $this->message = 'Hero image removed successfully!';
    }

    public function removeMobileImage()
    {
        $this->hero_mobile_image = null;
        $this->hero_mobile_image_new = null;
        CaseStudyPageSettings::getInstance()->update(['hero_mobile_image' => null]);
        $this->message = 'Mobile hero image removed successfully!';
    }

    public function render()
    {
        return view('livewire.setup-case-study-page');
    }
}
