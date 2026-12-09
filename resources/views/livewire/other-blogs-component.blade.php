<div style="margin-top: 4rem;">
    <h3 style="color: var(--dn-gold); font-family: 'Playfair Display'; font-size: 1.5rem; margin-bottom: 1.5rem;">
        <i class="fas fa-newspaper me-2"></i>Other Blogs
    </h3>

    {{-- Blogs Grid - 2 per row --}}
    <div class="row g-4 mb-4">
        @foreach($displayedBlogs as $otherBlog)
            <div class="col-lg-6">
                <a href="{{ route('blog.detail', $otherBlog['slug']) }}" class="other-blog-wrapper">
                    {{-- Image with Overlay --}}
                    <div class="other-blog-image">
                        @if($otherBlog['thumbnail'])
                            <img loading="lazy" src="{{ asset('storage/' . $otherBlog['thumbnail']) }}" 
                                 alt="{{ $otherBlog['title'] }}" 
                                 loading="lazy">
                        @else
                            <div class="other-blog-image-placeholder">
                                <i class="fas fa-newspaper"></i>
                            </div>
                        @endif

                        {{-- Title Overlay (visible by default) --}}
                        <div class="other-blog-title-overlay">
                            <h3>{{ $otherBlog['title'] }}</h3>
                        </div>

                        {{-- Hover Overlay (visible on hover) --}}
                        <div class="other-blog-hover-overlay">
                            <h3 class="other-blog-hover-title">{{ $otherBlog['title'] }}</h3>
                            <p class="other-blog-hover-description">
                                {!! \Str::limit(strip_tags($otherBlog['description'] ?? ''), 250) !!}
                            </p>
                            <p class="other-blog-hover-meta">
                                <i class="fas fa-calendar me-1"></i>
                                {{ \Carbon\Carbon::parse($otherBlog['published_date'])->format('M d, Y') }}
                            </p>
                            <button class="other-blog-read-more-hover">
                                Read More <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    {{-- Pagination Controls --}}
    <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-top: 2rem;">
        @if($showMore)
            <button wire:click="showMore" style="background-color: var(--dn-gold); color: var(--dn-dark); border: none; padding: 0.75rem 2rem; border-radius: 0.35rem; font-weight: 600; cursor: pointer; font-size: 0.95rem; transition: all 0.3s ease; display: inline-flex; align-items: center; gap: 0.5rem;">
                <i class="fas fa-chevron-down"></i>Show More ({{ $remainingBlogs }} more)
            </button>
        @endif

        @if($showLess)
            <button wire:click="showLess" style="background-color: rgba(201, 169, 110, 0.15); color: var(--dn-gold); border: 1px solid var(--dn-gold); padding: 0.75rem 2rem; border-radius: 0.35rem; font-weight: 600; cursor: pointer; font-size: 0.95rem; transition: all 0.3s ease; display: inline-flex; align-items: center; gap: 0.5rem;">
                <i class="fas fa-chevron-up"></i>Show Less
            </button>
        @endif
    </div>
</div>

@push('styles')
<style>
    .other-blog-wrapper {
        position: relative;
        display: flex;
        flex-direction: column;
        height: 100%;
        overflow: hidden;
        border: 1px solid rgba(201, 169, 110, 0.2);
        border-radius: 0.5rem;
        background-color: transparent;
        transition: all 0.3s ease;
        text-decoration: none;
        color: inherit;
        min-height: 380px;
    }

    .other-blog-wrapper:hover {
        border-color: rgba(201, 169, 110, 0.5);
        box-shadow: 0 10px 30px rgba(201, 169, 110, 0.1);
    }

    .other-blog-image {
        position: relative;
        height: 100%;
        background-color: #2a2a2a;
        overflow: hidden;
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .other-blog-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease, filter 0.3s ease;
    }

    .other-blog-wrapper:hover .other-blog-image img {
        transform: scale(1.05);
        filter: blur(3px);
    }

    .other-blog-image-placeholder {
        font-size: 3rem;
        color: var(--dn-gold);
        opacity: 0.3;
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    {{-- Title overlay on image (visible by default) --}}
    .other-blog-title-overlay {
        position: absolute;
        top: 1.5rem;
        left: 1.5rem;
        right: 1.5rem;
        text-align: left;
        z-index: 2;
        opacity: 1;
        transition: opacity 0.3s ease;
    }

    .other-blog-wrapper:hover .other-blog-title-overlay {
        opacity: 0;
    }

    .other-blog-title-overlay h3 {
        font-weight: 600;
        color: white;
        margin: 0;
        font-size: 1.15rem;
        line-height: 1.3;
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.6);
    }

    {{-- Hover overlay content (visible on hover) --}}
    .other-blog-hover-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.75);
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        justify-content: flex-end;
        padding: 1.5rem;
        opacity: 0;
        transition: opacity 0.3s ease;
        z-index: 3;
        text-align: left;
    }

    .other-blog-wrapper:hover .other-blog-hover-overlay {
        opacity: 1;
    }

    .other-blog-hover-title {
        font-family: 'Playfair Display', serif;
        font-weight: 600;
        color: #C9A96E;
        margin: 0 0 0.75rem 0;
        font-size: 1.15rem;
        line-height: 1.3;
    }

    .other-blog-hover-description {
        font-size: 0.85rem;
        color: rgba(255, 255, 255, 0.9);
        line-height: 1.5;
        margin: 0 0 0.5rem 0;
        flex-grow: 1;
    }

    .other-blog-hover-meta {
        font-size: 0.8rem;
        color: rgba(255, 255, 255, 0.8);
        margin: 0 0 0.75rem 0;
    }

    .other-blog-read-more-hover {
        background: #17a2b8;
        color: white;
        border: none;
        padding: 0.6rem 1.5rem;
        border-radius: 0.35rem;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        cursor: pointer;
    }

    .other-blog-read-more-hover:hover {
        background: #138496;
        transform: translateY(-2px);
    }

    @media (max-width: 1024px) {
        .other-blog-wrapper {
            min-height: 340px;
        }
    }

    @media (max-width: 768px) {
        .other-blog-wrapper {
            min-height: 300px;
        }

        .other-blog-title-overlay h3 {
            font-size: 1rem;
        }

        .other-blog-hover-title {
            font-size: 1rem;
        }
    }
</style>
@endpush
