@extends('layouts.admin')

@section('title', $caseStudy->title)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.case-studies.index') }}">Case Studies</a></li>
    <li class="breadcrumb-item active">{{ $caseStudy->title }}</li>
@endsection

@push('styles')
<style>
    .info-section { margin-bottom: 2rem; padding: 1.5rem; background: rgba(201,169,110,0.04); border-radius: 0.5rem; border-left: 4px solid var(--dn-gold); }
    .info-section h4 { color: var(--dn-gold); margin-bottom: 1rem; font-size: 0.95rem; font-weight: 700; text-transform: uppercase; }
    .info-row { display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0; border-bottom: 1px solid rgba(201,169,110,0.2); }
    .info-row:last-child { border-bottom: none; }
    .info-label { color: var(--dn-text-muted); font-weight: 500; }
    .info-value { color: var(--dn-text); font-weight: 500; }
    .badge { display: inline-block; padding: 0.25rem 0.75rem; border-radius: 0.25rem; font-size: 0.8rem; font-weight: 600; text-transform: uppercase; }
    .badge-success { background: rgba(52, 168, 83, 0.2); color: #34a853; }
    .badge-warning { background: rgba(251, 188, 4, 0.2); color: #fbbc04; }
    .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 2rem; }
    .stat-card { background: rgba(201,169,110,0.08); border: 1px solid rgba(201,169,110,0.3); border-radius: 0.5rem; padding: 1.5rem; text-align: center; }
    .stat-number { font-size: 2rem; font-weight: 700; color: var(--dn-gold); margin-bottom: 0.5rem; }
    .stat-label { color: var(--dn-text-muted); font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.05em; }
    .downloads-list { background: rgba(201,169,110,0.04); border-radius: 0.5rem; border: 1px solid rgba(201,169,110,0.2); max-height: 400px; overflow-y: auto; }
    .download-item { padding: 1rem; border-bottom: 1px solid rgba(201,169,110,0.2); display: flex; justify-content: space-between; align-items: center; }
    .download-item:last-child { border-bottom: none; }
    .download-meta { font-size: 0.85rem; color: var(--dn-text-muted); }
    .btn-group { display: flex; gap: 0.5rem; }
    .thumbnail-box { max-width: 200px; margin-bottom: 1rem; border-radius: 0.5rem; overflow: hidden; border: 1px solid rgba(201,169,110,0.3); }
    .thumbnail-box img { width: 100%; display: block; }
    .content-preview { max-height: 300px; overflow-y: auto; background: rgba(0,0,0,0.3); padding: 1rem; border-radius: 0.5rem; border: 1px solid rgba(201,169,110,0.2); }
</style>
@endpush

@section('content')

<div class="admin-page-header">
    <div class="page-title-group">
        <div>
            <h1 class="page-title">{{ $caseStudy->title }}</h1>
            <p class="page-subtitle">{{ $caseStudy->industry ? 'Industry: ' . $caseStudy->industry : 'No industry specified' }}</p>
        </div>
        <div class="btn-group">
            <a href="{{ route('admin.case-studies.edit', $caseStudy) }}" class="btn btn-gold">
                <i class="fas fa-edit me-2"></i>Edit
            </a>
            <button class="btn btn-dn-dark" onclick="if(confirm('Delete this case study?')) window.location='{{ route('admin.case-studies.destroy', $caseStudy) }}' + '?_method=DELETE&_token={{ csrf_token() }}';">
                <i class="fas fa-trash me-2"></i>Delete
            </button>
        </div>
    </div>
</div>

{{-- Status & Metadata --}}
<div class="info-section">
    <h4><i class="fas fa-info-circle me-2"></i>Case Study Details</h4>
    
    <div class="info-row">
        <span class="info-label">Status:</span>
        <span class="badge {{ $caseStudy->status === 'active' ? 'badge-success' : 'badge-warning' }}">
            {{ ucfirst($caseStudy->status) }}
        </span>
    </div>

    <div class="info-row">
        <span class="info-label">Slug:</span>
        <span class="info-value">{{ $caseStudy->slug }}</span>
    </div>

    <div class="info-row">
        <span class="info-label">Created:</span>
        <span class="info-value">{{ $caseStudy->created_at->format('M d, Y H:i') }}</span>
    </div>

    <div class="info-row">
        <span class="info-label">Last Updated:</span>
        <span class="info-value">{{ $caseStudy->updated_at->format('M d, Y H:i') }}</span>
    </div>
</div>

{{-- Statistics --}}
@if($caseStudy->hasDownloadFile())
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-number">{{ $caseStudy->getFormattedDownloadCount() }}</div>
        <div class="stat-label">Total Downloads</div>
    </div>

    <div class="stat-card">
        <div class="stat-number">{{ $caseStudy->getUniqueDownloadCount() }}</div>
        <div class="stat-label">Unique Downloads</div>
    </div>

    <div class="stat-card">
        <div class="stat-number">{{ $caseStudy->getFileSizeInMb() }} MB</div>
        <div class="stat-label">File Size</div>
    </div>
</div>
@endif

{{-- Thumbnail --}}
@if($caseStudy->thumbnail)
<div class="info-section">
    <h4><i class="fas fa-image me-2"></i>Thumbnail</h4>
    <div class="thumbnail-box">
        <img loading="lazy" src="{{ asset('storage/' . $caseStudy->thumbnail) }}" alt="{{ $caseStudy->title }}">
    </div>
</div>
@endif

{{-- Description --}}
<div class="info-section">
    <h4><i class="fas fa-align-left me-2"></i>Description</h4>
    <p>{{ $caseStudy->description }}</p>
</div>

{{-- Content Preview --}}
<div class="info-section">
    <h4><i class="fas fa-file-alt me-2"></i>Content Preview</h4>
    <div class="content-preview">
        {!! Str::limit($caseStudy->content, 500) !!}
    </div>
</div>

{{-- Download File --}}
@if($caseStudy->hasDownloadFile())
<div class="info-section">
    <h4><i class="fas fa-file-pdf me-2"></i>Download File</h4>
    <div class="info-row">
        <span class="info-label">File Name:</span>
        <span class="info-value">{{ $caseStudy->getDownloadFileName() }}</span>
    </div>
    <div class="info-row">
        <span class="info-label">File Size:</span>
        <span class="info-value">{{ $caseStudy->getFileSizeInMb() }} MB</span>
    </div>
    <div class="info-row">
        <span class="info-label">Total Downloads:</span>
        <span class="info-value">{{ $caseStudy->getFormattedDownloadCount() }}</span>
    </div>
</div>
@endif

{{-- SEO Settings --}}
<div class="info-section">
    <h4><i class="fas fa-search me-2"></i>SEO Settings</h4>
    <div class="info-row">
        <span class="info-label">Meta Title:</span>
        <span class="info-value">{{ $caseStudy->meta_title ?: 'Not set' }}</span>
    </div>
    <div class="info-row">
        <span class="info-label">Meta Description:</span>
        <span class="info-value">{{ $caseStudy->meta_description ?: 'Not set' }}</span>
    </div>
</div>

{{-- Recent Downloads --}}
@if($caseStudy->hasDownloadFile() && $caseStudy->downloads->count() > 0)
<div class="info-section">
    <h4><i class="fas fa-download me-2"></i>Recent Downloads (Last 20)</h4>
    <div class="downloads-list">
        @forelse($caseStudy->downloads()->latest('downloaded_at')->limit(20)->get() as $download)
        <div class="download-item">
            <div>
                <div class="download-meta">
                    <strong>{{ $download->ip_address }}</strong>
                    <br>
                    {{ $download->getDeviceType() }} Â· {{ $download->getBrowserName() }}
                </div>
            </div>
            <div style="text-align: right; font-size: 0.85rem; color: var(--dn-text-muted);">
                {{ $download->downloaded_at->format('M d, Y H:i') }}
            </div>
        </div>
        @empty
        <div style="padding: 1rem; text-align: center; color: var(--dn-text-muted);">
            No downloads yet
        </div>
        @endforelse
    </div>
</div>
@endif

@endsection
