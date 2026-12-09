<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPageSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogPageController extends Controller
{
    /**
     * Show the blog page CMS form.
     */
    public function edit(): View
    {
        $settings = BlogPageSettings::getInstance();

        return view('admin.pages.blog.edit', compact('settings'));
    }

    /**
     * Update blog page settings.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'hero_title'       => ['nullable', 'string', 'max:255'],
            'hero_description' => ['nullable', 'string'],
            'hero_image'       => ['nullable', 'image', 'max:5120'],
            'hero_mobile_image' => ['nullable', 'image', 'max:5120'],
            'faq_enabled'      => ['nullable', 'in:0,1'],
        ]);

        // Handle hero image upload
        if ($request->hasFile('hero_image')) {
            $path = $request->file('hero_image')->store('pages/blog', 'public');
            $validated['hero_image'] = $path;
        }

        // Handle mobile hero image upload (shown on screens <= 768px)
        if ($request->hasFile('hero_mobile_image')) {
            $path = $request->file('hero_mobile_image')->store('pages/blog', 'public');
            $validated['hero_mobile_image'] = $path;
        }

        // Convert faq_enabled to boolean
        $validated['faq_enabled'] = (bool) ($validated['faq_enabled'] ?? false);

        // Get or create settings and update
        $settings = BlogPageSettings::getInstance();
        $settings->update($validated);

        return redirect()->back()
            ->with('success', 'Blog page settings updated successfully.');
    }
}
