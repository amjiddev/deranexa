@extends('layouts.admin')

@section('title', 'My Attendance')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">My Attendance</li>
@endsection

@section('content')

<div class="admin-page-header">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-clock me-2"></i>My Attendance</h1>
        <p class="page-subtitle">View your attendance records and working hours</p>
    </div>
    <div class="page-actions">
        <a href="{{ route('home') }}" target="_blank" class="btn btn-dn-dark btn-sm">
            <i class="fas fa-external-link-alt me-2"></i>View Site
        </a>
    </div>
</div>

{{-- Attendance Calendar Component --}}
@livewire('attendance-calendar', ['userId' => auth()->id(), 'month' => date('m'), 'year' => date('Y')])

<!-- Request Correction Info -->
<div class="alert alert-info border-0 mt-4" style="background-color: rgba(13, 110, 253, 0.1); max-width: 100%;">
    <i class="fas fa-lightbulb me-2"></i>
    <strong>Need to correct your attendance?</strong> 
    <br>
    <small>You can submit a correction request for any date with attendance records. Your manager or admin will review and approve your request.</small>
</div>

@endsection

