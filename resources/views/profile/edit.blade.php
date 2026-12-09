@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')
<div class="container py-5" style="max-width: 800px;">

    <h1 class="mb-1">Profile Settings</h1>
    <p class="mb-5" style="color: var(--dn-text-muted);">Manage your account information and security settings.</p>

    {{-- Update profile info --}}
    <div class="card-dn p-4 mb-4">
        <h5 class="mb-4"><i class="fas fa-id-card me-2 text-gold"></i>Profile Information</h5>

        @if (session('profile_updated'))
            <div class="alert alert-success alert-auto-dismiss">
                <i class="fas fa-check-circle me-2"></i>Profile updated successfully.
            </div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            {{-- Profile Avatar --}}
            <div class="mb-4">
                <label for="avatar" class="form-label">Profile Picture</label>
                <div class="row g-3">
                    <div class="col-auto">
                        <div id="avatarPreview" style="width: 120px; height: 120px; border-radius: 12px; overflow: hidden; background: rgba(201, 169, 110, 0.1); border: 2px dashed rgba(201, 169, 110, 0.3); display: flex; align-items: center; justify-content: center;">
                            @if(Auth::user()->avatar)
                                <img id="avatarImg" loading="lazy" src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="Profile" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <i class="fas fa-user" id="avatarIcon" style="font-size: 3rem; color: var(--dn-gold);"></i>
                            @endif
                        </div>
                    </div>
                    <div class="col">
                        <div>
                            <input id="avatar" type="file" name="avatar" class="form-control @error('avatar') is-invalid @enderror" accept="image/*" style="display: none;">
                            <label for="avatar" class="btn btn-outline-gold btn-sm" style="cursor: pointer;">
                                <i class="fas fa-upload me-2"></i>Choose Image
                            </label>
                            <p style="color: var(--dn-text-muted); font-size: 0.85rem; margin-top: 0.75rem; margin-bottom: 0;">
                                JPG, PNG, GIF up to 5MB
                            </p>
                            @error('avatar')<div class="invalid-feedback" style="display: block;">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-sm-6">
                    <label for="name" class="form-label">Full Name</label>
                    <input id="name" type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', Auth::user()->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-sm-6">
                    <label for="email" class="form-label">Email Address</label>
                    <input id="email" type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', Auth::user()->email) }}" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-gold">
                    <i class="fas fa-save me-2"></i>Save Changes
                </button>
            </div>
        </form>
    </div>

    {{-- Change password --}}
    <div class="card-dn p-4 mb-4">
        <h5 class="mb-4"><i class="fas fa-lock me-2 text-gold"></i>Change Password</h5>

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            @method('PUT')

            <div class="row g-4">
                <div class="col-12">
                    <label for="current_password" class="form-label">Current Password</label>
                    <input id="current_password" type="password" name="current_password"
                           class="form-control @error('current_password') is-invalid @enderror"
                           placeholder="••••••••">
                    @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-sm-6">
                    <label for="new_password" class="form-label">New Password</label>
                    <input id="new_password" type="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Min. 8 characters">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-sm-6">
                    <label for="password_confirmation" class="form-label">Confirm New Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation"
                           class="form-control" placeholder="Re-enter new password">
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-gold">
                    <i class="fas fa-key me-2"></i>Update Password
                </button>
            </div>
        </form>
    </div>

    {{-- Danger zone --}}
    <div class="card-dn p-4" style="border-color: rgba(239,68,68,0.3);">
        <h5 class="mb-2" style="color: #ef4444;"><i class="fas fa-exclamation-triangle me-2"></i>Danger Zone</h5>
        <p style="color: var(--dn-text-muted); font-size: 0.875rem; margin-bottom: 1.25rem;">
            Permanently delete your account and all associated data. This action cannot be undone.
        </p>
        <form method="POST" action="{{ route('profile.destroy') }}"
              onsubmit="return confirm('Are you sure? This will permanently delete your account.');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger btn-sm">
                <i class="fas fa-trash-alt me-2"></i>Delete Account
            </button>
        </form>
    </div>

</div>
@endsection

@push('styles')
<style>
    .btn-outline-gold {
        color: var(--dn-gold);
        border-color: var(--dn-gold);
        transition: all 0.3s ease;
    }

    .btn-outline-gold:hover {
        background-color: var(--dn-gold);
        color: #1a1a1a;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const avatarInput = document.getElementById('avatar');
        const avatarPreview = document.getElementById('avatarPreview');
        const avatarImg = document.getElementById('avatarImg');
        const avatarIcon = document.getElementById('avatarIcon');

        if (avatarInput) {
            avatarInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                
                if (file) {
                    const reader = new FileReader();
                    
                    reader.onload = function(event) {
                        // Remove icon if exists
                        if (avatarIcon) {
                            avatarIcon.style.display = 'none';
                        }
                        
                        // Show or create image element
                        if (avatarImg) {
                            avatarImg.src = event.target.result;
                            avatarImg.style.display = 'block';
                        } else {
                            const img = document.createElement('img');
                            img.id = 'avatarImg';
                            img.src = event.target.result;
                            img.style.width = '100%';
                            img.style.height = '100%';
                            img.style.objectFit = 'cover';
                            avatarPreview.appendChild(img);
                        }
                    };
                    
                    reader.readAsDataURL(file);
                }
            });
        }
    });
</script>
@endpush
