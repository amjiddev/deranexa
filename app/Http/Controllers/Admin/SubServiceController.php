<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\SubServicesDataTable;
use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\SubService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SubServiceController extends Controller
{
    public function index(SubServicesDataTable $dt): View|JsonResponse
    {
        return $dt->render('admin.sub-services.index');
    }

    public function create(): View
    {
        $services = Service::active()->ordered()->get();
        $subService = new SubService();
        return view('admin.sub-services.create', compact('services', 'subService'));
    }

    public function store(Request $request): RedirectResponse
    {
        $v = $request->validate([
            'title'            => ['required','string','max:255'],
            'service_id'       => ['required','exists:services,id'],
            'description'      => ['nullable','string'],
            'hero_image'       => ['nullable','image','mimes:jpeg,jpg,png,webp,svg','max:2048'],
            'hero_mobile_image' => ['nullable','image','mimes:jpeg,jpg,png,webp,svg','max:2048'],
            'hero_description' => ['nullable','string'],
            'card_image'       => ['nullable','image','mimes:jpeg,jpg,png,webp,svg','max:2048'],
            'icon'             => ['nullable','string','max:100'],
            'show_on_landing'  => ['boolean'],
            'order'            => ['integer','min:0'],
            'status'           => ['required','in:active,inactive'],
        ]);

        try {
            // Handle hero image upload
            if ($request->hasFile('hero_image')) {
                $v['hero_image'] = $request->file('hero_image')->store('sub-services/hero', 'public');
            }

        // Handle mobile hero image upload (shown on screens <= 768px)
        if ($request->hasFile('hero_mobile_image')) {
            try {
                $v['hero_mobile_image'] = $request->file('hero_mobile_image')->store('sub-services/hero', 'public');
            } catch (\Exception $e) {
                return redirect()->back()->withInput()->with('error', 'Failed to upload mobile hero image: ' . $e->getMessage());
            }
        }

            // Handle card image upload
            if ($request->hasFile('card_image')) {
                $v['card_image'] = $request->file('card_image')->store('sub-services/cards', 'public');
            }

            // Ensure show_on_landing is set correctly
            $v['show_on_landing'] = $request->has('show_on_landing');

            $v['slug'] = Str::slug($v['title']).'-'.$v['service_id'].'-'.Str::random(4);
            SubService::create($v);

            return redirect()->route('admin.sub-services.index')
                ->with('success', 'Sub-service created successfully.');
        } catch (\Exception $e) {
            // Clean up uploaded files if creation fails
            if (isset($v['hero_image'])) {
                \Storage::disk('public')->delete($v['hero_image']);
            }
            if (isset($v['hero_mobile_image'])) {
                \Storage::disk('public')->delete($v['hero_mobile_image']);
            }
            if (isset($v['card_image'])) {
                \Storage::disk('public')->delete($v['card_image']);
            }
            return redirect()->back()->withInput()->with('error', 'Failed to create sub-service: ' . $e->getMessage());
        }
    }

    public function edit(SubService $subService): View
    {
        $services = Service::active()->ordered()->get();
        return view('admin.sub-services.edit', compact('subService','services'));
    }

    public function show(SubService $subService): View
    {
        $subService->load('service');
        return view('admin.sub-services.show', compact('subService'));
    }

    public function update(Request $request, SubService $subService): RedirectResponse
    {
        $v = $request->validate([
            'title'            => ['required','string','max:255'],
            'service_id'       => ['required','exists:services,id'],
            'description'      => ['nullable','string'],
            'hero_image'       => ['nullable','image','mimes:jpeg,jpg,png,webp,svg','max:2048'],
            'hero_mobile_image' => ['nullable','image','mimes:jpeg,jpg,png,webp,svg','max:2048'],
            'hero_description' => ['nullable','string'],
            'card_image'       => ['nullable','image','mimes:jpeg,jpg,png,webp,svg','max:2048'],
            'icon'             => ['nullable','string','max:100'],
            'show_on_landing'  => ['boolean'],
            'order'            => ['integer','min:0'],
            'status'           => ['required','in:active,inactive'],
        ]);

        try {
            // Handle hero image upload
            if ($request->hasFile('hero_image')) {
                // Delete old image if exists
                if ($subService->hero_image) {
                    \Storage::disk('public')->delete($subService->hero_image);
                }
                $v['hero_image'] = $request->file('hero_image')->store('sub-services/hero', 'public');
            }

            // Handle mobile hero image upload (shown on screens <= 768px)
            if ($request->hasFile('hero_mobile_image')) {
                // Delete old image if exists
                if ($subService->hero_mobile_image) {
                    \Storage::disk('public')->delete($subService->hero_mobile_image);
                }
                $v['hero_mobile_image'] = $request->file('hero_mobile_image')->store('sub-services/hero', 'public');
            }

            // Handle card image upload
            if ($request->hasFile('card_image')) {
                // Delete old image if exists
                if ($subService->card_image) {
                    \Storage::disk('public')->delete($subService->card_image);
                }
                $v['card_image'] = $request->file('card_image')->store('sub-services/cards', 'public');
            }

            // Ensure show_on_landing is set correctly
            $v['show_on_landing'] = $request->has('show_on_landing');

            $subService->update($v);

            return redirect()->route('admin.sub-services.index')
                ->with('success', 'Sub-service updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Failed to update sub-service: ' . $e->getMessage());
        }
    }

    public function destroy(SubService $subService): Response|JsonResponse
    {
        try {
            // Delete hero image if exists
            if ($subService->hero_image) {
                \Storage::disk('public')->delete($subService->hero_image);
            }

            // Delete mobile hero image if exists
            if ($subService->hero_mobile_image) {
                \Storage::disk('public')->delete($subService->hero_mobile_image);
            }

            // Delete card image if exists
            if ($subService->card_image) {
                \Storage::disk('public')->delete($subService->card_image);
            }

            $subService->delete();

            // Return JSON for AJAX requests
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Sub-service deleted successfully.'
                ], 200);
            }

            return redirect()->route('admin.sub-services.index')
                ->with('success', 'Sub-service deleted successfully.');
        } catch (\Exception $e) {
            // Return JSON error for AJAX requests
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to delete sub-service: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()->with('error', 'Failed to delete sub-service: ' . $e->getMessage());
        }
    }
}
