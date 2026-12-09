{{-- Hero Section Component --}}
@php
    // Determine background style based on image presence
    // Support both 'image' and 'backgroundImage' parameters for flexibility
    $heroImage = $backgroundImage ?? ($image ?? null);
    
    // Determine if hero should be full screen
    $isFullscreen = $fullscreen ?? false;
    $minHeight = $isFullscreen ? '100vh' : '600px';
    $padding = $isFullscreen ? '0' : '6rem 0';
    $marginTop = $isFullscreen ? '-90px' : '0'; // Account for body padding-top

    $isHomePage = request()->routeIs('home');
    $showWelcome = isset($hideWelcome) ? ! $hideWelcome : $isHomePage;
    $showStats = isset($hideStats) ? ! $hideStats : $isHomePage;
    
    if($heroImage) {
        // Optimize hero image: convert to WebP if possible, add width/height attributes
        // When image is present, use overlay that adapts to theme
        // Dark theme: darker overlay, Light theme: lighter overlay
        $backgroundStyle = "background-image: linear-gradient(135deg, rgba(10, 10, 10, 0.6) 0%, rgba(201, 169, 110, 0.05) 50%, rgba(10, 10, 10, 0.6) 100%), url('{$heroImage}'); background-size: cover; background-position: center;";
    } else {
        // When no image, use gradient that adapts to theme
        $backgroundStyle = 'background: linear-gradient(135deg, var(--dn-dark) 0%, rgba(201, 169, 110, 0.1) 50%, var(--dn-dark) 100%);';
    }
@endphp

<section style="{{ $backgroundStyle }} padding: {{ $padding }}; position: relative; overflow: hidden; min-height: {{ $minHeight }}; display: flex; align-items: center; justify-content: center; margin-top: {{ $marginTop }};" data-theme-section="hero" loading="eager">
    
    {{-- Decorative Elements (optimized for performance) --}}
    <div style="position: absolute; top: -200px; right: -200px; width: 500px; height: 500px; border-radius: 50%; background: radial-gradient(circle, rgba(201, 169, 110, 0.15) 0%, transparent 70%); pointer-events: none; will-change: auto;"></div>
    <div style="position: absolute; bottom: -300px; left: -300px; width: 600px; height: 600px; border-radius: 50%; background: radial-gradient(circle, rgba(201, 169, 110, 0.1) 0%, transparent 70%); pointer-events: none; will-change: auto;"></div>

    <div class="container" style="position: relative; z-index: 1; text-align: center;">
        <div style="animation: fadeInUp 0.8s ease-out; max-width: 900px; margin: 0 auto;">
            @if($showWelcome)
            <span style="display: inline-block; color: var(--dn-gold); text-transform: uppercase; font-weight: 700; font-size: 0.9rem; letter-spacing: 0.1em; margin-bottom: 1rem;">
                Innovation Meets Excellence</span>
            @endif

            <h1 style="font-size: 3.5rem; color: var(--dn-text); font-family: 'Playfair Display'; font-weight: 800; line-height: 1.1; margin-bottom: 1.5rem; text-shadow: 0 2px 10px rgba(0,0,0,0.3);">
                {{ $title ?? 'Elevate Your Business with Premium Solutions' }}
            </h1>

            <p style="font-size: 1.2rem; color: var(--dn-text); line-height: 1.8; margin-bottom: 2.5rem; text-shadow: 0 1px 5px rgba(0,0,0,0.3);">
                {{ $subtitle ?? 'We craft cutting-edge solutions that transform ambitious businesses into industry leaders.' }}
            </p>

            {{-- Description (if provided) --}}
            @if(isset($description) && $description)
                <div style="font-size: 1rem; color: var(--dn-text); line-height: 1.8; margin-bottom: 2.5rem; text-shadow: 0 1px 5px rgba(0,0,0,0.3); max-width: 800px; margin-left: auto; margin-right: auto;">
                    {!! $description !!}
                </div>
            @endif

            @if(!isset($hideButtons) || !$hideButtons)
            @php
                // Fetch CTA text from landing page settings if not provided
                if (!isset($primaryCtaText) || !isset($secondaryCtaText)) {
                    $ctaSettings = \App\Models\LandingPageSettings::getCached();
                    $primaryCtaText = $primaryCtaText ?? $ctaSettings->hero_primary_cta_text ?? 'Start Your Project';
                    $secondaryCtaText = $secondaryCtaText ?? $ctaSettings->hero_secondary_cta_text ?? 'Explore Our Services';
                } else {
                    $primaryCtaText = $primaryCtaText ?? 'Start Your Project';
                    $secondaryCtaText = $secondaryCtaText ?? 'Explore Our Services';
                }
            @endphp
            <div style="display: flex; gap: 1rem; flex-wrap: wrap; justify-content: center; margin-bottom: 3rem; position: relative; z-index: 10;">
                <a href="{{ route('contact.index') }}#project-pane" class="btn btn-gold btn-lg" style="position: relative; z-index: 10; pointer-events: auto; cursor: pointer; text-decoration: none; display: inline-block; white-space: nowrap;">
                    {{ $primaryCtaText }}
                </a>
                <a href="{{ route('services') }}" class="btn btn-outline-gold btn-lg" style="position: relative; z-index: 10; pointer-events: auto; cursor: pointer; text-decoration: none; display: inline-block; white-space: nowrap;">
                    <i class="fas fa-arrow-right me-2"></i>{{ $secondaryCtaText }}
                </a>
            </div>
            @endif

        </div>
    </div>
</section>

<style>
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    

    /* Dark mode text (white/light) */
    [data-theme-section="hero"] h1 {
        color: rgba(255, 255, 255, 0.98) !important;
        text-shadow: 0 3px 12px rgba(0, 0, 0, 0.8) !important;
    }

    [data-theme-section="hero"] p,
    [data-theme-section="hero"] div {
        color: rgba(255, 255, 255, 0.95) !important;
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.6) !important;
    }

    /* Ensure hero section has correct overlay in light mode */
    @media (max-width: 768px) {
        h1 {
            font-size: 2rem !important;
        }

        p {
            font-size: 1rem !important;
        }
    }
</style>
