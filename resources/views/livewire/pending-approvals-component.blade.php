<div class="pending-approvals-container">
    <!-- Header -->
    <div class="section-header mb-4">
        <div class="header-content">
            <h3 class="section-title"><i class="fas fa-check-circle me-2"></i>Pending Approvals</h3>
            <p class="section-subtitle">Total Pending: <span class="badge bg-warning">{{ $totalCount }}</span></p>
        </div>
    </div>

    <!-- Search & Filter -->
    <div class="filter-section mb-3">
        <div class="row g-2 align-items-center">
            <div class="col-md-6">
                <input 
                    type="text" 
                    wire:model.live="search" 
                    placeholder="Search by employee name or email..." 
                    class="form-control form-control-sm"
                >
            </div>
            <div class="col-md-6">
                <div class="btn-group btn-group-sm w-100" role="group">
                    <button 
                        wire:click="filterByStatus('pending')" 
                        class="btn {{ $status === 'pending' ? 'btn-warning' : 'btn-outline-secondary' }} flex-grow-1"
                    >
                        <i class="fas fa-hourglass-half me-1"></i>Pending
                    </button>
                    <button 
                        wire:click="filterByStatus('approved')" 
                        class="btn {{ $status === 'approved' ? 'btn-success' : 'btn-outline-secondary' }} flex-grow-1"
                    >
                        <i class="fas fa-check me-1"></i>Approved
                    </button>
                    <button 
                        wire:click="filterByStatus('rejected')" 
                        class="btn {{ $status === 'rejected' ? 'btn-danger' : 'btn-outline-secondary' }} flex-grow-1"
                    >
                        <i class="fas fa-times me-1"></i>Rejected
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Requests Table -->
    <div class="table-responsive card-dn">
        <table class="table table-hover table-sm mb-0">
            <thead class="table-header-bg">
                <tr>
                    <th style="width: 20%;">Employee</th>
                    <th style="width: 15%;">Date</th>
                    <th style="width: 15%;">Type</th>
                    <th style="width: 15%;">Current Time</th>
                    <th style="width: 15%;">Requested Time</th>
                    <th style="width: 10%;">Status</th>
                    <th style="width: 10%;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $request)
                    <tr class="request-row">
                        <td>
                            <div class="employee-info">
                                <strong>{{ $request->user->name }}</strong>
                                <br>
                                <small class="text-muted">{{ $request->user->email }}</small>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-secondary">
                                {{ $request->attendance_date->format('M d, Y') }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-info">{{ $request->getTypeLabel() }}</span>
                        </td>
                        <td>
                            <div class="time-display">
                                @if($request->type === 'clock_in' || $request->type === 'both')
                                    <small><strong>In:</strong> {{ $request->current_clock_in?->format('H:i') ?? '—' }}</small>
                                    <br>
                                @endif
                                @if($request->type === 'clock_out' || $request->type === 'both')
                                    <small><strong>Out:</strong> {{ $request->current_clock_out?->format('H:i') ?? '—' }}</small>
                                @endif
                            </div>
                        </td>
                        <td>
                            <div class="time-display">
                                @if($request->type === 'clock_in' || $request->type === 'both')
                                    <small><strong>In:</strong> {{ $request->requested_clock_in?->format('H:i') ?? '—' }}</small>
                                    <br>
                                @endif
                                @if($request->type === 'clock_out' || $request->type === 'both')
                                    <small><strong>Out:</strong> {{ $request->requested_clock_out?->format('H:i') ?? '—' }}</small>
                                @endif
                            </div>
                        </td>
                        <td>
                            @php
                                $statusColor = match($request->status) {
                                    'pending'  => 'warning',
                                    'approved' => 'success',
                                    'rejected' => 'danger',
                                    default    => 'secondary',
                                };
                                $statusIcon = match($request->status) {
                                    'pending'  => 'hourglass-half',
                                    'approved' => 'check',
                                    'rejected' => 'times',
                                    default    => 'circle',
                                };
                            @endphp
                            <span class="badge bg-{{ $statusColor }}">
                                <i class="fas fa-{{ $statusIcon }} me-1"></i>{{ ucfirst($request->status) }}
                            </span>
                        </td>
                        <td>
                            @if($request->status === 'pending')
                                <button 
                                    wire:click="selectRequest({{ $request->id }})"
                                    class="btn btn-xs btn-primary"
                                    title="Review request"
                                >
                                    <i class="fas fa-eye"></i>
                                </button>
                            @else
                                <button 
                                    wire:click="selectRequest({{ $request->id }})"
                                    class="btn btn-xs btn-secondary"
                                    title="View details"
                                >
                                    <i class="fas fa-info-circle"></i>
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <i class="fas fa-inbox text-muted" style="font-size: 2rem;"></i>
                            <p class="text-muted mt-2">No {{ $status }} requests found</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($requests->hasPages())
        <div class="d-flex justify-content-center mt-3">
            {{ $requests->links('pagination::bootstrap-4') }}
        </div>
    @endif

    <!-- Approval Modal -->
    @if($showApprovalModal && $selectedRequest)
        <div class="modal fade show d-block" style="background-color: rgba(0,0,0,0.5);" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content card-dn">
                    <div class="modal-header border-bottom-dn">
                        <h5 class="modal-title">
                            <i class="fas fa-clipboard-check me-2"></i>Review Request
                        </h5>
                        <button 
                            type="button" 
                            wire:click="closeModal()" 
                            class="btn-close"
                        ></button>
                    </div>

                    <div class="modal-body">
                        <!-- Employee Information -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h6 class="text-muted">Employee</h6>
                                <p class="mb-0">
                                    <strong>{{ $selectedRequest->user->name }}</strong><br>
                                    <small class="text-muted">{{ $selectedRequest->user->email }}</small>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted">Date</h6>
                                <p class="mb-0">
                                    <strong>{{ $selectedRequest->attendance_date->format('l, F d, Y') }}</strong>
                                </p>
                            </div>
                        </div>

                        <hr class="border-dn">

                        <!-- Request Details -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h6 class="text-muted">Current Record</h6>
                                <div class="time-comparison">
                                    @if($selectedRequest->type === 'clock_in' || $selectedRequest->type === 'both')
                                        <div class="mb-2">
                                            <small class="text-muted">Clock In:</small>
                                            <p class="mb-0">
                                                <strong>{{ $selectedRequest->current_clock_in?->format('h:i A') ?? '—' }}</strong>
                                            </p>
                                        </div>
                                    @endif
                                    @if($selectedRequest->type === 'clock_out' || $selectedRequest->type === 'both')
                                        <div>
                                            <small class="text-muted">Clock Out:</small>
                                            <p class="mb-0">
                                                <strong>{{ $selectedRequest->current_clock_out?->format('h:i A') ?? '—' }}</strong>
                                            </p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted">Requested Changes</h6>
                                <div class="time-comparison">
                                    @if($selectedRequest->type === 'clock_in' || $selectedRequest->type === 'both')
                                        <div class="mb-2">
                                            <small class="text-muted">Clock In:</small>
                                            <p class="mb-0">
                                                <strong class="text-success">{{ $selectedRequest->requested_clock_in?->format('h:i A') ?? '—' }}</strong>
                                            </p>
                                        </div>
                                    @endif
                                    @if($selectedRequest->type === 'clock_out' || $selectedRequest->type === 'both')
                                        <div>
                                            <small class="text-muted">Clock Out:</small>
                                            <p class="mb-0">
                                                <strong class="text-success">{{ $selectedRequest->requested_clock_out?->format('h:i A') ?? '—' }}</strong>
                                            </p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <hr class="border-dn">

                        <!-- Request Reason -->
                        <div class="mb-3">
                            <h6 class="text-muted">Reason for Change</h6>
                            <div class="alert alert-info border-0" style="background-color: rgba(13, 110, 253, 0.1);">
                                {{ $selectedRequest->reason }}
                            </div>
                        </div>

                        <!-- Approval/Rejection Form -->
                        @if($selectedRequest->status === 'pending')
                            <hr class="border-dn">

                            <div class="approval-form">
                                <h6 class="text-muted mb-3">Your Decision</h6>

                                <!-- Approve Section -->
                                <div class="mb-3">
                                    <label for="approvalComment" class="form-label">
                                        <i class="fas fa-check text-success me-1"></i>Approval Comment (Optional)
                                    </label>
                                    <textarea 
                                        id="approvalComment"
                                        wire:model="approvalComment" 
                                        class="form-control form-control-sm"
                                        rows="2"
                                        placeholder="Add a note for the employee (e.g., 'Verified and approved')..."
                                    ></textarea>
                                    <small class="form-text text-muted">Will be sent to the employee</small>
                                </div>

                                <!-- Rejection Section -->
                                <div class="mb-3">
                                    <label for="rejectionReason" class="form-label">
                                        <i class="fas fa-times text-danger me-1"></i>Rejection Reason (if rejecting)
                                    </label>
                                    <textarea 
                                        id="rejectionReason"
                                        wire:model="rejectionReason" 
                                        class="form-control form-control-sm"
                                        rows="2"
                                        placeholder="Explain why you're rejecting this request..."
                                    ></textarea>
                                    <small class="form-text text-muted">Min 5 characters, will be sent to the employee</small>
                                </div>
                            </div>
                        @else
                            <hr class="border-dn">
                            <div class="mb-3">
                                <h6 class="text-muted">Approver Comment</h6>
                                <div class="alert alert-secondary border-0">
                                    {{ $selectedRequest->approver_comment ?? 'No comment provided' }}
                                </div>
                            </div>
                            <div class="mb-3">
                                <h6 class="text-muted">Processed By</h6>
                                <p class="mb-0">
                                    <strong>{{ $selectedRequest->approver->name ?? 'System' }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $selectedRequest->approved_at?->format('M d, Y h:i A') }}</small>
                                </p>
                            </div>
                        @endif
                    </div>

                    <div class="modal-footer border-top-dn">
                        <button 
                            type="button" 
                            wire:click="closeModal()" 
                            class="btn btn-secondary btn-sm"
                        >
                            Close
                        </button>

                        @if($selectedRequest->status === 'pending')
                            <button 
                                type="button" 
                                wire:click="reject()" 
                                wire:loading.attr="disabled"
                                class="btn btn-danger btn-sm"
                            >
                                <span wire:loading.remove>
                                    <i class="fas fa-times me-1"></i>Reject
                                </span>
                                <span wire:loading>
                                    <i class="fas fa-spinner fa-spin me-1"></i>Rejecting...
                                </span>
                            </button>
                            <button 
                                type="button" 
                                wire:click="approve()" 
                                wire:loading.attr="disabled"
                                class="btn btn-success btn-sm"
                            >
                                <span wire:loading.remove>
                                    <i class="fas fa-check me-1"></i>Approve
                                </span>
                                <span wire:loading>
                                    <i class="fas fa-spinner fa-spin me-1"></i>Approving...
                                </span>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    <style>
        .pending-approvals-container {
            padding: 1rem 0;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid var(--border-color, #e9ecef);
            padding-bottom: 1rem;
        }

        .section-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin: 0;
        }

        .section-subtitle {
            margin: 0.25rem 0 0 0;
            color: var(--text-muted, #6c757d);
            font-size: 0.875rem;
        }

        .filter-section {
            background-color: var(--bg-secondary, #f8f9fa);
            padding: 1rem;
            border-radius: 0.5rem;
        }

        .request-row:hover {
            background-color: var(--bg-hover, #f8f9fa);
        }

        .employee-info {
            white-space: nowrap;
        }

        .time-display {
            font-size: 0.85rem;
        }

        .time-comparison {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .btn-xs {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
        }

        .modal-header {
            background-color: var(--bg-secondary, #f8f9fa);
            border-bottom: 1px solid var(--border-color, #dee2e6);
        }

        .border-bottom-dn {
            border-bottom: 1px solid var(--border-color, #dee2e6) !important;
        }

        .border-top-dn {
            border-top: 1px solid var(--border-color, #dee2e6) !important;
        }

        .border-dn {
            border-color: var(--border-color, #dee2e6) !important;
        }

        @media (max-width: 768px) {
            .table-responsive {
                font-size: 0.85rem;
            }

            .modal-dialog {
                margin: 0.5rem;
            }
        }
    </style>
</div>
