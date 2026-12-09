@extends('layouts.admin')
@section('title','Case Studies')
@section('breadcrumb')<li class="breadcrumb-item active">Case Studies</li>@endsection
@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">
@endpush
@section('content')
<div class="admin-page-header">
    <div class="page-title-group"><h1 class="page-title"><i class="fas fa-book-open me-2"></i>Case Studies</h1><p class="page-subtitle">Manage published case studies.</p></div>
    <div class="page-actions">@can('create_case_studies')<a href="{{ route('admin.case-studies.create') }}" class="btn btn-gold"><i class="fas fa-plus me-2"></i>Add Case Study</a>@endcan</div>
</div>
<div class="card-dn p-3 mb-4">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-sm-3"><select name="status" class="form-select form-select-sm" onchange="this.form.submit()"><option value="">All Statuses</option><option value="active" {{ request('status')==='active'?'selected':'' }}>Active</option><option value="inactive" {{ request('status')==='inactive'?'selected':'' }}>Inactive</option></select></div>
        <div class="col-sm-3"><input type="text" name="industry" value="{{ request('industry') }}" class="form-control form-control-sm" placeholder="Filter by industry…"></div>
        <div class="col-auto"><button type="submit" class="btn btn-gold btn-sm"><i class="fas fa-filter me-1"></i>Filter</button><a href="{{ route('admin.case-studies.index') }}" class="btn btn-dn-dark btn-sm ms-1"><i class="fas fa-times me-1"></i>Clear</a></div>
    </form>
</div>
<div class="table-card"><div class="table-card-body p-3">{!! $dataTable->table(['class'=>'table table-dn w-100']) !!}</div></div>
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
