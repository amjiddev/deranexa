<?php

namespace App\Livewire;

use App\Models\LandingPageSettings;
use App\Models\Testimonial;
use Livewire\Component;

class TestimonialsCarousel extends Component
{
    public $settings;
    public $testimonials = [];
    public $totalTestimonials = 0;

    public function mount()
    {
        $this->settings = LandingPageSettings::getInstance();
        $this->loadTestimonials();
    }

    public function loadTestimonials()
    {
        $this->testimonials = $this->settings->getTestimonials();
        $this->totalTestimonials = $this->testimonials->count();
    }

    public function render()
    {
        return view('livewire.testimonials-carousel', [
            'testimonials' => $this->testimonials,
            'totalTestimonials' => $this->totalTestimonials,
            'settings' => $this->settings,
        ]);
    }
}
