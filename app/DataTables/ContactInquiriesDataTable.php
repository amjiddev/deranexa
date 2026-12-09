<?php

namespace App\DataTables;

use App\Models\ContactInquiry;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;

class ContactInquiriesDataTable extends DataTableBase
{
    protected function applyColumns($dataTable)
    {
        return $dataTable
            ->setRowId('id')
            ->addColumn('checkbox', fn($r) => '<input type="checkbox" class="row-check form-check-input" value="'.$r->id.'">')
            ->addColumn('name', function (ContactInquiry $model) {
                $status = $model->status === 'unread' ? '<i class="fas fa-circle" style="color: #fbbf24; margin-left: 0.5rem;"></i>' : '<i class="fas fa-check-circle" style="color: #22c55e; margin-left: 0.5rem;"></i>';
                return '<strong>' . $model->getFullName() . '</strong>' . $status . '<br><small style="color: var(--dn-text-muted);">' . $model->email . '</small>';
            })
            ->addColumn('message', function (ContactInquiry $model) {
                return '<small style="color: var(--dn-text-muted);">' . \Str::limit($model->message, 80) . '</small>';
            })
            ->addColumn('subscribed', function (ContactInquiry $model) {
                if ($model->email_subscribed) {
                    return '<span class="badge badge-success"><i class="fas fa-check me-1"></i>Subscribed</span>';
                } else {
                    return '<span class="badge badge-secondary"><i class="fas fa-times me-1"></i>Not Subscribed</span>';
                }
            })
            ->addColumn('status', function (ContactInquiry $model) {
                $badgeClass = match($model->status) {
                    'read' => 'badge-success',
                    'unread' => 'badge-warning',
                    'resolved' => 'badge-success',
                    default => 'badge-info',
                };
                return '<span class="badge ' . $badgeClass . '">' . ucfirst($model->status) . '</span>';
            })
            ->addColumn('date', function (ContactInquiry $model) {
                return $model->created_at->format('M d, Y H:i');
            })
            ->addColumn('action', 'admin.inquiries.contact.action')
            ->rawColumns(['checkbox', 'name', 'message', 'subscribed', 'status', 'date', 'action'])
            ->setRowId('id');
    }

    protected function getColumns(): array
    {
        return ['', 'Name/Email', 'Message', 'Newsletter', 'Status', 'Date', 'Actions'];
    }

    protected function getResponseColumnNames(): array
    {
        return ['checkbox', 'name', 'message', 'subscribed', 'status', 'date', 'action'];
    }

    public function query(mixed $model): QueryBuilder
    {
        return $model->newQuery();
    }

    protected function getModel()
    {
        return new ContactInquiry();
    }

    protected function getTableId(): string
    {
        return 'contact-inquiries-table';
    }
}
