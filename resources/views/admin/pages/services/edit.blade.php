@extends('layouts.admin')

@section('title', 'Services Page CMS')

@section('breadcrumb')
    <li class="breadcrumb-item active">Services Page</li>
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
    
    .form-section { margin-bottom: 3rem; padding: 2rem; border-left: 4px solid var(--dn-gold); background: rgba(201,169,110,0.04); }
    .form-section h4 { color: var(--dn-gold); margin-bottom: 1.5rem; font-size: 1.1rem; font-weight: 700; }
    .preview-box { border: 2px dashed var(--dn-gold); padding: 1rem; border-radius: 0.5rem; text-align: center; background: rgba(201,169,110,0.05); max-width: 400px; }
    .preview-box img { max-width: 100%; max-height: 300px; }
</style>
@endpush

@section('content')

<div class="admin-page-header">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-concierge-bell me-2"></i>Services Page CMS</h1>
        <p class="page-subtitle">Manage your Services page content.</p>
    </div>
</div>

<form method="POST" action="{{ route('admin.services-page.update') }}" enctype="multipart/form-data" class="form-dn">
    @csrf

    <div class="form-section">
        <h4><i class="fas fa-rocket me-2"></i>Hero Section</h4>

        <div class="row g-3">
            <div class="col-12">
                <label class="form-label">Page Title</label>
                <input type="text" class="form-control" name="page_title" value="{{ $settings->page_title }}" placeholder="Our Services">
            </div>

            <div class="col-12">
                <label class="form-label">Page Description</label>
                <textarea class="form-control" name="page_description" rows="3">{{ $settings->page_description }}</textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label">Hero Image</label>
                <input type="file" class="form-control" name="hero_image" accept="image/*" onchange="previewServicesImage(this)">
                @if($settings->hero_image)
                    <div class="preview-box mt-2" id="services-image-preview">
                        <img loading="lazy" src="{{ asset('storage/' . $settings->hero_image) }}" alt="Hero">
                    </div>
                @else
                    <div class="preview-box mt-2" id="services-image-preview">
                        No image selected
                    </div>
                @endif
            </div>
            <div class="col-md-6">
                <label class="form-label">Mobile Hero Image</label>
                <input type="file" class="form-control" name="hero_mobile_image" accept="image/*">
                <small class="text-muted">Shown on phones/tablets (up to 768px). Portrait 900x1350 recommended. If empty, the desktop image is used.</small>
                @if($settings->hero_mobile_image)
                    <div class="preview-box mt-2">
                        <img loading="lazy" src="{{ asset('storage/' . $settings->hero_mobile_image) }}" alt="Mobile Hero">
                    </div>
                @endif
                @error('hero_mobile_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save me-2"></i>Save Changes
        </button>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">
            <i class="fas fa-times me-2"></i>Cancel
        </a>
    </div>
</form>

@endsection

@push('scripts')
<script>
function previewServicesImage(input) {
    const previewBox = document.getElementById('services-image-preview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewBox.innerHTML = '<img loading="lazy" src="' + e.target.result + '" alt="Preview" style="max-width: 100%; max-height: 300px;">';
        }
        reader.readAsDataURL(input.files[0]);
    } else {
        previewBox.innerHTML = 'No image selected';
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
