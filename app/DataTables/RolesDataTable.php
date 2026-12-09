<?php

namespace App\DataTables;

use Illuminate\Database\Eloquent\Builder;
use Spatie\Permission\Models\Role;

class RolesDataTable extends DataTableBase
{
    protected function applyColumns($dataTable)
    {
        return $dataTable
            ->setRowId('id')
            ->editColumn('name', fn($r) => '<span class="fw-600" style="color:var(--dn-gold)">'.ucwords(str_replace('_',' ',$r->name)).'</span><div class="text-muted" style="font-size:0.75rem">'.$r->name.'</div>')
            ->addColumn('permissions', fn($r) => '<span class="badge-gold">'.$r->permissions_count.' permissions</span>')
            ->addColumn('users', fn($r) => '<span class="badge-gold">'.$r->users_count.' users</span>')
            ->editColumn('created_at', fn($r) => $r->created_at?->format('M d, Y') ?? '—')
            ->addColumn('actions', function ($r) {
                $show   = route('admin.roles.show',   $r->id);
                $edit   = in_array($r->name,['super_admin']) ? null : route('admin.roles.edit',   $r->id);
                $delete = in_array($r->name,['super_admin','admin']) ? null : route('admin.roles.destroy',$r->id);
                return view('admin.partials.dt-actions', compact('show','edit','delete') + ['row' => $r])->render();
            })
            ->rawColumns(['name','permissions','users','actions']);
    }

    protected function getColumns(): array
    {
        return ['Role', 'Permissions', 'Users', 'Actions'];
    }

    protected function getResponseColumnNames(): array
    {
        return ['name', 'permissions', 'users', 'actions'];
    }

    public function query(mixed $model): Builder
    {
        return $model->newQuery()->withCount(['permissions','users']);
    }

    protected function getModel()
    {
        return new Role();
    }

    protected function getTableId(): string
    {
        return 'roles-table';
    }
}
