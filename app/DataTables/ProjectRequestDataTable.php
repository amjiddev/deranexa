<?php

namespace App\DataTables;

use App\Models\ProjectRequest;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;

class ProjectRequestDataTable extends DataTableBase
{
    protected function applyColumns($dataTable)
    {
        return $dataTable
            ->setRowId('id')
            ->addColumn('checkbox', fn($r) => '<input type="checkbox" class="row-check form-check-input" value="'.$r->id.'">')
            ->addColumn('name', function (ProjectRequest $model) {
                $seen = $model->seen_at ? '<i class="fas fa-check-circle" style="color: #22c55e; margin-left: 0.5rem;"></i>' : '<i class="fas fa-circle" style="color: #fbbf24; margin-left: 0.5rem;"></i>';
                return '<strong>' . ($model->name ?? 'N/A') . '</strong>' . $seen . '<br><small style="color: var(--dn-text-muted);">' . ($model->email ?? 'N/A') . '</small>';
            })
            ->addColumn('project', function (ProjectRequest $model) {
                return '<strong>' . ($model->company ?? 'N/A') . '</strong><br><small style="color: var(--dn-text-muted);">' . \Str::limit($model->project_description ?? 'N/A', 50) . '</small>';
            })
            ->addColumn('budget', function (ProjectRequest $model) {
                $budgets = [
                    'under_5k' => 'Under $5K',
                    '5k_10k' => '$5K-$10K',
                    '10k_25k' => '$10K-$25K',
                    '25k_50k' => '$25K-$50K',
                    '50k_plus' => '$50K+',
                    'low' => '$5K-$10K',
                    'medium' => '$10K-$50K',
                    'high' => '$50K+',
                ];
                return $budgets[$model->budget_range] ?? ($model->budget_range ?? 'N/A');
            })
            ->addColumn('status', function (ProjectRequest $model) {
                // Show "New" badge if unseen, otherwise show the actual status
                // Safely check if the model has seen_at attribute (column might not exist yet if migration hasn't run)
                try {
                    if (method_exists($model, 'isUnseen') && $model->isUnseen()) {
                        return '<span class="badge badge-info">New</span>';
                    }
                } catch (\Exception $e) {
                    // Column might not exist yet
                }
                
                $badgeClass = match($model->status) {
                    'quoted' => 'badge-success',
                    'in_review' => 'badge-warning',
                    'accepted' => 'badge-success',
                    'rejected' => 'badge-danger',
                    'reviewing' => 'badge-warning',
                    default => 'badge-info',
                };
                $label = match($model->status) {
                    'in_review' => 'In Review',
                    'reviewing' => 'Reviewing',
                    default => ucfirst(str_replace('_', ' ', $model->status ?? 'new')),
                };
                return '<span class="badge ' . $badgeClass . '">' . $label . '</span>';
            })
            ->addColumn('date', function (ProjectRequest $model) {
                return $model->created_at?->format('M d, Y H:i') ?? 'N/A';
            })
            ->addColumn('action', 'admin.inquiries.project.action')
            ->rawColumns(['checkbox', 'name', 'project', 'budget', 'status', 'date', 'action'])
            ->setRowId('id');
    }

    protected function getColumns(): array
    {
        return ['', 'Name/Email', 'Project', 'Budget', 'Status', 'Date', 'Actions'];
    }

    protected function getResponseColumnNames(): array
    {
        return ['checkbox', 'name', 'project', 'budget', 'status', 'date', 'action'];
    }

    public function query(mixed $model): QueryBuilder
    {
        return $model->newQuery();
    }

    protected function getModel()
    {
        return new ProjectRequest();
    }

    protected function getTableId(): string
    {
        return 'project-requests-table';
    }
}
