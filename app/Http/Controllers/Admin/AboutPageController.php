<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutPageSettings;
use App\Models\Team;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AboutPageController extends Controller
{
    /**
     * Show the about page CMS form.
     */
    public function edit(): View
    {
        $settings = AboutPageSettings::getInstance();
        $availableTeam = Team::where('status', 'active')->get();

        return view('admin.pages.about.edit', compact(
            'settings',
            'availableTeam'
        ));
    }

    /**
     * Update about page settings.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'hero_title'              => ['nullable', 'string', 'max:255'],
            'hero_description'        => ['nullable', 'string'],
            'hero_image'              => ['nullable', 'image', 'max:5120'],
            'hero_mobile_image'       => ['nullable', 'image', 'max:5120'],
            'welcome_title'           => ['nullable', 'string', 'max:255'],
            'welcome_description'     => ['nullable', 'string'],
            'welcome_image'           => ['nullable', 'image', 'max:5120'],
            'engagement_title'        => ['nullable', 'string', 'max:255'],
            'engagement_subtitle'     => ['nullable', 'string', 'max:255'],
            'engagement_content'      => ['nullable', 'string'],
            'values_title'            => ['nullable', 'string', 'max:255'],
            'values_subtitle'         => ['nullable', 'string', 'max:255'],
            'values_content'          => ['nullable', 'array'],
            'values_content.*.icon'   => ['nullable', 'string', 'max:100'],
            'values_content.*.title'  => ['nullable', 'string', 'max:255'],
            'values_content.*.description' => ['nullable', 'string'],
            'show_team'               => ['nullable', 'in:on,1,true'],
            'team_title'              => ['nullable', 'string', 'max:255'],
            'team_subtitle'           => ['nullable', 'string', 'max:255'],
        ]);

        // Convert checkbox
        $validated['show_team'] = !empty($validated['show_team']);

        // Handle hero image upload
        if ($request->hasFile('hero_image')) {
            $path = $request->file('hero_image')->store('pages/about', 'public');
            $validated['hero_image'] = $path;
        }

        // Handle mobile hero image upload (shown on screens <= 768px)
        if ($request->hasFile('hero_mobile_image')) {
            $path = $request->file('hero_mobile_image')->store('pages/about', 'public');
            $validated['hero_mobile_image'] = $path;
        }

        // Handle welcome image upload
        if ($request->hasFile('welcome_image')) {
            $path = $request->file('welcome_image')->store('pages/about', 'public');
            $validated['welcome_image'] = $path;
        }

        // If values_content is not sent, do not override existing storage.
        if (! $request->has('values_content')) {
            unset($validated['values_content']);
        }

        // Get or create settings and update
        $settings = AboutPageSettings::getInstance();
        $settings->update($validated);

        return redirect()->back()
            ->with('success', 'About page settings updated successfully.');
    }
}
