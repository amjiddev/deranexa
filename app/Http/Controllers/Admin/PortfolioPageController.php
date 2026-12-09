<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortfolioPageSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortfolioPageController extends Controller
{
    /**
     * Show the portfolio page CMS form.
     */
    public function edit(): View
    {
        $settings = PortfolioPageSettings::getInstance();

        return view('admin.pages.portfolio.edit', compact('settings'));
    }

    /**
     * Update portfolio page settings.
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
            $path = $request->file('hero_image')->store('pages/portfolio', 'public');
            $validated['hero_image'] = $path;
        }

        // Handle mobile hero image upload (shown on screens <= 768px)
        if ($request->hasFile('hero_mobile_image')) {
            $path = $request->file('hero_mobile_image')->store('pages/portfolio', 'public');
            $validated['hero_mobile_image'] = $path;
        }

        // Get or create settings and update
        $settings = PortfolioPageSettings::getInstance();
        $settings->update($validated);

        return redirect()->back()
            ->with('success', 'Portfolio page settings updated successfully.');
    }
}
