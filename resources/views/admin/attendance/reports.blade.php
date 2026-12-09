@extends('layouts.admin')

@section('title', 'Attendance Reports')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Reports</li>
@endsection

@section('content')

<div class="admin-page-header">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-chart-bar me-2"></i>Attendance Reports</h1>
        <p class="page-subtitle">View and analyze attendance data with comprehensive reports</p>
    </div>
</div>

{{-- Attendance Reports Component --}}
@livewire('attendance-reports')

@endsection

