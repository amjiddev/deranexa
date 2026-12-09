@extends('layouts.admin')

@section('title', 'Case Studies Page Settings')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}">Dashboard</a>
    </li>
    <li class="breadcrumb-item active">
        <i class="fas fa-briefcase me-2"></i>Case Studies Page
    </li>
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
        <h1 class="page-title"><i class="fas fa-briefcase me-2"></i>Case Studies Page Settings</h1>
        <p class="page-subtitle">Configure the hero section for your case studies page</p>
    </div>
</div>

@if($errors->any())
    <div class="alert alert-danger" style="background-color: rgba(244, 67, 54, 0.1); border: 1px solid rgba(244, 67, 54, 0.3); color: #f44336; border-radius: 0.35rem; padding: 1rem; margin-bottom: 1.5rem;">
        <i class="fas fa-exclamation-circle me-2"></i>
        <strong>Please fix the following errors:</strong>
        <ul class="mb-0 mt-1 ps-3">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success" style="background-color: rgba(76, 175, 80, 0.1); border: 1px solid rgba(76, 175, 80, 0.3); color: #4caf50; border-radius: 0.35rem; padding: 1rem; margin-bottom: 1.5rem;">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
    </div>
@endif

<form method="POST" action="{{ route('admin.case-study-page.update') }}" enctype="multipart/form-data" class="form-dn">
    @csrf

    {{-- Hero Section --}}
    <div class="form-section">
        <h4><i class="fas fa-rocket me-2"></i>Hero Section</h4>
        
        <div class="row g-3">
            {{-- Hero Title --}}
            <div class="col-12">
                <label class="form-label">Hero Section Title <span class="text-danger">*</span></label>
                <input 
                    type="text" 
                    name="hero_title"
                    value="{{ old('hero_title', $settings->hero_title) }}"
                    placeholder="e.g., Case Studies"
                    class="form-control @error('hero_title') is-invalid @enderror"
                    required
                >
                @error('hero_title')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            {{-- Hero Description --}}
            <div class="col-12">
                <label class="form-label">Hero Section Description</label>
                <textarea 
                    name="hero_description"
                    placeholder="e.g., In-depth analysis of our successful projects"
                    rows="3"
                    class="form-control @error('hero_description') is-invalid @enderror"
                >{{ old('hero_description', $settings->hero_description) }}</textarea>
                @error('hero_description')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            {{-- Hero Image --}}
            <div class="col-md-6">
                <label class="form-label">Hero Section Background Image</label>
                <input 
                    type="file"
                    name="hero_image"
                    accept="image/*"
                    class="form-control @error('hero_image') is-invalid @enderror"
                    onchange="previewCaseStudyImage(this)"
                >
                <small class="text-muted">Supported formats: PNG, JPG, GIF (Max 5MB)</small>
                
                @if($settings->hero_image)
                <div class="preview-box mt-2" id="case-study-image-preview">
                    <img loading="lazy" src="{{ asset('storage/' . $settings->hero_image) }}" alt="Current hero image">
                </div>
                @else
                <div class="preview-box mt-2" id="case-study-image-preview">
                    No image selected
                </div>
                @endif
                
                @error('hero_image')
                    <span class="invalid-feedback d-block">{{ $message }}</span>
                @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Mobile Hero Image</label>
                <input
                    type="file"
                    name="hero_mobile_image"
                    accept="image/*"
                    class="form-control @error('hero_mobile_image') is-invalid @enderror"
                >
                <small class="text-muted">Shown on phones/tablets (up to 768px). Portrait 900x1350 recommended. If empty, the desktop image is used.</small>

                @if($settings->hero_mobile_image)
                <div class="preview-box mt-2">
                    <img loading="lazy" src="{{ asset('storage/' . $settings->hero_mobile_image) }}" alt="Current mobile hero image">
                </div>
                @endif

                @error('hero_mobile_image')
                    <span class="invalid-feedback d-block">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Save Button --}}
        <div class="mt-4">
            <button type="submit" class="btn btn-dn-gold">
                <i class="fas fa-save me-2"></i>Save Settings
            </button>
        </div>
    </div>
</form>

@endsection

@push('scripts')
<script>
function previewCaseStudyImage(input) {
    const previewBox = document.getElementById('case-study-image-preview');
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
