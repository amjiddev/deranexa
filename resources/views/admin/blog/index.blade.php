@extends('layouts.admin')
@section('title','Blog Posts')
@section('breadcrumb')<li class="breadcrumb-item active">Blog Posts</li>@endsection
@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">
<style>
    /* Make table horizontally scrollable on mobile */
    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    
    @media (max-width: 768px) {
        .table-responsive {
            display: block;
            width: 100%;
        }
        
        .table-dn {
            min-width: 600px; /* Ensure table is wide enough to scroll */
        }
    }
</style>
@endpush
@section('content')
<div class="admin-page-header">
    <div class="page-title-group"><h1 class="page-title"><i class="fas fa-pen-alt me-2"></i>Blog Posts</h1><p class="page-subtitle">Manage blog articles and posts.</p></div>
    <div class="page-actions">@can('create_blog')<a href="{{ route('admin.blog.create') }}" class="btn btn-gold"><i class="fas fa-plus me-2"></i>New Post</a>@endcan</div>
</div>
<div class="card-dn p-3 mb-4">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-sm-2"><select name="status" class="form-select form-select-sm" onchange="this.form.submit()"><option value="">All Statuses</option><option value="draft" {{ request('status')==='draft'?'selected':'' }}>Draft</option><option value="published" {{ request('status')==='published'?'selected':'' }}>Published</option><option value="archived" {{ request('status')==='archived'?'selected':'' }}>Archived</option></select></div>
        <div class="col-sm-2"><select name="category_id" class="form-select form-select-sm" onchange="this.form.submit()"><option value="">All Categories</option>@foreach(\App\Models\Category::forBlog()->ordered()->get() as $cat)<option value="{{ $cat->id }}" {{ request('category_id')==$cat->id?'selected':'' }}>{{ $cat->name }}</option>@endforeach</select></div>
        <div class="col-sm-2"><input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control form-control-sm" placeholder="From"></div>
        <div class="col-sm-2"><input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control form-control-sm" placeholder="To"></div>
        <div class="col-auto"><button type="submit" class="btn btn-gold btn-sm"><i class="fas fa-filter me-1"></i>Filter</button><a href="{{ route('admin.blog.index') }}" class="btn btn-dn-dark btn-sm ms-1"><i class="fas fa-times me-1"></i>Clear</a></div>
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
