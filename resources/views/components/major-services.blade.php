{{-- Major Services Component --}}
@php
    $settings = $settings ?? $landingSettings ?? \App\Models\LandingPageSettings::getInstance();
    $services = $services ?? $settings->getServices();
    if ($services->count() === 0) {
        $services = \App\Models\Service::where('status', 'active')->limit(3)->get();
    }
    $featuredService = $services->first();
    $servicesTitle = $settings->services_section_title ?: 'Our Premium Services';
    $servicesDescription = $settings->services_section_description ?: 'End-to-end solutions tailored to accelerate your growth';
@endphp

<section class="section-padding-lg" style="background: linear-gradient(135deg, rgba(201, 169, 110, 0.05) 0%, rgba(201, 169, 110, 0.02) 100%); background-color: var(--dn-dark);">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">{{ $servicesTitle }}</h2>
            <p class="section-subtitle">{{ $servicesDescription }}</p>
        </div>

        @if($featuredService)
            <div class="landing-featured-service">
                <div class="row g-0 w-100">
                    {{-- Image Column --}}
                    <div class="col-lg-5">
                        <div class="landing-featured-service-image">
                            @if($featuredService->hero_image)
                                <img loading="lazy" src="{{ asset('storage/' . $featuredService->hero_image) }}" alt="{{ $featuredService->title }}">
                            @elseif($featuredService->card_image)
                                <img loading="lazy" src="{{ asset('storage/' . $featuredService->card_image) }}" alt="{{ $featuredService->title }}">
                            @else
                                <div class="landing-featured-service-placeholder">
                                    <i class="fas {{ $featuredService->icon ?: 'fa-rocket' }}"></i>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Content Column --}}
                    <div class="col-lg-7">
                        <div class="landing-featured-service-content">
                            <h3>{{ $featuredService->title }}</h3>
                            <p>{{ Str::limit(strip_tags($featuredService->description ?? ''), 220) }}</p>
                                    {{-- View All Services Button --}}
            <div  style="margin-top: 3rem;">
                <a href="{{ route('services') }}" class="btn btn-gold" style="padding: 0.75rem 2.5rem; font-size: 1rem; border-radius: 6px;">
                    <i class="fas fa-arrow-right me-2"></i>View Service detail
                </a>
            </div>
        </div>
                    </div>
                </div>
            </div>


        @else
            <div class="alert alert-info" style="background-color: rgba(201, 169, 110, 0.1); border: 1px solid rgba(201, 169, 110, 0.3); color: var(--dn-text);">
                <i class="fas fa-info-circle me-2"></i>No services available at the moment.
            </div>
        @endif
    </div>
</section>

<style>
    .landing-featured-service {
        width: 100%;
        display: block;
        color: inherit;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .landing-featured-service:focus-visible {
        outline: 3px solid var(--dn-gold);
        outline-offset: 4px;
    }

    .landing-featured-service .row {
        align-items: stretch;
    }

    .landing-featured-service-image {
        width: 100%;
        height: 350px;
        overflow: hidden;
        background: var(--dn-border);
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px 0 0 8px;
    }

    .landing-featured-service-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease, filter 0.3s ease;
    }

    .landing-featured-service-placeholder {
        font-size: 4rem;
        color: var(--dn-gold);
        opacity: 0.3;
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .landing-featured-service-content {
        width: 100%;
        padding: 3rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
        gap: 1.5rem;
        height: 350px;
        background: transparent;
        border-radius: 0 8px 8px 0;
    }

    .landing-featured-service-content h3 {
        font-family: 'Playfair Display', serif;
        font-weight: 700;
        color: var(--dn-gold);
        margin: 0;
        font-size: 2.2rem;
        line-height: 1.3;
    }

    .landing-featured-service-content p {
        color: var(--dn-text);
        font-size: 1rem;
        line-height: 1.8;
        margin: 0;
    }

    @media (hover: hover) {
        .landing-featured-service:hover .landing-featured-service-image img {
            transform: scale(1.05);
        }
    }

    @media (max-width: 992px) {
        .landing-featured-service-image {
            height: 300px;
        }

        .landing-featured-service-content {
            height: 300px;
            padding: 2.5rem;
        }

        .landing-featured-service-content h3 {
            font-size: 1.8rem;
        }
    }

    @media (max-width: 768px) {
        .landing-featured-service .row {
            flex-direction: column;
        }

        .landing-featured-service-image {
            height: 280px;
            border-radius: 8px 8px 0 0;
        }

        .landing-featured-service-content {
            height: auto;
            padding: 2rem;
            border-radius: 0 0 8px 8px;
            background: linear-gradient(135deg, rgba(201, 169, 110, 0.08) 0%, rgba(201, 169, 110, 0.04) 100%);
        }

        .landing-featured-service-content h3 {
            font-size: 1.5rem;
        }

        .landing-featured-service-content p {
            font-size: 0.95rem;
        }
    }

    /* Button Container Styling */
    .landing-featured-service-btn-container {
        margin-top: 2.5rem;
        text-align: center;
    }
</style>
