@extends('layouts.admin')

@section('title', 'Users')

@section('breadcrumb')
    <li class="breadcrumb-item active">Users</li>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')

{{-- Page Header --}}
<div class="admin-page-header">
    <div>
        <h1 class="page-title"><i class="fas fa-users-cog me-2"></i>User Management</h1>
        <p class="page-subtitle">Manage users, roles, and account access.</p>
    </div>
    @can('create_users')
    <a href="{{ route('admin.users.create') }}" class="btn btn-gold">
        <i class="fas fa-plus me-2"></i>Add User
    </a>
    @endcan
</div>

{{-- Filters --}}
<div class="card-dn p-3 mb-4">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-sm-6 col-lg-4">
            <input type="text" name="search" value="{{ request('search') }}"
                   class="form-control form-control-sm" placeholder="Search name or email…">
        </div>
        <div class="col-sm-3 col-lg-2">
            <select name="role" class="form-select form-select-sm">
                <option value="">All Roles</option>
                @foreach ($roles as $role)
                    <option value="{{ $role->name }}" {{ request('role') === $role->name ? 'selected' : '' }}>
                        {{ ucwords(str_replace('_', ' ', $role->name)) }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-sm-3 col-lg-2">
            <select name="status" class="form-select form-select-sm">
                <option value="">All Status</option>
                <option value="active"   {{ request('status') === 'active'   ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-gold btn-sm">
                <i class="fas fa-filter me-1"></i>Filter
            </button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-dn-dark btn-sm ms-1">
                <i class="fas fa-times me-1"></i>Clear
            </a>
        </div>
    </form>
</div>

{{-- Table --}}
<div class="card-dn datatable-wrapper">
    <div class="table-responsive">
        <table class="table table-dn" id="usersTable">
            <thead>
                <tr>
                    <th style="width:50px">#</th>
                    <th>User</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Verified</th>
                    <th>Joined</th>
                    <th style="width:130px">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr @if($user->trashed()) class="opacity-50" @endif>
                        <td>{{ $user->id }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if ($user->avatar)
                                    <img loading="lazy" src="{{ Storage::url($user->avatar) }}" class="admin-avatar">
                                @else
                                    <div class="admin-avatar-placeholder" style="width:34px;height:34px;font-size:0.8rem;">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                @endif
                                <div>
                                    <div style="font-weight:600; color: var(--dn-text); font-size:0.875rem;">
                                        {{ $user->name }}
                                        @if ($user->id === auth()->id())
                                            <span class="badge-gold ms-1" style="font-size:0.6rem;">You</span>
                                        @endif
                                    </div>
                                    <div style="font-size:0.78rem; color: var(--dn-text-muted);">{{ $user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-{{ $user->role_badge_color }}" style="font-size:0.75rem;">
                                {{ ucwords(str_replace('_', ' ', $user->primary_role)) }}
                            </span>
                        </td>
                        <td>
                            @if ($user->trashed())
                                <span class="status-badge" style="background:rgba(156,163,175,0.15);color:#9ca3af;">
                                    <i class="fas fa-trash"></i> Deleted
                                </span>
                            @else
                                <span class="status-badge status-{{ $user->status }}">
                                    <i class="fas fa-circle" style="font-size:0.45rem;"></i>
                                    {{ ucfirst($user->status) }}
                                </span>
                            @endif
                        </td>
                        <td>
                            @if ($user->email_verified_at)
                                <i class="fas fa-check-circle text-success"></i>
                            @else
                                <i class="fas fa-times-circle text-danger"></i>
                            @endif
                        </td>
                        <td style="font-size:0.8rem; color: var(--dn-text-muted);">
                            {{ $user->created_at->format('M d, Y') }}
                        </td>
                        <td>
                            <div class="action-btns">
                                <a href="{{ route('admin.users.show', $user) }}" class="btn-action btn-view" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>

                                @if (!$user->trashed())
                                    @can('edit_users')
                                    <a href="{{ route('admin.users.edit', $user) }}" class="btn-action btn-edit" title="Edit">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    @endcan

                                    @can('delete_users')
                                    @if ($user->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="d-inline"
                                          onsubmit="return confirm('Delete user {{ $user->name }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-action btn-delete" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                    @endif
                                    @endcan
                                @else
                                    @can('edit_users')
                                    <form method="POST" action="{{ route('admin.users.restore', $user->id) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn-action btn-restore" title="Restore">
                                            <i class="fas fa-undo"></i>
                                        </button>
                                    </form>
                                    @endcan
                                @endif

                                {{-- Toggle status --}}
                                @can('edit_users')
                                @if (!$user->trashed() && $user->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.toggle-status', $user) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" title="{{ $user->status === 'active' ? 'Deactivate' : 'Activate' }}"
                                            class="btn-action {{ $user->status === 'active' ? 'btn-delete' : 'btn-restore' }}">
                                        <i class="fas fa-{{ $user->status === 'active' ? 'ban' : 'check' }}"></i>
                                    </button>
                                </form>
                                @endif
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5" style="color: var(--dn-text-muted);">
                            <i class="fas fa-users mb-2 d-block" style="font-size:2rem;opacity:0.3;"></i>
                            No users found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($users->hasPages())
        <div class="p-3 border-top" style="border-color: var(--dn-border) !important;">
            {{ $users->links() }}
        </div>
    @endif
</div>

@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script>
// Only init DataTable if jQuery available â€” otherwise native pagination is used
if (typeof jQuery !== 'undefined' && document.getElementById('usersTable')) {
    jQuery('#usersTable').DataTable({
        paging: false,
        searching: false,
        info: false,
        ordering: true,
        columnDefs: [{ orderable: false, targets: [0, 6] }]
    });
}
</script>
@endpush
