@extends('layouts.admin')

@section('title', 'Newsletter Subscription Details')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.inquiries.contact.index') }}">Inquiries</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.inquiries.newsletter.index') }}">Newsletter Subscriptions</a></li>
    <li class="breadcrumb-item active" aria-current="page">Details</li>
@endsection

@section('content')
<div class="admin-page">
    {{-- Page Header --}}
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-title">
                <i class="fas fa-envelope-open-text me-2"></i>
                Subscription Details
            </h1>
            <p class="admin-page-subtitle">View newsletter subscription information</p>
        </div>
        <div class="admin-page-actions">
            <a href="{{ route('admin.inquiries.newsletter.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to List
            </a>
            <button type="button" class="btn {{ $newsletter->isActive() ? 'btn-warning' : 'btn-success' }}" 
                    id="toggleStatusBtn" data-id="{{ $newsletter->id }}">
                <i class="fas fa-{{ $newsletter->isActive() ? 'ban' : 'check' }} me-1"></i>
                {{ $newsletter->isActive() ? 'Disable' : 'Enable' }}
            </button>
            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                <i class="fas fa-trash me-1"></i> Delete
            </button>
        </div>
    </div>

    {{-- Subscription Details --}}
    <div class="card card-luxury">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="fas fa-info-circle me-2"></i>
                Subscription Information
            </h5>
        </div>
        <div class="card-body">
            <div class="row g-4">
                {{-- Email --}}
                <div class="col-md-6">
                    <div class="detail-group">
                        <label class="detail-label">
                            <i class="fas fa-envelope me-2"></i>
                            Email Address
                        </label>
                        <div class="detail-value">
                            <a href="mailto:{{ $newsletter->email }}" class="text-decoration-none">
                                {{ $newsletter->email }}
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Status --}}
                <div class="col-md-6">
                    <div class="detail-group">
                        <label class="detail-label">
                            <i class="fas fa-circle-notch me-2"></i>
                            Status
                        </label>
                        <div class="detail-value">
                            <span class="badge {{ $newsletter->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                {{ ucfirst($newsletter->status) }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Subscribed Date --}}
                <div class="col-md-6">
                    <div class="detail-group">
                        <label class="detail-label">
                            <i class="fas fa-calendar-check me-2"></i>
                            Subscribed Date
                        </label>
                        <div class="detail-value">
                            @if($newsletter->subscribed_at)
                                {{ $newsletter->subscribed_at->format('F d, Y H:i:s') }}
                                <small class="text-muted d-block">
                                    ({{ $newsletter->subscribed_at->diffForHumans() }})
                                </small>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Created Date --}}
                <div class="col-md-6">
                    <div class="detail-group">
                        <label class="detail-label">
                            <i class="fas fa-calendar-plus me-2"></i>
                            Created Date
                        </label>
                        <div class="detail-value">
                            {{ $newsletter->created_at->format('F d, Y H:i:s') }}
                            <small class="text-muted d-block">
                                ({{ $newsletter->created_at->diffForHumans() }})
                            </small>
                        </div>
                    </div>
                </div>

                {{-- Updated Date --}}
                <div class="col-md-6">
                    <div class="detail-group">
                        <label class="detail-label">
                            <i class="fas fa-calendar-edit me-2"></i>
                            Last Updated
                        </label>
                        <div class="detail-value">
                            {{ $newsletter->updated_at->format('F d, Y H:i:s') }}
                            <small class="text-muted d-block">
                                ({{ $newsletter->updated_at->diffForHumans() }})
                            </small>
                        </div>
                    </div>
                </div>

                {{-- ID --}}
                <div class="col-md-6">
                    <div class="detail-group">
                        <label class="detail-label">
                            <i class="fas fa-hashtag me-2"></i>
                            Subscription ID
                        </label>
                        <div class="detail-value">
                            <code>{{ $newsletter->id }}</code>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Delete Confirmation Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">
                    <i class="fas fa-exclamation-triangle text-warning me-2"></i>
                    Confirm Delete
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this subscription?</p>
                <p class="text-muted mb-0"><strong>Email:</strong> {{ $newsletter->email }}</p>
                <p class="text-danger mt-2 mb-0"><i class="fas fa-exclamation-circle me-1"></i> This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form action="{{ route('admin.inquiries.newsletter.destroy', $newsletter) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.detail-group {
    padding: 1.25rem;
    background-color: rgba(201, 169, 110, 0.05);
    border: 1px solid rgba(201, 169, 110, 0.15);
    border-radius: 0.5rem;
    transition: all 0.3s ease;
}

.detail-group:hover {
    border-color: rgba(201, 169, 110, 0.3);
    background-color: rgba(201, 169, 110, 0.08);
}

.detail-label {
    display: block;
    font-weight: 600;
    color: var(--dn-gold);
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
}

.detail-value {
    color: var(--dn-text);
    font-size: 1rem;
    word-break: break-all;
}

.detail-value code {
    background-color: rgba(201, 169, 110, 0.1);
    padding: 0.25rem 0.5rem;
    border-radius: 0.25rem;
    color: var(--dn-gold);
}
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Toggle status
    $('#toggleStatusBtn').on('click', function() {
        const btn = $(this);
        const id = btn.data('id');
        const originalHtml = btn.html();
        
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Processing...');
        
        $.ajax({
            url: '/admin/inquiries/newsletter/' + id + '/toggle-status',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    showToast('Success', response.message, 'success');
                    
                    // Update button
                    if (response.status === 'active') {
                        btn.removeClass('btn-success').addClass('btn-warning');
                        btn.html('<i class="fas fa-ban me-1"></i> Disable');
                    } else {
                        btn.removeClass('btn-warning').addClass('btn-success');
                        btn.html('<i class="fas fa-check me-1"></i> Enable');
                    }
                    
                    // Reload page after 1 second to show updated status
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
                }
            },
            error: function() {
                showToast('Error', 'Failed to update status', 'error');
                btn.prop('disabled', false).html(originalHtml);
            }
        });
    });

    // Toast notification function
    function showToast(title, message, type) {
        let toastContainer = $('#toast-container');
        if (toastContainer.length === 0) {
            toastContainer = $('<div id="toast-container" style="position: fixed; top: 20px; right: 20px; z-index: 10000;"></div>');
            $('body').append(toastContainer);
        }

        const toast = $(`
            <div class="alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show" role="alert" style="min-width: 300px; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
                <strong>${title}:</strong> ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `);

        toastContainer.append(toast);

        setTimeout(() => {
            toast.alert('close');
        }, 5000);
    }
});
</script>
@endpush
