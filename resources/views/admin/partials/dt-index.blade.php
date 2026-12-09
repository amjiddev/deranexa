{{--
    Reusable DataTable index partial.
    Variables expected:
      $pageTitle    - string
      $pageSubtitle - string (optional)
      $createRoute  - string route name (optional)
      $createLabel  - string (optional, default "Add New")
      $createCan    - string permission (optional)
      $filters      - array of filter fields (optional)
      $dataTable    - the DataTable html builder (from $dataTable->table())
--}}
@extends('layouts.admin')

@section('title', $pageTitle ?? 'Records')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">{{ $pageTitle ?? 'Records' }}</li>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">
@endpush

@section('content')

{{-- Page header --}}
<div class="admin-page-header">
    <div class="page-title-group">
        <h1 class="page-title"><i class="{{ $pageIcon ?? 'fas fa-list' }} me-2"></i>{{ $pageTitle ?? 'Records' }}</h1>
        @if(!empty($pageSubtitle))
            <p class="page-subtitle">{{ $pageSubtitle }}</p>
        @endif
    </div>
    <div class="page-actions">
        @if(!empty($createRoute) && !empty($createCan))
            @can($createCan)
            <a href="{{ route($createRoute) }}" class="btn btn-gold">
                <i class="fas fa-plus me-2"></i>{{ $createLabel ?? 'Add New' }}
            </a>
            @endcan
        @endif
    </div>
</div>

{{-- Filters card --}}
@if(!empty($filters))
<div class="card-dn p-3 mb-4">
    <form method="GET" id="filterForm" class="row g-2 align-items-end">
        @foreach($filters as $filter)
        <div class="col-sm-{{ $filter['col'] ?? 3 }}">
            @if($filter['type'] === 'select')
                <select name="{{ $filter['name'] }}" class="form-select form-select-sm"
                        onchange="document.getElementById('filterForm').submit()">
                    <option value="">{{ $filter['placeholder'] ?? 'All' }}</option>
                    @foreach($filter['options'] as $val => $label)
                        <option value="{{ $val }}" {{ request($filter['name']) == $val ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            @elseif($filter['type'] === 'date')
                <input type="date" name="{{ $filter['name'] }}"
                       value="{{ request($filter['name']) }}"
                       class="form-control form-control-sm"
                       placeholder="{{ $filter['placeholder'] ?? '' }}">
            @else
                <input type="text" name="{{ $filter['name'] }}"
                       value="{{ request($filter['name']) }}"
                       class="form-control form-control-sm"
                       placeholder="{{ $filter['placeholder'] ?? 'Search…' }}">
            @endif
        </div>
        @endforeach
        <div class="col-auto">
            <button type="submit" class="btn btn-gold btn-sm">
                <i class="fas fa-filter me-1"></i>Filter
            </button>
            <a href="{{ request()->url() }}" class="btn btn-dn-dark btn-sm ms-1">
                <i class="fas fa-times me-1"></i>Clear
            </a>
        </div>
    </form>
</div>
@endif

{{-- Bulk actions bar (hidden until rows selected) --}}
<div id="bulkActionBar" class="card-dn p-3 mb-3 d-none">
    <div class="d-flex align-items-center gap-3 flex-wrap">
        <span class="text-gold fw-600" id="selectedCount">0 selected</span>
        <button type="button" class="btn btn-sm btn-outline-danger" id="bulkDelete">
            <i class="fas fa-trash me-1"></i>Delete Selected
        </button>
        @if(!empty($bulkStatusOptions))
        <select class="form-select form-select-sm" style="width:auto;" id="bulkStatusSelect">
            <option value="">— Set Status —</option>
            @foreach($bulkStatusOptions as $val => $label)
                <option value="{{ $val }}">{{ $label }}</option>
            @endforeach
        </select>
        <button type="button" class="btn btn-sm btn-gold" id="bulkStatusBtn">Apply</button>
        @endif
    </div>
</div>

{{-- DataTable --}}
<div class="table-card">
    <div class="table-card-body p-3">
        {{ $dataTable->table(['class' => 'table table-dn w-100', 'id' => $tableId ?? 'dt-table']) }}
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

{{ $dataTable->scripts(attributes: ['type' => 'module']) }}

<script>
$(function () {
    // ── Select all / individual checkboxes ────────────────────
    $(document).on('change', '#selectAll', function () {
        $('.row-check').prop('checked', this.checked);
        updateBulkBar();
    });
    $(document).on('change', '.row-check', function () {
        $('#selectAll').prop('checked', $('.row-check:not(:checked)').length === 0);
        updateBulkBar();
    });

    function updateBulkBar() {
        const n = $('.row-check:checked').length;
        if (n > 0) {
            $('#bulkActionBar').removeClass('d-none');
            $('#selectedCount').text(n + ' selected');
        } else {
            $('#bulkActionBar').addClass('d-none');
        }
    }

    function getCheckedIds() {
        return $('.row-check:checked').map((_, el) => el.value).get();
    }

    // ── Bulk delete ───────────────────────────────────────────
    $('#bulkDelete').on('click', function () {
        const ids = getCheckedIds();
        if (!ids.length) return;
        if (!confirm('Delete ' + ids.length + ' selected record(s)? This cannot be undone.')) return;

        $.post('{{ request()->url() }}/bulk-delete', {
            _token: '{{ csrf_token() }}',
            ids: ids,
        }).done(() => location.reload())
          .fail(() => alert('Bulk delete failed. Please try again.'));
    });
});
</script>
@endpush
