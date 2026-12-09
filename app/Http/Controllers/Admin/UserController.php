<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::with('roles')
            ->withTrashed($request->boolean('trashed'));

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($role = $request->get('role')) {
            $query->whereHas('roles', fn ($q) => $q->where('name', $role));
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $users = $query->latest()->paginate(15)->withQueryString();
        $roles = Role::orderBy('name')->get();

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function create(): View
    {
        $roles = Role::orderBy('name')->get();
        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request): RedirectResponse
    {
        // Validate base fields
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'role'     => ['required', 'exists:roles,name'],
            'status'   => ['required', Rule::in(['active', 'inactive'])],
            'avatar'   => ['nullable', 'image', 'max:2048'],
            'bio'      => ['nullable', 'string', 'max:2000'],
        ]);

        // Role restriction: only super_admin can assign super_admin role
        if ($validated['role'] === 'super_admin' && !auth()->user()->isSuperAdmin()) {
            return back()->withErrors(['role' => 'Only super admins can assign the super admin role.']);
        }

        // Non-super-admin users cannot assign roles they don't have
        if (!auth()->user()->isSuperAdmin() && !auth()->user()->hasRole($validated['role'])) {
            return back()->withErrors(['role' => 'You can only assign roles you have.']);
        }

        $user = User::create([
            'name'              => $validated['name'],
            'email'             => $validated['email'],
            'password'          => Hash::make($validated['password']),
            'status'            => $validated['status'],
            'bio'               => $validated['bio'] ?? null,
            'email_verified_at' => now(), // Admin-created accounts are pre-verified
        ]);

        if ($request->hasFile('avatar')) {
            $user->avatar = $request->file('avatar')->store('avatars', 'public');
            $user->save();
        }

        $user->assignRole($validated['role']);

        return redirect()->route('admin.users.index')
            ->with('success', "User {$user->name} created successfully.");
    }

    public function show(User $user): View
    {
        $user->load('roles', 'permissions', 'addresses');
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user): View
    {
        $roles = Role::orderBy('name')->get();
        $user->load('roles');
        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name'   => ['required', 'string', 'max:255'],
            'email'  => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'role'   => ['required', 'exists:roles,name'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'avatar' => ['nullable', 'image', 'max:2048'],
            'bio'    => ['nullable', 'string', 'max:2000'],
        ]);

        $authUser = auth()->user();
        $isSuperAdmin = $authUser->isSuperAdmin();

        // ── Prevent non-super-admins from assigning super_admin role ──
        if ($validated['role'] === 'super_admin' && !$isSuperAdmin) {
            return back()->withErrors(['role' => 'Only super admins can assign the super admin role.']);
        }

        // ── Prevent non-super-admins from removing super_admin role ──
        if ($user->hasRole('super_admin') && $validated['role'] !== 'super_admin' && !$isSuperAdmin) {
            return back()->withErrors(['role' => 'Only super admins can remove the super admin role.']);
        }

        // ── Prevent super_admin demotion if they're the last one ──
        if ($user->id === auth()->id() && $validated['role'] !== 'super_admin' && $user->hasRole('super_admin')) {
            $otherSuperAdmins = User::whereHas('roles', fn ($q) => $q->where('name', 'super_admin'))
                ->where('id', '!=', $user->id)->count();
            if ($otherSuperAdmins === 0) {
                return back()->withErrors(['role' => 'Cannot remove the last super admin role.']);
            }
        }

        $user->update([
            'name'   => $validated['name'],
            'email'  => $validated['email'],
            'status' => $validated['status'],
            'bio'    => $validated['bio'] ?? null,
        ]);

        if ($request->hasFile('avatar')) {
            $user->avatar = $request->file('avatar')->store('avatars', 'public');
            $user->save();
        }

        $user->syncRoles($validated['role']);

        return redirect()->route('admin.users.index')
            ->with('success', "User {$user->name} updated successfully.");
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['error' => 'You cannot delete your own account.']);
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', "User {$user->name} has been deleted.");
    }

    public function restore(int $id): RedirectResponse
    {
        $user = User::withTrashed()->findOrFail($id);
        $user->restore();

        return redirect()->route('admin.users.index')
            ->with('success', "User {$user->name} has been restored.");
    }

    public function forceDelete(int $id): RedirectResponse
    {
        $user = User::withTrashed()->findOrFail($id);

        if ($user->id === auth()->id()) {
            return back()->withErrors(['error' => 'You cannot permanently delete your own account.']);
        }

        $user->forceDelete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User permanently deleted.');
    }

    public function toggleStatus(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['error' => 'You cannot change your own status.']);
        }

        $user->update(['status' => $user->status === 'active' ? 'inactive' : 'active']);

        return back()->with('success', "User status updated to {$user->status}.");
    }

    public function updatePassword(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Password updated successfully.');
    }
}
