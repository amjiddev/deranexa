@extends('layouts.admin')

@section('title','Contact Inquiries')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Admin</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.inquiries.index') }}">Inquiries</a></li>
    <li class="breadcrumb-item active">Contact</li>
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
</style>
@endpush

@section('content')

<div class="admin-page-header">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-envelope me-2"></i>Contact Inquiries</h1>
        <p class="page-subtitle">Manage contact inquiries and messages</p>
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

    // Move export buttons outside table
    setTimeout(function() {
        var buttons = jQuery('.dt-buttons');
        if (buttons.length > 0) {
            // Move buttons to top of table
            var tableCard = jQuery('.table-card-body');
            buttons.prependTo(tableCard);
        }
    }, 500);
});
</script>
@endpush
