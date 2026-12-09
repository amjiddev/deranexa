<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GeneralSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GeneralSettingController extends Controller
{
    public function index(): View
    {
        $settings = GeneralSetting::getInstance();
        return view('admin.settings.general.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $v = $request->validate([
            'site_name'          => ['required', 'string', 'max:255'],
            'site_email'         => ['required', 'email', 'max:255'],
            'phone'              => ['nullable', 'string', 'max:20'],
            'address'            => ['nullable', 'string'],
            'logo'               => ['nullable', 'image', 'mimes:jpeg,png,webp,svg', 'max:2048'],
            'favicon'            => ['nullable', 'image', 'mimes:jpeg,png,webp,ico', 'max:1024'],
            'meta_keywords'      => ['nullable', 'string', 'max:255'],
            'meta_description'   => ['nullable', 'string', 'max:160'],
            'google_analytics_id' => ['nullable', 'string', 'max:100', 'regex:/^[A-Za-z0-9_-]+$/'],
            'clarity_project_id' => ['nullable', 'string', 'max:100', 'regex:/^[A-Za-z0-9_-]+$/'],
            'adsense_client_id' => ['nullable', 'string', 'max:100', 'regex:/^[A-Za-z0-9_-]+$/'],
            'adsense_slot_homepage' => ['nullable', 'string', 'max:100', 'regex:/^[A-Za-z0-9_-]+$/'],
            'adsense_slot_sidebar' => ['nullable', 'string', 'max:100', 'regex:/^[A-Za-z0-9_-]+$/'],
            'adsense_slot_footer' => ['nullable', 'string', 'max:100', 'regex:/^[A-Za-z0-9_-]+$/'],
            'og_image'           => ['nullable', 'image', 'mimes:jpeg,png,webp', 'dimensions:width=1200,height=630', 'max:2048'],
            'social_links.facebook'   => ['nullable', 'url', 'max:500'],
            'social_links.twitter'    => ['nullable', 'url', 'max:500'],
            'social_links.linkedin'   => ['nullable', 'url', 'max:500'],
            'social_links.instagram'  => ['nullable', 'url', 'max:500'],
        ]);

        $settings = GeneralSetting::getInstance();

        // Handle logo upload
        if ($request->hasFile('logo')) {
            if ($settings->logo) {
                Storage::disk('public')->delete($settings->logo);
            }
            $v['logo'] = $request->file('logo')->store('settings', 'public');
        }

        // Handle favicon upload
        if ($request->hasFile('favicon')) {
            if ($settings->favicon) {
                Storage::disk('public')->delete($settings->favicon);
            }
            $v['favicon'] = $request->file('favicon')->store('settings', 'public');
        }

        if ($request->hasFile('og_image')) {
            if ($settings->og_image) {
                Storage::disk('public')->delete($settings->og_image);
            }
            $v['og_image'] = $request->file('og_image')->store('settings/og', 'public');
        }

        // Prepare social links
        $v['social_links'] = array_filter($v['social_links'] ?? [], fn($val) => !empty($val));

        $settings->update($v);
        GeneralSetting::clearCache();

        return redirect()->route('admin.settings.general.index')
            ->with('success', 'General settings updated successfully.');
    }
}
