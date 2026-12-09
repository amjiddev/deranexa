@extends('layouts.admin')
@section('title','View Sub-Service')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.sub-services.index') }}">Sub-Services</a></li>
    <li class="breadcrumb-item active">{{ $subService->title }}</li>
@endsection
@section('content')
<div class="admin-page-header">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-stream me-2"></i>{{ $subService->title }}</h1>
        <p class="page-subtitle">{{ $subService->service->title ?? 'Unknown Service' }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.sub-services.edit', $subService) }}" class="btn btn-primary"><i class="fas fa-pen me-2"></i>Edit</a>
        <a href="{{ route('admin.sub-services.index') }}" class="btn btn-dn-dark"><i class="fas fa-arrow-left me-2"></i>Back</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="form-card">
            <div class="form-section-title"><i class="fas fa-stream me-2"></i>Details</div>
            <div class="mb-3">
                <label class="form-label">Title</label>
                <div class="form-text">{{ $subService->title }}</div>
            </div>
            <div class="mb-3">
                <label class="form-label">Parent Service</label>
                <div class="form-text">{{ $subService->service->title ?? 'N/A' }}</div>
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <div class="form-text">{!! nl2br($subService->description) !!}</div>
            </div>
            @if($subService->hero_image)
            <div class="mb-3">
                <label class="form-label">Hero Image</label>
                <div>
                    <img loading="lazy" src="{{ asset('storage/' . $subService->hero_image) }}" alt="{{ $subService->title }}" style="max-width: 300px; border-radius: 4px;">
                </div>
            </div>
            @endif
            @if($subService->hero_description)
            <div class="mb-3">
                <label class="form-label">Hero Description</label>
                <div class="form-text">{!! nl2br($subService->hero_description) !!}</div>
            </div>
            @endif
        </div>
    </div>
    <div class="col-lg-4">
        <div class="form-card">
            <div class="form-section-title"><i class="fas fa-cog me-2"></i>Settings</div>
            <div class="mb-3">
                <label class="form-label">Icon</label>
                <div class="form-text"><i class="{{ $subService->icon }}"></i> {{ $subService->icon }}</div>
            </div>
            <div class="mb-3">
                <label class="form-label">Status</label>
                <div class="form-text">
                    <span class="badge {{ $subService->status === 'active' ? 'bg-success' : 'bg-danger' }}">
                        {{ ucfirst($subService->status) }}
                    </span>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Display Order</label>
                <div class="form-text">{{ $subService->order }}</div>
            </div>
            <div class="mb-3">
                <label class="form-label">Slug</label>
                <div class="form-text" style="font-family: monospace; font-size: 0.85rem;">{{ $subService->slug }}</div>
            </div>
            <div class="mb-3">
                <label class="form-label">Show on Landing</label>
                <div class="form-text">
                    <i class="{{ $subService->show_on_landing ? 'fas fa-check-circle text-success' : 'fas fa-times-circle text-danger' }}"></i>
                    {{ $subService->show_on_landing ? 'Yes' : 'No' }}
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
