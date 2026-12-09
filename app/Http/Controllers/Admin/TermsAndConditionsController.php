<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TermsAndConditions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TermsAndConditionsController extends Controller
{
    public function edit(): View
    {
        $terms = TermsAndConditions::getInstance();
        return view('admin.settings.legal.terms.edit', compact('terms'));
    }

    public function update(Request $request): RedirectResponse
    {
        $v = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'hero_image'  => ['nullable', 'image', 'max:5120'], // 5MB
            'hero_mobile_image' => ['nullable', 'image', 'max:5120'], // 5MB
            'content'     => ['required', 'string'],
            'version'     => ['nullable', 'string', 'max:50'],
        ]);

        $terms = TermsAndConditions::getInstance();

        // Handle hero image upload
        if ($request->hasFile('hero_image')) {
            // Delete old image if exists
            if ($terms->hero_image) {
                \Storage::disk('public')->delete($terms->hero_image);
            }
            // Store new image
            $v['hero_image'] = $request->file('hero_image')->store('legal-pages', 'public');
        }

        // Handle mobile hero image upload (shown on screens <= 768px)
        if ($request->hasFile('hero_mobile_image')) {
            if ($terms->hero_mobile_image) {
                \Storage::disk('public')->delete($terms->hero_mobile_image);
            }
            $v['hero_mobile_image'] = $request->file('hero_mobile_image')->store('legal-pages', 'public');
        }

        if (!isset($v['version'])) {
            // Auto-increment version
            $currentVersion = (float) $terms->version ?? 1.0;
            $v['version'] = (string) ($currentVersion + 0.1);
        }

        $v['published_date'] = now();

        $terms->update($v);

        return redirect()->route('admin.settings.legal.terms.edit')
            ->with('success', 'Terms and Conditions updated successfully.');
    }
}
