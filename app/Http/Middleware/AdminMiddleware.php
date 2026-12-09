<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Require the user to have at least one admin-level role.
     * Roles allowed: super_admin, admin, manager, editor, viewer
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()) {
            return redirect()->route('login');
        }

        $adminRoles = ['super_admin', 'admin', 'manager', 'editor', 'viewer'];

        if (! $request->user()->hasAnyRole($adminRoles)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Access denied. Admin area only.'], 403);
            }

            // Redirect based on user role
            $user = $request->user();
            if ($user->hasRole('viewer')) {
                return redirect()->route('home')->with('error', 'You do not have permission to access this page.');
            }
            
            return redirect()->route('dashboard')->with('error', 'You do not have permission to access this page.');
        }

        return $next($request);
    }
}
