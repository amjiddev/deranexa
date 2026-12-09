@extends('layouts.frontend')

@section('title', 'Home - Premium IT Solutions')

@section('content')

{{-- Hero Section --}}
@include('components.hero', [
    'title' => 'Elevate Your Business with DeraNexa',
    'subtitle' => 'We craft cutting-edge IT solutions, results-driven digital marketing campaigns, and strategic consulting services that transform ambitious businesses into industry leaders.',
])

{{-- Major Services --}}
@include('components.major-services')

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
                        {{ $kpi->getCountWithSuffix() }}
                    </div>
                    
                    {{-- KPI Label --}}
                    <div style="color: var(--dn-text); font-size: 0.95rem; font-weight: 500; letter-spacing: 0.05em; margin-bottom: 0.5rem;">
                        {{ $kpi->label }}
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

{{-- Featured Portfolio --}}
<section class="section-padding-lg" style="background-color: #1a1a1a;">
    @include('components.portfolio')
</section>

{{-- Testimonials --}}
@include('components.testimonials')

{{-- Partners/Brands --}}
@include('components.brands')

{{-- FAQs --}}
@include('components.faqs', [
    'faqs' => [
        [
            'question' => 'What services do you offer?',
            'answer' => 'We offer comprehensive IT solutions, digital marketing, business consulting, web development, cybersecurity, and brand identity services. Each solution is tailored to meet your specific business needs.'
        ],
        [
            'question' => 'How long does a typical project take?',
            'answer' => 'Project timelines vary based on scope and complexity. We typically provide detailed timelines during the discovery phase. Most projects range from 4-12 weeks.'
        ],
        [
            'question' => 'Do you offer support after project completion?',
            'answer' => 'Yes! We offer ongoing support and maintenance packages. Our team is available to help with updates, improvements, and any issues that arise after launch.'
        ],
        [
            'question' => 'What is your pricing structure?',
            'answer' => 'We offer flexible pricing models including project-based, time-based, and retainer packages. Contact us for a custom quote based on your specific requirements.'
        ],
        [
            'question' => 'Can you work with our existing systems?',
            'answer' => 'Absolutely! We specialize in integrating with existing systems and technologies. We\'ll ensure seamless compatibility and minimal disruption.'
        ]
    ]
])

{{-- CTA Section --}}
@include('components.cta')

@endsection
