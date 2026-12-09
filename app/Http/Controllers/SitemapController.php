<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\CaseStudy;
use App\Models\Service;
use App\Models\SitemapEntry;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Generate XML sitemap
     */
    public function index(): Response
    {
        $managedEntries = SitemapEntry::where('is_active', true)
            ->orderBy('id')
            ->get()
            ->map(fn (SitemapEntry $entry) => [
                'url' => str_starts_with($entry->url, '/') ? url($entry->url) : $entry->url,
                'priority' => $entry->priority,
                'changefreq' => $entry->changefreq,
                'lastmod' => $entry->lastmod?->toAtomString(),
                'images' => collect($entry->images ?? [])
                    ->map(fn (string $image) => str_starts_with($image, '/') ? url($image) : $image)
                    ->all(),
            ]);

        $services = Service::where('status', 'active')
            ->select(['slug', 'updated_at'])
            ->orderByDesc('created_at')
            ->get()
            ->map(fn ($service) => [
                'url' => route('service.detail', $service->slug),
                'priority' => 0.8,
                'changefreq' => 'monthly',
                'lastmod' => $service->updated_at->toAtomString(),
            ]);

        $portfolios = CaseStudy::where('status', 'active')
            ->select(['slug', 'updated_at'])
            ->orderByDesc('created_at')
            ->get()
            ->map(fn ($caseStudy) => [
                'url' => route('portfolio.detail', $caseStudy->slug),
                'priority' => 0.7,
                'changefreq' => 'weekly',
                'lastmod' => $caseStudy->updated_at->toAtomString(),
            ]);

        $blogs = Blog::published()
            ->select(['id', 'slug', 'updated_at', 'created_at', 'content'])
            ->orderByDesc('created_at')
            ->orderBy('id')
            ->get()
            ->unique(fn (Blog $blog) => hash('sha256', str_replace(["\r\n", "\r"], "\n", $blog->content)))
            ->map(fn ($blog) => [
                'url' => route('blog.detail', $blog->slug),
                'priority' => 0.7,
                'changefreq' => 'weekly',
                'lastmod' => $blog->updated_at->toAtomString(),
            ]);

        $caseStudies = CaseStudy::where('status', 'active')
            ->select(['slug', 'updated_at'])
            ->orderByDesc('created_at')
            ->get()
            ->map(fn ($caseStudy) => [
                'url' => route('case-studies.show', $caseStudy->slug),
                'priority' => 0.7,
                'changefreq' => 'monthly',
                'lastmod' => $caseStudy->updated_at->toAtomString(),
            ]);

        $managedUrls = $managedEntries->pluck('url')->all();
        $dynamicEntries = $services
            ->concat($portfolios)
            ->concat($blogs)
            ->concat($caseStudies)
            ->reject(fn (array $entry) => in_array($entry['url'], $managedUrls, true));

        $urls = $managedEntries->concat($dynamicEntries)->all();

        return response()
            ->view('sitemap', compact('urls'))
            ->header('Content-Type', 'application/xml')
            ->header('Cache-Control', 'public, max-age=3600');
    }

    /**
     * Generate sitemap index (for large sites)
     */
    public function index_large(): Response
    {
        try {
            $sitemaps = [
                ['url' => url('/sitemap-static.xml'), 'lastmod' => now()->toAtomString()],
                ['url' => url('/sitemap-services.xml'), 'lastmod' => Service::max('updated_at')?->toAtomString() ?? now()->toAtomString()],
                ['url' => url('/sitemap-portfolio.xml'), 'lastmod' => CaseStudy::max('updated_at')?->toAtomString() ?? now()->toAtomString()],
                ['url' => url('/sitemap-blog.xml'), 'lastmod' => Blog::max('updated_at')?->toAtomString() ?? now()->toAtomString()],
                ['url' => url('/sitemap-case-studies.xml'), 'lastmod' => CaseStudy::max('updated_at')?->toAtomString() ?? now()->toAtomString()],
            ];

            return response()
                ->view('sitemap-index', compact('sitemaps'))
                ->header('Content-Type', 'application/xml');
        } catch (\Exception $e) {
            \Log::error('Sitemap index generation error: '.$e->getMessage());
            throw $e;
        }
    }
}
