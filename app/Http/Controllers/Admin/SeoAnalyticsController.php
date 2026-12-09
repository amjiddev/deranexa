<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\CaseStudy;
use App\Models\GeneralSetting;
use App\Models\Service;
use App\Models\SitemapEntry;
use App\Support\RobotsTxtAnalyzer;
use DOMDocument;
use DOMXPath;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;
use JsonException;

class SeoAnalyticsController extends Controller
{
    private const HOMEPAGE_CACHE_KEY = 'seo_analytics.public_homepage';

    public function index(): View
    {
        $settings = GeneralSetting::getInstance();

        $contentTypes = [
            [
                'label' => 'Published blog posts',
                'query' => fn (): Builder => Blog::published(),
                'edit_route' => 'admin.blog.edit',
            ],
            [
                'label' => 'Active services',
                'query' => fn (): Builder => Service::active(),
                'edit_route' => 'admin.services.edit',
            ],
            [
                'label' => 'Active case studies',
                'query' => fn (): Builder => CaseStudy::active(),
                'edit_route' => 'admin.case-studies.edit',
            ],
        ];

        $contentStats = [];
        $itemsNeedingAttention = collect();

        foreach ($contentTypes as $contentType) {
            $query = $contentType['query'];
            $stats = $query()
                ->selectRaw('COUNT(*) as total')
                ->selectRaw("SUM(CASE WHEN TRIM(COALESCE(meta_title, '')) = '' THEN 1 ELSE 0 END) as missing_titles")
                ->selectRaw("SUM(CASE WHEN TRIM(COALESCE(meta_description, '')) = '' THEN 1 ELSE 0 END) as missing_descriptions")
                ->selectRaw("SUM(CASE WHEN TRIM(COALESCE(meta_title, '')) != '' AND TRIM(COALESCE(meta_description, '')) != '' THEN 1 ELSE 0 END) as complete")
                ->first();

            $contentStats[] = [
                'label' => $contentType['label'],
                'total' => (int) $stats->total,
                'missing_titles' => (int) $stats->missing_titles,
                'missing_descriptions' => (int) $stats->missing_descriptions,
                'complete' => (int) $stats->complete,
            ];

            $items = $query()
                ->where(function (Builder $builder): void {
                    $builder->whereNull('meta_title')
                        ->orWhereRaw("TRIM(COALESCE(meta_title, '')) = ''")
                        ->orWhereNull('meta_description')
                        ->orWhereRaw("TRIM(COALESCE(meta_description, '')) = ''");
                })
                ->select(['id', 'title', 'meta_title', 'meta_description'])
                ->limit(8)
                ->get()
                ->map(function ($item) use ($contentType): array {
                    $issues = [];

                    if (trim((string) $item->meta_title) === '') {
                        $issues[] = 'Missing meta title';
                    }

                    if (trim((string) $item->meta_description) === '') {
                        $issues[] = 'Missing meta description';
                    }

                    return [
                        'title' => $item->title,
                        'issues' => $issues,
                        'edit_url' => route($contentType['edit_route'], $item),
                    ];
                });

            $itemsNeedingAttention = $itemsNeedingAttention->concat($items);
        }

        $totalPages = array_sum(array_column($contentStats, 'total'));
        $completePages = array_sum(array_column($contentStats, 'complete'));
        $settingsRow = GeneralSetting::query()->first();
        $robotsTxt = $settingsRow?->robots_txt ?? config('robots.default_content', '');
        $homepage = Cache::remember(
            self::HOMEPAGE_CACHE_KEY,
            now()->addMinutes(5),
            fn (): array => $this->fetchPublicPage(url('/'))
        );
        $homepageXPath = $homepage['ok'] ? $this->parseHtml($homepage['body']) : null;
        $robotsBlocksAllCrawlers = RobotsTxtAnalyzer::blocksAllCrawlers($robotsTxt);
        $robotsReason = $robotsBlocksAllCrawlers
            ? 'The User-agent: * group contains Disallow: /, which blocks all crawlers.'
            : 'The User-agent: * group has no Disallow: /; bot-specific blocks do not trigger this warning.';
        $analyticsId = $settings->google_analytics_id;
        $analyticsRendered = $homepage['ok'] && filled($analyticsId)
            && str_contains($homepage['body'], (string) $analyticsId);

        $technicalChecks = [
            $this->verificationCheck(
                'Google verification tag',
                $settings->google_site_verification,
                $homepageXPath,
                'google-site-verification',
                $homepage
            ),
            $this->verificationCheck(
                'Bing verification tag',
                $settings->bing_site_verification,
                $homepageXPath,
                'msvalidate.01',
                $homepage
            ),
            [
                'label' => 'Google Analytics',
                'status' => $this->configuredRenderedStatus($analyticsId, $analyticsRendered, $homepage['ok']),
                'reason' => $this->configuredRenderedReason(
                    $analyticsId,
                    $analyticsRendered,
                    $homepage['ok'],
                    'The saved measurement ID appears in the public homepage HTML.'
                ),
                'tone' => $this->configuredRenderedTone($analyticsId, $analyticsRendered, $homepage['ok']),
            ],
            [
                'label' => 'Microsoft Clarity',
                'status' => filled($settings->clarity_project_id) ? 'Saved' : 'Not configured',
                'reason' => filled($settings->clarity_project_id)
                    ? 'A Clarity project ID is saved in settings.'
                    : 'No Clarity project ID is saved.',
                'tone' => filled($settings->clarity_project_id) ? 'success' : 'warning',
            ],
            [
                'label' => 'Robots.txt',
                'status' => $robotsBlocksAllCrawlers ? 'Review crawl block' : 'No global crawl block',
                'reason' => $robotsReason,
                'tone' => $robotsBlocksAllCrawlers ? 'danger' : 'success',
                'url' => route('robots'),
            ],
            $this->llmsTxtCheck(url('/llms.txt'), filled($settings->llms_txt)),
            $this->publicEndpointCheck('ads.txt', url('/ads.txt')),
            $this->canonicalCheck($homepageXPath, $homepage),
            $this->jsonLdCheck($homepageXPath, $homepage, filled($settings->schema_markup)),
            $this->sitemapCheck(url('/sitemap.xml')),
            $this->noindexCheck($homepageXPath, $homepage),
        ];

        return view('admin.seo-analytics.index', [
            'contentStats' => $contentStats,
            'totalPages' => $totalPages,
            'completePages' => $completePages,
            'pagesNeedingMetadata' => $totalPages - $completePages,
            'itemsNeedingAttention' => $itemsNeedingAttention->take(20),
            'technicalChecks' => $technicalChecks,
            'activeSitemapEntries' => SitemapEntry::where('is_active', true)->count(),
        ]);
    }

    private function fetchPublicPage(string $url): array
    {
        try {
            $response = Http::connectTimeout(2)->timeout(3)->get($url);

            return [
                'ok' => $response->successful(),
                'status' => $response->status(),
                'body' => $response->body(),
                'headers' => $response->headers(),
                'reason' => $response->successful()
                    ? ''
                    : 'The public homepage returned HTTP '.$response->status().'.',
            ];
        } catch (ConnectionException) {
            return [
                'ok' => false,
                'status' => null,
                'body' => '',
                'headers' => [],
                'reason' => 'The public homepage could not be reached within the short timeout.',
            ];
        }
    }

    private function fetchPublicEndpoint(string $url): array
    {
        try {
            $response = Http::connectTimeout(2)->timeout(3)->get($url);

            return [
                'ok' => $response->successful(),
                'status' => $response->status(),
                'body' => $response->body(),
                'reason' => $response->successful()
                    ? ''
                    : 'The public endpoint returned HTTP '.$response->status().'.',
            ];
        } catch (ConnectionException) {
            return [
                'ok' => false,
                'status' => null,
                'body' => '',
                'reason' => 'The public endpoint could not be reached within the short timeout.',
            ];
        }
    }

    private function parseHtml(string $html): ?DOMXPath
    {
        if ($html === '') {
            return null;
        }

        $previousErrorMode = libxml_use_internal_errors(true);
        $document = new DOMDocument;
        $loaded = $document->loadHTML($html);
        libxml_clear_errors();
        libxml_use_internal_errors($previousErrorMode);

        return $loaded ? new DOMXPath($document) : null;
    }

    private function verificationCheck(
        string $label,
        ?string $savedValue,
        ?DOMXPath $xpath,
        string $metaName,
        array $homepage
    ): array {
        if (! filled($savedValue)) {
            return [
                'label' => $label,
                'status' => 'Not configured',
                'reason' => 'No verification value is saved.',
                'tone' => 'warning',
            ];
        }

        if (! $homepage['ok']) {
            return [
                'label' => $label,
                'status' => 'Check unavailable',
                'reason' => $homepage['reason'],
                'tone' => 'warning',
            ];
        }

        $rendered = $this->metaContentMatches($xpath, $metaName, $savedValue);

        return [
            'label' => $label,
            'status' => $rendered ? 'Installed' : 'Saved but not rendered',
            'reason' => $rendered
                ? 'The saved verification value is present in the public homepage meta tag.'
                : 'A value is saved, but its matching meta tag is absent from the public homepage.',
            'tone' => $rendered ? 'success' : 'warning',
        ];
    }

    private function metaContentMatches(?DOMXPath $xpath, string $name, string $value): bool
    {
        if (! $xpath) {
            return false;
        }

        $nodes = $xpath->query(
            '//meta[translate(normalize-space(@name), "ABCDEFGHIJKLMNOPQRSTUVWXYZ", "abcdefghijklmnopqrstuvwxyz") = "'
                .strtolower($name).'"]'
        );

        if (! $nodes) {
            return false;
        }

        foreach ($nodes as $node) {
            if (trim($node->attributes?->getNamedItem('content')?->nodeValue ?? '') === $value) {
                return true;
            }
        }

        return false;
    }

    private function configuredRenderedStatus(?string $savedValue, bool $rendered, bool $homepageAvailable): string
    {
        if (! filled($savedValue)) {
            return 'Not configured';
        }

        if (! $homepageAvailable) {
            return 'Check unavailable';
        }

        return $rendered ? 'Installed' : 'Saved but not rendered';
    }

    private function configuredRenderedReason(
        ?string $savedValue,
        bool $rendered,
        bool $homepageAvailable,
        string $renderedReason
    ): string {
        if (! filled($savedValue)) {
            return 'No measurement ID is saved.';
        }

        if (! $homepageAvailable) {
            return 'The public homepage could not be checked.';
        }

        return $rendered ? $renderedReason : 'A measurement ID is saved but absent from the public homepage HTML.';
    }

    private function configuredRenderedTone(?string $savedValue, bool $rendered, bool $homepageAvailable): string
    {
        if (! filled($savedValue) || ! $homepageAvailable) {
            return 'warning';
        }

        return $rendered ? 'success' : 'warning';
    }

    private function publicEndpointCheck(string $label, string $url): array
    {
        $endpoint = $this->fetchPublicEndpoint($url);
        $available = $endpoint['ok'] && $endpoint['status'] === 200;

        return [
            'label' => $label,
            'status' => $available ? 'HTTP 200' : 'Unavailable',
            'reason' => $available
                ? 'The public ads.txt endpoint returned HTTP 200.'
                : ($endpoint['reason'] ?: 'Expected HTTP 200, received HTTP '.$endpoint['status'].'.'),
            'tone' => $available ? 'success' : 'danger',
            'url' => $url,
        ];
    }

    private function llmsTxtCheck(string $url, bool $custom): array
    {
        $response = $this->fetchPublicEndpoint($url);
        $available = $response['status'] === 200 && trim($response['body']) !== '';
        $source = $custom ? 'Custom' : 'Auto-generated';

        return [
            'label' => 'llms.txt',
            'status' => $source.($available ? ' · HTTP 200' : ' · Unavailable'),
            'reason' => $available
                ? $source.' content is served and the public file is non-empty.'
                : ($response['reason'] ?: 'The public file returned HTTP 200 but was empty.'),
            'tone' => $available ? 'success' : 'danger',
            'url' => $url,
            'edit_url' => route('admin.settings.llms.edit'),
        ];
    }

    private function canonicalCheck(?DOMXPath $xpath, array $homepage): array
    {
        $nodes = $xpath?->query(
            '//link[contains(concat(" ", normalize-space(translate(@rel, "ABCDEFGHIJKLMNOPQRSTUVWXYZ", "abcdefghijklmnopqrstuvwxyz")), " "), " canonical ")]'
        );
        $present = $homepage['ok'] && $nodes && $nodes->length > 0;

        return [
            'label' => 'Canonical tag',
            'status' => ! $homepage['ok'] ? 'Check unavailable' : ($present ? 'Present' : 'Missing'),
            'reason' => ! $homepage['ok'] ? $homepage['reason'] : ($present
                ? 'A canonical link is present in the public homepage.'
                : 'No canonical link was found in the public homepage.'),
            'tone' => $present ? 'success' : 'warning',
        ];
    }

    private function jsonLdCheck(?DOMXPath $xpath, array $homepage, bool $custom): array
    {
        $scripts = $xpath?->query(
            '//script[translate(normalize-space(@type), "ABCDEFGHIJKLMNOPQRSTUVWXYZ", "abcdefghijklmnopqrstuvwxyz") = "application/ld+json"]'
        );
        $valid = $scripts && $scripts->length > 0;

        if ($valid) {
            foreach ($scripts as $script) {
                try {
                    json_decode($script->textContent, true, 512, JSON_THROW_ON_ERROR);
                } catch (JsonException) {
                    $valid = false;
                    break;
                }
            }
        }

        return [
            'label' => 'JSON-LD',
            'status' => ($custom ? 'Custom' : 'Auto-generated').' · '.(
                ! $homepage['ok'] ? 'Check unavailable' : ($valid ? 'Valid JSON' : 'Invalid or missing')
            ),
            'reason' => ! $homepage['ok'] ? $homepage['reason'] : ($valid
                ? 'All JSON-LD script blocks parse as valid JSON.'
                : 'No valid JSON-LD script block was found in the public homepage.'),
            'tone' => $valid ? 'success' : 'warning',
            'edit_url' => route('admin.settings.schema-markup.edit'),
        ];
    }

    private function sitemapCheck(string $url): array
    {
        $sitemap = $this->fetchPublicEndpoint($url);
        $count = 0;
        $xml = false;

        if ($sitemap['ok']) {
            $previousErrorMode = libxml_use_internal_errors(true);
            $xml = simplexml_load_string($sitemap['body']);
            libxml_clear_errors();
            libxml_use_internal_errors($previousErrorMode);

            if ($xml !== false) {
                $count = count($xml->xpath('//*[local-name()="url"]') ?: []);
            }
        }

        $valid = $sitemap['ok'] && $xml !== false;

        return [
            'label' => 'XML sitemap URLs',
            'status' => $valid ? number_format($count).' URLs' : 'Unavailable',
            'reason' => $valid
                ? 'Number of <url> entries in the public sitemap.'
                : ($sitemap['ok'] ? 'The sitemap response was not valid XML.' : $sitemap['reason']),
            'tone' => $valid ? 'success' : 'warning',
            'url' => $url,
        ];
    }

    private function noindexCheck(?DOMXPath $xpath, array $homepage): array
    {
        $nodes = $xpath?->query(
            '//meta[translate(normalize-space(@name), "ABCDEFGHIJKLMNOPQRSTUVWXYZ", "abcdefghijklmnopqrstuvwxyz") = "robots" or translate(normalize-space(@name), "ABCDEFGHIJKLMNOPQRSTUVWXYZ", "abcdefghijklmnopqrstuvwxyz") = "googlebot"]'
        );
        $hasNoindex = false;

        if ($nodes) {
            foreach ($nodes as $node) {
                $content = strtolower($node->attributes?->getNamedItem('content')?->nodeValue ?? '');
                if ($this->containsNoindex($content)) {
                    $hasNoindex = true;
                    break;
                }
            }
        }

        foreach ($homepage['headers'] ?? [] as $name => $values) {
            if (strcasecmp($name, 'X-Robots-Tag') !== 0) {
                continue;
            }

            foreach ((array) $values as $value) {
                if ($this->containsNoindex((string) $value)) {
                    $hasNoindex = true;
                    break 2;
                }
            }
        }

        return [
            'label' => 'Homepage indexability',
            'status' => ! $homepage['ok'] ? 'Check unavailable' : ($hasNoindex ? 'noindex found' : 'No noindex'),
            'reason' => ! $homepage['ok'] ? $homepage['reason'] : ($hasNoindex
                ? 'A robots meta tag or X-Robots-Tag header contains noindex.'
                : 'No robots meta tag or X-Robots-Tag header contains noindex.'),
            'tone' => ! $homepage['ok'] ? 'warning' : ($hasNoindex ? 'danger' : 'success'),
        ];
    }

    private function containsNoindex(string $value): bool
    {
        return preg_match('/(?:^|[\s,])noindex(?:$|[\s,])/i', $value) === 1;
    }
}
