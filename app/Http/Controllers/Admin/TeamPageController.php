<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TeamPageSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeamPageController extends Controller
{
    /**
     * Show the team page CMS form.
     */
    public function edit(): View
    {
        $settings = TeamPageSettings::getInstance();
        return view('admin.team-page.edit', compact('settings'));
    }

    /**
     * Update team page settings.
     */
    public function update(Request $request): RedirectResponse
    {
        // Debug: Log incoming request
        \Log::info('=== TEAM PAGE UPDATE START ===', [
            'has_hero_image' => $request->hasFile('hero_image'),
            'hero_image_valid' => $request->file('hero_image') ? $request->file('hero_image')->isValid() : false,
        ]);

        $validated = $request->validate([
            'hero_title'       => ['required', 'string', 'max:255'],
            'hero_description' => ['required', 'string'],
            'hero_image'       => ['nullable', 'image', 'max:5120'],
            'hero_mobile_image' => ['nullable', 'image', 'max:5120'],
            'show_hero'        => ['nullable', 'in:on,1,true'],
            'items_per_page'   => ['nullable', 'integer', 'min:1', 'max:50'],
            'display_layout'   => ['nullable', 'string', 'in:grid,list'],
        ]);

        \Log::info('After validation', ['validated_keys' => array_keys($validated)]);

        // Convert checkbox
        $validated['show_hero'] = !empty($validated['show_hero']);

        // Set defaults
        if (!$validated['items_per_page']) {
            $validated['items_per_page'] = 12;
        }
        if (!$validated['display_layout']) {
            $validated['display_layout'] = 'grid';
        }

        // Handle image
        if ($request->hasFile('hero_image')) {
            \Log::info('Hero image file found');
            $file = $request->file('hero_image');
            \Log::info('File details', [
                'name' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
                'mime' => $file->getClientMimeType(),
            ]);

            $path = $file->store('team-page', 'public');
            \Log::info('File stored at', ['path' => $path]);
            
            $validated['hero_image'] = $path;
            \Log::info('Updated validated array', ['hero_image' => $validated['hero_image']]);
        } else {
            \Log::info('No hero image in request');
        }

        // Handle mobile hero image upload (shown on screens <= 768px)
        // Standalone check: must run whether or not a desktop hero image
        // was uploaded in the same request.
        if ($request->hasFile('hero_mobile_image')) {
            $path = $request->file('hero_mobile_image')->store('team-page', 'public');
            $validated['hero_mobile_image'] = $path;
            \Log::info('Mobile hero image stored at', ['path' => $path]);
        }

        \Log::info('Final validated before DB', $validated);

        $settings = TeamPageSettings::getInstance();
        \Log::info('Got settings', ['id' => $settings->id]);
        
        $settings->update($validated);
        \Log::info('After update', ['hero_image' => $settings->hero_image]);

        // Verify
        $fresh = TeamPageSettings::find($settings->id);
        \Log::info('Verified from DB', ['hero_image' => $fresh->hero_image]);
        
        \Log::info('=== TEAM PAGE UPDATE END ===');

        return redirect()->back()->with('success', 'Team page settings updated successfully.');
    }

    /**
     * Toggle hero section visibility.
     */
    public function toggleHero(Request $request): RedirectResponse
    {
        $settings = TeamPageSettings::getInstance();
        $settings->update(['show_hero' => !$settings->show_hero]);
        $status = $settings->show_hero ? 'shown' : 'hidden';
        return redirect()->back()->with('success', 'Hero section ' . $status . '.');
    }
}
