@extends('layouts.admin')

@section('title','Newsletter Subscriptions')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Admin</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.inquiries.index') }}">Inquiries</a></li>
    <li class="breadcrumb-item active">Newsletter Subscriptions</li>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">
<style>
    /* Move buttons outside table - above it */
    .dt-buttons {
        display: flex;
        gap: 0.5rem;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
    }

    .dt-buttons .btn {
        padding: 0.5rem 1rem;
        font-size: 0.9rem;
        border-radius: 0.35rem;
        transition: all 0.3s ease;
    }

    .dt-buttons .btn-secondary {
        background-color: var(--dn-gold);
        border-color: var(--dn-gold);
        color: #0a0a0a;
        font-weight: 600;
    }

    .dt-buttons .btn-secondary:hover {
        background-color: transparent;
        color: var(--dn-gold);
        border-color: var(--dn-gold);
    }

    /* Reduce button icon size */
    .dataTables_wrapper .btn-group-sm .btn {
        padding: 0.25rem 0.5rem !important;
        font-size: 0.7rem !important;
    }

    /* Ensure buttons container is visible */
    .dataTables_wrapper {
        margin-top: 1rem;
    }
    
    /* Mobile table scrolling */
    .table-responsive { overflow-x: auto; -webkit-overflow-scrolling: touch; }
    @media (max-width: 768px) {
        .table-responsive { display: block; width: 100%; }
        .table-dn { min-width: 600px; }
    }

    /* Filter section */
    .filter-section {
        background-color: rgba(201, 169, 110, 0.05);
        border: 1px solid rgba(201, 169, 110, 0.15);
        border-radius: 0.5rem;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .filter-section .form-label {
        color: var(--dn-gold);
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .filter-section .form-select {
        background-color: rgba(201, 169, 110, 0.05);
        border-color: rgba(201, 169, 110, 0.2);
        color: var(--dn-text);
    }
</style>
@endpush

@section('content')

<div class="admin-page-header">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-envelope-open-text me-2"></i>Newsletter Subscriptions</h1>
        <p class="page-subtitle">Manage email newsletter subscriptions</p>
    </div>
</div>

{{-- Filters --}}
<div class="filter-section">
    <div class="row g-3">
        <div class="col-md-4">
            <label for="statusFilter" class="form-label">
                <i class="fas fa-filter me-1"></i> Filter by Status
            </label>
            <select id="statusFilter" class="form-select">
                <option value="">All Statuses</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>
        </div>
        <div class="col-md-4">
            <label for="sortFilter" class="form-label">
                <i class="fas fa-sort me-1"></i> Sort By
            </label>
            <select id="sortFilter" class="form-select">
                <option value="">Default</option>
                <option value="newest">Newest First</option>
                <option value="oldest">Oldest First</option>
            </select>
        </div>
        <div class="col-md-4 d-flex align-items-end">
            <button type="button" class="btn btn-gold w-100" id="applyFiltersBtn">
                <i class="fas fa-check me-1"></i> Apply Filters
            </button>
        </div>
    </div>
</div>

<div class="datatable-container">
    <div class="table-card">
        <div class="table-card-body p-3">
            <div class="table-responsive">
                {!! $dataTable->table(['class' => 'table table-dn w-100']) !!}
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
{!! $dataTable->scripts(attributes: ['type' => 'module']) !!}

<script>
$(function(){
    // Checkbox toggle for select all
    $(document).on('change','#selectAll',function(){
        $('.row-check').prop('checked',this.checked);
    });

    // Toggle status button handler
    $(document).on('click', '.toggle-status-btn', function() {
        var id = $(this).data('id');
        var btn = $(this);
        
        $.ajax({
            url: '{{ route("admin.inquiries.newsletter.toggle-status", ":id") }}'.replace(':id', id),
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    // Reload table
                    window.LaravelDataTables['newsletter-subscriptions-table'].ajax.reload(null, false);
                    showToast('Success', response.message);
                }
            },
            error: function() {
                showToast('Error', 'Failed to update status', 'error');
            }
        });
    });

    // Apply filters
    $('#applyFiltersBtn').on('click', function() {
        var status = $('#statusFilter').val();
        var sort = $('#sortFilter').val();
        
        var url = '{{ route("admin.inquiries.newsletter.index") }}';
        if (status) url += '?status=' + status;
        if (sort) url += (status ? '&' : '?') + 'sort=' + sort;
        
        window.location.href = url;
    });

    // Move export buttons outside table
    setTimeout(function() {
        var buttons = jQuery('.dt-buttons');
        if (buttons.length > 0) {
            var tableCard = jQuery('.table-card-body');
            buttons.prependTo(tableCard);
        }
    }, 500);

    // Toast notification
    function showToast(title, message, type = 'success') {
        var alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        var alert = $(`
            <div class="alert ${alertClass} alert-dismissible fade show" role="alert" style="position: fixed; top: 20px; right: 20px; z-index: 10000; min-width: 300px;">
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
                <strong>${title}:</strong> ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `);
        $('body').append(alert);
        setTimeout(() => alert.alert('close'), 5000);
    }
});
</script>
@endpush

