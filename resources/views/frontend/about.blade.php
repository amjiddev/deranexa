@extends('layouts.frontend')

@section('title', seo_title('About Us'))
@section('meta_description', seo_description('Learn more about our company, mission, and team'))
@section('canonical', seo_canonical(route('about')))

@section('og_type', 'website')
@section('og_title', 'About ' . setting('site_name', 'DeraNexa'))

@section('schema', json_encode(\App\Helpers\SeoHelper::organizationSchema()))

@section('content')

@php
    $aboutSettings = \App\Models\AboutPageSettings::getInstance();
    $valuesItems = $aboutSettings->getValuesContentItems();
@endphp

{{-- Hero Section --}}
@include('components.hero', [
    'title' => $aboutSettings->hero_title ?? 'About Us',
    'subtitle' => $aboutSettings->hero_description ?? 'Dedicated to excellence and innovation',
    'image' => $aboutSettings->hero_image ? asset('storage/' . $aboutSettings->hero_image) : null,
    'mobileImage' => $aboutSettings->getHeroMobileImageUrl(),
])

{{-- Welcome Section --}}
<section class="section-padding-lg">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h2 class="section-title" style="text-align: left;">{{ $aboutSettings->welcome_title ?? 'Who We Are' }}</h2>
                <p style="color: var(--dn-text-muted); font-size: 1.05rem; line-height: 1.8;">
                    {!! $aboutSettings->welcome_description ?? '' !!}
                </p>
            </div>
            <div class="col-lg-6">
                @if($aboutSettings->welcome_image)
                    <div style="position: relative; width: 100%; padding-bottom: 70%; overflow: hidden; border-radius: 0.5rem;">
                        <img loading="lazy" src="{{ asset('storage/' . $aboutSettings->welcome_image) }}" alt="{{ $aboutSettings->welcome_title ?? 'Welcome' }}" 
                             width="800" height="560"
                             style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; border: 2px solid rgba(201, 169, 110, 0.2);">
                    </div>
                @else
                    <div style="background: linear-gradient(135deg, rgba(201, 169, 110, 0.1) 0%, rgba(201, 169, 110, 0.05) 100%); border: 2px solid rgba(201, 169, 110, 0.2); border-radius: 0.5rem; height: 350px; display: flex; align-items: center; justify-content: center; color: var(--dn-text-muted);">
                        <i class="fas fa-building fa-5x" style="opacity: 0.5;"></i>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- Engagement Section --}}
<section class="section-padding-lg" style="background-color: #1a1a1a;">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <h2 class="section-title">{{ $aboutSettings->engagement_title ?? 'Our Engagement Approach' }}</h2>
                <p class="section-subtitle">{{ $aboutSettings->engagement_subtitle ?? 'How we work with our clients' }}</p>

                {!! $aboutSettings->engagement_content ?? '<p>Premium solutions crafted with precision and care.</p>' !!}
            </div>
        </div>
    </div>
</section>

{{-- Values Section --}}
<section class="section-padding-lg" style="background-color: #0a0a0a;">
    <div class="container">
        <h2 class="section-title">{{ $aboutSettings->values_title ?? 'Our Values' }}</h2>
        <p class="section-subtitle">{{ $aboutSettings->values_subtitle ?? 'Principles that guide everything we do' }}</p>

        <div class="row g-4">
            @forelse($valuesItems as $value)
                <div class="col-lg-3 col-md-6">
                    <div style="text-align: center; padding: 2rem 1.5rem;">
                        <div style="width: 70px; height: 70px; background: #fff; border-radius: 50%; margin: 0 auto 1.5rem; display: flex; align-items: center; justify-content: center;">
                            @if(!empty($value['icon']))
                                <i class="{{ $value['icon'] }}" style="font-size: 2rem; color: var(--dn-gold);"></i>
                            @else
                                <i class="fas fa-star" style="font-size: 2rem; color: var(--dn-gold;"></i>
                            @endif
                        </div>
                        <h5 style=" font-family: 'Playfair Display'; margin-bottom: 1rem; font-size: 1.1rem; font-weight: 600;">
                            {{ $value['title'] ?? 'Value' }}
                        </h5>
                        <p style=" margin: 0; line-height: 1.6; font-size: 0.9rem;">
                            {{ $value['description'] ?? '' }}
                        </p>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center" style="color: var(--dn-text-muted);">
                    Add values cards in the CMS to populate this section.
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- Team Section --}}
@if($aboutSettings->show_team)
    <section class="section-padding-lg" style="background-color: #1a1a1a;">
        <div class="container">
            <h2 class="section-title">{{ $aboutSettings->team_title ?? 'Our Team' }}</h2>
            <p class="section-subtitle">{{ $aboutSettings->team_subtitle ?? 'Meet the talented people behind DeraNexa' }}</p>

            @livewire('team-pagination-component', [
                'teamTitle' => $aboutSettings->team_title ?? 'Our Team',
                'initialItemsToShow' => 4
            ])
        </div>
    </section>
@endif

{{-- CTA Section --}}
@include('components.cta')

@endsection

@push('styles')
<style>
    .social-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        border-radius: 0.35rem;
        background-color: rgba(201, 169, 110, 0.1);
        color: var(--dn-gold);
        transition: all 0.3s ease;
        border: 1px solid rgba(201, 169, 110, 0.2);
    }

    .social-icon:hover {
        background-color: var(--dn-gold);
        color: var(--dn-dark);
        border-color: var(--dn-gold);
    }
</style>
@endpush
