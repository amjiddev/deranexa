@extends('layouts.admin')

@section('title', 'Attendance Settings')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Settings</li>
@endsection

@section('content')

<div class="admin-page-header">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-cog me-2"></i>Attendance Settings</h1>
        <p class="page-subtitle">Configure attendance system parameters and policies</p>
    </div>
</div>

<div class="card-dn">
    <div class="card-body">
        @livewire('attendance-settings-component')
    </div>
</div>

@endsection
