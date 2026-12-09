@extends('layouts.admin')

@section('title','New Blog Post')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.blog.index') }}">Blog</a></li>
    <li class="breadcrumb-item active">New Post</li>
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
</style>
@endpush

@section('content')

<div class="admin-page-header">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-plus-circle me-2"></i>New Blog Post</h1>
    </div>
</div>

<form method="POST" action="{{ route('admin.blog.store') }}" enctype="multipart/form-data" class="form-dn" novalidate>
    @csrf

    {{-- ── Basic Information ────────────────────────────────── --}}
    <div class="form-section">
        <h4><i class="fas fa-info-circle me-2"></i>Basic Information</h4>

        <div class="row g-3">
            <div class="col-12">
                <label class="form-label">Post Title <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" 
                    value="{{ old('title') }}" 
                    placeholder="e.g., Getting Started with Web Development" required>
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="text-muted">Slug will be auto-generated</small>
            </div>

            <div class="col-12">
                <label class="form-label">Post Content <span class="text-danger">*</span></label>
                <textarea id="content-editor" name="content" class="form-control @error('content') is-invalid @enderror" required>{{ old('content') }}</textarea>
                @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Meta Title</label>
                <input type="text" class="form-control @error('meta_title') is-invalid @enderror" name="meta_title" 
                    value="{{ old('meta_title') }}" maxlength="255">
                @error('meta_title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="text-muted">For SEO (recommended: 50-60 characters)</small>
            </div>

            <div class="col-md-6">
                <label class="form-label">Meta Description</label>
                <textarea class="form-control @error('meta_description') is-invalid @enderror" name="meta_description" rows="2" maxlength="160">{{ old('meta_description') }}</textarea>
                @error('meta_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="text-muted">For SEO (recommended: 150-160 characters)</small>
            </div>
        </div>
    </div>

    {{-- ── Visual Settings ────────────────────────────────────── --}}
    <div class="form-section">
        <h4><i class="fas fa-image me-2"></i>Visual Settings</h4>

        <div class="row g-3">
            <div class="col-12">
                <x-image-uploader
                    name="thumbnail"
                    label="Thumbnail Image"
                    folder="blogs"
                    sizes="['thumbnail', 'blog_featured']"
                    hint="Formats: JPG, PNG, WebP, GIF | Max 5MB"
                />
            </div>

            <div class="col-12">
                <x-image-uploader
                    name="hero_image"
                    label="Hero Section Background Image"
                    folder="blogs"
                    sizes="['hero_background']"
                    hint="Formats: JPG, PNG, WebP, GIF | Max 5MB. This image will be used as the background for the hero section."
                />
            </div>
        </div>
    </div>

    {{-- ── Organization ─────────────────────────────────────── --}}
    <div class="form-section">
        <h4><i class="fas fa-folder me-2"></i>Organization</h4>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                    <option value="">Select a category...</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Tags <span class="text-muted">(comma separated)</span></label>
                <input type="text" class="form-control @error('tags') is-invalid @enderror" name="tags" 
                    value="{{ old('tags') }}" 
                    placeholder="e.g., technology, marketing, tutorial">
                @error('tags') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>

    {{-- ── Publishing ───────────────────────────────────────── --}}
    <div class="form-section">
        <h4><i class="fas fa-calendar me-2"></i>Publishing</h4>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Status</label>
                <select name="status" class="form-select @error('status') is-invalid @enderror">
                    <option value="draft" {{ old('status', 'draft') === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="archived" {{ old('status') === 'archived' ? 'selected' : '' }}>Archived</option>
                </select>
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Published Date</label>
                <input type="datetime-local" class="form-control @error('published_date') is-invalid @enderror" name="published_date" 
                    value="{{ old('published_date') }}">
                @error('published_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="text-muted">Leave empty for current date on publish</small>
            </div>
        </div>
    </div>

    {{-- ── Form Actions ─────────────────────────────────────── --}}
    <div class="d-flex gap-2 justify-content-between mt-4">
        <a href="{{ route('admin.blog.index') }}" class="btn btn-dn-dark">
            <i class="fas fa-times me-2"></i>Cancel
        </a>
        <button type="submit" class="btn btn-gold">
            <i class="fas fa-save me-2"></i>Create Post
        </button>
    </div>

</form>

@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/43.0.0/ckeditor5.umd.js"></script>
<script>
// CKEditor initialization
const { ClassicEditor, Essentials, Heading, Bold, Italic, Link, List, Paragraph, Underline, Image, ImageUpload } = CKEDITOR;

let editor; // Store editor instance globally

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
        console.log('CKEditor initialized successfully');
    })
    .catch(error => console.error('CKEditor error:', error));

// Sync CKEditor content before form submission
const form = document.querySelector('form.form-dn');
form.addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Check if editor is ready
    if (!editor) {
        alert('Editor is still loading. Please wait a moment and try again.');
        return false;
    }
    
    // Get editor content
    const content = editor.getData();
    
    // Validate content is not empty
    if (!content || content.trim() === '' || content === '<p>&nbsp;</p>') {
        alert('Please add some content to your blog post');
        return false;
    }
    
    // Sync content to textarea
    document.getElementById('content-editor').value = content;
    
    console.log('Content synced, submitting form...');
    
    // Submit form without triggering validation again
    form.submit();
});
</script>
@endpush
