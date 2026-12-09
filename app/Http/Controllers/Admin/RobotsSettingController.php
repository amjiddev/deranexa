<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GeneralSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RobotsSettingController extends Controller
{
    public function edit(): View
    {
        $robotsTxt = GeneralSetting::query()->value('robots_txt') ?? config('robots.default_content');

        return view('admin.settings.robots.edit', compact('robotsTxt'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'robots_txt' => ['required', 'string', 'max:100000'],
        ]);

        GeneralSetting::getInstance()->update($validated);
        GeneralSetting::clearCache();

        return redirect()->route('admin.settings.robots.edit')
            ->with('success', 'Robots.txt updated successfully.');
    }
}
