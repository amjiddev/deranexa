@extends('layouts.admin')

@section('title','Cookie Policy')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Admin</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.settings.general.index') }}">Settings</a></li>
    <li class="breadcrumb-item active">Cookie Policy</li>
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
</style>
@endpush

@section('content')

<div class="admin-page-header">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-cookie me-2"></i>Cookie Policy</h1>
    </div>
</div>

<div class="row">
    <div class="col-lg-3">
        @include('admin.partials.settings-sidebar')
    </div>
    <div class="col-lg-9">
        <form method="POST" action="{{ route('admin.settings.legal.cookie.update') }}" class="form-dn">
    @csrf
    @method('PATCH')

    {{-- ── Header Information ────────────────────────────────────── --}}
    <div class="form-section">
        <h4><i class="fas fa-info-circle me-2"></i>Header Information</h4>

        <div class="row g-3">
            <div class="col-12">
                <label class="form-label">Page Title <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" 
                    value="{{ old('title', $policy->title) }}" required>
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            @if($policy->exists)
            <div class="col-12">
                <div class="version-info">
                    <strong style="color: var(--dn-gold);">Version: {{ $policy->version }}</strong><br>
                    <small>Last updated: {{ $policy->getPublishedDateFormatted() }}</small>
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
                <textarea id="content-editor" name="content" class="form-control @error('content') is-invalid @enderror" required>{{ old('content', $policy->content) }}</textarea>
                @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>

    {{-- ── Form Actions ─────────────────────────────────────────── --}}
    <div class="d-flex gap-2 justify-content-between mt-4">
        <a href="{{ route('dashboard') }}" class="btn btn-dn-dark">
            <i class="fas fa-times me-2"></i>Cancel
        </a>
        <button type="submit" class="btn btn-gold">
            <i class="fas fa-save me-2"></i>Save Policy
        </button>
    </div>

</form>
    </div>
</div>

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
