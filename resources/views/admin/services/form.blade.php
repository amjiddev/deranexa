@php
    $isEditing = isset($service) && $service->id;
    $title = $isEditing ? 'Edit Service' : 'Create Service';
    $action = $isEditing ? route('admin.services.update', $service) : route('admin.services.store');
    $method = $isEditing ? 'PATCH' : 'POST';
@endphp

@extends('layouts.admin')

@section('title', $title)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.services.index') }}">Services</a></li>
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
    .preview-box { border: 2px dashed var(--dn-gold); padding: 1rem; border-radius: 0.5rem; text-align: center; background: rgba(201,169,110,0.05); }
    .preview-box img { max-width: 100%; max-height: 300px; }
    .faq-item { background: rgba(201,169,110,0.04); padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem; }
    .faq-item .btn-remove-faq { float: right; }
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
        <h1 class="page-title"><i class="fas fa-server me-2"></i>{{ $title }}</h1>
    </div>
</div>

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="form-dn">
    @csrf
    @if($isEditing) @method($method) @endif

    {{-- ── Basic Information ────────────────────────────────── --}}
    <div class="form-section">
        <h4><i class="fas fa-info-circle me-2"></i>Basic Information</h4>

        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label">Service Title <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" 
                    value="{{ old('title', $service->title ?? '') }}" 
                    placeholder="e.g., Web Development" required>
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="text-muted">Slug will be auto-generated</small>
            </div>

            <div class="col-md-4">
                <label class="form-label">Order/Position</label>
                <input type="number" class="form-control @error('order') is-invalid @enderror" name="order" 
                    value="{{ old('order', $service->order ?? 0) }}" min="0">
                @error('order') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <label class="form-label">Description <span class="text-danger">*</span></label>
                <textarea id="description-editor" name="description" class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $service->description ?? '') }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Meta Title</label>
                <input type="text" class="form-control @error('meta_title') is-invalid @enderror" name="meta_title" 
                    value="{{ old('meta_title', $service->meta_title ?? '') }}" maxlength="255">
                @error('meta_title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="text-muted">For SEO (recommended: 50-60 characters)</small>
            </div>

            <div class="col-md-6">
                <label class="form-label">Meta Description</label>
                <textarea class="form-control @error('meta_description') is-invalid @enderror" name="meta_description" rows="2" maxlength="160">{{ old('meta_description', $service->meta_description ?? '') }}</textarea>
                @error('meta_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="text-muted">For SEO (recommended: 150-160 characters)</small>
            </div>
        </div>
    </div>

    {{-- ── Visual Settings ────────────────────────────────────── --}}
    <div class="form-section">
        <h4><i class="fas fa-image me-2"></i>Visual Settings</h4>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Thumbnail Image</label>
                <input type="file" class="form-control @error('thumbnail') is-invalid @enderror" name="thumbnail" 
                    accept="image/*" onchange="previewImage(this, 'thumbnail-preview')">
                <small class="text-muted">Formats: JPG, PNG, WebP | Max: 5MB</small>
                @error('thumbnail') <div class="invalid-feedback">{{ $message }}</div> @enderror

                @if($service->thumbnail ?? false)
                <div class="preview-box mt-2">
                    <img id="thumbnail-preview" loading="lazy" src="{{ asset('storage/' . $service->thumbnail) }}" alt="Thumbnail">
                </div>
                @else
                <div class="preview-box mt-2" id="thumbnail-preview">
                    No image selected
                </div>
                @endif
            </div>

            <div class="col-md-6">
                <label class="form-label">Icon (FontAwesome Class)</label>
                <input type="text" class="form-control @error('icon') is-invalid @enderror" id="icon-input" name="icon" 
                    value="{{ old('icon', $service->icon ?? '') }}" placeholder="e.g., fa-code">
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
                    <option value="active" {{ old('status', $service->status ?? '') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $service->status ?? '') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">
                    <input type="checkbox" name="show_on_landing" value="1" 
                        {{ old('show_on_landing', $service->show_on_landing ?? false) ? 'checked' : '' }}>
                    Show on Landing Page
                </label>
            </div>
        </div>
    </div>

    {{-- ── FAQs ─────────────────────────────────────────────── --}}
    <div class="form-section">
        <h4><i class="fas fa-question-circle me-2"></i>FAQs (Optional)</h4>

        <div id="faq-items-container">
            @forelse($service->getFaqs() ?? [] as $idx => $faq)
            <div class="faq-item">
                <div class="row g-2">
                    <div class="col-12">
                        <label class="form-label">Question {{ $idx + 1 }}</label>
                        <input type="text" class="form-control" name="faq_questions[]" 
                            value="{{ $faq['question'] ?? '' }}" placeholder="Enter question...">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Answer</label>
                        <textarea class="form-control" name="faq_answers[]" rows="2" placeholder="Enter answer...">{{ $faq['answer'] ?? '' }}</textarea>
                    </div>
                    <div class="col-12">
                        <button type="button" class="btn btn-sm btn-danger btn-remove-faq" onclick="removeFaqItem(this)">
                            <i class="fas fa-trash me-1"></i>Remove
                        </button>
                    </div>
                </div>
            </div>
            @empty
            @endforelse
        </div>

        <button type="button" class="btn btn-sm btn-secondary mt-3" id="add-faq-btn" onclick="addFaqItem()">
            <i class="fas fa-plus me-1"></i>Add FAQ Item
        </button>
    </div>

    {{-- ── Form Actions ─────────────────────────────────────── --}}
    <div class="d-flex gap-2 justify-content-between mt-4">
        <a href="{{ route('admin.services.index') }}" class="btn btn-dn-dark">
            <i class="fas fa-times me-2"></i>Cancel
        </a>
        <button type="submit" class="btn btn-gold">
            <i class="fas fa-save me-2"></i>{{ $isEditing ? 'Update' : 'Create' }} Service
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

// Image preview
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

// FAQ management
function addFaqItem() {
    const container = document.getElementById('faq-items-container');
    const count = container.querySelectorAll('.faq-item').length;
    const newItem = `
        <div class="faq-item">
            <div class="row g-2">
                <div class="col-12">
                    <label class="form-label">Question ${count + 1}</label>
                    <input type="text" class="form-control" name="faq_questions[]" placeholder="Enter question...">
                </div>
                <div class="col-12">
                    <label class="form-label">Answer</label>
                    <textarea class="form-control" name="faq_answers[]" rows="2" placeholder="Enter answer..."></textarea>
                </div>
                <div class="col-12">
                    <button type="button" class="btn btn-sm btn-danger btn-remove-faq" onclick="removeFaqItem(this)">
                        <i class="fas fa-trash me-1"></i>Remove
                    </button>
                </div>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', newItem);
}

function removeFaqItem(button) {
    button.closest('.faq-item').remove();
}
</script>
@endpush
