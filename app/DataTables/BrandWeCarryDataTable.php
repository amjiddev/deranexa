<?php

namespace App\DataTables;

use App\Models\BrandWeCarry;
use Illuminate\Database\Eloquent\Builder;

class BrandWeCarryDataTable extends DataTableBase
{
    protected function applyColumns($dataTable)
    {
        return $dataTable
            ->setRowId('id')
            ->addColumn('checkbox', fn($r) => '<input type="checkbox" class="row-check form-check-input" value="'.$r->id.'">')
            ->editColumn('brand_name', fn($r) => '<div class="fw-600" style="color:var(--dn-text)">'.$r->brand_name.'</div>'.($r->website_url ? '<a href="'.$r->website_url.'" target="_blank" class="text-gold-muted" style="font-size:0.75rem">'.$r->website_url.'</a>' : ''))
            ->editColumn('status', fn($r) => '<span class="status-badge status-'.$r->status.'">'.ucfirst($r->status).'</span>')
            ->addColumn('actions', fn($r) => view('admin.partials.dt-actions', [
                'row'    => $r,
                'edit'   => route('admin.brands.edit',   $r->id),
                'show'   => route('admin.brands.show',   $r->id),
                'delete' => route('admin.brands.destroy',$r->id),
            ])->render())
            ->rawColumns(['checkbox','brand_name','status','actions']);
    }

    protected function getColumns(): array
    {
        return ['', 'Brand', 'Status', 'Actions'];
    }

    protected function getResponseColumnNames(): array
    {
        return ['checkbox', 'brand_name', 'status', 'actions'];
    }

    public function query(mixed $model): Builder
    {
        return $model->newQuery()->when(request('status'), fn($q,$v) => $q->where('status',$v));
    }

    protected function getModel()
    {
        return new BrandWeCarry();
    }

    protected function getTableId(): string
    {
        return 'brands-table';
    }
}
