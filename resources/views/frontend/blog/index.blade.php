@extends('layouts.frontend')

@section('title', seo_title('Blog'))
@section('meta_description', seo_description('Read our latest insights and articles on technology and business'))
@section('canonical', seo_canonical(route('blog.index')))

@section('og_type', 'website')
@section('og_title', 'Blog - ' . setting('site_name', 'DeraNexa'))

@section('content')

@php
    $blogSettings = \App\Models\BlogPageSettings::getInstance();
    $heroImage = $blogSettings->getHeroImageUrl();
    $heroMobileImage = $blogSettings->getHeroMobileImageUrl();
@endphp

{{-- Hero Section --}}
@include('components.hero', [
    'title' => $blogSettings->hero_title ?? 'Our Blog',
    'subtitle' => $blogSettings->hero_description ?? 'Insights and expertise from our team',
    'image' => $heroImage,
    'mobileImage' => $heroMobileImage,
])

{{-- Blog Description Section --}}
<section style="padding: 60px 20px; background-color: var(--dn-dark);">
    <div class="container">
        <div style="max-width: 1000px; margin: 0 auto;">
            {{-- First Title & Description --}}
            <div style="margin-bottom: 3rem;">
                <h2 style="font-family: 'Playfair Display', serif; font-size: 2.2rem; color: var(--dn-gold); margin-bottom: 1rem; line-height: 1.3;">
                    Featured Articles: Our Most Popular Insights</span>
                </h2>
                <p style="color: var(--dn-text); font-size: 1.05rem; line-height: 1.8; margin: 0;">
                    Explore our most read and shared articles on digital transformation, technology trends, and business strategy</p>
            </div>
        </div>
    </div>
</section>

{{-- Blog Section --}}
<section class="section-padding-lg">
    <div class="container">
        @livewire('blog-search-component')
    </div>
</section>

{{-- FAQ Section --}}
@php
    $landingSettings = \App\Models\LandingPageSettings::getInstance();
@endphp

@if($landingSettings->faq_enabled ?? false)
@include('components.faq')
@endif

{{-- CTA Section --}}
@include('components.cta')

@endsection
