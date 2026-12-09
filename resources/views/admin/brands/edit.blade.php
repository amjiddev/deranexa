@extends('layouts.admin')

@section('title','Edit Brand')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.brands.index') }}">Brands</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@push('styles')
<style>
    .form-section { margin-bottom: 2.5rem; padding: 2rem; border-left: 4px solid var(--dn-gold); background: rgba(201,169,110,0.04); }
    .form-section h4 { color: var(--dn-gold); margin-bottom: 1.5rem; font-size: 1rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; }
    .preview-box { border: 2px dashed var(--dn-gold); padding: 1rem; border-radius: 0.5rem; text-align: center; background: rgba(201,169,110,0.05); }
    .preview-box img { max-width: 100%; max-height: 250px; border-radius: 0.5rem; }
</style>
@endpush

@section('content')

<div class="admin-page-header">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-edit me-2"></i>Edit Brand</h1>
    </div>
</div>

<form method="POST" action="{{ route('admin.brands.update', $brand) }}" enctype="multipart/form-data" class="form-dn">
    @csrf
    @method('PATCH')

    {{-- ── Basic Information ────────────────────────────────── --}}
    <div class="form-section">
        <h4><i class="fas fa-info-circle me-2"></i>Basic Information</h4>

        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label">Brand Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('brand_name') is-invalid @enderror" name="brand_name" 
                    value="{{ old('brand_name', $brand->brand_name) }}" 
                    placeholder="e.g., Microsoft, Google, Apple" required>
                @error('brand_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Order/Position</label>
                <input type="number" class="form-control @error('order') is-invalid @enderror" name="order" 
                    value="{{ old('order', $brand->order) }}" min="0">
                @error('order') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="text-muted">Lower numbers appear first</small>
            </div>

            <div class="col-12">
                <label class="form-label">Website URL</label>
                <input type="url" class="form-control @error('website_url') is-invalid @enderror" name="website_url" 
                    value="{{ old('website_url', $brand->website_url) }}" 
                    placeholder="https://example.com">
                @error('website_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="text-muted">Leave empty if no website. Use full URL with https://</small>
            </div>

            <div class="col-md-6">
                <label class="form-label">Status</label>
                <select name="status" class="form-select @error('status') is-invalid @enderror">
                    <option value="active" {{ old('status', $brand->status) === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $brand->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>

    {{-- ── Logo Upload ────────────────────────────────────────── --}}
    <div class="form-section">
        <h4><i class="fas fa-image me-2"></i>Logo Upload</h4>

        @if($brand->logo)
        <div class="mb-3">
            <div class="preview-box">
                <img loading="lazy" src="{{ asset('storage/' . $brand->logo) }}" alt="Current Logo">
                <div style="margin-top: 1rem;">
                    <small style="color: var(--dn-text-muted);">Current Logo</small>
                </div>
            </div>
        </div>
        @endif

        <div class="row g-3">
            <div class="col-12">
                <label class="form-label">Logo Image</label>
                <input type="file" class="form-control @error('logo') is-invalid @enderror" name="logo" 
                    accept="image/*" onchange="previewImage(this, 'logo-preview')">
                <small class="text-muted">Formats: JPG, PNG, WebP, SVG | Max: 2MB | Recommended: Square format (200x200px) | Leave empty to keep current logo</small>
                @error('logo') <div class="invalid-feedback">{{ $message }}</div> @enderror

                @if($brand->logo)
                <div class="preview-box mt-3">
                    <img id="logo-preview" loading="lazy" src="{{ asset('storage/' . $brand->logo) }}" alt="Logo Preview">
                </div>
                @else
                <div class="preview-box mt-3" id="logo-preview">
                    No new image selected
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ── Form Actions ─────────────────────────────────────── --}}
    <div class="d-flex gap-2 justify-content-between mt-4">
        <a href="{{ route('admin.brands.index') }}" class="btn btn-dn-dark">
            <i class="fas fa-times me-2"></i>Cancel
        </a>
        <button type="submit" class="btn btn-gold">
            <i class="fas fa-save me-2"></i>Save Changes
        </button>
    </div>

</form>

@endsection

@push('scripts')
<script>
// Image preview
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            preview.innerHTML = `<img loading="lazy" src="${e.target.result}" alt="Logo Preview">`;
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
