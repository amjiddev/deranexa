<div class="request-correction-wrapper">
    <!-- Info message when no modal is shown -->
    @if(!$showModal)
        <div class="alert alert-info border-0 text-center" style="background-color: rgba(13, 110, 253, 0.1);">
            <i class="fas fa-info-circle me-2"></i>
            <small><strong>Tip:</strong> Click on a date in the calendar to request a correction</small>
        </div>
    @endif

    <!-- Correction Request Modal -->
    @if($showModal && $selectedAttendance)
        <div class="modal fade show d-block" style="background-color: rgba(0,0,0,0.5);" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content card-dn">
                    <div class="modal-header border-bottom-modal">
                        <h5 class="modal-title">
                            <i class="fas fa-edit me-2"></i>Request Attendance Correction
                        </h5>
                        <button 
                            type="button" 
                            wire:click="closeModal()" 
                            class="btn-close"
                        ></button>
                    </div>

                    <div class="modal-body">
                        <!-- Current Record Display -->
                        <div class="section-box mb-3">
                            <h6 class="section-label">
                                <i class="fas fa-calendar me-2"></i>Current Record
                            </h6>
                            <div class="current-record">
                                <div class="record-date">
                                    <strong>{{ \Carbon\Carbon::parse($selectedDate)->format('l, F d, Y') }}</strong>
                                </div>
                                <div class="record-times">
                                    <div class="time-item">
                                        <span class="time-label">Clock In:</span>
                                        <span class="time-value">
                                            {{ $selectedAttendance->clock_in?->format('h:i A') ?? 'Not Recorded' }}
                                        </span>
                                    </div>
                                    <div class="time-item">
                                        <span class="time-label">Clock Out:</span>
                                        <span class="time-value">
                                            {{ $selectedAttendance->clock_out?->format('h:i A') ?? 'Not Recorded' }}
                                        </span>
                                    </div>
                                    @if($selectedAttendance->total_hours)
                                        <div class="time-item">
                                            <span class="time-label">Total Hours:</span>
                                            <span class="time-value">
                                                {{ number_format($selectedAttendance->total_hours, 2) }} hrs
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <hr class="border-modal">

                        <!-- Correction Form -->
                        <form wire:submit="submitRequest">
                            <!-- Request Type -->
                            <div class="mb-3">
                                <label for="requestType" class="form-label">
                                    <i class="fas fa-tasks me-1"></i>What would you like to correct?
                                </label>
                                <select 
                                    id="requestType"
                                    wire:model="requestType" 
                                    class="form-select form-select-sm"
                                >
                                    <option value="clock_in">Clock In Time</option>
                                    <option value="clock_out">Clock Out Time</option>
                                    <option value="both">Both Clock In and Out</option>
                                </select>
                            </div>

                            <!-- Clock In Field -->
                            @if($requestType === 'clock_in' || $requestType === 'both')
                                <div class="mb-3">
                                    <label for="requestedClockIn" class="form-label">
                                        <i class="fas fa-sign-in-alt me-1"></i>Correct Clock In Time
                                    </label>
                                    <div class="input-group input-group-sm">
                                        <input 
                                            id="requestedClockIn"
                                            type="time" 
                                            wire:model="requestedClockIn" 
                                            class="form-control"
                                            required
                                        >
                                        <span class="input-group-text">
                                            <small class="text-muted">Was: {{ $selectedAttendance->clock_in?->format('H:i') ?? 'Not set' }}</small>
                                        </span>
                                    </div>
                                    @error('requestedClockIn')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            @endif

                            <!-- Clock Out Field -->
                            @if($requestType === 'clock_out' || $requestType === 'both')
                                <div class="mb-3">
                                    <label for="requestedClockOut" class="form-label">
                                        <i class="fas fa-sign-out-alt me-1"></i>Correct Clock Out Time
                                    </label>
                                    <div class="input-group input-group-sm">
                                        <input 
                                            id="requestedClockOut"
                                            type="time" 
                                            wire:model="requestedClockOut" 
                                            class="form-control"
                                            required
                                        >
                                        <span class="input-group-text">
                                            <small class="text-muted">Was: {{ $selectedAttendance->clock_out?->format('H:i') ?? 'Not set' }}</small>
                                        </span>
                                    </div>
                                    @error('requestedClockOut')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            @endif

                            <!-- Reason -->
                            <div class="mb-3">
                                <label for="reason" class="form-label">
                                    <i class="fas fa-comment me-1"></i>Reason for Correction
                                    <span class="text-danger">*</span>
                                </label>
                                <textarea 
                                    id="reason"
                                    wire:model="reason" 
                                    class="form-control form-control-sm"
                                    rows="3"
                                    placeholder="Please explain why you need this correction (e.g., System error, Forgot to clock in/out, Network issue, etc.)"
                                    minlength="10"
                                    maxlength="500"
                                    required
                                ></textarea>
                                <div class="form-text">
                                    <small>
                                        <span class="char-count">{{ strlen($reason) }}</span>/500 characters
                                    </small>
                                </div>
                                @error('reason')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Info Alert -->
                            <div class="alert alert-info border-0 small" style="background-color: rgba(13, 110, 253, 0.1);">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Note:</strong> Your request will be reviewed by your manager or admin. They will approve or reject based on the information provided.
                            </div>

                            <!-- Form Actions -->
                            <div class="modal-footer border-top-modal pt-3">
                                <button 
                                    type="button" 
                                    wire:click="closeModal()" 
                                    class="btn btn-secondary btn-sm"
                                >
                                    Cancel
                                </button>
                                <button 
                                    type="submit" 
                                    wire:loading.attr="disabled"
                                    class="btn btn-primary btn-sm"
                                >
                                    <span wire:loading.remove>
                                        <i class="fas fa-paper-plane me-1"></i>Submit Request
                                    </span>
                                    <span wire:loading>
                                        <i class="fas fa-spinner fa-spin me-1"></i>Submitting...
                                    </span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <style>
        .request-correction-wrapper {
            margin: 1rem 0;
        }

        .section-box {
            background-color: var(--bg-secondary, #f8f9fa);
            padding: 1rem;
            border-radius: 0.5rem;
            border-left: 4px solid var(--primary-color, #007bff);
        }

        .section-label {
            margin-bottom: 0.75rem;
            color: var(--text-dark, #212529);
            font-weight: 600;
        }

        .current-record {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .record-date {
            font-size: 1rem;
            color: var(--text-dark, #212529);
        }

        .record-times {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .time-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.5rem;
            background-color: var(--bg-tertiary, #ffffff);
            border-radius: 0.25rem;
            font-size: 0.9rem;
        }

        .time-label {
            color: var(--text-muted, #6c757d);
            font-weight: 500;
        }

        .time-value {
            color: var(--text-dark, #212529);
            font-weight: 600;
        }

        .border-bottom-modal {
            border-bottom: 1px solid var(--border-color, #dee2e6) !important;
        }

        .border-top-modal {
            border-top: 1px solid var(--border-color, #dee2e6) !important;
        }

        .border-modal {
            border-color: var(--border-color, #dee2e6) !important;
        }

        .form-text {
            display: flex;
            justify-content: space-between;
            margin-top: 0.25rem;
        }

        .char-count {
            font-weight: 600;
            color: var(--primary-color, #007bff);
        }

        @media (max-width: 768px) {
            .record-times {
                grid-template-columns: 1fr;
            }

            .modal-dialog {
                margin: 0.5rem;
            }
        }
    </style>

    @push('scripts')
        <script>
            document.addEventListener('livewire:navigated', () => {
                // Update character count
                const reasonField = document.getElementById('reason');
                if (reasonField) {
                    reasonField.addEventListener('input', function() {
                        const count = this.value.length;
                        const countEl = document.querySelector('.char-count');
                        if (countEl) {
                            countEl.textContent = count;
                        }
                    });
                }
            });
        </script>
    @endpush
</div>
