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
        Route::bind('listing', function ($value, $route) {
            // اگر مقدار عدد است، ابتدا با ID پیدا کن، اگر نبود با slug
            if (is_numeric($value)) {
                $listing = \App\Models\Listing::find($value);
                if ($listing) return $listing;
                // اگر با ID پیدا نشد، با slug امتحان کن (slug عددی)
                return \App\Models\Listing::where('slug', $value)->firstOrFail();
            }
            // slug معمولی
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

        // Rate limit for login / password attempts (A07:2021 — Identification and Authentication Failures)
        RateLimiter::for('login', function (Request $request) {
            $tooMany = function () use ($request) {
                $message = 'تعداد تلاش‌های ورود بیش از حد مجاز است. لطفاً یک دقیقه صبر کنید و دوباره تلاش کنید.';
                if ($request->expectsJson()) {
                    return response()->json(['message' => $message], 429);
                }

                return redirect()->route('login')
                    ->withErrors(['login' => $message])
                    ->withInput($request->only('login'));
            };

            $loginKey = sha1(strtolower((string) $request->input('login', '')));

            return [
                Limit::perMinute(5)->by($request->ip())->response($tooMany),
                Limit::perMinute(10)->by($loginKey . '|' . $request->ip())->response($tooMany),
            ];
        });

        // فرم‌های حساس دیگر (تغییر رمز بدون اشتراک سهمیه با ورود عادی)
        RateLimiter::for('auth-forms', function (Request $request) {
            $tooMany = function () use ($request) {
                $message = 'تعداد درخواست‌ها بیش از حد مجاز است. لطفاً یک دقیقه صبر کنید.';
                if ($request->expectsJson()) {
                    return response()->json(['message' => $message], 429);
                }

                return redirect()->route('password.request')->withErrors(['phone' => $message])->withInput();
            };

            return Limit::perMinute(10)->by($request->ip())->response($tooMany);
        });

        // ارسال OTP / SMS — محدودیت per-IP برای جلوگیری از سوءاستفاده و بار روی سرور
        RateLimiter::for('otp-send', function (Request $request) {
            $tooMany = function () use ($request) {
                $message = 'تعداد درخواست ارسال کد بیش از حد مجاز است. لطفاً چند دقیقه صبر کنید.';
                if ($request->expectsJson()) {
                    return response()->json(['success' => false, 'message' => $message], 429);
                }

                return back()->withErrors(['phone' => $message])->withInput();
            };

            return [
                Limit::perMinute(8)->by($request->ip())->response($tooMany),
            ];
        });

        // تأیید کد OTP — محدود brute-force شش رقم
        RateLimiter::for('otp-verify', function (Request $request) {
            $tooMany = function () use ($request) {
                $message = 'تعداد تلاش‌های تأیید کد بیش از حد مجاز است. لطفاً کمی صبر کنید.';
                if ($request->expectsJson()) {
                    return response()->json(['success' => false, 'message' => $message], 429);
                }

                return back()->withErrors(['code' => $message])->withInput();
            };

            return Limit::perMinute(20)->by($request->ip())->response($tooMany);
        });

        RateLimiter::for('register-submit', function (Request $request) {
            $tooMany = function () use ($request) {
                $message = 'تعداد درخواست‌های ثبت‌نام بیش از حد مجاز است. لطفاً بعداً تلاش کنید.';
                if ($request->expectsJson()) {
                    return response()->json(['message' => $message], 429);
                }

                return back()->withErrors(['email' => $message])->withInput();
            };

            return Limit::perMinute(5)->by($request->ip())->response($tooMany);
        });

        // ورود/ثبت‌نام API (Sanctum) — جلوگیری از brute-force و اسپم حساب
        RateLimiter::for('api-auth', function (Request $request) {
            return Limit::perMinute(10)->by($request->ip())
                ->response(function () {
                    return response()->json([
                        'message' => 'تعداد درخواست‌ها بیش از حد مجاز است. لطفاً یک دقیقه صبر کنید.',
                    ], 429);
                });
        });

        // Rate limit for wallet fund additions - 5 per minute per user
        RateLimiter::for('wallet-funds', function (Request $request) {
            return Limit::perMinute(5)->by($request->user()?->id ?: $request->ip())
                ->response(function () {
                    return back()->withErrors(['amount' => 'تعداد درخواست‌های شارژ کیف پول بیش از حد مجاز است. لطفاً یک دقیقه صبر کنید.']);
                });
        });

        // Rate limit for wallet withdrawals - 3 per minute per user
        RateLimiter::for('wallet-withdraw', function (Request $request) {
            return Limit::perMinute(3)->by($request->user()?->id ?: $request->ip())
                ->response(function () {
                    return back()->withErrors(['amount' => 'تعداد درخواست‌های برداشت بیش از حد مجاز است. لطفاً یک دقیقه صبر کنید.']);
                });
        });
    }
}
