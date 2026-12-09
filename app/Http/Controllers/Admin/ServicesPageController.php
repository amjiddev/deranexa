<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServicesPageSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServicesPageController extends Controller
{
    /**
     * Show the services page CMS form.
     */
    public function edit(): View
    {
        $settings = ServicesPageSettings::getInstance();

        return view('admin.pages.services.edit', compact('settings'));
    }

    /**
     * Update services page settings.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'page_title'       => ['nullable', 'string', 'max:255'],
            'page_description' => ['nullable', 'string'],
            'hero_image'       => ['nullable', 'image', 'max:5120'],
            'hero_mobile_image' => ['nullable', 'image', 'max:5120'],
            'section_title'    => ['nullable', 'string', 'max:255'],
            'section_description' => ['nullable', 'string'],
        ]);

        // Handle hero image upload
        if ($request->hasFile('hero_image')) {
            $path = $request->file('hero_image')->store('pages/services', 'public');
            $validated['hero_image'] = $path;
        }

        // Handle mobile hero image upload (shown on screens <= 768px)
        if ($request->hasFile('hero_mobile_image')) {
            $path = $request->file('hero_mobile_image')->store('pages/services', 'public');
            $validated['hero_mobile_image'] = $path;
        }

        // Get or create settings and update
        $settings = ServicesPageSettings::getInstance();
        $settings->update($validated);

        return redirect()->back()
            ->with('success', 'Services page settings updated successfully.');
    }
}
