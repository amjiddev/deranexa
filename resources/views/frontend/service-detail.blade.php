@extends('layouts.frontend')

@section('title', $service->meta_title ?? $service->title)

@push('styles')
<style>
    .service-details {
        padding: 60px 20px;
        background-color: var(--dn-dark);
    }

    .service-body {
        max-width: 1240px;
        margin: 0 auto;
    }

    .service-card-container {
        background: var(--dn-card-bg);
        border: 1px solid var(--dn-border);
        border-radius: 0.5rem;
        overflow: hidden;
        display: grid;
        grid-template-columns: minmax(380px, 1.2fr) 1fr;
        gap: 2rem;
        margin-bottom: 3rem;
        margin-top: 2rem;
        margin-left: 1rem;
        margin-right: 1rem;
        transition: all 0.3s ease;
        min-height: 460px;
    }

    .service-card-container:hover {
        border-color: var(--dn-gold);
        background: rgba(201, 169, 110, 0.04);
        box-shadow: 0 8px 24px rgba(201, 169, 110, 0.1);
    }

    .service-card-image {
        width: 100%;
        height: 450px;
        overflow: hidden;
        background: var(--dn-border);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .service-card-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .service-card-container:hover .service-card-image img {
        transform: scale(1.05);
    }

    .service-card-image-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 4rem;
        color: var(--dn-gold);
        opacity: 0.3;
    }

    .service-card-content {
        padding: 2.5rem;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
        gap: 1.5rem;
    }

    .service-card-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.8rem;
        color: var(--dn-gold);
        margin-bottom: 0.5rem;
        line-height: 1.3;
    }

    .service-card-description {
        color: var(--dn-text);
        line-height: 1.8;
        margin-bottom: 1.5rem;
        flex: 1;
    }

    .service-card-description p {
        margin-bottom: 1rem;
    }

    .service-card-description p:last-child {
        margin-bottom: 0;
    }

    .service-card-button {
        align-self: flex-start;
        background: var(--dn-gold);
        color: var(--dn-dark);
        border: none;
        padding: 14px 36px;
        border-radius: 0.75rem;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        cursor: pointer;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .service-card-button:hover {
        background: var(--dn-gold-light);
        color: var(--dn-dark);
        transform: translateY(-2px);
    }

    @media (max-width: 768px) {
        .service-card-container {
            grid-template-columns: 1fr;
            min-height: auto;
        }

        .service-card-image {
            height: 300px;
        }

        .service-card-title {
            font-size: 1.5rem;
        }

        .service-card-content {
            padding: 1.5rem;
        }
    }

    .thumbnail-section {
        margin-bottom: 2rem;
    }

    .thumbnail-section img {
        width: 100%;
        height: auto;
        max-height: 400px;
        object-fit: cover;
        border-radius: 0.5rem;
        border: 1px solid rgba(201, 169, 110, 0.3);
    }

    {{-- Service Section Intro --}}
    .service-section-intro {
        margin: 3rem 1rem 2rem 1rem;
        padding: 0;
    }

    .service-section-intro-title {
        font-family: 'Playfair Display', serif;
        font-size: 2rem;
        color: var(--dn-text);
        margin-bottom: 1rem;
        line-height: 1.2;
    }

    .service-section-gold {
        color: var(--dn-gold);
    }

    .service-section-intro-description {
        font-size: 1rem;
        color: var(--dn-text);
        line-height: 1.8;
        max-width: 800px;
        margin-bottom: 0;
    }

    {{-- Sub-Services Section --}}
    .sub-services-section {
        margin: 3rem 1rem;
        padding: 2rem;
        background: var(--dn-card-bg);
        border-radius: 0.5rem;
        border: 1px solid var(--dn-border);
    }

    .sub-services-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.8rem;
        color: var(--dn-gold);
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid var(--dn-border);
    }

    .sub-services-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 2rem;
        margin-bottom: 1rem;
    }

    .sub-service-card {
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
        min-height: 360px;
        margin: 0.5rem;
        position: relative;
    }

    .sub-service-card:hover {
        border-color: var(--dn-gold);
        box-shadow: 0 8px 24px rgba(201, 169, 110, 0.1);
    }

    .sub-service-card:hover .sub-service-image img {
        transform: scale(1.05);
        filter: blur(2px);
    }

    .sub-service-image {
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

    .sub-service-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease, filter 0.3s ease;
    }

    .sub-service-image-placeholder {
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
    .sub-service-title-overlay {
        position: absolute;
        top: 1.5rem;
        left: 1.5rem;
        right: 1.5rem;
        text-align: left;
        z-index: 2;
        opacity: 1;
        transition: opacity 0.3s ease;
    }

    .sub-service-card:hover .sub-service-title-overlay {
        opacity: 0;
    }

    .sub-service-title-overlay h3 {
        display: inline-block;
        font-weight: 600;
        color: white;
        margin: 0;
        font-size: 1.15rem;
        line-height: 1.3;
        padding: 0.35rem 0.75rem;
        background: rgba(0, 0, 0, 0.95);
        border-radius: 0.35rem;
        max-width: 100%;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    {{-- Hover overlay content --}}
    .sub-service-hover-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.7);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 1.5rem;
        opacity: 0;
        transition: opacity 0.3s ease;
        z-index: 3;
        text-align: center;
    }

    .sub-service-card:hover .sub-service-hover-overlay {
        opacity: 1;
    }

    .sub-service-hover-overlay-title {
        font-weight: 600;
        color: white;
        margin-bottom: 0.75rem;
        font-size: 1.15rem;
        line-height: 1.3;
    }

    .sub-service-hover-overlay-description {
        font-size: 0.85rem;
        color: rgba(255, 255, 255, 0.9);
        line-height: 1.5;
        margin-bottom: 1rem;
        flex-grow: 1;
    }

    .sub-service-read-more-btn {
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

    .sub-service-read-more-btn:hover {
        background: #138496;
        transform: translateY(-2px);
    }

    .sub-service-content {
        padding: 1.5rem;
        flex: 1;
        display: flex;
        flex-direction: column;
        display: none;
    }

    .sub-service-icon {
        font-size: 2rem;
        color: var(--dn-gold);
        margin-bottom: 0.75rem;
        display: block;
    }

    .sub-service-title {
        font-weight: 600;
        color: var(--dn-text);
        margin-bottom: 0.5rem;
        font-size: 1.05rem;
    }

    .sub-service-description {
        font-size: 0.9rem;
        color: var(--dn-text-muted);
        line-height: 1.5;
        flex: 1;
    }

    {{-- FAQs Section --}}
    .faq-section {
        margin: 3rem 0;
    }

    .faq-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.8rem;
        color: var(--dn-gold);
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid var(--dn-border);
    }

    .faq-items {
        max-width: 800px;
    }

    .faq-item {
        margin-bottom: 1.5rem;
        border-bottom: 1px solid var(--dn-border);
        padding-bottom: 1.5rem;
    }

    .faq-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }

    .faq-question {
        font-size: 1.05rem;
        font-weight: 600;
        color: var(--dn-gold);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: color 0.3s ease;
    }

    .faq-question:hover {
        color: var(--dn-text);
    }

    .faq-toggle {
        font-size: 0.8rem;
        transition: transform 0.3s ease;
    }

    .faq-toggle.open {
        transform: rotate(180deg);
    }

    .faq-answer {
        color: var(--dn-text-muted);
        line-height: 1.8;
        margin-top: 1rem;
        display: none;
        font-size: 0.95rem;
    }

    .faq-answer.open {
        display: block;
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

    {{-- Hero description display --}}
    .hero-description {
        color: var(--dn-text);
        line-height: 1.8;
        font-size: 1.1rem;
        text-shadow: 0 1px 5px rgba(0,0,0,0.5);
    }

    {{-- Animation for showing/hiding items --}}
    .service-card-item {
        animation: fadeIn 0.4s ease-in-out;
    }

    .subservice-item {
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
    /* Default hide extra items â€” no flash on reload */
.sub-services-grid .subservice-item:nth-child(n+5),
.sub-services-grid .service-card-item:nth-child(n+5) {
    display: none;
}
</style>
@endpush

@section('content')

{{-- Hero Section with Service Image & Description --}}
@if($service->hero_image || $service->hero_description)
    @include('components.hero', [
        'title' => $service->title,
        'subtitle' => $service->hero_description ?? $service->description,
        'image' => $service->hero_image ? asset('storage/' . $service->hero_image) : null,
        'mobileImage' => $service->hero_mobile_image ? asset('storage/' . $service->hero_mobile_image) : null,
        'hideWelcome' => true,
        'hideStats' => true,
    ])
@else
    {{-- Default Hero Section --}}
    <div style="background: linear-gradient(135deg, var(--dn-dark) 0%, var(--dn-card-bg) 100%); color: var(--dn-text); padding: 60px 20px;">
        <div style="max-width: 900px; margin: 0 auto;">
            @if($service->icon)
            <div style="font-size: 3rem; color: var(--dn-gold); margin-bottom: 1rem;">
                <i class="fas {{ $service->icon }}"></i>
            </div>
            @endif
            <h1 style="font-family: 'Playfair Display'; font-size: 2.5rem; color: var(--dn-gold); margin-bottom: 1rem;">{{ $service->title }}</h1>
        </div>
    </div>
@endif

{{-- Content --}}
<div class="service-details">
    <div class="service-body">
        {{-- Thumbnail --}}
        @if($service->thumbnail)
        <div class="thumbnail-section">
            <img loading="lazy" src="{{ asset('storage/' . $service->thumbnail) }}" alt="{{ $service->title }}" width="1200" height="600" style="width: 100%; height: auto;">
        </div>
        @endif

        {{-- Description Card --}}
        <div class="service-card-container ">
            {{-- Image Section --}}
            @if($service->card_image)
            <div class="service-card-image">
                <img loading="lazy" src="{{ asset('storage/' . $service->card_image) }}" alt="{{ $service->title }}" loading="lazy">
            </div>
            @else
            <div class="service-card-image">
                <div class="service-card-image-placeholder">
                    @if($service->icon)
                        <i class="{{ $service->icon }}"></i>
                    @else
                        <i class="fas fa-rocket"></i>
                    @endif
                </div>
            </div>
            @endif

            {{-- Content Section --}}
            <div class="service-card-content">
                <div>
                    <h2 class="service-card-title">{{ $service->title }}</h2>
                    <div class="service-card-description">
                        {!! $service->description !!}
                    </div>
                </div>
                <a href="{{ route('contact.index') }}#project-pane" class="service-card-button">
                    <i class="fas fa-arrow-right me-2"></i>Get Started
                </a>
            </div>
        </div>

        {{-- Sub-Services --}}
        @if($service->getActiveSubServices()->count() > 0)
        <div class="service-section-intro">
            <h2 class="service-section-intro-title">Explore <span class="service-section-gold">Sub-Services</span></h2>
            <p class="service-section-intro-description">
                Discover specialized solutions within {{ $service->title }}. Our sub-services are tailored to address specific aspects of your business needs, offering focused expertise and targeted results.
            </p>
        </div>
        <div class="sub-services-section">
            <h2 class="sub-services-title" style="display: none;">Sub-Services</h2>
            <div class="sub-services-grid" id="subservices-container">
                @foreach($service->getActiveSubServices() as $subService)
                <a href="{{ route('sub-service.detail', [$service->slug, $subService->slug]) }}" class="sub-service-card subservice-item">
                    {{-- Card Image --}}
                    <div class="sub-service-image">
                        @if($subService->card_image)
                            <img loading="lazy" src="{{ asset('storage/' . $subService->card_image) }}" alt="{{ $subService->title }}" loading="lazy">
                        @else
                            <div class="sub-service-image-placeholder">
                                @if($subService->icon)
                                    <i class="fas {{ $subService->icon }}"></i>
                                @else
                                    <i class="fas fa-cube"></i>
                                @endif
                            </div>
                        @endif
                        
                        {{-- Title Overlay (visible by default) --}}
                        <div class="sub-service-title-overlay">
                            <h3>{{ $subService->title }}</h3>
                        </div>

                        {{-- Hover Overlay (visible on hover) --}}
                        <div class="sub-service-hover-overlay">
                            <h3 class="sub-service-hover-overlay-title">{{ $subService->title }}</h3>
                            <p class="sub-service-hover-overlay-description">
                                {{ Str::limit(strip_tags($subService->description), 250) }}
                            </p>
                            <button class="sub-service-read-more-btn">
                                Read More <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>

            {{-- Show More / Show Less Buttons for Sub-Services --}}
            @if($service->getActiveSubServices()->count() > 4)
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
            $otherServices = \App\Models\Service::where('id', '!=', $service->id)
                ->where('status', 'active')
                ->orderBy('order')
                ->get();
        @endphp

        @if($otherServices && $otherServices->count() > 0)
        <div class="service-section-intro">
            <h2 class="service-section-intro-title">Explore Other <span class="service-section-gold">Services</span></h2>
            <p class="service-section-intro-description">
                Expand your capabilities with our comprehensive suite of services. Each offering is designed to complement and enhance your current solution with innovative features and advanced functionality.
            </p>
        </div>
        <div class="sub-services-section">
            <h2 class="sub-services-title" style="display: none;">Other Services</h2>
            <div class="sub-services-grid" id="services-container">
                @foreach($otherServices as $otherService)
                <a href="{{ route('service.detail', $otherService->slug) }}" class="sub-service-card service-card-item">
                    {{-- Card Image Section --}}
                    <div class="sub-service-image">
                        @if($otherService->card_image)
                            <img loading="lazy" src="{{ asset('storage/' . $otherService->card_image) }}" alt="{{ $otherService->title }}" loading="lazy">
                        @else
                            <div class="sub-service-image-placeholder">
                                @if($otherService->icon)
                                    <i class="{{ $otherService->icon }}"></i>
                                @else
                                    <i class="fas fa-rocket"></i>
                                @endif
                            </div>
                        @endif
                        
                        {{-- Title Overlay (visible by default) --}}
                        <div class="sub-service-title-overlay">
                            <h3>{{ $otherService->title }}</h3>
                        </div>

                        {{-- Hover Overlay (visible on hover) --}}
                        <div class="sub-service-hover-overlay">
                            <h3 class="sub-service-hover-overlay-title">{{ $otherService->title }}</h3>
                            <p class="sub-service-hover-overlay-description">
                                {{ Str::limit(strip_tags($otherService->description), 250) }}
                            </p>
                            <button class="sub-service-read-more-btn">
                                Read More <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>

            {{-- Show More / Show Less Buttons for Services --}}
            @if($otherServices->count() > 4)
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

        {{-- FAQs --}}
        @if($service->hasFaqs())
        <div class="faq-section">
            <h2 class="faq-title">Frequently Asked Questions</h2>
            <div class="faq-items">
                @foreach($service->getFaqs() as $faq)
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <span>{{ $faq['question'] ?? '' }}</span>
                        <span class="faq-toggle">â–¼</span>
                    </div>
                    <div class="faq-answer">
                        {{ $faq['answer'] ?? '' }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

    </div>
</div>

{{-- Newsletter Section --}}
@endsection

@push('scripts')
<script>
function toggleFaq(element) {
    const answer = element.nextElementSibling;
    const toggle = element.querySelector('.faq-toggle');
    
    answer.classList.toggle('open');
    toggle.classList.toggle('open');
}

// Pagination for Sub-Services
document.addEventListener('DOMContentLoaded', function() {
    const subservicesContainer = document.getElementById('subservices-container');
    if (subservicesContainer) {
        const subserviceItems = subservicesContainer.querySelectorAll('.subservice-item');
        const subservicesShowMoreBtn = document.getElementById('subservices-show-more-btn');
        const subservicesShowLessBtn = document.getElementById('subservices-show-less-btn');
        const itemsPerPage = 4;
        let subservicesCurrentlyVisible = itemsPerPage;

        function updateSubservicesVisibility() {
            subserviceItems.forEach((item, index) => {
                if (index < subservicesCurrentlyVisible) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });

            if (subservicesCurrentlyVisible >= subserviceItems.length) {
                subservicesShowMoreBtn.style.display = 'none';
                subservicesShowLessBtn.style.display = 'inline-block';
            } else {
                subservicesShowMoreBtn.style.display = 'inline-block';
                subservicesShowLessBtn.style.display = 'none';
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
});

// Pagination for Other Services
document.addEventListener('DOMContentLoaded', function() {
    const servicesContainer = document.getElementById('services-container');
    if (servicesContainer) {
        const serviceItems = servicesContainer.querySelectorAll('.service-card-item');
        const servicesShowMoreBtn = document.getElementById('services-show-more-btn');
        const servicesShowLessBtn = document.getElementById('services-show-less-btn');
        const itemsPerPage = 4;
        let servicesCurrentlyVisible = itemsPerPage;

        function updateServicesVisibility() {
            serviceItems.forEach((item, index) => {
                if (index < servicesCurrentlyVisible) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });

            if (servicesCurrentlyVisible >= serviceItems.length) {
                servicesShowMoreBtn.style.display = 'none';
                servicesShowLessBtn.style.display = 'inline-block';
            } else {
                servicesShowMoreBtn.style.display = 'inline-block';
                servicesShowLessBtn.style.display = 'none';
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
                servicesContainer.parentElement.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        }

        updateServicesVisibility();
    }
});
</script>
@endpush
