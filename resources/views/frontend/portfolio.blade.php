@extends('layouts.frontend')

@section('title', seo_title('Portfolio'))
@section('meta_description', seo_description('View our portfolio of successful projects and case studies'))
@section('canonical', seo_canonical(route('portfolio.index')))

@section('og_type', 'website')
@section('og_title', 'Portfolio - ' . setting('site_name', 'DeraNexa'))

@section('content')

@php
    $portfolioSettings = \App\Models\PortfolioPageSettings::getInstance();
    $heroImage = $portfolioSettings->getHeroImageUrl();
    $heroMobileImage = $portfolioSettings->getHeroMobileImageUrl();
    $heroTitle = $portfolioSettings->page_title ?: $portfolioSettings->hero_title ?: 'Our Portfolio';
    $heroDescription = $portfolioSettings->page_description ?: $portfolioSettings->hero_description ?: 'A curated selection of our most impactful work';
@endphp

{{-- Hero Section --}}
@include('components.hero', [
    'title' => $heroTitle,
    'subtitle' => $heroDescription,
    'image' => $heroImage,
    'mobileImage' => $heroMobileImage,
])

{{-- Portfolio Section --}}
<section class="section-padding-lg">
    <div class="container">
        @livewire('portfolio-filter-component')
    </div>
</section>

{{-- CTA Section --}}
@include('components.cta')

@endsection

@push('styles')
<style>
    .portfolio-gold-text {
        color: var(--dn-gold);
    }

    .portfolio-description-text {
        font-size: 1.05rem;
        color: var(--dn-text);
        line-height: 1.8;
        margin-bottom: 2rem;
        max-width: 1000px;
    }

    .portfolio-highlights {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 2rem;
        margin-top: 2rem;
    }

    .portfolio-highlight-item {
        text-align: center;
        padding: 1.5rem;
        background: rgba(201, 169, 110, 0.05);
        border: 1px solid rgba(201, 169, 110, 0.2);
        border-radius: 0.5rem;
        transition: all 0.3s ease;
    }

    .portfolio-highlight-item:hover {
        background: rgba(201, 169, 110, 0.1);
        border-color: var(--dn-gold);
    }

    .highlight-number {
        font-family: 'Playfair Display', serif;
        font-size: 2rem;
        font-weight: 600;
        color: var(--dn-gold);
        margin-bottom: 0.5rem;
    }

    .highlight-label {
        font-size: 0.9rem;
        color: var(--dn-text-muted);
        text-transform: capitalize;
    }

    .portfolio-description-icon {
        font-size: 8rem;
        color: rgba(201, 169, 110, 0.1);
    }

    @media (max-width: 768px) {
        .portfolio-description-wrapper {
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        .portfolio-description-title {
            font-size: 2rem;
        }

        .portfolio-description-icon {
            display: none;
        }

        .portfolio-highlights {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
    }

    .card-luxury:hover img {
        transform: scale(1.05);
    }

    .card-luxury:hover [style*="opacity: 0"] {
        opacity: 1 !important;
    }

    .filter-btn:hover {
        background-color: rgba(201, 169, 110, 0.3) !important;
        color: var(--dn-gold) !important;
        border-color: var(--dn-gold) !important;
    }
</style>
@endpush
