@extends('layouts.admin')

@section('title', 'Portfolio Management')

@section('breadcrumb')
    <li class="breadcrumb-item active">Portfolio</li>
@endsection

@section('content')

<div class="admin-page-header">
    <div class="page-title-group">
        <h1 class="page-title"><i class="fas fa-images me-2"></i>Portfolio Items</h1>
    </div>
    <a href="{{ route('admin.portfolio.create') }}" class="btn btn-gold">
        <i class="fas fa-plus me-2"></i>Add Portfolio Item
    </a>
</div>

{!! $dataTable->table(['class' => 'table table-dn table-hover']) !!}

@endsection

@push('scripts')
{!! $dataTable->scripts(attributes: ['data-lengthMenu' => '[[10, 25, 50, 100], [10, 25, 50, 100]]']) !!}
@endpush
