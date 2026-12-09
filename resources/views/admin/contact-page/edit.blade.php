@extends('layouts.admin')

@section('title','Contact Page Settings')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Contact Page</li>
@endsection

@push('styles')
<style>
    /* Force full-width layout - override ALL container constraints */
    body.admin-body .admin-content-container {
        max-width: none !important;
        width: 100% !important;
        padding-left: 1.75rem !important;
        padding-right: 1.75rem !important;
    }
    
    body.admin-body .admin-content {
        max-width: none !important;
        width: 100% !important;
    }
    
    body.admin-body .admin-main {
        max-width: none !important;
    }
    
    .form-section { margin-bottom: 2.5rem; padding: 2rem; border-left: 4px solid var(--dn-gold); background: rgba(201,169,110,0.04); }
    .form-section h4 { color: var(--dn-gold); margin-bottom: 1.5rem; font-size: 1rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; }
    .preview-box { border: 2px dashed var(--dn-gold); padding: 1rem; border-radius: 0.5rem; text-align: center; background: rgba(201,169,110,0.05); }
    .preview-box img { max-width: 100%; max-height: 300px; border-radius: 0.5rem; }
    .hours-item { background: rgba(201,169,110,0.08); padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem; display: flex; gap: 1rem; }
    .hours-item input { flex: 1; }
    .hours-item button { background: rgba(201,169,110,0.2); border: 1px solid rgba(201,169,110,0.3); color: var(--dn-gold); padding: 0.5rem 1rem; border-radius: 0.3rem; cursor: pointer; }
</style>
@endpush

@section('content')

<div class="admin-page-header">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-cog me-2"></i>Contact Page Settings</h1>
    </div>
</div>

<form method="POST" action="{{ route('admin.contact-page.update') }}" enctype="multipart/form-data" class="form-dn">
    @csrf
    @method('PATCH')

    {{-- ── Hero Section ────────────────────────────────────── --}}
    <div class="form-section">
        <h4><i class="fas fa-image me-2"></i>Hero Section</h4>

        <div class="row g-3">
            <div class="col-12">
                <label class="form-label">Hero Title</label>
                <input type="text" class="form-control @error('hero_title') is-invalid @enderror" name="hero_title" 
                    value="{{ old('hero_title', $settings->hero_title) }}" 
                    placeholder="Get In Touch">
                @error('hero_title') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <label class="form-label">Hero Description</label>
                <textarea class="form-control @error('hero_description') is-invalid @enderror" name="hero_description" rows="3">{{ old('hero_description', $settings->hero_description) }}</textarea>
                @error('hero_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <label class="form-label">Hero Image</label>
                <input type="file" class="form-control @error('hero_image') is-invalid @enderror" name="hero_image" 
                    accept="image/*" onchange="previewImage(this, 'hero-preview')">
                <small class="text-muted">JPG, PNG, WebP, GIF | Max: 5MB</small>
                @error('hero_image') <div class="invalid-feedback">{{ $message }}</div> @enderror

                @if($settings->hero_image)
                <div class="preview-box mt-2">
                    <img loading="lazy" src="{{ asset('storage/' . $settings->hero_image) }}" alt="Hero Image">
                </div>
                @else
                <div class="preview-box mt-2" id="hero-preview">
                    No image selected
                </div>
                @endif
            </div>

            <div class="col-12">
                <label class="form-label">Mobile Hero Image</label>
                <input type="file" class="form-control @error('hero_mobile_image') is-invalid @enderror" name="hero_mobile_image"
                    accept="image/*" onchange="previewImage(this, 'hero-mobile-preview')">
                <small class="text-muted">Shown on phones/tablets (up to 768px). Portrait 900x1350 recommended. If empty, the desktop image is used.</small>
                @error('hero_mobile_image') <div class="invalid-feedback">{{ $message }}</div> @enderror

                @if($settings->hero_mobile_image)
                <div class="preview-box mt-2">
                    <img loading="lazy" src="{{ asset('storage/' . $settings->hero_mobile_image) }}" alt="Mobile Hero Image">
                </div>
                @else
                <div class="preview-box mt-2" id="hero-mobile-preview">
                    No image selected
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ── Form Actions ─────────────────────────────────── --}}
    <div class="d-flex gap-2 justify-content-between mt-4">
        <a href="{{ route('dashboard') }}" class="btn btn-dn-dark">
            <i class="fas fa-times me-2"></i>Cancel
        </a>
        <button type="submit" class="btn btn-gold">
            <i class="fas fa-save me-2"></i>Save Settings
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

// Force full-width layout on page load
document.addEventListener('DOMContentLoaded', function() {
    const contentContainer = document.querySelector('.admin-content-container');
    if (contentContainer) {
        contentContainer.style.maxWidth = 'none';
        contentContainer.style.width = '100%';
    }
    
    const adminContent = document.querySelector('.admin-content');
    if (adminContent) {
        adminContent.style.maxWidth = 'none';
        adminContent.style.width = '100%';
    }
    
    const adminMain = document.querySelector('.admin-main');
    if (adminMain) {
        adminMain.style.maxWidth = 'none';
    }
});
</script>
@endpush
