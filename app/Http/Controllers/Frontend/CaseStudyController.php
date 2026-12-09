<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\CaseStudy;
use Illuminate\View\View;

class CaseStudyController extends Controller
{
    /**
     * Display all case studies.
     */
    public function index(): View
    {
        $industries = CaseStudy::active()
            ->distinct()
            ->pluck('industry')
            ->filter()
            ->sort()
            ->values();

        $caseStudies = CaseStudy::active()
            ->when(request('industry'), fn($q) => $q->where('industry', request('industry')))
            ->when(request('search'), fn($q) => $q->search(request('search')))
            ->latest('created_at')
            ->paginate(9);

        return view('frontend.case-studies.index', compact('caseStudies', 'industries'));
    }

    /**
     * Display single case study.
     */
    public function show(string $slug): View
    {
        $caseStudy = CaseStudy::active()
            ->where('slug', $slug)
            ->with('downloads')
            ->firstOrFail();

        $relatedCaseStudies = CaseStudy::active()
            ->when($caseStudy->industry, fn($q) => $q->where('industry', $caseStudy->industry))
            ->where('id', '!=', $caseStudy->id)
            ->latest('created_at')
            ->limit(3)
            ->get();

        return view('frontend.case-studies.show', compact('caseStudy', 'relatedCaseStudies'));
    }
}
