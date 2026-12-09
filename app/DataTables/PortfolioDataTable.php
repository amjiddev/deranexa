<?php

namespace App\DataTables;

use App\Models\Portfolio;
use Illuminate\Database\Eloquent\Builder;

class PortfolioDataTable extends DataTableBase
{
    protected function applyColumns($dataTable)
    {
        return $dataTable
            ->setRowId('id')
            ->addColumn('checkbox', fn($r) => '<input type="checkbox" class="row-check form-check-input" value="'.$r->id.'">')
            ->editColumn('title', fn($r) => '<div class="fw-600" style="color:var(--dn-text)">'.str($r->title)->limit(55).'</div><div class="text-muted" style="font-size:0.75rem">'.$r->slug.'</div>')
            ->addColumn('category', fn($r) => $r->category?->name ?? '—')
            ->addColumn('gallery', fn($r) => '<span class="badge" style="background-color:rgba(201,169,110,0.2);color:var(--dn-gold)">'.count($r->getGalleryImages()).' images</span>')
            ->editColumn('status', fn($r) => '<span class="status-badge status-'.$r->status.'">'.ucfirst($r->status).'</span>')
            ->addColumn('actions', fn($r) => view('admin.partials.dt-actions', [
                'row'    => $r,
                'edit'   => route('admin.portfolio.edit',   $r->id),
                'show'   => route('admin.portfolio.show',   $r->id),
                'delete' => route('admin.portfolio.destroy',$r->id),
            ])->render())
            ->rawColumns(['checkbox','title','category','gallery','status','actions']);
    }

    protected function getColumns(): array
    {
        return ['', 'Portfolio Item', 'Category', 'Gallery', 'Status', 'Actions'];
    }

    protected function getResponseColumnNames(): array
    {
        return ['checkbox', 'title', 'category', 'gallery', 'status', 'actions'];
    }

    public function query(mixed $model): Builder
    {
        return $model->newQuery()
            ->with('category')
            ->when(request('status'),   fn($q,$v) => $q->where('status',$v))
            ->when(request('category'), fn($q,$v) => $q->where('category_id',$v));
    }

    protected function getModel()
    {
        return new Portfolio();
    }

    protected function getTableId(): string
    {
        return 'portfolio-table';
    }
}
