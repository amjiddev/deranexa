@extends('layouts.admin')

@section('title', 'Create User')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Users</a></li>
    <li class="breadcrumb-item active">Create</li>
@endsection

@section('content')

<div class="admin-page-header">
    <div>
        <h1 class="page-title"><i class="fas fa-user-plus me-2"></i>Create User</h1>
        <p class="page-subtitle">Add a new user account with role assignment.</p>
    </div>
    <a href="{{ route('admin.users.index') }}" class="btn btn-dn-dark">
        <i class="fas fa-arrow-left me-2"></i>Back to Users
    </a>
</div>

<form method="POST" action="{{ route('admin.users.store') }}" enctype="multipart/form-data">
    @csrf

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="form-card">
                <div class="form-section-title">Account Information</div>

                <div class="row g-3">
                    <div class="col-sm-6">
                        <label class="form-label">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}"
                               class="form-control @error('name') is-invalid @enderror"
                               placeholder="John Doe">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label">Email Address <span class="text-danger">*</span></label>
                        <input type="email" name="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="user@example.com">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Min. 8 characters">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
                        <input type="password" name="password_confirmation"
                               class="form-control" placeholder="Repeat password">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="form-card mb-4">
                <div class="form-section-title">Role & Status</div>

                <div class="mb-3">
                    <label class="form-label">Role <span class="text-danger">*</span></label>
                    <select name="role" class="form-select @error('role') is-invalid @enderror">
                        <option value="">Select Role</option>
                        @foreach ($roles as $role)
                            {{-- Only super_admin can assign/edit super_admin role --}}
                            @if ($role->name === 'super_admin' && !auth()->user()->isSuperAdmin())
                                @continue
                            @endif
                            <option value="{{ $role->name }}" {{ old('role') === $role->name ? 'selected' : '' }}>
                                {{ ucwords(str_replace('_', ' ', $role->name)) }}
                            </option>
                        @endforeach
                    </select>
                    @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    
                    {{-- Show info message for non-super-admins --}}
                    @if (!auth()->user()->isSuperAdmin())
                        <small class="d-block mt-2" style="color: var(--dn-text-muted);">
                            <i class="fas fa-info-circle me-1"></i>
                            You can only assign roles you have. Contact a super admin to create super admin users.
                        </small>
                    @endif
                </div>

                <div>
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="active"   {{ old('status', 'active') === 'active'   ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>

            <div class="form-card">
                <div class="form-section-title">Avatar (optional)</div>
                <input type="file" name="avatar" accept="image/*"
                       class="form-control @error('avatar') is-invalid @enderror">
                <div class="form-text" style="color: var(--dn-text-muted); font-size:0.78rem;">
                    Max 2MB. JPG, PNG, GIF.
                </div>
                @error('avatar')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="col-12">
            <div class="d-flex gap-3">
                <button type="submit" class="btn btn-gold">
                    <i class="fas fa-save me-2"></i>Create User
                </button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-dn-dark">Cancel</a>
            </div>
        </div>
    </div>

</form>
@endsection
