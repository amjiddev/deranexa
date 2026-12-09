@extends('layouts.admin')

@section('title','Inquiries')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Admin</a></li>
    <li class="breadcrumb-item active">Inquiries</li>
@endsection

@push('styles')
<style>
    .inquiry-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 3rem;
    }

    .inquiry-card {
        background: rgba(201, 169, 110, 0.08);
        border: 1px solid rgba(201, 169, 110, 0.3);
        padding: 2rem;
        border-radius: 0.5rem;
        text-decoration: none;
        color: inherit;
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .inquiry-card:hover {
        border-color: #C9A96E;
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(201, 169, 110, 0.2);
    }

    .inquiry-icon {
        font-size: 3rem;
        color: #C9A96E;
        margin-bottom: 1rem;
    }

    .inquiry-title {
        font-size: 1.2rem;
        font-weight: 600;
        color: #e8dcc8;
        margin-bottom: 0.5rem;
    }

    .inquiry-count {
        font-size: 2rem;
        font-weight: 700;
        color: #C9A96E;
        margin-bottom: 0.5rem;
    }

    .inquiry-subtitle {
        font-size: 0.85rem;
        color: #b8a898;
    }
</style>
@endpush

@section('content')

<div class="admin-page-header">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-inbox me-2"></i>Inquiries Management</h1>
    </div>
</div>

<div class="inquiry-cards">
    <a href="{{ route('admin.inquiries.contact.index') }}" class="inquiry-card">
        <div class="inquiry-icon">
            <i class="fas fa-envelope"></i>
        </div>
        <div class="inquiry-count">{{ $contactCount ?? 0 }}</div>
        <div class="inquiry-title">Contact Inquiries</div>
        <div class="inquiry-subtitle">Messages from contact form</div>
    </a>

    <a href="{{ route('admin.inquiries.project.index') }}" class="inquiry-card">
        <div class="inquiry-icon">
            <i class="fas fa-briefcase"></i>
        </div>
        <div class="inquiry-count">{{ $projectCount ?? 0 }}</div>
        <div class="inquiry-title">Project Requests</div>
        <div class="inquiry-subtitle">Project request submissions</div>
    </a>

    <a href="{{ route('admin.inquiries.questions.index') }}" class="inquiry-card">
        <div class="inquiry-icon">
            <i class="fas fa-question-circle"></i>
        </div>
        <div class="inquiry-count">{{ $questionCount ?? 0 }}</div>
        <div class="inquiry-title">Questions</div>
        <div class="inquiry-subtitle">Questions from visitors</div>
    </a>
</div>

@endsection
