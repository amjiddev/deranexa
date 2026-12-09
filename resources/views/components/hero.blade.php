{{-- Hero Section Component --}}
@php
    // Determine background style based on image presence
    // Support both 'image' and 'backgroundImage' parameters for flexibility
    $heroImage = $backgroundImage ?? ($image ?? null);
    // Mobile (portrait) image: 'mobileImage' (or 'mobileBackgroundImage' alias).
    // Shown on screens <= 768px when set; otherwise the desktop image is used.
    $heroMobileImage = $mobileImage ?? ($mobileBackgroundImage ?? null);

    // Determine if hero should be full screen
    $isFullscreen = $fullscreen ?? false;
    $minHeight = $isFullscreen ? '100vh' : '600px';
    $padding = $isFullscreen ? '0' : '6rem 0';
    $marginTop = $isFullscreen ? '-90px' : '0'; // Account for body padding-top

    $isHomePage = request()->routeIs('home');
    $showWelcome = isset($hideWelcome) ? ! $hideWelcome : $isHomePage;
    $showStats = isset($hideStats) ? ! $hideStats : $isHomePage;

    // Background images are passed to CSS via custom properties so a media
    // query can swap in the portrait mobile image on small screens — an
    // inline background-image cannot do media queries. The <style> block
    // below paints the image + overlay from these variables. When no
    // image is set at all, fall back to the plain gradient (inline).
    $heroBgVars = '';
    $backgroundStyle = '';
    if ($heroImage) {
        $heroBgVars = "--dn-hero-bg: url('{$heroImage}');";
        if ($heroMobileImage) {
            $heroBgVars .= " --dn-hero-bg-mobile: url('{$heroMobileImage}');";
        }
    } else {
        // When no image, use gradient that adapts to theme
        $backgroundStyle = 'background: linear-gradient(135deg, var(--dn-dark) 0%, rgba(201, 169, 110, 0.1) 50%, var(--dn-dark) 100%);';
    }
@endphp

<section class="dn-hero{{ $isFullscreen ? ' dn-hero-fullscreen' : '' }}" style="{{ $backgroundStyle }}{{ $heroBgVars ? ' ' . $heroBgVars : '' }} padding: {{ $padding }}; position: relative; overflow: hidden; min-height: {{ $minHeight }}; display: flex; align-items: center; justify-content: flex-start; margin-top: {{ $marginTop }};" data-theme-section="hero" loading="eager">

    {{-- Decorative Elements (optimized for performance) --}}
    <div style="position: absolute; top: -200px; right: -200px; width: 500px; height: 500px; border-radius: 50%; background: radial-gradient(circle, rgba(201, 169, 110, 0.15) 0%, transparent 70%); pointer-events: none; will-change: auto;"></div>
    <div style="position: absolute; bottom: -300px; left: -300px; width: 600px; height: 600px; border-radius: 50%; background: radial-gradient(circle, rgba(201, 169, 110, 0.1) 0%, transparent 70%); pointer-events: none; will-change: auto;"></div>

    <div class="container" style="position: relative; z-index: 1; text-align: left;">
        <div style="animation: fadeInUp 0.8s ease-out; max-width: 620px; margin: 0;">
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
                <div style="font-size: 1rem; color: var(--dn-text); line-height: 1.8; margin-bottom: 2.5rem; text-shadow: 0 1px 5px rgba(0,0,0,0.3); max-width: 600px; margin-left: 0; margin-right: 0;">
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
            <div style="display: flex; gap: 1rem; flex-wrap: wrap; justify-content: flex-start; margin-bottom: 3rem; position: relative; z-index: 10;">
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

    /* Hero background image (desktop) + dark overlay, painted from the
       --dn-hero-bg custom property set on the section. No image set:
       the inline gradient background applies instead. */
    [data-theme-section="hero"] {
        background-image: linear-gradient(135deg, rgba(10, 10, 10, 0.6) 0%, rgba(201, 169, 110, 0.05) 50%, rgba(10, 10, 10, 0.6) 100%), var(--dn-hero-bg, none);
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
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

    /* Mobile (<= 768px): swap to the portrait mobile image when one was
       uploaded (falls back to the desktop image otherwise). The image
       fills the hero edge-to-edge (cover) with no empty space on the
       sides — the mobile images are sized to the phone hero's aspect
       ratio, so cover crops almost nothing. The overlay is strengthened
       so text stays readable. */
    @media (max-width: 768px) {
        [data-theme-section="hero"] {
            background-image: linear-gradient(135deg, rgba(10, 10, 10, 0.8) 0%, rgba(10, 10, 10, 0.55) 55%, rgba(10, 10, 10, 0.8) 100%), var(--dn-hero-bg-mobile, var(--dn-hero-bg, none)) !important;
            background-size: auto, cover !important;
            background-position: center, center !important;
            background-color: #0a0a0a !important;
            background-repeat: no-repeat !important;
        }

        /* Shorter hero on phones (fullscreen heroes keep their height). */
        [data-theme-section="hero"]:not(.dn-hero-fullscreen) {
            min-height: 480px !important;
            padding: 3.5rem 0 !important;
        }

        [data-theme-section="hero"] h1 {
            font-size: 2rem !important;
            line-height: 1.2 !important;
            margin-bottom: 1rem !important;
        }

        [data-theme-section="hero"] p {
            font-size: 1rem !important;
            line-height: 1.6 !important;
            margin-bottom: 1.5rem !important;
        }

        [data-theme-section="hero"] .btn-lg {
            padding: 0.65rem 1.25rem !important;
            font-size: 0.95rem !important;
            white-space: normal !important;
            text-align: center;
        }
    }
</style>
