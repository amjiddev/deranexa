<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\KpiSectionDataTable;
use App\Http\Controllers\Controller;
use App\Models\KpiSection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class KpiController extends Controller
{
    public function index(KpiSectionDataTable $dt): View|JsonResponse
    {
        return $dt->render('admin.kpi.index');
    }

    public function create(): View
    {
        return view('admin.kpi.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $v = $request->validate([
            'title'           => ['required','string','max:255'],
            'description'     => ['nullable','string'],
            'count'           => ['required','string','max:50'],
            'icon'            => ['nullable','string','max:100'],
            'show_on_landing' => ['boolean'],
            'order'           => ['integer','min:0'],
        ]);

        KpiSection::create($v);
        return redirect()->route('admin.kpi.index')->with('success','KPI section created.');
    }

    public function edit(KpiSection $kpi): View
    {
        return view('admin.kpi.edit', compact('kpi'));
    }

    public function update(Request $request, KpiSection $kpi): RedirectResponse
    {
        $v = $request->validate([
            'title'           => ['required','string','max:255'],
            'description'     => ['nullable','string'],
            'count'           => ['required','string','max:50'],
            'icon'            => ['nullable','string','max:100'],
            'show_on_landing' => ['boolean'],
            'order'           => ['integer','min:0'],
        ]);

        $kpi->update($v);
        return redirect()->route('admin.kpi.index')->with('success','KPI section updated.');
    }

    public function destroy(KpiSection $kpi): Response|JsonResponse
    {
        try {
            $kpi->delete();

            // Return JSON for AJAX requests
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'KPI section deleted successfully.'
                ], 200);
            }

            return redirect()->route('admin.kpi.index')->with('success','KPI section deleted.');
        } catch (\Exception $e) {
            // Return JSON error for AJAX requests
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to delete KPI section: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()->with('error', 'Failed to delete KPI section: ' . $e->getMessage());
        }
    }
}
