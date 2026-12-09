<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GeneralSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchEngineVerificationController extends Controller
{
    public function edit(): View
    {
        $settings = GeneralSetting::getInstance();

        return view('admin.settings.search-engine-verification.edit', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'google_site_verification' => ['nullable', 'string', 'max:100', 'regex:/^[A-Za-z0-9_-]+$/'],
            'bing_site_verification' => ['nullable', 'string', 'max:100', 'regex:/^[A-Za-z0-9_-]+$/'],
        ]);

        GeneralSetting::getInstance()->update($validated);
        GeneralSetting::clearCache();

        return redirect()->route('admin.settings.search-engine-verification.edit')
            ->with('success', 'Search engine verification settings updated successfully.');
    }
}
