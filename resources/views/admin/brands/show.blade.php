@extends('layouts.admin')

@section('title', $brand->brand_name)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.brands.index') }}">Brands</a></li>
    <li class="breadcrumb-item active">{{ $brand->brand_name }}</li>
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
    .logo-box { max-width: 250px; margin-bottom: 1rem; border-radius: 0.5rem; overflow: hidden; border: 1px solid rgba(201,169,110,0.3); padding: 1rem; background: rgba(201,169,110,0.05); }
    .logo-box img { width: 100%; display: block; }
    .btn-group { display: flex; gap: 0.5rem; }
</style>
@endpush

@section('content')

<div class="admin-page-header">
    <div class="page-title-group">
        <div>
            <h1 class="page-title">{{ $brand->brand_name }}</h1>
            <p class="page-subtitle">Position: {{ $brand->order }}</p>
        </div>
        <div class="btn-group">
            <a href="{{ route('admin.brands.edit', $brand) }}" class="btn btn-gold">
                <i class="fas fa-edit me-2"></i>Edit
            </a>
            <button class="btn btn-dn-dark" onclick="if(confirm('Delete this brand?')) window.location='{{ route('admin.brands.destroy', $brand) }}' + '?_method=DELETE&_token={{ csrf_token() }}';">
                <i class="fas fa-trash me-2"></i>Delete
            </button>
        </div>
    </div>
</div>

{{-- Status & Metadata --}}
<div class="info-section">
    <h4><i class="fas fa-info-circle me-2"></i>Brand Details</h4>
    
    <div class="info-row">
        <span class="info-label">Status:</span>
        <span class="badge {{ $brand->status === 'active' ? 'badge-success' : 'badge-warning' }}">
            {{ ucfirst($brand->status) }}
        </span>
    </div>

    <div class="info-row">
        <span class="info-label">Brand Name:</span>
        <span class="info-value">{{ $brand->brand_name }}</span>
    </div>

    <div class="info-row">
        <span class="info-label">Order/Position:</span>
        <span class="info-value">{{ $brand->order }}</span>
    </div>

    <div class="info-row">
        <span class="info-label">Created:</span>
        <span class="info-value">{{ $brand->created_at->format('M d, Y H:i') }}</span>
    </div>

    <div class="info-row">
        <span class="info-label">Last Updated:</span>
        <span class="info-value">{{ $brand->updated_at->format('M d, Y H:i') }}</span>
    </div>
</div>

{{-- Logo --}}
@if($brand->logo)
<div class="info-section">
    <h4><i class="fas fa-image me-2"></i>Logo</h4>
    <div class="logo-box">
        <img loading="lazy" src="{{ asset('storage/' . $brand->logo) }}" alt="{{ $brand->brand_name }} Logo">
    </div>
</div>
@endif

{{-- Website --}}
@if($brand->hasWebsite())
<div class="info-section">
    <h4><i class="fas fa-globe me-2"></i>Website</h4>
    
    <div class="info-row">
        <span class="info-label">Website URL:</span>
        <a href="{{ $brand->getBrandLink() }}" target="_blank" rel="noopener noreferrer" style="color: var(--dn-gold); text-decoration: none;">
            {{ $brand->website_url }} <i class="fas fa-external-link-alt ms-2"></i>
        </a>
    </div>
</div>
@else
<div class="info-section">
    <h4><i class="fas fa-globe me-2"></i>Website</h4>
    <p style="color: var(--dn-text-muted);">No website URL provided</p>
</div>
@endif

@endsection
