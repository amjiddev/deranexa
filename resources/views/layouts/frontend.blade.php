<!DOCTYPE html>
<html lang="en" data-theme="dark" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    {{-- SEO Meta Tags --}}
    <title>@yield('title', seo_title())</title>
    <meta name="description" content="@yield('meta_description', seo_description())">
    <meta name="keywords" content="@yield('meta_keywords', seo_keywords())">
    <meta name="robots" content="@yield('robots', 'index, follow')">
    @php
        $searchVerificationSettings = \App\Models\GeneralSetting::getCached();
        $ogImageSection = trim($__env->yieldContent('og_image'));
        $ogImage = $ogImageSection !== '' ? $ogImageSection : seo_og_image();
        $hasDedicatedOgImage = $ogImageSection === '' && filled($searchVerificationSettings->og_image);
    @endphp
    <link rel="canonical" href="{{ url()->current() }}">
    @if(filled($searchVerificationSettings->google_site_verification))
        <meta name="google-site-verification" content="{{ $searchVerificationSettings->google_site_verification }}">
    @endif
    @if(filled($searchVerificationSettings->bing_site_verification))
        <meta name="msvalidate.01" content="{{ $searchVerificationSettings->bing_site_verification }}">
    @endif
    
    {{-- Open Graph Tags --}}
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('og_title', setting('site_name', 'DeraNexa'))">
    <meta property="og:description" content="@yield('og_description', seo_description())">
    <meta property="og:image" content="{{ $ogImage }}">
    @if(request()->routeIs('home') || $hasDedicatedOgImage)
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
    @endif
    <meta property="og:image:alt" content="{{ setting('site_name', '') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="{{ setting('site_name', 'DeraNexa') }}">
    
    {{-- Twitter Card Tags --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('twitter_title', setting('site_name', 'DeraNexa'))">
    <meta name="twitter:description" content="@yield('twitter_description', seo_description())">
    <meta name="twitter:image" content="@yield('twitter_image', $ogImage)">
    <meta name="twitter:site" content="@yield('twitter_site', '@DeraNexa')">
    
    {{-- Additional Meta Tags --}}
    
    {{-- Favicon --}}
    @php
        $settings = \App\Models\GeneralSetting::getInstance();
        $faviconUrl = $settings && $settings->hasFavicon() 
            ? asset('storage/' . $settings->favicon)
            : asset('favicon.ico');
    @endphp
    <link rel="shortcut icon" href="{{ $faviconUrl }}">
    <link rel="apple-touch-icon" href="{{ $faviconUrl }}">
    <meta name="author" content="{{ setting('site_name', 'DeraNexa') }}">
    <meta name="theme-color" content="#0A0A0A">
    <meta name="apple-mobile-web-app-title" content="{{ setting('site_name', 'DeraNexa') }}">

    {{-- Bootstrap 5 CSS - DEFER LOADING (non-blocking) --}}
    <link rel="preload" as="style" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css"></noscript>
    
    {{-- Font Awesome 6 CSS - DEFER LOADING (non-blocking) --}}
    <link rel="preload" as="style" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"></noscript>
    
    {{-- Google Fonts with font-display:swap - PRELOAD critical fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap" as="style">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    {{-- reCAPTCHA v3 (async) --}}
    @if(config('services.recaptcha.site_key'))
    <script async src="https://www.google.com/recaptcha/api.js"></script>
    @endif
    
    
    {{-- Dark Mode Only Theme System --}}
    <style>
        /* Dark theme (permanent) */
        :root {
            --dn-dark: #0A0A0A;
            --dn-text: #e8dcc8;
            --dn-text-muted: #b8a888;
            --dn-gold: #C9A96E;
            --dn-gold-dark: #9d8659;
            --dn-gold-light: #e8dcc8;
            --dn-card-bg: #1a1a1a;
            --dn-border: rgba(201, 169, 110, 0.2);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            overflow-x: hidden;
            max-width: 100%;
        }

        body {
            background-color: var(--dn-dark);
            color: var(--dn-text);
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            overflow-x: hidden;
            max-width: 100%;
            position: relative;
            padding-top: 130px; /* 50px ad + 80px navbar */
        }

        /* CRITICAL: Responsive padding-top to match navbar + ad height on all devices */
        /* Desktop (large screens) - navbar is tallest */
        @media (min-width: 1025px) {
            body {
                padding-top: 150px !important; /* 80px ad + 70px navbar */
            }
        }

        /* Tablet (medium screens) - navbar medium height */
        @media (max-width: 1024px) and (min-width: 768px) {
            body {
                padding-top: 170px !important; /* 80px ad + 90px navbar */
            }
        }

        /* Mobile L (426-767px) - navbar needs more space */
        @media (max-width: 767px) and (min-width: 426px) {
            body {
                padding-top: 165px !important; /* 80px ad + 85px navbar */
            }
        }

        /* Mobile M (375-425px) - navbar compact */
        @media (max-width: 425px) and (min-width: 375px) {
            body {
                padding-top: 150px !important; /* 80px ad + 70px navbar */
            }
        }

        /* Mobile S (extra small screens) - navbar minimal */
        @media (max-width: 374px) {
            body {
                padding-top: 145px !important; /* 80px ad + 65px navbar */
            }
        }

        /* Fix container overflow on small screens */
        .container {
            max-width: 100%;
            padding-left: 15px;
            padding-right: 15px;
        }

        .container-fluid {
            max-width: 100%;
        }

        /* Restore Bootstrap container max-widths for larger screens */
        @media (min-width: 576px) {
            .container {
                max-width: 540px;
            }
        }

        @media (min-width: 768px) {
            .container {
                max-width: 720px;
            }
        }

        @media (min-width: 992px) {
            .container {
                max-width: 960px;
            }
        }

        @media (min-width: 1200px) {
            .container {
                max-width: 1140px;
            }
        }

        @media (min-width: 1400px) {
            .container {
                max-width: 1320px;
            }
        }

        /* Extra small screens (320px) - prevent all horizontal overflow */
        @media (max-width: 360px) {
            html, body {
                overflow-x: hidden !important;
                max-width: 100vw !important;
            }

            .container,
            .container-fluid {
                padding-left: 0.75rem !important;
                padding-right: 0.75rem !important;
                max-width: 100% !important;
                width: 100% !important;
            }

            .row {
                margin-left: 0 !important;
                margin-right: 0 !important;
            }

            [class*="col-"] {
                padding-left: 0.5rem !important;
                padding-right: 0.5rem !important;
            }

            /* Prevent any element from exceeding viewport width */
            * {
                max-width: 100%;
            }

            img {
                max-width: 100%;
                height: auto;
            }

            /* Fix sections */
            section {
                overflow-x: hidden;
                max-width: 100vw;
            }

            /* Fix hero section */
            .hero-section {
                padding-left: 0.75rem !important;
                padding-right: 0.75rem !important;
            }

            /* Fix buttons and form elements */
            .btn {
                font-size: 0.85rem !important;
                padding: 0.5rem 1rem !important;
            }

            /* Fix navbar */
            .navbar {
                padding-left: 0.5rem !important;
                padding-right: 0.5rem !important;
            }

            /* Fix footer */
            footer {
                padding-left: 0.75rem !important;
                padding-right: 0.75rem !important;
            }

            /* Fix titles */
            .section-title {
                font-size: 1.5rem !important;
            }

            .section-subtitle {
                font-size: 0.9rem !important;
            }

            /* Fix cards */
            .card-luxury {
                padding: 1rem !important;
            }

            /* Floating action button positioning */
            div[style*="position: fixed"][style*="bottom: 30px"] {
                bottom: 20px !important;
                right: 15px !important;
            }

            /* Modal adjustments */
            .modal-dialog {
                margin: 0.5rem !important;
                max-width: calc(100% - 1rem) !important;
            }
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            letter-spacing: -0.01em;
        }

        a {
            color: var(--dn-gold);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        a:hover {
            color: var(--dn-gold-light);
        }

        .btn-gold {
            background-color: var(--dn-gold);
            color: var(--dn-dark);
            border: 2px solid var(--dn-gold);
            font-weight: 600;
            padding: 0.75rem 2rem;
            border-radius: 0.35rem;
            transition: all 0.3s ease;
        }

        .btn-gold:hover {
            background-color: transparent;
            color: var(--dn-gold);
            border-color: var(--dn-gold);
        }

        .btn-outline-gold {
            color: var(--dn-gold);
            border: 2px solid var(--dn-gold);
            background-color: transparent;
            font-weight: 600;
            padding: 0.75rem 2rem;
            border-radius: 0.35rem;
            transition: all 0.3s ease;
        }

        .btn-outline-gold:hover {
            background-color: var(--dn-gold);
            color: var(--dn-dark);
        }

        .section-title {
            font-size: 2.5rem;
            color: var(--dn-gold);
            margin-bottom: 1rem;
            text-align: center;
        }

        .section-subtitle {
            font-size: 1.1rem;
            color: var(--dn-text-muted);
            text-align: center;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .card-luxury {
            background-color: var(--dn-card-bg);
            border: 1px solid var(--dn-border);
            border-radius: 0.5rem;
            padding: 2rem;
            transition: all 0.3s ease;
            height: 100%;
        }

        .card-luxury:hover {
            border-color: var(--dn-gold);
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(201, 169, 110, 0.1);
        }

        

        /* Remove text shadows in light mode */

        

        .gold-accent {
            color: var(--dn-gold);
        }

        .gradient-text {
            background: linear-gradient(135deg, var(--dn-gold) 0%, var(--dn-gold-light) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .section-padding {
            padding: 4rem 0;
        }

        .section-padding-lg {
            padding: 6rem 0;
        }

        @media (max-width: 768px) {
            .section-title {
                font-size: 1.75rem;
            }

            .section-padding {
                padding: 2.5rem 0;
            }

            .section-padding-lg {
                padding: 3.5rem 0;
            }
        }
    </style>

    @stack('styles')
    
    {{-- Livewire Styles --}}
    @livewireStyles
    
    
    <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-GJWR91Y5XL"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-GJWR91Y5XL');
</script>



<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-TBFTH3SP');</script>
<!-- End Google Tag Manager -->



</head>
<body>
    
    
    
    <!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TBFTH3SP"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->




    {{-- Navigation --}}
    @include('layouts.partials.navbar')

    {{-- Main Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Newsletter Subscription Section (homepage only) --}}
    @if(request()->routeIs('home'))
        @component('components.newsletter')
        @endcomponent
    @endif

    {{-- Footer --}}
    @include('layouts.footer')

    {{-- Premium Cookie Consent Banner with Glassmorphism Design --}}
    @component('components.premium-cookie-consent')
    @endcomponent

    {{-- Floating Action Buttons --}}
    <div style="position: fixed; bottom: 30px; right: 30px; z-index: 999; display: flex; flex-direction: column; gap: 15px; align-items: center;">
        
        {{-- Question Icon Button (SVG with Dark Background) --}}
        <button type="button" 
                data-bs-toggle="modal" 
                data-bs-target="#questionModal"
                title="Ask us a question"
                style="display: flex; align-items: center; justify-content: center; width: 60px; height: 60px; background: rgba(20, 20, 20, 0.9); border: 1px solid rgba(201, 169, 110, 0.3); border-radius: 50%; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.5); transition: all 0.3s ease; cursor: pointer; padding: 0;">
            <svg width="45" height="45" viewBox="0 0 100 140" xmlns="http://www.w3.org/2000/svg" style="transition: all 0.3s ease;">
                <!-- Head outline (rounded rectangle) -->
                <path d="M 25 35 L 25 80 Q 25 95 40 95 L 60 95 Q 75 95 75 80 L 75 35 Q 75 25 65 25 L 35 25 Q 25 25 25 35 Z" 
                      stroke="#e0e0e0" stroke-width="3" fill="none" stroke-linejoin="round"/>
                
                <!-- Neck -->
                <rect x="35" y="95" width="30" height="20" rx="5" fill="none" stroke="#e0e0e0" stroke-width="2.5"/>
                
                <!-- Shoulder/Body indication -->
                <path d="M 30 115 Q 20 120 15 130" stroke="#e0e0e0" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                <path d="M 70 115 Q 80 120 85 130" stroke="#e0e0e0" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                
                <!-- Circle/Thought bubble with question mark -->
                <circle cx="50" cy="25" r="22" fill="none" stroke="#e0e0e0" stroke-width="2.5"/>
                <circle cx="50" cy="25" r="16" fill="none" stroke="#e0e0e0" stroke-width="2"/>
                
                <!-- Question mark inside the circle -->
                <g>
                    <!-- Question curve -->
                    <path d="M 45 12 Q 42 6 50 5 Q 56 4 57 10 Q 58 16 52 18" 
                          stroke="#DC143C" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                    <!-- Question dot -->
                    <circle cx="50" cy="24" r="1.5" fill="#DC143C"/>
                </g>
            </svg>
        </button>

    </div>

    {{-- Question Modal --}}
    <div class="modal fade" id="questionModal" tabindex="-1" aria-labelledby="questionModalLabel" aria-hidden="true">
        <div class="modal-dialog" style="position: fixed; bottom: 110px; right: 30px; margin: 0; width: 320px;">
            <div class="modal-content" style="background-color: var(--dn-dark); border: 1px solid rgba(201, 169, 110, 0.2); border-radius: 0.75rem;">
                <div class="modal-header" style="border-bottom: 1px solid rgba(201, 169, 110, 0.2); padding: 1rem;">
                    <h5 class="modal-title" id="questionModalLabel" style="color: var(--dn-gold); font-family: 'Playfair Display'; font-size: 1.1rem;">
                        <i class="fas fa-question-circle me-2"></i>Ask a Question
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="padding: 0; filter: invert(1) brightness(0.8);"></button>
                </div>
                <form id="questionForm" class="needs-validation">
                    <div class="modal-body" style="padding: 1.25rem;">
                        <div class="mb-2">
                            <label for="q_name" class="form-label" style="color: var(--dn-gold); font-size: 0.9rem;">Full Name <span style="color: #dc3545;">*</span></label>
                            <input type="text" class="form-control" id="q_name" name="name" placeholder="Your name" required style="background-color: rgba(201, 169, 110, 0.05); border-color: rgba(201, 169, 110, 0.2); color: var(--dn-text); font-size: 0.9rem; padding: 0.5rem;">
                        </div>
                        <div class="mb-2">
                            <label for="q_email" class="form-label" style="color: var(--dn-gold); font-size: 0.9rem;">Email <span style="color: #dc3545;">*</span></label>
                            <input type="email" class="form-control" id="q_email" name="email" placeholder="your@email.com" required style="background-color: rgba(201, 169, 110, 0.05); border-color: rgba(201, 169, 110, 0.2); color: var(--dn-text); font-size: 0.9rem; padding: 0.5rem;">
                        </div>
                        <div class="mb-2">
                            <label for="q_message" class="form-label" style="color: var(--dn-gold); font-size: 0.9rem;">Question <span style="color: #dc3545;">*</span></label>
                            <textarea class="form-control" id="q_message" name="question" rows="3" placeholder="What would you like to know?" required minlength="10" style="background-color: rgba(201, 169, 110, 0.05); border-color: rgba(201, 169, 110, 0.2); color: var(--dn-text); resize: none; font-size: 0.9rem; padding: 0.5rem;"></textarea>
                            <small style="color: var(--dn-text-muted); font-size: 0.75rem;">Min 10 characters</small>
                        </div>
                        <input type="hidden" id="recaptcha_token" name="g-recaptcha-response">
                    </div>
                    <div class="modal-footer" style="border-top: 1px solid rgba(201, 169, 110, 0.2); padding: 0.75rem; gap: 0.5rem;">
                        <button type="button" class="btn btn-outline-gold btn-sm" data-bs-dismiss="modal" style="padding: 0.4rem 0.8rem; font-size: 0.85rem;">
                            <i class="fas fa-times me-1"></i>Cancel
                        </button>
                        <button type="submit" class="btn btn-gold btn-sm" id="submitQuestionBtn" style="padding: 0.4rem 0.8rem; font-size: 0.85rem;">
                            <i class="fas fa-paper-plane me-1"></i>Send
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        .modal-content {
            color: var(--dn-text);
        }

        .form-label {
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .form-control {
            color: var(--dn-text) !important;
        }

        .form-control::placeholder {
            color: var(--dn-text-muted) !important;
        }

        /* Compact modal positioning */
        #questionModal .modal-dialog {
            bottom: 110px !important;
            right: 30px !important;
            width: 320px !important;
        }

        /* Remove default modal backdrop and centering */
        #questionModal .modal-dialog.modal-dialog-centered {
            display: flex;
            align-items: flex-end;
            justify-content: flex-end;
        }

        @media (max-width: 768px) {
            #questionModal .modal-dialog {
                bottom: 100px !important;
                right: 20px !important;
                width: 280px !important;
            }
        }

        @media (max-width: 480px) {
            #questionModal .modal-dialog {
                bottom: 90px !important;
                right: 10px !important;
                width: 250px !important;
            }
        }

        /* Question Button (Dark Background) Styles */
        button[data-bs-target="#questionModal"] {
            transition: all 0.3s ease;
        }

        button[data-bs-target="#questionModal"]:hover {
            transform: scale(1.1);
            background: rgba(20, 20, 20, 1) !important;
            border-color: rgba(201, 169, 110, 0.6) !important;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.8), 0 0 15px rgba(201, 169, 110, 0.3) !important;
        }

        button[data-bs-target="#questionModal"]:hover svg {
            filter: brightness(1.1) drop-shadow(0 2px 8px rgba(220, 20, 60, 0.3));
        }

        a[href*="wa.me"] {
            transition: all 0.3s ease;
        }

        a[href*="wa.me"]:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(37, 211, 102, 0.6) !important;
        }

        
    </style>

    {{-- Question Form Script --}}
    {{-- @noinspection PhpUndefinedClassInspection --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const questionModal = document.getElementById('questionModal');
            const questionForm = document.getElementById('questionForm');
            let isQuestionSubmitting = false; // Global lock
            
            // Prevent Bootstrap from centering the modal
            if (questionModal) {
                questionModal.addEventListener('show.bs.modal', function() {
                    // Remove the modal-dialog-centered behavior
                    const backdrop = document.querySelector('.modal-backdrop');
                    if (backdrop) {
                        backdrop.style.position = 'fixed';
                    }
                });
            }
            
            if (questionForm) {
                questionForm.addEventListener('submit', async function(e) {
                    e.preventDefault();
                    
                    // Prevent duplicate clicks while submission is already active
                    if (isQuestionSubmitting) {
                        console.log('Question submission already in progress, ignoring duplicate');
                        return;
                    }
                    
                    // Validate form
                    if (!this.checkValidity()) {
                        this.classList.add('was-validated');
                        return;
                    }
                    
                    const submitBtn = document.getElementById('submitQuestionBtn');
                    const originalBtnText = submitBtn ? submitBtn.innerHTML : null;

                    try {
                        isQuestionSubmitting = true;
                        if (submitBtn) {
                            submitBtn.disabled = true;
                            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Sending...';
                        }

                        const recaptchaToken = '{{ config("services.recaptcha.site_key") }}';
                        const useRecaptcha = recaptchaToken && window.grecaptcha && typeof window.grecaptcha.execute === 'function';

                        if (useRecaptcha) {
                            await new window.Promise((resolve, reject) => {
                                grecaptcha.ready(function() {
                                    grecaptcha.execute(recaptchaToken, { action: 'question' })
                                        .then(function(token) {
                                            document.getElementById('recaptcha_token').value = token;
                                            resolve();
                                        })
                                        .catch(reject);
                                });
                            });
                        }

                        await submitQuestion();
                    } catch (error) {
                        showToast('Error', 'An error occurred. Please try again.', 'error', 4000);
                    } finally {
                        isQuestionSubmitting = false;
                        if (submitBtn) {
                            submitBtn.disabled = false;
                            if (originalBtnText !== null) {
                                submitBtn.innerHTML = originalBtnText;
                            }
                        }
                    }
                });
            }

            async function submitQuestion() {
                const form = document.getElementById('questionForm');
                const submitBtn = document.getElementById('submitQuestionBtn');
                const originalBtnText = submitBtn ? submitBtn.innerHTML : null;

                try {
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Sending...';
                    }

                    const formData = new window.FormData(form);
                    
                    if (!formData.get('g-recaptcha-response')) {
                        formData.append('g-recaptcha-response', 'no-recaptcha');
                    }

                    const response = await fetch('{{ route("contact.submit-question") }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                        },
                        body: formData
                    });

                    const data = await response.json();

                    if (data.success) {
                        showToast('Success', data.message, 'success', 4000);
                        form.reset();

                        const modal = bootstrap.Modal.getInstance(document.getElementById('questionModal'));
                        if (modal) {
                            modal.hide();
                        }
                    } else {
                        showToast('Error', data.message || 'Failed to submit question', 'error', 4000);
                    }
                } catch (error) {
                    showToast('Error', 'An error occurred. Please try again.', 'error', 4000);
                } finally {
                    if (submitBtn && originalBtnText !== null) {
                        submitBtn.innerHTML = originalBtnText;
                        submitBtn.disabled = false;
                    }
                }
            }
        });
    </script>

    {{-- Bootstrap JS (defer) --}}
    <script defer src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    
    {{-- Alpine.js (defer - for Cookie Consent and reactive components) --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    {{-- Global Confirmation Modal Script (defer) --}}
    <script defer src="{{ asset('js/global-confirm-modal.js') }}"></script>

    {{-- Global Scripts --}}
    <script>
        // Suppress Alpine.js duplicate instance warning (Livewire loads Alpine)
        if (window.Alpine && window.Alpine.version) {
            window.Alpine.discardElement = () => {};
        }
        
        // Global variables
        const siteName = "{{ setting('site_name', 'DeraNexa') }}";
        const siteEmail = "{{ setting('site_email', 'info@example.com') }}";
        const sitePhone = "{{ setting('phone', '') }}";
        
        // ── Toast Notification Function ────────────────────────────
        function showToast(title, message, type = 'info', duration = 4000) {
            // Create toast container if it doesn't exist
            let toastContainer = document.getElementById('toast-container');
            if (!toastContainer) {
                toastContainer = document.createElement('div');
                toastContainer.id = 'toast-container';
                toastContainer.style.cssText = `
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    z-index: 10000;
                    display: flex;
                    flex-direction: column;
                    gap: 10px;
                    pointer-events: none;
                `;
                document.body.appendChild(toastContainer);
            }
            
            // Create toast element
            const toast = document.createElement('div');
            const bgColor = type === 'success' ? '#C9A96E' : 
                           type === 'error' ? '#dc3545' : 
                           type === 'warning' ? '#ffc107' : '#0dcaf0';
            const textColor = type === 'warning' ? '#000' : '#fff';
            
            toast.style.cssText = `
                background-color: ${bgColor};
                color: ${textColor};
                padding: 1rem 1.5rem;
                border-radius: 0.375rem;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
                font-family: 'Inter', sans-serif;
                font-size: 0.95rem;
                line-height: 1.5;
                max-width: 400px;
                pointer-events: auto;
                animation: slideInRight 0.3s ease-out;
                display: flex;
                gap: 1rem;
                align-items: flex-start;
            `;
            
            // Get icon based on type
            const iconClass = type === 'success' ? 'fa-check-circle' :
                             type === 'error' ? 'fa-exclamation-circle' :
                             type === 'warning' ? 'fa-exclamation-triangle' : 'fa-info-circle';
            
            toast.innerHTML = `
                <div style="flex-shrink: 0;">
                    <i class="fas ${iconClass}" style="margin-top: 0.125rem;"></i>
                </div>
                <div>
                    <div style="font-weight: 600; margin-bottom: 0.25rem;">${title}</div>
                    <div style="font-size: 0.85rem; opacity: 0.9;">${message}</div>
                </div>
                <button style="
                    background: none;
                    border: none;
                    color: inherit;
                    cursor: pointer;
                    flex-shrink: 0;
                    opacity: 0.7;
                    font-size: 1.25rem;
                    line-height: 1;
                    padding: 0;
                    margin-left: 0.5rem;
                " onclick="this.closest('div').remove();">
                    <i class="fas fa-times"></i>
                </button>
            `;
            
            toastContainer.appendChild(toast);
            
            // Auto-remove after duration
            if (duration > 0) {
                setTimeout(() => {
                    toast.style.animation = 'slideOutRight 0.3s ease-out forwards';
                    setTimeout(() => toast.remove(), 300);
                }, duration);
            }
        }
        
        // Add CSS animations if not already present
        if (!document.getElementById('toast-animations')) {
            const style = document.createElement('style');
            style.id = 'toast-animations';
            style.textContent = `
                @keyframes slideInRight {
                    from {
                        transform: translateX(400px);
                        opacity: 0;
                    }
                    to {
                        transform: translateX(0);
                        opacity: 1;
                    }
                }
                
                @keyframes slideOutRight {
                    from {
                        transform: translateX(0);
                        opacity: 1;
                    }
                    to {
                        transform: translateX(400px);
                        opacity: 0;
                    }
                }
            `;
            document.head.appendChild(style);
        }
    </script>
    
    {{-- Application JS (defer) --}}
    <script defer src="{{ asset('js/app.js') }}"></script>
    <script defer src="{{ asset('js/ajax-handlers.js') }}"></script>

    {{-- Livewire Scripts (must be before other scripts that use Livewire) --}}
    @livewireScripts

    @stack('scripts')
    
    @php
        $schemaContent = $__env->yieldContent('schema');
        $schema = is_array($schemaContent)
            ? $schemaContent
            : (is_string($schemaContent) ? json_decode($schemaContent, true) : null);
        $schema ??= request()->routeIs('home')
            ? \App\Helpers\SeoHelper::homepageSchema()
            : \App\Helpers\SeoHelper::organizationSchema();
    @endphp
    <script type="application/ld+json">
        {!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}
    </script>
</body>
</html>
