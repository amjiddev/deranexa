<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\ServicesDataTable;
use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(ServicesDataTable $dt): View|JsonResponse
    {
        return $dt->render('admin.services.index');
    }

    public function create(): View
    {
        $service = new Service();
        return view('admin.services.create', compact('service'));
    }

    public function store(Request $request): RedirectResponse
    {
        $v = $request->validate([
            'title'            => ['required', 'string', 'max:255'],
            'description'      => ['nullable', 'string'],
            'hero_image'       => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp,svg', 'max:2048'],
            'hero_mobile_image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp,svg', 'max:2048'],
            'hero_description' => ['nullable', 'string', 'max:1000'],
            'card_image'       => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp,svg', 'max:2048'],
            'icon'             => ['nullable', 'string', 'max:100'],
            'show_on_landing'  => ['nullable', 'boolean'],
            'order'            => ['nullable', 'integer', 'min:0'],
            'meta_title'       => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'status'           => ['required', 'in:active,inactive'],
        ]);

        // Handle hero image upload
        if ($request->hasFile('hero_image')) {
            try {
                $v['hero_image'] = $request->file('hero_image')->store('services/hero', 'public');
            } catch (\Exception $e) {
                return redirect()->back()->withInput()->with('error', 'Failed to upload hero image: ' . $e->getMessage());
            }
        }

        // Handle mobile hero image upload (shown on screens <= 768px)
        if ($request->hasFile('hero_mobile_image')) {
            try {
                $v['hero_mobile_image'] = $request->file('hero_mobile_image')->store('services/hero', 'public');
            } catch (\Exception $e) {
                return redirect()->back()->withInput()->with('error', 'Failed to upload mobile hero image: ' . $e->getMessage());
            }
        }

        // Handle card image upload
        if ($request->hasFile('card_image')) {
            try {
                $v['card_image'] = $request->file('card_image')->store('services/cards', 'public');
            } catch (\Exception $e) {
                return redirect()->back()->withInput()->with('error', 'Failed to upload card image: ' . $e->getMessage());
            }
        }

        // Ensure show_on_landing is set correctly
        $v['show_on_landing'] = $request->has('show_on_landing');

        // Generate unique slug
        $v['slug'] = Str::slug($v['title']) . '-' . Str::random(5);

        try {
            Service::create($v);
            return redirect()->route('admin.services.index')
                ->with('success', 'Service created successfully.');
        } catch (\Exception $e) {
            // Clean up uploaded files if service creation fails
            if (isset($v['hero_image'])) {
                \Storage::disk('public')->delete($v['hero_image']);
            }
            if (isset($v['hero_mobile_image'])) {
                \Storage::disk('public')->delete($v['hero_mobile_image']);
            }
            if (isset($v['card_image'])) {
                \Storage::disk('public')->delete($v['card_image']);
            }
            return redirect()->back()->withInput()->with('error', 'Failed to create service: ' . $e->getMessage());
        }
    }

    public function show(Service $service): View
    {
        $service->load('subServices');
        return view('admin.services.show', compact('service'));
    }

    public function edit(Service $service): View
    {
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $v = $request->validate([
            'title'            => ['required','string','max:255'],
            'description'      => ['nullable','string'],
            'hero_image'       => ['nullable','image','mimes:jpeg,jpg,png,webp,svg','max:2048'],
            'hero_mobile_image' => ['nullable','image','mimes:jpeg,jpg,png,webp,svg','max:2048'],
            'hero_description' => ['nullable','string'],
            'card_image'       => ['nullable','image','mimes:jpeg,jpg,png,webp,svg','max:2048'],
            'icon'             => ['nullable','string','max:100'],
            'show_on_landing'  => ['boolean'],
            'order'            => ['integer','min:0'],
            'meta_title'       => ['nullable','string','max:255'],
            'meta_description' => ['nullable','string'],
            'status'           => ['required','in:active,inactive'],
        ]);

        try {
            // Handle hero image upload
            if ($request->hasFile('hero_image')) {
                // Delete old image if exists
                if ($service->hero_image) {
                    \Storage::disk('public')->delete($service->hero_image);
                }
                $v['hero_image'] = $request->file('hero_image')->store('services/hero', 'public');
            }

            // Handle mobile hero image upload (shown on screens <= 768px)
            if ($request->hasFile('hero_mobile_image')) {
                // Delete old image if exists
                if ($service->hero_mobile_image) {
                    \Storage::disk('public')->delete($service->hero_mobile_image);
                }
                $v['hero_mobile_image'] = $request->file('hero_mobile_image')->store('services/hero', 'public');
            }

            // Handle card image upload
            if ($request->hasFile('card_image')) {
                // Delete old image if exists
                if ($service->card_image) {
                    \Storage::disk('public')->delete($service->card_image);
                }
                $v['card_image'] = $request->file('card_image')->store('services/cards', 'public');
            }

            // Ensure show_on_landing is set correctly
            $v['show_on_landing'] = $request->has('show_on_landing');

            $service->update($v);

            return redirect()->route('admin.services.index')
                ->with('success', 'Service updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Failed to update service: ' . $e->getMessage());
        }
    }

    public function destroy(Service $service): Response|JsonResponse
    {
        try {
            // Delete hero image if exists
            if ($service->hero_image) {
                \Storage::disk('public')->delete($service->hero_image);
            }

            // Delete mobile hero image if exists
            if ($service->hero_mobile_image) {
                \Storage::disk('public')->delete($service->hero_mobile_image);
            }

            // Delete card image if exists
            if ($service->card_image) {
                \Storage::disk('public')->delete($service->card_image);
            }

            $service->delete();

            // Return JSON for AJAX requests
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Service deleted successfully.'
                ], 200);
            }

            return redirect()->route('admin.services.index')
                ->with('success', 'Service deleted successfully.');
        } catch (\Exception $e) {
            // Return JSON error for AJAX requests
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to delete service: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()->with('error', 'Failed to delete service: ' . $e->getMessage());
        }
    }
}
