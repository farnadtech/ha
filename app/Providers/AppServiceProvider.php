<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // SmsService به صورت singleton
        $this->app->singleton(\App\Services\SmsService::class);
        $this->app->singleton(\App\Services\OtpService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register User observer to auto-create wallet
        \App\Models\User::observe(\App\Observers\UserObserver::class);

        // Auto-detect APP_URL from request — works on any domain/subdirectory
        $appUrl = config('app.url');
        if (!$this->app->runningInConsole()) {
            $request = $this->app['request'];
            $scheme  = $request->getScheme();
            $host    = $request->getHttpHost();

            // SCRIPT_NAME مثلاً: /haraj/public/index.php یا /public/index.php یا /index.php
            $scriptName = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
            // حذف /index.php از انتها
            $basePath = rtrim(str_replace('/index.php', '', $scriptName), '/');
            $appUrl = $scheme . '://' . $host . $basePath;

            config(['app.url' => $appUrl]);
            config(['app.asset_url' => $appUrl]);
        }
        \Illuminate\Support\Facades\URL::forceRootUrl($appUrl);

        // اگه HTTPS هست، force کن
        if (str_starts_with($appUrl, 'https://')) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        if ($this->app->environment('production') && config('app.force_https', false)) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }
        // Register Jalali date Blade directive
        \Illuminate\Support\Facades\Blade::directive('jalali', function ($expression) {
            return "<?php echo app(\App\Services\JalaliDateService::class)->toJalali($expression); ?>";
        });

        // Register Persian number Blade directive
        \Illuminate\Support\Facades\Blade::directive('persian', function ($expression) {
            return "<?php echo app(\App\Services\PersianNumberService::class)->toPersian($expression); ?>";
        });

        // Register currency formatting Blade directive
        \Illuminate\Support\Facades\Blade::directive('currency', function ($expression) {
            return "<?php echo app(\App\Services\PersianNumberService::class)->formatCurrency($expression); ?>";
        });

        // Register price formatting with Persian digits Blade directive
        \Illuminate\Support\Facades\Blade::directive('price', function ($expression) {
            return "<?php echo app(\App\Services\PersianNumberService::class)->formatNumber($expression, true); ?>";
        });

        // Register category components
        \Illuminate\Support\Facades\Blade::component('category-megamenu', \App\View\Components\CategoryMegamenu::class);
        \Illuminate\Support\Facades\Blade::component('category-selector', \App\View\Components\CategorySelector::class);
        \Illuminate\Support\Facades\Blade::component('listing-attributes', \App\View\Components\ListingAttributes::class);
    }
}
