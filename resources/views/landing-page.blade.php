@extends('layouts.app')

@section('title', $settings->hero_title)

@push('styles')
<style>
    .hero-section {
        background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%);
        color: #e8dcc8;
        padding: 80px 20px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    @if($hero['image'])
    .hero-section {
        background-image: url('{{ asset("storage/" . $hero["image"]) }}');
        background-size: cover;
        background-position: center;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(10, 10, 10, 0.7);
        z-index: 1;
    }

    .hero-section > * {
        position: relative;
        z-index: 2;
    }
    @endif

    .hero-title {
        font-family: 'Playfair Display', serif;
        font-size: 3.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
        color: #C9A96E;
        line-height: 1.2;
    }

    .hero-description {
        font-size: 1.25rem;
        margin-bottom: 2rem;
        max-width: 800px;
        margin-left: auto;
        margin-right: auto;
        color: #e8dcc8;
        opacity: 0.9;
    }

    .hero-cta-group {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
    }

    .section {
        padding: 80px 20px;
    }

    .section-title {
        font-family: 'Playfair Display', serif;
        font-size: 2.5rem;
        font-weight: 700;
        color: #C9A96E;
        text-align: center;
        margin-bottom: 1rem;
    }

    .section-description {
        text-align: center;
        color: #e8dcc8;
        max-width: 600px;
        margin: 0 auto 3rem;
        font-size: 1.1rem;
    }

    .kpi-grid, .service-grid, .portfolio-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
        margin-top: 3rem;
    }

    .kpi-card, .service-card, .portfolio-card {
        background: transparent;
        border: none;
        border-radius: 0;
        padding: 2rem 1rem;
        text-align: center;
        transition: all 0.3s ease;
    }

    .kpi-card:hover, .service-card:hover, .portfolio-card:hover {
        border-color: transparent;
        background: transparent;
        transform: none;
        box-shadow: none;
    }

    .kpi-value {
        font-family: 'Playfair Display', serif;
        font-size: 2.5rem;
        font-weight: 700;
        color: #C9A96E;
        margin-bottom: 0.5rem;
    }

    .kpi-title {
        font-size: 1rem;
        color: #e8dcc8;
        text-transform: uppercase;
        letter-spacing: 0.1em;
    }

    .service-icon {
        font-size: 3rem;
        color: #C9A96E;
        margin-bottom: 1rem;
    }

    .service-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: #e8dcc8;
        margin-bottom: 0.75rem;
    }

    .service-description {
        font-size: 0.95rem;
        color: #b8a898;
        line-height: 1.6;
    }

    .portfolio-image {
        width: 100%;
        height: 250px;
        object-fit: cover;
        border-radius: 0.5rem;
        margin-bottom: 1rem;
    }

    .portfolio-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #e8dcc8;
        margin-bottom: 0.5rem;
    }

    .portfolio-category {
        font-size: 0.85rem;
        color: #C9A96E;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .testimonials-section {
        background: rgba(201, 169, 110, 0.08);
        border: 1px solid rgba(201, 169, 110, 0.3);
        padding: 80px 20px;
    }

    .testimonial-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        margin-top: 3rem;
    }

    .testimonial-card {
        background: rgba(0, 0, 0, 0.5);
        border: 1px solid rgba(201, 169, 110, 0.2);
        padding: 2rem;
        border-radius: 0.5rem;
    }

    .testimonial-text {
        font-size: 1rem;
        color: #e8dcc8;
        margin-bottom: 1.5rem;
        line-height: 1.8;
        font-style: italic;
    }

    .testimonial-author {
        font-weight: 600;
        color: #C9A96E;
        font-size: 0.95rem;
    }

    .testimonial-company {
        font-size: 0.85rem;
        color: #b8a898;
        margin-top: 0.25rem;
    }

    .rating-stars {
        color: #fbbf24;
        font-size: 0.9rem;
        margin-bottom: 1rem;
    }

    .brands-section {
        background: rgba(201, 169, 110, 0.04);
        padding: 80px 20px;
    }

    .brands-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 2rem;
        margin-top: 3rem;
        align-items: center;
    }

    .brand-logo {
        height: 100px;
        display: flex;
        align-items: center;
        justify-content: center;
        filter: brightness(0.8) grayscale(0.5);
        transition: all 0.3s ease;
    }

    .brand-logo:hover {
        filter: brightness(1) grayscale(0);
    }

    .brand-logo img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }

    .faq-section {
        padding: 80px 20px;
    }

    .faq-grid {
        max-width: 800px;
        margin: 3rem auto 0;
    }

    .faq-item {
        margin-bottom: 1.5rem;
        border-bottom: 1px solid rgba(201, 169, 110, 0.2);
        padding-bottom: 1.5rem;
    }

    .faq-question {
        font-size: 1.1rem;
        font-weight: 600;
        color: #C9A96E;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: all 0.3s ease;
    }

    .faq-question:hover {
        color: #e8dcc8;
    }

    .faq-toggle {
        font-size: 0.8rem;
        transition: transform 0.3s ease;
    }

    .faq-toggle.open {
        transform: rotate(180deg);
    }

    .faq-answer {
        color: #b8a898;
        line-height: 1.8;
        margin-top: 1rem;
        display: none;
        font-size: 0.95rem;
    }

    .faq-answer.open {
        display: block;
    }

    .cta-section {
        background: linear-gradient(135deg, #C9A96E 0%, #a78b5e 100%);
        color: #0a0a0a;
        padding: 80px 20px;
        text-align: center;
    }

    .cta-title {
        font-family: 'Playfair Display', serif;
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
        color: #0a0a0a;
    }

    .cta-description {
        font-size: 1.1rem;
        margin-bottom: 2rem;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
        color: rgba(10, 10, 10, 0.8);
    }

    .btn-cta {
        background: #0a0a0a;
        color: #C9A96E;
        border: 2px solid #0a0a0a;
        padding: 12px 40px;
        font-size: 1rem;
        font-weight: 600;
        border-radius: 0.5rem;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s ease;
    }

    .btn-cta:hover {
        background: transparent;
        color: #0a0a0a;
        border-color: #0a0a0a;
    }

    .btn-primary-cta {
        background: #C9A96E;
        color: #0a0a0a;
        border: 2px solid #C9A96E;
    }

    .btn-primary-cta:hover {
        background: #b8955e;
        border-color: #b8955e;
    }

    .btn-secondary-cta {
        background: transparent;
        color: #C9A96E;
        border: 2px solid #C9A96E;
    }

    .btn-secondary-cta:hover {
        background: #C9A96E;
        color: #0a0a0a;
    }
</style>
@endpush

@section('content')

{{-- ── Hero Section ──────────────────────────────────────── --}}
@if($settings->show_hero)
<section class="hero-section">
    <div class="container">
        <h1 class="hero-title">{{ $hero['title'] }}</h1>
        <p class="hero-description">{{ $hero['description'] }}</p>
        
        @if($hero['primary_cta']['text'] || $hero['secondary_cta']['text'])
        <div class="hero-cta-group">
            @if($hero['primary_cta']['text'])
            <a href="{{ $hero['primary_cta']['link'] ?? '#' }}" class="btn btn-primary-cta">
                {{ $hero['primary_cta']['text'] }}
            </a>
            @endif

            @if($hero['secondary_cta']['text'])
            <a href="{{ $hero['secondary_cta']['link'] ?? '#' }}" class="btn btn-secondary-cta">
                {{ $hero['secondary_cta']['text'] }}
            </a>
            @endif
        </div>
        @endif
    </div>
</section>
@endif

{{-- ── Services Section ──────────────────────────────────── --}}
@if($settings->show_services && $services->count() > 0)
<section class="section" style="background: rgba(201, 169, 110, 0.04);">
    <div class="container">
        @if($settings->services_section_title)
        <h2 class="section-title">{{ $settings->services_section_title }}</h2>
        @endif

        @if($settings->services_section_description)
        <p class="section-description">{{ $settings->services_section_description }}</p>
        @endif

        <div class="service-grid">
            @foreach($services as $service)
            <div class="service-card">
                @if($service->icon)
                <div class="service-icon"><i class="fas {{ $service->icon }}"></i></div>
                @endif
                <h3 class="service-title">{{ $service->title }}</h3>
                <p class="service-description">{{ Str::limit($service->description, 150) }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ── Portfolio Section ─────────────────────────────────── --}}
@if($settings->show_portfolio && $portfolios->count() > 0)
<section class="section">
    <div class="container">
        @if($settings->portfolio_section_title)
        <h2 class="section-title">{{ $settings->portfolio_section_title }}</h2>
        @endif

        @if($settings->portfolio_section_description)
        <p class="section-description">{{ $settings->portfolio_section_description }}</p>
        @endif

        <div class="portfolio-grid">
            @foreach($portfolios as $portfolio)
            <div class="portfolio-card">
                @if($portfolio->image)
                <img loading="lazy" src="{{ asset('storage/' . $portfolio->image) }}" alt="{{ $portfolio->title }}" class="portfolio-image">
                @endif
                <h3 class="portfolio-title">{{ $portfolio->title }}</h3>
                @if($portfolio->category_id)
                <p class="portfolio-category">{{ $portfolio->category->name ?? 'Uncategorized' }}</p>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ── Testimonials Section ──────────────────────────────── --}}
@if($settings->show_testimonials && $testimonials->count() > 0)
<section class="testimonials-section">
    <div class="container">
        @if($settings->testimonials_section_title)
        <h2 class="section-title">{{ $settings->testimonials_section_title }}</h2>
        @endif

        @if($settings->testimonials_section_description)
        <p class="section-description">{{ $settings->testimonials_section_description }}</p>
        @endif

        <div class="testimonial-grid">
            @foreach($testimonials as $testimonial)
            <div class="testimonial-card">
                @if($testimonial->rating)
                <div class="rating-stars">
                    @for($i = 0; $i < $testimonial->rating; $i++)
                    <i class="fas fa-star"></i>
                    @endfor
                    @for($i = $testimonial->rating; $i < 5; $i++)
                    <i class="far fa-star"></i>
                    @endfor
                </div>
                @endif

                <p class="testimonial-text">"{{ $testimonial->testimonial_text }}"</p>
                <div class="testimonial-author">{{ $testimonial->client_name }}</div>
                @if($testimonial->company_name)
                <div class="testimonial-company">{{ $testimonial->company_name }}</div>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ── Brands Section ────────────────────────────────────── --}}
@if($settings->show_brands && $brands->count() > 0)
<section class="brands-section">
    <div class="container">
        @if($settings->brands_section_title)
        <h2 class="section-title">{{ $settings->brands_section_title }}</h2>
        @endif

        @if($settings->brands_section_description)
        <p class="section-description">{{ $settings->brands_section_description }}</p>
        @endif

        <div class="brands-grid">
            @foreach($brands as $brand)
                @if($brand->hasWebsite())
                <a href="{{ $brand->getBrandLink() }}" target="_blank" rel="noopener noreferrer" class="brand-logo" title="{{ $brand->brand_name }}">
                    @if($brand->hasLogo())
                    <img loading="lazy" src="{{ $brand->getLogoUrl() }}" alt="{{ $brand->brand_name }}">
                    @else
                    <span style="color: #C9A96E;">{{ $brand->brand_name }}</span>
                    @endif
                </a>
                @else
                <div class="brand-logo" title="{{ $brand->brand_name }}">
                    @if($brand->hasLogo())
                    <img loading="lazy" src="{{ $brand->getLogoUrl() }}" alt="{{ $brand->brand_name }}">
                    @else
                    <span style="color: #C9A96E;">{{ $brand->brand_name }}</span>
                    @endif
                </div>
                @endif
            @endforeach
        </div>
    </div>
</section>
@endif



{{-- ── CTA Section ───────────────────────────────────────── --}}
@if($settings->cta_section_title || $settings->cta_button_text)
<section class="cta-section">
    <div class="container">
        <h2 class="cta-title">{{ $settings->cta_section_title }}</h2>
        @if($settings->cta_section_description)
        <p class="cta-description">{{ $settings->cta_section_description }}</p>
        @endif

        @if($settings->cta_button_text)
        <a href="{{ $settings->cta_button_link ?? '#' }}" class="btn btn-cta">
            {{ $settings->cta_button_text }}
        </a>
        @endif
    </div>
</section>
@endif

@endsection

@push('scripts')
<script>
function toggleFaq(element) {
    const answer = element.nextElementSibling;
    const toggle = element.querySelector('.faq-toggle');
    
    answer.classList.toggle('open');
    toggle.classList.toggle('open');
}
</script>
@endpush
