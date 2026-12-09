<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\TeamDataTable;
use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TeamController extends Controller
{
    public function index(TeamDataTable $dt): View|JsonResponse
    {
        return $dt->render('admin.team.index');
    }

    public function create(): View
    {
        return view('admin.team.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $v = $request->validate([
            'full_name'     => ['required', 'string', 'max:255'],
            'position'      => ['required', 'string', 'max:255'],
            'bio'           => ['nullable', 'string'],
            'email'         => ['nullable', 'email', 'max:255'],
            'phone'         => ['nullable', 'string', 'max:50'],
            'photo'         => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:5120'],
            'facebook'      => ['nullable', 'url'],
            'twitter'       => ['nullable', 'url'],
            'linkedin'      => ['nullable', 'url'],
            'instagram'     => ['nullable', 'url'],
            'order'         => ['integer', 'min:0'],
            'status'        => ['required', 'in:active,inactive'],
        ]);

        // Build social links array
        $v['social_links'] = array_filter([
            'facebook'  => $request->facebook ?? null,
            'twitter'   => $request->twitter ?? null,
            'linkedin'  => $request->linkedin ?? null,
            'instagram' => $request->instagram ?? null,
        ]);

        // Handle photo upload
        if ($request->hasFile('photo')) {
            $v['photo'] = $request->file('photo')->store('team', 'public');
        }

        Team::create($v);
        return redirect()->route('admin.team.index')
            ->with('success', 'Team member created successfully.');
    }

    public function show(Team $team): View
    {
        return view('admin.team.show', compact('team'));
    }

    public function edit(Team $team): View
    {
        return view('admin.team.edit', compact('team'));
    }

    public function update(Request $request, Team $team): RedirectResponse
    {
        $v = $request->validate([
            'full_name'     => ['required', 'string', 'max:255'],
            'position'      => ['required', 'string', 'max:255'],
            'bio'           => ['nullable', 'string'],
            'email'         => ['nullable', 'email', 'max:255'],
            'phone'         => ['nullable', 'string', 'max:50'],
            'photo'         => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:5120'],
            'facebook'      => ['nullable', 'url'],
            'twitter'       => ['nullable', 'url'],
            'linkedin'      => ['nullable', 'url'],
            'instagram'     => ['nullable', 'url'],
            'order'         => ['integer', 'min:0'],
            'status'        => ['required', 'in:active,inactive'],
        ]);

        // Build social links array
        $v['social_links'] = array_filter([
            'facebook'  => $request->facebook ?? null,
            'twitter'   => $request->twitter ?? null,
            'linkedin'  => $request->linkedin ?? null,
            'instagram' => $request->instagram ?? null,
        ]);

        // Handle photo upload
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($team->photo) {
                Storage::disk('public')->delete($team->photo);
            }
            $v['photo'] = $request->file('photo')->store('team', 'public');
        }

        $team->update($v);
        return redirect()->route('admin.team.index')
            ->with('success', 'Team member updated successfully.');
    }

    public function destroy(Team $team): Response|JsonResponse
    {
        try {
            // Delete photo if exists
            if ($team->photo) {
                Storage::disk('public')->delete($team->photo);
            }

            $team->delete();

            // Return JSON for AJAX requests
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Team member deleted successfully.'
                ], 200);
            }

            return redirect()->route('admin.team.index')
                ->with('success', 'Team member deleted successfully.');
        } catch (\Exception $e) {
            // Return JSON error for AJAX requests
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to delete team member: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()->with('error', 'Failed to delete team member: ' . $e->getMessage());
        }
    }
}
