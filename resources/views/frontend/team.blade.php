@extends('layouts.frontend')

@section('title', 'Our Team')

@push('styles')
<style>
    /* Opaque Navbar Override for Team Page */
    #mainNavbar {
        background-color: rgba(10, 10, 10, 0.95) !important;
        backdrop-filter: blur(10px);
        box-shadow: 0 2px 20px rgba(0, 0, 0, 0.5);
    }

    .team-container {
        padding: 80px 20px;
        background-color: var(--dn-dark);
    }

    .team-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 2rem;
        margin-top: 3rem;
    }

    .team-card {
        background: transparent;
        border: none;
        border-radius: 0;
        overflow: visible;
        transition: all 0.3s ease;
        text-align: center;
    }

    .team-card:hover {
        border-color: transparent;
        transform: translateY(-5px);
        box-shadow: none;
    }

    .team-photo-container {
        width: 200px;
        height: 200px;
        background: var(--dn-border);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        position: relative;
        margin: 0 auto 1.5rem;
        border-radius: 50%;
    }

    .team-photo {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
        border-radius: 50%;
    }

    .team-card:hover .team-photo {
        transform: scale(1.05);
    }

    .team-photo-placeholder {
        font-size: 4rem;
        color: var(--dn-gold);
        opacity: 0.5;
    }

    .team-info {
        padding: 0;
    }

    .team-name {
        color: var(--dn-text);
        font-weight: 600;
        font-size: 1.2rem;
        margin-bottom: 0.3rem;
    }

    .team-position {
        color: var(--dn-text-muted);
        font-size: 0.9rem;
        text-transform: capitalize;
        letter-spacing: 0.05em;
        margin-bottom: 0.8rem;
    }

    .team-bio {
        color: var(--dn-text-muted);
        font-size: 0.85rem;
        line-height: 1.5;
        margin-bottom: 1rem;
    }

    .team-contact {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        margin-bottom: 1rem;
        padding-bottom: 0;
        border-bottom: none;
    }

    .team-contact a {
        color: var(--dn-text-muted);
        text-decoration: none;
        font-size: 0.85rem;
        transition: color 0.3s ease;
        display: none;
    }

    .team-contact a:hover {
        color: var(--dn-gold);
    }

    .team-socials {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
        justify-content: center;
    }

    .team-social-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: rgba(201, 169, 110, 0.15);
        color: var(--dn-gold);
        text-decoration: none;
        transition: all 0.3s ease;
        font-size: 1rem;
        border: 1px solid rgba(201, 169, 110, 0.3);
    }

    .team-social-link:hover {
        background: var(--dn-gold);
        color: var(--dn-dark);
        border-color: var(--dn-gold);
    }

    .no-team {
        text-align: center;
        padding: 3rem;
        color: var(--dn-text-muted);
    }

    .no-team i {
        font-size: 3rem;
        color: var(--dn-gold);
        margin-bottom: 1rem;
        display: block;
        opacity: 0.5;
    }

    /* Pagination Styles */
    .team-pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 0.5rem;
        margin-top: 3rem;
        flex-wrap: wrap;
    }

    .pagination {
        display: flex;
        list-style: none;
        padding: 0;
        margin: 0;
        gap: 0.5rem;
        flex-wrap: wrap;
        justify-content: center;
    }

    .pagination li {
        margin: 0;
    }

    .pagination a,
    .pagination span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 40px;
        height: 40px;
        padding: 0 0.5rem;
        border: 1px solid var(--dn-border);
        border-radius: 4px;
        background: var(--dn-card-bg);
        color: var(--dn-gold);
        text-decoration: none;
        transition: all 0.3s ease;
        font-size: 0.9rem;
    }

    .pagination a:hover {
        background: rgba(201, 169, 110, 0.15);
        border-color: var(--dn-gold);
    }

    .pagination .active span {
        background: var(--dn-gold);
        color: var(--dn-dark);
        border-color: var(--dn-gold);
        font-weight: 600;
    }

    .pagination .disabled span {
        opacity: 0.5;
        cursor: not-allowed;
    }

    @media (max-width: 768px) {
        .team-grid {
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        }

        .team-photo-container {
            height: 200px;
        }
    }
</style>
@endpush

@section('content')

{{-- Hero Section (using standard hero component) --}}
@php
    $teamSettings = \App\Models\TeamPageSettings::getCached();
@endphp

@include('components.hero', [
    'title' => $teamSettings->hero_title ?? 'Meet Our Team',
    'subtitle' => $teamSettings->hero_description ?? 'Talented professionals dedicated to your success',
    'image' => $teamSettings->hero_image ? asset('storage/' . $teamSettings->hero_image) : null,
    'mobileImage' => $teamSettings->getHeroMobileImageUrl(),
    'fullscreen' => true,
    'hideWelcome' => true,
    'hideStats' => true,
])

{{-- Team Section --}}
<div class="team-container">
    <div class="container">
        @if($team->count() > 0)
            <div class="team-grid">
                @foreach($team as $member)
                <div class="team-card">
                    <div class="team-photo-container">
                        @if($member->photo)
                        <img loading="lazy" src="{{ asset('storage/' . $member->photo) }}" alt="{{ $member->full_name }}" width="200" height="220" class="team-photo">
                        @else
                        <i class="fas fa-user team-photo-placeholder"></i>
                        @endif
                    </div>

                    <div class="team-info">
                        <div class="team-name">{{ $member->full_name }}</div>
                        <div class="team-position">{{ $member->position }}</div>

                        @if($member->bio)
                        <p class="team-bio">{{ Str::limit($member->bio, 80) }}</p>
                        @endif

                        @if($member->email || $member->phone)
                        <div class="team-contact">
                            @if($member->email)
                            <a href="mailto:{{ $member->email }}">
                                <i class="fas fa-envelope me-2"></i>{{ $member->email }}
                            </a>
                            @endif
                            @if($member->phone)
                            <a href="tel:{{ $member->phone }}">
                                <i class="fas fa-phone me-2"></i>{{ $member->phone }}
                            </a>
                            @endif
                        </div>
                        @endif

                        @if($member->getAvailableSocialLinks())
                        <div class="team-socials">
                            @foreach($member->getAvailableSocialLinks() as $platform => $url)
                                @switch($platform)
                                    @case('facebook')
                                        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="team-social-link" title="Facebook">
                                            <i class="fab fa-facebook"></i>
                                        </a>
                                        @break
                                    @case('twitter')
                                        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="team-social-link" title="Twitter">
                                            <i class="fab fa-twitter"></i>
                                        </a>
                                        @break
                                    @case('linkedin')
                                        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="team-social-link" title="LinkedIn">
                                            <i class="fab fa-linkedin"></i>
                                        </a>
                                        @break
                                    @case('instagram')
                                        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="team-social-link" title="Instagram">
                                            <i class="fab fa-instagram"></i>
                                        </a>
                                        @break
                                @endswitch
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if($team->hasPages())
            <div class="team-pagination">
                {{ $team->links() }}
            </div>
            @endif
        @else
            <div class="no-team">
                <i class="fas fa-inbox"></i>
                <h3>No Team Members Available</h3>
                <p>Team members will be available soon.</p>
            </div>
        @endif
    </div>
</div>

@endsection
