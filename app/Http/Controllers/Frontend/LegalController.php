<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\CookiePolicy;
use App\Models\Disclaimer;
use App\Models\PrivacyPolicy;
use App\Models\TermsAndConditions;
use Illuminate\View\View;

class LegalController extends Controller
{
    /**
     * Display privacy policy.
     */
    public function privacyPolicy(): View
    {
        $policy = PrivacyPolicy::getCached();
        return view('frontend.legal.privacy-policy', compact('policy'));
    }

    /**
     * Display terms and conditions.
     */
    public function termsAndConditions(): View
    {
        $terms = TermsAndConditions::getCached();
        return view('frontend.legal.terms-and-conditions', compact('terms'));
    }

    /**
     * Display disclaimer.
     */
    public function disclaimer(): View
    {
        $disclaimer = Disclaimer::getCached();
        return view('frontend.legal.disclaimer', compact('disclaimer'));
    }

    /**
     * Display cookie policy.
     */
    public function cookiePolicy(): View
    {
        $policy = CookiePolicy::getCached();
        return view('frontend.legal.cookie-policy', compact('policy'));
    }

    /**
     * Display about page.
     */
    public function about(): View
    {
        return view('frontend.about');
    }
}
