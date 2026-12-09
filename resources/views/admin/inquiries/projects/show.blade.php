@extends('layouts.admin')
@section('title','Project Request Details')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.inquiries.projects.index') }}">Project Requests</a></li>
    <li class="breadcrumb-item active">#{{ $project->id }}</li>
@endsection
@section('content')
<div class="admin-page-header">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-project-diagram me-2"></i>{{ $project->name }}</h1>
        <p class="page-subtitle">{{ $project->email }} @if($project->company)· {{ $project->company }}@endif</p>
    </div>
    <div class="d-flex gap-2">
        <form method="POST" action="{{ route('admin.inquiries.projects.status',$project) }}" class="d-flex gap-2">
            @csrf @method('PATCH')
            <select name="status" class="form-select form-select-sm" style="width:auto;">
                @foreach(['new','reviewing','accepted','rejected'] as $s)
                    <option value="{{ $s }}" {{ $project->status===$s?'selected':'' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-gold btn-sm"><i class="fas fa-save me-1"></i>Update</button>
        </form>
        <a href="{{ route('admin.inquiries.projects.index') }}" class="btn btn-dn-dark btn-sm"><i class="fas fa-arrow-left me-1"></i>Back</a>
    </div>
</div>
<div class="row g-4">
    <div class="col-lg-8">
        <div class="form-card">
            <div class="form-section-title"><i class="fas fa-align-left me-2"></i>Project Description</div>
            <p style="color:var(--dn-text);line-height:1.8;white-space:pre-wrap;">{{ $project->project_description }}</p>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="form-card">
            <div class="form-section-title"><i class="fas fa-info-circle me-2"></i>Details</div>
            <table class="table table-dn mb-0" style="font-size:0.85rem;">
                <tr><td style="color:var(--dn-text-muted);border:none;">Status</td><td style="border:none;"><span class="status-badge status-{{ $project->status }}">{{ ucfirst($project->status) }}</span></td></tr>
                <tr><td style="color:var(--dn-text-muted);">Name</td><td>{{ $project->name }}</td></tr>
                <tr><td style="color:var(--dn-text-muted);">Email</td><td><a href="mailto:{{ $project->email }}" class="text-gold">{{ $project->email }}</a></td></tr>
                @if($project->company)<tr><td style="color:var(--dn-text-muted);">Company</td><td>{{ $project->company }}</td></tr>@endif
                @if($project->budget_range)<tr><td style="color:var(--dn-text-muted);">Budget</td><td style="color:var(--dn-gold);">{{ $project->budget_range }}</td></tr>@endif
                @if($project->timeline)<tr><td style="color:var(--dn-text-muted);">Timeline</td><td>{{ $project->timeline }}</td></tr>@endif
                <tr><td style="color:var(--dn-text-muted);">Received</td><td>{{ $project->created_at->format('M d, Y H:i') }}</td></tr>
                @if($project->file_attachment)
                <tr><td style="color:var(--dn-text-muted);">Attachment</td><td><a href="{{ Storage::url($project->file_attachment) }}" target="_blank" class="btn btn-dn-dark btn-sm"><i class="fas fa-download me-1"></i>Download</a></td></tr>
                @endif
            </table>
        </div>
    </div>
</div>
@endsection
