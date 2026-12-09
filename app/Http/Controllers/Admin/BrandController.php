<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\BrandWeCarryDataTable;
use App\Http\Controllers\Controller;
use App\Models\BrandWeCarry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BrandController extends Controller
{
    public function index(BrandWeCarryDataTable $dt): View|JsonResponse
    {
        return $dt->render('admin.brands.index');
    }

    public function create(): View
    {
        return view('admin.brands.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $v = $request->validate([
            'brand_name'  => ['required', 'string', 'max:255'],
            'website_url' => ['nullable', 'url', 'max:500'],
            'logo'        => ['nullable', 'image', 'mimes:jpeg,png,webp,svg', 'max:2048'],
            'order'       => ['integer', 'min:0'],
            'status'      => ['required', 'in:active,inactive'],
        ]);

        if ($request->hasFile('logo')) {
            $v['logo'] = $request->file('logo')->store('brands', 'public');
        }

        BrandWeCarry::create($v);
        return redirect()->route('admin.brands.index')
            ->with('success', 'Brand created successfully.');
    }

    public function show(BrandWeCarry $brand): View
    {
        return view('admin.brands.show', compact('brand'));
    }

    public function edit(BrandWeCarry $brand): View
    {
        return view('admin.brands.edit', compact('brand'));
    }

    public function update(Request $request, BrandWeCarry $brand): RedirectResponse
    {
        $v = $request->validate([
            'brand_name'  => ['required', 'string', 'max:255'],
            'website_url' => ['nullable', 'url', 'max:500'],
            'logo'        => ['nullable', 'image', 'mimes:jpeg,png,webp,svg', 'max:2048'],
            'order'       => ['integer', 'min:0'],
            'status'      => ['required', 'in:active,inactive'],
        ]);

        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($brand->logo) {
                Storage::disk('public')->delete($brand->logo);
            }
            $v['logo'] = $request->file('logo')->store('brands', 'public');
        }

        $brand->update($v);
        return redirect()->route('admin.brands.index')
            ->with('success', 'Brand updated successfully.');
    }

    public function destroy(BrandWeCarry $brand): Response|JsonResponse
    {
        try {
            // Delete logo if exists
            if ($brand->logo) {
                Storage::disk('public')->delete($brand->logo);
            }

            $brand->delete();

            // Return JSON for AJAX requests
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Brand deleted successfully.'
                ], 200);
            }

            return redirect()->route('admin.brands.index')
                ->with('success', 'Brand deleted successfully.');
        } catch (\Exception $e) {
            // Return JSON error for AJAX requests
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to delete brand: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()->with('error', 'Failed to delete brand: ' . $e->getMessage());
        }
    }
}
