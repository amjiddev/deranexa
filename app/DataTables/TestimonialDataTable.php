<?php

namespace App\DataTables;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Builder;

class TestimonialDataTable extends DataTableBase
{
    protected function applyColumns($dataTable)
    {
        return $dataTable
            ->setRowId('id')
            ->addColumn('checkbox', fn($r) => '<input type="checkbox" class="row-check form-check-input" value="'.$r->id.'">')
            ->editColumn('customer_name', fn($r) => '<div class="fw-600" style="color:var(--dn-text)">'.$r->customer_name.'</div><div class="text-muted" style="font-size:0.75rem">'.$r->title.' @ '.($r->company ?? '—').'</div>')
            ->editColumn('rating', fn($r) => str_repeat('<i class="fas fa-star text-gold" style="font-size:0.75rem"></i>',(int)$r->rating))
            ->editColumn('review',  fn($r) => str($r->review)->limit(80))
            ->editColumn('status', fn($r) => '<span class="status-badge status-'.$r->status.'">'.ucfirst($r->status).'</span>')
            ->addColumn('actions', fn($r) => view('admin.partials.dt-actions', [
                'row'    => $r,
                'edit'   => route('admin.testimonials.edit',   $r->id),
                'show'   => route('admin.testimonials.show',   $r->id),
                'delete' => route('admin.testimonials.destroy',$r->id),
            ])->render())
            ->rawColumns(['checkbox','customer_name','rating','status','actions']);
    }

    protected function getColumns(): array
    {
        return ['', 'Customer', 'Rating', 'Status', 'Actions'];
    }

    protected function getResponseColumnNames(): array
    {
        return ['checkbox', 'customer_name', 'rating', 'status', 'actions'];
    }

    public function query(mixed $model): Builder
    {
        return $model->newQuery()->when(request('status'), fn($q,$v) => $q->where('status',$v));
    }

    protected function getModel()
    {
        return new Testimonial();
    }

    protected function getTableId(): string
    {
        return 'testimonials-table';
    }
}
