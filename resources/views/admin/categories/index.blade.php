@extends('layouts.admin')

@section('title', 'Categories Management')

@section('breadcrumb')
    <li class="breadcrumb-item active">Categories</li>
@endsection

@push('styles')
<style>
    .category-card { border-left: 4px solid var(--dn-gold); background: rgba(201,169,110,0.04); padding: 1.5rem; margin-bottom: 1rem; border-radius: 0.5rem; transition: all 0.3s ease; }
    .category-card:hover { background: rgba(201,169,110,0.08); transform: translateX(4px); }
    .category-type { display: inline-block; padding: 0.4rem 0.8rem; border-radius: 0.25rem; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; }
    .category-type.portfolio { background: rgba(201, 169, 110, 0.2); color: var(--dn-gold); }
    .category-type.blog { background: rgba(100, 200, 180, 0.2); color: #64c8b4; }
    .category-item-count { font-size: 0.9rem; color: var(--dn-text-muted); }
</style>
@endpush

@section('content')

<div class="admin-page-header">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-tags me-2"></i>Categories</h1>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-gold">
        <i class="fas fa-plus me-2"></i>Add Category
    </a>
</div>

@if($categories->count() > 0)
    <div class="row">
        @foreach($categories as $category)
        <div class="col-md-6 mb-3">
            <div class="category-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <h5 class="mb-1">{{ $category->name }}</h5>
                        <span class="category-type {{ $category->type }}">{{ ucfirst($category->type) }}</span>
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-dn-dark dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('admin.categories.edit', $category) }}">
                                <i class="fas fa-edit me-2"></i>Edit
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.categories.show', $category) }}">
                                <i class="fas fa-eye me-2"></i>View Items
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><form action="{{ route('admin.categories.destroy', $category) }}" method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Delete this category?');">
                                    <i class="fas fa-trash me-2"></i>Delete
                                </button>
                            </form></li>
                        </ul>
                    </div>
                </div>

                @if($category->description)
                <p class="mb-2 text-muted" style="font-size: 0.9rem;">{{ Str::limit($category->description, 100) }}</p>
                @endif

                <div class="d-flex justify-content-between align-items-center">
                    <span class="category-item-count">
                        <i class="fas fa-box me-1"></i>
                        {{ $category->type === 'portfolio' ? $category->getPortfolioCount() : 0 }} items
                    </span>
                    <small class="text-muted">Order: {{ $category->order }}</small>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    @if($categories->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $categories->links() }}
    </div>
    @endif
@else
    <div class="alert alert-info" role="alert">
        <i class="fas fa-info-circle me-2"></i>
        No categories found. <a href="{{ route('admin.categories.create') }}">Create one</a> to get started.
    </div>
@endif

@endsection
