@extends('layouts.frontend')

@section('title', 'Case Studies - ' . setting('site_name'))
@section('meta_description', 'Explore our detailed case studies and success stories')

@section('content')

@php
    $caseStudySettings = \App\Models\CaseStudyPageSettings::getInstance();
    $heroImage = $caseStudySettings->getHeroImageUrl();
    $heroMobileImage = $caseStudySettings->getHeroMobileImageUrl();
@endphp

{{-- Hero Section --}}
@include('components.hero', [
    'title' => $caseStudySettings->hero_title ?? 'Case Studies',
    'subtitle' => $caseStudySettings->hero_description ?? 'In-depth analysis of our successful projects',
    'image' => $heroImage,
    'mobileImage' => $heroMobileImage,
])

{{-- Case Studies Section --}}
<section class="section-padding-lg">
    <div class="container">
        @livewire('case-study-search-component')
    </div>
</section>

{{-- CTA Section --}}
@include('components.cta')

@endsection
