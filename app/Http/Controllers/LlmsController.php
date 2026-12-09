<?php

namespace App\Http\Controllers;

use App\Models\GeneralSetting;
use App\Support\LlmsContentGenerator;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class LlmsController extends Controller
{
    public function __construct(private readonly LlmsContentGenerator $generator) {}

    public function index(): Response
    {
        $content = Cache::remember(
            LlmsContentGenerator::CACHE_KEY,
            now()->addMinutes(5),
            fn (): string => filled($customContent = GeneralSetting::query()->value('llms_txt'))
                ? $customContent
                : $this->generator->generate()
        );

        return response($content)
            ->header('Content-Type', 'text/plain; charset=utf-8')
            ->header('Cache-Control', 'public, max-age=3600');
    }
}
