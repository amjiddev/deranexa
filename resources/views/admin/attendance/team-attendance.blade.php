@extends('layouts.admin')

@section('title', 'Team Attendance')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Team Attendance</li>
@endsection

@push('styles')
<style>
    .team-selector {
        display: flex;
        gap: 1rem;
        margin-bottom: 2rem;
        flex-wrap: wrap;
        align-items: center;
    }

    .team-selector label {
        color: var(--dn-gold);
        font-weight: 600;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .team-selector select {
        flex: 1;
        min-width: 200px;
        padding: 0.6rem 1rem;
        background: rgba(201, 169, 110, 0.05);
        border: 1px solid rgba(201, 169, 110, 0.2);
        border-radius: 0.5rem;
        color: var(--dn-text);
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }

    .team-selector select:hover {
        border-color: var(--dn-gold);
    }

    .team-selector select:focus {
        outline: none;
        border-color: var(--dn-gold);
        box-shadow: 0 0 0 3px rgba(201, 169, 110, 0.1);
    }

    .export-btn {
        padding: 0.6rem 1rem;
        background: linear-gradient(135deg, #c9a96e 0%, #9f8850 100%);
        color: white;
        border: none;
        border-radius: 0.5rem;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s ease;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .export-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(201, 169, 110, 0.3);
    }
</style>
@endpush

@section('content')

<div class="admin-page-header">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-users-clock me-2"></i>Team Attendance</h1>
        <p class="page-subtitle">Monitor team member attendance and working hours</p>
    </div>
</div>

{{-- Team Member Selector --}}
<div class="team-selector">
    <label for="teamMemberSelect">Select Team Member:</label>
    <select id="teamMemberSelect" onchange="selectTeamMember(this.value)">
        @foreach($teamMembers as $member)
            <option value="{{ $member->id }}" {{ $member->id == $selectedUserId ? 'selected' : '' }}>
                {{ $member->name }} ({{ $member->email }})
            </option>
        @endforeach
    </select>
    <a href="#" class="export-btn" onclick="exportAttendance(event, '{{ $selectedUserId }}')">
        <i class="fas fa-download me-1"></i>Export CSV
    </a>
</div>

{{-- Attendance Calendar Component --}}
@livewire('attendance-calendar', ['userId' => $selectedUserId, 'month' => $currentMonth, 'year' => $currentYear, 'canEdit' => true])

@endsection

@push('scripts')
<script>
    function selectTeamMember(userId) {
        const url = new URL(window.location);
        url.searchParams.set('user_id', userId);
        window.location = url.toString();
    }

    function exportAttendance(event, userId) {
        event.preventDefault();
        
        const month = @json($currentMonth);
        const year = @json($currentYear);
        const startDate = `${year}-${String(month).padStart(2, '0')}-01`;
        const endDate = new Date(year, month, 0).toISOString().split('T')[0];
        
        const url = `/api/attendance/export/${userId}?start_date=${startDate}&end_date=${endDate}`;
        window.location.href = url;
    }
</script>
@endpush

