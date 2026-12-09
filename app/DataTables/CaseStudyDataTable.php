<?php

namespace App\DataTables;

use App\Models\CaseStudy;
use Illuminate\Database\Eloquent\Builder;

class CaseStudyDataTable extends DataTableBase
{
    protected function applyColumns($dataTable)
    {
        return $dataTable
            ->setRowId('id')
            ->addColumn('checkbox', fn($r) => '<input type="checkbox" class="row-check form-check-input" value="'.$r->id.'">')
            ->editColumn('title', fn($r) => '<div class="fw-600" style="color:var(--dn-text)">'.str($r->title)->limit(60).'</div><div class="text-muted" style="font-size:0.75rem">'.$r->slug.'</div>')
            ->editColumn('download_count', fn($r) => '<span class="badge-gold">'.$r->download_count.'</span>')
            ->editColumn('status', fn($r) => '<span class="status-badge status-'.$r->status.'">'.ucfirst($r->status).'</span>')
            ->addColumn('actions', fn($r) => view('admin.partials.dt-actions', [
                'row'    => $r,
                'edit'   => route('admin.case-studies.edit',   $r->id),
                'show'   => route('admin.case-studies.show',   $r->id),
                'delete' => route('admin.case-studies.destroy',$r->id),
            ])->render())
            ->rawColumns(['checkbox','title','download_count','status','actions']);
    }

    protected function getColumns(): array
    {
        return ['', 'Case Study', 'Downloads', 'Status', 'Actions'];
    }

    protected function getResponseColumnNames(): array
    {
        return ['checkbox', 'title', 'download_count', 'status', 'actions'];
    }

    public function query(mixed $model): Builder
    {
        return $model->newQuery()
            ->when(request('status'),   fn($q,$v) => $q->where('status',$v))
            ->when(request('industry'), fn($q,$v) => $q->where('industry',$v))
            ->orderByDesc('created_at');
    }

    protected function getModel()
    {
        return new CaseStudy();
    }

    protected function getTableId(): string
    {
        return 'case-studies-table';
    }
}
