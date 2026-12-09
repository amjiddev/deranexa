{{-- @noinspection PhpUndefinedClassInspection - Chart is JavaScript library loaded via CDN, not PHP --}}
@extends('layouts.admin')

@section('title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
@endsection

@push('styles')
<style>
.metric-card { transition: transform 0.2s ease, box-shadow 0.2s ease; cursor: default; }
.metric-card:hover { transform: translateY(-3px); box-shadow: 0 6px 24px rgba(201,169,110,0.18); }
.chart-container { position: relative; height: 240px; }
.activity-item { display: flex; align-items: flex-start; gap: 0.85rem; padding: 0.75rem 0; border-bottom: 1px solid rgba(201,169,110,0.07); }
.activity-item:last-child { border-bottom: none; padding-bottom: 0; }
.activity-dot { width: 9px; height: 9px; border-radius: 50%; margin-top: 5px; flex-shrink: 0; }
</style>
@endpush

@section('content')

{{-- ── Page header ─────────────────────────────────────────── --}}
<div class="admin-page-header">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</h1>
        <p class="page-subtitle">
            Welcome back, <strong style="color:var(--dn-gold)">{{ auth()->user()->name }}</strong> —
            {{ now()->format('l, F j, Y') }}
        </p>
    </div>
    <div class="page-actions">
        <a href="{{ route('home') }}" target="_blank" class="btn btn-dn-dark btn-sm">
            <i class="fas fa-external-link-alt me-2"></i>View Site
        </a>
        @livewire('clock-in-modal')
    </div>
</div>


{{-- ── Row 1: Core metric cards (Only for admin/manager/super_admin) -- --}}
@if(!auth()->user()->hasRole('editor'))
<div class="row g-3 mb-4">
    @php
        $metrics_cards = [
            ['icon'=>'fa-server',          'label'=>'Total Services',      'value'=>$metrics['services'],      'color'=>'#C9A96E', 'sub'=>null, 'route'=>'admin.services.index'],
            ['icon'=>'fa-images',          'label'=>'Portfolio Items',     'value'=>$metrics['portfolios'],    'color'=>'#a78bfa', 'sub'=>null, 'route'=>'admin.portfolio.index'],
            ['icon'=>'fa-pen-alt',         'label'=>'Blog Posts',          'value'=>$metrics['blogs'],         'color'=>'#60a5fa', 'sub'=>null, 'route'=>'admin.blog.index'],
            ['icon'=>'fa-star',            'label'=>'Testimonials',        'value'=>$metrics['testimonials'],  'color'=>'#fbbf24', 'sub'=>null, 'route'=>'admin.testimonials.index'],
            ['icon'=>'fa-user-tie',        'label'=>'Team Members',        'value'=>$metrics['team'],          'color'=>'#34d399', 'sub'=>null, 'route'=>'admin.team.index'],
            ['icon'=>'fa-users',           'label'=>'Total Users',         'value'=>$metrics['users'],         'color'=>'#C9A96E', 'sub'=>null, 'route'=>'admin.users.index'],
            ['icon'=>'fa-envelope-open',   'label'=>'Contact Inquiries',   'value'=>$metrics['inquiries'],     'color'=>'#f472b6', 'sub'=>$metrics['inquiries_new'].' new', 'route'=>'admin.inquiries.contact.index'],
            ['icon'=>'fa-project-diagram', 'label'=>'Project Requests',    'value'=>$metrics['projects'],      'color'=>'#38bdf8', 'sub'=>$metrics['projects_new'].' new', 'route'=>'admin.inquiries.project.index'],
            ['icon'=>'fa-question-circle', 'label'=>'Questions',           'value'=>$metrics['questions'],     'color'=>'#fb923c', 'sub'=>$metrics['questions_new'].' new', 'route'=>'admin.inquiries.questions.index'],
            ['icon'=>'fa-book-open',       'label'=>'Case Studies',        'value'=>$metrics['case_studies'],  'color'=>'#a3e635', 'sub'=>null, 'route'=>'admin.case-studies.index'],
            ['icon'=>'fa-chart-bar',       'label'=>'KPI Sections',        'value'=>$metrics['kpis'],          'color'=>'#C9A96E', 'sub'=>null, 'route'=>'admin.kpi.index'],
            ['icon'=>'fa-briefcase',       'label'=>'Active Services',     'value'=>\App\Models\Service::where('status','active')->count(), 'color'=>'#34d399', 'sub'=>null, 'route'=>'admin.services.index'],
        ];
    @endphp

    @foreach($metrics_cards as $card)
    <div class="col-6 col-md-4 col-xl-2">
        <a href="{{ isset($card['route']) && Route::has($card['route']) ? route($card['route']) : '#' }}" class="text-decoration-none h-100" style="display:block;">
            <div class="card-dn metric-card p-3 h-100" style="cursor:pointer;">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div style="width:38px;height:38px;border-radius:0.5rem;background:rgba(201,169,110,0.08);display:flex;align-items:center;justify-content:center;">
                        <i class="fas {{ $card['icon'] }}" style="color:{{ $card['color'] }};font-size:1rem;"></i>
                    </div>
                </div>
                <div style="font-family:'Playfair Display',serif;font-size:1.65rem;font-weight:700;color:{{ $card['color'] }};line-height:1;">
                    {{ number_format($card['value']) }}
                </div>
                <div style="font-size:0.75rem;color:var(--dn-text-muted);margin-top:0.2rem;">{{ $card['label'] }}</div>
                @if($card['sub'])
                    <div style="font-size:0.7rem;color:#86efac;margin-top:0.15rem;">
                        <i class="fas fa-arrow-up me-1"></i>{{ $card['sub'] }}
                    </div>
                @endif
            </div>
        </a>
    </div>
    @endforeach
</div>
@endif

{{-- ── Row 2: Charts ───────────────────────────────────────── --}}
<div class="row g-4 mb-4">

    {{-- Activity Trend Chart --}}
    <div class="col-lg-8">
        <div class="card-dn p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <h6 class="mb-0" style="color:var(--dn-gold);font-size:0.85rem;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;">
                        <i class="fas fa-chart-line me-2"></i>Activity Trend — Last 6 Months
                    </h6>
                </div>
                <div class="d-flex gap-2" style="font-size:0.73rem;">
                    <span style="color:#C9A96E;"><i class="fas fa-circle me-1"></i>Inquiries</span>
                    <span style="color:#60a5fa;"><i class="fas fa-circle me-1"></i>Projects</span>
                    <span style="color:#34d399;"><i class="fas fa-circle me-1"></i>Users</span>
                </div>
            </div>
            <div class="chart-container">
                <canvas id="activityChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Content Doughnut --}}
    <div class="col-lg-4">
        <div class="card-dn p-4 h-100">
            <h6 class="mb-3" style="color:var(--dn-gold);font-size:0.85rem;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;">
                <i class="fas fa-chart-pie me-2"></i>Content Breakdown
            </h6>
            <div class="chart-container" style="height:210px;">
                <canvas id="contentChart"></canvas>
            </div>
            <div class="mt-3">
                @php
                    $legendColors = ['#C9A96E','#60a5fa','#34d399','#fbbf24','#a78bfa','#f472b6'];
                    $i = 0;
                @endphp
                @foreach($contentBreakdown as $label => $val)
                <div class="d-flex align-items-center justify-content-between mb-1" style="font-size:0.78rem;">
                    <div class="d-flex align-items-center gap-2">
                        <div style="width:8px;height:8px;border-radius:50%;background:{{ $legendColors[$i] }};flex-shrink:0;"></div>
                        <span style="color:var(--dn-text-muted);">{{ $label }}</span>
                    </div>
                    <span style="color:var(--dn-text);font-weight:600;">{{ $val }}</span>
                </div>
                @php $i++ @endphp
                @endforeach
            </div>
        </div>
    </div>

</div>

{{-- ── Row 3: Inquiry Status + User Registrations ─────────── --}}
<div class="row g-4 mb-4">

    {{-- Inquiry Status Bar Chart --}}
    <div class="col-md-6">
        <div class="card-dn p-4 h-100">
            <h6 class="mb-3" style="color:var(--dn-gold);font-size:0.85rem;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;">
                <i class="fas fa-inbox me-2"></i>Inquiry Status Breakdown
            </h6>
            <div class="chart-container" style="height:200px;">
                <canvas id="inquiryStatusChart"></canvas>
            </div>
        </div>
    </div>

    {{-- User registrations bar --}}
    <div class="col-md-6">
        <div class="card-dn p-4 h-100">
            <h6 class="mb-3" style="color:var(--dn-gold);font-size:0.85rem;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;">
                <i class="fas fa-users me-2"></i>User Registrations — Last 6 Months
            </h6>
            <div class="chart-container" style="height:200px;">
                <canvas id="usersChart"></canvas>
            </div>
        </div>
    </div>

</div>

{{-- ── Row 4: Recent Inquiries + Projects ─────────────────── --}}
<div class="row g-4 mb-4">

    {{-- Recent Inquiries --}}
    <div class="col-lg-6">
        <div class="card-dn h-100">
            <div class="d-flex align-items-center justify-content-between p-4 pb-0">
                <h6 style="color:var(--dn-gold);font-size:0.85rem;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;margin:0;">
                    <i class="fas fa-envelope me-2"></i>Recent Contact Inquiries
                </h6>
                @can('view_inquiries')
                <a href="#" class="btn btn-dn-dark btn-sm" style="font-size:0.75rem;">View All</a>
                @endcan
            </div>
            <div class="p-4 pt-3">
                @forelse($recentInquiries as $inq)
                <div class="activity-item">
                    <div class="activity-dot" style="background:{{ $inq->status === 'new' ? '#60a5fa' : ($inq->status === 'replied' ? '#34d399' : '#9ca3af') }}"></div>
                    <div style="flex:1;min-width:0;">
                        <div style="font-weight:600;color:var(--dn-text);font-size:0.85rem;">
                            {{ $inq->first_name }} {{ $inq->last_name }}
                            @if($inq->company) <span style="color:var(--dn-text-muted);font-weight:400;">· {{ $inq->company }}</span> @endif
                        </div>
                    </div>
                    <div class="text-end" style="flex-shrink:0;">
                        <span class="status-badge status-{{ $inq->status }}">{{ ucfirst($inq->status) }}</span>
                        <div style="font-size:0.72rem;color:var(--dn-text-muted);margin-top:0.25rem;">{{ $inq->created_at->diffForHumans() }}</div>
                    </div>
                </div>
                @empty
                <div class="empty-state py-4">
                    <i class="fas fa-inbox empty-icon" style="font-size:2rem;opacity:0.2;color:var(--dn-gold);display:block;margin-bottom:0.5rem;"></i>
                    <div style="color:var(--dn-text-muted);font-size:0.85rem;">No inquiries yet.</div>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Recent Project Requests --}}
    <div class="col-lg-6">
        <div class="card-dn h-100">
            <div class="d-flex align-items-center justify-content-between p-4 pb-0">
                <h6 style="color:var(--dn-gold);font-size:0.85rem;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;margin:0;">
                    <i class="fas fa-project-diagram me-2"></i>Recent Project Requests
                </h6>
                @can('view_inquiries')
                <a href="#" class="btn btn-dn-dark btn-sm" style="font-size:0.75rem;">View All</a>
                @endcan
            </div>
            <div class="p-4 pt-3">
                @forelse($recentProjects as $proj)
                <div class="activity-item">
                    <div class="activity-dot" style="background:{{ $proj->status === 'new' ? '#60a5fa' : ($proj->status === 'accepted' ? '#34d399' : '#9ca3af') }}"></div>
                    <div style="flex:1;min-width:0;">
                        <div style="font-weight:600;color:var(--dn-text);font-size:0.85rem;">
                            {{ $proj->name }}
                            @if($proj->company) <span style="color:var(--dn-text-muted);font-weight:400;">· {{ $proj->company }}</span> @endif
                        </div>
                    </div>
                    <div class="text-end" style="flex-shrink:0;">
                        <span class="status-badge status-{{ $proj->status }}">{{ ucfirst($proj->status) }}</span>
                        <div style="font-size:0.72rem;color:var(--dn-text-muted);margin-top:0.25rem;">{{ $proj->created_at->diffForHumans() }}</div>
                    </div>
                </div>
                @empty
                <div class="empty-state py-4">
                    <i class="fas fa-project-diagram" style="font-size:2rem;opacity:0.2;color:var(--dn-gold);display:block;margin-bottom:0.5rem;"></i>
                    <div style="color:var(--dn-text-muted);font-size:0.85rem;">No project requests yet.</div>
                </div>
                @endforelse
            </div>
        </div>
    </div>

</div>

{{-- ── Row 5: Recent Users + Quick Actions (Only for non-editor) ── --}}
@if(!auth()->user()->hasRole('editor'))
<div class="row g-4">

    {{-- Recent Users --}}
    <div class="col-lg-7">
        <div class="card-dn">
            <div class="d-flex align-items-center justify-content-between p-4 pb-0">
                <h6 style="color:var(--dn-gold);font-size:0.85rem;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;margin:0;">
                    <i class="fas fa-users me-2"></i>Recent Users
                </h6>
                @can('manage_users')
                <a href="{{ route('admin.users.index') }}" class="btn btn-dn-dark btn-sm" style="font-size:0.75rem;">View All</a>
                @endcan
            </div>
            <div class="p-4 pt-3">
                <div class="table-responsive-dn">
                    <table class="table table-dn mb-0">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Joined</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentUsers as $u)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar-placeholder-sm">{{ strtoupper(mb_substr($u->name,0,1)) }}</div>
                                        <div>
                                            <div style="font-weight:600;color:var(--dn-text);font-size:0.85rem;">{{ $u->name }}</div>
                                            <div style="font-size:0.73rem;color:var(--dn-text-muted);">{{ $u->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $u->role_badge_color }}" style="font-size:0.7rem;">
                                        {{ ucwords(str_replace('_',' ',$u->primary_role)) }}
                                    </span>
                                </td>
                                <td><span class="status-badge status-{{ $u->status }}">{{ ucfirst($u->status) }}</span></td>
                                <td style="color:var(--dn-text-muted);font-size:0.78rem;">{{ $u->created_at->format('M d, Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="col-lg-5">
        <div class="card-dn p-4 h-100">
            <h6 class="mb-3" style="color:var(--dn-gold);font-size:0.85rem;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;">
                <i class="fas fa-bolt me-2"></i>Quick Actions
            </h6>
            <div class="row g-2">
                @php
                    $actions = [
                        ['icon'=>'fa-users-cog',   'label'=>'Manage Users',    'url'=>route('admin.users.index'),  'can'=>'manage_users',    'color'=>'#C9A96E'],
                        ['icon'=>'fa-user-shield', 'label'=>'Manage Roles',    'url'=>route('admin.roles.index'),  'can'=>'manage_roles',    'color'=>'#a78bfa'],
                        ['icon'=>'fa-server',      'label'=>'Add Service',      'url'=>'#',                         'can'=>'create_services', 'color'=>'#60a5fa'],
                        ['icon'=>'fa-images',      'label'=>'Add Portfolio',    'url'=>'#',                         'can'=>'create_portfolio','color'=>'#34d399'],
                        ['icon'=>'fa-pen-alt',     'label'=>'New Blog Post',    'url'=>'#',                         'can'=>'create_blog',     'color'=>'#fbbf24'],
                        ['icon'=>'fa-envelope',    'label'=>'View Inquiries',   'url'=>'#',                         'can'=>'view_inquiries',  'color'=>'#f472b6'],
                        ['icon'=>'fa-cog',         'label'=>'Site Settings',    'url'=>'#',                         'can'=>'manage_settings', 'color'=>'#fb923c'],
                        ['icon'=>'fa-book-open',   'label'=>'Case Studies',     'url'=>'#',                         'can'=>'manage_case_studies','color'=>'#38bdf8'],
                        ['icon'=>'fa-user-plus',   'label'=>'Add User',         'url'=>route('admin.users.create'), 'can'=>'create_users',   'color'=>'#C9A96E'],
                        ['icon'=>'fa-chart-bar',   'label'=>'KPI Sections',     'url'=>'#',                         'can'=>'manage_kpi',     'color'=>'#a3e635'],
                    ];
                @endphp
                @foreach($actions as $action)
                    @can($action['can'])
                    <div class="col-6">
                        <a href="{{ $action['url'] }}" class="btn btn-dn-dark w-100 text-start d-flex align-items-center gap-2 py-2 px-3">
                            <i class="fas {{ $action['icon'] }}" style="color:{{ $action['color'] }};width:15px;font-size:0.85rem;flex-shrink:0;"></i>
                            <span style="font-size:0.82rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $action['label'] }}</span>
                        </a>
                    </div>
                    @endcan
                @endforeach
            </div>
        </div>
    </div>

</div>
@endif

@endsection

@push('scripts')
{{-- Chart.js library loaded from CDN --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>

{{-- Pass chart data to global window object --}}
<script>
    window.chartLabels = @json($chartLabels);
    window.chartInquiries = @json($chartInquiries);
    window.chartProjects = @json($chartProjects);
    window.chartUsers = @json($chartUsers);
    window.contentBreakdown = @json($contentBreakdown);
    window.inquiryStatuses = @json($inquiryStatuses);
</script>

{{-- Initialize charts from external file --}}
<script src="{{ asset('js/charts-init.js') }}"></script>
@endpush
