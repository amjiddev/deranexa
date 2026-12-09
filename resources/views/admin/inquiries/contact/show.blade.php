@extends('layouts.admin')

@section('title', 'Inquiry: ' . $inquiry->getDisplayName())

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Admin</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.inquiries.contact.index') }}">Contact Inquiries</a></li>
    <li class="breadcrumb-item active">{{ $inquiry->getDisplayName() }}</li>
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
    .badge-unread { background: rgba(201,169,110,0.2); color: #C9A96E; }
    .badge-read { background: rgba(34,197,94,0.2); color: #22c55e; }
    .badge-open { background: rgba(59,130,246,0.2); color: #3b82f6; }
    .badge-resolved { background: rgba(34,197,94,0.2); color: #22c55e; }
    .message-box { background: rgba(201,169,110,0.04); border: 1px solid rgba(201,169,110,0.2); padding: 1.5rem; border-radius: 0.5rem; color: #e8dcc8; line-height: 1.6; white-space: pre-wrap; }
    .btn-group { display: flex; gap: 0.5rem; }
    .status-form { display: flex; gap: 1rem; align-items: center; }
    .status-form select { background: rgba(201,169,110,0.1); border: 1px solid rgba(201,169,110,0.3); color: #e8dcc8; padding: 0.5rem; border-radius: 0.3rem; }
</style>
@endpush

@section('content')

<div class="admin-page-header">
    <div class="page-title-group">
        <div>
            <h1 class="page-title">{{ $inquiry->getDisplayName() }}</h1>
            <p class="page-subtitle">Received on {{ $inquiry->created_at->format('M d, Y H:i') }}</p>
        </div>
        <div class="btn-group">
            <a href="{{ route('admin.inquiries.contact.index') }}" class="btn btn-dn-dark">
                <i class="fas fa-arrow-left me-2"></i>Back
            </a>
            <button class="btn btn-dn-dark" onclick="if(confirm('Delete this inquiry?')) window.location='{{ route('admin.inquiries.contact.destroy', $inquiry) }}' + '?_method=DELETE&_token={{ csrf_token() }}';">
                <i class="fas fa-trash me-2"></i>Delete
            </button>
        </div>
    </div>
</div>

{{-- Status & Metadata --}}
<div class="info-section">
    <h4><i class="fas fa-info-circle me-2"></i>Status</h4>
    
    <form method="POST" action="{{ route('admin.inquiries.contact.update-status', $inquiry) }}" class="status-form">
        @csrf
        @method('PATCH')
        <select name="status">
            <option value="unread" {{ $inquiry->status === 'unread' ? 'selected' : '' }}>Unread</option>
            <option value="read" {{ $inquiry->status === 'read' ? 'selected' : '' }}>Read</option>
            <option value="open" {{ $inquiry->status === 'open' ? 'selected' : '' }}>Open</option>
            <option value="resolved" {{ $inquiry->status === 'resolved' ? 'selected' : '' }}>Resolved</option>
        </select>
        <button type="submit" class="btn btn-gold" style="padding: 0.5rem 1rem;">Update</button>
    </form>

    <div class="info-row" style="margin-top: 1rem;">
        <span class="info-label">Current Status:</span>
        <span class="badge badge-{{ $inquiry->status }}">{{ ucfirst($inquiry->status) }}</span>
    </div>
</div>

{{-- Contact Information --}}
<div class="info-section">
    <h4><i class="fas fa-user me-2"></i>Contact Information</h4>
    
    <div class="info-row">
        <span class="info-label">Name:</span>
        <span class="info-value">{{ $inquiry->getFullName() }}</span>
    </div>

    <div class="info-row">
        <span class="info-label">Email:</span>
        <span class="info-value">
            <a href="mailto:{{ $inquiry->email }}" style="color: var(--dn-gold); text-decoration: none;">{{ $inquiry->email }}</a>
        </span>
    </div>

    <div class="info-row">
        <span class="info-label">Phone:</span>
        <span class="info-value">
            <a href="tel:{{ $inquiry->phone }}" style="color: var(--dn-gold); text-decoration: none;">{{ $inquiry->phone }}</a>
        </span>
    </div>

    @if($inquiry->company)
    <div class="info-row">
        <span class="info-label">Company:</span>
        <span class="info-value">{{ $inquiry->company }}</span>
    </div>
    @endif

    <div class="info-row">
        <span class="info-label">Received:</span>
        <span class="info-value">{{ $inquiry->created_at->format('M d, Y H:i') }}</span>
    </div>
</div>

{{-- Message --}}
<div class="info-section">
    <h4><i class="fas fa-message me-2"></i>Message</h4>
    <div class="message-box">{{ $inquiry->message }}</div>
</div>

{{-- Additional Info --}}
<div class="info-section">
    <h4><i class="fas fa-shield me-2"></i>Additional Information</h4>
    
    <div class="info-row">
        <span class="info-label">Terms Agreed:</span>
        <span class="info-value">
            @if($inquiry->terms_agreed)
            <i class="fas fa-check" style="color: #22c55e;"></i> Yes
            @else
            <i class="fas fa-times" style="color: #ef4444;"></i> No
            @endif
        </span>
    </div>

    <div class="info-row">
        <span class="info-label">Read:</span>
        <span class="info-value">
            @if($inquiry->isRead())
            <i class="fas fa-check" style="color: #22c55e;"></i> Yes
            @else
            <i class="fas fa-times" style="color: #ef4444;"></i> No (Unread)
            @endif
        </span>
    </div>

    <div class="info-row">
        <span class="info-label">Newsletter Subscription:</span>
        <span class="info-value">
            @if($inquiry->email_subscribed)
            <span class="badge" style="background: rgba(34,197,94,0.2); color: #22c55e;">
                <i class="fas fa-check me-1"></i>Subscribed
            </span>
            @else
            <span class="badge" style="background: rgba(107,114,128,0.2); color: #6b7280;">
                <i class="fas fa-times me-1"></i>Not Subscribed
            </span>
            @endif
        </span>
    </div>
</div>

@endsection
