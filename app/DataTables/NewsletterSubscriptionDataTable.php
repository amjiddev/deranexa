<?php

namespace App\DataTables;

use App\Models\NewsletterSubscription;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;

class NewsletterSubscriptionDataTable extends DataTableBase
{
    protected function applyColumns($dataTable)
    {
        return $dataTable
            ->setRowId('id')
            ->addColumn('checkbox', fn($r) => '<input type="checkbox" class="row-check form-check-input" value="'.$r->id.'">')
            ->addColumn('email', function (NewsletterSubscription $model) {
                return '<strong>' . $model->email . '</strong>';
            })
            ->addColumn('subscribed_at', function (NewsletterSubscription $model) {
                return $model->subscribed_at ? $model->subscribed_at->format('M d, Y H:i') : '<span class="text-muted">-</span>';
            })
            ->addColumn('status', function (NewsletterSubscription $model) {
                $badgeClass = $model->status === 'active' ? 'badge-success' : 'badge-secondary';
                return '<span class="badge ' . $badgeClass . '">' . ucfirst($model->status) . '</span>';
            })
            ->addColumn('created_at', function (NewsletterSubscription $model) {
                return $model->created_at->format('M d, Y H:i');
            })
            ->addColumn('action', 'admin.inquiries.newsletter.action')
            ->rawColumns(['checkbox', 'email', 'subscribed_at', 'status', 'created_at', 'action'])
            ->setRowId('id');
    }

    protected function getColumns(): array
    {
        return ['', 'Email', 'Subscribed Date', 'Status', 'Created At', 'Actions'];
    }

    protected function getResponseColumnNames(): array
    {
        return ['checkbox', 'email', 'subscribed_at', 'status', 'created_at', 'action'];
    }

    public function query(mixed $model): QueryBuilder
    {
        $query = $model->newQuery();

        // Apply search
        if ($search = request('search')['value'] ?? null) {
            $query->search($search);
        }

        // Apply status filter
        if ($status = request('status')) {
            if ($status === 'active') {
                $query->active();
            } elseif ($status === 'inactive') {
                $query->inactive();
            }
        }

        // Apply sort filter
        if ($sort = request('sort')) {
            if ($sort === 'newest') {
                $query->newest();
            } elseif ($sort === 'oldest') {
                $query->oldest();
            }
        }

        return $query->orderBy('created_at', 'desc');
    }

    protected function getModel()
    {
        return new NewsletterSubscription();
    }

    protected function getTableId(): string
    {
        return 'newsletter-subscriptions-table';
    }
}
