@extends('layouts.admin')

@section('title', 'Team Page Settings')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}">Dashboard</a>
    </li>
    <li class="breadcrumb-item active">
        <i class="fas fa-users me-2"></i>Team Page
    </li>
@endsection

@push('styles')
<style>
    /* AGGRESSIVE full-width override - target the exact compiled CSS constraint */
    main.admin-content > .admin-content-container {
        max-width: 100vw !important;
        width: 100vw !important;
        margin-left: calc(-50vw + 50%) !important;
    }
    
    .admin-content-container {
        max-width: 100vw !important;
        width: 100vw !important;
        margin-left: calc(-50vw + 50%) !important;
    }
    
    /* Fallback: override through selector specificity */
    .admin-body .admin-content > .admin-content-container {
        max-width: 100vw !important;
        width: 100vw !important;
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
        <h1 class="page-title"><i class="fas fa-users me-2"></i>Team Page Settings</h1>
        <p class="page-subtitle">Configure the hero section for your team page</p>
    </div>
</div>

@if($errors->any())
    <div class="alert alert-danger" style="background-color: rgba(244, 67, 54, 0.1); border: 1px solid rgba(244, 67, 54, 0.3); color: #f44336; border-radius: 0.35rem; padding: 1rem; margin-bottom: 1.5rem;">
        <strong>Validation Errors:</strong>
        <ul class="mb-0 mt-2">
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

<form action="{{ route('admin.team-page.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="form-section">
        <h4><i class="fas fa-heading me-2"></i>Hero Section</h4>
        
        <div class="row">
            {{-- Hero Title --}}
            <div class="col-lg-6 mb-3">
                <label for="hero_title" class="form-label">Hero Title</label>
                <input 
                    type="text" 
                    class="form-control @error('hero_title') is-invalid @enderror" 
                    id="hero_title"
                    name="hero_title"
                    value="{{ old('hero_title', $settings->hero_title) }}"
                    placeholder="e.g., Meet Our Team"
                >
                @error('hero_title')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            {{-- Items Per Page --}}
            <div class="col-lg-6 mb-3">
                <label for="items_per_page" class="form-label">Team Members Per Page</label>
                <input 
                    type="number" 
                    class="form-control @error('items_per_page') is-invalid @enderror" 
                    id="items_per_page"
                    name="items_per_page"
                    value="{{ old('items_per_page', $settings->items_per_page) }}"
                    min="1"
                    max="100"
                    placeholder="12"
                >
                <small class="text-muted">Number of team members to display per page (1-100)</small>
                @error('items_per_page')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Hero Description --}}
        <div class="mb-3">
            <label for="hero_description" class="form-label">Hero Description</label>
            <textarea 
                class="form-control @error('hero_description') is-invalid @enderror" 
                id="hero_description"
                name="hero_description"
                rows="4"
                placeholder="A brief description displayed under the hero title"
            >{{ old('hero_description', $settings->hero_description) }}</textarea>
            @error('hero_description')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        {{-- Hero Image --}}
        <div class="mb-3">
            <label for="hero_image" class="form-label">Hero Background Image</label>
            <div class="mb-2">
                <input 
                    type="file" 
                    class="form-control @error('hero_image') is-invalid @enderror" 
                    id="hero_image"
                    name="hero_image"
                    accept="image/*"
                >
                <small class="text-muted d-block mt-1">Max size: 5MB. Recommended: 1920x300px</small>
                @error('hero_image')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            @if($settings->hero_image)
                <div class="preview-box">
                    <img loading="lazy" src="{{ $settings->getHeroImageUrl() }}" alt="Hero Image" class="img-fluid">
                    <small class="d-block mt-2 text-muted">Current Image</small>
                </div>
            @endif
        </div>

        {{-- Mobile Hero Image --}}
        <div class="mb-3">
            <label for="hero_mobile_image" class="form-label">Mobile Hero Image</label>
            <div class="mb-2">
                <input
                    type="file"
                    class="form-control @error('hero_mobile_image') is-invalid @enderror"
                    id="hero_mobile_image"
                    name="hero_mobile_image"
                    accept="image/*"
                >
                <small class="text-muted d-block mt-1">Shown on phones/tablets (up to 768px). Portrait 900x1350 recommended. If empty, the desktop image is used.</small>
                @error('hero_mobile_image')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            @if($settings->hero_mobile_image)
                <div class="preview-box">
                    <img loading="lazy" src="{{ $settings->getHeroMobileImageUrl() }}" alt="Mobile Hero Image" class="img-fluid">
                    <small class="d-block mt-2 text-muted">Current Mobile Image</small>
                </div>
            @endif
        </div>
    </div>

    {{-- Submit Button --}}
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save me-2"></i>Save Changes
        </button>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
            <i class="fas fa-times me-2"></i>Cancel
        </a>
    </div>
</form>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Force full-width - ensure containers have no max-width
        const contentContainer = document.querySelector('.admin-content-container');
        const adminContent = document.querySelector('.admin-content');
        const adminMain = document.querySelector('.admin-main');
        
        if (contentContainer) contentContainer.style.maxWidth = 'none';
        if (adminContent) adminContent.style.maxWidth = 'none';
        if (adminMain) adminMain.style.maxWidth = 'none';
    });
</script>
@endpush

@endsection
