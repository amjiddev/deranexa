@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container py-5">

    {{-- Header --}}
    <div class="d-flex align-items-center justify-content-between mb-5 flex-wrap gap-3">
        <div>
            <h1 class="mb-1" style="font-size: 2rem;">Welcome back, {{ Auth::user()->name }}</h1>
            <p style="color: var(--dn-text-muted); margin: 0;">
                <i class="fas fa-calendar-alt me-2"></i>{{ now()->format('l, F j, Y') }}
            </p>
        </div>
        <a href="{{ url('/services') }}" class="btn btn-gold">
            <i class="fas fa-plus me-2"></i>New Project
        </a>
    </div>

    {{-- Stats row --}}
    <div class="row g-4 mb-5">
        @php
            $stats = [
                ['icon'=>'fa-project-diagram', 'label'=>'Active Projects',   'value'=>'0', 'color'=>'var(--dn-gold)'],
                ['icon'=>'fa-file-invoice',    'label'=>'Open Invoices',      'value'=>'0', 'color'=>'#86efac'],
                ['icon'=>'fa-comments',        'label'=>'Support Tickets',    'value'=>'0', 'color'=>'#93c5fd'],
                ['icon'=>'fa-bell',            'label'=>'Notifications',      'value'=>'0', 'color'=>'#fca5a5'],
            ];
        @endphp
        @foreach ($stats as $stat)
            <div class="col-sm-6 col-xl-3">
                <div class="card-dn p-4 d-flex align-items-center gap-3">
                    <div style="
                        width: 52px; height: 52px;
                        background: rgba(201,169,110,0.1);
                        border: 1px solid var(--dn-border);
                        border-radius: 0.75rem;
                        display: flex; align-items: center; justify-content: center;
                        flex-shrink: 0;">
                        <i class="fas {{ $stat['icon'] }}" style="font-size: 1.3rem; color: {{ $stat['color'] }};"></i>
                    </div>
                    <div>
                        <div style="font-family: 'Playfair Display', serif; font-size: 1.8rem; color: {{ $stat['color'] }}; line-height: 1;">
                            {{ $stat['value'] }}
                        </div>
                        <div style="color: var(--dn-text-muted); font-size: 0.8rem; margin-top: 0.2rem;">{{ $stat['label'] }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-4">
        {{-- Quick actions --}}
        <div class="col-lg-6">
            <div class="card-dn p-4 h-100">
                <h5 class="mb-4"><i class="fas fa-bolt me-2 text-gold"></i>Quick Actions</h5>
                <div class="d-grid gap-2">
                    <a href="{{ url('/services') }}" class="btn btn-dn-dark text-start">
                        <i class="fas fa-concierge-bell me-2 text-gold"></i>Browse Services
                    </a>
                    <a href="{{ url('/contact') }}" class="btn btn-dn-dark text-start">
                        <i class="fas fa-headset me-2 text-gold"></i>Contact Support
                    </a>
                    <a href="{{ route('profile.edit') }}" class="btn btn-dn-dark text-start">
                        <i class="fas fa-user-edit me-2 text-gold"></i>Update Profile
                    </a>
                    <a href="{{ url('/portfolio') }}" class="btn btn-dn-dark text-start">
                        <i class="fas fa-images me-2 text-gold"></i>View Portfolio
                    </a>
                </div>
            </div>
        </div>

        {{-- Account overview --}}
        <div class="col-lg-6">
            <div class="card-dn p-4 h-100">
                <h5 class="mb-4"><i class="fas fa-user-circle me-2 text-gold"></i>Account Overview</h5>
                <table class="table table-dn mb-0">
                    <tbody>
                        <tr>
                            <td style="color: var(--dn-text-muted); width: 40%; border: none;">Name</td>
                            <td style="border: none; color: var(--dn-text);">{{ Auth::user()->name }}</td>
                        </tr>
                        <tr>
                            <td style="color: var(--dn-text-muted);">Email</td>
                            <td style="color: var(--dn-text);">{{ Auth::user()->email }}</td>
                        </tr>
                        <tr>
                            <td style="color: var(--dn-text-muted);">Member Since</td>
                            <td style="color: var(--dn-text);">{{ Auth::user()->created_at->format('M Y') }}</td>
                        </tr>
                        <tr>
                            <td style="color: var(--dn-text-muted);">Status</td>
                            <td><span class="badge-gold">Active</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
