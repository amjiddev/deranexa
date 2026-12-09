<div>
    {{-- Clock In Button (replaces Refresh) --}}
    <button wire:click="openModal" class="btn btn-gold btn-sm">
        <i class="fas fa-sign-in-alt me-2"></i>
        @if($currentStatus === 'clocked_in')
            <span style="color: #ffffff; font-weight: 600;">● CLOCKED IN</span>
        @elseif($currentStatus === 'on_break')
            <span style="color: #ffffff; font-weight: 600;">● BREAK</span>
        @else
            Clock In
        @endif
    </button>

    {{-- Clock In Modal --}}
    @if($showModal)
    <div style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.7); display: flex; align-items: center; justify-content: center; z-index: 1050;">
        <div style="background: var(--dn-card-bg); border: 1px solid rgba(201, 169, 110, 0.2); border-radius: 0.75rem; width: 90%; max-width: 500px; padding: 2rem;">

            {{-- Modal Header --}}
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem;">
                <h5 style="margin: 0; color: var(--dn-gold); font-weight: 700; font-size: 1.2rem;">
                    <i class="fas fa-clock me-2"></i>Attendance
                </h5>
                <button type="button" wire:click="closeModal" style="background: none; border: none; font-size: 1.5rem; color: var(--dn-text-muted); cursor: pointer;">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            {{-- Attendance Info Grid --}}
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                {{-- Clock In --}}
                <div style="background: rgba(201, 169, 110, 0.05); border: 1px solid rgba(201, 169, 110, 0.1); border-radius: 0.5rem; padding: 1rem; text-align: center;">
                    <div style="font-size: 0.75rem; color: var(--dn-text-muted); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.5rem;">Clock In</div>
                    <div style="font-size: 1.4rem; font-weight: 700; color: var(--dn-gold); font-family: 'Courier New', monospace; margin-bottom: 0.25rem;">
                        {{ $clockInTime ?? '--:--:--' }}
                    </div>
                    <div style="font-size: 0.85rem; color: var(--dn-text-muted);">{{ now()->format('l') }}</div>
                </div>

                {{-- Clock Out --}}
                <div style="background: rgba(201, 169, 110, 0.05); border: 1px solid rgba(201, 169, 110, 0.1); border-radius: 0.5rem; padding: 1rem; text-align: center;">
                    <div style="font-size: 0.75rem; color: var(--dn-text-muted); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.5rem;">Clock Out</div>
                    <div style="font-size: 1.4rem; font-weight: 700; color: var(--dn-gold); font-family: 'Courier New', monospace; margin-bottom: 0.25rem;">
                        {{ $clockOutTime ?? '--:--:--' }}
                    </div>
                    <div style="font-size: 0.85rem; color: var(--dn-text-muted);">{{ now()->format('l') }}</div>
                </div>

                {{-- Hours Worked --}}
                <div style="background: rgba(201, 169, 110, 0.05); border: 1px solid rgba(201, 169, 110, 0.1); border-radius: 0.5rem; padding: 1rem; text-align: center;">
                    <div style="font-size: 0.75rem; color: var(--dn-text-muted); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.5rem;">Hours Worked</div>
                    <div style="font-size: 1.4rem; font-weight: 700; color: var(--dn-gold); margin-bottom: 0.25rem;">{{ number_format($hoursWorked, 2) }}h</div>
                    <div style="font-size: 0.85rem; color: var(--dn-text-muted);">Today</div>
                </div>

                {{-- Break Time --}}
                <div style="background: rgba(201, 169, 110, 0.05); border: 1px solid rgba(201, 169, 110, 0.1); border-radius: 0.5rem; padding: 1rem; text-align: center;">
                    <div style="font-size: 0.75rem; color: var(--dn-text-muted); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.5rem;">Break Time</div>
                    <div style="font-size: 1.4rem; font-weight: 700; color: var(--dn-gold); margin-bottom: 0.25rem;">{{ number_format($breakTime, 2) }}h</div>
                    <div style="font-size: 0.85rem; color: var(--dn-text-muted);">Today</div>
                </div>
            </div>

            {{-- Status Messages --}}
            @if(session()->has('success'))
                <div style="background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.3); border-radius: 0.5rem; padding: 0.75rem; color: #10b981; margin-bottom: 1rem; font-size: 0.9rem;">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                </div>
            @endif

            @if(session()->has('error'))
                <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); border-radius: 0.5rem; padding: 0.75rem; color: #ef4444; margin-bottom: 1rem; font-size: 0.9rem;">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                </div>
            @endif

            {{-- Work Location Selector (Only for Clock In) --}}
            @if($currentStatus === 'clocked_out')
                <div style="margin-bottom: 1.5rem;">
                    <label style="color: var(--dn-text); font-weight: 600; margin-bottom: 0.5rem; display: block; font-size: 0.9rem;">Work Location</label>
                    <select wire:model="workLocation" style="width: 100%; padding: 0.6rem; background: rgba(201, 169, 110, 0.05); border: 1px solid rgba(201, 169, 110, 0.2); border-radius: 0.5rem; color: var(--dn-text); font-size: 0.9rem;">
                        <option value="office">Office</option>
                        <option value="home">Work From Home</option>
                    </select>
                </div>
            @endif

            {{-- Action Buttons --}}
            <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                <button type="button" wire:click="closeModal" style="padding: 0.6rem 1.2rem; background: rgba(201, 169, 110, 0.1); border: 1px solid rgba(201, 169, 110, 0.2); border-radius: 0.5rem; color: var(--dn-text); cursor: pointer; font-weight: 600; font-size: 0.9rem;">
                    Close
                </button>

                @if($currentStatus === 'clocked_out')
                    {{-- Show Clock In Button --}}
                    <button type="button" wire:click="clockIn" style="padding: 0.6rem 1.5rem; background: linear-gradient(135deg, #10b981 0%, #059669 100%); border: none; border-radius: 0.5rem; color: white; cursor: pointer; font-weight: 600; font-size: 0.9rem;">
                        <i class="fas fa-sign-in-alt me-1"></i>Clock In
                    </button>

                @elseif($currentStatus === 'clocked_in')
                    {{-- Show Start Break and Clock Out --}}
                    <button type="button" wire:click="startBreak" style="padding: 0.6rem 1.2rem; background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border: none; border-radius: 0.5rem; color: white; cursor: pointer; font-weight: 600; font-size: 0.9rem;">
                        <i class="fas fa-pause-circle me-1"></i>Start Break
                    </button>
                    <button type="button" wire:click="clockOut" style="padding: 0.6rem 1.2rem; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border: none; border-radius: 0.5rem; color: white; cursor: pointer; font-weight: 600; font-size: 0.9rem;">
                        <i class="fas fa-sign-out-alt me-1"></i>Clock Out
                    </button>

                @elseif($currentStatus === 'on_break')
                    {{-- Show End Break and Clock Out --}}
                    <button type="button" wire:click="endBreak" style="padding: 0.6rem 1.2rem; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border: none; border-radius: 0.5rem; color: white; cursor: pointer; font-weight: 600; font-size: 0.9rem;">
                        <i class="fas fa-play-circle me-1"></i>End Break
                    </button>
                    <button type="button" wire:click="clockOut" style="padding: 0.6rem 1.2rem; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border: none; border-radius: 0.5rem; color: white; cursor: pointer; font-weight: 600; font-size: 0.9rem;">
                        <i class="fas fa-sign-out-alt me-1"></i>Clock Out
                    </button>
                @endif
            </div>
        </div>
    </div>
    @endif
</div>
