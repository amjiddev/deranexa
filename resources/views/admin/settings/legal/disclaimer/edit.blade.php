@extends('layouts.admin')

@section('title','Disclaimer')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Admin</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.settings.general.index') }}">Settings</a></li>
    <li class="breadcrumb-item active">Disclaimer</li>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/43.0.0/ckeditor5.css">
<style>
    .form-section { margin-bottom: 2.5rem; padding: 2rem; border-left: 4px solid var(--dn-gold); background: rgba(201,169,110,0.04); }
    .form-section h4 { color: var(--dn-gold); margin-bottom: 1.5rem; font-size: 1rem; font-weight: 700; text-transform: uppercase; }
    .ck-editor__editable { min-height: 400px; background-color: #3a3a3a !important; color: var(--dn-text) !important; }
    .ck-editor__editable h1, .ck-editor__editable h2, .ck-editor__editable h3 { color: var(--dn-gold) !important; }
    .ck-editor__editable a { color: var(--dn-gold) !important; }
    .version-info { background: rgba(201,169,110,0.1); padding: 1rem; border-radius: 0.5rem; border-left: 4px solid var(--dn-gold); }
    .version-info small { color: var(--dn-text-muted); }
    textarea.form-control { background-color: #3a3a3a !important; color: var(--dn-text) !important; border-color: rgba(201, 169, 110, 0.25) !important; }
    textarea.form-control::placeholder { color: rgba(201, 169, 110, 0.4) !important; }
    textarea.form-control:focus { background-color: #3a3a3a !important; border-color: var(--dn-gold) !important; color: var(--dn-text) !important; }
    .hero-preview { max-width: 100%; height: 200px; border-radius: 0.5rem; border: 2px solid rgba(201,169,110,0.2); object-fit: cover; margin-top: 1rem; }
</style>
@endpush

@section('content')

<div class="admin-page-header">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-exclamation-triangle me-2"></i>Disclaimer</h1>
    </div>
</div>

<form method="POST" action="{{ route('admin.settings.legal.disclaimer.update') }}" class="form-dn" enctype="multipart/form-data">
    @csrf
    @method('PATCH')

    {{-- ── Hero Section ────────────────────────────────────── --}}
    <div class="form-section">
        <h4><i class="fas fa-image me-2"></i>Hero Section</h4>

        <div class="row g-3">
            <div class="col-12">
                <label class="form-label">Page Title <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" 
                    value="{{ old('title', $disclaimer->title) }}" placeholder="Enter page title" required>
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <label class="form-label">Hero Description</label>
                <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                    rows="3" placeholder="Enter hero section description">{{ old('description', $disclaimer->description) }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <label class="form-label">Hero Background Image</label>
                <input type="file" class="form-control @error('hero_image') is-invalid @enderror" name="hero_image" 
                    accept="image/*">
                <small class="form-text text-muted">PNG, JPG, WebP (Max 5MB)</small>
                @error('hero_image') <div class="invalid-feedback">{{ $message }}</div> @enderror

                @if($disclaimer->hero_image)
                    <div class="mt-3">
                        <p class="mb-2 small"><strong>Current Image:</strong></p>
                        <img loading="lazy" src="{{ Storage::url($disclaimer->hero_image) }}" alt="Hero" class="hero-preview">
                    </div>
                @endif
            </div>

            <div class="col-12">
                <label class="form-label">Mobile Hero Image</label>
                <input type="file" class="form-control @error('hero_mobile_image') is-invalid @enderror" name="hero_mobile_image"
                    accept="image/*">
                <small class="form-text text-muted">Shown on phones/tablets (up to 768px). Portrait 900x1350 recommended. If empty, the desktop image is used.</small>
                @error('hero_mobile_image') <div class="invalid-feedback">{{ $message }}</div> @enderror

                @if($disclaimer->hero_mobile_image)
                    <div class="mt-3">
                        <p class="mb-2 small"><strong>Current Mobile Image:</strong></p>
                        <img loading="lazy" src="{{ Storage::url($disclaimer->hero_mobile_image) }}" alt="Mobile Hero" class="hero-preview">
                    </div>
                @endif
            </div>

            @if($disclaimer->exists)
            <div class="col-12">
                <div class="version-info">
                    <strong style="color: var(--dn-gold);">Version: {{ $disclaimer->version }}</strong><br>
                    <small>Last updated: {{ $disclaimer->getPublishedDateFormatted() }}</small>
                </div>
            </div>
            @endif
        </div>
    </div>

    {{-- ── Content ────────────────────────────────────────────────── --}}
    <div class="form-section">
        <h4><i class="fas fa-pencil me-2"></i>Content</h4>

        <div class="row g-3">
            <div class="col-12">
                <label class="form-label">Content <span class="text-danger">*</span></label>
                <textarea id="content-editor" name="content" class="form-control @error('content') is-invalid @enderror" required>{{ old('content', $disclaimer->content) }}</textarea>
                @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>

    {{-- ── Form Actions ─────────────────────── --}}
    <div class="d-flex gap-2 justify-content-between mt-4">
        <a href="{{ route('dashboard') }}" class="btn btn-dn-dark">
            <i class="fas fa-times me-2"></i>Cancel
        </a>
        <button type="submit" class="btn btn-gold">
            <i class="fas fa-save me-2"></i>Save Disclaimer
        </button>
    </div>

</form>

@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/43.0.0/ckeditor5.umd.js"></script>
<script>
const { ClassicEditor, Essentials, Heading, Bold, Italic, Link, List, Paragraph, Underline, Image, ImageUpload } = CKEDITOR;

ClassicEditor
    .create(document.getElementById('content-editor'), {
        plugins: [Essentials, Heading, Bold, Italic, Underline, Link, List, Paragraph, Image, ImageUpload],
        toolbar: ['heading', '|', 'bold', 'italic', 'underline', 'link', 'bulletedList', 'numberedList', '|', 'imageUpload'],
        image: {
            upload: {
                types: ['jpeg', 'png', 'gif', 'webp']
            }
        },
        simpleUpload: {
            uploadUrl: '{{ route('upload-ckeditor') }}'
        }
    })
    .catch(error => console.error(error));
</script>
@endpush
