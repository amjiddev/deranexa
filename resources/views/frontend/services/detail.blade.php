@extends('layouts.frontend')

@section('title', seo_title($service->name))
@section('meta_description', seo_description(Str::limit(strip_tags($service->description), 160)))
@section('canonical', seo_canonical(route('service.detail', $service->slug)))

@section('og_type', 'website')
@section('og_title', $service->name)
@section('og_description', seo_description(Str::limit(strip_tags($service->description), 160)))
@section('og_image', $service->image ? asset('storage/' . $service->image) : seo_og_image())

@section('schema', json_encode(\App\Helpers\SeoHelper::serviceSchema($service)))

@section('content')

{{-- Hero Section --}}
@include('components.hero', [
    'title' => $service->name,
    'subtitle' => Str::limit(strip_tags($service->description), 100),
])

{{-- Service Details --}}
<section class="section-padding-lg">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                {{-- Description --}}
                <div style="margin-bottom: 3rem;">
                    <h2 style="color: var(--dn-gold); font-family: 'Playfair Display'; font-size: 2rem; margin-bottom: 1.5rem;">
                        Service Overview
                    </h2>
                    {!! $service->description !!}
                </div>

                {{-- Icon Display --}}
                @if($service->icon)
                    <div style="text-align: center; margin: 3rem 0;">
                        <i class="{{ $service->icon }}" style="font-size: 4rem; color: var(--dn-gold);"></i>
                    </div>
                @endif

                {{-- Sub-services --}}
                @if($service->subServices->count() > 0)
                    <div style="margin: 3rem 0; background: rgba(201, 169, 110, 0.05); border: 1px solid rgba(201, 169, 110, 0.2); border-radius: 0.5rem; padding: 2rem;">
                        <h3 style="color: var(--dn-gold); font-family: 'Playfair Display'; font-size: 1.5rem; margin-bottom: 1.5rem;">
                            Sub-Services
                        </h3>

                        <div class="row g-3">
                            @foreach($service->subServices as $subService)
                                <div class="col-md-6">
                                    <div style="padding: 1.5rem; background: rgba(201, 169, 110, 0.03); border-left: 3px solid var(--dn-gold); border-radius: 0.35rem;">
                                        <h5 style="color: var(--dn-gold); margin-bottom: 0.75rem;">
                                            {{ $subService->name }}
                                        </h5>
                                        <p style="color: var(--dn-text-muted); margin: 0; line-height: 1.6;">
                                            {!! Str::limit(strip_tags($subService->description ?? ''), 120) !!}
                                        </p>
                                        <a href="{{ route('sub-service.detail', [$service->slug, $subService->slug]) }}" style="color: var(--dn-gold); font-size: 0.9rem; text-decoration: none; display: inline-block; margin-top: 0.75rem;">
                                            Learn More <i class="fas fa-arrow-right ms-2"></i>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- FAQ --}}
                @php
                    $faqs = [];
                    if($service->faqs) {
                        $faqs = is_array($service->faqs) ? $service->faqs : (is_string($service->faqs) ? json_decode($service->faqs, true) : []);
                    }
                @endphp
                @if($faqs && count($faqs) > 0)
                    <div style="margin: 3rem 0;">
                        <h3 style="color: var(--dn-gold); font-family: 'Playfair Display'; font-size: 1.5rem; margin-bottom: 1.5rem;">
                            Frequently Asked Questions
                        </h3>

                        <div class="accordion" id="serviceAccordion">
                            @foreach($faqs as $index => $faq)
                                <div class="accordion-item" style="background-color: transparent; border: 1px solid rgba(201, 169, 110, 0.2); margin-bottom: 1rem; border-radius: 0.5rem;">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse{{ $index }}" style="background-color: rgba(201, 169, 110, 0.05); color: var(--dn-gold);">
                                            {{ $faq['question'] ?? '' }}
                                        </button>
                                    </h2>
                                    <div id="faqCollapse{{ $index }}" class="accordion-collapse collapse" data-bs-parent="#serviceAccordion">
                                        <div class="accordion-body" style="color: var(--dn-text-muted);">
                                            {{ $faq['answer'] ?? '' }}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- Related Services --}}
<section class="section-padding-lg" style="background-color: #1a1a1a;">
    <div class="container">
        <h2 class="section-title">Other Services</h2>

        <div class="row g-4">
            @forelse(\App\Models\Service::where('id', '!=', $service->id)->limit(3)->get() as $related)
                <div class="col-lg-4 col-md-6">
                    <div class="card-luxury">
                        <h5 style="color: var(--dn-gold); font-family: 'Playfair Display'; margin-bottom: 1rem;">
                            {{ $related->name }}
                        </h5>
                        <p style="color: var(--dn-text-muted); margin-bottom: 1rem;">
                            {!! Str::limit(strip_tags($related->description ?? ''), 80) !!}
                        </p>
                        <a href="{{ route('service.detail', $related->slug) }}" class="gold-accent">
                            View Service <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            @empty
            @endforelse
        </div>
    </div>
</section>

{{-- CTA Section --}}
@include('components.cta')

@endsection
