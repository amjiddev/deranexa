<?php

namespace App\Http\Controllers;

use App\Models\GeneralSetting;
use Illuminate\Http\Response;

class RobotsController extends Controller
{
    /**
     * Generate robots.txt dynamically
     */
    public function index(): Response
    {
        $content = GeneralSetting::query()->value('robots_txt') ?? config('robots.default_content');
        $content = str_replace('{sitemap_url}', url('/sitemap.xml'), $content);

        return response($content)
            ->header('Content-Type', 'text/plain; charset=utf-8')
            ->header('Cache-Control', 'public, max-age=3600');
    }
}
