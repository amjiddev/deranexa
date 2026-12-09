<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SitemapEntry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SitemapController extends Controller
{
    public function index(): View
    {
        return view('admin.sitemap.index', [
            'entries' => SitemapEntry::orderBy('id')->get(),
            'changefreqOptions' => $this->changefreqOptions(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        SitemapEntry::create($this->validatedData($request));

        return redirect()->route('admin.sitemap.index')->with('success', 'Sitemap URL added successfully.');
    }

    public function update(Request $request, SitemapEntry $sitemapEntry): RedirectResponse
    {
        $sitemapEntry->update($this->validatedData($request, $sitemapEntry));

        return redirect()->route('admin.sitemap.index')->with('success', 'Sitemap URL updated successfully.');
    }

    public function destroy(SitemapEntry $sitemapEntry): RedirectResponse
    {
        $sitemapEntry->delete();

        return redirect()->route('admin.sitemap.index')->with('success', 'Sitemap URL deleted successfully.');
    }

    private function validatedData(Request $request, ?SitemapEntry $sitemapEntry = null): array
    {
        $imageUrls = preg_split('/\R/', (string) $request->input('images_text', '')) ?: [];
        $imageUrls = array_values(array_unique(array_filter(array_map('trim', $imageUrls))));
        $request->merge(['images' => $imageUrls]);
        $uniqueUrl = Rule::unique('sitemap_entries', 'url');

        if ($sitemapEntry) {
            $uniqueUrl->ignore($sitemapEntry);
        }

        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'url' => [
                'required',
                'string',
                'max:2048',
                $uniqueUrl,
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $isPath = is_string($value) && str_starts_with($value, '/') && !str_starts_with($value, '//');
                    $scheme = is_string($value) ? parse_url($value, PHP_URL_SCHEME) : null;
                    $isHttpUrl = is_string($value)
                        && filter_var($value, FILTER_VALIDATE_URL)
                        && in_array(strtolower((string) $scheme), ['http', 'https'], true);

                    if (!$isPath && !$isHttpUrl) {
                        $fail('Enter a relative path (for example, /about) or an absolute HTTP(S) URL.');
                    }
                },
            ],
            'changefreq' => ['required', 'in:' . implode(',', array_keys($this->changefreqOptions()))],
            'priority' => ['required', 'numeric', 'between:0,1'],
            'lastmod' => ['nullable', 'date'],
            'images' => ['array', 'max:100'],
            'images.*' => [
                'required',
                'string',
                'max:2048',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $isPath = is_string($value) && str_starts_with($value, '/') && !str_starts_with($value, '//');
                    $scheme = is_string($value) ? parse_url($value, PHP_URL_SCHEME) : null;
                    $isHttpUrl = is_string($value)
                        && filter_var($value, FILTER_VALIDATE_URL)
                        && in_array(strtolower((string) $scheme), ['http', 'https'], true);

                    if (!$isPath && !$isHttpUrl) {
                        $fail('Enter a relative image path or an absolute HTTP(S) image URL.');
                    }
                },
            ],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['lastmod'] = $validated['lastmod'] ?? null;
        $validated['images'] = $validated['images'] ?? [];

        return $validated;
    }

    private function changefreqOptions(): array
    {
        return [
            'always' => 'Always',
            'hourly' => 'Hourly',
            'daily' => 'Daily',
            'weekly' => 'Weekly',
            'monthly' => 'Monthly',
            'yearly' => 'Yearly',
            'never' => 'Never',
        ];
    }
}
