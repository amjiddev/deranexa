@extends('layouts.admin')

@section('title', $category->name)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.categories.index') }}">Categories</a></li>
    <li class="breadcrumb-item active">{{ $category->name }}</li>
@endsection

@push('styles')
<style>
    .category-header { padding: 2rem; border-left: 4px solid var(--dn-gold); background: rgba(201,169,110,0.04); margin-bottom: 2rem; border-radius: 0.5rem; }
    .category-header h1 { color: #e8dcc8; margin-bottom: 0.5rem; }
    .category-header .meta { color: var(--dn-text-muted); font-size: 0.9rem; }
    .items-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 1.5rem; }
    .item-card { border: 1px solid rgba(201,169,110,0.2); border-radius: 0.5rem; overflow: hidden; background: rgba(201,169,110,0.02); transition: all 0.3s ease; }
    .item-card:hover { border-color: var(--dn-gold); transform: translateY(-4px); box-shadow: 0 8px 16px rgba(201,169,110,0.15); }
    .item-thumbnail { width: 100%; height: 200px; object-fit: cover; display: block; }
    .item-content { padding: 1rem; }
    .item-title { color: #e8dcc8; font-weight: 600; margin-bottom: 0.5rem; }
    .item-meta { font-size: 0.85rem; color: var(--dn-text-muted); margin-bottom: 0.5rem; }
</style>
@endpush

@section('content')

<div class="category-header">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <h1><i class="fas fa-tag me-2"></i>{{ $category->name }}</h1>
            @if($category->description)
            <p class="meta mb-2">{{ $category->description }}</p>
            @endif
            <p class="meta">
                Type: <strong style="color: #e8dcc8;">{{ ucfirst($category->type) }}</strong> 
                | Items: <strong style="color: #e8dcc8;">{{ $items->count() }}</strong>
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-gold">
                <i class="fas fa-edit me-1"></i>Edit
            </a>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-dn-dark">
                <i class="fas fa-arrow-left me-1"></i>Back
            </a>
        </div>
    </div>
</div>

@if($items->count() > 0)
    <div class="items-grid">
        @foreach($items as $item)
        <div class="item-card">
            @if($category->type === 'portfolio' && $item->thumbnail)
                <img loading="lazy" src="{{ asset('storage/' . $item->thumbnail) }}" alt="{{ $item->title }}" class="item-thumbnail">
            @elseif($category->type === 'blog' && $item->featured_image)
                <img loading="lazy" src="{{ asset('storage/' . $item->featured_image) }}" alt="{{ $item->title }}" class="item-thumbnail">
            @else
                <div class="item-thumbnail" style="background: rgba(201,169,110,0.1); display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-image" style="font-size: 3rem; color: var(--dn-gold);"></i>
                </div>
            @endif
            <div class="item-content">
                <div class="item-title">{{ Str::limit($item->title, 40) }}</div>
                @if($category->type === 'portfolio')
                    @if($item->client_name)
                    <div class="item-meta"><i class="fas fa-building me-1"></i>{{ $item->client_name }}</div>
                    @endif
                    <div class="item-meta">{{ $item->getCompletionDateFormatted() }}</div>
                @else
                    <div class="item-meta">{{ $item->created_at->format('M d, Y') }}</div>
                @endif
                <div class="mt-2 d-flex gap-1">
                    <a href="{{ $category->type === 'portfolio' ? route('admin.portfolio.edit', $item) : route('admin.blogs.edit', $item) }}" 
                       class="btn btn-xs btn-gold" style="padding: 0.3rem 0.6rem; font-size: 0.75rem;">
                        <i class="fas fa-edit"></i>
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
@else
    <div class="alert alert-info" role="alert">
        <i class="fas fa-info-circle me-2"></i>
        No {{ $category->type }} items in this category yet.
    </div>
@endif

@endsection
