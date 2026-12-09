<?php

namespace App\DataTables;

use App\Models\Blog;
use Illuminate\Database\Eloquent\Builder;

class BlogDataTable extends DataTableBase
{
    protected function applyColumns($dataTable)
    {
        return $dataTable
            ->setRowId('id')
            ->addColumn('checkbox', fn($r) => '<input type="checkbox" class="row-check form-check-input" value="'.$r->id.'">')
            ->editColumn('title', fn($r) => '<div class="fw-600" style="color:var(--dn-text)">'.str($r->title)->limit(55).'</div><div class="text-muted" style="font-size:0.75rem">'.$r->slug.'</div>')
            ->addColumn('category', fn($r) => $r->category?->name ?? '—')
            ->addColumn('author',   fn($r) => $r->author?->name ?? '—')
            ->editColumn('published_date', fn($r) => $r->published_date?->format('M d, Y') ?? '—')
            ->editColumn('status', fn($r) => '<span class="status-badge status-'.$r->status.'">'.ucfirst($r->status).'</span>')
            ->addColumn('actions', fn($r) => view('admin.partials.dt-actions', [
                'row'    => $r,
                'edit'   => route('admin.blog.edit',   $r->id),
                'show'   => route('admin.blog.show',   $r->id),
                'delete' => route('admin.blog.destroy',$r->id),
            ])->render())
            ->rawColumns(['checkbox','title','status','actions']);
    }

    protected function getColumns(): array
    {
        return ['', 'Post', 'Category', 'Author', 'Published', 'Status', 'Actions'];
    }

    protected function getResponseColumnNames(): array
    {
        return ['checkbox', 'title', 'category', 'author', 'published_date', 'status', 'actions'];
    }

    public function query(mixed $model): Builder
    {
        return $model->newQuery()->with(['category','author'])
            ->when(request('status'),      fn($q,$v) => $q->where('status',$v))
            ->when(request('category_id'), fn($q,$v) => $q->where('category_id',$v))
            ->when(request('date_from'),   fn($q,$v) => $q->whereDate('published_date','>=',$v))
            ->when(request('date_to'),     fn($q,$v) => $q->whereDate('published_date','<=',$v));
    }

    protected function getModel()
    {
        return new Blog();
    }

    protected function getTableId(): string
    {
        return 'blog-table';
    }
}
