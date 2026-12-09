<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CaseStudyPageSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CaseStudyPageController extends Controller
{
    /**
     * Show the case study page settings form.
     */
    public function edit(): View
    {
        $settings = CaseStudyPageSettings::getInstance();
        return view('admin.pages.case-studies.edit', compact('settings'));
    }

    /**
     * Update case study page settings.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'hero_title' => ['required', 'string', 'max:255'],
            'hero_description' => ['nullable', 'string'],
            'hero_image' => ['nullable', 'image', 'max:5120'],
            'hero_mobile_image' => ['nullable', 'image', 'max:5120'],
        ]);

        // Handle hero image upload
        if ($request->hasFile('hero_image')) {
            $path = $request->file('hero_image')->store('pages/case-studies', 'public');
            $validated['hero_image'] = $path;
        }

        // Handle mobile hero image upload (shown on screens <= 768px)
        if ($request->hasFile('hero_mobile_image')) {
            $path = $request->file('hero_mobile_image')->store('pages/case-studies', 'public');
            $validated['hero_mobile_image'] = $path;
        }

        // Get or create settings and update
        $settings = CaseStudyPageSettings::getInstance();
        $settings->update($validated);

        return redirect()->back();
    }
}
