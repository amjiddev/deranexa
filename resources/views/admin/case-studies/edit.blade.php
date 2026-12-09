@extends('layouts.admin')

@section('title','Edit Case Study')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.case-studies.index') }}">Case Studies</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/43.0.0/ckeditor5.css">
<style>
    .form-section { margin-bottom: 2.5rem; padding: 2rem; border-left: 4px solid var(--dn-gold); background: rgba(201,169,110,0.04); }
    .form-section h4 { color: var(--dn-gold); margin-bottom: 1.5rem; font-size: 1rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; }
    .preview-box { border: 2px dashed var(--dn-gold); padding: 1rem; border-radius: 0.5rem; text-align: center; background: rgba(201,169,110,0.05); }
    .preview-box img { max-width: 100%; max-height: 300px; border-radius: 0.5rem; }
    .ck-editor__editable { min-height: 250px; background-color: #3a3a3a !important; color: var(--dn-text) !important; }
    .ck-editor__editable h1, .ck-editor__editable h2, .ck-editor__editable h3 { color: var(--dn-gold) !important; }
    .ck-editor__editable a { color: var(--dn-gold) !important; }
    textarea.form-control { background-color: #3a3a3a !important; color: var(--dn-text) !important; border-color: rgba(201, 169, 110, 0.25) !important; }
    textarea.form-control::placeholder { color: rgba(201, 169, 110, 0.4) !important; }
    textarea.form-control:focus { background-color: #3a3a3a !important; border-color: var(--dn-gold) !important; color: var(--dn-text) !important; }
    .file-info-existing { background: rgba(201,169,110,0.1); padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem; }
    .file-info-existing i { color: var(--dn-gold); }
</style>
@endpush

@section('content')

<div class="admin-page-header">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-edit me-2"></i>Edit Case Study</h1>
    </div>
</div>

<form method="POST" action="{{ route('admin.case-studies.update', $caseStudy) }}" enctype="multipart/form-data" class="form-dn" novalidate>
    @csrf
    @method('PATCH')

    {{-- ── Basic Information ────────────────────────────────── --}}
    <div class="form-section">
        <h4><i class="fas fa-info-circle me-2"></i>Basic Information</h4>

        <div class="row g-3">
            <div class="col-12">
                <label class="form-label">Case Study Title <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" 
                    value="{{ old('title', $caseStudy->title) }}" 
                    placeholder="e.g., E-Commerce Platform Redesign" required>
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Industry</label>
                <input type="text" class="form-control @error('industry') is-invalid @enderror" name="industry" 
                    value="{{ old('industry', $caseStudy->industry) }}" 
                    placeholder="e.g., E-Commerce, Technology">
                @error('industry') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Status</label>
                <select name="status" class="form-select @error('status') is-invalid @enderror">
                    <option value="active" {{ old('status', $caseStudy->status) === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $caseStudy->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Website URL</label>
                <input type="url" class="form-control @error('website_url') is-invalid @enderror" name="website_url" 
                    value="{{ old('website_url', $caseStudy->website_url) }}" 
                    placeholder="e.g., https://example.com">
                @error('website_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="text-muted">Optional: Link displayed on the card button</small>
            </div>

            <div class="col-12">
                <label class="form-label">Description <span class="text-danger">*</span></label>
                <textarea class="form-control @error('description') is-invalid @enderror" name="description" 
                    rows="3" placeholder="Brief overview of the case study" required>{{ old('description', $caseStudy->description) }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <label class="form-label">Content <span class="text-danger">*</span></label>
                <textarea id="content-editor" name="content" class="form-control @error('content') is-invalid @enderror" required>{{ old('content', $caseStudy->content) }}</textarea>
                @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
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
                <small class="text-muted">Formats: JPG, PNG, WebP, GIF | Max: 5MB</small>
                @error('thumbnail') <div class="invalid-feedback">{{ $message }}</div> @enderror

                @if($caseStudy->thumbnail)
                <div class="preview-box mt-2">
                    <img id="thumbnail-preview" loading="lazy" src="{{ asset('storage/' . $caseStudy->thumbnail) }}" alt="Thumbnail">
                </div>
                @else
                <div class="preview-box mt-2" id="thumbnail-preview">
                    No image selected
                </div>
                @endif
            </div>

            <div class="col-md-6">
                <label class="form-label">Hero Background Image</label>
                <input type="file" class="form-control @error('background_image') is-invalid @enderror" name="background_image" 
                    accept="image/*" onchange="previewImage(this, 'background-preview')">
                <small class="text-muted">Formats: JPG, PNG, WebP, GIF | Max: 5MB</small>
                @error('background_image') <div class="invalid-feedback">{{ $message }}</div> @enderror

                @if($caseStudy->background_image ?? false)
                <div class="preview-box mt-2">
                    <img id="background-preview" loading="lazy" src="{{ asset('storage/' . $caseStudy->background_image) }}" alt="Background">
                </div>
                @else
                <div class="preview-box mt-2" id="background-preview">
                    No image selected
                </div>
                @endif
            </div>

            <div class="col-md-6">
                <label class="form-label">Mobile Hero Background Image</label>
                <input type="file" class="form-control @error('background_mobile_image') is-invalid @enderror" name="background_mobile_image"
                    accept="image/*" onchange="previewImage(this, 'background-mobile-preview')">
                <small class="text-muted">Shown on phones/tablets (up to 768px). Portrait 900x1350 recommended. If empty, the desktop image is used.</small>
                @error('background_mobile_image') <div class="invalid-feedback">{{ $message }}</div> @enderror

                @if($caseStudy->background_mobile_image ?? false)
                <div class="preview-box mt-2">
                    <img id="background-mobile-preview" loading="lazy" src="{{ asset('storage/' . $caseStudy->background_mobile_image) }}" alt="Mobile Background">
                </div>
                @else
                <div class="preview-box mt-2" id="background-mobile-preview">
                    No image selected
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ── Download File ────────────────────────────────────── --}}
    <div class="form-section">
        <h4><i class="fas fa-file-pdf me-2"></i>Download File</h4>

        @if($caseStudy->file_download)
        <div class="file-info-existing">
            <div class="mb-2">
                <i class="fas fa-file-pdf me-2"></i>
                <strong>Current File:</strong> {{ basename($caseStudy->file_download) }}
                <br>
                <small style="color: var(--dn-text-muted);">Size: {{ $caseStudy->getFileSizeInMb() }} MB</small>
            </div>
        </div>
        @endif

        <div class="row g-3">
            <div class="col-12">
                <label class="form-label">Upload New PDF (optional)</label>
                <input type="file" class="form-control @error('file_download') is-invalid @enderror" name="file_download" 
                    accept=".pdf" onchange="updateFileInfo(this)">
                <small class="text-muted">Format: PDF only | Max: 10MB | Leave empty to keep existing file</small>
                @error('file_download') <div class="invalid-feedback">{{ $message }}</div> @enderror

                <div id="file-info" class="mt-2" style="display: none;">
                    <span style="color: var(--dn-gold);"><i class="fas fa-check me-2"></i>File selected: <strong id="file-name"></strong></span>
                </div>
            </div>
        </div>
    </div>

    {{-- ── SEO Settings ─────────────────────────────────────── --}}
    <div class="form-section">
        <h4><i class="fas fa-search me-2"></i>SEO Settings</h4>

        <div class="row g-3">
            <div class="col-12">
                <label class="form-label">Meta Title</label>
                <input type="text" class="form-control @error('meta_title') is-invalid @enderror" name="meta_title" 
                    value="{{ old('meta_title', $caseStudy->meta_title) }}" maxlength="255">
                @error('meta_title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="text-muted">For SEO (recommended: 50-60 characters)</small>
            </div>

            <div class="col-12">
                <label class="form-label">Meta Description</label>
                <textarea class="form-control @error('meta_description') is-invalid @enderror" name="meta_description" rows="2" maxlength="160">{{ old('meta_description', $caseStudy->meta_description) }}</textarea>
                @error('meta_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="text-muted">For SEO (recommended: 150-160 characters)</small>
            </div>
        </div>
    </div>

    {{-- ── Form Actions ─────────────────────────────────────── --}}
    <div class="d-flex gap-2 justify-content-between mt-4">
        <a href="{{ route('admin.case-studies.index') }}" class="btn btn-dn-dark">
            <i class="fas fa-times me-2"></i>Cancel
        </a>
        <button type="submit" class="btn btn-gold">
            <i class="fas fa-save me-2"></i>Save Changes
        </button>
    </div>

</form>

@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/43.0.0/ckeditor5.umd.js"></script>
<script>
// CKEditor initialization
const { ClassicEditor, Essentials, Heading, Bold, Italic, Link, List, Paragraph, Underline, Image, ImageUpload } = CKEDITOR;

let editor;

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
            uploadUrl: '{{ route('upload-ckeditor') }}',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        }
    })
    .then(editorInstance => {
        editor = editorInstance;
    })
    .catch(error => console.error(error));

const form = document.querySelector('form.form-dn');
if (form) {
    form.addEventListener('submit', function (e) {
        e.preventDefault();

        if (!editor) {
            alert('The editor is still loading. Please wait a moment and try again.');
            return false;
        }

        const content = editor.getData();
        const contentField = document.getElementById('content-editor');
        contentField.value = content;

        if (!content || content.trim() === '' || content === '<p>&nbsp;</p>') {
            alert('Please add some content to your case study.');
            return false;
        }

        this.submit();
    });
}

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

// File info
function updateFileInfo(input) {
    const fileInfo = document.getElementById('file-info');
    const fileName = document.getElementById('file-name');
    if (input.files && input.files[0]) {
        fileName.textContent = input.files[0].name;
        fileInfo.style.display = 'block';
    } else {
        fileInfo.style.display = 'none';
    }
}
</script>
@endpush
