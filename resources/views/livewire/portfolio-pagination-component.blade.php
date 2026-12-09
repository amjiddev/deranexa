<div class="portfolio-pagination-container">
    @if(count($visiblePortfolios) > 0)
        <div class="row g-4">
            @foreach($visiblePortfolios as $portfolio)
                <div class="col-md-6 col-lg-4" wire:key="portfolio-{{ $portfolio['id'] ?? $loop->index }}">
                    {{-- Card --}}
                    <div style="background: var(--dn-card-bg); border: 1px solid rgba(201, 169, 110, 0.2); border-radius: 0.5rem; overflow: hidden; transition: all 0.3s ease; cursor: pointer;" class="card-luxury">
                        
                        {{-- Image Container --}}
                        <div style="position: relative; width: 100%; height: 250px; overflow: hidden; background: rgba(201, 169, 110, 0.1);">
                            @if($portfolio['thumbnail'] ?? false)
                                <img loading="lazy" src="{{ asset('storage/' . $portfolio['thumbnail']) }}" alt="{{ $portfolio['title'] ?? 'Portfolio' }}" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease;">
                            @else
                                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: rgba(201, 169, 110, 0.05);">
                                    <i class="fas fa-images" style="font-size: 3rem; color: rgba(201, 169, 110, 0.3);"></i>
                                </div>
                            @endif

                            {{-- Overlay --}}
                            <div style="position: absolute; inset: 0; background: linear-gradient(135deg, rgba(0,0,0,0.8) 0%, rgba(201,169,110,0.3) 100%); opacity: 0; transition: opacity 0.3s ease; display: flex; align-items: center; justify-content: center;">
                                <a href="{{ route('portfolio.detail', $portfolio['slug'] ?? '#') }}" class="btn btn-gold btn-sm">
                                    View Project
                                </a>
                            </div>
                        </div>

                        {{-- Content --}}
                        <div style="padding: 1.5rem;">
                            {{-- Category Badge --}}
                            @if($portfolio['category_id'] ?? false)
                                @php
                                    $category = \App\Models\Category::find($portfolio['category_id']);
                                @endphp
                                @if($category)
                                    <span style="display: inline-block; background-color: rgba(201, 169, 110, 0.2); color: var(--dn-gold); padding: 0.35rem 0.75rem; border-radius: 0.25rem; font-size: 0.8rem; margin-bottom: 0.75rem; text-transform: uppercase; font-weight: 600;">
                                        {{ $category->name }}
                                    </span>
                                @endif
                            @endif

                            {{-- Title --}}
                            <h5 style="color: var(--dn-gold); font-family: 'Playfair Display'; margin-bottom: 0.75rem; font-size: 1.25rem;">
                                {{ $portfolio['title'] ?? 'Portfolio Item' }}
                            </h5>

                            {{-- Description --}}
                            <p style="color: var(--dn-text-muted); margin-bottom: 1rem; line-height: 1.6; font-size: 0.95rem;">
                                {!! \Str::limit(strip_tags($portfolio['description'] ?? ''), 100) !!}
                            </p>

                            {{-- Link --}}
                            <a href="{{ route('portfolio.detail', $portfolio['slug'] ?? '#') }}" style="color: var(--dn-gold); font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem; text-decoration: none;">
                                View Case Study
                                <i class="fas fa-arrow-right"></i>
                            </a>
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
            Showing {{ $displayingCount }} of {{ $totalPortfolios }} portfolio items
        </p>
    @else
        <div class="alert alert-info" style="background-color: rgba(201, 169, 110, 0.1); border: 1px solid rgba(201, 169, 110, 0.3); color: var(--dn-text);">
            <i class="fas fa-info-circle me-2"></i>No portfolio projects available.
        </div>
    @endif
</div>

@push('styles')
<style>
    .portfolio-pagination-container {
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

    .card-luxury:hover img {
        transform: scale(1.05);
    }

    .card-luxury:hover [style*="opacity: 0"] {
        opacity: 1 !important;
    }
</style>
@endpush
