<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactPageSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ContactPageController extends Controller
{
    public function edit(): View
    {
        $settings = ContactPageSettings::getInstance();
        return view('admin.contact-page.edit', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $v = $request->validate([
            'hero_title'        => ['nullable', 'string', 'max:255'],
            'hero_description'  => ['nullable', 'string'],
            'hero_image'        => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:5120'],
            'hero_mobile_image' => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:5120'],
            'form_title'        => ['nullable', 'string', 'max:255'],
            'form_description'  => ['nullable', 'string'],
            'working_hours'     => ['nullable', 'array'],
            'google_map_embed'  => ['nullable', 'string'],
        ]);

        $settings = ContactPageSettings::getInstance();

        // Handle hero image upload
        if ($request->hasFile('hero_image')) {
            if ($settings->hero_image) {
                Storage::disk('public')->delete($settings->hero_image);
            }
            $v['hero_image'] = $request->file('hero_image')->store('contact-page', 'public');
        }

        // Handle mobile hero image upload (shown on screens <= 768px)
        if ($request->hasFile('hero_mobile_image')) {
            if ($settings->hero_mobile_image) {
                \Storage::disk('public')->delete($settings->hero_mobile_image);
            }
            $v['hero_mobile_image'] = $request->file('hero_mobile_image')->store('contact-page', 'public');
        }

        $settings->update($v);

        return redirect()->route('admin.contact-page.edit')
            ->with('success', 'Contact page settings updated successfully.');
    }
}
