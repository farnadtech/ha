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
        $primaryColor = \App\Models\SiteSetting::get('color_primary', '#6366f1');
        $primaryHover = \App\Models\SiteSetting::get('color_primary_hover', '#4f46e5');
    @endphp
    <title>ورود | {{ $siteName }}{{ $siteTagline ? ' - ' . $siteTagline : '' }}</title>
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
    :root { --color-primary: {{ $primaryColor }}; --color-primary-hover: {{ $primaryHover }}; --color-primary-rgb: {{ hexdec(substr($primaryColor, 1, 2)) }}, {{ hexdec(substr($primaryColor, 3, 2)) }}, {{ hexdec(substr($primaryColor, 5, 2)) }}; }
    .btn-primary-dyn { background: linear-gradient(135deg, var(--color-primary), var(--color-primary-hover)); color: #fff; transition: all 0.2s; }
    .btn-primary-dyn:hover { box-shadow: 0 4px 15px rgba(var(--color-primary-rgb), 0.35); transform: translateY(-1px); }
    .link-primary-dyn { color: var(--color-primary); } .link-primary-dyn:hover { color: var(--color-primary-hover); }
    .focus-ring-primary:focus { outline: none; box-shadow: 0 0 0 3px rgba(var(--color-primary-rgb), 0.2); border-color: var(--color-primary); }
    </style>
</head>
<body class="bg-surface-50 text-surface-800 antialiased min-h-screen flex items-center justify-center p-4">
    <div class="bg-white/90 backdrop-blur-xl rounded-3xl shadow-xl-premium overflow-hidden w-full max-w-md p-8 sm:p-12 border border-surface-200/40">
        <x-auth-header />
        
        <div class="mb-8">
            <div class="w-16 h-16 btn-primary-dyn rounded-2xl flex items-center justify-center text-white mx-auto mb-4 shadow-lg">
                <span class="material-symbols-outlined text-4xl">login</span>
            </div>
            <h2 class="text-2xl font-bold text-surface-900 mb-2 text-center">خوش برگشتید</h2>
            <p class="text-sm text-surface-500 text-center">لطفا برای ورود اطلاعات خود را وارد کنید</p>
        </div>
        
        @if(session('status'))
            <div class="bg-emerald-50 border-r-4 border-emerald-500 rounded-2xl p-4 mb-6">
                <p class="text-sm text-emerald-700 font-medium">{{ session('status') }}</p>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-rose-50 border-r-4 border-rose-500 rounded-2xl p-4 mb-6">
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
        
        <form action="{{ route('login') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-surface-700 mb-1.5">ایمیل یا شماره تلفن</label>
                <div class="relative">
                    <input class="w-full px-4 py-3 bg-surface-50 border border-surface-200 rounded-2xl focus-ring-primary transition-all pl-10 text-surface-800 placeholder:text-surface-400"
                           name="login" 
                           value="{{ old('login') }}"
                           placeholder="example@email.com یا 09123456789" 
                           type="text"
                           required/>
                    <span class="material-symbols-outlined absolute left-3 top-3.5 text-surface-400">person</span>
                </div>
            </div>
            
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label class="block text-sm font-semibold text-surface-700">رمز عبور</label>
                    <a class="text-xs font-bold link-primary-dyn" href="{{ route('password.request') }}">
                        فراموش کردید؟
                    </a>
                </div>
                <div class="relative">
                    <input class="w-full px-4 py-3 bg-surface-50 border border-surface-200 rounded-2xl focus-ring-primary transition-all pl-10 text-surface-800 placeholder:text-surface-400"
                           name="password" 
                           placeholder="••••••••" 
                           type="password"
                           required/>
                    <span class="material-symbols-outlined absolute left-3 top-3.5 text-surface-400">lock</span>
                </div>
            </div>
            
            <button class="w-full btn-primary-dyn font-bold py-3.5 rounded-2xl shadow-lg transition-all transform active:scale-[0.98] flex items-center justify-center gap-2" type="submit">
                <span>ورود به حساب کاربری</span>
                <span class="material-symbols-outlined text-lg">arrow_forward</span>
            </button>
        </form>
        
        <div class="mt-6 text-center">
            <span class="text-sm text-surface-600">حساب کاربری ندارید؟</span>
            <a class="text-sm font-bold link-primary-dyn mr-1" href="{{ route('register') }}">
                ثبت‌نام کنید
            </a>
        </div>

        <div class="mt-4 pt-4 border-t border-surface-100 text-center">
            @if(\App\Models\SiteSetting::get('otp_enabled', true))
            <a href="{{ route('otp.login') }}" class="text-sm text-surface-500 hover:text-primary-dyn font-medium flex items-center justify-center gap-1 transition-colors">
                <span class="material-symbols-outlined text-base">sms</span>
                ورود با کد یکبار مصرف (OTP)
            </a>
            @endif
        </div>
        
        <div class="mt-8 text-center">
            <p class="text-xs text-surface-400">© {{ \App\Services\PersianNumberService::toPersian(\Morilog\Jalali\Jalalian::now()->format('Y')) }} تمامی حقوق محفوظ است</p>
        </div>
    </div>
</body>
</html>
