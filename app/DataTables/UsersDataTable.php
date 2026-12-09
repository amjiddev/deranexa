<?php

namespace App\DataTables;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class UsersDataTable extends DataTableBase
{
    protected function applyColumns($dataTable)
    {
        return $dataTable
            ->setRowId('id')
            ->addColumn('checkbox', fn($r) => '<input type="checkbox" class="row-check form-check-input" value="'.$r->id.'">')
            ->editColumn('name', function ($r) {
                $initial = strtoupper(mb_substr($r->name, 0, 1));
                $avatar  = $r->avatar
                    ? '<img src="'.asset('storage/'.$r->avatar).'" class="admin-avatar me-2">'
                    : '<div class="admin-avatar-placeholder me-2" style="width:28px;height:28px;font-size:0.7rem;">'.$initial.'</div>';
                return '<div class="d-flex align-items-center">'.$avatar.'<div><div class="fw-600" style="color:var(--dn-text)">'.$r->name.'</div><div class="text-muted" style="font-size:0.75rem">'.$r->email.'</div></div></div>';
            })
            ->addColumn('role', fn($r) => '<span class="badge bg-'.$r->role_badge_color.'">'.str_replace('_',' ',$r->primary_role).'</span>')
            ->editColumn('status', fn($r) => '<span class="status-badge status-'.$r->status.'">'.ucfirst($r->status).'</span>')
            ->addColumn('verified', fn($r) => $r->email_verified_at
                ? '<i class="fas fa-check-circle text-success"></i>'
                : '<i class="fas fa-times-circle text-danger"></i>')
            ->editColumn('created_at', fn($r) => $r->created_at->format('M d, Y'))
            ->addColumn('actions', function ($r) {
                $edit   = route('admin.users.edit',   $r);
                $show   = route('admin.users.show',   $r);
                $delete = route('admin.users.destroy',$r);
                return view('admin.partials.dt-actions', compact('edit','show','delete','r') + ['row' => $r])->render();
            })
            ->filterColumn('name', fn($q,$k) => $q->where(fn($qq) => $qq->where('name','like',"%$k%")->orWhere('email','like',"%$k%")))
            ->rawColumns(['checkbox','name','role','status','verified','actions']);
    }

    protected function getColumns(): array
    {
        return ['', 'User', 'Role', 'Status', 'Verified', 'Actions'];
    }

    protected function getResponseColumnNames(): array
    {
        return ['checkbox', 'name', 'role', 'status', 'verified', 'actions'];
    }

    public function query(mixed $model): Builder
    {
        return $model->newQuery()->with('roles')
            ->when(request('status'), fn($q,$v) => $q->where('status',$v))
            ->when(request('role'),   fn($q,$v) => $q->whereHas('roles', fn($rq) => $rq->where('name',$v)));
    }

    protected function getModel()
    {
        return new User();
    }

    protected function getTableId(): string
    {
        return 'users-table';
    }
}
