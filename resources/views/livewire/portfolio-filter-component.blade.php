<div class="portfolio-filter-wrapper">
    {{-- Filters --}}
    <div class="row mb-4 g-3 align-items-center">
        {{-- Industry Filter --}}
        <div class="col-md-4">
            <select 
                class="form-select portfolio-filter-select" 
                wire:model.live="industry">
                <option value="">All Industries</option>
                @foreach($industries as $ind)
                    <option value="{{ $ind }}">{{ $ind }}</option>
                @endforeach
            </select>
        </div>

        {{-- Search --}}
        <div class="col-md-4">
            <div class="search-input-wrapper">
                <input 
                    type="text" 
                    class="form-control portfolio-filter-input" 
                    wire:model.live.debounce.500ms="search"
                    placeholder="Search case studies..."
                    id="portfolio-search-input">
                @if($search)
                    <button 
                        class="btn-search-clear" 
                        wire:click="$set('search', '')"
                        type="button"
                        title="Clear search">
                        <i class="fas fa-times"></i>
                    </button>
                @endif
            </div>
        </div>

        {{-- Sort --}}
        <div class="col-md-4">
            <select 
                class="form-select portfolio-filter-select" 
                wire:model.live="sort">
                <option value="latest">Latest First</option>
                <option value="oldest">Oldest First</option>
                <option value="featured">Featured</option>
            </select>
        </div>
    </div>

    {{-- Loading State --}}
    <div wire:loading class="alert alert-info">
        <i class="fas fa-spinner fa-spin me-2"></i>Loading case studies...
    </div>

    {{-- Portfolio Grid --}}
    <div class="row g-4" id="portfolio-container">
        @forelse($items as $index => $item)
            <div class="col-lg-4 col-md-6 portfolio-item" data-aos="fade-up">
                {{-- Case Study Card --}}
                <div class="portfolio-card case-study-card" style="text-decoration: none; color: inherit; display: block; height: 100%;">
                    {{-- Image Container --}}
                    @if($item->thumbnail)
                        <div class="portfolio-image">
                            <img loading="lazy" src="{{ asset('storage/' . $item->thumbnail) }}" 
                                 alt="{{ $item->title }}"
                                 loading="lazy">
                            
                            {{-- Title Overlay (visible by default) --}}
                            <div class="portfolio-title-overlay">
                                <h3>{{ $item->title }}</h3>
                            </div>

                            {{-- Hover Overlay (visible on hover) --}}
                            <div class="portfolio-hover-overlay">
                                <h3 class="portfolio-hover-overlay-title">{{ $item->title }}</h3>
                                @if($item->industry)
                                    <div class="portfolio-category-tag">{{ $item->industry }}</div>
                                @endif
                                <p class="portfolio-hover-overlay-description">
                                    {{ Str::limit(strip_tags($item->description), 250) }}
                                </p>
                                @if($item->hasDownloadFile())
                                    <p class="case-study-download-info">
                                        <i class="fas fa-file-pdf me-1"></i>PDF Available
                                    </p>
                                @endif
                                @if($item->website_url)
                                    <a href="{{ $item->website_url }}" target="_blank" rel="noopener noreferrer" class="portfolio-read-more-btn" style="text-decoration: none; color: white; display: inline-flex;">
                                        Visit Website <i class="fas fa-arrow-right"></i>
                                    </a>
                                @else
                                    <a href="{{ route('case-studies.show', $item->slug) }}" class="portfolio-read-more-btn" style="text-decoration: none; color: white; display: inline-flex;">
                                        Read Case Study <i class="fas fa-arrow-right"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="portfolio-image portfolio-image-placeholder">
                            <i class="fas fa-book"></i>
                            
                            {{-- Title Overlay (visible by default) --}}
                            <div class="portfolio-title-overlay">
                                <h3>{{ $item->title }}</h3>
                            </div>

                            {{-- Hover Overlay (visible on hover) --}}
                            <div class="portfolio-hover-overlay">
                                <h3 class="portfolio-hover-overlay-title">{{ $item->title }}</h3>
                                @if($item->industry)
                                    <div class="portfolio-category-tag">{{ $item->industry }}</div>
                                @endif
                                <p class="portfolio-hover-overlay-description">
                                    {{ Str::limit(strip_tags($item->description), 250) }}
                                </p>
                                @if($item->hasDownloadFile())
                                    <p class="case-study-download-info">
                                        <i class="fas fa-file-pdf me-1"></i>PDF Available
                                    </p>
                                @endif
                                @if($item->website_url)
                                    <a href="{{ $item->website_url }}" target="_blank" rel="noopener noreferrer" class="portfolio-read-more-btn" style="text-decoration: none; color: white; display: inline-flex;">
                                        Visit Website <i class="fas fa-arrow-right"></i>
                                    </a>
                                @else
                                    <a href="{{ route('case-studies.show', $item->slug) }}" class="portfolio-read-more-btn" style="text-decoration: none; color: white; display: inline-flex;">
                                        Read Case Study <i class="fas fa-arrow-right"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning" role="alert">
                    <i class="fas fa-info-circle me-2"></i>No case studies found. Try adjusting your filters.
                </div>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($items->hasPages())
    <div class="text-center mt-4">
        {{ $items->links() }}
    </div>
    @endif
</div>

@push('styles')
<style>
    {{-- Portfolio Filter Styles --}}
    .portfolio-filter-wrapper {
        margin-bottom: 2rem;
    }

    {{-- Custom Select Styling with Dark Background --}}
    .portfolio-filter-select {
        background-color: #0a0a0a !important;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23C9A96E' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e") !important;
        background-repeat: no-repeat !important;
        background-position: right 0.75rem center !important;
        background-size: 16px 12px !important;
        padding-right: 2.5rem !important;
        border: 2px solid #C9A96E !important;
        color: #e8dcc8 !important;
        border-radius: 0.375rem;
        font-size: 1rem;
        padding: 0.6rem 0.75rem;
        transition: all 0.3s ease;
        min-height: 44px;
        appearance: none !important;
        -webkit-appearance: none !important;
        -moz-appearance: none !important;
    }

    .portfolio-filter-select:hover {
        background-color: #1a1a1a !important;
        border-color: #e8dcc8 !important;
    }

    .portfolio-filter-select:focus {
        background-color: #1a1a1a !important;
        border-color: #e8dcc8 !important;
        box-shadow: 0 0 0 3px rgba(201, 169, 110, 0.25) !important;
        outline: none !important;
    }

    .portfolio-filter-select option {
        background-color: #0a0a0a !important;
        color: #e8dcc8 !important;
        padding: 0.5rem !important;
    }

    .portfolio-filter-select option:hover,
    .portfolio-filter-select option:focus {
        background-color: #1a1a1a !important;
    }

    .portfolio-filter-select option:checked {
        background: #C9A96E !important;
        color: #1a1a1a !important;
    }

    {{-- Search Input Styling --}}
    .search-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .portfolio-filter-input {
        background-color: #0a0a0a !important;
        border: 2px solid #C9A96E !important;
        color: #e8dcc8 !important;
        border-radius: 0.375rem;
        padding: 0.6rem 2.5rem 0.6rem 0.75rem !important;
        font-size: 1rem;
        transition: all 0.3s ease;
        min-height: 44px;
    }

    .portfolio-filter-input::placeholder {
        color: rgba(232, 220, 200, 0.6) !important;
    }

    .portfolio-filter-input:hover {
        background-color: #1a1a1a !important;
        border-color: #e8dcc8 !important;
    }

    .portfolio-filter-input:focus {
        background-color: #1a1a1a !important;
        border-color: #e8dcc8 !important;
        box-shadow: 0 0 0 3px rgba(201, 169, 110, 0.25) !important;
        outline: none !important;
    }

    {{-- Search Clear Button --}}
    .btn-search-clear {
        position: absolute;
        right: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #C9A96E;
        cursor: pointer;
        font-size: 1rem;
        padding: 0.25rem 0.5rem;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        height: 32px;
        width: 32px;
        z-index: 10;
    }

    .btn-search-clear:hover {
        color: #e8dcc8;
        transform: translateY(-50%) scale(1.2);
    }

    {{-- Portfolio Card Container --}}
    .portfolio-card {
        background: var(--dn-card-bg);
        border: 1px solid var(--dn-border);
        border-radius: 0.5rem;
        transition: all 0.3s ease;
        cursor: pointer;
        text-decoration: none;
        color: inherit;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        height: 100%;
        min-height: 420px;
        position: relative;
    }

    .portfolio-card:hover {
        border-color: var(--dn-gold);
        box-shadow: 0 8px 24px rgba(201, 169, 110, 0.1);
    }

    .portfolio-card:hover .portfolio-image img {
        transform: scale(1.05);
        filter: blur(3px);
    }

    {{-- Portfolio Image Container --}}
    .portfolio-image {
        width: 100%;
        height: 100%;
        overflow: hidden;
        background: var(--dn-border);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        flex: 1;
    }

    .portfolio-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease, filter 0.3s ease;
    }

    .portfolio-image-placeholder {
        font-size: 3rem;
        color: var(--dn-gold);
        opacity: 0.3;
    }

    {{-- Title overlay on image (hidden by default, visible on hover) --}}
    .portfolio-title-overlay {
        position: absolute;
        top: 1.5rem;
        left: 1.5rem;
        right: 1.5rem;
        text-align: left;
        z-index: 2;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .portfolio-card:hover .portfolio-title-overlay {
        opacity: 1;
    }

    .portfolio-title-overlay h3 {
        font-weight: 600;
        color: white;
        margin: 0;
        font-size: 1.15rem;
        line-height: 1.3;
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.6);
    }

    {{-- Hover overlay content (visible on hover) --}}
    .portfolio-hover-overlay {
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

    .portfolio-card:hover .portfolio-hover-overlay {
        opacity: 1;
    }

    .portfolio-hover-overlay-title {
        font-family: 'Playfair Display', serif;
        font-weight: 600;
        color: #C9A96E;
        margin-bottom: 0.75rem;
        font-size: 1.15rem;
        line-height: 1.3;
    }

    .portfolio-category-tag {
        display: inline-block;
        background-color: rgba(201, 169, 110, 0.3);
        color: var(--dn-gold);
        padding: 0.25rem 0.75rem;
        border-radius: 0.25rem;
        font-size: 0.85rem;
        margin-bottom: 0.75rem;
    }

    .portfolio-hover-overlay-description {
        font-size: 0.85rem;
        color: rgba(255, 255, 255, 0.9);
        line-height: 1.5;
        margin-bottom: 0.5rem;
        flex-grow: 1;
    }

    .portfolio-client-name {
        font-size: 0.85rem;
        color: rgba(255, 255, 255, 0.9);
        margin-bottom: 0.75rem;
        font-weight: 500;
    }

    .portfolio-read-more-btn {
        background: #17a2b8;
        color: white;
        border: none;
        padding: 0.6rem 1.5rem;
        border-radius: 0.35rem;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        align-items: center;
        gap: 0.5rem;
        cursor: pointer;
    }

    .portfolio-read-more-btn:hover {
        background: #138496;
        transform: translateY(-2px);
        text-decoration: none !important;
        color: white !important;
    }

    {{-- Case Study Card Specific Styles --}}
    .case-study-card {
        position: relative;
    }

    .case-study-download-info {
        font-size: 0.85rem;
        color: rgba(255, 255, 255, 0.9);
        margin-bottom: 0.75rem;
        font-weight: 500;
        display: flex;
        align-items: center;
    }

    .case-study-card .portfolio-image-placeholder {
        background: linear-gradient(135deg, rgba(201, 169, 110, 0.1) 0%, rgba(201, 169, 110, 0.05) 100%);
    }

    @media (max-width: 768px) {
        .portfolio-card {
            min-height: 360px;
        }

        .portfolio-filter-select,
        .portfolio-filter-input {
            min-height: 40px !important;
            font-size: 0.95rem;
        }
    }
</style>
@endpush

@push('scripts')
<script>
// Livewire pagination is now handled automatically
</script>
@endpush

