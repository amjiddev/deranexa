@extends('layouts.admin')

@section('title', $team->full_name)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.team.index') }}">Team</a></li>
    <li class="breadcrumb-item active">{{ Str::limit($team->full_name, 30) }}</li>
@endsection

@push('styles')
<style>
    .team-photo { width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 3px solid #C9A96E; }
    .info-card { background: rgba(201,169,110,0.04); border-left: 4px solid #C9A96E; padding: 1.5rem; border-radius: 0.5rem; margin-bottom: 1.5rem; }
    .info-card h4 { color: #C9A96E; font-size: 0.9rem; text-transform: uppercase; margin-bottom: 0.8rem; }
    .info-card p { color: #e8dcc8; margin: 0; }
    .social-links { display: flex; gap: 1rem; }
    .social-links a { display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 50%; background: rgba(201,169,110,0.2); color: #C9A96E; text-decoration: none; transition: all 0.3s ease; }
    .social-links a:hover { background: #C9A96E; color: #0a0a0a; }
    .social-links i { font-size: 1.2rem; }
</style>
@endpush

@section('content')

<div class="admin-page-header">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-user-tie me-2"></i>{{ $team->full_name }}</h1>
        <p class="page-subtitle">{{ $team->position }}</p>
    </div>
    <div class="d-flex gap-2">
        @can('edit_team')<a href="{{ route('admin.team.edit', $team) }}" class="btn btn-gold"><i class="fas fa-pen me-2"></i>Edit</a>@endcan
        <a href="{{ route('admin.team.index') }}" class="btn btn-dn-dark"><i class="fas fa-arrow-left me-2"></i>Back</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        @if($team->bio)
        <div class="form-card">
            <div class="form-section-title"><i class="fas fa-align-left me-2"></i>Bio</div>
            <div style="color: #b8a898; line-height: 1.8;">
                {{ $team->bio }}
            </div>
        </div>
        @endif
    </div>

    <div class="col-lg-4">
        <div class="form-card">
            <div class="form-section-title"><i class="fas fa-info-circle me-2"></i>Details</div>

            @if($team->photo)
            <div style="text-align: center; margin-bottom: 1.5rem;">
                <img loading="lazy" src="{{ asset('storage/' . $team->photo) }}" alt="{{ $team->full_name }}" class="team-photo">
            </div>
            @endif

            <div class="info-card">
                <h4>Full Name</h4>
                <p>{{ $team->full_name }}</p>
            </div>

            <div class="info-card">
                <h4>Position</h4>
                <p>{{ $team->position }}</p>
            </div>

            @if($team->email)
            <div class="info-card">
                <h4>Email</h4>
                <p><a href="mailto:{{ $team->email }}" style="color: #C9A96E; text-decoration: none;">{{ $team->email }}</a></p>
            </div>
            @endif

            @if($team->phone)
            <div class="info-card">
                <h4>Phone</h4>
                <p><a href="tel:{{ $team->phone }}" style="color: #C9A96E; text-decoration: none;">{{ $team->phone }}</a></p>
            </div>
            @endif

            @if($team->getAvailableSocialLinks())
            <div class="info-card">
                <h4>Social Links</h4>
                <div class="social-links">
                    @foreach($team->getAvailableSocialLinks() as $platform => $url)
                        @switch($platform)
                            @case('facebook')
                                <a href="{{ $url }}" target="_blank" title="Facebook"><i class="fab fa-facebook"></i></a>
                                @break
                            @case('twitter')
                                <a href="{{ $url }}" target="_blank" title="Twitter"><i class="fab fa-twitter"></i></a>
                                @break
                            @case('linkedin')
                                <a href="{{ $url }}" target="_blank" title="LinkedIn"><i class="fab fa-linkedin"></i></a>
                                @break
                            @case('instagram')
                                <a href="{{ $url }}" target="_blank" title="Instagram"><i class="fab fa-instagram"></i></a>
                                @break
                        @endswitch
                    @endforeach
                </div>
            </div>
            @endif

            <div class="info-card">
                <h4>Status</h4>
                <p><span class="status-badge status-{{ $team->status }}">{{ ucfirst($team->status) }}</span></p>
            </div>

            <div class="info-card">
                <h4>Order</h4>
                <p>{{ $team->order }}</p>
            </div>

            <div class="info-card" style="margin-bottom: 0;">
                <h4>Created</h4>
                <p>{{ $team->created_at->format('M d, Y H:i') }}</p>
            </div>
        </div>
    </div>
</div>

@endsection
