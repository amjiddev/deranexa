<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CookiePolicy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CookiePolicyController extends Controller
{
    public function edit(): View
    {
        $policy = CookiePolicy::getInstance();
        return view('admin.settings.legal.cookie.edit', compact('policy'));
    }

    public function update(Request $request): RedirectResponse
    {
        $v = $request->validate([
            'title'   => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'version' => ['nullable', 'string', 'max:50'],
        ]);

        $policy = CookiePolicy::getInstance();

        if (!isset($v['version'])) {
            // Auto-increment version
            $currentVersion = (float) $policy->version ?? 1.0;
            $v['version'] = (string) ($currentVersion + 0.1);
        }

        $v['published_date'] = now();

        $policy->update($v);

        return redirect()->route('admin.settings.legal.cookie.edit')
            ->with('success', 'Cookie Policy updated successfully.');
    }
}
