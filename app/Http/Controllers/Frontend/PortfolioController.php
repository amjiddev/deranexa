<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\CaseStudy;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    /**
     * Display all portfolio items (using case studies).
     */
    public function index(): View
    {
        // Get case studies paginated
        $portfolios = CaseStudy::active()
            ->select(['id', 'title', 'slug', 'description', 'thumbnail', 'industry', 'website_url'])
            ->paginate(8);

        // Get unique industries for filtering
        $categories = CaseStudy::active()
            ->distinct()
            ->pluck('industry')
            ->filter()
            ->values();

        return view('frontend.portfolio', compact('portfolios', 'categories'));
    }

    /**
     * Display portfolio items by industry.
     */
    public function byCategory(string $industry): View
    {
        // Get case studies filtered by industry
        $portfolios = CaseStudy::byIndustry($industry)
            ->active()
            ->select(['id', 'title', 'slug', 'description', 'thumbnail', 'industry', 'website_url'])
            ->paginate(8);

        // Get unique industries for filtering
        $categories = CaseStudy::active()
            ->distinct()
            ->pluck('industry')
            ->filter()
            ->values();

        return view('frontend.portfolio', compact('portfolios', 'categories'));
    }

    /**
     * Display a single portfolio item detail page.
     */
    public function show(string $slug): View
    {
        $portfolio = CaseStudy::where('slug', $slug)
            ->active()
            ->firstOrFail();

        // Get related case studies from the same industry
        $relatedPortfolios = CaseStudy::where('industry', $portfolio->industry)
            ->where('id', '!=', $portfolio->id)
            ->active()
            ->limit(3)
            ->get();

        return view('frontend.portfolio-detail', compact('portfolio', 'relatedPortfolios'));
    }
}
