@props(['limit' => 8])

@php
    $teamMembers = \App\Models\Team::active()
        ->ordered()
        ->limit($limit)
        ->get();
@endphp

@if($teamMembers->count() > 0)
<section class="team-section" style="padding: 80px 20px;">
    <div class="container">
        <div style="text-align: center; margin-bottom: 3rem;">
            <h2 style="font-family: 'Playfair Display', serif; font-size: 2rem; color: var(--dn-gold); margin-bottom: 1rem;">
                Meet Our Team
            </h2>
            <p style="color: var(--dn-text-muted); max-width: 600px; margin: 0 auto;">
                Talented professionals dedicated to your success
            </p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 2rem;">
            @foreach($teamMembers as $member)
            <div style="background: var(--dn-card-bg); border: 1px solid var(--dn-border); border-radius: 0.5rem; overflow: hidden; transition: all 0.3s ease;"
                onmouseover="this.style.borderColor='var(--dn-gold)'; this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 40px rgba(201, 169, 110, 0.2)';"
                onmouseout="this.style.borderColor='var(--dn-border)'; this.style.transform='translateY(0)'; this.style.boxShadow='none';">

                <div style="width: 100%; height: 280px; background: var(--dn-border); display: flex; align-items: center; justify-content: center; overflow: hidden;">
                    @if($member->photo)
                    <img loading="lazy" src="{{ asset('storage/' . $member->photo) }}" alt="{{ $member->full_name }}"
                        style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                    <i class="fas fa-user" style="font-size: 4rem; color: var(--dn-gold); opacity: 0.5;"></i>
                    @endif
                </div>

                <div style="padding: 1.5rem;">
                    <div style="color: var(--dn-text); font-weight: 600; font-size: 1.2rem; margin-bottom: 0.3rem;">
                        {{ $member->full_name }}
                    </div>
                    <div style="color: var(--dn-gold); font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.8rem;">
                        {{ $member->position }}
                    </div>

                    @if($member->bio)
                    <p style="color: var(--dn-text-muted); font-size: 0.85rem; line-height: 1.5; margin-bottom: 1rem;">
                        {{ Str::limit($member->bio, 80) }}
                    </p>
                    @endif

                    @if($member->getAvailableSocialLinks())
                    <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                        @foreach($member->getAvailableSocialLinks() as $platform => $url)
                            <a href="{{ $url }}" target="_blank" rel="noopener noreferrer"
                                style="display: inline-flex; align-items: center; justify-content: center; width: 36px; height: 36px; border-radius: 50%; background: rgba(201, 169, 110, 0.2); color: var(--dn-gold); text-decoration: none; transition: all 0.3s ease; font-size: 0.9rem;"
                                onmouseover="this.style.background='var(--dn-gold)'; this.style.color='var(--dn-dark)';"
                                onmouseout="this.style.background='rgba(201, 169, 110, 0.2)'; this.style.color='var(--dn-gold)';"
                                title="{{ ucfirst($platform) }}">
                                @switch($platform)
                                    @case('facebook') <i class="fab fa-facebook"></i> @break
                                    @case('twitter') <i class="fab fa-twitter"></i> @break
                                    @case('linkedin') <i class="fab fa-linkedin"></i> @break
                                    @case('instagram') <i class="fab fa-instagram"></i> @break
                                @endswitch
                            </a>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        @if(\App\Models\Team::active()->count() > $limit)
        <div style="text-align: center; margin-top: 2rem;">
            <a href="{{ route('team') }}" style="display: inline-block; color: var(--dn-gold); text-decoration: none; font-weight: 600; padding: 0.75rem 1.5rem; border: 1px solid var(--dn-border); border-radius: 0.3rem; transition: all 0.3s ease;"
                onmouseover="this.style.background='var(--dn-gold)'; this.style.color='var(--dn-dark)';"
                onmouseout="this.style.background='transparent'; this.style.color='var(--dn-gold)';">
                View Full Team
            </a>
        </div>
        @endif
    </div>
</section>
@endif
