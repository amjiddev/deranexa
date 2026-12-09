{{-- Premium Floating Brands Component --}}
@php
    $settings = $settings ?? $landingSettings ?? \App\Models\LandingPageSettings::getInstance();
    $activeBrands = $brands ?? $settings->getBrands();
    $brandsTitle = $settings->brands_section_title ?: 'Trusted by Leading Brands';
    $brandsDescription = $settings->brands_section_description ?: 'We partner with innovative companies worldwide';
@endphp

<section class="section-padding-lg brands-section" style="background-color: var(--dn-card-bg);">
    <div class="container">
        {{-- Section Heading --}}
        <div class="text-center mb-5">
            <h2 class="section-title">{{ $brandsTitle }}</h2>
            <p class="section-subtitle">{{ $brandsDescription }}</p>
        </div>

        {{-- Premium Rounded Container with Infinite Scroll --}}
        <div class="brands-slider-container">

            @if($activeBrands->count() > 0)
                <div class="brands-slider-wrapper">
                    <div class="brands-slider-track">
                        {{-- Original logos --}}
                        @foreach($activeBrands as $brand)
                            <div class="brand-logo-item">
                                <a href="{{ $brand->getBrandLink() }}" target="_blank" rel="noopener noreferrer">
                                    @if($brand->hasLogo() && \Illuminate\Support\Facades\Storage::disk('public')->exists($brand->logo))
                                        <img loading="lazy" src="{{ $brand->getLogoUrl() }}"
                                             alt="{{ $brand->brand_name }}"
                                             loading="lazy"
                                             decoding="async">
                                    @else
                                        <span class="brand-logo-name">{{ $brand->brand_name }}</span>
                                    @endif
                                </a>
                            </div>
                        @endforeach
                        
                        {{-- Duplicated logos for seamless loop --}}
                        @foreach($activeBrands as $brand)
                            <div class="brand-logo-item">
                                <a href="{{ $brand->getBrandLink() }}" target="_blank" rel="noopener noreferrer">
                                    @if($brand->hasLogo() && \Illuminate\Support\Facades\Storage::disk('public')->exists($brand->logo))
                                        <img loading="lazy" src="{{ $brand->getLogoUrl() }}"
                                             alt="{{ $brand->brand_name }}"
                                             loading="lazy"
                                             decoding="async"
                                             aria-hidden="true">
                                    @else
                                        <span class="brand-logo-name" aria-hidden="true">{{ $brand->brand_name }}</span>
                                    @endif
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="alert alert-info text-center" style="background-color: rgba(201, 169, 110, 0.1); border: 1px solid rgba(201, 169, 110, 0.3); color: var(--dn-text); border-radius: 30px; padding: 2rem;">
                    <i class="fas fa-info-circle me-2"></i>Partner brands not configured yet.
                </div>
            @endif
        </div>
    </div>
</section>

<style>
/* ========================
   CSS CUSTOM PROPERTIES
   ======================== */
:root {
    --brands-animation-duration: 30s;
    --brands-gap-desktop: 5rem;
    --brands-gap-tablet: 3.5rem;
    --brands-gap-mobile: 2.5rem;
    --brands-gap-small: 2rem;
}

/* ========================
   PREMIUM CONTAINER DESIGN
   ======================== */
.brands-slider-container {
    border-radius: 30px;
    background: rgba(255, 255, 255, 0.03);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid rgba(201, 169, 110, 0.15);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    padding: 3rem 0;
    position: relative;
}

/* Animated gradient background */
.brands-slider-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 200%;
    height: 100%;
    background: linear-gradient(
        90deg,
        transparent 0%,
        rgba(201, 169, 110, 0.03) 25%,
        rgba(201, 169, 110, 0.05) 50%,
        rgba(201, 169, 110, 0.03) 75%,
        transparent 100%
    );
    animation: gradient-shift 8s ease-in-out infinite;
    pointer-events: none;
    z-index: 0;
}

@keyframes gradient-shift {
    0%, 100% {
        transform: translateX(0);
    }
    50% {
        transform: translateX(50%);
    }
}

/* Dark mode specific adjustments */
[data-bs-theme="dark"] .brands-slider-container {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(201, 169, 110, 0.2);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
}

[data-bs-theme="dark"] .brands-slider-container::before {
    background: linear-gradient(
        90deg,
        transparent 0%,
        rgba(201, 169, 110, 0.05) 25%,
        rgba(201, 169, 110, 0.08) 50%,
        rgba(201, 169, 110, 0.05) 75%,
        transparent 100%
    );
}



/* ========================
   SLIDER WRAPPER
   ======================== */
.brands-slider-wrapper {
    width: 100%;
    overflow: hidden;
    position: relative;
    z-index: 1;
}

/* Enhanced fade masks - left and right edges */
.brands-slider-wrapper::before,
.brands-slider-wrapper::after {
    content: '';
    position: absolute;
    top: 0;
    bottom: 0;
    width: 150px;
    z-index: 2;
    pointer-events: none;
}

.brands-slider-wrapper::before {
    left: 0;
    background: linear-gradient(to right, var(--dn-card-bg), transparent);
}

.brands-slider-wrapper::after {
    right: 0;
    background: linear-gradient(to left, var(--dn-card-bg), transparent);
}

/* Dark mode fade masks */
[data-bs-theme="dark"] .brands-slider-wrapper::before {
    background: linear-gradient(to right, rgba(13, 17, 23, 1), rgba(13, 17, 23, 0));
}

[data-bs-theme="dark"] .brands-slider-wrapper::after {
    background: linear-gradient(to left, rgba(13, 17, 23, 1), rgba(13, 17, 23, 0));
}



/* ========================
   ANIMATION TRACK
   ======================== */
.brands-slider-track {
    display: flex;
    gap: var(--brands-gap-desktop);
    animation: scroll-left var(--brands-animation-duration) linear infinite;
    will-change: transform;
}

/* Pause animation on hover */
.brands-slider-wrapper:hover .brands-slider-track {
    animation-play-state: paused;
}

/* ========================
   KEYFRAME ANIMATION
   RIGHT TO LEFT MOVEMENT
   ======================== */
@keyframes scroll-left {
    0% {
        transform: translateX(0);
    }
    100% {
        transform: translateX(-50%);
    }
}

/* ========================
   INDIVIDUAL LOGO ITEMS
   ======================== */
.brand-logo-item {
    flex: 0 0 auto;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-width: 120px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
}

.brand-logo-item a {
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    position: relative;
}

.brand-logo-item img {
    height: 60px;
    width: auto;
    max-width: 180px;
    object-fit: contain;
    opacity: 0.7;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    filter: grayscale(0%);
    position: relative;
    z-index: 1;
}

.brand-logo-name {
    color: var(--dn-text);
    font-size: 0.85rem;
    font-weight: 600;
    text-align: center;
    white-space: nowrap;
}

/* Hover effects for logos - floating + glow */
.brand-logo-item:hover {
    transform: translateY(-3px);
}

.brand-logo-item:hover img {
    opacity: 1;
    transform: scale(1.08);
    filter: drop-shadow(0 8px 16px rgba(201, 169, 110, 0.3));
}

/* Soft glowing shadow behind hovered logo */
.brand-logo-item::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 0;
    height: 0;
    background: radial-gradient(circle, rgba(201, 169, 110, 0.15), transparent 70%);
    border-radius: 50%;
    opacity: 0;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    z-index: 0;
    pointer-events: none;
}

.brand-logo-item:hover::before {
    width: 200px;
    height: 200px;
    opacity: 1;
}

/* Enhanced glow for dark mode */
[data-bs-theme="dark"] .brand-logo-item:hover img {
    filter: drop-shadow(0 8px 20px rgba(201, 169, 110, 0.4));
}

[data-bs-theme="dark"] .brand-logo-item:hover::before {
    background: radial-gradient(circle, rgba(201, 169, 110, 0.2), transparent 70%);
}

/* ========================
   RESPONSIVE DESIGN
   ======================== */

/* Desktop - Large spacing */
@media (min-width: 992px) {
    .brands-slider-track {
        gap: var(--brands-gap-desktop);
    }
    .brand-logo-item img {
        height: 70px;
        max-width: 200px;
    }
    .brands-slider-wrapper::before,
    .brands-slider-wrapper::after {
        width: 180px;
    }
}

/* Tablet - Medium spacing */
@media (min-width: 768px) and (max-width: 991px) {
    .brands-slider-track {
        gap: var(--brands-gap-tablet);
    }
    .brand-logo-item img {
        height: 55px;
        max-width: 160px;
    }
    .brands-slider-container {
        padding: 2.5rem 0;
    }
    .brands-slider-wrapper::before,
    .brands-slider-wrapper::after {
        width: 120px;
    }
}

/* Mobile - Smaller spacing and logos */
@media (max-width: 767px) {
    .brands-slider-track {
        gap: var(--brands-gap-mobile);
    }
    .brand-logo-item img {
        height: 45px;
        max-width: 130px;
    }
    .brands-slider-container {
        padding: 2rem 0;
        border-radius: 20px;
    }
    .brands-slider-wrapper::before,
    .brands-slider-wrapper::after {
        width: 80px;
    }
}

/* Extra small mobile */
@media (max-width: 425px) {
    .brands-slider-track {
        gap: var(--brands-gap-small);
    }
    .brand-logo-item img {
        height: 40px;
        max-width: 110px;
    }
    .brands-slider-container {
        padding: 1.5rem 0;
        border-radius: 15px;
    }
    .brands-slider-wrapper::before,
    .brands-slider-wrapper::after {
        width: 60px;
    }
}

/* ========================
   PERFORMANCE OPTIMIZATION
   ======================== */

/* GPU acceleration for smooth animation */
.brands-slider-track {
    -webkit-transform: translateZ(0);
    transform: translateZ(0);
    -webkit-backface-visibility: hidden;
    backface-visibility: hidden;
    -webkit-perspective: 1000px;
    perspective: 1000px;
}

/* Optimize image rendering */
.brand-logo-item img {
    -webkit-backface-visibility: hidden;
    backface-visibility: hidden;
    image-rendering: -webkit-optimize-contrast;
    image-rendering: crisp-edges;
}

/* Contain layout shifts for better CLS score */
.brand-logo-item {
    contain: layout style paint;
}

/* Reduce motion for users who prefer it (Accessibility) */
@media (prefers-reduced-motion: reduce) {
    .brands-slider-track {
        animation-duration: 60s;
    }
    
    .brand-logo-item,
    .brand-logo-item img,
    .brand-logo-item::before {
        transition-duration: 0.01ms !important;
    }
    
    .brands-slider-container::before {
        animation: none;
    }
}

/* ========================
   LIGHTHOUSE OPTIMIZATIONS
   ======================== */

/* Preload hint for critical resources */
.brands-section {
    content-visibility: auto;
    contain-intrinsic-size: auto 400px;
}

/* Font display optimization */
.brands-slider-container {
    font-display: swap;
}
</style>
