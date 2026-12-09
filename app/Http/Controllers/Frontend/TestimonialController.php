<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    /**
     * Display testimonials page.
     */
    public function index(): View
    {
        $testimonials = Testimonial::active()
            ->ordered()
            ->get();

        return view('frontend.testimonials', compact('testimonials'));
    }
}
