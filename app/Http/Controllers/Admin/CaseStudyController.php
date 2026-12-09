<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\CaseStudyDataTable;
use App\Http\Controllers\Controller;
use App\Models\CaseStudy;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CaseStudyController extends Controller
{
    public function index(CaseStudyDataTable $dt): View|JsonResponse
    {
        return $dt->render('admin.case-studies.index');
    }

    public function create(): View
    {
        return view('admin.case-studies.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $v = $request->validate([
            'title'            => ['required', 'string', 'max:255'],
            'industry'         => ['nullable', 'string', 'max:255'],
            'description'      => ['nullable', 'string'],
            'content'          => ['nullable', 'string'],
            'thumbnail'        => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:5120'],
            'background_image' => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:5120'],
            'background_mobile_image' => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:5120'],
            'file_download'    => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'website_url'      => ['nullable', 'url'],
            'meta_title'       => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:160'],
            'status'           => ['required', 'in:active,inactive'],
        ]);

        $v['slug'] = Str::slug($v['title']) . '-' . Str::random(5);

        // Handle thumbnail upload
        if ($request->hasFile('thumbnail')) {
            $v['thumbnail'] = $request->file('thumbnail')->store('case-studies', 'public');
        }

        // Handle background image upload
        if ($request->hasFile('background_image')) {
            $v['background_image'] = $request->file('background_image')->store('case-studies/backgrounds', 'public');
        }

        // Handle mobile background image upload (shown on screens <= 768px)
        if ($request->hasFile('background_mobile_image')) {
            $v['background_mobile_image'] = $request->file('background_mobile_image')->store('case-studies/backgrounds', 'public');
        }

        // Handle PDF upload
        if ($request->hasFile('file_download')) {
            $v['file_download'] = $request->file('file_download')->store('case-studies/files', 'public');
        }

        CaseStudy::create($v);
        return redirect()->route('admin.case-studies.index')
            ->with('success', 'Case study created successfully.');
    }

    public function show(CaseStudy $caseStudy): View
    {
        $caseStudy->load('downloads');
        return view('admin.case-studies.show', compact('caseStudy'));
    }

    public function edit(CaseStudy $caseStudy): View
    {
        return view('admin.case-studies.edit', compact('caseStudy'));
    }

    public function update(Request $request, CaseStudy $caseStudy): RedirectResponse
    {
        $v = $request->validate([
            'title'            => ['required', 'string', 'max:255'],
            'industry'         => ['nullable', 'string', 'max:255'],
            'description'      => ['nullable', 'string'],
            'content'          => ['nullable', 'string'],
            'thumbnail'        => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:5120'],
            'background_image' => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:5120'],
            'background_mobile_image' => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:5120'],
            'file_download'    => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'website_url'      => ['nullable', 'url'],
            'meta_title'       => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:160'],
            'status'           => ['required', 'in:active,inactive'],
        ]);

        // Handle thumbnail upload
        if ($request->hasFile('thumbnail')) {
            if ($caseStudy->thumbnail) {
                Storage::disk('public')->delete($caseStudy->thumbnail);
            }
            $v['thumbnail'] = $request->file('thumbnail')->store('case-studies', 'public');
        }

        // Handle background image upload
        if ($request->hasFile('background_image')) {
            if ($caseStudy->background_image) {
                Storage::disk('public')->delete($caseStudy->background_image);
            }
            $v['background_image'] = $request->file('background_image')->store('case-studies/backgrounds', 'public');
        }

        // Handle mobile background image upload (shown on screens <= 768px)
        if ($request->hasFile('background_mobile_image')) {
            if ($caseStudy->background_mobile_image) {
                Storage::disk('public')->delete($caseStudy->background_mobile_image);
            }
            $v['background_mobile_image'] = $request->file('background_mobile_image')->store('case-studies/backgrounds', 'public');
        }

        // Handle PDF upload
        if ($request->hasFile('file_download')) {
            if ($caseStudy->file_download) {
                Storage::disk('public')->delete($caseStudy->file_download);
            }
            $v['file_download'] = $request->file('file_download')->store('case-studies/files', 'public');
        }

        $caseStudy->update($v);
        return redirect()->route('admin.case-studies.index')
            ->with('success', 'Case study updated successfully.');
    }

    public function destroy(CaseStudy $caseStudy)
    {
        try {
            // Delete thumbnail if exists
            if ($caseStudy->thumbnail) {
                Storage::disk('public')->delete($caseStudy->thumbnail);
            }

            // Delete background image if exists
            if ($caseStudy->background_image) {
                Storage::disk('public')->delete($caseStudy->background_image);
            }

            // Delete mobile background image if exists
            if ($caseStudy->background_mobile_image) {
                Storage::disk('public')->delete($caseStudy->background_mobile_image);
            }

            // Delete PDF if exists
            if ($caseStudy->file_download) {
                Storage::disk('public')->delete($caseStudy->file_download);
            }

            $caseStudy->delete();

            // Return JSON for AJAX requests
            if (request()->wantsJson() || request()->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Case study deleted successfully.'
                ]);
            }

            // Return redirect for regular form submissions
            return redirect()->route('admin.case-studies.index')
                ->with('success', 'Case study deleted successfully.');
        } catch (\Exception $e) {
            // Return error response for AJAX requests
            if (request()->wantsJson() || request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error deleting case study: ' . $e->getMessage()
                ], 500);
            }

            // Return back with error for regular form submissions
            return redirect()->back()->with('error', 'Error deleting case study: ' . $e->getMessage());
        }
    }
}
