@extends('layouts.admin')

@section('title', $portfolio->title)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.portfolio.index') }}">Portfolio</a></li>
    <li class="breadcrumb-item active">{{ $portfolio->title }}</li>
@endsection

@push('styles')
<style>
    .portfolio-header { padding: 2rem; border-left: 4px solid var(--dn-gold); background: rgba(201,169,110,0.04); margin-bottom: 2rem; border-radius: 0.5rem; }
    .portfolio-header h1 { color: #e8dcc8; margin-bottom: 1rem; }
    .portfolio-meta { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-top: 1rem; }
    .meta-item { display: flex; flex-direction: column; }
    .meta-label { font-size: 0.8rem; text-transform: uppercase; color: var(--dn-text-muted); letter-spacing: 0.05em; margin-bottom: 0.3rem; }
    .meta-value { color: #e8dcc8; font-weight: 600; }
    .gallery-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 1rem; margin: 2rem 0; }
    .gallery-item { border: 1px solid rgba(201,169,110,0.2); border-radius: 0.5rem; overflow: hidden; }
    .gallery-item img { width: 100%; height: 150px; object-fit: cover; display: block; }
    .section-title { color: var(--dn-gold); margin: 2rem 0 1rem; font-size: 1.1rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; }
    
    /* Mobile responsive fixes */
    @media (max-width: 768px) {
        .portfolio-header {
            padding: 1rem;
        }
        
        .portfolio-header h1 {
            font-size: 1.3rem;
        }
        
        .portfolio-meta {
            grid-template-columns: 1fr;
            gap: 0.75rem;
        }
        
        .gallery-grid {
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 0.75rem;
        }
        
        .gallery-item img {
            height: 120px;
        }
        
        .d-flex.gap-2 {
            flex-direction: column;
            gap: 0.5rem !important;
        }
        
        .d-flex.gap-2 .btn {
            width: 100%;
        }
    }
    
    @media (max-width: 425px) {
        .portfolio-header {
            padding: 0.75rem;
        }
        
        .portfolio-header h1 {
            font-size: 1.1rem;
        }
        
        .gallery-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 0.5rem;
        }
        
        .gallery-item img {
            height: 100px;
        }
    }
</style>
@endpush

@section('content')

<div class="portfolio-header">
    <div class="d-flex justify-content-between align-items-start mb-2">
        <div>
            <h1><i class="fas fa-images me-2"></i>{{ $portfolio->title }}</h1>
            <div class="portfolio-meta">
                <div class="meta-item">
                    <span class="meta-label">Category</span>
                    <span class="meta-value">{{ $portfolio->getCategoryName() }}</span>
                </div>
                <div class="meta-item">
                    <span class="meta-label">Status</span>
                    <span class="meta-value">
                        <span class="badge {{ $portfolio->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                            {{ ucfirst($portfolio->status) }}
                        </span>
                    </span>
                </div>
                <div class="meta-item">
                    <span class="meta-label">Completion Date</span>
                    <span class="meta-value">{{ $portfolio->getCompletionDateFormatted() }}</span>
                </div>
                @if($portfolio->client_name)
                <div class="meta-item">
                    <span class="meta-label">Client</span>
                    <span class="meta-value">{{ $portfolio->client_name }}</span>
                </div>
                @endif
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.portfolio.edit', $portfolio) }}" class="btn btn-gold">
                <i class="fas fa-edit me-1"></i>Edit
            </a>
            <a href="{{ route('admin.portfolio.index') }}" class="btn btn-dn-dark">
                <i class="fas fa-arrow-left me-1"></i>Back
            </a>
        </div>
    </div>
</div>

{{-- Thumbnail --}}
@if($portfolio->thumbnail)
<div class="card border-dn mb-4">
    <div class="card-header bg-dn">
        <h6 class="mb-0"><i class="fas fa-image me-2"></i>Thumbnail</h6>
    </div>
    <div class="card-body text-center" style="padding: 2rem;">
        <img loading="lazy" src="{{ asset('storage/' . $portfolio->thumbnail) }}" alt="Thumbnail" style="max-width: 100%; max-height: 400px; border-radius: 0.5rem;">
    </div>
</div>
@endif

{{-- Description --}}
<div class="card border-dn mb-4">
    <div class="card-header bg-dn">
        <h6 class="mb-0"><i class="fas fa-file-alt me-2"></i>Description</h6>
    </div>
    <div class="card-body">
        {!! $portfolio->description !!}
    </div>
</div>

{{-- Gallery --}}
@if($portfolio->hasGallery())
<div class="card border-dn mb-4">
    <div class="card-header bg-dn">
        <h6 class="mb-0"><i class="fas fa-images me-2"></i>Gallery ({{ count($portfolio->getGalleryImages()) }} images)</h6>
    </div>
    <div class="card-body">
        <div class="gallery-grid">
            @foreach($portfolio->getGalleryImages() as $image)
            <div class="gallery-item">
                <img loading="lazy" src="{{ asset('storage/' . $image) }}" alt="Gallery image" title="{{ $image }}">
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

{{-- Project Details --}}
<div class="card border-dn mb-4">
    <div class="card-header bg-dn">
        <h6 class="mb-0"><i class="fas fa-briefcase me-2"></i>Project Details</h6>
    </div>
    <div class="card-body">
        <div class="row">
            @if($portfolio->client_name)
            <div class="col-md-6 mb-3">
                <label class="form-label text-muted" style="font-size: 0.85rem;">Client Name</label>
                <p class="mb-0" style="color: #e8dcc8;">{{ $portfolio->client_name }}</p>
            </div>
            @endif

            @if($portfolio->project_url)
            <div class="col-md-6 mb-3">
                <label class="form-label text-muted" style="font-size: 0.85rem;">Project URL</label>
                <p class="mb-0"><a href="{{ $portfolio->project_url }}" target="_blank" style="color: var(--dn-gold);">
                    {{ $portfolio->project_url }} <i class="fas fa-external-link-alt ms-1"></i>
                </a></p>
            </div>
            @endif

            @if($portfolio->completion_date)
            <div class="col-md-6 mb-3">
                <label class="form-label text-muted" style="font-size: 0.85rem;">Completion Date</label>
                <p class="mb-0" style="color: #e8dcc8;">{{ $portfolio->completion_date->format('M d, Y') }}</p>
            </div>
            @endif
        </div>
    </div>
</div>

{{-- SEO Information --}}
<div class="card border-dn">
    <div class="card-header bg-dn">
        <h6 class="mb-0"><i class="fas fa-search me-2"></i>SEO Information</h6>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-12 mb-3">
                <label class="form-label text-muted" style="font-size: 0.85rem;">Meta Title</label>
                <p class="mb-0" style="color: #e8dcc8;">{{ $portfolio->meta_title ?? 'Not set' }}</p>
            </div>
            <div class="col-12">
                <label class="form-label text-muted" style="font-size: 0.85rem;">Meta Description</label>
                <p class="mb-0" style="color: #e8dcc8;">{{ $portfolio->meta_description ?? 'Not set' }}</p>
            </div>
        </div>
    </div>
</div>

@endsection
