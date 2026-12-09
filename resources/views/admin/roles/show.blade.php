@extends('layouts.admin')

@section('title', 'Role: ' . $role->name)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.roles.index') }}">Roles</a></li>
    <li class="breadcrumb-item active">{{ $role->name }}</li>
@endsection

@section('content')

<div class="admin-page-header">
    <div>
        <h1 class="page-title"><i class="fas fa-user-shield me-2"></i>{{ ucwords(str_replace('_',' ',$role->name)) }}</h1>
        <p class="page-subtitle">{{ $role->permissions->count() }} permissions assigned.</p>
    </div>
    <div class="d-flex gap-2">
        @can('edit_roles')
        @unless($role->name === 'super_admin')
        <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-gold">
            <i class="fas fa-pen me-2"></i>Edit
        </a>
        @endunless
        @endcan
        <a href="{{ route('admin.roles.index') }}" class="btn btn-dn-dark">
            <i class="fas fa-arrow-left me-2"></i>Back
        </a>
    </div>
</div>

<div class="card-dn p-4">
    <h6 style="color:var(--dn-gold);margin-bottom:1.25rem;">
        <i class="fas fa-key me-2"></i>Permissions
    </h6>
    <div class="row g-3">
        @php $rolePerms = $role->permissions->pluck('name')->toArray(); @endphp
        @foreach ($allPermissions as $group => $perms)
        <div class="col-sm-6 col-xl-4">
            <div style="background:rgba(201,169,110,0.04);border:1px solid var(--dn-border);border-radius:0.5rem;padding:0.75rem;">
                <div style="font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;color:var(--dn-gold);margin-bottom:0.5rem;">
                    {{ ucwords(str_replace('_',' ',$group)) }}
                </div>
                @foreach ($perms as $perm)
                <div class="d-flex align-items-center gap-2 mb-1" style="font-size:0.8rem;">
                    @if (in_array($perm->name, $rolePerms))
                        <i class="fas fa-check-circle text-success" style="width:14px;"></i>
                        <span style="color:var(--dn-text);">{{ $perm->name }}</span>
                    @else
                        <i class="fas fa-times-circle" style="width:14px;color:rgba(156,163,175,0.3);"></i>
                        <span style="color:rgba(255,255,255,0.2);">{{ $perm->name }}</span>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>
</div>

@endsection
