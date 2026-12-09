<?php

namespace App\DataTables;

use App\Models\CaseStudyDownload;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;

class CaseStudyDownloadDataTable extends DataTableBase
{
    protected function applyColumns($dataTable)
    {
        return $dataTable
            ->setRowId('id')
            ->addColumn('case_study', function (CaseStudyDownload $model) {
                if ($model->caseStudy) {
                    return '<strong>' . $model->caseStudy->title . '</strong><br><small style="color: var(--dn-text-muted);">' . $model->caseStudy->slug . '</small>';
                }
                return '<small style="color: var(--dn-text-muted);">Deleted Case Study</small>';
            })
            ->addColumn('device', function (CaseStudyDownload $model) {
                return $model->getDeviceType();
            })
            ->addColumn('browser', function (CaseStudyDownload $model) {
                return $model->getBrowserName();
            })
            ->addColumn('ip_address', function (CaseStudyDownload $model) {
                return '<code>' . $model->ip_address . '</code>';
            })
            ->addColumn('date', function (CaseStudyDownload $model) {
                return $model->downloaded_at?->format('M d, Y H:i') ?? $model->created_at->format('M d, Y H:i');
            })
            ->rawColumns(['case_study', 'device', 'browser', 'ip_address', 'date'])
            ->setRowId('id');
    }

    protected function getColumns(): array
    {
        return ['Case Study', 'Device', 'Browser', 'IP Address', 'Date'];
    }

    protected function getResponseColumnNames(): array
    {
        return ['case_study', 'device', 'browser', 'ip_address', 'date'];
    }

    public function query(mixed $model): QueryBuilder
    {
        return $model->with('caseStudy')->orderByDesc('downloaded_at')->newQuery();
    }

    protected function getModel()
    {
        return new CaseStudyDownload();
    }

    protected function getTableId(): string
    {
        return 'case-study-downloads-table';
    }
}
