<?php

namespace App\DataTables;

use Illuminate\Database\Eloquent\Builder;
use Spatie\Permission\Models\Permission;

class PermissionsDataTable extends DataTableBase
{
    protected function applyColumns($dataTable)
    {
        return $dataTable
            ->setRowId('id')
            ->editColumn('name', fn($r) => '<code style="color:var(--dn-gold);background:rgba(201,169,110,0.08);padding:0.2em 0.5em;border-radius:4px">'.$r->name.'</code>')
            ->addColumn('group', function ($r) {
                $parts = explode('_', $r->name, 2);
                $group = count($parts) > 1 ? ucwords(str_replace('_',' ',$parts[1])) : $r->name;
                return '<span class="badge-gold">'.$group.'</span>';
            })
            ->addColumn('roles', fn($r) => '<span class="badge-gold">'.$r->roles_count.'</span>')
            ->editColumn('created_at', fn($r) => $r->created_at?->format('M d, Y') ?? '—')
            ->rawColumns(['name','group','roles']);
    }

    protected function getColumns(): array
    {
        return ['Permission', 'Group', 'Roles'];
    }

    protected function getResponseColumnNames(): array
    {
        return ['name', 'group', 'roles'];
    }

    public function query(mixed $model): Builder
    {
        return $model->newQuery()->withCount('roles')
            ->when(request('group'), fn($q,$v) => $q->where('name','like','%_'.$v));
    }

    protected function getModel()
    {
        return new Permission();
    }

    protected function getTableId(): string
    {
        return 'permissions-table';
    }
}
