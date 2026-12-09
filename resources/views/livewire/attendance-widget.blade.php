<div class="attendance-widget">
    <style>
        .attendance-widget {
            background: linear-gradient(135deg, rgba(201, 169, 110, 0.08) 0%, rgba(201, 169, 110, 0.02) 100%);
            border: 1px solid rgba(201, 169, 110, 0.2);
            border-radius: 0.75rem;
            padding: 1.5rem;
            position: relative;
            overflow: hidden;
        }

        .attendance-widget::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #C9A96E 0%, transparent 100%);
        }

        .attendance-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
        }

        .attendance-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--dn-gold);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.4rem 0.8rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .status-badge.clocked-in {
            background: rgba(52, 211, 153, 0.15);
            color: #34d399;
            border: 1px solid rgba(52, 211, 153, 0.3);
        }

        .status-badge.on-break {
            background: rgba(245, 158, 11, 0.15);
            color: #f59e0b;
            border: 1px solid rgba(245, 158, 11, 0.3);
        }

        .status-badge.clocked-out {
            background: rgba(107, 114, 128, 0.15);
            color: #9ca3af;
            border: 1px solid rgba(107, 114, 128, 0.3);
        }

        .status-indicator {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }

        .status-indicator.active {
            background: #34d399;
            animation: pulse 2s infinite;
        }

        .status-indicator.idle {
            background: #f59e0b;
        }

        .status-indicator.inactive {
            background: #6b7280;
        }

        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.5;
            }
        }

        .attendance-info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .info-box {
            background: rgba(201, 169, 110, 0.05);
            border: 1px solid rgba(201, 169, 110, 0.1);
            border-radius: 0.5rem;
            padding: 0.75rem;
            text-align: center;
        }

        .info-label {
            font-size: 0.7rem;
            color: var(--dn-text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.3rem;
        }

        .info-value {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--dn-gold);
            font-family: 'Courier New', monospace;
        }

        .time-display {
            font-size: 0.9rem;
            color: var(--dn-text-muted);
            margin-top: 0.2rem;
        }

        .attendance-controls {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .button-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.75rem;
        }

        .btn-attendance {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.6rem 1rem;
            border: none;
            border-radius: 0.5rem;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-clock-in {
            background: linear-gradient(135deg, #34d399 0%, #10b981 100%);
            color: white;
            border: 1px solid #34d399;
        }

        .btn-clock-in:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(52, 211, 153, 0.3);
        }

        .btn-clock-out {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
            border: 1px solid #ef4444;
        }

        .btn-clock-out:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        }

        .btn-break-start {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: white;
            border: 1px solid #f59e0b;
        }

        .btn-break-start:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
        }

        .btn-break-end {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            border: 1px solid #3b82f6;
        }

        .btn-break-end:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .btn-attendance:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .break-info {
            background: rgba(245, 158, 11, 0.1);
            border-left: 3px solid #f59e0b;
            padding: 0.75rem;
            border-radius: 0.4rem;
            font-size: 0.85rem;
            color: var(--dn-text-muted);
            margin-bottom: 0.75rem;
        }

        .break-info i {
            color: #f59e0b;
            margin-right: 0.5rem;
        }

        @media (max-width: 768px) {
            .attendance-info-grid {
                grid-template-columns: 1fr;
            }

            .button-group {
                grid-template-columns: 1fr;
            }
        }
    </style>

    {{-- Header --}}
    <div class="attendance-header">
        <div class="attendance-title">
            <i class="fas fa-clock me-2"></i>Attendance
        </div>
        <div class="status-badge {{ $isClockedIn ? ($isOnBreak ? 'on-break' : 'clocked-in') : 'clocked-out' }}">
            <span class="status-indicator {{ $isClockedIn ? ($isOnBreak ? 'idle' : 'active') : 'inactive' }}"></span>
            {{ $status }}
        </div>
    </div>

    {{-- Info Grid --}}
    <div class="attendance-info-grid">
        <div class="info-box">
            <div class="info-label">Clock In</div>
            <div class="info-value">
                {{ $clockInTime ?? '--:--:--' }}
            </div>
            <div class="time-display">
                {{ $todayAttendance?->clock_in?->format('l') ?? '--' }}
            </div>
        </div>

        <div class="info-box">
            <div class="info-label">Clock Out</div>
            <div class="info-value">
                {{ $clockOutTime ?? '--:--:--' }}
            </div>
            <div class="time-display">
                {{ now()->format('l') }}
            </div>
        </div>

        <div class="info-box">
            <div class="info-label">Hours Worked</div>
            <div class="info-value">
                {{ number_format($totalHours, 2) }}h
            </div>
            <div class="time-display">Today</div>
        </div>

        <div class="info-box">
            <div class="info-label">Break Time</div>
            <div class="info-value">
                {{ number_format($breakDuration, 2) }}h
            </div>
            <div class="time-display">Today</div>
        </div>
    </div>

    {{-- Break Info --}}
    @if($isOnBreak)
    <div class="break-info">
        <i class="fas fa-hourglass-half"></i>
        Currently on break. Click "End Break" to resume work.
    </div>
    @endif

    {{-- Controls --}}
    <div class="attendance-controls">
        {{-- Clock In/Out Buttons --}}
        @if(!$isClockedIn)
        <button wire:click="clockIn" class="btn-attendance btn-clock-in" style="width: 100%;">
            <i class="fas fa-sign-in-alt"></i>Clock In
        </button>
        @else
        <div class="button-group">
            @if(!$isOnBreak)
            <button wire:click="breakStart" class="btn-attendance btn-break-start">
                <i class="fas fa-pause"></i>Start Break
            </button>
            @else
            <button wire:click="breakEnd" class="btn-attendance btn-break-end">
                <i class="fas fa-play"></i>End Break
            </button>
            @endif

            <button wire:click="clockOut" class="btn-attendance btn-clock-out">
                <i class="fas fa-sign-out-alt"></i>Clock Out
            </button>
        </div>
        @endif
    </div>

    {{-- Loading State --}}
    <div wire:loading class="text-center mt-3">
        <div class="spinner-border spinner-border-sm text-gold" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>
</div>
