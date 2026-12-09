@php
    $isEditing = isset($subService) && $subService->id;
    $title = $isEditing ? 'Edit Sub-Service' : 'Create Sub-Service';
    $action = $isEditing ? route('admin.sub-services.update', $subService) : route('admin.sub-services.store');
    $method = $isEditing ? 'PATCH' : 'POST';
@endphp

@extends('layouts.admin')

@section('title', $title)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.sub-services.index') }}">Sub-Services</a></li>
    <li class="breadcrumb-item active">{{ $title }}</li>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/43.0.0/ckeditor5.css">
<style>
    .form-section { margin-bottom: 2.5rem; padding: 2rem; border-left: 4px solid var(--dn-gold); background: rgba(201,169,110,0.04); }
    .form-section h4 { color: var(--dn-gold); margin-bottom: 1.5rem; font-size: 1rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; }
    .icon-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(50px, 1fr)); gap: 0.5rem; max-height: 400px; overflow-y: auto; }
    .icon-option { cursor: pointer; padding: 0.75rem; text-align: center; border: 2px solid rgba(201,169,110,0.2); border-radius: 0.5rem; transition: all 0.2s ease; }
    .icon-option:hover { border-color: var(--dn-gold); background: rgba(201,169,110,0.1); }
    .icon-option.selected { border-color: var(--dn-gold); background: rgba(201,169,110,0.2); }
    .icon-option i { font-size: 1.5rem; color: var(--dn-gold); display: block; margin-bottom: 0.25rem; }
    .icon-option small { font-size: 0.65rem; color: var(--dn-text-muted); word-break: break-word; }
    .ck-editor__editable { min-height: 200px; background-color: #3a3a3a !important; color: var(--dn-text) !important; }
    .ck-editor__editable h1, .ck-editor__editable h2, .ck-editor__editable h3 { color: var(--dn-gold) !important; }
    .ck-editor__editable a { color: var(--dn-gold) !important; }
    textarea.form-control { background-color: #3a3a3a !important; color: var(--dn-text) !important; border-color: rgba(201, 169, 110, 0.25) !important; }
    textarea.form-control::placeholder { color: rgba(201, 169, 110, 0.4) !important; }
    textarea.form-control:focus { background-color: #3a3a3a !important; border-color: var(--dn-gold) !important; color: var(--dn-text) !important; }
</style>
@endpush

@section('content')

<div class="admin-page-header">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-puzzle-piece me-2"></i>{{ $title }}</h1>
    </div>
</div>

<form method="POST" action="{{ $action }}" class="form-dn">
    @csrf
    @if($isEditing) @method($method) @endif

    {{-- ── Basic Information ────────────────────────────────── --}}
    <div class="form-section">
        <h4><i class="fas fa-info-circle me-2"></i>Basic Information</h4>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Parent Service <span class="text-danger">*</span></label>
                <select name="service_id" class="form-select @error('service_id') is-invalid @enderror" required>
                    <option value="">-- Select Service --</option>
                    @foreach($services as $svc)
                    <option value="{{ $svc->id }}" 
                        {{ old('service_id', $subService->service_id ?? '') == $svc->id ? 'selected' : '' }}>
                        {{ $svc->title }}
                    </option>
                    @endforeach
                </select>
                @error('service_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Sub-Service Title <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" 
                    value="{{ old('title', $subService->title ?? '') }}" 
                    placeholder="e.g., Frontend Development" required>
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="text-muted">Slug will be auto-generated</small>
            </div>

            <div class="col-md-6">
                <label class="form-label">Order/Position</label>
                <input type="number" class="form-control @error('order') is-invalid @enderror" name="order" 
                    value="{{ old('order', $subService->order ?? 0) }}" min="0">
                @error('order') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6"></div>

            <div class="col-12">
                <label class="form-label">Description <span class="text-danger">*</span></label>
                <textarea id="description-editor" name="description" class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $subService->description ?? '') }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>

    {{-- ── Visual Settings ────────────────────────────────────── --}}
    <div class="form-section">
        <h4><i class="fas fa-palette me-2"></i>Visual Settings</h4>

        <div class="row g-3">
            <div class="col-12">
                <label class="form-label">Icon (FontAwesome Class)</label>
                <input type="text" class="form-control @error('icon') is-invalid @enderror" id="icon-input" name="icon" 
                    value="{{ old('icon', $subService->icon ?? '') }}" placeholder="e.g., fa-code">
                @error('icon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="text-muted">Enter FontAwesome 6 class. Leave empty to browse below.</small>

                <div class="mt-3">
                    <label class="form-label">Browse Icons:</label>
                    <div class="icon-grid" id="icon-grid"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Status & Visibility ───────────────────────────────── --}}
    <div class="form-section">
        <h4><i class="fas fa-eye me-2"></i>Status & Visibility</h4>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Status</label>
                <select name="status" class="form-select @error('status') is-invalid @enderror">
                    <option value="active" {{ old('status', $subService->status ?? '') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $subService->status ?? '') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">
                    <input type="checkbox" name="show_on_landing" value="1" 
                        {{ old('show_on_landing', $subService->show_on_landing ?? false) ? 'checked' : '' }}>
                    Show on Landing Page
                </label>
            </div>
        </div>
    </div>

    {{-- ── Form Actions ─────────────────────────────────────── --}}
    <div class="d-flex gap-2 justify-content-between mt-4">
        <a href="{{ route('admin.sub-services.index') }}" class="btn btn-dn-dark">
            <i class="fas fa-times me-2"></i>Cancel
        </a>
        <button type="submit" class="btn btn-gold">
            <i class="fas fa-save me-2"></i>{{ $isEditing ? 'Update' : 'Create' }} Sub-Service
        </button>
    </div>

</form>

@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/43.0.0/ckeditor5.umd.js"></script>
<script>
// CKEditor initialization
const { ClassicEditor, Essentials, Heading, Bold, Italic, Link, List, Paragraph, Underline } = CKEDITOR;

ClassicEditor
    .create(document.getElementById('description-editor'), {
        plugins: [Essentials, Heading, Bold, Italic, Underline, Link, List, Paragraph],
        toolbar: ['heading', '|', 'bold', 'italic', 'underline', 'link', 'bulletedList', 'numberedList']
    })
    .catch(error => console.error(error));

// Icon selection
const icons = [
    'fa-code', 'fa-mobile', 'fa-database', 'fa-cloud', 'fa-shield', 'fa-rocket',
    'fa-chart-line', 'fa-users', 'fa-cog', 'fa-bell', 'fa-mail', 'fa-globe',
    'fa-cube', 'fa-puzzle-piece', 'fa-wrench', 'fa-lightbulb', 'fa-bolt', 'fa-star',
    'fa-heart', 'fa-check', 'fa-times', 'fa-exclamation', 'fa-info', 'fa-question',
    'fa-download', 'fa-upload', 'fa-refresh', 'fa-lock', 'fa-unlock', 'fa-eye',
    'fa-user', 'fa-group', 'fa-cart', 'fa-dollar', 'fa-calendar', 'fa-clock',
    'fa-map', 'fa-phone', 'fa-envelope', 'fa-video', 'fa-camera', 'fa-image'
];

const iconGrid = document.getElementById('icon-grid');
const iconInput = document.getElementById('icon-input');

icons.forEach(icon => {
    const div = document.createElement('div');
    div.className = 'icon-option' + (iconInput.value === icon ? ' selected' : '');
    div.innerHTML = `<i class="fas ${icon}"></i><small>${icon}</small>`;
    div.onclick = function() {
        document.querySelectorAll('.icon-option').forEach(el => el.classList.remove('selected'));
        this.classList.add('selected');
        iconInput.value = icon;
    };
    iconGrid.appendChild(div);
});
</script>
@endpush
