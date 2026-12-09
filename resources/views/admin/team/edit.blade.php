@extends('layouts.admin')

@section('title','Edit Team Member')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.team.index') }}">Team</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@push('styles')
<style>
    .form-section { margin-bottom: 2.5rem; padding: 2rem; border-left: 4px solid var(--dn-gold); background: rgba(201,169,110,0.04); }
    .form-section h4 { color: var(--dn-gold); margin-bottom: 1.5rem; font-size: 1rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; }
    .preview-box { border: 2px dashed var(--dn-gold); padding: 1rem; border-radius: 50%; text-align: center; background: rgba(201,169,110,0.05); width: 150px; height: 150px; display: flex; align-items: center; justify-content: center; margin: 1rem auto; }
    .preview-box img { width: 100%; height: 100%; border-radius: 50%; object-fit: cover; }
    .social-link-group { background: rgba(201,169,110,0.05); padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem; }
    .social-link-group .form-label { margin-bottom: 0.5rem; font-size: 0.9rem; }
</style>
@endpush

@section('content')

<div class="admin-page-header">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-pen me-2"></i>Edit Team Member</h1>
        <p class="page-subtitle">{{ $team->full_name }}</p>
    </div>
</div>

<form method="POST" action="{{ route('admin.team.update', $team) }}" enctype="multipart/form-data" class="form-dn">
    @csrf
    @method('PATCH')

    {{-- ── Member Details ────────────────────────────────────── --}}
    <div class="form-section">
        <h4><i class="fas fa-user-tie me-2"></i>Member Details</h4>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Full Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('full_name') is-invalid @enderror" name="full_name" 
                    value="{{ old('full_name', $team->full_name) }}" required>
                @error('full_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Position <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('position') is-invalid @enderror" name="position" 
                    value="{{ old('position', $team->position) }}" placeholder="CEO, Manager, Developer…" required>
                @error('position') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" name="email" value="{{ old('email', $team->email) }}">
            </div>

            <div class="col-md-6">
                <label class="form-label">Phone</label>
                <input type="text" class="form-control" name="phone" value="{{ old('phone', $team->phone) }}">
            </div>

            <div class="col-12">
                <label class="form-label">Bio</label>
                <textarea class="form-control" name="bio" rows="4">{{ old('bio', $team->bio) }}</textarea>
            </div>
        </div>
    </div>

    {{-- ── Photo Upload ─────────────────────────────────────── --}}
    <div class="form-section">
        <h4><i class="fas fa-image me-2"></i>Photo</h4>

        <div class="row g-3">
            <div class="col-12">
                <label class="form-label">Profile Photo (Circle Format)</label>
                <input type="file" class="form-control @error('photo') is-invalid @enderror" name="photo" 
                    accept="image/*" onchange="previewImage(this, 'photo-preview')">
                <small class="text-muted">Formats: JPG, PNG, WebP, GIF | Max: 5MB | Image will be displayed as circle</small>
                @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror

                @if($team->photo)
                <div class="preview-box" id="photo-preview">
                    <img loading="lazy" src="{{ asset('storage/' . $team->photo) }}" alt="Profile">
                </div>
                @else
                <div class="preview-box" id="photo-preview">
                    <i class="fas fa-user" style="font-size: 4rem; color: #C9A96E; opacity: 0.5;"></i>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ── Social Links ─────────────────────────────────────── --}}
    <div class="form-section">
        <h4><i class="fas fa-share-alt me-2"></i>Social Links</h4>

        <div class="social-link-group">
            <label class="form-label"><i class="fab fa-facebook me-2" style="color: #3b5998;"></i>Facebook</label>
            <input type="url" class="form-control" name="facebook" value="{{ old('facebook', $team->getSocialLink('facebook')) }}" 
                placeholder="https://facebook.com/…">
        </div>

        <div class="social-link-group">
            <label class="form-label"><i class="fab fa-twitter me-2" style="color: #1DA1F2;"></i>Twitter</label>
            <input type="url" class="form-control" name="twitter" value="{{ old('twitter', $team->getSocialLink('twitter')) }}" 
                placeholder="https://twitter.com/…">
        </div>

        <div class="social-link-group">
            <label class="form-label"><i class="fab fa-linkedin me-2" style="color: #0077b5;"></i>LinkedIn</label>
            <input type="url" class="form-control" name="linkedin" value="{{ old('linkedin', $team->getSocialLink('linkedin')) }}" 
                placeholder="https://linkedin.com/in/…">
        </div>

        <div class="social-link-group" style="margin-bottom: 0;">
            <label class="form-label"><i class="fab fa-instagram me-2" style="color: #E4405F;"></i>Instagram</label>
            <input type="url" class="form-control" name="instagram" value="{{ old('instagram', $team->getSocialLink('instagram')) }}" 
                placeholder="https://instagram.com/…">
        </div>
    </div>

    {{-- ── Settings ──────────────────────────────────────── --}}
    <div class="form-section">
        <h4><i class="fas fa-cog me-2"></i>Settings</h4>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Order/Position</label>
                <input type="number" class="form-control" name="order" 
                    value="{{ old('order', $team->order) }}" min="0">
            </div>

            <div class="col-md-6">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="active" {{ old('status', $team->status) === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $team->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
        </div>
    </div>

    {{-- ── Form Actions ─────────────────────────────────────── --}}
    <div class="d-flex gap-2 justify-content-between mt-4">
        <a href="{{ route('admin.team.index') }}" class="btn btn-dn-dark">
            <i class="fas fa-times me-2"></i>Cancel
        </a>
        <button type="submit" class="btn btn-gold">
            <i class="fas fa-save me-2"></i>Update Member
        </button>
    </div>

</form>

@endsection

@push('scripts')
<script>
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            preview.innerHTML = `<img loading="lazy" src="${e.target.result}" alt="Preview">`;
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
