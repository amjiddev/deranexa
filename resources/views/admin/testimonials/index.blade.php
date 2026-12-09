@extends('layouts.admin')
@section('title','Testimonials')
@section('breadcrumb')<li class="breadcrumb-item active">Testimonials</li>@endsection
@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">
<style>
    .table-responsive { overflow-x: auto; -webkit-overflow-scrolling: touch; }
    @media (max-width: 768px) {
        .table-responsive { display: block; width: 100%; }
        .table-dn { min-width: 600px; }
    }
</style>
@endpush
@section('content')
<div class="admin-page-header">
    <div class="page-title-group"><h1 class="page-title"><i class="fas fa-star me-2"></i>Testimonials</h1><p class="page-subtitle">Manage customer testimonials.</p></div>
    <div class="page-actions">@can('create_testimonials')<a href="{{ route('admin.testimonials.create') }}" class="btn btn-gold"><i class="fas fa-plus me-2"></i>Add Testimonial</a>@endcan</div>
</div>
<div class="card-dn p-3 mb-4">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-sm-3"><select name="status" class="form-select form-select-sm" onchange="this.form.submit()"><option value="">All Statuses</option><option value="active" {{ request('status')==='active'?'selected':'' }}>Active</option><option value="inactive" {{ request('status')==='inactive'?'selected':'' }}>Inactive</option></select></div>
        <div class="col-sm-3"><select name="rating" class="form-select form-select-sm" onchange="this.form.submit()"><option value="">All Ratings</option>@for($i=5;$i>=1;$i--)<option value="{{ $i }}" {{ request('rating')==$i?'selected':'' }}>{{ $i }} Stars</option>@endfor</select></div>
        <div class="col-auto"><a href="{{ route('admin.testimonials.index') }}" class="btn btn-dn-dark btn-sm"><i class="fas fa-times me-1"></i>Clear</a></div>
    </form>
</div>
<div class="table-card"><div class="table-card-body p-3"><div class="table-responsive">{!! $dataTable->table(['class'=>'table table-dn w-100']) !!}</div></div></div>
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
<script>$(function(){$(document).on('change','#selectAll',function(){$('.row-check').prop('checked',this.checked);});});</script>
@endpush
