<?php

namespace App\DataTables;

use App\Models\Service;
use Illuminate\Database\Eloquent\Builder;

class ServicesDataTable extends DataTableBase
{
    protected function applyColumns($dataTable)
    {
        return $dataTable
            ->setRowId('id')
            ->addColumn('checkbox', fn($row) => '<input type="checkbox" class="row-check form-check-input" value="'.$row->id.'">')
            ->editColumn('title', fn($row) => '
                <div class="d-flex align-items-center gap-2">
                    <div><div class="fw-600" style="color:var(--dn-text)">'.$row->title.'</div>
                    <div class="text-muted" style="font-size:0.75rem">'.$row->slug.'</div></div>
                </div>')
            ->editColumn('show_on_landing', fn($row) =>
                $row->show_on_landing
                    ? '<span class="status-badge status-active"><i class="fas fa-check-circle"></i> Yes</span>'
                    : '<span class="status-badge status-inactive"><i class="fas fa-times-circle"></i> No</span>'
            )
            ->editColumn('status', fn($row) =>
                '<span class="status-badge status-'.$row->status.'">'.ucfirst($row->status).'</span>'
            )
            ->editColumn('order', fn($row) => '<span class="badge-gold">'.$row->order.'</span>')
            ->editColumn('created_at', fn($row) => $row->created_at->format('M d, Y'))
            ->addColumn('sub_services', fn($row) => '<span class="badge-gold">'.$row->sub_services_count.'</span>')
            ->addColumn('actions', function ($row) {
                $edit   = route('admin.services.edit',   $row->id);
                $show   = route('admin.services.show',   $row->id);
                $delete = route('admin.services.destroy',$row->id);
                return view('admin.partials.dt-actions', compact('edit','show','delete','row'))->render();
            })
            ->filterColumn('title', fn($q, $k) => $q->where('title','like',"%$k%")->orWhere('slug','like',"%$k%"))
            ->rawColumns(['checkbox','title','show_on_landing','status','order','sub_services','actions']);
    }

    protected function getColumns(): array
    {
        return ['', 'Service', 'On Landing', 'Status', 'Order', 'Sub-Services', 'Actions'];
    }

    protected function getResponseColumnNames(): array
    {
        return ['checkbox', 'title', 'show_on_landing', 'status', 'order', 'sub_services', 'actions'];
    }

    public function query(mixed $model): Builder
    {
        return $model->newQuery()
            ->withCount('subServices')
            ->when(request('status'),       fn($q,$v) => $q->where('status',$v))
            ->when(request('show_landing'), fn($q,$v) => $q->where('show_on_landing',$v === '1'));
    }

    protected function getModel()
    {
        return new Service();
    }

    protected function getTableId(): string
    {
        return 'services-table';
    }
}
