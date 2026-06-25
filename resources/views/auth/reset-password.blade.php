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
    @endphp
    <title>تغییر رمز عبور | {{ $siteName }}{{ $siteTagline ? ' - ' . $siteTagline : '' }}</title>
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
    </style>
    <style>
        body { font-family: 'Vazirmatn', 'Manrope', sans-serif; }
        :root { --color-primary: #6366f1; --color-primary-hover: #4f46e5; --color-primary-rgb: 99, 102, 241; }
        .btn-primary-dyn { background: linear-gradient(135deg, var(--color-primary), var(--color-primary-hover)); color: #fff; transition: all 0.2s; }
        .btn-primary-dyn:hover { box-shadow: 0 4px 15px rgba(var(--color-primary-rgb), 0.35); transform: translateY(-1px); }
        .link-primary-dyn { color: var(--color-primary); } .link-primary-dyn:hover { color: var(--color-primary-hover); }
        .focus-ring-primary:focus { outline: none; box-shadow: 0 0 0 3px rgba(var(--color-primary-rgb), 0.2); border-color: var(--color-primary); }
    </style>
</head>
<body class="bg-surface-50 text-surface-800 antialiased min-h-screen flex items-center justify-center p-4">
    <div class="bg-white/90 backdrop-blur-xl rounded-3xl shadow-xl-premium overflow-hidden w-full max-w-md p-8 sm:p-12 border border-surface-200/40">
        <div style="display:flex; flex-direction:row; align-items:center; justify-content:center; gap:12px; margin-bottom:2rem; width:100%; direction:ltr;">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background-color: color-mix(in srgb, var(--color-primary) 10%, transparent);">
                <span class="material-symbols-outlined text-2xl" style="color: var(--color-primary);">gavel</span>
            </div>
            <h1 class="text-xl font-black tracking-tight" style="color: var(--color-primary);">
                حراج<span>استون</span>
            </h1>
        </div>
        
        <div class="mb-8">
            <div class="w-16 h-16 btn-primary-dyn rounded-2xl flex items-center justify-center text-white mx-auto mb-4 shadow-lg">
                <span class="material-symbols-outlined text-4xl">key</span>
            </div>
            <h2 class="text-2xl font-bold text-surface-900 mb-2 text-center">تغییر رمز عبور</h2>
            <p class="text-sm text-surface-500 text-center">رمز عبور جدید خود را وارد کنید</p>
        </div>
        
        @if($errors->any())
            <div class="bg-rose-50 border-r-4 border-rose-400 rounded-2xl p-4 mb-6">
                <div class="flex items-start">
                    <span class="material-symbols-outlined text-rose-500 ml-3">error</span>
                    <div class="flex-1">
                        @foreach($errors->all() as $error)
                            <p class="text-sm text-rose-700 font-medium">{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
        
        <form action="{{ route('password.update') }}" method="POST" class="space-y-6">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            
            <div>
                <label class="block text-sm font-semibold text-surface-700 mb-1.5">ایمیل</label>
                <div class="relative">
                    <input class="w-full px-4 py-3 bg-surface-50 border border-surface-200 rounded-2xl focus-ring-primary transition-colors pl-10"
                           name="email" 
                           value="{{ old('email', $email) }}"
                           placeholder="example@email.com" 
                           type="email"
                           readonly
                           required/>
                    <span class="material-symbols-outlined absolute left-3 top-3.5 text-surface-400">mail</span>
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-surface-700 mb-1.5">رمز عبور جدید</label>
                <div class="relative">
                    <input class="w-full px-4 py-3 bg-surface-50 border border-surface-200 rounded-2xl focus-ring-primary transition-colors pl-10"
                           name="password"
                           placeholder="حداقل ۸ کاراکتر" 
                           type="password"
                           required/>
                    <span class="material-symbols-outlined absolute left-3 top-3.5 text-surface-400">lock</span>
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-surface-700 mb-1.5">تکرار رمز عبور جدید</label>
                <div class="relative">
                    <input class="w-full px-4 py-3 bg-surface-50 border border-surface-200 rounded-2xl focus-ring-primary transition-colors pl-10"
                           name="password_confirmation"
                           placeholder="حداقل ۸ کاراکتر" 
                           type="password"
                           required/>
                    <span class="material-symbols-outlined absolute left-3 top-3.5 text-surface-400">lock</span>
                </div>
            </div>
            
            <button class="w-full btn-primary-dyn font-bold py-3.5 rounded-2xl shadow-lg transition-all transform active:scale-[0.98] flex items-center justify-center gap-2" type="submit">
                <span>تغییر رمز عبور</span>
                <span class="material-symbols-outlined text-lg">check_circle</span>
            </button>
        </form>
        
        <div class="mt-6 text-center">
            <a class="text-sm font-bold link-primary-dyn flex items-center justify-center gap-2" href="{{ route('login') }}">
                <span class="material-symbols-outlined text-lg rtl:rotate-180">arrow_back</span>
                <span>بازگشت به صفحه ورود</span>
            </a>
        </div>
        
        <div class="mt-8 text-center">
            <p class="text-xs text-surface-400">© {{ \App\Services\PersianNumberService::toPersian(\Morilog\Jalali\Jalalian::now()->format('Y')) }} تمامی حقوق محفوظ است</p>
        </div>
    </div>
</body>
</html>

