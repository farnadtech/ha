<!DOCTYPE html>
<html dir="rtl" lang="fa">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    @php
        $siteName = \App\Models\SiteSetting::get('site_name', 'حراجیو');
        $siteTagline = \App\Models\SiteSetting::get('site_tagline', '');
        $siteFavicon = \App\Models\SiteSetting::get('site_favicon', '');
        $faviconUrl = $siteFavicon ? rtrim(config('app.url'), '/') . '/storage/' . $siteFavicon : '';
        $primaryColor = \App\Models\SiteSetting::get('color_primary', '#135bec');
        $primaryHover = \App\Models\SiteSetting::get('color_primary_hover', '#0e4bc7');
        $siteLogo = \App\Models\SiteSetting::get('site_logo', '');
        $siteIcon = \App\Models\SiteSetting::get('site_icon', 'gavel');
    @endphp
    <title>فراموشی رمز عبور | {{ $siteName }}{{ $siteTagline ? ' - ' . $siteTagline : '' }}</title>
    @if($faviconUrl)<link rel="icon" type="image/png" href="{{ $faviconUrl }}"><link rel="shortcut icon" href="{{ $faviconUrl }}">@endif
    <link href="{{ asset('css/app.css') }}" rel="stylesheet"/>
    <link href="{{ asset('css/vazirmatn-local.css') }}" rel="stylesheet"/>
    <style>
    @font-face {
        font-family: 'Material Symbols Outlined';
        font-style: normal;
        font-weight: 100 700;
        font-display: block;
        src: url('{{ asset('fonts/MaterialSymbolsOutlined.woff2') }}') format('woff2');
    }
    .material-symbols-outlined {
        font-family: 'Material Symbols Outlined';
        font-weight: normal;
        font-style: normal;
        font-size: 24px;
        line-height: 1;
        letter-spacing: normal;
        text-transform: none;
        display: inline-block;
        white-space: nowrap;
        direction: ltr;
        -webkit-font-feature-settings: 'liga';
        font-feature-settings: 'liga';
        -webkit-font-smoothing: antialiased;
    }
    body { font-family: 'Vazirmatn', sans-serif; }
    :root { --color-primary: {{ $primaryColor }}; --color-primary-hover: {{ $primaryHover }}; }
    .text-primary { color: var(--color-primary) !important; }
    .bg-primary { background-color: var(--color-primary) !important; }
    .bg-primary\/10 { background-color: color-mix(in srgb, var(--color-primary) 10%, transparent) !important; }
    .hover\:bg-primary-hover:hover { background-color: var(--color-primary-hover) !important; }
    .focus\:border-primary:focus { border-color: var(--color-primary) !important; }
    .shadow-blue-500\/30 { box-shadow: 0 4px 14px color-mix(in srgb, var(--color-primary) 30%, transparent) !important; }
    :root { --color-primary-rgb: {{ hexdec(substr($primaryColor, 1, 2)) }}, {{ hexdec(substr($primaryColor, 3, 2)) }}, {{ hexdec(substr($primaryColor, 5, 2)) }}; }
    .btn-primary-dyn { background: linear-gradient(135deg, var(--color-primary), var(--color-primary-hover)); color: #fff; transition: all 0.2s; }
    .btn-primary-dyn:hover { box-shadow: 0 4px 15px rgba(var(--color-primary-rgb), 0.35); transform: translateY(-1px); }
    .link-primary-dyn { color: var(--color-primary); } .link-primary-dyn:hover { color: var(--color-primary-hover); }
    .focus-ring-primary:focus { outline: none; box-shadow: 0 0 0 3px rgba(var(--color-primary-rgb), 0.2); border-color: var(--color-primary); }
    </style>
</head>
<body class="bg-surface-50 text-surface-800 antialiased min-h-screen flex items-center justify-center p-4">
    <div class="bg-white/90 backdrop-blur-xl rounded-3xl shadow-xl-premium w-full max-w-md p-8 sm:p-12 border border-surface-200/40">

        {{-- لوگو --}}
        <div style="display:flex; flex-direction:row; align-items:center; justify-content:center; gap:12px; margin-bottom:2rem; width:100%; direction:ltr;">
            @if($siteLogo)
                <img src="{{ rtrim(config('app.url'), '/') . '/storage/' . $siteLogo }}" alt="{{ $siteName }}" class="h-10 w-auto object-contain">
            @else
                <div class="w-11 h-11 rounded-2xl flex items-center justify-center btn-primary-dyn shadow-lg">
                    <span class="material-symbols-outlined text-2xl text-white">{{ $siteIcon }}</span>
                </div>
            @endif
            <h1 class="text-xl font-black tracking-tight" style="color: var(--color-primary);">{{ $siteName }}</h1>
        </div>

        <div class="mb-8 text-center">
            <div class="w-16 h-16 btn-primary-dyn rounded-2xl flex items-center justify-center text-white mx-auto mb-4 shadow-lg">
                <span class="material-symbols-outlined text-4xl">lock_reset</span>
            </div>
            <h2 class="text-2xl font-bold text-surface-900 mb-2">فراموشی رمز عبور</h2>
            <p class="text-sm text-surface-500">شماره موبایل یا ایمیل خود را وارد کنید تا کد تایید ارسال شود</p>
        </div>

        @if(session('status'))
            <div class="bg-emerald-50 border-r-4 border-emerald-400 rounded-2xl p-4 mb-6">
                <p class="text-sm text-emerald-700 font-medium">{{ session('status') }}</p>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-rose-50 border-r-4 border-rose-400 rounded-2xl p-4 mb-6">
                @foreach($errors->all() as $error)
                    <p class="text-sm text-rose-700 font-medium">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('password.otp.send') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-surface-700 mb-1.5">شماره موبایل یا ایمیل</label>
                <div class="relative">
                    <input class="w-full px-4 py-3 bg-surface-50 border border-surface-200 rounded-2xl focus-ring-primary transition-colors pl-10"
                           name="identifier"
                           value="{{ old('identifier') }}"
                           placeholder="09123456789 یا example@email.com"
                           type="text"
                           required/>
                    <span class="material-symbols-outlined absolute left-3 top-3.5 text-surface-400">person</span>
                </div>
            </div>

            <button type="submit"
                    class="w-full btn-primary-dyn font-bold py-3.5 rounded-2xl shadow-lg transition-all transform active:scale-[0.98] flex items-center justify-center gap-2">
                <span>ارسال کد تایید</span>
                <span class="material-symbols-outlined text-lg">send</span>
            </button>
        </form>

        <div class="mt-6 pt-6 border-t border-surface-100 text-center">
            <a href="{{ route('login') }}" class="text-sm font-bold link-primary-dyn flex items-center justify-center gap-1">
                <span class="material-symbols-outlined text-base">arrow_back</span>
                بازگشت به صفحه ورود
            </a>
        </div>

        <div class="mt-8 text-center">
            <p class="text-xs text-surface-400">© {{ date('Y') }} {{ $siteName }} - تمامی حقوق محفوظ است</p>
        </div>
    </div>
</body>
</html>
