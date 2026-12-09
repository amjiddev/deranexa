<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GeneralSetting;
use App\Support\LlmsContentGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LlmsSettingController extends Controller
{
    public function __construct(private readonly LlmsContentGenerator $generator) {}

    public function edit(): View
    {
        $settings = GeneralSetting::query()->first();
        $llmsTxt = filled($settings?->llms_txt)
            ? $settings->llms_txt
            : $this->generator->generate();

        return view('admin.settings.llms.edit', compact('llmsTxt'));
    }

    public function update(Request $request): RedirectResponse
    {
        if ($request->boolean('reset_to_recommended')) {
            GeneralSetting::getInstance()->update(['llms_txt' => null]);
            LlmsContentGenerator::clearCache();
            GeneralSetting::clearCache();

            return redirect()->route('admin.settings.llms.edit')
                ->with('success', 'llms.txt reset to the recommended generated version.');
        }

        $validated = $request->validate([
            'llms_txt' => ['required', 'string', 'max:100000'],
        ]);

        GeneralSetting::getInstance()->update($validated);
        LlmsContentGenerator::clearCache();
        GeneralSetting::clearCache();

        return redirect()->route('admin.settings.llms.edit')
            ->with('success', 'llms.txt updated successfully.');
    }
}
