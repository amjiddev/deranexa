<?php
namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\CaseStudy;
use App\Models\Service;
use Illuminate\View\View;

class SitemapControllerNew extends Controller
{
    public function index(): View
    {
        $static_pages = [
            ['url' => route('home'), 'priority' => 1.0, 'changefreq' => 'weekly'],
            ['url' => route('about'), 'priority' => 0.9, 'changefreq' => 'monthly'],
            ['url' => route('services'), 'priority' => 0.9, 'changefreq' => 'weekly'],
            ['url' => route('portfolio.index'), 'priority' => 0.8, 'changefreq' => 'weekly'],
            ['url' => route('blog.index'), 'priority' => 0.8, 'changefreq' => 'daily'],
            ['url' => route('case-studies.index'), 'priority' => 0.8, 'changefreq' => 'weekly'],
            ['url' => route('contact.index'), 'priority' => 0.7, 'changefreq' => 'monthly'],
            ['url' => route('legal.privacy-policy'), 'priority' => 0.5, 'changefreq' => 'yearly'],
            ['url' => route('legal.terms-and-conditions'), 'priority' => 0.5, 'changefreq' => 'yearly'],
            ['url' => route('legal.disclaimer'), 'priority' => 0.5, 'changefreq' => 'yearly'],
        ];

        $services = Service::where('status', 'active')->orderBy('created_at', 'desc')->get()->map(fn($s) => ['url' => route('service.detail', $s->slug), 'priority' => 0.8, 'changefreq' => 'monthly', 'lastmod' => $s->updated_at->toAtomString()])->toArray();

        $portfolios = CaseStudy::where('status', 'active')->orderBy('created_at', 'desc')->get()->map(fn($c) => ['url' => route('case-studies.show', $c->slug), 'priority' => 0.7, 'changefreq' => 'weekly', 'lastmod' => $c->updated_at->toAtomString()])->toArray();

        $blogs = Blog::published()->orderBy('created_at', 'desc')->get()->map(fn($b) => ['url' => route('blog.detail', $b->slug), 'priority' => 0.7, 'changefreq' => 'weekly', 'lastmod' => $b->updated_at->toAtomString()])->toArray();

        $caseStudies = CaseStudy::where('status', 'active')->orderBy('created_at', 'desc')->get()->map(fn($c) => ['url' => route('case-studies.show', $c->slug), 'priority' => 0.7, 'changefreq' => 'monthly', 'lastmod' => $c->updated_at->toAtomString()])->toArray();

        $urls = array_merge($static_pages, $services, $portfolios, $blogs, $caseStudies);

        return response()->view('sitemap', compact('urls'))->header('Content-Type', 'application/xml');
    }
}
