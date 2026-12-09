@extends('layouts.app')

@section('title', $policy->title)
@section('meta_description', 'Privacy Policy - ' . config('app.name'))

@section('content')

{{-- Hero Section --}}
@include('components.hero', [
    'title' => $policy->title,
    'subtitle' => $policy->description ?? 'Your privacy is important to us',
    'image' => $policy->hero_image ? Storage::url($policy->hero_image) : null,
    'mobileImage' => $policy->getHeroMobileImageUrl(),
    'hideButtons' => true,
    'hideStats' => true,
    'fullscreen' => true,
])

<div class="legal-page-container">

    {{-- ── Content ────────────────────────────────────────────── --}}
    <section class="legal-page-content">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="meta-info" style="margin-bottom: 2rem; padding-bottom: 2rem; border-bottom: 1px solid rgba(201,169,110,0.2);">
                        <p class="last-updated">
                            <i class="fas fa-calendar-alt me-2"></i>
                            Last Updated: <strong>{{ $policy->getPublishedDateFormatted() }}</strong>
                        </p>
                        <p class="version-badge" style="margin-top: 0.5rem;">
                            <span class="badge bg-gold text-dark">Version {{ $policy->version }}</span>
                        </p>
                    </div>
                    <div class="content-wrapper">
                        {!! $policy->content !!}
                        
                        {{-- Cookies and Advertising Section --}}
                        <h2>Cookies and Advertising</h2>
                        <p>We use cookies to personalize content and ads. We use Google AdSense as our advertising partner. Google uses cookies like DoubleClick DART cookie to serve ads based on your visit to our site and other sites. You can opt-out by visiting <a href="https://adssettings.google.com" target="_blank" rel="noopener noreferrer">https://adssettings.google.com</a>. Third-party vendors, including Google, use cookies to serve ads.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ── Footer Links ───────────────────────────────────────── --}}
    <section class="legal-page-footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="footer-links">
                        <a href="{{ route('legal.terms-and-conditions') }}" class="link">
                            <i class="fas fa-arrow-right me-2"></i>Terms and Conditions
                        </a>
                        <a href="{{ route('legal.disclaimer') }}" class="link">
                            <i class="fas fa-arrow-right me-2"></i>Disclaimer
                        </a>
                        <a href="{{ route('contact.index') }}" class="link">
                            <i class="fas fa-arrow-right me-2"></i>Contact Us
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection

@push('styles')
<style>
    {{-- Make navbar background solid/opaque on legal pages --}}
    #mainNavbar {
        background-color: rgba(10, 10, 10, 0.95) !important;
        backdrop-filter: blur(10px);
        box-shadow: 0 2px 20px rgba(0, 0, 0, 0.5);
    }

    .legal-page-container {
        background-color: #0a0a0a;
        color: #e8dcc8;
        padding: 2rem 0;
        min-height: 100vh;
    }

    .legal-page-content {
        padding: 2rem 1rem;
        margin-bottom: 4rem;
    }

    .meta-info {
        background: rgba(201,169,110,0.05);
        padding: 1.5rem;
        border-radius: 0.5rem;
        border-left: 4px solid var(--dn-gold);
    }

    .last-updated {
        font-size: 1rem;
        color: #b8a888;
        margin-bottom: 0;
    }

    .version-badge {
        margin: 0;
    }

    .badge {
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
        font-weight: 600;
    }

    .content-wrapper {
        line-height: 1.8;
        font-size: 1.05rem;
    }

    .content-wrapper h2 {
        color: #C9A96E;
        font-size: 1.75rem;
        margin-top: 2.5rem;
        margin-bottom: 1.5rem;
        font-weight: 700;
    }

    .content-wrapper h3 {
        color: #b8a888;
        font-size: 1.3rem;
        margin-top: 2rem;
        margin-bottom: 1rem;
        font-weight: 600;
    }

    .content-wrapper p {
        margin-bottom: 1.5rem;
        color: #d4c4a8;
    }

    .content-wrapper ul, 
    .content-wrapper ol {
        margin-left: 2rem;
        margin-bottom: 1.5rem;
    }

    .content-wrapper li {
        margin-bottom: 0.75rem;
    }

    .content-wrapper a {
        color: #C9A96E;
        text-decoration: none;
        border-bottom: 1px solid #C9A96E;
        transition: all 0.3s ease;
    }

    .content-wrapper a:hover {
        color: #e8dcc8;
        border-bottom-color: #e8dcc8;
    }

    .legal-page-footer {
        padding: 2rem 1rem;
        border-top: 1px solid rgba(201,169,110,0.2);
        background: rgba(201,169,110,0.02);
    }

    .footer-links {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .footer-links .link {
        display: inline-flex;
        align-items: center;
        color: #C9A96E;
        text-decoration: none;
        transition: all 0.3s ease;
        width: fit-content;
        padding: 0.75rem 1.25rem;
        border-radius: 0.5rem;
        background: rgba(201,169,110,0.05);
        border: 1px solid rgba(201,169,110,0.2);
    }

    .footer-links .link:hover {
        background: rgba(201,169,110,0.1);
        border-color: rgba(201,169,110,0.4);
        transform: translateX(5px);
    }

    @media (max-width: 768px) {
        .content-wrapper {
            font-size: 1rem;
        }

        .last-updated {
            font-size: 0.95rem;
        }
    }
</style>
@endpush
