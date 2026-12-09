@extends('layouts.frontend')

@section('title', seo_title('Our Services'))
@section('meta_description', seo_description('Explore our comprehensive range of IT and digital marketing services'))
@section('canonical', seo_canonical(route('services')))

@section('og_type', 'website')
@section('og_title', 'Services - ' . setting('site_name', 'DeraNexa'))

@section('content')

@php
    $servicesSettings = \App\Models\ServicesPageSettings::getInstance();
    $heroImage = $servicesSettings->getHeroImageUrl();
    $heroMobileImage = $servicesSettings->getHeroMobileImageUrl();
@endphp

{{-- Hero Section --}}
@include('components.hero', [
    'title' => $servicesSettings->page_title ?: ($servicesSettings->hero_title ?? 'Our Services'),
    'subtitle' => $servicesSettings->page_description ?: ($servicesSettings->hero_description ?? 'End-to-end solutions tailored to accelerate your growth'),
    'image' => $heroImage,
    'mobileImage' => $heroMobileImage,
])

@if(empty($servicesSettings->page_title) && empty($servicesSettings->page_description))
    {{-- Services Introduction Section (only when admin hasn't provided page title/description) --}}
    <section class="services-intro-section">
        <div class="container">
            <div class="services-intro-content">
                <h2 class="services-intro-title">
                    Comprehensive <span class="services-intro-gold">Services</span>
                </h2>
                <p class="services-intro-description">
                    DeraNexa offers a comprehensive suite of technology and digital marketing services designed to drive business transformation. 
                    Our expert team brings years of experience across industries, delivering innovative solutions that solve complex challenges and unlock new opportunities. 
                    From strategic consulting to full-scale implementation, we partner with you at every step to ensure your success. 
                    Explore our diverse service offerings and discover how we can help accelerate your digital journey.
                </p>
            </div>
        </div>
    </section>
@endif

{{-- Services Section --}}
<section class="section-padding-lg" style="background-color: var(--dn-dark);">
    <div class="container">
        <div class="row g-4" id="services-container">
            @forelse(\App\Models\Service::all() as $service)
                <div class="col-lg-4 col-md-6 service-item" style="display: none;">
                    <a href="{{ route('service.detail', $service->slug) }}" class="services-page-card">
                        {{-- Card Image --}}
                        <div class="services-page-image">
                            @if($service->card_image)
                                <img loading="lazy" src="{{ asset('storage/' . $service->card_image) }}" alt="{{ $service->title }}" loading="lazy">
                            @else
                                <div class="services-page-image-placeholder">
                                    @if($service->icon)
                                        <i class="fas {{ $service->icon }}"></i>
                                    @else
                                        <i class="fas fa-rocket"></i>
                                    @endif
                                </div>
                            @endif
                            
                            {{-- Title Overlay (visible by default) --}}
                            <div class="services-page-title-overlay">
                                <h3>{{ $service->title }}</h3>
                            </div>

                            {{-- Hover Overlay (visible on hover) --}}
                            <div class="services-page-hover-overlay">
                                <h3 class="services-page-hover-title">{{ $service->title }}</h3>
                                <p class="services-page-hover-description">
                                    {{ Str::limit(strip_tags($service->description ?? ''), 250) }}
                                </p>
                                
                                {{-- Sub-services List --}}
                                @if($service->subServices->count() > 0)
                                    <div class="services-page-sub-services">
                                        <p class="services-page-sub-label">Sub-Services:</p>
                                        <ul>
                                            @foreach($service->subServices->take(3) as $subService)
                                                <li>{{ $subService->title }}</li>
                                            @endforeach
                                            @if($service->subServices->count() > 3)
                                                <li>+{{ $service->subServices->count() - 3 }} more</li>
                                            @endif
                                        </ul>
                                    </div>
                                @endif
                                
                                <button class="services-page-read-more-btn">
                                    Learn More <i class="fas fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info" style="background-color: rgba(201, 169, 110, 0.1); border: 1px solid rgba(201, 169, 110, 0.3); color: var(--dn-text);">
                        <i class="fas fa-info-circle me-2"></i>No services available at the moment.
                    </div>
                </div>
            @endforelse
        </div>

        {{-- Show More / Show Less Buttons --}}
        @if(\App\Models\Service::count() > 3)
        <div class="text-center mt-5">
            <button id="show-more-btn" class="btn btn-gold" style="margin-right: 1rem;">
                <i class="fas fa-chevron-down me-2"></i>Show More
            </button>
            <button id="show-less-btn" class="btn btn-outline-gold" style="display: none;">
                <i class="fas fa-chevron-up me-2"></i>Show Less
            </button>
        </div>
        @endif
    </div>
</section>

<style>
    {{-- Services Introduction Section --}}
    .services-intro-section {
        padding: 60px 20px;
        background-color: var(--dn-dark);
        border-bottom: 1px solid var(--dn-border);
    }

    .services-intro-content {
        max-width: 1000px;
        margin: 0 auto;
    }

    .services-intro-title {
        font-family: 'Playfair Display', serif;
        font-size: 2.5rem;
        color: var(--dn-text);
        margin-bottom: 1.5rem;
        line-height: 1.2;
    }

    .services-intro-gold {
        color: var(--dn-gold);
    }

    .services-intro-description {
        font-size: 1.05rem;
        color: var(--dn-text);
        line-height: 1.8;
        margin-bottom: 0;
        max-width: 100%;
    }

    @media (max-width: 768px) {
        .services-intro-section {
            padding: 40px 20px;
        }

        .services-intro-title {
            font-size: 1.8rem;
        }

        .services-intro-description {
            font-size: 0.95rem;
        }
    }

    {{-- Service Cards Overlay Design --}}
    .services-page-card {
        background: var(--dn-card-bg);
        border: 1px solid var(--dn-border);
        border-radius: 0.5rem;
        transition: all 0.3s ease;
        cursor: pointer;
        text-decoration: none;
        color: inherit;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        height: 100%;
        min-height: 420px;
        position: relative;
    }

    .services-page-card:hover {
        border-color: var(--dn-gold);
        box-shadow: 0 8px 24px rgba(201, 169, 110, 0.1);
    }

    .services-page-card:hover .services-page-image img {
        transform: scale(1.05);
        filter: blur(3px);
    }

    {{-- Service Image Container --}}
    .services-page-image {
        width: 100%;
        height: 100%;
        overflow: hidden;
        background: var(--dn-border);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        flex: 1;
    }

    .services-page-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease, filter 0.3s ease;
    }

    .services-page-image-placeholder {
        font-size: 3rem;
        color: var(--dn-gold);
        opacity: 0.3;
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    {{-- Title overlay on image (visible by default) --}}
    .services-page-title-overlay {
        position: absolute;
        top: 1.5rem;
        left: 1.5rem;
        right: 1.5rem;
        text-align: left;
        z-index: 2;
        opacity: 1;
        transition: opacity 0.3s ease;
    }

    .services-page-card:hover .services-page-title-overlay {
        opacity: 0;
    }

    .services-page-title-overlay h3 {
        display: inline-block;
        font-weight: 600;
        color: white;
        margin: 0;
        font-size: 1.2rem;
        line-height: 1.2;
        padding: 0.35rem 0.75rem;
        background: rgba(0, 0, 0, 0.95);
        border-radius: 0.35rem;
        text-shadow: none;
        max-width: 100%;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    {{-- Hover overlay content (visible on hover) --}}
    .services-page-hover-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.75);
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        justify-content: space-between;
        padding: 1.5rem;
        opacity: 0;
        transition: opacity 0.3s ease;
        z-index: 3;
        text-align: left;
        overflow-y: auto;
    }

    .services-page-card:hover .services-page-hover-overlay {
        opacity: 1;
    }

    .services-page-hover-title {
        font-family: 'Playfair Display', serif;
        font-weight: 600;
        color: #C9A96E;
        margin-bottom: 0.5rem;
        font-size: 1.15rem;
        line-height: 1.3;
    }

    .services-page-hover-description {
        font-size: 0.85rem;
        color: rgba(255, 255, 255, 0.9);
        line-height: 1.4;
        margin-bottom: 0.75rem;
    }

    .services-page-sub-services {
        margin-bottom: 0.75rem;
        padding: 0.75rem;
        background: rgba(201, 169, 110, 0.2);
        border-radius: 0.35rem;
    }

    .services-page-sub-label {
        font-size: 0.75rem;
        font-weight: 600;
        color: var(--dn-gold);
        text-transform: uppercase;
        margin: 0 0 0.35rem 0;
    }

    .services-page-sub-services ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .services-page-sub-services li {
        font-size: 0.8rem;
        color: rgba(255, 255, 255, 0.85);
        margin-bottom: 0.2rem;
        padding-left: 0.5rem;
    }

    .services-page-read-more-btn {
        background: #17a2b8;
        color: white;
        border: none;
        padding: 0.6rem 1.5rem;
        border-radius: 0.35rem;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        cursor: pointer;
        margin-top: 0.75rem;
    }

    .services-page-read-more-btn:hover {
        background: #138496;
        transform: translateY(-2px);
    }

    @media (max-width: 768px) {
        .services-page-card {
            min-height: 360px;
        }
    }

    {{-- Old Service Card CSS (keeping for reference) --}}

    .service-card:hover {
        border-color: var(--dn-gold) !important;
        background: rgba(201, 169, 110, 0.08) !important;
        transform: translateY(-5px);
        box-shadow: 0 8px 24px rgba(201, 169, 110, 0.1);
        text-decoration: none;
    }

    .service-card:hover .service-image img {
        transform: scale(1.05);
    }

    .card-luxury {
        background-color: var(--dn-card-bg);
        border: 1px solid var(--dn-border);
        border-radius: 0.5rem;
        padding: 0;
        transition: all 0.3s ease;
    }

    .service-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    /* Animation for showing/hiding items */
    .service-item {
        animation: fadeIn 0.4s ease-in-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    
</style>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('services-container');
    const items = container.querySelectorAll('.service-item');
    const showMoreBtn = document.getElementById('show-more-btn');
    const showLessBtn = document.getElementById('show-less-btn');
    const itemsPerPage = 3;
    let currentlyVisible = itemsPerPage;

    // Function to update visibility
    function updateVisibility() {
        items.forEach((item, index) => {
            if (index < currentlyVisible) {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        });

        // Update button visibility
        if (currentlyVisible >= items.length) {
            showMoreBtn.style.display = 'none';
            showLessBtn.style.display = 'inline-block';
        } else {
            showMoreBtn.style.display = 'inline-block';
            showLessBtn.style.display = 'none';
        }
    }

    // Show More handler
    showMoreBtn.addEventListener('click', function() {
        currentlyVisible += itemsPerPage;
        updateVisibility();
        
        // Smooth scroll to newly visible items
        const newVisibleItem = items[itemsPerPage * Math.ceil(currentlyVisible / itemsPerPage) - itemsPerPage];
        if (newVisibleItem) {
            newVisibleItem.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    });

    // Show Less handler
    showLessBtn.addEventListener('click', function() {
        currentlyVisible = itemsPerPage;
        updateVisibility();
        
        // Smooth scroll to top of services section
        container.parentElement.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });

    // Initial visibility setup
    updateVisibility();
});
</script>
@endpush

{{-- CTA Section --}}
@include('components.cta')

@endsection
