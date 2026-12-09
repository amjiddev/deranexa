@extends('layouts.admin')

@section('title', 'Team Page Settings')

@section('breadcrumb')
    <li class="breadcrumb-item active">Team Page Settings</li>
@endsection

@push('styles')
<style>
    .form-section { margin-bottom: 3rem; padding: 2rem; border-left: 4px solid var(--dn-gold); background: rgba(201,169,110,0.04); }
    .form-section h4 { color: var(--dn-gold); margin-bottom: 1.5rem; font-size: 1.1rem; font-weight: 700; }
    .toggle-switch { display: inline-flex; align-items: center; gap: 0.75rem; }
    .preview-box { border: 2px dashed var(--dn-gold); padding: 1rem; border-radius: 0.5rem; text-align: center; background: rgba(201,169,110,0.05); }
    .preview-box img { max-width: 100%; max-height: 300px; }
</style>
@endpush

@section('content')

<div class="admin-page-header">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-user-tie me-2"></i>Team Page Settings</h1>
        <p class="page-subtitle">Configure the team page hero section and display settings.</p>
    </div>
</div>

<form method="POST" action="{{ route('admin.team-page.update') }}" enctype="multipart/form-data" class="form-dn">
    @csrf

    {{-- ── Hero Section ───────────────────────────────────────────── --}}
    <div class="form-section">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h4><i class="fas fa-rocket me-2"></i>Hero Section</h4>
            <div class="toggle-switch">
                <label class="form-check form-switch">
                    <input type="checkbox" class="form-check-input" name="show_hero" {{ $settings->show_hero ? 'checked' : '' }}>
                    <span class="form-check-label">Show Hero</span>
                </label>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-12">
                <label class="form-label">Hero Title <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="hero_title" value="{{ $settings->hero_title }}" placeholder="e.g., Meet Our Team" required>
            </div>

            <div class="col-12">
                <label class="form-label">Hero Description <span class="text-danger">*</span></label>
                <textarea class="form-control" name="hero_description" rows="3" placeholder="e.g., Talented professionals dedicated to your success..." required>{{ $settings->hero_description }}</textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label">Hero Background Image</label>
                <input type="file" class="form-control" name="hero_image" accept="image/*" onchange="previewImage(this, 'hero-image-preview')">
                <small class="text-muted">Max size: 5MB. Recommended: 1920x600px</small>
                @if($settings->hero_image)
                <div class="preview-box mt-2">
                    <img id="hero-image-preview" loading="lazy" src="{{ asset('storage/' . $settings->hero_image) }}" alt="Hero Image">
                </div>
                @else
                <div class="preview-box mt-2" id="hero-image-preview">
                    No image selected
                </div>
                @endif
            </div>

            <div class="col-md-6">
                <label class="form-label">Mobile Hero Image</label>
                <input type="file" class="form-control" name="hero_mobile_image" accept="image/*" onchange="previewImage(this, 'hero-mobile-image-preview')">
                <small class="text-muted">Shown on phones/tablets (up to 768px). Portrait 900x1350 recommended. Max size: 5MB. If empty, the desktop image is used.</small>
                @if($settings->hero_mobile_image)
                <div class="preview-box mt-2">
                    <img id="hero-mobile-image-preview" loading="lazy" src="{{ asset('storage/' . $settings->hero_mobile_image) }}" alt="Mobile Hero Image">
                </div>
                @else
                <div class="preview-box mt-2" id="hero-mobile-image-preview">
                    No image selected
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ── Display Settings ────────────────────────────────────────── --}}
    <div class="form-section">
        <h4><i class="fas fa-sliders-h me-2"></i>Display Settings</h4>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Items Per Page</label>
                <input type="number" class="form-control" name="items_per_page" value="{{ $settings->items_per_page }}" min="1" max="50" required>
                <small class="text-muted">Number of team members to display per page (1-50)</small>
            </div>

            <div class="col-md-6">
                <label class="form-label">Display Layout</label>
                <select class="form-select" name="display_layout" required>
                    <option value="grid" {{ $settings->display_layout === 'grid' ? 'selected' : '' }}>Grid Layout</option>
                    <option value="list" {{ $settings->display_layout === 'list' ? 'selected' : '' }}>List Layout</option>
                </select>
                <small class="text-muted">Choose how team members are displayed</small>
            </div>
        </div>
    </div>

    {{-- ── Form Actions ───────────────────────────────────────────────── --}}
    <div class="d-flex gap-2 justify-content-between mt-4">
        <div>
            <a href="{{ route('dashboard') }}" class="btn btn-dn-dark">
                <i class="fas fa-times me-2"></i>Cancel
            </a>
        </div>
        <div>
            <button type="submit" class="btn btn-gold">
                <i class="fas fa-save me-2"></i>Save Changes
            </button>
        </div>
    </div>

</form>

@endsection

@push('scripts')
<script>
function previewImage(input, previewElementId) {
    const previewElement = document.getElementById(previewElementId);
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            previewElement.innerHTML = `<img loading="lazy" src="${e.target.result}" alt="Preview">`;
        };
        
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
