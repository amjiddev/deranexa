@php
    $isEditing = isset($portfolio) && $portfolio->id;
    $title = $isEditing ? 'Edit Portfolio Item' : 'Create Portfolio Item';
    $action = $isEditing ? route('admin.portfolio.update', $portfolio) : route('admin.portfolio.store');
    $method = $isEditing ? 'PATCH' : 'POST';
@endphp

@extends('layouts.admin')

@section('title', $title)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.portfolio.index') }}">Portfolio</a></li>
    <li class="breadcrumb-item active">{{ $title }}</li>
@endsection

@push('styles')
<style>
    .form-section { margin-bottom: 2.5rem; padding: 2rem; border-left: 4px solid var(--dn-gold); background: rgba(201,169,110,0.04); }
    .form-section h4 { color: var(--dn-gold); margin-bottom: 1.5rem; font-size: 1rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; }
    .preview-box { border: 2px dashed var(--dn-gold); padding: 1rem; border-radius: 0.5rem; text-align: center; background: rgba(201,169,110,0.05); }
    .preview-box img { max-width: 100%; max-height: 300px; object-fit: cover; }
    .gallery-container { border: 2px dashed var(--dn-gold); padding: 1.5rem; border-radius: 0.5rem; background: rgba(201,169,110,0.05); text-align: center; cursor: pointer; transition: all 0.3s ease; }
    .gallery-container:hover { border-color: #e8dcc8; background: rgba(201,169,110,0.1); }
    .gallery-container.drag-over { border-color: #e8dcc8; background: rgba(201,169,110,0.15); transform: scale(1.02); }
    .gallery-preview { display: grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: 1rem; margin-top: 1.5rem; }
    .gallery-item { position: relative; border: 1px solid rgba(201,169,110,0.3); border-radius: 0.5rem; overflow: hidden; cursor: move; }
    .gallery-item img { width: 100%; height: 120px; object-fit: cover; display: block; }
    .gallery-item-overlay { position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.7); display: flex; align-items: center; justify-content: center; gap: 0.5rem; opacity: 0; transition: opacity 0.3s ease; }
    .gallery-item:hover .gallery-item-overlay { opacity: 1; }
    .gallery-item-overlay button { background: var(--dn-gold); color: #0a0a0a; border: none; border-radius: 0.3rem; padding: 0.4rem 0.6rem; cursor: pointer; font-size: 0.8rem; }
    .gallery-item-overlay button:hover { background: #e8dcc8; }
</style>
@endpush

@section('content')

<div class="admin-page-header">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-images me-2"></i>{{ $title }}</h1>
    </div>
</div>

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="form-dn" id="portfolio-form" novalidate>
    @csrf
    @if($isEditing) @method($method) @endif

    {{-- ── Basic Information ────────────────────────────────── --}}
    <div class="form-section">
        <h4><i class="fas fa-info-circle me-2"></i>Basic Information</h4>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Title <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" 
                    value="{{ old('title', $portfolio->title ?? '') }}" placeholder="Project title" required>
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Category <span class="text-danger">*</span></label>
                <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                    <option value="">-- Select Category --</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id', $portfolio->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                    @endforeach
                </select>
                @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <label class="form-label">Description <span class="text-danger">*</span></label>
                <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="5" placeholder="Enter description" required>{{ old('description', $portfolio->description ?? '') }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>

    {{-- ── Media Section ─────────────────────────────────── --}}
    <div class="form-section">
        <h4><i class="fas fa-image me-2"></i>Media</h4>

        <div class="row g-3">
            <div class="col-md-6">
                <x-image-uploader
                    name="thumbnail"
                    label="Thumbnail Image"
                    folder="portfolio/thumbnails"
                    sizes="['thumbnail', 'portfolio_gallery']"
                    :preview="isset($portfolio) && $portfolio->thumbnail ? asset('storage/' . $portfolio->thumbnail) : null"
                    required
                />
            </div>

            <div class="col-md-6">
                <x-image-uploader
                    name="background_image"
                    label="Hero Background Image"
                    folder="portfolio/backgrounds"
                    sizes="['hero', 'large']"
                    :preview="isset($portfolio) && $portfolio->background_image ? asset('storage/' . $portfolio->background_image) : null"
                />
            </div>

            <div class="col-md-6">
                <x-image-uploader
                    name="background_mobile_image"
                    label="Mobile Hero Background Image"
                    folder="portfolio/backgrounds"
                    sizes="['hero', 'large']"
                    :preview="isset($portfolio) && $portfolio->background_mobile_image ? asset('storage/' . $portfolio->background_mobile_image) : null"
                    hint="Shown on phones/tablets (up to 768px). Portrait 900x1350 recommended. If empty, the desktop image is used."
                />
            </div>

            <div class="col-12">
                <x-gallery-uploader
                    name="gallery_files"
                    label="Gallery Images (Max 10)"
                    folder="portfolio/gallery"
                    sizes="['portfolio_gallery', 'medium']"
                    :images="isset($portfolio) ? ($portfolio->getGalleryImages() ?? []) : []"
                    maxImages="10"
                />
            </div>
        </div>
    </div>

    {{-- ── Project Details ───────────────────────────────── --}}
    <div class="form-section">
        <h4><i class="fas fa-briefcase me-2"></i>Project Details</h4>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Client Name</label>
                <input type="text" class="form-control @error('client_name') is-invalid @enderror" name="client_name" 
                    value="{{ old('client_name', $portfolio->client_name ?? '') }}" placeholder="Client name">
                @error('client_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Project URL</label>
                <input type="url" class="form-control @error('project_url') is-invalid @enderror" name="project_url" 
                    value="{{ old('project_url', $portfolio->project_url ?? '') }}" placeholder="https://example.com">
                @error('project_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Completion Date</label>
                <input type="date" class="form-control @error('completion_date') is-invalid @enderror" name="completion_date" 
                    value="{{ old('completion_date', $portfolio->completion_date?->format('Y-m-d') ?? '') }}">
                @error('completion_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Status</label>
                <select name="status" class="form-select @error('status') is-invalid @enderror">
                    <option value="active" {{ old('status', $portfolio->status ?? '') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $portfolio->status ?? '') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>

    {{-- ── SEO ──────────────────────────────────────────── --}}
    <div class="form-section">
        <h4><i class="fas fa-search me-2"></i>SEO</h4>

        <div class="row g-3">
            <div class="col-12">
                <label class="form-label">Meta Title</label>
                <input type="text" class="form-control @error('meta_title') is-invalid @enderror" name="meta_title" 
                    value="{{ old('meta_title', $portfolio->meta_title ?? '') }}" maxlength="255">
                @error('meta_title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="text-muted">Recommended: 50-60 characters</small>
            </div>

            <div class="col-12">
                <label class="form-label">Meta Description</label>
                <textarea class="form-control @error('meta_description') is-invalid @enderror" name="meta_description" 
                    rows="2" maxlength="160">{{ old('meta_description', $portfolio->meta_description ?? '') }}</textarea>
                @error('meta_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="text-muted">Recommended: 150-160 characters</small>
            </div>
        </div>
    </div>

    {{-- ── Form Actions ─────────────────────────────────── --}}
    <div class="d-flex gap-2 justify-content-between mt-4">
        <a href="{{ route('admin.portfolio.index') }}" class="btn btn-dn-dark">
            <i class="fas fa-times me-2"></i>Cancel
        </a>
        <button type="submit" class="btn btn-gold">
            <i class="fas fa-save me-2"></i>{{ $isEditing ? 'Update' : 'Create' }} Portfolio
        </button>
    </div>

</form>

@endsection

@push('scripts')
<script>
// Simple form validation - just log for debugging
const portfolioForm = document.getElementById('portfolio-form');
if (portfolioForm) {
    portfolioForm.addEventListener('submit', function(e) {
        console.log('Portfolio form submitting...');
        // Check for required fields
        const title = document.querySelector('input[name="title"]').value.trim();
        const description = document.querySelector('textarea[name="description"]').value.trim();
        const categoryId = document.querySelector('select[name="category_id"]').value;
        const status = document.querySelector('select[name="status"]').value;
        
        console.log('Form data validation:', { title: !!title, description: !!description, categoryId: !!categoryId, status: !!status });
        
        if (!title) {
            alert('Please enter a portfolio title');
            e.preventDefault();
        } else if (!description) {
            alert('Please enter a portfolio description');
            e.preventDefault();
        } else if (!categoryId) {
            alert('Please select a category');
            e.preventDefault();
        }
    });
}
</script>
@endpush
