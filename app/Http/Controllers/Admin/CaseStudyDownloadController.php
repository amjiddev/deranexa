<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\CaseStudyDownloadDataTable;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class CaseStudyDownloadController extends Controller
{
    public function index(CaseStudyDownloadDataTable $dt): View|JsonResponse
    {
        return $dt->render('admin.case-study-downloads.index');
    }
}
