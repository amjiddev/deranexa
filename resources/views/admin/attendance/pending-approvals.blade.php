@extends('layouts.admin')

@section('title', 'Pending Approvals')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="#">Attendance</a></li>
    <li class="breadcrumb-item active">Pending Approvals</li>
@endsection

@section('content')

<div class="admin-page-header">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-clipboard-check me-2"></i>Attendance Approvals</h1>
        <p class="page-subtitle">Review and approve attendance correction requests from employees</p>
    </div>
</div>

@livewire('pending-approvals-component')

@endsection
