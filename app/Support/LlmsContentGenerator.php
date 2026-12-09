<?php

namespace App\Support;

use App\Models\Blog;
use App\Models\CaseStudy;
use App\Models\GeneralSetting;
use App\Models\Service;
use Illuminate\Support\Facades\Cache;

class LlmsContentGenerator
{
    public const CACHE_KEY = 'public.llms_txt';

    public function generate(): string
    {
        $settings = GeneralSetting::query()->first();
        $siteName = $settings?->site_name ?: 'DeraNexa';
        $description = $this->cleanDescription($settings?->meta_description);
        $lines = [
            '# '.$siteName,
            '',
            '> '.$description,
            '',
            '## Pages',
            '- [About]('.url('/about').')',
            '- [Services]('.url('/services').')',
            '- [Portfolio]('.url('/portfolio').')',
            '- [Blog]('.url('/blog').')',
            '- [Contact]('.url('/contact').')',
            '- [Privacy Policy]('.url('/legal/privacy-policy').')',
            '- [Terms and Conditions]('.url('/legal/terms-and-conditions').')',
            '- [Disclaimer]('.url('/legal/disclaimer').')',
            '',
            '## Services',
        ];

        foreach (Service::active()->orderBy('order')->get(['title', 'slug', 'description', 'meta_description']) as $service) {
            $lines[] = $this->markdownLink(
                $service->title,
                url('/service/'.$service->slug),
                $service->meta_description ?: $service->description
            );
        }

        $lines[] = '';
        $lines[] = '## Case studies';

        foreach (CaseStudy::active()->latest()->get(['title', 'slug', 'description', 'meta_description', 'content']) as $caseStudy) {
            $lines[] = $this->markdownLink(
                $caseStudy->title,
                url('/case-study/'.$caseStudy->slug),
                $caseStudy->meta_description ?: ($caseStudy->description ?: $caseStudy->content)
            );
        }

        $lines[] = '';
        $lines[] = '## Blog';

        foreach (Blog::published()->latest()->limit(10)->get(['title', 'slug', 'meta_description', 'content']) as $blog) {
            $lines[] = $this->markdownLink(
                $blog->title,
                url('/blog/'.$blog->slug),
                $blog->meta_description ?: $blog->content
            );
        }

        $lines[] = '';
        $lines[] = '## Contact';

        if (filled($settings?->site_email)) {
            $lines[] = '- Email: '.$settings->site_email;
        }

        if (filled($settings?->phone)) {
            $lines[] = '- Phone: '.$this->formatPhoneNumber($settings->phone);
        }

        return implode("\n", $lines)."\n";
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    private function markdownLink(string $title, string $url, ?string $description): string
    {
        $title = str_replace(['\\', '[', ']'], ['\\\\', '\\[', '\\]'], trim($title));
        $description = $this->cleanDescription($description);
        $line = '- ['.$title.']('.$url.')';

        return $description === '' ? $line : $line.': '.$description;
    }

    public function cleanDescription(?string $value): string
    {
        $text = html_entity_decode(strip_tags((string) $value), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/!\[([^\]]*)\]\([^)]*\)/u', '$1', $text) ?? $text;
        $text = preg_replace('/\[([^\]]+)\]\([^)]*\)/u', '$1', $text) ?? $text;
        $text = preg_replace('/\\\\([\\\\`*_{}\[\]()#+\-.!>])/u', '$1', $text) ?? $text;
        $text = preg_replace('/^\s{0,3}#{1,6}\s*/mu', '', $text) ?? $text;
        $text = preg_replace('/^\s{0,3}>\s?/mu', '', $text) ?? $text;
        $text = preg_replace('/^\s*(?:[-+*]|\d+[.)])\s+/mu', '', $text) ?? $text;
        $text = preg_replace('/(```|~~~)(.*?)\1/su', '$2', $text) ?? $text;
        $text = preg_replace('/[`*_~]+/u', '', $text) ?? $text;
        $text = preg_replace('/^\s{0,3}#+\s*/mu', '', $text) ?? $text;
        $text = trim(preg_replace('/\s+/u', ' ', $text) ?? '');

        if (mb_strlen($text) <= 160) {
            return $text;
        }

        $withinLimit = mb_substr($text, 0, 160);
        $lastSpace = mb_strrpos($withinLimit, ' ');
        if ($lastSpace === false) {
            return $withinLimit.'…';
        }

        return rtrim(mb_substr($text, 0, $lastSpace), " \t\n\r\0\x0B.…").'…';
    }

    private function formatPhoneNumber(string $phone): string
    {
        $isInternational = str_starts_with(trim($phone), '+') || str_starts_with(trim($phone), '00');
        $digits = preg_replace('/\D+/', '', $phone) ?? '';
        if (str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
        }

        if (str_starts_with($digits, '92')) {
            $nationalNumber = substr($digits, 2);
        } elseif (! $isInternational) {
            $nationalNumber = ltrim($digits, '0');
        } else {
            return '+'.$digits;
        }

        if (strlen($nationalNumber) <= 3) {
            return '+92 '.$nationalNumber;
        }

        return '+92 '.substr($nationalNumber, 0, 3).' '.substr($nationalNumber, 3);
    }
}
