@extends('layouts.frontend')

@section('title', seo_title($portfolio->title))
@section('meta_description', seo_description(Str::limit(strip_tags($portfolio->description), 160)))
@section('canonical', seo_canonical(route('portfolio.detail', $portfolio->slug)))

@section('og_type', 'website')
@section('og_title', $portfolio->title)
@section('og_description', seo_description(Str::limit(strip_tags($portfolio->description), 160)))
@section('og_image', $portfolio->image ? asset('storage/' . $portfolio->image) : seo_og_image())

@section('schema', json_encode(\App\Helpers\SeoHelper::productSchema($portfolio)))

@section('content')

{{-- Hero Section --}}
@include('components.hero', [
    'title' => $portfolio->title,
    'subtitle' => $portfolio->client_name ?? 'Case Study',
    'description' => $portfolio->description,
    'backgroundImage' => $portfolio->background_image ? asset('storage/' . $portfolio->background_image) : null,
    'mobileImage' => $portfolio->background_mobile_image ? asset('storage/' . $portfolio->background_mobile_image) : null,
    'hideStats' => true,
    'hideButtons' => true,
])

{{-- Portfolio Details --}}
<section class="section-padding-lg">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                {{-- Main Image --}}
                @if($portfolio->thumbnail)
                    <div style="margin-bottom: 3rem; border-radius: 0.5rem; overflow: hidden; border: 1px solid rgba(201, 169, 110, 0.2); max-width: 50%; margin-left: auto; margin-right: auto;">
                        <img loading="lazy" src="{{ asset('storage/' . $portfolio->thumbnail) }}" alt="{{ $portfolio->title }}" width="800" height="400" style="width: 100%; height: auto; display: block;">
                    </div>
                @endif

                {{-- Description --}}
                <div style="margin-bottom: 3rem;">
                    {!! $portfolio->description !!}
                </div>

                {{-- Project Info --}}
                <div style="background: rgba(201, 169, 110, 0.05); border: 1px solid rgba(201, 169, 110, 0.2); border-radius: 0.5rem; padding: 2rem; margin: 3rem 0;">
                    <div class="row g-4">
                        @if($portfolio->client_name)
                            <div class="col-md-6">
                                <h6 style="color: var(--dn-gold); font-weight: 600; text-transform: uppercase; margin-bottom: 0.5rem;">Client</h6>
                                <p style="color: var(--dn-text); margin: 0;">{{ $portfolio->client_name }}</p>
                            </div>
                        @endif

                        @if($portfolio->category)
                            <div class="col-md-6">
                                <h6 style="color: var(--dn-gold); font-weight: 600; text-transform: uppercase; margin-bottom: 0.5rem;">Category</h6>
                                <p style="color: var(--dn-text); margin: 0;">{{ $portfolio->category->name }}</p>
                            </div>
                        @endif

                        @if($portfolio->completed_at)
                            <div class="col-md-6">
                                <h6 style="color: var(--dn-gold); font-weight: 600; text-transform: uppercase; margin-bottom: 0.5rem;">Completion Date</h6>
                                <p style="color: var(--dn-text); margin: 0;">{{ $portfolio->completed_at->format('M d, Y') }}</p>
                            </div>
                        @endif

                        @if($portfolio->project_url)
                            <div class="col-md-6">
                                <h6 style="color: var(--dn-gold); font-weight: 600; text-transform: uppercase; margin-bottom: 0.5rem;">Project URL</h6>
                                <a href="{{ $portfolio->project_url }}" target="_blank" rel="noopener noreferrer" style="color: var(--dn-gold); text-decoration: none;">
                                    Visit Project <i class="fas fa-external-link-alt ms-1"></i>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Gallery Images --}}
                @if($portfolio->gallery_images && count($portfolio->gallery_images) > 0)
                    <div style="margin: 3rem 0;">
                        <h3 style="color: var(--dn-gold); font-family: 'Playfair Display'; font-size: 1.5rem; margin-bottom: 1.5rem;">
                            Project Gallery
                        </h3>

                        <div class="row g-3">
                            @foreach($portfolio->gallery_images as $image)
                                <div class="col-md-6">
                                    <div style="border-radius: 0.5rem; overflow: hidden; border: 1px solid rgba(201, 169, 110, 0.2); height: 300px;">
                                        <img loading="lazy" src="{{ asset('storage/' . $image) }}" alt="{{ $portfolio->title }}" 
                                             style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease; cursor: pointer;"
                                             class="gallery-image">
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

{{-- Related Projects --}}
<section class="section-padding-lg" style="background-color: #1a1a1a;">
    <div class="container">
        <h2 class="section-title">Related Projects</h2>

        <div class="row g-4">
            @forelse(\App\Models\Portfolio::where('id', '!=', $portfolio->id)->limit(3)->get() as $related)
                <div class="col-lg-4 col-md-6">
                    <div class="card-luxury" style="overflow: hidden; padding: 0;">
                        <div style="position: relative; overflow: hidden; height: 200px; background-color: #2a2a2a;">
                            @if($related->thumbnail)
                                <img loading="lazy" src="{{ asset('storage/' . $related->thumbnail) }}" alt="{{ $related->title }}"
                                     style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-image fa-2x" style="color: var(--dn-text-muted);"></i>
                                </div>
                            @endif
                        </div>
                        <div style="padding: 1.5rem;">
                            <h6 style="color: var(--dn-gold); margin-bottom: 0.75rem;">{{ $related->title }}</h6>
                            <a href="{{ route('portfolio.detail', $related->slug) }}" class="gold-accent">
                                View <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        </div>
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

@push('scripts')
<script>
    document.querySelectorAll('.gallery-image').forEach(img => {
        img.addEventListener('mouseover', function() {
            this.style.transform = 'scale(1.05)';
        });
        img.addEventListener('mouseout', function() {
            this.style.transform = 'scale(1)';
        });
    });
</script>
@endpush
