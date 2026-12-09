@extends('layouts.frontend')

@section('title', $subService->title)

@push('styles')
<style>
    .sub-service-details {
        padding: 60px 20px;
        background-color: var(--dn-dark);
    }

    .sub-service-body {
        max-width: 900px;
        margin: 0 auto;
    }

    .sub-service-card-container {
        background: var(--dn-card-bg);
        border: 1px solid var(--dn-border);
        border-radius: 0.5rem;
        overflow: hidden;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
        margin-bottom: 3rem;
        margin-top: 2rem;
        margin-left: 1rem;
        margin-right: 1rem;
        transition: all 0.3s ease;
        min-height: 450px;
    }

    .sub-service-card-container:hover {
        border-color: var(--dn-gold);
        background: rgba(201, 169, 110, 0.04);
        box-shadow: 0 8px 24px rgba(201, 169, 110, 0.1);
    }

    .sub-service-card-image {
        width: 100%;
        height: 450px;
        overflow: hidden;
        background: var(--dn-border);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .sub-service-card-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .sub-service-card-container:hover .sub-service-card-image img {
        transform: scale(1.05);
    }

    .sub-service-card-image-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3.5rem;
        color: var(--dn-gold);
        opacity: 0.3;
    }

    .sub-service-card-content {
        padding: 2.5rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .sub-service-card-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.6rem;
        color: var(--dn-gold);
        margin-bottom: 1rem;
        line-height: 1.3;
    }

    .sub-service-card-description {
        color: var(--dn-text);
        line-height: 1.8;
        margin-bottom: 1.5rem;
        flex: 1;
    }

    .sub-service-card-description p {
        margin-bottom: 1rem;
    }

    .sub-service-card-description p:last-child {
        margin-bottom: 0;
    }

    .sub-service-card-button {
        align-self: flex-start;
        background: var(--dn-gold);
        color: var(--dn-dark);
        border: none;
        padding: 12px 32px;
        border-radius: 0.5rem;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-block;
        cursor: pointer;
    }

    .sub-service-card-button:hover {
        background: var(--dn-gold-light);
        transform: translateY(-2px);
    }

    @media (max-width: 768px) {
        .sub-service-card-container {
            grid-template-columns: 1fr;
            min-height: auto;
        }

        .sub-service-card-image {
            height: 300px;
        }

        .sub-service-card-title {
            font-size: 1.5rem;
        }

        .sub-service-card-content {
            padding: 1.5rem;
        }
    }

    {{-- Breadcrumb --}}
    .breadcrumb-section {
        padding: 20px;
        background: var(--dn-card-bg);
        border-bottom: 1px solid var(--dn-border);
    }

    .breadcrumb-section a {
        color: var(--dn-gold);
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .breadcrumb-section a:hover {
        color: var(--dn-text);
    }

    .breadcrumb-section span {
        color: var(--dn-text-muted);
        margin: 0 0.5rem;
    }

    {{-- Related Sub-Services --}}
    .related-section {
        margin: 3rem 1rem;
        padding: 2rem;
        background: var(--dn-card-bg);
        border-radius: 0.5rem;
        border: 1px solid var(--dn-border);
    }

    .related-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.8rem;
        color: var(--dn-gold);
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid var(--dn-border);
    }

    .related-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 2rem;
        margin-bottom: 1rem;
    }

    {{-- Row layout for Other Services --}}
    .other-services-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 2rem;
        margin-bottom: 1rem;
    }

    @media (max-width: 1024px) {
        .related-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
        }

        .other-services-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
        }
    }

    @media (max-width: 768px) {
        .related-grid {
            grid-template-columns: repeat(1, 1fr);
            gap: 1.5rem;
        }

        .other-services-grid {
            grid-template-columns: repeat(1, 1fr);
            gap: 1.5rem;
        }
    }

    .related-card {
        background: var(--dn-card-bg);
        border: 1px solid var(--dn-border);
        border-radius: 0.5rem;
        transition: all 0.3s ease;
        cursor: pointer;
        text-decoration: none;
        color: inherit;
        display: block;
        overflow: hidden;
        height: 100%;
        min-height: 420px;
        position: relative;
    }

    .related-card:hover {
        border-color: var(--dn-gold);
        box-shadow: 0 8px 24px rgba(201, 169, 110, 0.1);
    }

    .related-card:hover .related-image img {
        transform: scale(1.05);
        filter: blur(3px);
    }

    .related-image {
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

    .related-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease, filter 0.3s ease;
    }

    .related-image-placeholder {
        font-size: 2.5rem;
        color: var(--dn-gold);
        opacity: 0.3;
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    {{-- Title overlay on image --}}
    .related-title-overlay {
        position: absolute;
        top: 1.5rem;
        left: 1.5rem;
        right: 1.5rem;
        text-align: left;
        z-index: 2;
        opacity: 1;
        transition: opacity 0.3s ease;
    }

    .related-card:hover .related-title-overlay {
        opacity: 0;
    }

    .related-title-overlay h3 {
        font-weight: 600;
        color: white;
        margin: 0;
        font-size: 1.15rem;
        line-height: 1.3;
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.6);
    }

    {{-- Hover overlay content --}}
    .related-hover-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.75);
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        justify-content: flex-end;
        padding: 1.5rem;
        opacity: 0;
        transition: opacity 0.3s ease;
        z-index: 3;
        text-align: left;
    }

    .related-card:hover .related-hover-overlay {
        opacity: 1;
    }

    .related-hover-overlay-title {
        font-family: 'Playfair Display', serif;
        font-weight: 600;
        color: #C9A96E;
        margin-bottom: 0.75rem;
        font-size: 1.15rem;
        line-height: 1.3;
    }

    .related-hover-overlay-description {
        font-size: 0.85rem;
        color: rgba(255, 255, 255, 0.9);
        line-height: 1.5;
        margin-bottom: 1rem;
        flex-grow: 1;
    }

    .related-read-more-btn {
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
    }

    .related-read-more-btn:hover {
        background: #138496;
        transform: translateY(-2px);
    }

    .related-content {
        padding: 1.5rem;
        flex: 1;
        display: flex;
        flex-direction: column;
        display: none;
    }

    .related-icon {
        font-size: 2rem;
        color: var(--dn-gold);
        margin-bottom: 0.75rem;
        display: block;
    }

    .related-name {
        font-weight: 600;
        color: var(--dn-text);
        margin-bottom: 0.5rem;
        font-size: 1.05rem;
    }

    .related-description {
        color: var(--dn-text-muted);
        font-size: 0.9rem;
        line-height: 1.5;
        flex: 1;
    }

    {{-- Related Services Intro Section --}}
    .related-services-intro {
        margin: 3rem 1rem 2rem 1rem;
        padding: 0;
    }

    .related-services-title {
        font-family: 'Playfair Display', serif;
        font-size: 2rem;
        color: var(--dn-text);
        margin-bottom: 1rem;
        line-height: 1.2;
    }

    .related-services-gold {
        color: var(--dn-gold);
    }

    .related-services-description {
        font-size: 1rem;
        color: var(--dn-text);
        line-height: 1.8;
        max-width: 800px;
        margin-bottom: 0;
    }

    {{-- Animation for showing/hiding items --}}
    .service-item,
    .service-card-item {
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

    {{-- CTA Section --}}
    .cta-section {
        background: var(--dn-gold);
        color: var(--dn-dark);
        padding: 60px 20px;
        text-align: center;
        margin-top: 3rem;
        border-radius: 0.5rem;
    }

    .cta-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.8rem;
        margin-bottom: 1rem;
        color: var(--dn-dark);
    }

    .cta-description {
        margin-bottom: 2rem;
        color: rgba(10, 10, 10, 0.8);
    }

    .cta-button {
        background: var(--dn-dark);
        color: var(--dn-gold);
        border: none;
        padding: 12px 40px;
        border-radius: 0.5rem;
        text-decoration: none;
        font-weight: 600;
        display: inline-block;
        transition: all 0.3s ease;
    }

    .cta-button:hover {
        background: rgba(10, 10, 10, 0.9);
        color: var(--dn-gold-light);
    }
</style>
@endpush

@section('content')

{{-- Hero Section with Sub-Service Image & Description --}}
@if($subService->hero_image || $subService->hero_description)
    @include('components.hero', [
        'title' => $subService->title,
        'subtitle' => $subService->hero_description ?? $subService->description,
        'image' => $subService->hero_image ? asset('storage/' . $subService->hero_image) : null,
        'mobileImage' => $subService->hero_mobile_image ? asset('storage/' . $subService->hero_mobile_image) : null,
        'hideWelcome' => true,
        'hideStats' => true,
    ])
@else
    {{-- Default Hero Section --}}
    <div style="background: linear-gradient(135deg, var(--dn-dark) 0%, var(--dn-card-bg) 100%); color: var(--dn-text); padding: 60px 20px;">
        <div style="max-width: 900px; margin: 0 auto;">
            @if($subService->icon)
            <div style="font-size: 3rem; color: var(--dn-gold); margin-bottom: 1rem;">
                <i class="fas {{ $subService->icon }}"></i>
            </div>
            @endif
            <div style="font-size: 0.95rem; color: var(--dn-text-muted); margin-bottom: 1.5rem;">
                <a href="{{ route('service.detail', $subService->service->slug) }}" style="color: var(--dn-gold); text-decoration: none;">
                    ← Back to {{ $subService->service->title }}
                </a>
            </div>
            <h1 style="font-family: 'Playfair Display'; font-size: 2.5rem; color: var(--dn-gold);">{{ $subService->title }}</h1>
        </div>
    </div>
@endif

{{-- Breadcrumb --}}
<div class="breadcrumb-section">
    <div class="container" style="font-size: 0.9rem;">
        <a href="{{ route('home') }}">Home</a>
        <span>/</span>
        <a href="{{ route('services') }}">Services</a>
        <span>/</span>
        <a href="{{ route('service.detail', $subService->service->slug) }}">{{ $subService->service->title }}</a>
        <span>/</span>
        <span style="color: #C9A96E;">{{ $subService->title }}</span>
    </div>
</div>

{{-- Content --}}
<div class="sub-service-details">
    <div class="sub-service-body ">
        {{-- Description Card --}}
        <div class="sub-service-card-container">
            {{-- Image Section --}}
            @if($subService->card_image)
            <div class="sub-service-card-image">
                <img loading="lazy" src="{{ asset('storage/' . $subService->card_image) }}" alt="{{ $subService->title }}" loading="lazy">
            </div>
            @else
            <div class="sub-service-card-image">
                <div class="sub-service-card-image-placeholder">
                    @if($subService->icon)
                        <i class="{{ $subService->icon }}"></i>
                    @else
                        <i class="fas fa-cube"></i>
                    @endif
                </div>
            </div>
            @endif

            {{-- Content Section --}}
            <div class="sub-service-card-content">
                <div>
                    <h2 class="sub-service-card-title">{{ $subService->title }}</h2>
                    <div class="sub-service-card-description">
                        {!! $subService->description !!}
                    </div>
                </div>
                <a href="{{ route('contact.index') }}#project-pane" class="sub-service-card-button">
                    <i class="fas fa-arrow-right me-2"></i>Get Started
                </a>
            </div>
        </div>

    {{-- Related Sub-Services --}}
        @php
            $relatedSubServices = $subService->service
                ->getActiveSubServices()
                ->where('id', '!=', $subService->id);
        @endphp

        @if($relatedSubServices->count() > 0)
        <div class="related-services-intro">
            <h2 class="related-services-title">Explore More <span class="related-services-gold">Sub-Services</span></h2>
            <p class="related-services-description">
                Discover additional specialized services within {{ $subService->service->title }}. Each sub-service is designed to address specific business needs and complement your current solution with enhanced capabilities and expertise.
            </p>
        </div>
        <div class="related-section">
            <h2 class="related-title" style="display: none;">Other Sub-Services in {{ $subService->service->title }}</h2>
            <div class="related-grid" id="subservices-container">
                @foreach($relatedSubServices as $related)
                <a href="{{ route('sub-service.detail', [$subService->service->slug, $related->slug]) }}" class="related-card service-item" style="display: none;">
                    {{-- Card Image --}}
                    <div class="related-image">
                        @if($related->card_image)
                            <img loading="lazy" src="{{ asset('storage/' . $related->card_image) }}" alt="{{ $related->title }}" loading="lazy">
                        @else
                            <div class="related-image-placeholder">
                                @if($related->icon)
                                    <i class="fas {{ $related->icon }}"></i>
                                @else
                                    <i class="fas fa-cube"></i>
                                @endif
                            </div>
                        @endif
                        
                        {{-- Title Overlay (visible by default) --}}
                        <div class="related-title-overlay">
                            <h3>{{ $related->title }}</h3>
                        </div>

                        {{-- Hover Overlay (visible on hover) --}}
                        <div class="related-hover-overlay">
                            <h3 class="related-hover-overlay-title">{{ $related->title }}</h3>
                            <p class="related-hover-overlay-description">
                                {{ Str::limit(strip_tags($related->description), 250) }}
                            </p>
                            <button class="related-read-more-btn">
                                Read More <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>

            {{-- Show More / Show Less Buttons for Sub-Services --}}
            @if($relatedSubServices->count() > 3)
            <div class="text-center mt-4">
                <button id="subservices-show-more-btn" class="btn btn-gold" style="margin-right: 1rem;">
                    <i class="fas fa-chevron-down me-2"></i>Show More
                </button>
                <button id="subservices-show-less-btn" class="btn btn-outline-gold" style="display: none;">
                    <i class="fas fa-chevron-up me-2"></i>Show Less
                </button>
            </div>
            @endif
        </div>
        @endif

        {{-- Other Services Section --}}
        @php
            $otherServices = \App\Models\Service::where('id', '!=', $subService->service->id)
                ->where('status', 'active')
                ->orderBy('order')
                ->get();
        @endphp

        @if($otherServices && $otherServices->count() > 0)
        <div class="related-services-intro">
            <h2 class="related-services-title">Explore Other <span class="related-services-gold">Services</span></h2>
            <p class="related-services-description">
                Expand your capabilities with our comprehensive suite of services. Whether you're looking to enhance existing systems or launch new initiatives, our diverse service offerings are designed to meet your unique business requirements.
            </p>
        </div>
        <div class="related-section">
            <h2 class="related-title" style="display: none;">Other Services</h2>
            <div class="other-services-grid" id="services-container">
                @foreach($otherServices as $service)
                <a href="{{ route('service.detail', $service->slug) }}" class="related-card service-card-item" style="display: none;">
                    {{-- Card Image --}}
                    <div class="related-image">
                        @if($service->card_image)
                            <img loading="lazy" src="{{ asset('storage/' . $service->card_image) }}" alt="{{ $service->title }}" loading="lazy">
                        @else
                            <div class="related-image-placeholder">
                                @if($service->icon)
                                    <i class="fas {{ $service->icon }}"></i>
                                @else
                                    <i class="fas fa-rocket"></i>
                                @endif
                            </div>
                        @endif
                        
                        {{-- Title Overlay (visible by default) --}}
                        <div class="related-title-overlay">
                            <h3>{{ $service->title }}</h3>
                        </div>

                        {{-- Hover Overlay (visible on hover) --}}
                        <div class="related-hover-overlay">
                            <h3 class="related-hover-overlay-title">{{ $service->title }}</h3>
                            <p class="related-hover-overlay-description">
                                {{ Str::limit(strip_tags($service->description), 250) }}
                            </p>
                            <button class="related-read-more-btn">
                                Read More <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>

            {{-- Show More / Show Less Buttons for Services --}}
            @if($otherServices->count() > 3)
            <div class="text-center mt-4">
                <button id="services-show-more-btn" class="btn btn-gold" style="margin-right: 1rem;">
                    <i class="fas fa-chevron-down me-2"></i>Show More
                </button>
                <button id="services-show-less-btn" class="btn btn-outline-gold" style="display: none;">
                    <i class="fas fa-chevron-up me-2"></i>Show Less
                </button>
            </div>
            @endif
        </div>
        @endif

        {{-- CTA --}}
        <div class="cta-section">
            <h2 class="cta-title">Ready to Get Started?</h2>
            <p class="cta-description">Let's discuss how {{ $subService->title }} can benefit your business.</p>
            <a href="{{ route('contact.index') }}" class="cta-button">Contact Us Today</a>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Pagination for Related Sub-Services
    const subservicesContainer = document.getElementById('subservices-container');
    if (subservicesContainer) {
        const subserviceItems = subservicesContainer.querySelectorAll('.service-item');
        const subservicesShowMoreBtn = document.getElementById('subservices-show-more-btn');
        const subservicesShowLessBtn = document.getElementById('subservices-show-less-btn');
        const itemsPerPage = 3;
        let subservicesCurrentlyVisible = itemsPerPage;

        function updateSubservicesVisibility() {
            subserviceItems.forEach((item, index) => {
                if (index < subservicesCurrentlyVisible) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });

            if (subservicesCurrentlyVisible >= subserviceItems.length) {
                if (subservicesShowMoreBtn) subservicesShowMoreBtn.style.display = 'none';
                if (subservicesShowLessBtn) subservicesShowLessBtn.style.display = 'inline-block';
            } else {
                if (subservicesShowMoreBtn) subservicesShowMoreBtn.style.display = 'inline-block';
                if (subservicesShowLessBtn) subservicesShowLessBtn.style.display = 'none';
            }
        }

        if (subservicesShowMoreBtn) {
            subservicesShowMoreBtn.addEventListener('click', function() {
                subservicesCurrentlyVisible += itemsPerPage;
                updateSubservicesVisibility();
            });
        }

        if (subservicesShowLessBtn) {
            subservicesShowLessBtn.addEventListener('click', function() {
                subservicesCurrentlyVisible = itemsPerPage;
                updateSubservicesVisibility();
                subservicesContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        }

        updateSubservicesVisibility();
    }

    // Pagination for Other Services
    const servicesContainer = document.getElementById('services-container');
    if (servicesContainer) {
        const serviceItems = servicesContainer.querySelectorAll('.service-card-item');
        const servicesShowMoreBtn = document.getElementById('services-show-more-btn');
        const servicesShowLessBtn = document.getElementById('services-show-less-btn');
        const itemsPerPage = 3;
        let servicesCurrentlyVisible = itemsPerPage;

        function updateServicesVisibility() {
            serviceItems.forEach((item, index) => {
                if (index < servicesCurrentlyVisible) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });

            if (servicesCurrentlyVisible >= serviceItems.length) {
                if (servicesShowMoreBtn) servicesShowMoreBtn.style.display = 'none';
                if (servicesShowLessBtn) servicesShowLessBtn.style.display = 'inline-block';
            } else {
                if (servicesShowMoreBtn) servicesShowMoreBtn.style.display = 'inline-block';
                if (servicesShowLessBtn) servicesShowLessBtn.style.display = 'none';
            }
        }

        if (servicesShowMoreBtn) {
            servicesShowMoreBtn.addEventListener('click', function() {
                servicesCurrentlyVisible += itemsPerPage;
                updateServicesVisibility();
            });
        }

        if (servicesShowLessBtn) {
            servicesShowLessBtn.addEventListener('click', function() {
                servicesCurrentlyVisible = itemsPerPage;
                updateServicesVisibility();
                servicesContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        }

        updateServicesVisibility();
    }
});
</script>
@endpush

{{-- Newsletter Section --}}
@endsection
