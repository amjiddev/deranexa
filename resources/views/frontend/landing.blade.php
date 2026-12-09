@extends('layouts.frontend')

@section('title', seo_title('Home'))
@section('meta_description', seo_description(setting('meta_description')))
@section('canonical', seo_canonical(route('home')))

@section('og_type', 'website')
@section('og_title', setting('site_name', 'DeraNexa'))
@section('og_description', seo_description())

@section('schema', json_encode(\App\Helpers\SeoHelper::homepageSchema()))

@section('content')

{{-- Hero Section --}}
@php
    $landingSettings = \App\Models\LandingPageSettings::getCached();
@endphp

@include('components.hero', [
    'title' => $landingSettings->hero_title ?? 'Elevate Your Business',
    'subtitle' => $landingSettings->hero_description ?? 'Premium solutions for forward-thinking enterprises',
    'image' => $landingSettings->hero_image ? asset('storage/' . $landingSettings->hero_image) : null,
    'mobileImage' => $landingSettings->getHeroMobileImageUrl(),
    'primaryCtaText' => $landingSettings->hero_primary_cta_text ?? 'Start Your Project',
    'secondaryCtaText' => $landingSettings->hero_secondary_cta_text ?? 'Explore Our Services',
])

{{-- KPI Section - Simple Display --}}
@php
    $kpis = \App\Models\KpiSection::where('show_on_landing', true)->get();
    $kpiSettings = \App\Models\LandingPageSettings::getInstance();
@endphp

@if($kpis->count() > 0)
<section style="padding: 4rem 2rem; background-color: transparent; text-align: center;">
    <div class="container">
        {{-- Section Title and Description --}}
        @if($kpiSettings && $kpiSettings->kpi_section_title)
        <div style="margin-bottom: 3rem;">
            <h2 style="font-family: 'Playfair Display', serif; font-size: 2.5rem; color: var(--dn-gold); margin-bottom: 1rem;">
                {{ $kpiSettings->kpi_section_title }}
            </h2>
            @if($kpiSettings->kpi_section_description)
            <p style="color: var(--dn-text-muted); font-size: 1rem; max-width: 600px; margin: 0 auto;">
                {{ $kpiSettings->kpi_section_description }}
            </p>
            @endif
        </div>
        @endif
        {{-- KPI Items --}}
        <div class="row g-4">
            @foreach($kpis as $kpi)
            <div class="col-md-3 col-sm-6">
                <div style="text-align: center;">
                    {{-- KPI Value --}}
                    <div style="font-size: 2.5rem; color: var(--dn-gold); font-weight: 700; font-family: 'Playfair Display'; margin-bottom: 0.5rem;">
                        {{ $kpi->count }}
                    </div>
                    
                    {{-- KPI Label --}}
                    <div style="color: var(--dn-text); font-size: 0.95rem; font-weight: 500; letter-spacing: 0.05em; margin-bottom: 0.5rem;">
                        {{ $kpi->title }}
                    </div>

                    {{-- KPI Description --}}
                    @if($kpi->description)
                    <p style="color: var(--dn-text-muted); font-size: 0.85rem; line-height: 1.6; margin: 0;">
                        {{ $kpi->description }}
                    </p>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Services Section --}}
@if($landingSettings->show_services)
    @include('components.major-services')
@endif

{{-- Portfolio Section --}}
@if($landingSettings->show_portfolio)
    <section class="section-padding-lg" style="background-color: var(--dn-card-bg);">
        @include('components.portfolio')
    </section>
@endif

{{-- Testimonials Section --}}
@if($landingSettings->show_testimonials)
    @include('components.testimonials')
@endif

{{-- Brands Section --}}
@if($landingSettings->show_brands)
    @include('components.brands')
@endif

{{-- FAQ Section --}}
@if($landingSettings->show_faq ?? false)
@include('components.faq')
@endif

{{-- CTA Section --}}
@include('components.cta')

@endsection
