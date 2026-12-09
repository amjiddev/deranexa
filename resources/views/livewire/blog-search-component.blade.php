<div class="blog-search-wrapper">
    <div class="row g-4">
        {{-- Sidebar (Desktop) / Filters (Mobile Dropdown) --}}
        <div class="col-lg-3">
            {{-- Mobile/Tablet Dropdown Filters --}}
            <div class="mobile-filters-dropdown d-lg-none mb-4">
                <button class="btn btn-gold w-100" type="button" data-bs-toggle="collapse" data-bs-target="#mobileFilters" aria-expanded="false" aria-controls="mobileFilters">
                    <i class="fas fa-search me-2"></i>Search
                    <i class="fas fa-chevron-down float-end mt-1"></i>
                </button>
                
                <div class="collapse mt-3" id="mobileFilters">
                    <div style="background-color: #1a1a1a; border: 1px solid rgba(201, 169, 110, 0.2); border-radius: 0.5rem; padding: 1.5rem;">
                        {{-- Search --}}
                        <h6 class="gold-accent mb-3" style="font-family: 'Playfair Display'; font-weight: 700; text-transform: uppercase;">
                            <i class="fas fa-search me-2"></i>Search
                        </h6>
                        <div class="search-input-wrapper" style="position: relative;">
                            <input 
                                type="text" 
                                class="form-control" 
                                wire:model.live.debounce.500ms="search"
                                placeholder="Search articles..."
                                style="background-color: rgba(201, 169, 110, 0.05); border-color: rgba(201, 169, 110, 0.2); color: var(--dn-text); padding-right: 2.5rem;">
                            @if($search !== '')
                                <button 
                                    class="btn-search-clear-blog" 
                                    wire:click="$set('search', '')"
                                    type="button"
                                    title="Clear search"
                                    style="position: absolute; right: 0.75rem; top: 50%; transform: translateY(-50%); background: none; border: none; color: #C9A96E; cursor: pointer; font-size: 1rem; padding: 0.25rem 0.5rem; transition: all 0.3s ease; display: flex; align-items: center; justify-content: center; height: 32px; width: 32px; z-index: 10;">
                                    <i class="fas fa-times"></i>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Desktop Sidebar --}}
            <div class="desktop-sidebar d-none d-lg-block" style="background-color: #1a1a1a; border: 1px solid rgba(201, 169, 110, 0.2); border-radius: 0.5rem; padding: 1.5rem; position: sticky; top: 20px;">
                {{-- Search --}}
                <h6 class="gold-accent mb-3" style="font-family: 'Playfair Display'; font-weight: 700; text-transform: uppercase;">
                    <i class="fas fa-search me-2"></i>Search
                </h6>
                <div class="search-input-wrapper" style="position: relative;">
                    <input 
                        type="text" 
                        class="form-control blog-search-input" 
                        wire:model.live.debounce.500ms="search"
                        placeholder="Search articles..."
                        style="background-color: rgba(201, 169, 110, 0.05); border-color: rgba(201, 169, 110, 0.2); color: var(--dn-text); padding-right: 2.5rem;">
                    @if($search !== '')
                        <button 
                            class="btn-search-clear-blog" 
                            wire:click="$set('search', '')"
                            type="button"
                            title="Clear search"
                            style="position: absolute; right: 0.75rem; top: 50%; transform: translateY(-50%); background: none; border: none; color: #C9A96E; cursor: pointer; font-size: 1rem; padding: 0.25rem 0.5rem; transition: all 0.3s ease; display: flex; align-items: center; justify-content: center; height: 32px; width: 32px; z-index: 10;">
                            <i class="fas fa-times"></i>
                        </button>
                    @endif
                </div>
            </div>
        </div>

        {{-- Main Content --}}
        <div class="col-lg-9">
            {{-- Results Count --}}
            <div class="mb-3">
                <p class="mb-0" style="color: #C9A96E;">
                    <i class="fas fa-list me-2"></i>Showing {{ $blogs->count() }} articles
                </p>
            </div>

            {{-- Loading State --}}
            <div wire:loading class="alert alert-info">
                <i class="fas fa-spinner fa-spin me-2"></i>Loading articles...
            </div>

            {{-- Blog Grid --}}
            <div class="row g-4" id="blog-container">
                @forelse($blogs as $blog)
                    <div class="col-lg-4 col-md-6 col-sm-12 blog-item">
                        <a href="{{ route('blog.detail', $blog->slug) }}" class="blog-card-wrapper">
                            {{-- Image with Overlay --}}
                            <div class="blog-image">
                                @if($blog->getThumbnailUrl())
                                    <img loading="lazy" src="{{ $blog->getThumbnailUrl() }}" alt="{{ $blog->title }}" loading="lazy">
                                @else
                                    <div class="blog-image-placeholder">
                                        <i class="fas fa-newspaper"></i>
                                    </div>
                                @endif

                                {{-- Title Overlay (visible by default) --}}
                                <div class="blog-title-overlay">
                                    <h3>{{ $blog->title }}</h3>
                                </div>

                                {{-- Hover Overlay (visible on hover) --}}
                                <div class="blog-hover-overlay">
                                    @if($blog->category)
                                        <div class="blog-hover-category">{{ $blog->category->name }}</div>
                                    @endif
                                    <h3 class="blog-hover-title">{{ $blog->title }}</h3>
                                    <p class="blog-hover-description">
                                        {!! \Str::limit(strip_tags($blog->description ?? $blog->content ?? ''), 250) !!}
                                    </p>
                                    <button class="blog-read-more-btn-hover">
                                        Read More <i class="fas fa-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-warning" role="alert">
                            <i class="fas fa-info-circle me-2"></i>No articles found. Try adjusting your search or filters.
                        </div>
                    </div>
                @endforelse
            </div>

            {{-- Show More / Show Less Buttons --}}
            @if($blogs->count() > 3)
            <div class="text-center mt-4" id="blog-pagination-controls">
                <button id="blog-show-more-btn" class="btn btn-gold" style="margin-right: 1rem;">
                    <i class="fas fa-chevron-down me-2"></i>Show More
                </button>
                <button id="blog-show-less-btn" class="btn btn-outline-gold" style="display: none;">
                    <i class="fas fa-chevron-up me-2"></i>Show Less
                </button>
            </div>
            @endif
        </div>
    </div>
</div>

@push('styles')
<style>
    {{-- Search Clear Button Styles --}}
    .btn-search-clear-blog:hover {
        color: #e8dcc8 !important;
        transform: translateY(-50%) scale(1.2) !important;
    }

    .mobile-filters-dropdown .btn-gold {
        text-align: left;
        position: relative;
    }

    .mobile-filters-dropdown .btn-gold .fa-chevron-down {
        transition: transform 0.3s ease;
    }

    .mobile-filters-dropdown .btn-gold[aria-expanded="true"] .fa-chevron-down {
        transform: rotate(180deg);
    }

    .blog-card-wrapper {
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
        min-height: 420px;
    }

    .blog-card-wrapper:hover {
        border-color: rgba(201, 169, 110, 0.5);
        box-shadow: 0 10px 30px rgba(201, 169, 110, 0.1);
    }

    .blog-image {
        position: relative;
        height: 100%;
        background-color: #2a2a2a;
        overflow: hidden;
        flex-shrink: 0;
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .blog-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease, filter 0.3s ease;
    }

    .blog-card-wrapper:hover .blog-image img {
        transform: scale(1.05);
        filter: blur(3px);
    }

    .blog-image-placeholder {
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
    .blog-title-overlay {
        position: absolute;
        top: 1.5rem;
        left: 1.5rem;
        right: 1.5rem;
        text-align: left;
        z-index: 2;
        opacity: 1;
        transition: opacity 0.3s ease;
    }

    .blog-card-wrapper:hover .blog-title-overlay {
        opacity: 0;
    }

    .blog-title-overlay h3 {
        font-weight: 600;
        color: white;
        margin: 0;
        font-size: 1.15rem;
        line-height: 1.3;
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.6);
    }

    {{-- Hover overlay content (visible on hover) --}}
    .blog-hover-overlay {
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

    .blog-card-wrapper:hover .blog-hover-overlay {
        opacity: 1;
    }

    .blog-hover-category {
        display: inline-block;
        background-color: rgba(201, 169, 110, 0.3);
        color: var(--dn-gold);
        padding: 0.25rem 0.75rem;
        border-radius: 0.25rem;
        font-size: 0.75rem;
        text-transform: uppercase;
        margin-bottom: 0.75rem;
    }

    .blog-hover-title {
        font-family: 'Playfair Display', serif;
        font-weight: 600;
        color: #C9A96E;
        margin: 0 0 0.75rem 0;
        font-size: 1.15rem;
        line-height: 1.3;
    }

    .blog-hover-description {
        font-size: 0.85rem;
        color: rgba(255, 255, 255, 0.9);
        line-height: 1.5;
        margin: 0 0 0.75rem 0;
        flex-grow: 1;
    }

    .blog-read-more-btn-hover {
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

    .blog-read-more-btn-hover:hover {
        background: #138496;
        transform: translateY(-2px);
    }

    @media (max-width: 1024px) {
        .blog-card-wrapper {
            min-height: 380px;
        }
    }

    @media (max-width: 768px) {
        .blog-card-wrapper {
            min-height: 320px;
        }

        .blog-title-overlay {
            top: 1rem;
            left: 1rem;
            right: 1rem;
        }

        .blog-title-overlay h3 {
            font-size: 1rem;
        }

        .blog-hover-overlay {
            padding: 1rem;
        }

        .blog-hover-title {
            font-size: 1rem;
        }

        .blog-hover-description {
            font-size: 0.8rem;
        }
    }

    @media (max-width: 360px) {
        .blog-card-wrapper {
            min-height: 280px;
        }

        .blog-title-overlay {
            top: 0.75rem;
            left: 0.75rem;
            right: 0.75rem;
        }

        .blog-title-overlay h3 {
            font-size: 0.9rem;
        }

        .blog-hover-title {
            font-size: 0.9rem;
        }

        .blog-hover-description {
            font-size: 0.75rem;
        }

        .blog-read-more-btn-hover {
            padding: 0.5rem 1rem;
            font-size: 0.85rem;
        }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    initializeBlogPagination();
});

// Re-initialize pagination when Livewire updates the component (Livewire 3 syntax)
document.addEventListener('livewire:navigated', function() {
    initializeBlogPagination();
});

// Also listen for Livewire component updates
if (typeof Livewire !== 'undefined') {
    Livewire.hook('morph.updated', ({el, component}) => {
        if (el.id === 'blog-container') {
            setTimeout(() => initializeBlogPagination(), 100);
        }
    });
}

function initializeBlogPagination() {
    const blogContainer = document.getElementById('blog-container');
    if (!blogContainer) return;

    const blogItems = Array.from(blogContainer.querySelectorAll('.blog-item'));
    const showMoreBtn = document.getElementById('blog-show-more-btn');
    const showLessBtn = document.getElementById('blog-show-less-btn');
    const itemsPerPage = 3;
    let currentlyVisible = itemsPerPage;

    // If there are 3 or fewer items, show them all and hide pagination
    if (blogItems.length <= itemsPerPage) {
        blogItems.forEach(item => item.style.display = 'block');
        if (showMoreBtn) showMoreBtn.style.display = 'none';
        if (showLessBtn) showLessBtn.style.display = 'none';
        return;
    }

    function updateBlogVisibility() {
        blogItems.forEach((item, index) => {
            if (index < currentlyVisible) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });

        // Update button visibility
        if (currentlyVisible >= blogItems.length) {
            if (showMoreBtn) showMoreBtn.style.display = 'none';
            if (showLessBtn) showLessBtn.style.display = 'inline-block';
        } else {
            if (showMoreBtn) showMoreBtn.style.display = 'inline-block';
            if (showLessBtn) showLessBtn.style.display = 'none';
        }
    }

    // Remove old event listeners
    if (showMoreBtn) {
        const newShowMoreBtn = showMoreBtn.cloneNode(true);
        showMoreBtn.parentNode.replaceChild(newShowMoreBtn, showMoreBtn);
        
        newShowMoreBtn.addEventListener('click', function() {
            currentlyVisible += itemsPerPage;
            updateBlogVisibility();
        });
    }

    if (showLessBtn) {
        const newShowLessBtn = showLessBtn.cloneNode(true);
        showLessBtn.parentNode.replaceChild(newShowLessBtn, showLessBtn);
        
        newShowLessBtn.addEventListener('click', function() {
            currentlyVisible = itemsPerPage;
            updateBlogVisibility();
            blogContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    }

    // Initial update
    updateBlogVisibility();
}
</script>
@endpush
