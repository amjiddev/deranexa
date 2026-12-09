@extends('layouts.frontend')

@section('title', $subService->name . ' - ' . setting('site_name'))
@section('meta_description', Str::limit(strip_tags($subService->description), 160))

@section('content')

{{-- Hero Section --}}
@include('components.hero', [
    'title' => $subService->name,
    'subtitle' => 'Part of ' . $service->name,
])

{{-- Sub-service Details --}}
<section class="section-padding-lg">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                {{-- Description --}}
                <div style="margin-bottom: 3rem;">
                    <h2 style="color: var(--dn-gold); font-family: 'Playfair Display'; font-size: 2rem; margin-bottom: 1.5rem;">
                        {{ $subService->name }}
                    </h2>
                    {!! $subService->description !!}
                </div>

                {{-- Icon Display --}}
                @if($subService->icon)
                    <div style="text-align: center; margin: 3rem 0;">
                        <i class="{{ $subService->icon }}" style="font-size: 4rem; color: var(--dn-gold);"></i>
                    </div>
                @endif

                {{-- SEO Fields --}}
                @if($subService->seo_keywords || $subService->seo_description)
                    <div style="margin: 3rem 0; background: rgba(201, 169, 110, 0.05); border: 1px solid rgba(201, 169, 110, 0.2); border-radius: 0.5rem; padding: 1.5rem;">
                        <h4 style="color: var(--dn-gold); margin-bottom: 1rem;">SEO Information</h4>
                        @if($subService->seo_keywords)
                            <p style="color: var(--dn-text-muted); margin-bottom: 0.75rem;">
                                <strong style="color: var(--dn-gold);">Keywords:</strong> {{ $subService->seo_keywords }}
                            </p>
                        @endif
                        @if($subService->seo_description)
                            <p style="color: var(--dn-text-muted); margin: 0;">
                                <strong style="color: var(--dn-gold);">Description:</strong> {{ $subService->seo_description }}
                            </p>
                        @endif
                    </div>
                @endif

                {{-- FAQ --}}
                @php
                    $faqs = [];
                    if($subService->faqs) {
                        $faqs = is_array($subService->faqs) ? $subService->faqs : (is_string($subService->faqs) ? json_decode($subService->faqs, true) : []);
                    }
                @endphp
                @if($faqs && count($faqs) > 0)
                    <div style="margin: 3rem 0;">
                        <h3 style="color: var(--dn-gold); font-family: 'Playfair Display'; font-size: 1.5rem; margin-bottom: 1.5rem;">
                            Frequently Asked Questions
                        </h3>

                        <div class="accordion">
                            @foreach($faqs as $index => $faq)
                                <div class="accordion-item" style="background-color: transparent; border: 1px solid rgba(201, 169, 110, 0.2); margin-bottom: 1rem;">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#subFaqCollapse{{ $index }}" style="background-color: rgba(201, 169, 110, 0.05); color: var(--dn-gold);">
                                            {{ $faq['question'] ?? '' }}
                                        </button>
                                    </h2>
                                    <div id="subFaqCollapse{{ $index }}" class="accordion-collapse collapse">
                                        <div class="accordion-body" style="color: var(--dn-text-muted);">
                                            {{ $faq['answer'] ?? '' }}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Breadcrumb Navigation --}}
                <div style="margin-top: 3rem; padding-top: 2rem; border-top: 1px solid rgba(201, 169, 110, 0.2);">
                    <a href="{{ route('services') }}" style="color: var(--dn-gold);">
                        <i class="fas fa-arrow-left me-2"></i>All Services
                    </a>
                    <span style="color: var(--dn-text-muted); margin: 0 1rem;">→</span>
                    <a href="{{ route('service.detail', $service->slug) }}" style="color: var(--dn-gold);">
                        {{ $service->name }}
                    </a>
                    <span style="color: var(--dn-text-muted); margin: 0 1rem;">→</span>
                    <span style="color: var(--dn-text);">{{ $subService->name }}</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Other Sub-services in Same Service --}}
@if($service->subServices->count() > 1)
    <section class="section-padding-lg" style="background-color: #1a1a1a;">
        <div class="container">
            <h2 class="section-title">Other Sub-services in {{ $service->name }}</h2>

            <div class="row g-4">
                @foreach($service->subServices->where('id', '!=', $subService->id)->take(3) as $related)
                    <div class="col-lg-4 col-md-6">
                        <div class="card-luxury">
                            <h5 style="color: var(--dn-gold); font-family: 'Playfair Display'; margin-bottom: 1rem;">
                                {{ $related->name }}
                            </h5>
                            <p style="color: var(--dn-text-muted); margin-bottom: 1rem;">
                                {!! Str::limit(strip_tags($related->description ?? ''), 80) !!}
                            </p>
                            <a href="{{ route('sub-service.detail', [$service->slug, $related->slug]) }}" class="gold-accent">
                                View <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

{{-- CTA Section --}}
@include('components.cta')

@endsection
