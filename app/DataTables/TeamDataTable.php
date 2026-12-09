<?php

namespace App\DataTables;

use App\Models\Team;
use Illuminate\Database\Eloquent\Builder;

class TeamDataTable extends DataTableBase
{
    protected function applyColumns($dataTable)
    {
        return $dataTable
            ->setRowId('id')
            ->addColumn('checkbox', fn($r) => '<input type="checkbox" class="row-check form-check-input" value="'.$r->id.'">')
            ->editColumn('full_name', fn($r) => '<div class="fw-600" style="color:var(--dn-text)">'.$r->full_name.'</div><div class="text-muted" style="font-size:0.75rem">'.$r->email.'</div>')
            ->editColumn('status', fn($r) => '<span class="status-badge status-'.$r->status.'">'.ucfirst($r->status).'</span>')
            ->addColumn('actions', fn($r) => view('admin.partials.dt-actions', [
                'row'    => $r,
                'edit'   => route('admin.team.edit',   $r->id),
                'show'   => route('admin.team.show',   $r->id),
                'delete' => route('admin.team.destroy',$r->id),
            ])->render())
            ->rawColumns(['checkbox','full_name','status','actions']);
    }

    protected function getColumns(): array
    {
        return ['', 'Name', 'Status', 'Actions'];
    }

    protected function getResponseColumnNames(): array
    {
        return ['checkbox', 'full_name', 'status', 'actions'];
    }

    public function query(mixed $model): Builder
    {
        return $model->newQuery()->when(request('status'), fn($q,$v) => $q->where('status',$v));
    }

    protected function getModel()
    {
        return new Team();
    }

    protected function getTableId(): string
    {
        return 'team-table';
    }
}
