@extends('layouts.admin')
@section('title', $service->title)
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.services.index') }}">Services</a></li>
    <li class="breadcrumb-item active">{{ $service->title }}</li>
@endsection
@section('content')
<div class="admin-page-header">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-server me-2"></i>{{ $service->title }}</h1>
        <p class="page-subtitle">{{ $service->slug }}</p>
    </div>
    <div class="d-flex gap-2">
        @can('edit_services')
        <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-gold"><i class="fas fa-pen me-2"></i>Edit</a>
        @endcan
        <a href="{{ route('admin.services.index') }}" class="btn btn-dn-dark"><i class="fas fa-arrow-left me-2"></i>Back</a>
    </div>
</div>
<div class="row g-4">
    <div class="col-lg-8">
        <div class="form-card mb-4">
            <div class="form-section-title"><i class="fas fa-info-circle me-2"></i>Details</div>
            <p style="color:var(--dn-text);line-height:1.75;">{{ $service->description ?? '—' }}</p>
        </div>
        @if($service->subServices->count())
        <div class="form-card">
            <div class="form-section-title"><i class="fas fa-stream me-2"></i>Sub-Services ({{ $service->subServices->count() }})</div>
            <div class="table-responsive-dn">
                <table class="table table-dn mb-0">
                    <thead><tr><th>Title</th><th>Status</th><th>Order</th></tr></thead>
                    <tbody>
                        @foreach($service->subServices as $sub)
                        <tr>
                            <td style="color:var(--dn-text)">{{ $sub->title }}</td>
                            <td><span class="status-badge status-{{ $sub->status }}">{{ ucfirst($sub->status) }}</span></td>
                            <td>{{ $sub->order }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>
    <div class="col-lg-4">
        <div class="form-card">
            <div class="form-section-title"><i class="fas fa-cog me-2"></i>Info</div>
            <table class="table table-dn mb-0" style="font-size:0.85rem;">
                <tr><td style="color:var(--dn-text-muted);border:none;">Status</td><td style="border:none;"><span class="status-badge status-{{ $service->status }}">{{ ucfirst($service->status) }}</span></td></tr>
                <tr><td style="color:var(--dn-text-muted);">Icon</td><td><i class="fas {{ $service->icon }} text-gold me-1"></i> {{ $service->icon }}</td></tr>
                <tr><td style="color:var(--dn-text-muted);">Order</td><td>{{ $service->order }}</td></tr>
                <tr><td style="color:var(--dn-text-muted);">Landing</td><td>{{ $service->show_on_landing ? 'Yes' : 'No' }}</td></tr>
                <tr><td style="color:var(--dn-text-muted);">Created</td><td>{{ $service->created_at->format('M d, Y') }}</td></tr>
            </table>
        </div>
    </div>
</div>
@endsection
