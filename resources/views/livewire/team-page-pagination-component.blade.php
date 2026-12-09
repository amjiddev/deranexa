<div class="team-page-pagination-container">
    @if($displayingCount > 0)
        <div class="team-grid">
            @foreach($visibleMembers as $member)
            <div wire:key="team-page-member-{{ $member['id'] ?? $loop->index }}">
                <div class="team-card">
                    <div class="team-photo-container">
                        @if($member['photo'] ?? false)
                        <img loading="lazy" src="{{ asset('storage/' . $member['photo']) }}" alt="{{ $member['full_name'] ?? 'Team Member' }}" class="team-photo">
                        @else
                        <i class="fas fa-user team-photo-placeholder"></i>
                        @endif
                    </div>

                    <div class="team-info">
                        <div class="team-name">{{ $member['full_name'] ?? 'Team Member' }}</div>
                        <div class="team-position">{{ $member['position'] ?? 'Position' }}</div>

                        @if($member['bio'] ?? false)
                        <p class="team-bio">{{ \Str::limit($member['bio'], 80) }}</p>
                        @endif

                        @if(($member['email'] ?? false) || ($member['phone'] ?? false))
                        <div class="team-contact">
                            @if($member['email'] ?? false)
                            <a href="mailto:{{ $member['email'] }}">
                                <i class="fas fa-envelope me-2"></i>{{ $member['email'] }}
                            </a>
                            @endif
                            @if($member['phone'] ?? false)
                            <a href="tel:{{ $member['phone'] }}">
                                <i class="fas fa-phone me-2"></i>{{ $member['phone'] }}
                            </a>
                            @endif
                        </div>
                        @endif

                        @if($member['social_links'] ?? false)
                            @php 
                                $links = is_array($member['social_links']) ? $member['social_links'] : (is_string($member['social_links']) ? json_decode($member['social_links'], true) : null);
                            @endphp
                            @if($links && is_array($links))
                            <div class="team-socials">
                                @if($links['facebook'] ?? false)
                                    <a href="{{ $links['facebook'] }}" target="_blank" rel="noopener noreferrer" class="team-social-link" title="Facebook">
                                        <i class="fab fa-facebook"></i>
                                    </a>
                                @endif
                                @if($links['twitter'] ?? false)
                                    <a href="{{ $links['twitter'] }}" target="_blank" rel="noopener noreferrer" class="team-social-link" title="Twitter">
                                        <i class="fab fa-twitter"></i>
                                    </a>
                                @endif
                                @if($links['linkedin'] ?? false)
                                    <a href="{{ $links['linkedin'] }}" target="_blank" rel="noopener noreferrer" class="team-social-link" title="LinkedIn">
                                        <i class="fab fa-linkedin"></i>
                                    </a>
                                @endif
                                @if($links['instagram'] ?? false)
                                    <a href="{{ $links['instagram'] }}" target="_blank" rel="noopener noreferrer" class="team-social-link" title="Instagram">
                                        <i class="fab fa-instagram"></i>
                                    </a>
                                @endif
                            </div>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Pagination Buttons --}}
        <div style="display: flex; gap: 1rem; justify-content: center; margin-top: 3rem; flex-wrap: wrap;">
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
        <div class="no-team">
            <i class="fas fa-inbox"></i>
            <h3>No Team Members Available</h3>
            <p>Team members will be available soon.</p>
        </div>
    @endif
</div>

@push('styles')
<style>
    .team-page-pagination-container {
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
</style>
@endpush
