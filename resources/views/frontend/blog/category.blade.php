@extends('layouts.app')

@section('title', 'Blog: ' . $category->name)

@push('styles')
<style>
    .blog-hero {
        background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%);
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        color: #e8dcc8;
        padding: 60px 20px;
        text-align: center;
        position: relative;
        min-height: 300px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .blog-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(10, 10, 10, 0.75);
        z-index: 1;
    }

    .blog-hero-content {
        position: relative;
        z-index: 2;
    }

    .blog-hero h1 {
        font-family: 'Playfair Display', serif;
        font-size: 2.5rem;
        color: #C9A96E;
        margin-bottom: 1rem;
    }

    .blog-container {
        padding: 80px 20px;
    }

    .blog-wrapper {
        display: grid;
        grid-template-columns: 1fr 280px;
        gap: 3rem;
    }

    @media (max-width: 768px) {
        .blog-wrapper {
            grid-template-columns: 1fr;
        }
    }

    .blog-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.5rem;
    }

    .blog-card {
        background: #1a1a1a;
        border: 1px solid rgba(201, 169, 110, 0.2);
        border-radius: 0.5rem;
        padding: 1.5rem;
        overflow: hidden;
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .blog-card:hover {
        border-color: rgba(201, 169, 110, 0.4);
        box-shadow: 0 4px 12px rgba(201, 169, 110, 0.1);
    }

    .blog-card-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
        background: rgba(201, 169, 110, 0.1);
        display: none;
    }

    .blog-card-content {
        padding: 0;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .blog-card-meta {
        display: flex;
        gap: 1rem;
        font-size: 0.8rem;
        color: var(--dn-text-muted);
        margin-bottom: 1rem;
        flex-wrap: wrap;
        align-items: center;
    }

    .blog-card-meta span {
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }

    .blog-card-meta span:not(:last-child)::after {
        content: '•';
        margin-left: 1rem;
        opacity: 0.5;
    }

    .blog-card-title {
        font-size: 1.15rem;
        font-weight: 600;
        color: #e8dcc8;
        margin-bottom: 0;
        line-height: 1.35;
        font-family: 'Playfair Display', serif;
        flex-grow: 1;
    }

    .blog-card-excerpt {
        font-size: 0.9rem;
        color: #b8a898;
        line-height: 1.6;
        margin-bottom: 0;
        flex: 1;
        display: none;
    }

    .blog-card-footer {
        display: none;
        justify-content: space-between;
        align-items: center;
        padding-top: 1rem;
        border-top: 1px solid rgba(201, 169, 110, 0.2);
    }

    .blog-card-author {
        font-size: 0.85rem;
        color: var(--dn-text-muted);
    }

    .blog-card-link {
        color: #C9A96E;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .blog-card-link:hover {
        color: #e8dcc8;
    }

    /* Sidebar */
    .blog-sidebar {
        display: flex;
        flex-direction: column;
        gap: 2rem;
    }

    .sidebar-widget {
        background: rgba(201, 169, 110, 0.08);
        border: 1px solid rgba(201, 169, 110, 0.3);
        border-radius: 0.5rem;
        padding: 1.5rem;
    }

    .sidebar-widget h3 {
        color: #C9A96E;
        font-size: 1.1rem;
        margin-bottom: 1.5rem;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 0.08em;
    }

    .sidebar-categories a {
        display: block;
        color: #b8a898;
        text-decoration: none;
        padding: 0.7rem 0;
        border-bottom: 1px solid rgba(201, 169, 110, 0.1);
        transition: all 0.3s ease;
        font-size: 0.95rem;
    }

    .sidebar-categories a:last-child {
        border-bottom: none;
    }

    .sidebar-categories a:hover,
    .sidebar-categories a.active {
        color: #C9A96E;
        padding-left: 0.5rem;
    }

    .pagination {
        margin-top: 3rem;
        display: flex;
        justify-content: center;
        gap: 0.5rem;
    }

    .pagination a,
    .pagination span {
        color: #b8a898;
        text-decoration: none;
        padding: 0.5rem 0.75rem;
        border: 1px solid rgba(201, 169, 110, 0.3);
        border-radius: 0.3rem;
        transition: all 0.3s ease;
    }

    .pagination a:hover {
        border-color: #C9A96E;
        color: #C9A96E;
    }

    .pagination .active span {
        background: #C9A96E;
        color: #0a0a0a;
        border-color: #C9A96E;
    }

    .pagination .disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .no-blogs {
        text-align: center;
        padding: 3rem;
        color: var(--dn-text-muted);
        grid-column: 1 / -1;
    }

    .no-blogs i {
        font-size: 3rem;
        color: #C9A96E;
        margin-bottom: 1rem;
        display: block;
        opacity: 0.5;
    }

    @media (max-width: 1024px) {
        .blog-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .blog-grid {
            grid-template-columns: 1fr;
        }

        .blog-card {
            padding: 1.25rem;
        }

        .blog-card-title {
            font-size: 1rem;
        }

        .blog-wrapper {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')

{{-- Hero Section --}}
<div class="blog-hero">
    <div class="blog-hero-content">
        <div class="container">
            <h1>{{ $category->name }}</h1>
            <p style="font-size: 1.1rem; color: #b8a898; max-width: 600px; margin: 0 auto;">
                Insights and articles in {{ $category->name }}
            </p>
        </div>
    </div>
</div>

{{-- Blog Section --}}
<div class="blog-container">
    <div class="container">
        <div class="blog-wrapper">
            {{-- Main Content --}}
            <div>
                @if($blogs->count() > 0)
                    <div class="blog-grid">
                        @foreach($blogs as $blog)
                        <a href="{{ route('blog.detail', $blog->slug) }}" class="blog-card" style="text-decoration: none; color: inherit;">
                            @if($blog->thumbnail)
                            <img loading="lazy" src="{{ asset('storage/' . $blog->thumbnail) }}" alt="{{ $blog->title }}" class="blog-card-image">
                            @else
                            <div class="blog-card-image" style="background: rgba(201, 169, 110, 0.1); display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-image" style="font-size: 2rem; color: #C9A96E; opacity: 0.5;"></i>
                            </div>
                            @endif

                            <div class="blog-card-content">
                                <div class="blog-card-meta">
                                    <span>
                                        <i class="fas fa-calendar"></i>
                                        {{ $blog->getPublishedDateFormatted() }}
                                    </span>
                                    <span>
                                        <i class="fas fa-clock"></i>
                                        {{ $blog->getReadingTime() }} min
                                    </span>
                                </div>

                                <h3 class="blog-card-title">{{ $blog->title }}</h3>
                                
                                <p class="blog-card-excerpt">
                                    {{ $blog->getExcerpt(120) }}
                                </p>

                                <div class="blog-card-footer">
                                    <span class="blog-card-author">
                                        <i class="fas fa-user" style="margin-right: 0.3rem;"></i>
                                        {{ $blog->getAuthorName() }}
                                    </span>
                                    <span class="blog-card-link">
                                        Read More <i class="fas fa-arrow-right" style="margin-left: 0.5rem;"></i>
                                    </span>
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>

                    {{-- Pagination --}}
                    @if($blogs->hasPages())
                    <div class="pagination">
                        {{-- Previous Page Link --}}
                        @if ($blogs->onFirstPage())
                            <span class="disabled">← Previous</span>
                        @else
                            <a href="{{ $blogs->previousPageUrl() }}">← Previous</a>
                        @endif

                        {{-- Pagination Elements --}}
                        @foreach ($blogs->getUrlRange(1, $blogs->lastPage()) as $page => $url)
                            @if ($page == $blogs->currentPage())
                                <span class="active"><span>{{ $page }}</span></span>
                            @else
                                <a href="{{ $url }}">{{ $page }}</a>
                            @endif
                        @endforeach

                        {{-- Next Page Link --}}
                        @if ($blogs->hasMorePages())
                            <a href="{{ $blogs->nextPageUrl() }}">Next →</a>
                        @else
                            <span class="disabled">Next →</span>
                        @endif
                    </div>
                    @endif
                @else
                    <div class="no-blogs">
                        <i class="fas fa-inbox"></i>
                        <h3>No Blog Posts in {{ $category->name }}</h3>
                        <p>Check back soon for articles in this category.</p>
                    </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <aside class="blog-sidebar">
                {{-- Categories Widget --}}
                <div class="sidebar-widget">
                    <h3><i class="fas fa-folder-open me-2"></i>Categories</h3>
                    <div class="sidebar-categories">
                        <a href="{{ route('blog.index') }}">
                            All Posts
                        </a>
                        @foreach($categories as $cat)
                        <a href="{{ route('blog.category', $cat->slug) }}" class="@if($category->id == $cat->id) active @endif">
                            {{ $cat->name }}
                        </a>
                        @endforeach
                    </div>
                </div>
            </aside>
        </div>
    </div>
</div>

@endsection
