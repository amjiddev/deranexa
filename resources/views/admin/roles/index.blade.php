@extends('layouts.admin')

@section('title', 'Roles')

@section('breadcrumb')
    <li class="breadcrumb-item active">Roles</li>
@endsection

@section('content')

<div class="admin-page-header">
    <div>
        <h1 class="page-title"><i class="fas fa-user-shield me-2"></i>Roles</h1>
        <p class="page-subtitle">Manage roles and their permission sets.</p>
    </div>
    @can('create_roles')
    <a href="{{ route('admin.roles.create') }}" class="btn btn-gold">
        <i class="fas fa-plus me-2"></i>Create Role
    </a>
    @endcan
</div>

<div class="row g-3">
    @foreach ($roles as $role)
    <div class="col-md-6 col-xl-4">
        <div class="card-dn p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="d-flex align-items-center gap-2">
                    <div style="width:36px;height:36px;border-radius:0.5rem;background:rgba(201,169,110,0.1);display:flex;align-items:center;justify-content:center;">
                        <i class="fas fa-shield-alt text-gold"></i>
                    </div>
                    <div>
                        <div style="font-weight:600;color:var(--dn-gold);">{{ ucwords(str_replace('_',' ',$role->name)) }}</div>
                        <div style="font-size:0.75rem;color:var(--dn-text-muted);">{{ $role->name }}</div>
                    </div>
                </div>
                <div class="action-btns">
                    <a href="{{ route('admin.roles.show', $role) }}" class="btn-action btn-view" title="View">
                        <i class="fas fa-eye"></i>
                    </a>
                    @can('edit_roles')
                    @unless(in_array($role->name, ['super_admin']))
                    <a href="{{ route('admin.roles.edit', $role) }}" class="btn-action btn-edit" title="Edit">
                        <i class="fas fa-pen"></i>
                    </a>
                    @endunless
                    @endcan
                    @can('delete_roles')
                    @unless(in_array($role->name, ['super_admin','admin']))
                    <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" class="d-inline"
                          onsubmit="return confirm('Delete role {{ $role->name }}?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-action btn-delete" title="Delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                    @endunless
                    @endcan
                </div>
            </div>
            <div class="d-flex gap-3" style="font-size:0.8rem;color:var(--dn-text-muted);">
                <span><i class="fas fa-key me-1 text-gold-muted"></i>{{ $role->permissions_count }} permissions</span>
                <span><i class="fas fa-users me-1 text-gold-muted"></i>{{ $role->users_count }} users</span>
            </div>
        </div>
    </div>
    @endforeach
</div>

@endsection
