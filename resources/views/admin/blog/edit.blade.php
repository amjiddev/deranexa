@extends('layouts.admin')

@section('title','Edit Blog Post')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.blog.index') }}">Blog</a></li>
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
    .author-info { background: rgba(201,169,110,0.05); padding: 1rem; border-radius: 0.5rem; margin-top: 1rem; }
</style>
@endpush

@section('content')

<div class="admin-page-header">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-pen me-2"></i>Edit Blog Post</h1>
        <p class="page-subtitle">{{ Str::limit($blog->title, 60) }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.blog.index') }}" class="btn btn-dn-dark">
            <i class="fas fa-arrow-left me-2"></i>Back
        </a>
    </div>
</div>

<form method="POST" action="{{ route('admin.blog.update', $blog) }}" enctype="multipart/form-data" class="form-dn">
    @csrf
    @method('PATCH')

    {{-- ── Basic Information ────────────────────────────────── --}}
    <div class="form-section">
        <h4><i class="fas fa-info-circle me-2"></i>Basic Information</h4>

        <div class="row g-3">
            <div class="col-12">
                <label class="form-label">Post Title <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" 
                    value="{{ old('title', $blog->title) }}" 
                    placeholder="e.g., Getting Started with Web Development" required>
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="text-muted">Slug: <code>{{ $blog->slug }}</code></small>
            </div>

            <div class="col-12">
                <label class="form-label">Post Content <span class="text-danger">*</span></label>
                <textarea id="content-editor" name="content" class="form-control @error('content') is-invalid @enderror" required>{{ old('content', $blog->content) }}</textarea>
                @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Meta Title</label>
                <input type="text" class="form-control @error('meta_title') is-invalid @enderror" name="meta_title" 
                    value="{{ old('meta_title', $blog->meta_title) }}" maxlength="255">
                @error('meta_title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="text-muted">For SEO (recommended: 50-60 characters)</small>
            </div>

            <div class="col-md-6">
                <label class="form-label">Meta Description</label>
                <textarea class="form-control @error('meta_description') is-invalid @enderror" name="meta_description" rows="2" maxlength="160">{{ old('meta_description', $blog->meta_description) }}</textarea>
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
                <label class="form-label">Thumbnail Image</label>
                <input type="file" class="form-control @error('thumbnail') is-invalid @enderror" name="thumbnail" 
                    accept="image/*" onchange="previewImage(this, 'thumbnail-preview')">
                <small class="text-muted">Formats: JPG, PNG, WebP, GIF | Max: 5MB</small>
                @error('thumbnail') <div class="invalid-feedback">{{ $message }}</div> @enderror

                @if($blog->thumbnail)
                <div class="preview-box mt-2">
                    <img id="thumbnail-preview" loading="lazy" src="{{ asset('storage/' . $blog->thumbnail) }}" alt="Thumbnail">
                </div>
                @else
                <div class="preview-box mt-2" id="thumbnail-preview">
                    No image selected
                </div>
                @endif
            </div>

            <div class="col-12">
                <label class="form-label">Hero Section Background Image</label>
                <input type="file" class="form-control @error('hero_image') is-invalid @enderror" name="hero_image" 
                    accept="image/*" onchange="previewImage(this, 'hero-preview')">
                <small class="text-muted">Formats: JPG, PNG, WebP, GIF | Max: 5MB. This image will be used as the background for the hero section.</small>
                @error('hero_image') <div class="invalid-feedback">{{ $message }}</div> @enderror

                @if($blog->hero_image)
                <div class="preview-box mt-2">
                    <img id="hero-preview" loading="lazy" src="{{ asset('storage/' . $blog->hero_image) }}" alt="Hero Background">
                </div>
                @else
                <div class="preview-box mt-2" id="hero-preview">
                    No image selected
                </div>
                @endif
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
                    <option value="{{ $cat->id }}" {{ old('category_id', $blog->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Tags <span class="text-muted">(comma separated)</span></label>
                <input type="text" class="form-control @error('tags') is-invalid @enderror" name="tags" 
                    value="{{ old('tags', is_array($blog->tags) ? implode(', ', $blog->tags) : '') }}" 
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
                    <option value="draft" {{ old('status', $blog->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="published" {{ old('status', $blog->status) === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="archived" {{ old('status', $blog->status) === 'archived' ? 'selected' : '' }}>Archived</option>
                </select>
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Published Date</label>
                <input type="datetime-local" class="form-control @error('published_date') is-invalid @enderror" name="published_date" 
                    value="{{ old('published_date', $blog->published_date?->format('Y-m-d\TH:i')) }}">
                @error('published_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="author-info">
            <small><strong>Author:</strong> {{ $blog->getAuthorName() }}</small><br>
            <small><strong>Created:</strong> {{ $blog->created_at->format('M d, Y H:i') }}</small><br>
            <small><strong>Last Updated:</strong> {{ $blog->updated_at->format('M d, Y H:i') }}</small>
        </div>
    </div>

    {{-- ── Form Actions ─────────────────────────────────────── --}}
    <div class="d-flex gap-2 justify-content-between mt-4">
        <a href="{{ route('admin.blog.index') }}" class="btn btn-dn-dark">
            <i class="fas fa-times me-2"></i>Cancel
        </a>
        <button type="submit" class="btn btn-gold">
            <i class="fas fa-save me-2"></i>Update Post
        </button>
    </div>

</form>

@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/43.0.0/ckeditor5.umd.js"></script>
<script>
// CKEditor initialization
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
            uploadUrl: '{{ route('upload-ckeditor') }}',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        }
    })
    .catch(error => console.error('CKEditor error:', error));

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
</script>
@endpush
