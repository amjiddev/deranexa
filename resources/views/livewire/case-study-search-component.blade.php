<div class="case-study-search-wrapper">
    {{-- Search/Filter Bar --}}
    <div style="background: rgba(201, 169, 110, 0.05); border: 1px solid rgba(201, 169, 110, 0.2); border-radius: 0.5rem; padding: 1.5rem; margin-bottom: 2rem;">
        <div style="display: flex; gap: 1rem; align-items: center; flex-wrap: wrap;">
            <div style="position: relative; flex: 1; min-width: 250px;">
                <input 
                    type="text" 
                    class="form-control" 
                    wire:model.live.debounce.500ms="search"
                    placeholder="Search case studies..."
                    style="background-color: rgba(201, 169, 110, 0.05); border: 1px solid rgba(201, 169, 110, 0.2); color: var(--dn-text); width: 100%; padding-right: 2.5rem;">
                @if($search !== '')
                    <button 
                        class="btn-search-clear" 
                        wire:click="clearSearch"
                        type="button"
                        title="Clear search"
                        style="position: absolute; right: 0.75rem; top: 50%; transform: translateY(-50%); background: none; border: none; color: #C9A96E; cursor: pointer; font-size: 1.2rem; padding: 0.25rem 0.5rem; transition: all 0.3s ease; display: flex; align-items: center; justify-content: center; height: 36px; width: 36px; z-index: 10;">
                        <i class="fas fa-times"></i>
                    </button>
                @endif
            </div>
            <button class="btn btn-gold" type="button" style="white-space: nowrap;">
                <i class="fas fa-search"></i> Search
            </button>
        </div>
    </div>

    {{-- Case Studies Grid --}}
    <div class="row g-4">
        @forelse($caseStudies as $caseStudy)
            <div class="col-lg-4 col-md-6">
                <div class="case-study-card-wrapper">
                    {{-- Image with Overlay --}}
                    <div class="case-study-image">
                        @if($caseStudy->thumbnail)
                            <img loading="lazy" src="{{ asset('storage/' . $caseStudy->thumbnail) }}" alt="{{ $caseStudy->title }}">
                        @else
                            <div style="display: flex; align-items: center; justify-content: center; color: var(--dn-text-muted); height: 100%;">
                                <i class="fas fa-briefcase fa-2x"></i>
                            </div>
                        @endif
                        
                        {{-- Overlay Content --}}
                        <div class="case-study-overlay-content">
                            <div class="overlay-inner">
                                <p class="overlay-label">{{ $caseStudy->industry }}</p>
                                <h3 class="overlay-title">{{ Str::limit($caseStudy->title, 65) }}</h3>
                            </div>
                            <div class="overlay-button">
                                <a href="{{ route('case-studies.show', $caseStudy->slug) }}" class="case-study-btn">
                                    View Case Study <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info" style="background-color: rgba(201, 169, 110, 0.1); border: 1px solid rgba(201, 169, 110, 0.3); color: var(--dn-text);">
                    <i class="fas fa-info-circle me-2"></i>No case studies found.
                </div>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($caseStudies->hasPages())
        <div style="margin-top: 2rem; display: flex; justify-content: center;">
            {{ $caseStudies->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>

@push('styles')
<style>
    {{-- Clear Button Styles --}}
    .btn-search-clear:hover {
        color: #e8dcc8 !important;
        transform: translateY(-50%) scale(1.2) !important;
    }

    /* Case Study Card Hover Effects */
    .case-study-card-wrapper {
        position: relative;
        display: flex;
        flex-direction: column;
        height: 100%;
        overflow: hidden;
        border: 1px solid rgba(201, 169, 110, 0.2);
        border-radius: 0.5rem;
        transition: all 0.3s ease;
    }

    .case-study-card-wrapper:hover {
        border-color: rgba(201, 169, 110, 0.5);
        box-shadow: 0 10px 30px rgba(201, 169, 110, 0.1);
    }

    .case-study-image {
        position: relative;
        height: 250px;
        background-color: #2a2a2a;
        overflow: hidden;
        flex: 1;
    }

    .case-study-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .case-study-card-wrapper:hover .case-study-image img {
        transform: scale(1.05);
    }

    .case-study-overlay-content {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(to bottom, rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.8));
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 2rem;
        color: white;
        opacity: 0;
        transition: opacity 0.3s ease;
        pointer-events: none;
    }

    .case-study-card-wrapper:hover .case-study-overlay-content {
        opacity: 1;
        pointer-events: auto;
    }

    .overlay-label {
        margin: 0;
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .overlay-title {
        color: white;
        font-family: 'Playfair Display', serif;
        font-size: 1.6rem;
        line-height: 1.3;
        margin: 0.5rem 0 1rem 0;
    }

    .overlay-description {
        color: rgba(255, 255, 255, 0.95);
        font-size: 0.95rem;
        line-height: 1.6;
        margin: 0;
    }

    .overlay-button {
        display: flex;
        justify-content: flex-start;
    }

    .case-study-btn {
        color: white;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 1rem;
        border: 2px solid white;
        padding: 0.75rem 1.75rem;
        border-radius: 0.35rem;
        transition: all 0.3s ease;
    }

    .case-study-btn:hover {
        background-color: white !important;
        color: #000 !important;
    }

    @media (max-width: 768px) {
        .case-study-image {
            height: 220px;
        }

        .overlay-title {
            font-size: 1.3rem;
        }

        .case-study-btn {
            padding: 0.6rem 1.2rem;
            font-size: 0.9rem;
        }
    }
</style>
@endpush
