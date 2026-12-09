<div class="case-study-pagination-container">
    @if(count($visibleCaseStudies) > 0)
        <div class="row g-4">
            @foreach($visibleCaseStudies as $caseStudy)
                <div class="col-lg-6 col-md-6" wire:key="case-study-{{ $caseStudy['id'] ?? $loop->index }}">
                    <div class="case-study-card-wrapper">
                        {{-- Image with Overlay --}}
                        <div class="case-study-image">
                            @if($caseStudy['thumbnail'] ?? false)
                                <img loading="lazy" src="{{ asset('storage/' . $caseStudy['thumbnail']) }}" alt="{{ $caseStudy['title'] ?? 'Case Study' }}">
                            @else
                                <div style="display: flex; align-items: center; justify-content: center; color: var(--dn-text-muted); height: 100%;">
                                    <i class="fas fa-briefcase fa-2x"></i>
                                </div>
                            @endif
                            
                            {{-- Overlay Content --}}
                            <div class="case-study-overlay-content">
                                <div class="overlay-inner">
                                    <p class="overlay-label">{{ $caseStudy['industry'] ?? 'Case Study' }}</p>
                                    <h3 class="overlay-title">{{ $caseStudy['title'] ?? 'Case Study' }}</h3>
                                    <p class="overlay-description">{!! \Str::limit(strip_tags($caseStudy['description'] ?? ''), 130) !!}</p>
                                </div>
                                <div class="overlay-button">
                                    <a href="{{ route('case-studies.show', $caseStudy['slug'] ?? '#') }}" class="case-study-btn">
                                        View Case Study <i class="fas fa-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination Buttons --}}
        <div style="display: flex; gap: 1rem; justify-content: center; margin-top: 3rem;">
            @if($hasMore)
                <button 
                    wire:click="showMore" 
                    style="padding: 0.75rem 2rem; background-color: var(--dn-gold); color: var(--dn-dark); border: none; border-radius: 0.35rem; font-weight: 600; cursor: pointer; transition: all 0.3s ease; font-size: 1rem;"
                    class="btn-show-more"
                    onmouseover="this.style.opacity = '0.85';" 
                    onmouseout="this.style.opacity = '1';">
                    <i class="fas fa-chevron-down" style="margin-right: 0.5rem;"></i> Show More
                </button>
            @endif

            @if($displayingCount > $initialItemsToShow)
                <button 
                    wire:click="showLess" 
                    style="padding: 0.75rem 2rem; background-color: rgba(201, 169, 110, 0.2); color: var(--dn-gold); border: 1px solid var(--dn-gold); border-radius: 0.35rem; font-weight: 600; cursor: pointer; transition: all 0.3s ease; font-size: 1rem;"
                    class="btn-show-less"
                    onmouseover="this.style.backgroundColor = 'rgba(201, 169, 110, 0.4)';" 
                    onmouseout="this.style.backgroundColor = 'rgba(201, 169, 110, 0.2)';">
                    <i class="fas fa-chevron-up" style="margin-right: 0.5rem;"></i> Show Less
                </button>
            @endif
        </div>

        {{-- Items Count --}}
        <p style="text-align: center; color: var(--dn-text-muted); margin-top: 1.5rem; font-size: 0.9rem;">
            Showing {{ $displayingCount }} of {{ $totalCaseStudies }} case studies
        </p>
    @else
        <div class="alert alert-info" style="background-color: rgba(201, 169, 110, 0.1); border: 1px solid rgba(201, 169, 110, 0.3); color: var(--dn-text);">
            <i class="fas fa-info-circle me-2"></i>No case studies found.
        </div>
    @endif
</div>

@push('styles')
<style>
    .case-study-pagination-container {
        animation: fadeIn 0.3s ease-in;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    .btn-show-more:active,
    .btn-show-less:active {
        transform: scale(0.98);
    }

    .btn-show-more:hover {
        box-shadow: 0 4px 12px rgba(201, 169, 110, 0.3);
    }

    .btn-show-less:hover {
        background-color: rgba(201, 169, 110, 0.4) !important;
        box-shadow: 0 4px 12px rgba(201, 169, 110, 0.2);
    }

    .card-luxury {
        transition: all 0.3s ease;
    }

    .card-luxury:hover {
        border-color: rgba(201, 169, 110, 0.5);
        box-shadow: 0 10px 30px rgba(201, 169, 110, 0.1);
    }

    .card-luxury:hover img {
        transform: scale(1.05);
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
</style>
@endpush
