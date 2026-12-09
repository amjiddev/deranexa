@php
    $isEditing = isset($category) && $category->id;
    $title = $isEditing ? 'Edit Category' : 'Create Category';
    $action = $isEditing ? route('admin.categories.update', $category) : route('admin.categories.store');
    $method = $isEditing ? 'PATCH' : 'POST';
@endphp

@extends('layouts.admin')

@section('title', $title)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.categories.index') }}">Categories</a></li>
    <li class="breadcrumb-item active">{{ $title }}</li>
@endsection

@push('styles')
<style>
    .form-section { margin-bottom: 2rem; padding: 1.5rem; border-left: 4px solid var(--dn-gold); background: rgba(201,169,110,0.04); }
    .form-section h4 { color: var(--dn-gold); margin-bottom: 1.5rem; font-size: 1rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; }
</style>
@endpush

@section('content')

<div class="admin-page-header">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-tags me-2"></i>{{ $title }}</h1>
    </div>
</div>

<form method="POST" action="{{ $action }}" class="form-dn">
    @csrf
    @if($isEditing) @method($method) @endif

    {{-- ── Basic Information ────────────────────────────────── --}}
    <div class="form-section">
        <h4><i class="fas fa-info-circle me-2"></i>Category Information</h4>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Category Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" 
                    value="{{ old('name', $category->name ?? '') }}" placeholder="e.g., Web Design, Mobile Apps" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="text-muted">Category slug will be auto-generated</small>
            </div>

            <div class="col-md-6">
                <label class="form-label">Category Type <span class="text-danger">*</span></label>
                <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                    <option value="">-- Select Type --</option>
                    <option value="portfolio" {{ old('type', $category->type ?? '') === 'portfolio' ? 'selected' : '' }}>Portfolio</option>
                    <option value="blog" {{ old('type', $category->type ?? '') === 'blog' ? 'selected' : '' }}>Blog</option>
                </select>
                @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea class="form-control @error('description') is-invalid @enderror" name="description" 
                    rows="3" placeholder="Brief description of this category...">{{ old('description', $category->description ?? '') }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Display Order</label>
                <input type="number" class="form-control @error('order') is-invalid @enderror" name="order" 
                    value="{{ old('order', $category->order ?? 0) }}" min="0">
                @error('order') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="text-muted">Lower numbers appear first</small>
            </div>
        </div>
    </div>

    {{-- ── Form Actions ─────────────────────────────────── --}}
    <div class="d-flex gap-2 justify-content-between mt-4">
        <a href="{{ route('admin.categories.index') }}" class="btn btn-dn-dark">
            <i class="fas fa-times me-2"></i>Cancel
        </a>
        <button type="submit" class="btn btn-gold">
            <i class="fas fa-save me-2"></i>{{ $isEditing ? 'Update' : 'Create' }} Category
        </button>
    </div>

</form>

@endsection
