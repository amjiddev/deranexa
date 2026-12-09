<div class="attendance-reports-container">
    <style>
        .attendance-reports-container {
            background: linear-gradient(135deg, rgba(201, 169, 110, 0.08) 0%, rgba(201, 169, 110, 0.02) 100%);
            border: 1px solid rgba(201, 169, 110, 0.2);
            border-radius: 0.75rem;
            padding: 1.5rem;
        }

        .reports-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .reports-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--dn-gold);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .report-tabs {
            display: flex;
            gap: 0.5rem;
            border-bottom: 2px solid rgba(201, 169, 110, 0.2);
            flex-wrap: wrap;
        }

        .report-tab {
            padding: 0.75rem 1rem;
            background: transparent;
            border: none;
            color: var(--dn-text-muted);
            cursor: pointer;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 3px solid transparent;
            transition: all 0.3s ease;
            position: relative;
            bottom: -2px;
        }

        .report-tab:hover {
            color: var(--dn-gold);
        }

        .report-tab.active {
            color: var(--dn-gold);
            border-bottom-color: var(--dn-gold);
        }

        .filters-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
            padding: 1rem;
            background: rgba(201, 169, 110, 0.05);
            border-radius: 0.5rem;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .filter-label {
            font-size: 0.8rem;
            color: var(--dn-text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 600;
        }

        .filter-input,
        .filter-select {
            padding: 0.6rem;
            background: rgba(201, 169, 110, 0.05);
            border: 1px solid rgba(201, 169, 110, 0.2);
            border-radius: 0.4rem;
            color: var(--dn-text);
            font-size: 0.85rem;
            transition: all 0.3s ease;
        }

        .filter-input:focus,
        .filter-select:focus {
            outline: none;
            border-color: var(--dn-gold);
            box-shadow: 0 0 0 3px rgba(201, 169, 110, 0.1);
        }

        /* Summary Cards */
        .summary-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .summary-card {
            background: rgba(201, 169, 110, 0.05);
            border: 1px solid rgba(201, 169, 110, 0.1);
            border-radius: 0.5rem;
            padding: 1rem;
            text-align: center;
        }

        .card-label {
            font-size: 0.75rem;
            color: var(--dn-text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.5rem;
        }

        .card-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--dn-gold);
            font-family: 'Courier New', monospace;
        }

        .card-subtitle {
            font-size: 0.75rem;
            color: var(--dn-text-muted);
            margin-top: 0.3rem;
        }

        /* Chart Container */
        .chart-container {
            background: rgba(201, 169, 110, 0.03);
            border: 1px solid rgba(201, 169, 110, 0.1);
            border-radius: 0.5rem;
            padding: 1.5rem;
            margin-bottom: 2rem;
            min-height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .chart-placeholder {
            text-align: center;
            color: var(--dn-text-muted);
        }

        .chart-placeholder i {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        /* Data Table */
        .report-table {
            width: 100%;
            border-collapse: collapse;
            overflow-x: auto;
        }

        .report-table thead {
            background: rgba(201, 169, 110, 0.08);
            border-bottom: 2px solid rgba(201, 169, 110, 0.2);
        }

        .report-table th {
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: var(--dn-gold);
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .report-table td {
            padding: 0.75rem 1rem;
            border-bottom: 1px solid rgba(201, 169, 110, 0.1);
            color: var(--dn-text);
            font-size: 0.9rem;
        }

        .report-table tbody tr:hover {
            background: rgba(201, 169, 110, 0.03);
        }

        .status-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .status-badge.present {
            background: rgba(16, 185, 129, 0.15);
            color: #10b981;
        }

        .status-badge.absent {
            background: rgba(239, 68, 68, 0.15);
            color: #ef4444;
        }

        .status-badge.late {
            background: rgba(245, 158, 11, 0.15);
            color: #f59e0b;
        }

        .stat-number {
            font-weight: 700;
            color: var(--dn-gold);
            font-family: 'Courier New', monospace;
        }

        .loading-state {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem;
            color: var(--dn-text-muted);
        }

        .spinner {
            border: 3px solid rgba(201, 169, 110, 0.2);
            border-top-color: var(--dn-gold);
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 0.8s linear infinite;
            margin-right: 1rem;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .error-alert {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            border-radius: 0.5rem;
            padding: 1rem;
            color: #ef4444;
            margin-bottom: 1rem;
        }

        .success-alert {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.3);
            border-radius: 0.5rem;
            padding: 1rem;
            color: #10b981;
            margin-bottom: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .retry-btn {
            background: rgba(239, 68, 68, 0.2);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #ef4444;
            padding: 0.4rem 0.8rem;
            border-radius: 0.3rem;
            cursor: pointer;
            font-size: 0.8rem;
            font-weight: 600;
            transition: all 0.3s ease;
            white-space: nowrap;
        }

        .retry-btn:hover {
            background: rgba(239, 68, 68, 0.3);
            border-color: #ef4444;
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

        .nav-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .nav-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border: 1px solid rgba(201, 169, 110, 0.3);
            background: rgba(201, 169, 110, 0.08);
            color: var(--dn-gold);
            border-radius: 0.4rem;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.85rem;
        }

        .nav-btn:hover {
            background: rgba(201, 169, 110, 0.15);
            border-color: var(--dn-gold);
        }

        @media (max-width: 768px) {
            .reports-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .filters-row {
                grid-template-columns: 1fr;
            }

            .summary-cards {
                grid-template-columns: repeat(2, 1fr);
            }

            .report-table {
                font-size: 0.8rem;
            }

            .report-table th,
            .report-table td {
                padding: 0.5rem;
            }
        }
    </style>

    {{-- Success Message --}}
    @if($success)
        <div class="success-alert" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)">
            <i class="fas fa-check-circle me-2"></i>
            <span>{{ $success }}</span>
            @if($fromCache)
                <small style="opacity: 0.7; margin-left: 0.5rem;">(loaded from cache in {{ $lastLoadTime }}ms)</small>
            @else
                <small style="opacity: 0.7; margin-left: 0.5rem;">(loaded in {{ $lastLoadTime }}ms)</small>
            @endif
        </div>
    @endif

    {{-- Error Alert with Retry --}}
    @if($error)
        <div class="error-alert">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <span>{{ $error }}</span>
                </div>
                <button wire:click="retryLoad" class="retry-btn">
                    <i class="fas fa-redo me-1"></i>Retry
                </button>
            </div>
        </div>
    @endif

    {{-- Header --}}
    <div class="reports-header">
        <div class="reports-title">
            <i class="fas fa-chart-bar me-2"></i>Attendance Reports
        </div>
        <div style="display: flex; gap: 0.5rem;">
            <button class="export-btn" wire:click="refreshReport" wire:loading.attr="disabled">
                <i class="fas fa-sync me-1" wire:loading.class="fa-spin"></i>Refresh
            </button>
            <button class="export-btn" onclick="exportReport()">
                <i class="fas fa-download me-1"></i>Export
            </button>
        </div>
    </div>

    {{-- Report Type Tabs --}}
    <div class="report-tabs">
        <button wire:click="setReportType('monthly')" class="report-tab {{ $reportType === 'monthly' ? 'active' : '' }}">
            <i class="fas fa-calendar-alt me-1"></i>Monthly
        </button>
        <button wire:click="setReportType('weekly')" class="report-tab {{ $reportType === 'weekly' ? 'active' : '' }}">
            <i class="fas fa-calendar-week me-1"></i>Weekly
        </button>
        <button wire:click="setReportType('daily')" class="report-tab {{ $reportType === 'daily' ? 'active' : '' }}">
            <i class="fas fa-calendar me-1"></i>Daily
        </button>
        <button wire:click="setReportType('user')" class="report-tab {{ $reportType === 'user' ? 'active' : '' }}">
            <i class="fas fa-user me-1"></i>My Report
        </button>
    </div>

    {{-- Filters --}}
    <div class="filters-row">
        @if($reportType === 'monthly')
            <div class="filter-group">
                <label class="filter-label">Month</label>
                <select wire:change="updateMonth($event.target.value)" class="filter-select">
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ $m == $selectedMonth ? 'selected' : '' }}>
                            {{ Carbon\Carbon::createFromDate($selectedYear, $m, 1)->format('F') }}
                        </option>
                    @endfor
                </select>
            </div>
            <div class="filter-group">
                <label class="filter-label">Year</label>
                <select wire:change="updateYear($event.target.value)" class="filter-select">
                    @for($y = now()->year; $y >= 2020; $y--)
                        <option value="{{ $y }}" {{ $y == $selectedYear ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="filter-group">
                <label class="filter-label">&nbsp;</label>
                <div class="nav-buttons">
                    <button wire:click="previousMonth" class="nav-btn" title="Previous Month">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button wire:click="nextMonth" class="nav-btn" title="Next Month">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        @elseif($reportType === 'weekly')
            <div class="filter-group">
                <label class="filter-label">Start Date</label>
                <input type="date" wire:change="updateDateRange($event.target.value, $selectedEndDate)" 
                       value="{{ $selectedStartDate }}" class="filter-input">
            </div>
            <div class="filter-group">
                <label class="filter-label">End Date</label>
                <input type="date" wire:change="updateDateRange($selectedStartDate, $event.target.value)" 
                       value="{{ $selectedEndDate }}" class="filter-input">
            </div>
            <div class="filter-group">
                <label class="filter-label">&nbsp;</label>
                <div class="nav-buttons">
                    <button wire:click="previousWeek" class="nav-btn" title="Previous Week">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button wire:click="nextWeek" class="nav-btn" title="Next Week">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        @elseif($reportType === 'daily')
            <div class="filter-group">
                <label class="filter-label">Select Date</label>
                <input type="date" wire:change="updateSelectedDate($event.target.value)" 
                       value="{{ $selectedDate }}" class="filter-input">
            </div>
        @endif
    </div>

    {{-- Loading State --}}
    @if($loading)
        <div class="loading-state">
            <div class="spinner"></div>
            <span>Loading report data...</span>
        </div>
    @else
        {{-- Summary Statistics --}}
        @if(!empty($reportSummary))
            <div class="summary-cards">
                @if(isset($reportSummary['totalEmployees']))
                <div class="summary-card">
                    <div class="card-label">Total Employees</div>
                    <div class="card-value">{{ $reportSummary['totalEmployees'] }}</div>
                </div>
                @endif

                @if(isset($reportSummary['present']) || isset($reportSummary['presentDays']))
                <div class="summary-card">
                    <div class="card-label">Present</div>
                    <div class="card-value" style="color: #10b981;">
                        {{ $reportSummary['present'] ?? $reportSummary['presentDays'] ?? 0 }}
                    </div>
                </div>
                @endif

                @if(isset($reportSummary['absent']) || isset($reportSummary['absentDays']))
                <div class="summary-card">
                    <div class="card-label">Absent</div>
                    <div class="card-value" style="color: #ef4444;">
                        {{ $reportSummary['absent'] ?? $reportSummary['absentDays'] ?? 0 }}
                    </div>
                </div>
                @endif

                @if(isset($reportSummary['late']) || isset($reportSummary['lateDays']))
                <div class="summary-card">
                    <div class="card-label">Late</div>
                    <div class="card-value" style="color: #f59e0b;">
                        {{ $reportSummary['late'] ?? $reportSummary['lateDays'] ?? 0 }}
                    </div>
                </div>
                @endif

                @if(isset($reportSummary['onLeave']) || isset($reportSummary['leaveDays']))
                <div class="summary-card">
                    <div class="card-label">Leaves</div>
                    <div class="card-value" style="color: #3b82f6;">
                        {{ $reportSummary['onLeave'] ?? $reportSummary['leaveDays'] ?? 0 }}
                    </div>
                </div>
                @endif

                @if(isset($reportSummary['presentRate']) || isset($reportSummary['attendanceRate']))
                <div class="summary-card">
                    <div class="card-label">Rate</div>
                    <div class="card-value">{{ $reportSummary['presentRate'] ?? $reportSummary['attendanceRate'] ?? 0 }}%</div>
                </div>
                @endif

                @if(isset($reportSummary['averageHours']))
                <div class="summary-card">
                    <div class="card-label">Avg Hours</div>
                    <div class="card-value">{{ number_format($reportSummary['averageHours'], 2) }}h</div>
                </div>
                @endif

                @if(isset($reportSummary['totalHours']))
                <div class="summary-card">
                    <div class="card-label">Total Hours</div>
                    <div class="card-value">{{ number_format($reportSummary['totalHours'], 2) }}h</div>
                </div>
                @endif
            </div>
        @endif

        {{-- Chart Container --}}
        @if($reportType === 'monthly' && !empty($dailyTrend))
            <div class="chart-container">
                <div class="chart-placeholder">
                    <i class="fas fa-chart-line"></i>
                    <p>Daily Attendance Trend</p>
                    <p style="font-size: 0.8rem; margin-top: 1rem;">Chart visualization (Chart.js ready)</p>
                </div>
            </div>
        @elseif($reportType === 'weekly' && !empty($reportSummary['dailyPercentages']))
            <div class="chart-container">
                <div class="chart-placeholder">
                    <i class="fas fa-chart-bar"></i>
                    <p>Weekly Attendance Percentage</p>
                    <p style="font-size: 0.8rem; margin-top: 1rem;">Bar chart ready</p>
                </div>
            </div>
        @endif

        {{-- Data Table --}}
        @if(!empty($reportData))
            <div style="overflow-x: auto;">
                <table class="report-table">
                    <thead>
                        <tr>
                            @if($reportType === 'daily' || $reportType === 'weekly')
                                <th>Employee Name</th>
                                <th>Email</th>
                                @if($reportType === 'daily')
                                    <th>Clock In</th>
                                    <th>Clock Out</th>
                                    <th>Total Hours</th>
                                    <th>Status</th>
                                @else
                                    <th>Total Hours</th>
                                    <th>Status</th>
                                @endif
                            @elseif($reportType === 'user')
                                <th>Metric</th>
                                <th>Value</th>
                            @else
                                <th>Employee</th>
                                <th>Present</th>
                                <th>Absent</th>
                                <th>Late</th>
                                <th>Leave</th>
                                <th>Total Hours</th>
                                <th>Avg Hours</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @if($reportType === 'user')
                            @foreach($reportSummary as $key => $value)
                                <tr>
                                    <td><strong>{{ ucfirst(str_replace('_', ' ', $key)) }}</strong></td>
                                    <td class="stat-number">{{ is_numeric($value) ? number_format($value, 2) : $value }}</td>
                                </tr>
                            @endforeach
                        @else
                            @forelse($reportData as $row)
                                <tr>
                                    @if($reportType === 'daily')
                                        <td>{{ $row['employeeName'] }}</td>
                                        <td>{{ $row['email'] }}</td>
                                        <td><code>{{ $row['clockIn'] ?? '-' }}</code></td>
                                        <td><code>{{ $row['clockOut'] ?? '-' }}</code></td>
                                        <td class="stat-number">{{ number_format($row['totalHours'], 2) }}h</td>
                                        <td>
                                            <span class="status-badge {{ strtolower($row['status']) }}">
                                                {{ $row['statusLabel'] }}
                                            </span>
                                        </td>
                                    @elseif($reportType === 'weekly')
                                        <td>{{ $row['employeeName'] }}</td>
                                        <td>{{ $row['email'] }}</td>
                                        <td class="stat-number">{{ number_format($row['totalHours'], 2) }}h</td>
                                        <td style="font-size: 0.75rem;">
                                            @foreach($row['days'] ?? [] as $day)
                                                <span class="status-badge {{ strtolower($day['status']) }}" style="display: block; margin: 0.2rem 0;">
                                                    {{ $day['hours'] }}h
                                                </span>
                                            @endforeach
                                        </td>
                                    @else
                                        <td><strong>{{ $row['name'] ?? '-' }}</strong></td>
                                        <td class="stat-number">{{ $row['present'] ?? 0 }}</td>
                                        <td class="stat-number" style="color: #ef4444;">{{ $row['absent'] ?? 0 }}</td>
                                        <td class="stat-number" style="color: #f59e0b;">{{ $row['late'] ?? 0 }}</td>
                                        <td class="stat-number" style="color: #3b82f6;">{{ $row['onLeave'] ?? 0 }}</td>
                                        <td class="stat-number">{{ number_format($row['totalHours'] ?? 0, 2) }}h</td>
                                        <td class="stat-number">{{ number_format($row['avgHours'] ?? 0, 2) }}h</td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" style="text-align: center; padding: 2rem; color: var(--dn-text-muted);">
                                        No data available for the selected period
                                    </td>
                                </tr>
                            @endforelse
                        @endif
                    </tbody>
                </table>
            </div>
        @endif
    @endif
</div>

@push('scripts')
<script>
    function exportReport() {
        alert('Export functionality will be implemented with Chart.js integration');
    }
</script>
@endpush
