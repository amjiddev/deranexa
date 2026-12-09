@extends('layouts.admin')

@section('title', $user->name)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Users</a></li>
    <li class="breadcrumb-item active">{{ $user->name }}</li>
@endsection

@section('content')

<div class="admin-page-header">
    <div class="d-flex align-items-center gap-3">
        @if ($user->avatar)
            <img loading="lazy" src="{{ Storage::url($user->avatar) }}" class="admin-avatar" style="width:52px;height:52px;">
        @else
            <div class="admin-avatar-placeholder" style="width:52px;height:52px;font-size:1.2rem;">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
        @endif
        <div>
            <h1 class="page-title mb-0">{{ $user->name }}</h1>
            <div style="font-size:0.85rem;color:var(--dn-text-muted);">{{ $user->email }}</div>
        </div>
    </div>
    <div class="d-flex gap-2">
        @can('edit_users')
        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-gold">
            <i class="fas fa-pen me-2"></i>Edit
        </a>
        @endcan
        <a href="{{ route('admin.users.index') }}" class="btn btn-dn-dark">
            <i class="fas fa-arrow-left me-2"></i>Back
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card-dn p-4">
            <div class="text-center mb-3">
                @if ($user->avatar)
                    <img loading="lazy" src="{{ Storage::url($user->avatar) }}" class="rounded-circle mb-2" style="width:80px;height:80px;object-fit:cover;border:2px solid var(--dn-border);">
                @else
                    <div class="admin-avatar-placeholder mx-auto mb-2" style="width:80px;height:80px;font-size:1.8rem;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
                <h5 style="color:var(--dn-gold);">{{ $user->name }}</h5>
                <span class="badge bg-{{ $user->role_badge_color }}">
                    {{ ucwords(str_replace('_',' ',$user->primary_role)) }}
                </span>
            </div>
            <hr class="dn-divider">
            <table class="table table-dn" style="font-size:0.85rem;">
                <tr><td style="color:var(--dn-text-muted);border:none;">Email</td><td style="border:none; word-break:break-all;">{{ $user->email }}</td></tr>
                <tr><td style="color:var(--dn-text-muted);">Status</td><td>
                    <span class="status-badge status-{{ $user->status }}">{{ ucfirst($user->status) }}</span>
                </td></tr>
                <tr><td style="color:var(--dn-text-muted);">Verified</td><td>
                    @if($user->email_verified_at)
                        <i class="fas fa-check-circle text-success"></i> Yes
                    @else
                        <i class="fas fa-times-circle text-danger"></i> No
                    @endif
                </td></tr>
                <tr><td style="color:var(--dn-text-muted);">Joined</td><td>{{ $user->created_at->format('M d, Y') }}</td></tr>
            </table>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card-dn p-4 mb-4">
            <h6 style="color:var(--dn-gold);margin-bottom:1rem;">
                <i class="fas fa-key me-2"></i>Assigned Permissions
                <span class="badge-gold ms-2">{{ $user->getAllPermissions()->count() }}</span>
            </h6>
            @if ($user->getAllPermissions()->isEmpty())
                <p style="color:var(--dn-text-muted);font-size:0.875rem;">No direct permissions â€” inherited from role.</p>
            @else
                <div class="d-flex flex-wrap gap-1">
                    @foreach ($user->getAllPermissions()->sortBy('name') as $perm)
                        <span class="badge-gold" style="font-size:0.7rem;">{{ $perm->name }}</span>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="card-dn p-4">
            <h6 style="color:var(--dn-gold);margin-bottom:1rem;">
                <i class="fas fa-map-marker-alt me-2"></i>Addresses
                <span class="badge-gold ms-2">{{ $user->addresses->count() }}</span>
            </h6>
            @if ($user->addresses->isEmpty())
                <p style="color:var(--dn-text-muted);font-size:0.875rem;">No addresses on file.</p>
            @else
                @foreach ($user->addresses as $addr)
                    <div class="card-dn p-3 mb-2">
                        <div style="font-size:0.85rem;">
                            <strong>{{ ucfirst($addr->type) }}:</strong>
                            {{ $addr->address_line1 }}@if($addr->address_line2), {{ $addr->address_line2 }}@endif,
                            {{ $addr->city }}, {{ $addr->state }} {{ $addr->zip_code }}, {{ $addr->country }}
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</div>

@endsection
