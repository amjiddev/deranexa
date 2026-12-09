@extends('layouts.admin')

@section('title', $testimonial->customer_name)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.testimonials.index') }}">Testimonials</a></li>
    <li class="breadcrumb-item active">{{ Str::limit($testimonial->customer_name, 30) }}</li>
@endsection

@push('styles')
<style>
    .testimonial-avatar { width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid #C9A96E; }
    .star-display { color: #C9A96E; font-size: 1.5rem; letter-spacing: 0.2rem; }
    .info-card { background: rgba(201,169,110,0.04); border-left: 4px solid #C9A96E; padding: 1.5rem; border-radius: 0.5rem; margin-bottom: 1.5rem; }
    .info-card h4 { color: #C9A96E; font-size: 0.9rem; text-transform: uppercase; margin-bottom: 0.8rem; }
    .info-card p { color: #e8dcc8; margin: 0; }
</style>
@endpush

@section('content')

<div class="admin-page-header">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-quote me-2"></i>{{ $testimonial->customer_name }}</h1>
        <p class="page-subtitle">{{ $testimonial->getPositionDisplay() }}</p>
    </div>
    <div class="d-flex gap-2">
        @can('edit_testimonials')<a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="btn btn-gold"><i class="fas fa-pen me-2"></i>Edit</a>@endcan
        <a href="{{ route('admin.testimonials.index') }}" class="btn btn-dn-dark"><i class="fas fa-arrow-left me-2"></i>Back</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="form-card">
            <div class="form-section-title"><i class="fas fa-align-left me-2"></i>Review</div>
            <div style="color: #e8dcc8; line-height: 1.8; font-size: 1.05rem;">
                {{ $testimonial->review }}
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="form-card">
            <div class="form-section-title"><i class="fas fa-info-circle me-2"></i>Details</div>

            @if($testimonial->image)
            <div style="text-align: center; margin-bottom: 1.5rem;">
                <img loading="lazy" src="{{ asset('storage/' . $testimonial->image) }}" alt="{{ $testimonial->customer_name }}" class="testimonial-avatar">
            </div>
            @endif

            <div class="info-card">
                <h4>Rating</h4>
                <div class="star-display">{{ $testimonial->getStarRating() }}</div>
            </div>

            <div class="info-card">
                <h4>Customer Name</h4>
                <p>{{ $testimonial->customer_name }}</p>
            </div>

            @if($testimonial->title)
            <div class="info-card">
                <h4>Position</h4>
                <p>{{ $testimonial->title }}</p>
            </div>
            @endif

            @if($testimonial->company)
            <div class="info-card">
                <h4>Company</h4>
                <p>{{ $testimonial->company }}</p>
            </div>
            @endif

            <div class="info-card">
                <h4>Status</h4>
                <p><span class="status-badge status-{{ $testimonial->status }}">{{ ucfirst($testimonial->status) }}</span></p>
            </div>

            <div class="info-card">
                <h4>Order</h4>
                <p>{{ $testimonial->order }}</p>
            </div>

            <div class="info-card" style="margin-bottom: 0;">
                <h4>Created</h4>
                <p>{{ $testimonial->created_at->format('M d, Y H:i') }}</p>
            </div>
        </div>
    </div>
</div>

@endsection
