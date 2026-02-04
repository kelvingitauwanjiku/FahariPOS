<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RolePermissionMiddleware
{
    public function handle(Request $request, Closure $next, ?string $permissionSlug = null): Response
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }

        // ✅ Super Admin bypass based on role slug
        if ($user->role && $user->role->slug === 'super-admin') {
            return $next($request);
        }

        // Check if user has a role
        if (!$user->role) {
            return redirect()->route('unauthorized')->with('error', 'No role assigned.');
        }

        // Permission Check
        if ($permissionSlug) {
            if (!$user->hasPermission($permissionSlug)) {
                return redirect()->route('unauthorized')
                    ->with('error', 'You do not have permission to access this resource.');
            }
        }

        return $next($request);
    }
}
