@extends('layouts.admin')
@section('title','Project Requests')
@section('breadcrumb')
    <li class="breadcrumb-item">Inquiries</li>
    <li class="breadcrumb-item active">Project Requests</li>
@endsection
@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">
@endpush
@section('content')
<div class="admin-page-header">
    <div class="page-title-group"><h1 class="page-title"><i class="fas fa-project-diagram me-2"></i>Project Requests</h1><p class="page-subtitle">View incoming project briefs and requests.</p></div>
</div>
<div class="card-dn p-3 mb-4">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-sm-3"><select name="status" class="form-select form-select-sm" onchange="this.form.submit()"><option value="">All Statuses</option><option value="new" {{ request('status')==='new'?'selected':'' }}>New</option><option value="reviewing" {{ request('status')==='reviewing'?'selected':'' }}>Reviewing</option><option value="accepted" {{ request('status')==='accepted'?'selected':'' }}>Accepted</option><option value="rejected" {{ request('status')==='rejected'?'selected':'' }}>Rejected</option></select></div>
        <div class="col-sm-2"><input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control form-control-sm"></div>
        <div class="col-sm-2"><input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control form-control-sm"></div>
        <div class="col-auto"><button type="submit" class="btn btn-gold btn-sm"><i class="fas fa-filter me-1"></i>Filter</button><a href="{{ route('admin.inquiries.projects.index') }}" class="btn btn-dn-dark btn-sm ms-1"><i class="fas fa-times me-1"></i>Clear</a></div>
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
