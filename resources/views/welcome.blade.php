<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet"/>
    <link href="{{ asset('css/vazirmatn-local.css') }}" rel="stylesheet"/>
    <link href="{{ asset('css/material-symbols-local.css') }}" rel="stylesheet"/>
    @php
        $colorPrimary = \App\Models\SiteSetting::get('color_primary', '#6366f1');
        $colorPrimaryHover = \App\Models\SiteSetting::get('color_primary_hover', '#4f46e5');
    @endphp
    <style>
    :root {
        --color-primary: {{ $colorPrimary }};
        --color-primary-hover: {{ $colorPrimaryHover }};
        --color-primary-rgb: {{ hexdec(substr($colorPrimary, 1, 2)) }}, {{ hexdec(substr($colorPrimary, 3, 2)) }}, {{ hexdec(substr($colorPrimary, 5, 2)) }};
    }
    </style>
</head>
<body class="font-vazirmatn antialiased">
    <div class="flex items-center justify-center min-h-screen bg-gradient-to-br from-primary-dyn to-primary-hover" style="background: linear-gradient(135deg, var(--color-primary), var(--color-primary-hover));">
        <div class="text-center">
            <h1 class="text-5xl font-bold text-white mb-4">
                سامانه مزایده ایرانی
            </h1>
            <p class="text-xl text-white/90 mb-8">
                پلتفرم حرفه‌ای مزایده آنلاین
            </p>
            <div class="flex gap-4 justify-center">
                <a href="{{ route('login') }}" class="px-6 py-3 bg-white text-surface-800 rounded-xl font-semibold hover:bg-surface-50 transition shadow-lg">
                    ورود
                </a>
                <a href="{{ route('register') }}" class="px-6 py-3 bg-transparent border-2 border-white text-white rounded-xl font-semibold hover:bg-white/10 transition">
                    ثبت‌نام
                </a>
            </div>
        </div>
    </div>
</body>
</html>
