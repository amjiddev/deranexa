<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\CaseStudy;
use Illuminate\Http\RedirectResponse;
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
    public function show(string $slug): View|RedirectResponse
    {
        // Legacy 301: the Delhi Hair Salon case study used to live under
        // the misspelt slug "dehli-hair-saloon-…". The slug was renamed in
        // the database (see migration 2026_12_09_000003) to
        // "delhi-hair-salon-…", so BOTH misspellings must be corrected:
        // "dehli-" -> "delhi-" AND "-saloon-" -> "-salon-".
        // (Correcting only "dehli-" leaves "delhi-hair-saloon-…", which
        // does not exist, so the old URL 404s instead of redirecting.)
        if (str_starts_with($slug, 'dehli-')) {
            $correctedSlug = str_replace(
                ['dehli-', '-saloon-'],
                ['delhi-', '-salon-'],
                $slug
            );

            if (CaseStudy::active()->where('slug', $correctedSlug)->exists()) {
                return redirect()->route('case-studies.show', $correctedSlug, 301);
            }
        }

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
