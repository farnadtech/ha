<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to the "home" route for your application.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/';

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     */
    public function boot(): void
    {
        $this->configureRateLimiting();

        // Custom binding: listing در admin می‌تواند slug یا ID باشد
        // فقط در context ادمین از ID پشتیبانی می‌کنیم
        Route::bind('listing', function ($value, $route) {
            // بررسی اینکه آیا در مسیر admin هستیم
            $routeName = $route->getName() ?? '';
            $uri = $route->uri() ?? '';
            $isAdmin = str_starts_with($routeName, 'admin.') || str_contains($uri, 'admin/');

            if ($isAdmin && is_numeric($value)) {
                return \App\Models\Listing::findOrFail($value);
            }
            return \App\Models\Listing::where('slug', $value)->firstOrFail();
        });

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }

    /**
     * Configure the rate limiters for the application.
     */
    protected function configureRateLimiting(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        // Rate limit for bidding - 10 bids per minute per user
        RateLimiter::for('bids', function (Request $request) {
            return Limit::perMinute(10)->by($request->user()?->id ?: $request->ip())
                ->response(function () {
                    return response()->json([
                        'message' => 'تعداد درخواست‌های شما بیش از حد مجاز است. لطفاً کمی صبر کنید.'
                    ], 429);
                });
        });

        // Rate limit for login attempts - 5 per minute
        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });
    }
}
