@extends('layouts.admin')

@section('title','Edit Testimonial')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.testimonials.index') }}">Testimonials</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@push('styles')
<style>
    .form-section { margin-bottom: 2.5rem; padding: 2rem; border-left: 4px solid var(--dn-gold); background: rgba(201,169,110,0.04); }
    .form-section h4 { color: var(--dn-gold); margin-bottom: 1.5rem; font-size: 1rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; }
    .preview-box { border: 2px dashed var(--dn-gold); padding: 1rem; border-radius: 50%; text-align: center; background: rgba(201,169,110,0.05); width: 120px; height: 120px; display: flex; align-items: center; justify-content: center; margin: 1rem auto; }
    .preview-box img { width: 100%; height: 100%; border-radius: 50%; object-fit: cover; }
    .star-rating { display: flex; gap: 0.5rem; margin-top: 0.5rem; }
    .star-rating input { display: none; }
    .star-rating label { font-size: 2rem; color: #b8a898; cursor: pointer; transition: all 0.2s ease; }
    .star-rating label:hover,
    .star-rating label:hover ~ label,
    .star-rating input:checked ~ label { color: #C9A96E; }
    .star-rating { flex-direction: row-reverse; justify-content: flex-end; }
</style>
@endpush

@section('content')

<div class="admin-page-header">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-pen me-2"></i>Edit Testimonial</h1>
        <p class="page-subtitle">{{ $testimonial->customer_name }}</p>
    </div>
</div>

<form method="POST" action="{{ route('admin.testimonials.update', $testimonial) }}" enctype="multipart/form-data" class="form-dn">
    @csrf
    @method('PATCH')

    {{-- ── Testimonial Details ─────────────────────────────── --}}
    <div class="form-section">
        <h4><i class="fas fa-star me-2"></i>Testimonial Details</h4>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Customer Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('customer_name') is-invalid @enderror" name="customer_name" 
                    value="{{ old('customer_name', $testimonial->customer_name) }}" required>
                @error('customer_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Job Title</label>
                <input type="text" class="form-control" name="title" 
                    value="{{ old('title', $testimonial->title) }}" placeholder="CEO, Manager, Developer…">
            </div>

            <div class="col-md-6">
                <label class="form-label">Company Name</label>
                <input type="text" class="form-control" name="company" 
                    value="{{ old('company', $testimonial->company) }}">
            </div>

            <div class="col-md-6">
                <label class="form-label">Rating <span class="text-danger">*</span></label>
                <div class="star-rating">
                    @for($i = 5; $i >= 1; $i--)
                    <input type="radio" id="rating_{{ $i }}" name="rating" value="{{ $i }}" 
                        {{ old('rating', $testimonial->rating) == $i ? 'checked' : '' }}>
                    <label for="rating_{{ $i }}">â˜…</label>
                    @endfor
                </div>
                @error('rating') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <label class="form-label">Review <span class="text-danger">*</span></label>
                <textarea class="form-control @error('review') is-invalid @enderror" name="review" 
                    rows="5" required>{{ old('review', $testimonial->review) }}</textarea>
                @error('review') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>

    {{-- ── Image Upload ────────────────────────────────────── --}}
    <div class="form-section">
        <h4><i class="fas fa-image me-2"></i>Profile Image</h4>

        <div class="row g-3">
            <div class="col-12">
                <label class="form-label">Avatar (Circle Format)</label>
                <input type="file" class="form-control @error('image') is-invalid @enderror" name="image" 
                    accept="image/*" onchange="previewImage(this, 'image-preview')">
                <small class="text-muted">Formats: JPG, PNG, WebP, GIF | Max: 5MB | Image will be displayed as circle</small>
                @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror

                @if($testimonial->image)
                <div class="preview-box" id="image-preview">
                    <img loading="lazy" src="{{ asset('storage/' . $testimonial->image) }}" alt="Profile">
                </div>
                @else
                <div class="preview-box" id="image-preview">
                    <i class="fas fa-user" style="font-size: 3rem; color: #C9A96E; opacity: 0.5;"></i>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ── Settings ──────────────────────────────────────── --}}
    <div class="form-section">
        <h4><i class="fas fa-cog me-2"></i>Settings</h4>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Order/Position</label>
                <input type="number" class="form-control" name="order" 
                    value="{{ old('order', $testimonial->order) }}" min="0">
            </div>

            <div class="col-md-6">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="active" {{ old('status', $testimonial->status) === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $testimonial->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
        </div>
    </div>

    {{-- ── Form Actions ─────────────────────────────────────── --}}
    <div class="d-flex gap-2 justify-content-between mt-4">
        <a href="{{ route('admin.testimonials.index') }}" class="btn btn-dn-dark">
            <i class="fas fa-times me-2"></i>Cancel
        </a>
        <button type="submit" class="btn btn-gold">
            <i class="fas fa-save me-2"></i>Update Testimonial
        </button>
    </div>

</form>

@endsection

@push('scripts')
<script>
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
