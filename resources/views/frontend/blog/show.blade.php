@extends('layouts.frontend')

@section('title', seo_title($blog->title))
@section('meta_description', seo_description($blog->getExcerpt(160)))
@section('canonical', seo_canonical(route('blog.detail', $blog->slug)))

@section('og_type', 'article')
@section('og_title', $blog->title)
@section('og_description', seo_description($blog->getExcerpt(160)))
@section('og_image', $blog->thumbnail ? asset('storage/' . $blog->thumbnail) : seo_og_image())

@section('twitter_title', $blog->title)
@section('twitter_description', $blog->getExcerpt(160))
@section('twitter_image', $blog->thumbnail ? asset('storage/' . $blog->thumbnail) : seo_og_image())

@section('schema', json_encode(\App\Helpers\SeoHelper::blogPostingSchema($blog)))

@section('content')

{{-- Hero Section --}}
@include('components.hero', [
    'title' => $blog->title,
    'subtitle' => 'By ' . $blog->getAuthorName(),
])

{{-- Blog Post --}}
<section class="section-padding-lg">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                {{-- Meta Information --}}
                <div style="display: flex; gap: 2rem; margin-bottom: 2rem; color: var(--dn-text-muted); font-size: 0.95rem; flex-wrap: wrap;">
                    <span><i class="fas fa-calendar me-2" style="color: var(--dn-gold);"></i>{{ $blog->getPublishedDateFormatted() }}</span>
                    <span><i class="fas fa-user me-2" style="color: var(--dn-gold);"></i>{{ $blog->getAuthorName() }}</span>
                    <span><i class="fas fa-clock me-2" style="color: var(--dn-gold);"></i>{{ $blog->getReadingTime() }} min read</span>
                    @if($blog->category)
                        <span><i class="fas fa-tag me-2" style="color: var(--dn-gold);"></i><a href="{{ route('blog.category', $blog->category->slug) }}" style="color: var(--dn-gold);">{{ $blog->category->name }}</a></span>
                    @endif
                </div>

                {{-- Featured Image --}}
                @if($blog->thumbnail)
                    <div style="margin-bottom: 2rem; border-radius: 0.5rem; overflow: hidden; border: 1px solid rgba(201, 169, 110, 0.2); max-width: 60%; margin-left: auto; margin-right: auto;">
                        <img loading="lazy" src="{{ asset('storage/' . $blog->thumbnail) }}" alt="{{ $blog->title }}" width="800" height="400" style="width: 100%; height: auto; display: block;">
                    </div>
                @endif

                {{-- Content --}}
                <div style="line-height: 1.8; margin-bottom: 3rem; color: var(--dn-text);">
                    {!! $blog->content !!}
                </div>

                {{-- Divider --}}
                <div style="height: 2px; background: rgba(201, 169, 110, 0.2); margin: 3rem 0;"></div>

                {{-- Author Bio --}}
                <div style="background: rgba(201, 169, 110, 0.05); border: 1px solid rgba(201, 169, 110, 0.2); border-radius: 0.5rem; padding: 2rem; margin-bottom: 3rem;">
                    <div style="display: flex; gap: 1.5rem; align-items: flex-start;">
                        <div style="flex-shrink: 0;">
                            <i class="fas fa-user-circle" style="font-size: 3rem; color: var(--dn-gold);"></i>
                        </div>
                        <div>
                            <h5 style="color: var(--dn-gold); margin-bottom: 0.5rem;">About the Author</h5>
                            <p style="color: var(--dn-text); margin-bottom: 0; line-height: 1.6;">
                                This article was written by {{ $blog->getAuthorName() }}. Our team of experts shares insights and best practices to help you stay ahead.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Social Share --}}
                <div style="display: flex; gap: 1rem; align-items: center; margin-bottom: 3rem;">
                    <span style="color: var(--dn-text-muted);">Share:</span>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" target="_blank" class="share-btn" title="Share on Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($blog->title) }}" target="_blank" class="share-btn" title="Share on Twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->url()) }}" target="_blank" class="share-btn" title="Share on LinkedIn">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    <a href="mailto:?subject={{ urlencode($blog->title) }}&body={{ urlencode(request()->url()) }}" class="share-btn" title="Share via Email">
                        <i class="fas fa-envelope"></i>
                    </a>
                </div>

                {{-- Related Posts --}}
                @php
                    $related = $blog->getRelatedPosts(3);
                @endphp

                @if($related->count() > 0)
                    <div style="margin-top: 3rem;">
                        <h3 style="color: var(--dn-gold); font-family: 'Playfair Display'; font-size: 1.5rem; margin-bottom: 1.5rem;">
                            Related Articles
                        </h3>

                        <div class="row g-4">
                            @foreach($related as $relatedPost)
                                <div class="col-md-6">
                                    <div class="card-luxury" style="height: 100%;">
                                        <h6 style="color: var(--dn-gold); font-family: 'Playfair Display'; margin-bottom: 0.75rem;">
                                            {{ $relatedPost->title }}
                                        </h6>
                                        <p style="color: var(--dn-text-muted); font-size: 0.9rem; margin-bottom: 1rem;">
                                            <i class="fas fa-calendar me-1"></i>{{ $relatedPost->getPublishedDateFormatted() }}
                                        </p>
                                        <a href="{{ route('blog.detail', $relatedPost->slug) }}" class="gold-accent">
                                            Read Article <i class="fas fa-arrow-right ms-2"></i>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Other Blogs Section --}}
                @if($otherBlogs->count() > 0)
                    @livewire('other-blogs-component', ['blogs' => $otherBlogs])
                @endif
            </div>
        </div>
    </div>
</section>

{{-- CTA Section --}}
@include('components.cta')

@endsection

@push('styles')
<style>
    .share-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 0.35rem;
        background-color: rgba(201, 169, 110, 0.1);
        color: var(--dn-gold);
        text-decoration: none;
        transition: all 0.3s ease;
        border: 1px solid rgba(201, 169, 110, 0.2);
    }

    .share-btn:hover {
        background-color: var(--dn-gold);
        color: var(--dn-dark);
        border-color: var(--dn-gold);
    }

    .section-padding-lg {
        padding: 4rem 0;
    }
</style>
@endpush
