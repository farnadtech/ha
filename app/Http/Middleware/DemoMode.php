<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DemoMode
{
    /**
     * اگه کاربر demo باشه، هیچ عملیات نوشتنی مجاز نیست
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->is_demo && !$request->isMethod('GET') && !$request->isMethod('HEAD')) {
            // logout همیشه مجاز است
            if ($request->is('logout') || $request->routeIs('logout')) {
                return $next($request);
            }

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'message' => 'در حساب دمو امکان تغییر وجود ندارد.',
                ], 403);
            }

            return back()->with('error', 'در حساب نمایشی امکان انجام این عملیات وجود ندارد.');
        }

        return $next($request);
    }
}
