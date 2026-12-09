<div class="attendance-calendar-container">
    <style>
        .attendance-calendar-container {
            background: linear-gradient(135deg, rgba(201, 169, 110, 0.08) 0%, rgba(201, 169, 110, 0.02) 100%);
            border: 1px solid rgba(201, 169, 110, 0.2);
            border-radius: 0.75rem;
            padding: 1.5rem;
        }

        .calendar-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .calendar-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--dn-gold);
        }

        .calendar-nav {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .btn-nav {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border: 1px solid rgba(201, 169, 110, 0.3);
            background: rgba(201, 169, 110, 0.08);
            color: var(--dn-gold);
            border-radius: 0.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .btn-nav:hover {
            background: rgba(201, 169, 110, 0.15);
            border-color: var(--dn-gold);
        }

        .btn-today {
            padding: 0.5rem 1rem;
            background: linear-gradient(135deg, #c9a96e 0%, #9f8850 100%);
            color: white;
            border: none;
            border-radius: 0.5rem;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            font-size: 0.85rem;
        }

        .btn-today:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(201, 169, 110, 0.3);
        }

        .view-toggle {
            display: flex;
            gap: 0.5rem;
            border: 1px solid rgba(201, 169, 110, 0.3);
            border-radius: 0.5rem;
            padding: 0.25rem;
            background: rgba(201, 169, 110, 0.05);
        }

        .toggle-btn {
            padding: 0.4rem 0.8rem;
            border: none;
            background: transparent;
            color: var(--dn-text-muted);
            cursor: pointer;
            border-radius: 0.4rem;
            font-size: 0.85rem;
            transition: all 0.3s ease;
        }

        .toggle-btn.active {
            background: var(--dn-gold);
            color: var(--dn-dark);
            font-weight: 600;
        }

        /* Summary Stats */
        .summary-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-box {
            background: rgba(201, 169, 110, 0.05);
            border: 1px solid rgba(201, 169, 110, 0.1);
            border-radius: 0.5rem;
            padding: 1rem;
            text-align: center;
        }

        .stat-label {
            font-size: 0.75rem;
            color: var(--dn-text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.5rem;
        }

        .stat-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--dn-gold);
            font-family: 'Courier New', monospace;
        }

        /* Calendar Grid */
        .calendar-grid {
            display: flex;
            gap: 0.1rem;
            margin-bottom: 2rem;
            overflow-x: auto;
            padding-bottom: 1rem;
            scroll-behavior: smooth;
        }

        .calendar-grid::-webkit-scrollbar {
            height: 8px;
        }

        .calendar-grid::-webkit-scrollbar-track {
            background: rgba(201, 169, 110, 0.05);
            border-radius: 4px;
        }

        .calendar-grid::-webkit-scrollbar-thumb {
            background: rgba(201, 169, 110, 0.3);
            border-radius: 4px;
        }

        .calendar-grid::-webkit-scrollbar-thumb:hover {
            background: var(--dn-gold);
        }

        .calendar-day-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.10rem;
            flex-shrink: 0;
            min-width: 50px;
        }

        .day-number {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--dn-text);
            margin-bottom: 0.25rem;
        }

        .day-name {
            font-size: 0.7rem;
            color: var(--dn-text-muted);
            text-transform: capitalize;
            margin-bottom: 0.5rem;
        }

        .calendar-day {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: rgba(201, 169, 110, 0.08);
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--dn-text);
            position: relative;
            border: 2px solid transparent;
        }

        .calendar-day:hover {
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(201, 169, 110, 0.2);
        }

        .calendar-day.other-month {
            opacity: 0.3;
            cursor: default;
        }

        .calendar-day.other-month:hover {
            transform: none;
        }

        .calendar-day.status-present {
            background: rgba(16, 185, 129, 0.15);
            color: #10b981;
            border-color: #10b981;
        }

        .calendar-day.status-absent {
            background: rgba(239, 68, 68, 0.15);
            color: #ef4444;
            border-color: #ef4444;
        }

        .calendar-day.status-late {
            background: rgba(245, 158, 11, 0.15);
            color: #f59e0b;
            border-color: #f59e0b;
        }

        .calendar-day.status-on_leave {
            background: rgba(59, 130, 246, 0.15);
            color: #3b82f6;
            border-color: #3b82f6;
        }

        .calendar-day.status-half_day {
            background: rgba(139, 92, 246, 0.15);
            color: #8b5cf6;
            border-color: #8b5cf6;
        }

        .calendar-day.selected {
            box-shadow: 0 0 0 3px var(--dn-gold);
        }

        
        .day-details-panel {
            background: rgba(201, 169, 110, 0.05);
            border: 1px solid rgba(201, 169, 110, 0.15);
            border-radius: 0.5rem;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .detail-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(201, 169, 110, 0.1);
        }

        .detail-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--dn-gold);
        }

        .close-btn {
            background: transparent;
            border: none;
            color: var(--dn-text-muted);
            cursor: pointer;
            font-size: 1.5rem;
            transition: color 0.3s ease;
        }

        .close-btn:hover {
            color: var(--dn-gold);
        }

        .detail-row {
            display: grid;
            grid-template-columns: 150px 1fr;
            gap: 1rem;
            padding: 0.75rem 0;
            border-bottom: 1px solid rgba(201, 169, 110, 0.08);
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-weight: 600;
            color: var(--dn-text-muted);
            font-size: 0.85rem;
        }

        .detail-value {
            color: var(--dn-text);
            font-family: 'Courier New', monospace;
        }

        /* Table View */
        .attendance-table {
            width: 100%;
            border-collapse: collapse;
        }

        .attendance-table thead {
            background: rgba(201, 169, 110, 0.08);
            border-bottom: 2px solid rgba(201, 169, 110, 0.2);
        }

        .attendance-table th {
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: var(--dn-gold);
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .attendance-table td {
            padding: 0.75rem 1rem;
            border-bottom: 1px solid rgba(201, 169, 110, 0.1);
            color: var(--dn-text);
            font-size: 0.9rem;
        }

        .attendance-table tbody tr:hover {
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

        .status-badge.on_leave {
            background: rgba(59, 130, 246, 0.15);
            color: #3b82f6;
        }

        .status-badge.half_day {
            background: rgba(139, 92, 246, 0.15);
            color: #8b5cf6;
        }

        .loading-spinner {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem;
        }

        .spinner {
            border: 3px solid rgba(201, 169, 110, 0.2);
            border-top-color: var(--dn-gold);
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 0.8s linear infinite;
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

        @media (max-width: 768px) {
            .calendar-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .summary-stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .calendar-grid {
                gap: 0.3rem;
            }

            .calendar-day {
                font-size: 0.75rem;
            }

            .detail-row {
                grid-template-columns: 1fr;
                gap: 0.5rem;
            }

            .attendance-table {
                font-size: 0.85rem;
            }

            .attendance-table th,
            .attendance-table td {
                padding: 0.5rem;
            }
        }
    </style>

    {{-- Loading State --}}
    @if($loading)
        <div class="loading-spinner">
            <div class="spinner"></div>
        </div>
    @else
        {{-- Error Alert --}}
        @if($error)
            <div class="error-alert">
                <i class="fas fa-exclamation-circle me-2"></i>{{ $error }}
            </div>
        @endif

        {{-- Header --}}
        <div class="calendar-header">
            <div class="calendar-title">
                <i class="fas fa-calendar-alt me-2"></i>
                {{ Carbon\Carbon::createFromDate($currentYear, $currentMonth, 1)->format('F Y') }}
            </div>
            <div class="calendar-nav">
                <button wire:click="previousMonth" class="btn-nav" title="Previous Month">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button wire:click="goToToday" class="btn-today">
                    <i class="fas fa-calendar-check me-1"></i>Today
                </button>
                <button wire:click="nextMonth" class="btn-nav" title="Next Month">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
            <div class="view-toggle">
                <button wire:click="toggleViewMode" class="toggle-btn {{ $viewMode === 'calendar' ? 'active' : '' }}">
                    <i class="fas fa-calendar"></i>
                </button>
                <button wire:click="toggleViewMode" class="toggle-btn {{ $viewMode === 'table' ? 'active' : '' }}">
                    <i class="fas fa-table"></i>
                </button>
            </div>
        </div>

        {{-- Summary Stats --}}
        @if(!empty($summary))
            <div class="summary-stats">
                <div class="stat-box">
                    <div class="stat-label">Present</div>
                    <div class="stat-value" style="color: #10b981;">{{ $summary['presentDays'] ?? 0 }}</div>
                </div>
                <div class="stat-box">
                    <div class="stat-label">Absent</div>
                    <div class="stat-value" style="color: #ef4444;">{{ $summary['absentDays'] ?? 0 }}</div>
                </div>
                <div class="stat-box">
                    <div class="stat-label">Late</div>
                    <div class="stat-value" style="color: #f59e0b;">{{ $summary['lateDays'] ?? 0 }}</div>
                </div>
                <div class="stat-box">
                    <div class="stat-label">Leaves</div>
                    <div class="stat-value" style="color: #3b82f6;">{{ $summary['leaveDays'] ?? 0 }}</div>
                </div>
                <div class="stat-box">
                    <div class="stat-label">Total Hours</div>
                    <div class="stat-value">{{ number_format($summary['totalHours'] ?? 0, 2) }}h</div>
                </div>
                <div class="stat-box">
                    <div class="stat-label">Avg Hours/Day</div>
                    <div class="stat-value">{{ number_format($summary['averageHours'] ?? 0, 2) }}h</div>
                </div>
            </div>
        @endif

        {{-- Day Details Panel --}}
        @if($dayDetails)
            <div class="day-details-panel">
                <div class="detail-header">
                    <div class="detail-title">
                        {{ $dayDetails['day'] ?? '' }} - {{ $dayDetails['date'] ?? '' }}
                    </div>
                    <button wire:click="$set('dayDetails', null)" class="close-btn" title="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <div class="detail-row">
                    <div class="detail-label">Status</div>
                    <div>
                        <span class="status-badge {{ strtolower($dayDetails['status'] ?? 'absent') }}">
                            {{ $dayDetails['statusLabel'] ?? 'N/A' }}
                        </span>
                    </div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Clock In</div>
                    <div class="detail-value">{{ $dayDetails['clockIn'] ?? '-' }}</div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Clock Out</div>
                    <div class="detail-value">{{ $dayDetails['clockOut'] ?? '-' }}</div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Total Hours</div>
                    <div class="detail-value">{{ number_format($dayDetails['totalHours'] ?? 0, 2) }}h</div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Break Duration</div>
                    <div class="detail-value">{{ number_format($dayDetails['breakDuration'] ?? 0, 2) }}h</div>
                </div>

                @if(!empty($dayDetails['breaks']))
                    <div class="detail-row" style="border: none; padding-top: 1rem;">
                        <div class="detail-label">Breaks</div>
                        <div>
                            @foreach($dayDetails['breaks'] as $break)
                                <div class="detail-value" style="margin-bottom: 0.5rem;">
                                    <i class="fas fa-pause-circle me-1"></i>
                                    {{ $break['duration'] }}
                                    @if($break['reason'])
                                        <span style="color: var(--dn-text-muted); font-size: 0.85rem;">({{ $break['reason'] }})</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @endif

        {{-- Calendar View --}}
        @if($viewMode === 'calendar')
            <div class="calendar-grid">
                {{-- Calendar days --}}
                @foreach($calendarData as $day)
                    <div class="calendar-day-wrapper">
                        <div class="day-number">{{ $day['dayOfMonth'] }}</div>
                        <div class="day-name">{{ substr($day['day'], 0, 3) }}</div>
                        <div class="calendar-day status-{{ $day['status'] }} {{ $day['date'] === $selectedDate ? 'selected' : '' }}"
                             wire:click="@if($canEdit) editDate('{{ $day['date'] }}') @else selectDate('{{ $day['date'] }}') @endif"
                             title="{{ $day['statusLabel'] ?? 'N/A' }} - {{ $day['date'] }}">
                            @php
                                $statusLetter = match($day['status']) {
                                    'present' => 'P',
                                    'late' => 'L',
                                    'on_leave' => 'V',
                                    'half_day' => 'H',
                                    default => 'A',
                                };
                            @endphp
                            {{ $statusLetter }}
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            {{-- Table View --}}
            <div style="overflow-x: auto;">
                <table class="attendance-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Day</th>
                            <th>Clock In</th>
                            <th>Clock Out</th>
                            <th>Total Hours</th>
                            <th>Break Time</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($calendarData as $day)
                            @if($day['hasRecord'])
                                <tr wire:click="selectDate('{{ $day['date'] }}')" style="cursor: pointer;">
                                    <td>{{ $day['date'] }}</td>
                                    <td>{{ $day['day'] }}</td>
                                    <td><code>{{ $day['clockIn'] ?? '-' }}</code></td>
                                    <td><code>{{ $day['clockOut'] ?? '-' }}</code></td>
                                    <td><code>{{ number_format($day['totalHours'], 2) }}h</code></td>
                                    <td><code>{{ $day['breakDuration'] ?? 0 }}h</code></td>
                                    <td>
                                        <span class="status-badge {{ strtolower($day['status']) }}">
                                            {{ $day['statusLabel'] }}
                                        </span>
                                    </td>
                                </tr>
                            @endif
                        @empty
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 2rem; color: var(--dn-text-muted);">
                                    No attendance records found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif
    @endif

    {{-- Edit Modal (Only for Admin/Super Admin) --}}
    @if($canEdit && $editingDate)
        <div style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 1050;">
            <div style="background: var(--dn-card-bg); border: 1px solid var(--dn-border); border-radius: 0.75rem; width: 90%; max-width: 500px; max-height: 90vh; overflow-y: auto;">
                <div style="padding: 1.5rem; border-bottom: 1px solid var(--dn-border); display: flex; align-items: center; justify-content: space-between;">
                    <h5 style="margin: 0; color: var(--dn-gold); font-weight: 700;">
                        <i class="fas fa-edit me-2"></i>Edit Attendance - {{ $editingDate }}
                    </h5>
                    <button type="button" wire:click="$set('editingDate', null)" style="background: none; border: none; font-size: 1.5rem; color: var(--dn-text-muted); cursor: pointer;">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <form wire:submit.prevent="saveAttendance" style="padding: 1.5rem;">
                    <div style="margin-bottom: 1.5rem;">
                        <label style="color: var(--dn-text); font-weight: 600; margin-bottom: 0.5rem; display: block;">Status</label>
                        <select wire:model="editStatus" style="width: 100%; padding: 0.6rem; background: rgba(201, 169, 110, 0.05); border: 1px solid rgba(201, 169, 110, 0.2); border-radius: 0.5rem; color: var(--dn-text);">
                            <option value="present">Present</option>
                            <option value="absent">Absent</option>
                            <option value="late">Late</option>
                            <option value="on_leave">On Leave</option>
                            <option value="half_day">Half Day</option>
                        </select>
                    </div>

                    <div style="margin-bottom: 1.5rem;">
                        <label style="color: var(--dn-text); font-weight: 600; margin-bottom: 0.5rem; display: block;">Clock In</label>
                        <input type="time" wire:model="editClockIn" style="width: 100%; padding: 0.6rem; background: rgba(201, 169, 110, 0.05); border: 1px solid rgba(201, 169, 110, 0.2); border-radius: 0.5rem; color: var(--dn-text);">
                    </div>

                    <div style="margin-bottom: 1.5rem;">
                        <label style="color: var(--dn-text); font-weight: 600; margin-bottom: 0.5rem; display: block;">Clock Out</label>
                        <input type="time" wire:model="editClockOut" style="width: 100%; padding: 0.6rem; background: rgba(201, 169, 110, 0.05); border: 1px solid rgba(201, 169, 110, 0.2); border-radius: 0.5rem; color: var(--dn-text);">
                    </div>

                    <div style="margin-bottom: 1.5rem;">
                        <label style="color: var(--dn-text); font-weight: 600; margin-bottom: 0.5rem; display: block;">Notes</label>
                        <textarea wire:model="editNotes" style="width: 100%; padding: 0.6rem; background: rgba(201, 169, 110, 0.05); border: 1px solid rgba(201, 169, 110, 0.2); border-radius: 0.5rem; color: var(--dn-text); font-family: inherit;" rows="3"></textarea>
                    </div>

                    <div style="display: flex; gap: 1rem; justify-content: flex-end; padding-top: 1rem; border-top: 1px solid var(--dn-border);">
                        <button type="button" wire:click="$set('editingDate', null)" style="padding: 0.6rem 1.2rem; background: rgba(201, 169, 110, 0.1); border: 1px solid rgba(201, 169, 110, 0.2); border-radius: 0.5rem; color: var(--dn-text); cursor: pointer; font-weight: 600;">
                            Cancel
                        </button>
                        <button type="submit" style="padding: 0.6rem 1.2rem; background: linear-gradient(135deg, #c9a96e 0%, #9f8850 100%); border: none; border-radius: 0.5rem; color: white; cursor: pointer; font-weight: 600;">
                            <i class="fas fa-save me-1"></i>Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
