@extends('layouts.admin')

@section('title', 'Create Role')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.roles.index') }}">Roles</a></li>
    <li class="breadcrumb-item active">Create</li>
@endsection

@section('content')

<div class="admin-page-header">
    <div>
        <h1 class="page-title"><i class="fas fa-plus-circle me-2"></i>Create Role</h1>
        <p class="page-subtitle">Define a new role and assign permissions.</p>
    </div>
    <a href="{{ route('admin.roles.index') }}" class="btn btn-dn-dark">
        <i class="fas fa-arrow-left me-2"></i>Back
    </a>
</div>

<form method="POST" action="{{ route('admin.roles.store') }}">
    @csrf

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="form-card">
                <div class="form-section-title">Role Details</div>
                <div class="mb-0">
                    <label class="form-label">Role Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="form-control @error('name') is-invalid @enderror"
                           placeholder="e.g. content_writer">
                    <div class="form-text" style="color:var(--dn-text-muted);font-size:0.78rem;">
                        Use lowercase with underscores.
                    </div>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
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
                    @foreach ($permissions as $group => $perms)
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
                                       {{ in_array($perm->name, old('permissions', [])) ? 'checked' : '' }}>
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
                <i class="fas fa-save me-2"></i>Create Role
            </button>
            <a href="{{ route('admin.roles.index') }}" class="btn btn-dn-dark ms-2">Cancel</a>
        </div>
    </div>

</form>
@endsection
