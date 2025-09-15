<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use App\Models\MasterDataLokasi;

class CheckLocationAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $locationId = null): Response
    {
        // Check if user is not authenticated - redirect to login
        if (!Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'Authentication required',
                    'message' => 'Please login to access this resource',
                    'redirect' => route('login')
                ], 401);
            }
            
            return redirect()->route('login')->with('error', 'Please login to access this page.');
        }

        $user = Auth::user();

        // Super admin bypasses all location checks
        if ($user->hasRole('super-admin')) {
            return $next($request);
        }

        // Get location ID from parameter or request
        $targetLocationId = $locationId ?? $request->input('location_id') ?? $request->route('location_id');

        // If no location specified, allow access (will be filtered by service layer)
        if (!$targetLocationId) {
            return $next($request);
        }

        // Check if user's roles have access to this location
        $userRoles = $user->roles;
        $hasAccess = false;

        foreach ($userRoles as $role) {
            if ($role->hasLocationAccess($targetLocationId)) {
                $hasAccess = true;
                break;
            }
        }

        if (!$hasAccess) {
            // Return 403 Forbidden if user doesn't have access
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'Access denied. You do not have permission to access this location.',
                    'location_id' => $targetLocationId
                ], 403);
            }

            abort(403, 'Access denied. You do not have permission to access this location.');
        }

        return $next($request);
    }
}
