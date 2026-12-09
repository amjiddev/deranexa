<div class="attendance-settings-container">
    <!-- Tabs Navigation -->
    <ul class="nav nav-tabs nav-tabs-dn mb-3" role="tablist">
        <li class="nav-item" role="presentation">
            <button 
                class="nav-link {{ $activeTab === 'workhours' ? 'active' : '' }}"
                wire:click="setTab('workhours')"
                type="button"
            >
                <i class="fas fa-clock me-2"></i>Work Hours
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button 
                class="nav-link {{ $activeTab === 'thresholds' ? 'active' : '' }}"
                wire:click="setTab('thresholds')"
                type="button"
            >
                <i class="fas fa-bar-chart me-2"></i>Thresholds
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button 
                class="nav-link {{ $activeTab === 'autoclock' ? 'active' : '' }}"
                wire:click="setTab('autoclock')"
                type="button"
            >
                <i class="fas fa-cogs me-2"></i>Auto Clockout
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button 
                class="nav-link {{ $activeTab === 'tracking' ? 'active' : '' }}"
                wire:click="setTab('tracking')"
                type="button"
            >
                <i class="fas fa-map-marker-alt me-2"></i>Location Tracking
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button 
                class="nav-link {{ $activeTab === 'weekends' ? 'active' : '' }}"
                wire:click="setTab('weekends')"
                type="button"
            >
                <i class="fas fa-calendar me-2"></i>Weekends
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button 
                class="nav-link {{ $activeTab === 'holidays' ? 'active' : '' }}"
                wire:click="setTab('holidays')"
                type="button"
            >
                <i class="fas fa-sun me-2"></i>Holidays
            </button>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content">
        <!-- Work Hours Tab -->
        @if($activeTab === 'workhours')
            <div class="settings-section card-dn">
                <h5 class="section-title mb-3">
                    <i class="fas fa-clock me-2"></i>Work Hours Configuration
                </h5>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="startTime" class="form-label">Standard Start Time</label>
                        <input 
                            type="time" 
                            id="startTime"
                            wire:model="startTime" 
                            class="form-control"
                        >
                        <small class="form-text text-muted">Default: 9:00 AM</small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="endTime" class="form-label">Standard End Time</label>
                        <input 
                            type="time" 
                            id="endTime"
                            wire:model="endTime" 
                            class="form-control"
                        >
                        <small class="form-text text-muted">Default: 6:00 PM</small>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="gracePeriod" class="form-label">Grace Period (minutes)</label>
                        <input 
                            type="number" 
                            id="gracePeriod"
                            wire:model="gracePeriod" 
                            class="form-control"
                            min="0"
                            max="60"
                        >
                        <small class="form-text text-muted">Late arrival threshold: Default 15 minutes</small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="breakDuration" class="form-label">Break Duration (minutes)</label>
                        <input 
                            type="number" 
                            id="breakDuration"
                            wire:model="breakDuration" 
                            class="form-control"
                            min="15"
                            max="180"
                        >
                        <small class="form-text text-muted">Default: 60 minutes</small>
                    </div>
                </div>

                <div class="alert alert-info border-0" style="background-color: rgba(13, 110, 253, 0.1);">
                    <i class="fas fa-info-circle me-2"></i>
                    <small>These settings apply to all employees in the system</small>
                </div>
            </div>
        @endif

        <!-- Thresholds Tab -->
        @if($activeTab === 'thresholds')
            <div class="settings-section card-dn">
                <h5 class="section-title mb-3">
                    <i class="fas fa-bar-chart me-2"></i>Work Hour Thresholds
                </h5>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="overtimeThreshold" class="form-label">Overtime Threshold (hours)</label>
                        <input 
                            type="number" 
                            id="overtimeThreshold"
                            wire:model="overtimeThreshold" 
                            class="form-control"
                            min="0"
                            max="16"
                            step="0.5"
                        >
                        <small class="form-text text-muted">Hours worked before overtime kicks in: Default 8 hours</small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="minWorkHours" class="form-label">Minimum Work Hours (per day)</label>
                        <input 
                            type="number" 
                            id="minWorkHours"
                            wire:model="minWorkHours" 
                            class="form-control"
                            min="0"
                            max="12"
                            step="0.5"
                        >
                        <small class="form-text text-muted">Minimum required: Default 4 hours</small>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="maxWorkHours" class="form-label">Maximum Work Hours (per day)</label>
                        <input 
                            type="number" 
                            id="maxWorkHours"
                            wire:model="maxWorkHours" 
                            class="form-control"
                            min="4"
                            max="24"
                            step="0.5"
                        >
                        <small class="form-text text-muted">Limit to prevent overwork: Default 12 hours</small>
                    </div>
                </div>

                <div class="alert alert-warning border-0" style="background-color: rgba(255, 193, 7, 0.1);">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <small>Alerts will be triggered when these thresholds are exceeded</small>
                </div>
            </div>
        @endif

        <!-- Auto-Clockout Tab -->
        @if($activeTab === 'autoclock')
            <div class="settings-section card-dn">
                <h5 class="section-title mb-3">
                    <i class="fas fa-cogs me-2"></i>Automatic Clockout Settings
                </h5>

                <div class="form-check form-switch mb-3">
                    <input 
                        class="form-check-input" 
                        type="checkbox" 
                        id="autoClockoutEnabled"
                        wire:model="autoClockoutEnabled"
                    >
                    <label class="form-check-label" for="autoClockoutEnabled">
                        <strong>Enable Automatic Clockout</strong>
                    </label>
                    <small class="d-block text-muted mt-1">Automatically clock out employees who forget</small>
                </div>

                @if($autoClockoutEnabled)
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="autoClockoutTime" class="form-label">Auto Clockout Time</label>
                            <input 
                                type="time" 
                                id="autoClockoutTime"
                                wire:model="autoClockoutTime" 
                                class="form-control"
                            >
                            <small class="form-text text-muted">Time to automatically clock out: Default 6:00 PM</small>
                        </div>
                    </div>

                    <div class="form-check form-switch mb-3">
                        <input 
                            class="form-check-input" 
                            type="checkbox" 
                            id="autoClockoutReminderEnabled"
                            wire:model="autoClockoutReminderEnabled"
                        >
                        <label class="form-check-label" for="autoClockoutReminderEnabled">
                            <strong>Send Reminder Before Auto-Clockout</strong>
                        </label>
                    </div>

                    @if($autoClockoutReminderEnabled)
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="autoClockoutReminderMinutes" class="form-label">Reminder Time (minutes before)</label>
                                <input 
                                    type="number" 
                                    id="autoClockoutReminderMinutes"
                                    wire:model="autoClockoutReminderMinutes" 
                                    class="form-control"
                                    min="5"
                                    max="120"
                                >
                                <small class="form-text text-muted">Default: 30 minutes</small>
                            </div>
                        </div>
                    @endif

                    <div class="alert alert-info border-0" style="background-color: rgba(13, 110, 253, 0.1);">
                        <i class="fas fa-info-circle me-2"></i>
                        <small>Auto-clockout will occur at {{ $autoClockoutTime }} if employee hasn't clocked out</small>
                    </div>
                @endif
            </div>
        @endif

        <!-- Location Tracking Tab -->
        @if($activeTab === 'tracking')
            <div class="settings-section card-dn">
                <h5 class="section-title mb-3">
                    <i class="fas fa-map-marker-alt me-2"></i>Location Tracking Settings
                </h5>

                <div class="form-check form-switch mb-3">
                    <input 
                        class="form-check-input" 
                        type="checkbox" 
                        id="gpsTrackingEnabled"
                        wire:model="gpsTrackingEnabled"
                    >
                    <label class="form-check-label" for="gpsTrackingEnabled">
                        <strong>Enable GPS Tracking</strong>
                    </label>
                    <small class="d-block text-muted mt-1">Requires employee device GPS permission</small>
                </div>

                @if($gpsTrackingEnabled)
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="geofenceRadius" class="form-label">Office Geofence Radius (meters)</label>
                            <input 
                                type="number" 
                                id="geofenceRadius"
                                wire:model="geofenceRadius" 
                                class="form-control"
                                min="50"
                                max="1000"
                            >
                            <small class="form-text text-muted">Employees within this radius are considered at office. Default: 100m</small>
                        </div>
                    </div>
                @endif

                <div class="form-check form-switch mb-3">
                    <input 
                        class="form-check-input" 
                        type="checkbox" 
                        id="ipTrackingEnabled"
                        wire:model="ipTrackingEnabled"
                    >
                    <label class="form-check-label" for="ipTrackingEnabled">
                        <strong>Enable IP-based Location Tracking</strong>
                    </label>
                    <small class="d-block text-muted mt-1">Track employee clock in/out location via IP address</small>
                </div>

                <div class="alert alert-warning border-0" style="background-color: rgba(255, 193, 7, 0.1);">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <small><strong>Privacy Notice:</strong> Location tracking may require employee consent and should comply with local regulations</small>
                </div>
            </div>
        @endif

        <!-- Weekends Tab -->
        @if($activeTab === 'weekends')
            <div class="settings-section card-dn">
                <h5 class="section-title mb-3">
                    <i class="fas fa-calendar me-2"></i>Weekend Configuration
                </h5>

                <p class="text-muted">Select which days are weekends/non-working days:</p>

                <div class="weekend-selector">
                    @foreach($availableWeekends as $dayNum => $dayName)
                        <div class="form-check form-check-inline">
                            <input 
                                class="form-check-input" 
                                type="checkbox" 
                                id="weekend{{ $dayNum }}"
                                wire:model="weekends"
                                value="{{ $dayNum }}"
                            >
                            <label class="form-check-label" for="weekend{{ $dayNum }}">
                                {{ $dayName }}
                            </label>
                        </div>
                    @endforeach
                </div>

                <div class="mt-3 alert alert-info border-0" style="background-color: rgba(13, 110, 253, 0.1);">
                    <i class="fas fa-info-circle me-2"></i>
                    <small><strong>Selected Weekends:</strong> {{ implode(', ', array_intersect_key($availableWeekends, array_flip($weekends))) }}</small>
                </div>
            </div>
        @endif

        <!-- Holidays Tab -->
        @if($activeTab === 'holidays')
            <div class="settings-section card-dn">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="section-title mb-0">
                        <i class="fas fa-sun me-2"></i>Holiday Management
                    </h5>
                    @if(!$showHolidayForm)
                        <button 
                            wire:click="openHolidayForm"
                            class="btn btn-primary btn-sm"
                        >
                            <i class="fas fa-plus me-1"></i>Add Holiday
                        </button>
                    @endif
                </div>

                <!-- Add Holiday Form -->
                @if($showHolidayForm)
                    <div class="card border-0 bg-secondary p-3 mb-3">
                        <form wire:submit="addHoliday">
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <label for="holidayDate" class="form-label form-label-sm">Date</label>
                                    <input 
                                        type="date" 
                                        id="holidayDate"
                                        wire:model="holidayDate" 
                                        class="form-control form-control-sm"
                                        required
                                    >
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label for="holidayName" class="form-label form-label-sm">Holiday Name</label>
                                    <input 
                                        type="text" 
                                        id="holidayName"
                                        wire:model="holidayName" 
                                        class="form-control form-control-sm"
                                        placeholder="e.g., New Year's Day"
                                        required
                                    >
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <label for="holidayType" class="form-label form-label-sm">Type</label>
                                    <select 
                                        id="holidayType"
                                        wire:model="holidayType" 
                                        class="form-select form-select-sm"
                                    >
                                        @foreach($holidayTypes as $key => $label)
                                            <option value="{{ $key }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label for="holidayDescription" class="form-label form-label-sm">Description (Optional)</label>
                                    <input 
                                        type="text" 
                                        id="holidayDescription"
                                        wire:model="holidayDescription" 
                                        class="form-control form-control-sm"
                                        placeholder="Description"
                                    >
                                </div>
                            </div>

                            <div class="mt-2">
                                <button type="submit" class="btn btn-success btn-sm me-2">
                                    <i class="fas fa-save me-1"></i>Add Holiday
                                </button>
                                <button 
                                    type="button" 
                                    wire:click="closeHolidayForm" 
                                    class="btn btn-secondary btn-sm"
                                >
                                    Cancel
                                </button>
                            </div>
                        </form>
                    </div>
                @endif

                <!-- Holidays List -->
                @if(count($holidays) > 0)
                    <div class="holidays-list">
                        @foreach($holidays as $holiday)
                            <div class="holiday-item card mb-2 border-0">
                                <div class="card-body p-2">
                                    <div class="row align-items-center">
                                        <div class="col-md-8">
                                            <div class="d-flex align-items-center">
                                                <strong class="me-2">{{ $holiday['name'] }}</strong>
                                                <span class="badge bg-{{ $holiday['type'] === 'national' ? 'danger' : ($holiday['type'] === 'company' ? 'primary' : 'warning') }} me-2">
                                                    {{ ucfirst($holiday['type']) }}
                                                </span>
                                                <small class="text-muted">{{ $holiday['displayDate'] }}</small>
                                            </div>
                                            @if($holiday['description'])
                                                <small class="text-muted d-block mt-1">{{ $holiday['description'] }}</small>
                                            @endif
                                        </div>
                                        <div class="col-md-4 text-end">
                                            <button 
                                                wire:click="deleteHoliday({{ $holiday['id'] }})"
                                                onclick="return confirm('Are you sure?')"
                                                class="btn btn-danger btn-sm"
                                            >
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4 text-muted">
                        <i class="fas fa-calendar" style="font-size: 2rem;"></i>
                        <p class="mt-2">No holidays configured yet</p>
                    </div>
                @endif
            </div>
        @endif
    </div>

    <!-- Save Settings Button (visible on all tabs except holidays) -->
    @if($activeTab !== 'holidays')
        <div class="mt-4 d-flex justify-content-end gap-2">
            <button 
                wire:click="loadSettings"
                class="btn btn-secondary btn-sm"
            >
                <i class="fas fa-undo me-1"></i>Reset
            </button>
            <button 
                wire:click="saveSettings"
                wire:loading.attr="disabled"
                class="btn btn-primary btn-sm"
            >
                <span wire:loading.remove>
                    <i class="fas fa-save me-1"></i>Save Settings
                </span>
                <span wire:loading>
                    <i class="fas fa-spinner fa-spin me-1"></i>Saving...
                </span>
            </button>
        </div>
    @endif

    <style>
        .attendance-settings-container {
            padding: 1rem 0;
        }

        .nav-tabs-dn {
            border-bottom: 2px solid var(--border-color, #dee2e6);
        }

        .nav-tabs-dn .nav-link {
            color: var(--text-muted, #6c757d);
            border: none;
            border-bottom: 3px solid transparent;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }

        .nav-tabs-dn .nav-link:hover {
            color: var(--text-dark, #212529);
            border-bottom-color: var(--primary-color, #007bff);
        }

        .nav-tabs-dn .nav-link.active {
            color: var(--primary-color, #007bff);
            border-bottom-color: var(--primary-color, #007bff);
            background-color: transparent;
        }

        .settings-section {
            padding: 1.5rem;
            border-radius: 0.5rem;
            border: 1px solid var(--border-color, #dee2e6);
        }

        .section-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--text-dark, #212529);
        }

        .weekend-selector {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 1rem;
        }

        .form-label-sm {
            font-size: 0.875rem;
            font-weight: 500;
        }

        .holiday-item {
            background-color: var(--bg-secondary, #f8f9fa);
        }

        .bg-secondary {
            background-color: var(--bg-secondary, #f8f9fa) !important;
        }

        @media (max-width: 768px) {
            .nav-tabs-dn {
                flex-wrap: wrap;
                gap: 0;
            }

            .nav-tabs-dn .nav-link {
                padding: 0.5rem 0.75rem;
                font-size: 0.875rem;
            }
        }
    </style>
</div>
