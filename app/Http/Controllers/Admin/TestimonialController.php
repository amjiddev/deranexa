<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\TestimonialDataTable;
use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function index(TestimonialDataTable $dt): View|JsonResponse
    {
        return $dt->render('admin.testimonials.index');
    }

    public function create(): View
    {
        return view('admin.testimonials.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $v = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'title'         => ['nullable', 'string', 'max:255'],
            'company'       => ['nullable', 'string', 'max:255'],
            'review'        => ['required', 'string'],
            'rating'        => ['required', 'integer', 'min:1', 'max:5'],
            'image'         => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:5120'],
            'order'         => ['integer', 'min:0'],
            'status'        => ['required', 'in:active,inactive'],
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $v['image'] = $request->file('image')->store('testimonials', 'public');
        }

        Testimonial::create($v);
        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimonial created successfully.');
    }

    public function show(Testimonial $testimonial): View
    {
        return view('admin.testimonials.show', compact('testimonial'));
    }

    public function edit(Testimonial $testimonial): View
    {
        return view('admin.testimonials.edit', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $v = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'title'         => ['nullable', 'string', 'max:255'],
            'company'       => ['nullable', 'string', 'max:255'],
            'review'        => ['required', 'string'],
            'rating'        => ['required', 'integer', 'min:1', 'max:5'],
            'image'         => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:5120'],
            'order'         => ['integer', 'min:0'],
            'status'        => ['required', 'in:active,inactive'],
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($testimonial->image) {
                Storage::disk('public')->delete($testimonial->image);
            }
            $v['image'] = $request->file('image')->store('testimonials', 'public');
        }

        $testimonial->update($v);
        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimonial updated successfully.');
    }

    public function destroy(Testimonial $testimonial): Response|JsonResponse
    {
        try {
            // Delete image if exists
            if ($testimonial->image) {
                Storage::disk('public')->delete($testimonial->image);
            }

            $testimonial->delete();

            // Return JSON for AJAX requests
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Testimonial deleted successfully.'
                ], 200);
            }

            return redirect()->route('admin.testimonials.index')
                ->with('success', 'Testimonial deleted successfully.');
        } catch (\Exception $e) {
            // Return JSON error for AJAX requests
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to delete testimonial: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()->with('error', 'Failed to delete testimonial: ' . $e->getMessage());
        }
    }
}
