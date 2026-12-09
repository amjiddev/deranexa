@extends('layouts.frontend')

@section('title', seo_title($caseStudy->title))
@section('meta_description', seo_description($caseStudy->getExcerpt(160)))
@section('canonical', seo_canonical(route('case-studies.show', $caseStudy->slug)))

@section('og_type', 'article')
@section('og_title', $caseStudy->title)
@section('og_description', seo_description($caseStudy->getExcerpt(160)))
@section('og_image', $caseStudy->featured_image ? asset('storage/' . $caseStudy->featured_image) : seo_og_image())

@section('schema', json_encode(\App\Helpers\SeoHelper::caseStudySchema($caseStudy)))

@section('content')

{{-- Hero Section --}}
@include('components.hero', [
    'title' => $caseStudy->title,
    'subtitle' => $caseStudy->industry ?? 'Case Study',
    'description' => $caseStudy->description,
    'backgroundImage' => $caseStudy->background_image ? asset('storage/' . $caseStudy->background_image) : null,
    'mobileImage' => $caseStudy->background_mobile_image ? asset('storage/' . $caseStudy->background_mobile_image) : null,
    'hideStats' => true,
    'hideButtons' => true,
])

{{-- Case Study Details --}}
<section class="section-padding-lg">
    <div class="container">
        <div class="row">
            <div class="col-lg-11 mx-auto">
                {{-- Image and Description Side by Side --}}
                <div class="row g-4" style="margin-bottom: 3rem;">
                    {{-- Thumbnail Image --}}
                    <div class="col-md-6">
                        @if($caseStudy->thumbnail)
                            <div class="case-study-image-wrapper" style="border-radius: 0.5rem; overflow: hidden; border: 1px solid rgba(201, 169, 110, 0.2);">
                                <img loading="lazy" src="{{ asset('storage/' . $caseStudy->thumbnail) }}" alt="{{ $caseStudy->title }}" id="caseStudyImage" style="width:100%; height:100%; object-fit:cover; display:block;">
                            </div>
                        @endif
                    </div>

                    {{-- Description --}}
                    <div class="col-md-6">
                        <div id="caseStudyDescription" style="line-height: 1.8; overflow: hidden; position: relative;">
                            <div class="description-content">
                                {!! $caseStudy->content !!}
                            </div>
                            <div class="description-fade" style="position: absolute; bottom: 0; left: 0; right: 0; height: 60px; background: linear-gradient(transparent, var(--dn-card-bg)); display: none;"></div>
                        </div>
                    </div>
                </div>

                @push('scripts')
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const img = document.getElementById('caseStudyImage');
                        const descContainer = document.getElementById('caseStudyDescription');
                        const fade = descContainer.querySelector('.description-fade');
                        
                        if (img && descContainer) {
                            function matchHeight() {
                                const imgHeight = img.clientHeight;
                                if (imgHeight > 0) {
                                    descContainer.style.maxHeight = imgHeight + 'px';
                                    
                                    // Show fade if content is taller than container
                                    const content = descContainer.querySelector('.description-content');
                                    if (content.scrollHeight > imgHeight) {
                                        fade.style.display = 'block';
                                    }
                                }
                            }
                            
                            img.addEventListener('load', matchHeight);
                            window.addEventListener('resize', matchHeight);
                            matchHeight();
                        }
                    });
                </script>
                @endpush

                <style>
                    /* Make the image area taller and ensure it covers the whole box */
                    .case-study-image-wrapper {
                        height: 480px; /* larger visual height */
                    }

                    @media (min-width: 1200px) {
                        .case-study-image-wrapper {
                            height: 560px;
                        }
                    }

                    @media (max-width: 767.98px) {
                        .case-study-image-wrapper {
                            height: 260px;
                        }
                    }
                </style>

                {{-- Case Study Info --}}
                <div style="background: rgba(201, 169, 110, 0.05); border: 1px solid rgba(201, 169, 110, 0.2); border-radius: 0.5rem; padding: 2rem; margin: 3rem 0;">
                    <div class="row g-3">
                        @if($caseStudy->industry)
                            <div class="col-md-6">
                                <h6 style="color: var(--dn-gold); font-weight: 600; text-transform: uppercase; margin-bottom: 0.5rem;">Industry</h6>
                                <p style="color: var(--dn-text); margin: 0;">{{ $caseStudy->industry }}</p>
                            </div>
                        @endif

                        @if($caseStudy->client_name)
                            <div class="col-md-6">
                                <h6 style="color: var(--dn-gold); font-weight: 600; text-transform: uppercase; margin-bottom: 0.5rem;">Client</h6>
                                <p style="color: var(--dn-text); margin: 0;">{{ $caseStudy->client_name }}</p>
                            </div>
                        @endif

                        @if($caseStudy->project_url)
                            <div class="col-md-6">
                                <h6 style="color: var(--dn-gold); font-weight: 600; text-transform: uppercase; margin-bottom: 0.5rem;">Project Link</h6>
                                <a href="{{ $caseStudy->project_url }}" target="_blank" rel="noopener noreferrer" style="color: var(--dn-gold); text-decoration: none;">
                                    Visit Project <i class="fas fa-external-link-alt ms-1"></i>
                                </a>
                            </div>
                        @endif

                        @if($caseStudy->completion_date)
                            <div class="col-md-6">
                                <h6 style="color: var(--dn-gold); font-weight: 600; text-transform: uppercase; margin-bottom: 0.5rem;">Completed</h6>
                                <p style="color: var(--dn-text); margin: 0;">{{ $caseStudy->completion_date->format('M d, Y') }}</p>
                            </div>
                        @endif

                        {{-- Download Section --}}
                        <div class="col-12" style="margin-top: 1rem;">
                            <h6 style="color: var(--dn-gold); font-weight: 600; text-transform: uppercase; margin-bottom: 1rem;">Download Case Study</h6>
                            @auth
                                @if($caseStudy->hasDownloadFile())
                                    <a href="{{ route('download.case-study', $caseStudy) }}" class="btn btn-gold btn-sm" style="display: inline-block;">
                                        <i class="fas fa-download me-2"></i>Download PDF ({{ $caseStudy->getFileSizeInMb() }} MB)
                                    </a>
                                @else
                                    <div style="padding: 1rem; background: rgba(201, 169, 110, 0.1); border-radius: 0.5rem; border-left: 4px solid var(--dn-gold);">
                                        <p style="color: var(--dn-text-muted); margin: 0;">
                                            <i class="fas fa-info-circle me-2"></i>PDF file will be available soon. Check back later!
                                        </p>
                                    </div>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="btn btn-gold btn-sm" style="display: inline-block;">
                                    <i class="fas fa-sign-in-alt me-2"></i>Sign In to Download
                                </a>
                                <p style="color: var(--dn-text-muted); margin-top: 0.75rem; font-size: 0.9rem;">
                                    <i class="fas fa-lock me-2"></i>Create an account or sign in to download this case study
                                </p>
                            @endauth
                        </div>
                    </div>
                </div>

                {{-- Download Statistics --}}
                <div style="background: rgba(201, 169, 110, 0.05); border: 1px solid rgba(201, 169, 110, 0.2); border-radius: 0.5rem; padding: 2rem; margin: 3rem 0;">
                    <h6 style="color: var(--dn-gold); font-weight: 600; text-transform: uppercase; margin-bottom: 1.5rem;">Download Activity</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div>
                                <div style="font-size: 2rem; color: var(--dn-gold); font-weight: 700;">{{ $caseStudy->getFormattedDownloadCount() }}</div>
                                <p style="color: var(--dn-text-muted); margin: 0.5rem 0 0 0;">Total Downloads</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div>
                                <div style="font-size: 2rem; color: var(--dn-gold); font-weight: 700;">{{ $caseStudy->getUniqueDownloadCount() }}</div>
                                <p style="color: var(--dn-text-muted); margin: 0.5rem 0 0 0;">Unique Downloads</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Related Case Studies --}}
<section class="section-padding-lg" style="background-color: #1a1a1a;">
    <div class="container">
        <h2 class="section-title">Related Case Studies</h2>

        <div class="row g-4">
            @forelse(\App\Models\CaseStudy::where('id', '!=', $caseStudy->id)->limit(3)->get() as $related)
                <div class="col-lg-4 col-md-6">
                    <div class="card-luxury" style="overflow: hidden; padding: 0;">
                        <div style="height: 200px; background-color: #2a2a2a; overflow: hidden;">
                            @if($related->thumbnail)
                                <img loading="lazy" src="{{ asset('storage/' . $related->thumbnail) }}" alt="{{ $related->title }}"
                                     style="width: 100%; height: 100%; object-fit: cover;">
                            @endif
                        </div>
                        <div style="padding: 1.5rem;">
                            @if($related->industry)
                                <span style="display: inline-block; background-color: rgba(201, 169, 110, 0.2); color: var(--dn-gold); padding: 0.2rem 0.5rem; border-radius: 0.2rem; font-size: 0.75rem; margin-bottom: 0.75rem;">
                                    {{ $related->industry }}
                                </span>
                            @endif
                            <h6 style="color: var(--dn-gold); margin-bottom: 0.75rem;">{{ $related->title }}</h6>
                            <a href="{{ route('case-studies.show', $related->slug) }}" class="gold-accent">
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
