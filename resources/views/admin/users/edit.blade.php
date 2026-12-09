@extends('layouts.admin')

@section('title', 'Edit User')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Users</a></li>
    <li class="breadcrumb-item active">Edit â€” {{ $user->name }}</li>
@endsection

@section('content')

<div class="admin-page-header">
    <div>
        <h1 class="page-title"><i class="fas fa-user-edit me-2"></i>Edit User</h1>
        <p class="page-subtitle">Update account details, role, and status.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.users.show', $user) }}" class="btn btn-dn-dark">
            <i class="fas fa-eye me-2"></i>View
        </a>
        <a href="{{ route('admin.users.index') }}" class="btn btn-dn-dark">
            <i class="fas fa-arrow-left me-2"></i>Back
        </a>
    </div>
</div>

<div class="row g-4">
    {{-- Profile form --}}
    <div class="col-lg-8">
        <div class="form-card mb-4">
            <div class="form-section-title">Profile Information</div>
            <form method="POST" action="{{ route('admin.users.update', $user) }}" enctype="multipart/form-data">
                @csrf @method('PATCH')
                <div class="row g-3">
                    <div class="col-sm-6">
                        <label class="form-label">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}"
                               class="form-control @error('name') is-invalid @enderror">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label">Email Address <span class="text-danger">*</span></label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}"
                               class="form-control @error('email') is-invalid @enderror">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label">Role <span class="text-danger">*</span></label>
                        <select name="role" class="form-select @error('role') is-invalid @enderror">
                            @foreach ($roles as $role)
                                {{-- Only super_admin can assign/edit super_admin role --}}
                                @if ($role->name === 'super_admin' && !auth()->user()->isSuperAdmin())
                                    @continue
                                @endif
                                <option value="{{ $role->name }}"
                                    {{ (old('role') ?? $user->primary_role) === $role->name ? 'selected' : '' }}>
                                    {{ ucwords(str_replace('_', ' ', $role->name)) }}
                                </option>
                            @endforeach
                        </select>
                        @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        
                        {{-- Show info message for non-super-admins --}}
                        @if (!auth()->user()->isSuperAdmin())
                            <small class="d-block mt-2" style="color: var(--dn-text-muted);">
                                <i class="fas fa-info-circle me-1"></i>
                                You can only assign roles you have. Contact a super admin to manage super admin access.
                            </small>
                        @endif
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="active"   {{ (old('status', $user->status)) === 'active'   ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ (old('status', $user->status)) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Author Bio</label>
                        <textarea name="bio" rows="3" maxlength="2000"
                                  class="form-control @error('bio') is-invalid @enderror"
                                  placeholder="Shown in the 'About the Author' box on this user's blog posts.">{{ old('bio', $user->bio) }}</textarea>
                        @error('bio')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <small class="d-block mt-1" style="color: var(--dn-text-muted);">Leave empty to use the default author text on blog posts.</small>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Avatar</label>
                        <div class="d-flex align-items-center gap-3 mb-2">
                            @if ($user->avatar)
                                <img loading="lazy" src="{{ Storage::url($user->avatar) }}" class="admin-avatar" style="width:48px;height:48px;">
                            @else
                                <div class="admin-avatar-placeholder" style="width:48px;height:48px;font-size:1rem;">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                            @endif
                            <input type="file" name="avatar" accept="image/*" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-gold">
                        <i class="fas fa-save me-2"></i>Save Changes
                    </button>
                </div>
            </form>
        </div>

        {{-- Change Password --}}
        <div class="form-card">
            <div class="form-section-title">Change Password</div>
            <form method="POST" action="{{ route('admin.users.password', $user) }}">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-sm-6">
                        <label class="form-label">New Password</label>
                        <input type="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Min. 8 characters">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control">
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-outline-gold">
                        <i class="fas fa-key me-2"></i>Update Password
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Sidebar info --}}
    <div class="col-lg-4">
        <div class="form-card mb-4">
            <div class="form-section-title">Account Info</div>
            <table class="table table-dn mb-0" style="font-size:0.85rem;">
                <tr><td style="color:var(--dn-text-muted);border:none;">ID</td><td style="border:none;">{{ $user->id }}</td></tr>
                <tr><td style="color:var(--dn-text-muted);">Joined</td><td>{{ $user->created_at->format('M d, Y') }}</td></tr>
                <tr><td style="color:var(--dn-text-muted);">Verified</td><td>
                    @if($user->email_verified_at)
                        <i class="fas fa-check-circle text-success me-1"></i>{{ $user->email_verified_at->format('M d, Y') }}
                    @else
                        <i class="fas fa-times-circle text-danger me-1"></i>Not verified
                    @endif
                </td></tr>
                <tr><td style="color:var(--dn-text-muted);">Role</td>
                    <td><span class="badge bg-{{ $user->role_badge_color }}">{{ ucwords(str_replace('_',' ',$user->primary_role)) }}</span></td>
                </tr>
            </table>
        </div>

        @can('delete_users')
        @if ($user->id !== auth()->id())
        <div class="form-card" style="border-color: rgba(239,68,68,0.3);">
            <div class="form-section-title" style="color:#ef4444;">Danger Zone</div>
            <p style="color:var(--dn-text-muted);font-size:0.8rem;margin-bottom:1rem;">
                Permanently delete this user account.
            </p>
            <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                  onsubmit="return confirm('Delete {{ $user->name }} permanently?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                    <i class="fas fa-trash me-2"></i>Delete User
                </button>
            </form>
        </div>
        @endif
        @endcan
    </div>
</div>

@endsection
