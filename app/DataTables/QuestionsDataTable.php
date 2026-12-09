<?php

namespace App\DataTables;

use App\Models\Question;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;

class QuestionsDataTable extends DataTableBase
{
    protected function applyColumns($dataTable)
    {
        return $dataTable
            ->setRowId('id')
            ->addColumn('checkbox', fn($r) => '<input type="checkbox" class="row-check form-check-input" value="'.$r->id.'">')
            ->addColumn('name', function (Question $model) {
                $seen = $model->seen_at ? '<i class="fas fa-check-circle" style="color: #22c55e; margin-left: 0.5rem;"></i>' : '<i class="fas fa-circle" style="color: #fbbf24; margin-left: 0.5rem;"></i>';
                return '<strong>' . $model->name . '</strong>' . $seen . '<br><small style="color: var(--dn-text-muted);">' . $model->email . '</small>';
            })
            ->addColumn('question', function (Question $model) {
                return '<small style="color: var(--dn-text-muted);">' . \Str::limit($model->question, 80) . '</small>';
            })
            ->addColumn('status', function (Question $model) {
                $badgeClass = $model->status === 'answered' ? 'badge-success' : 'badge-warning';
                return '<span class="badge ' . $badgeClass . '">' . ucfirst($model->status) . '</span>';
            })
            ->addColumn('date', function (Question $model) {
                return $model->created_at->format('M d, Y H:i');
            })
            ->addColumn('action', fn($r) => view('admin.inquiries.questions.action', ['model' => $r])->render())
            ->rawColumns(['checkbox', 'name', 'question', 'status', 'date', 'action']);
    }

    protected function getColumns(): array
    {
        return ['', 'Name/Email', 'Question', 'Status', 'Date', 'Actions'];
    }

    protected function getResponseColumnNames(): array
    {
        return ['checkbox', 'name', 'question', 'status', 'date', 'action'];
    }

    public function query(mixed $model): QueryBuilder
    {
        return $model->newQuery();
    }

    protected function getModel()
    {
        return new Question();
    }

    protected function getTableId(): string
    {
        return 'questions-table';
    }
}
