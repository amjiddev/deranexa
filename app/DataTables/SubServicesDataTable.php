<?php

namespace App\DataTables;

use App\Models\SubService;
use Illuminate\Database\Eloquent\Builder;

class SubServicesDataTable extends DataTableBase
{
    protected function applyColumns($dataTable)
    {
        return $dataTable
            ->setRowId('id')
            ->addColumn('checkbox', fn($r) => '<input type="checkbox" class="row-check form-check-input" value="'.$r->id.'">')
            ->editColumn('title', fn($r) => '<div class="fw-600" style="color:var(--dn-text)">'.$r->title.'</div><div class="text-muted" style="font-size:0.75rem">'.$r->slug.'</div>')
            ->addColumn('service', fn($r) => $r->service?->title ?? '—')
            ->editColumn('show_on_landing', fn($r) => $r->show_on_landing
                ? '<span class="status-badge status-active"><i class="fas fa-check-circle"></i> Yes</span>'
                : '<span class="status-badge status-inactive"><i class="fas fa-times-circle"></i> No</span>')
            ->editColumn('status', fn($r) => '<span class="status-badge status-'.$r->status.'">'.ucfirst($r->status).'</span>')
            ->addColumn('actions', function ($r) {
                $edit = route('admin.sub-services.edit', $r->id);
                $show = route('admin.sub-services.show', $r->id);
                $delete = route('admin.sub-services.destroy', $r->id);
                return view('admin.partials.dt-actions', compact('edit','show','delete','r') + ['row' => $r])->render();
            })
            ->rawColumns(['checkbox','title','service','show_on_landing','status','actions']);
    }

    protected function getColumns(): array
    {
        return ['', 'Sub-Service', 'Parent Service', 'On Landing', 'Status', 'Actions'];
    }

    protected function getResponseColumnNames(): array
    {
        return ['checkbox', 'title', 'service', 'show_on_landing', 'status', 'actions'];
    }

    public function query(mixed $model): Builder
    {
        return $model->newQuery()->with('service')
            ->when(request('status'),     fn($q,$v) => $q->where('status',$v))
            ->when(request('service_id'), fn($q,$v) => $q->where('service_id',$v));
    }

    protected function getModel()
    {
        return new SubService();
    }

    protected function getTableId(): string
    {
        return 'sub-services-table';
    }
}
