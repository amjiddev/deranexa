<?php

namespace App\DataTables;

use App\Models\KpiSection;
use Illuminate\Database\Eloquent\Builder;

class KpiSectionDataTable extends DataTableBase
{
    protected function applyColumns($dataTable)
    {
        return $dataTable
            ->setRowId('id')
            ->addColumn('checkbox', fn($r) => '<input type="checkbox" class="row-check form-check-input" value="'.$r->id.'">')
            ->editColumn('title', fn($r) => '<div class="fw-600" style="color:var(--dn-text)">'.$r->title.'</div><div class="text-muted" style="font-size:0.75rem">'.str($r->description ?? '')->limit(60).'</div>')
            ->editColumn('count', fn($r) => '<span class="badge-gold fs-6">'.$r->count.'</span>')
            ->editColumn('show_on_landing', fn($r) => $r->show_on_landing
                ? '<span class="status-badge status-active"><i class="fas fa-check-circle"></i> Yes</span>'
                : '<span class="status-badge status-inactive"><i class="fas fa-times-circle"></i> No</span>')
            ->addColumn('actions', fn($r) => view('admin.partials.dt-actions', [
                'row'    => $r,
                'edit'   => route('admin.kpi.edit',   $r->id),
                'show'   => route('admin.kpi.show',   $r->id),
                'delete' => route('admin.kpi.destroy',$r->id),
            ])->render())
            ->rawColumns(['checkbox','title','count','show_on_landing','actions']);
    }

    protected function getColumns(): array
    {
        return ['', 'Title', 'Count', 'On Landing', 'Actions'];
    }

    protected function getResponseColumnNames(): array
    {
        return ['checkbox', 'title', 'count', 'show_on_landing', 'actions'];
    }

    public function query(mixed $model): Builder
    {
        return $model->newQuery()->when(request('show_landing'), fn($q,$v) => $q->where('show_on_landing',$v === '1'));
    }

    protected function getModel()
    {
        return new KpiSection();
    }

    protected function getTableId(): string
    {
        return 'kpi-table';
    }
}
