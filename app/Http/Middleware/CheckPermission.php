<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * Usage: ->middleware('permission:view_listings')
     *        ->middleware('permission:view_listings,manage_listings')
     *
     * Admins always bypass all permission checks.
     * For staff, checks if they have at least one of the given permissions.
     */
    public function handle(Request $request, Closure $next, string ...$permissions): Response
    {
        $user = $request->user();

        if (!$user) {
            abort(403, 'دسترسی غیرمجاز');
        }

        // Admins bypass all permission checks
        if ($user->isAdmin()) {
            return $next($request);
        }

        // Staff must have at least one of the required permissions
        if ($user->isStaff() && $user->hasAnyPermission($permissions)) {
            return $next($request);
        }

        abort(403, 'شما دسترسی لازم برای این بخش را ندارید.');
    }
}
