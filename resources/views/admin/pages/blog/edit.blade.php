@extends('layouts.admin')

@section('title', 'Blog Page CMS')

@section('breadcrumb')
    <li class="breadcrumb-item active">Blog Page</li>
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
    .preview-box img { max-width: 100%; max-height: 300px; border-radius: 4px; }
</style>
@endpush

@section('content')

<div class="admin-page-header">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-blog me-2"></i>Blog Page CMS</h1>
        <p class="page-subtitle">Manage your Blog page content and hero section.</p>
    </div>
</div>

<form method="POST" action="{{ route('admin.blog-page.update') }}" enctype="multipart/form-data" class="form-dn">
    @csrf

    <div class="form-section">
        <h4><i class="fas fa-image me-2"></i>Hero Section</h4>

        <div class="row g-3">
            <div class="col-12">
                <label class="form-label">Hero Title</label>
                <input type="text" class="form-control" name="hero_title" value="{{ $settings->hero_title ?? 'Our Blog' }}" placeholder="Our Blog">
            </div>

            <div class="col-12">
                <label class="form-label">Hero Description</label>
                <textarea class="form-control" name="hero_description" rows="3" placeholder="Insights and expertise from our team">{{ $settings->hero_description ?? 'Insights and expertise from our team' }}</textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label">Hero Image</label>
                <input type="file" class="form-control" name="hero_image" accept="image/*" onchange="previewBlogImage(this)">
                <small class="text-muted">JPG, PNG, WebP, GIF | Max: 5MB</small>
                
                @if($settings->hero_image)
                    <div class="preview-box mt-2" id="blog-image-preview">
                        <img loading="lazy" src="{{ asset('storage/' . $settings->hero_image) }}" alt="Hero">
                    </div>
                @else
                    <div class="preview-box mt-2" id="blog-image-preview">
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

    {{-- FAQ Section Toggle --}}
    <div class="form-section">
        <h4><i class="fas fa-question-circle me-2"></i>FAQ Section</h4>
        
        <div class="row g-3">
            <div class="col-12">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    Enable FAQ section on the blog page. FAQs are managed in the 
                    <a href="{{ route('admin.modules.faqs.index') }}" class="alert-link">FAQ Module</a>.
                </div>
            </div>
            <div class="col-12">
                <label class="form-check form-switch">
                    <input type="hidden" name="faq_enabled" value="0">
                    <input type="checkbox" class="form-check-input" name="faq_enabled" value="1" {{ ($settings->faq_enabled ?? false) ? 'checked' : '' }}>
                    <span class="form-check-label"><strong>Show FAQ Section on Blog Page</strong></span>
                </label>
                <small class="form-text text-muted d-block mt-1">
                    When enabled, FAQs will appear above the "Have a Project in Mind?" section.
                </small>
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
function previewBlogImage(input) {
    const previewBox = document.getElementById('blog-image-preview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewBox.innerHTML = '<img loading="lazy" src="' + e.target.result + '" alt="Preview" style="max-width: 100%; max-height: 300px; border-radius: 4px;">';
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
