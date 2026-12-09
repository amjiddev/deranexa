<div class="team-pagination-container">
    @if(count($visibleMembers) > 0)
        <div class="row g-4">
            @foreach($visibleMembers as $member)
                <div class="col-lg-3 col-md-6" wire:key="team-member-{{ $member['id'] ?? $loop->index }}">
                    <div class="card-luxury text-center">
                        {{-- Team Member Photo --}}
                        @if($member['photo'] ?? false)
                            <img loading="lazy" src="{{ asset('storage/' . $member['photo']) }}" alt="{{ $member['full_name'] ?? $member['name'] ?? 'Team Member' }}"
                                 style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; margin-bottom: 1.5rem; border: 3px solid var(--dn-gold);">
                        @else
                            <div style="width: 150px; height: 150px; border-radius: 50%; background: rgba(201, 169, 110, 0.2); margin: 0 auto 1.5rem; display: flex; align-items: center; justify-content: center; border: 3px solid var(--dn-gold);">
                                <i class="fas fa-user fa-3x" style="color: var(--dn-gold);"></i>
                            </div>
                        @endif

                        {{-- Team Member Info --}}
                        <h5 style="color: var(--dn-gold); font-family: 'Playfair Display'; margin-bottom: 0.5rem;">
                            {{ $member['full_name'] ?? $member['name'] ?? 'Team Member' }}
                        </h5>
                        <p style="color: var(--dn-text-muted); margin-bottom: 1rem;">
                            {{ $member['position'] ?? 'Position' }}
                        </p>

                        {{-- Social Links --}}
                        @if($member['social_links'] ?? false)
                            @php 
                                $links = is_array($member['social_links']) ? $member['social_links'] : (is_string($member['social_links']) ? json_decode($member['social_links'], true) : null);
                            @endphp
                            @if($links && is_array($links))
                            <div style="display: flex; gap: 0.5rem; justify-content: center;">
                                @if($links['facebook'] ?? false)
                                    <a href="{{ $links['facebook'] }}" target="_blank" rel="noopener" class="social-icon" style="width: 30px; height: 30px;"><i class="fab fa-facebook-f" style="font-size: 0.8rem;"></i></a>
                                @endif
                                @if($links['twitter'] ?? false)
                                    <a href="{{ $links['twitter'] }}" target="_blank" rel="noopener" class="social-icon" style="width: 30px; height: 30px;"><i class="fab fa-twitter" style="font-size: 0.8rem;"></i></a>
                                @endif
                                @if($links['linkedin'] ?? false)
                                    <a href="{{ $links['linkedin'] }}" target="_blank" rel="noopener" class="social-icon" style="width: 30px; height: 30px;"><i class="fab fa-linkedin-in" style="font-size: 0.8rem;"></i></a>
                                @endif
                            </div>
                            @endif
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination Buttons --}}
        <div style="display: flex; gap: 1rem; justify-content: center; margin-top: 2.5rem;">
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

        {{-- Members Count --}}
        <p style="text-align: center; color: var(--dn-text-muted); margin-top: 1.5rem; font-size: 0.9rem;">
            Showing {{ $displayingCount }} of {{ $totalMembers }} team members
        </p>
    @else
        <div class="alert alert-info">No team members added yet</div>
    @endif
</div>

@push('styles')
<style>
    .team-pagination-container {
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

    .social-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        border-radius: 0.35rem;
        background-color: rgba(201, 169, 110, 0.1);
        color: var(--dn-gold);
        transition: all 0.3s ease;
        border: 1px solid rgba(201, 169, 110, 0.2);
        text-decoration: none;
    }

    .social-icon:hover {
        background-color: var(--dn-gold);
        color: var(--dn-dark);
        border-color: var(--dn-gold);
    }
</style>
@endpush
