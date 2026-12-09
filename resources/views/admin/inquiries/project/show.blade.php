@extends('layouts.admin')

@section('title', 'Project Request: ' . $project->name)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Admin</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.inquiries.project.index') }}">Project Requests</a></li>
    <li class="breadcrumb-item active">{{ $project->name }}</li>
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
    .badge-open { background: rgba(59,130,246,0.2); color: #3b82f6; }
    .badge-in_review { background: rgba(251,191,36,0.2); color: #fbbf24; }
    .badge-quoted { background: rgba(34,197,94,0.2); color: #22c55e; }
    .badge-rejected { background: rgba(239,68,68,0.2); color: #ef4444; }
    .content-box { background: rgba(201,169,110,0.04); border: 1px solid rgba(201,169,110,0.2); padding: 1.5rem; border-radius: 0.5rem; color: #e8dcc8; line-height: 1.6; white-space: pre-wrap; }
    .btn-group { display: flex; gap: 0.5rem; }
    .status-form { display: flex; gap: 1rem; align-items: center; }
    .status-form select { background: rgba(201,169,110,0.1); border: 1px solid rgba(201,169,110,0.3); color: #e8dcc8; padding: 0.5rem; border-radius: 0.3rem; }
    .file-info { background: rgba(201,169,110,0.08); padding: 1rem; border-radius: 0.5rem; margin-top: 1rem; }
</style>
@endpush

@section('content')

<div class="admin-page-header">
    <div class="page-title-group">
        <div>
            <h1 class="page-title">{{ $project->name }}</h1>
            <p class="page-subtitle">Submitted on {{ $project->created_at->format('M d, Y H:i') }}</p>
        </div>
        <div class="btn-group">
            <a href="{{ route('admin.inquiries.project.index') }}" class="btn btn-dn-dark">
                <i class="fas fa-arrow-left me-2"></i>Back
            </a>
            <button class="btn btn-dn-dark" onclick="if(confirm('Delete this request?')) window.location='{{ route('admin.inquiries.project.destroy', $project) }}' + '?_method=DELETE&_token={{ csrf_token() }}';">
                <i class="fas fa-trash me-2"></i>Delete
            </button>
        </div>
    </div>
</div>

{{-- Status & Metadata --}}
<div class="info-section">
    <h4><i class="fas fa-info-circle me-2"></i>Status</h4>
    
    <form method="POST" action="{{ route('admin.inquiries.project.update-status', $project) }}" class="status-form">
        @csrf
        @method('PATCH')
        <select name="status">
            <option value="open" {{ $project->status === 'open' ? 'selected' : '' }}>Open</option>
            <option value="in_review" {{ $project->status === 'in_review' ? 'selected' : '' }}>In Review</option>
            <option value="quoted" {{ $project->status === 'quoted' ? 'selected' : '' }}>Quoted</option>
            <option value="rejected" {{ $project->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
        </select>
        <button type="submit" class="btn btn-gold" style="padding: 0.5rem 1rem;">Update</button>
    </form>

    <div class="info-row" style="margin-top: 1rem;">
        <span class="info-label">Current Status:</span>
        <span class="badge badge-{{ $project->status }}">
            @if($project->status === 'in_review')
                In Review
            @else
                {{ ucfirst($project->status) }}
            @endif
        </span>
    </div>
</div>

{{-- Contact Information --}}
<div class="info-section">
    <h4><i class="fas fa-user me-2"></i>Contact Information</h4>
    
    <div class="info-row">
        <span class="info-label">Name:</span>
        <span class="info-value">{{ $project->name }}</span>
    </div>

    <div class="info-row">
        <span class="info-label">Email:</span>
        <span class="info-value">
            <a href="mailto:{{ $project->email }}" style="color: var(--dn-gold); text-decoration: none;">{{ $project->email }}</a>
        </span>
    </div>

    @if($project->company)
    <div class="info-row">
        <span class="info-label">Company:</span>
        <span class="info-value">{{ $project->company }}</span>
    </div>
    @endif

    <div class="info-row">
        <span class="info-label">Submitted:</span>
        <span class="info-value">{{ $project->created_at->format('M d, Y H:i') }}</span>
    </div>
</div>

{{-- Project Details --}}
<div class="info-section">
    <h4><i class="fas fa-briefcase me-2"></i>Project Details</h4>
    
    <div class="info-row">
        <span class="info-label">Budget Range:</span>
        <span class="info-value">
            @php
                $budgets = [
                    'low' => '$5K-$10K',
                    'medium' => '$10K-$50K',
                    'high' => '$50K+',
                    'under_5k' => 'Under $5K',
                    '5k_10k' => '$5K-$10K',
                    '10k_25k' => '$10K-$25K',
                    '25k_50k' => '$25K-$50K',
                    '50k_plus' => '$50K+',
                ];
            @endphp
            {{ $budgets[$project->budget_range] ?? $project->budget_range }}
        </span>
    </div>

    <div class="info-row">
        <span class="info-label">Timeline:</span>
        <span class="info-value">
            @php
                $timelines = [
                    'urgent' => 'Urgent (ASAP)',
                    '1_month' => '1 Month',
                    '3_months' => '2-3 Months',
                    'flexible' => 'Flexible',
                ];
            @endphp
            {{ $timelines[$project->timeline] ?? $project->timeline }}
        </span>
    </div>
</div>

{{-- Project Description --}}
<div class="info-section">
    <h4><i class="fas fa-align-left me-2"></i>Project Description</h4>
    <div class="content-box">{{ $project->project_description }}</div>
</div>

{{-- File Attachment --}}
@if($project->hasAttachment())
<div class="info-section">
    <h4><i class="fas fa-file me-2"></i>Attachment</h4>
    
    <div class="file-info">
        <div style="margin-bottom: 1rem;">
            <strong style="color: var(--dn-gold);">{{ $project->getAttachmentFileName() }}</strong>
            <br>
            <small style="color: var(--dn-text-muted);">Size: {{ $project->getAttachmentSizeInMb() }} MB</small>
        </div>
        <a href="{{ $project->getAttachmentUrl() }}" download class="btn btn-gold" style="display: inline-block;">
            <i class="fas fa-download me-2"></i>Download File
        </a>
    </div>
</div>
@endif

@endsection
