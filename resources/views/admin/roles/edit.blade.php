@extends('layouts.admin')

@section('title', 'Edit Role')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.roles.index') }}">Roles</a></li>
    <li class="breadcrumb-item active">Edit — {{ $role->name }}</li>
@endsection

@section('content')

<div class="admin-page-header">
    <div>
        <h1 class="page-title"><i class="fas fa-pen me-2"></i>Edit Role: {{ ucwords(str_replace('_',' ',$role->name)) }}</h1>
    </div>
    <a href="{{ route('admin.roles.index') }}" class="btn btn-dn-dark">
        <i class="fas fa-arrow-left me-2"></i>Back
    </a>
</div>

<form method="POST" action="{{ route('admin.roles.update', $role) }}">
    @csrf @method('PUT')

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="form-card">
                <div class="form-section-title">Role Name</div>
                <input type="text" name="name" value="{{ old('name', $role->name) }}"
                       class="form-control @error('name') is-invalid @enderror">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="col-lg-8">
            <div class="form-card">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="form-section-title mb-0">Permissions</div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-dn-dark" onclick="document.querySelectorAll('.perm-check').forEach(c=>c.checked=true)">
                            Check All
                        </button>
                        <button type="button" class="btn btn-sm btn-dn-dark" onclick="document.querySelectorAll('.perm-check').forEach(c=>c.checked=false)">
                            Uncheck All
                        </button>
                    </div>
                </div>
                <div class="row g-3">
                    @php $rolePerms = $role->permissions->pluck('name')->toArray(); @endphp
                    @foreach ($allPermissions as $group => $perms)
                    <div class="col-sm-6 col-xl-4">
                        <div style="background:rgba(201,169,110,0.04);border:1px solid var(--dn-border);border-radius:0.5rem;padding:0.75rem;">
                            <div style="font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;color:var(--dn-gold);margin-bottom:0.5rem;">
                                {{ ucwords(str_replace('_',' ',$group)) }}
                            </div>
                            @foreach ($perms as $perm)
                            <div class="form-check mb-1">
                                <input class="form-check-input perm-check" type="checkbox"
                                       name="permissions[]" value="{{ $perm->name }}"
                                       id="perm_{{ $perm->id }}"
                                       {{ in_array($perm->name, old('permissions', $rolePerms)) ? 'checked' : '' }}>
                                <label class="form-check-label" for="perm_{{ $perm->id }}"
                                       style="font-size:0.8rem;color:var(--dn-text-muted);">
                                    {{ $perm->name }}
                                </label>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-gold">
                <i class="fas fa-save me-2"></i>Update Role
            </button>
            <a href="{{ route('admin.roles.index') }}" class="btn btn-dn-dark ms-2">Cancel</a>
        </div>
    </div>

</form>
@endsection
