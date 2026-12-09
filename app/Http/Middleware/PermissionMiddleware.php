<?php

namespace App\Http\Middleware;

use Closure;
use Symfony\Component\HttpFoundation\Response;
use Spatie\Permission\Middleware\PermissionMiddleware as SpatiePermissionMiddleware;

class PermissionMiddleware extends SpatiePermissionMiddleware
{
    /**
     * Handle an incoming request.
     * Overrides Spatie's PermissionMiddleware to redirect to home instead of showing 403 error
     */
    public function handle($request, Closure $next, ...$permissions): Response
    {
        // Check if user is authenticated
        if (!$request->user()) {
            return redirect()->route('login');
        }

        // Check if user has any of the required permissions
        foreach ($permissions as $permission) {
            if ($request->user()->can($permission)) {
                return $next($request);
            }
        }

        // User doesn't have required permission - redirect to home instead of abort(403)
        return redirect()->route('home')->with('error', 'You do not have permission to access this page.');
    }
}
