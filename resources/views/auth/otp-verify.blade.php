<!DOCTYPE html>
<html dir="rtl" lang="fa">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    @php
        $siteFavicon = \App\Models\SiteSetting::get('site_favicon', '');
        $faviconUrl = $siteFavicon ? rtrim(config('app.url'), '/') . '/storage/' . $siteFavicon : '';
    @endphp
    <title>تایید کد | {{ \App\Models\SiteSetting::get('site_name', 'حراجیو') }}</title>
    @if($faviconUrl)<link rel="icon" type="image/png" href="{{ $faviconUrl }}"><link rel="shortcut icon" href="{{ $faviconUrl }}">@endif
    <link href="{{ asset('css/app.css') }}" rel="stylesheet"/>
    <link href="{{ asset('css/vazirmatn-local.css') }}" rel="stylesheet"/>
    @php
        $primaryColor = \App\Models\SiteSetting::get('color_primary', '#135bec');
        $primaryHover = \App\Models\SiteSetting::get('color_primary_hover', '#0e4bc7');
    @endphp
    <link href="{{ asset('css/material-symbols-local.css') }}" rel="stylesheet"/>
    <style>
    body { font-family: 'Vazirmatn', sans-serif; }
    :root {
        --color-primary: {{ $primaryColor }};
        --color-primary-hover: {{ $primaryHover }};
    }
    .text-primary { color: var(--color-primary) !important; }
    .bg-primary { background-color: var(--color-primary) !important; }
    .border-primary { border-color: var(--color-primary) !important; }
    .bg-primary\/10 { background-color: color-mix(in srgb, var(--color-primary) 10%, transparent) !important; }
    .focus\:border-primary:focus { border-color: var(--color-primary) !important; }
    .hover\:bg-primary-hover:hover { background-color: var(--color-primary-hover) !important; }
    .shadow-blue-500\/30 { box-shadow: 0 4px 14px color-mix(in srgb, var(--color-primary) 30%, transparent) !important; }
    .btn-primary-dyn { background: linear-gradient(135deg, var(--color-primary), var(--color-primary-hover)); color: #fff; transition: all 0.2s; }
    .btn-primary-dyn:hover { box-shadow: 0 4px 15px rgba(var(--color-primary-rgb), 0.35); transform: translateY(-1px); }
    .focus-ring-primary:focus { outline: none; box-shadow: 0 0 0 3px rgba(var(--color-primary-rgb), 0.2); border-color: var(--color-primary); }
    .link-primary-dyn { color: var(--color-primary); } .link-primary-dyn:hover { color: var(--color-primary-hover); }
    .bg-primary-dyn-8 { background-color: rgba(var(--color-primary-rgb), 0.08); }
    --color-primary-rgb: {{ hexdec(substr($primaryColor, 1, 2)) }}, {{ hexdec(substr($primaryColor, 3, 2)) }}, {{ hexdec(substr($primaryColor, 5, 2)) }};

    /* ورودی کد OTP */
    .otp-input {
        letter-spacing: 0.5em;
        text-align: center;
        font-size: 1.5rem;
        font-weight: bold;
    }

    /* تایمر countdown */
    #resend-timer { transition: opacity 0.3s; }
    </style>
</head>
<body class="bg-surface-50 text-surface-900 antialiased min-h-screen flex items-center justify-center p-4">
    <div class="bg-white/95 backdrop-blur-xl rounded-3xl shadow-xl-premium overflow-hidden w-full max-w-md p-8 sm:p-12 border border-white/60">

        <x-auth-header />

        <div class="mb-8">
            <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center text-green-600 mx-auto mb-4">
                <span class="material-symbols-outlined text-4xl">mark_email_read</span>
            </div>
            <h2 class="text-2xl font-bold text-surface-800 mb-2 text-center">کد تایید را وارد کنید</h2>
            <p class="text-sm text-surface-500 text-center">
                کد ۶ رقمی به شماره
                <span class="font-bold text-surface-700 mx-1" dir="ltr">{{ $phone }}</span>
                ارسال شد
            </p>
        </div>

        @if($errors->any())
            <div class="bg-rose-50 border-r-4 border-rose-500 rounded-xl p-4 mb-6">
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

        <form action="{{ route('otp.login.verify') }}" method="POST" class="space-y-5">
            @csrf
            <input type="hidden" name="phone" value="{{ $phone }}">

            <div>
                <label class="block text-sm font-medium text-surface-700 mb-2 text-center">کد تایید</label>
                <input class="otp-input w-full px-4 py-4 bg-surface-50 border-2 border-surface-200 rounded-xl focus-ring-primary transition-colors"
                       name="code"
                       type="text"
                       inputmode="numeric"
                       maxlength="6"
                       placeholder="● ● ● ● ● ●"
                       autocomplete="one-time-code"
                       autofocus
                       required/>
            </div>

            <!-- تایمر -->
            <div class="text-center text-sm text-surface-500" id="resend-timer">
                ارسال مجدد کد تا
                <span id="countdown" class="font-bold link-primary-dyn">۰۲:۰۰</span>
            </div>

            <!-- دکمه ارسال مجدد (مخفی تا پایان تایمر) -->
            <div class="text-center hidden" id="resend-btn-wrap">
                <button type="button" onclick="document.getElementById('resend-form').submit()"
                        class="text-sm font-bold link-primary-dyn underline">
                    ارسال مجدد کد
                </button>
            </div>

            <button type="submit"
                    class="w-full btn-primary-dyn font-bold py-3.5 rounded-xl transition-all transform active:scale-[0.98] flex items-center justify-center gap-2">
                <span>تایید و ورود</span>
                <span class="material-symbols-outlined text-lg">verified</span>
            </button>
        </form>

        {{-- فرم ارسال مجدد — خارج از فرم اصلی --}}
        <form id="resend-form" action="{{ route('otp.resend') }}" method="POST" class="hidden">
            @csrf
            <input type="hidden" name="phone" value="{{ $phone }}">
            <input type="hidden" name="purpose" value="{{ $purpose ?? 'login' }}">
        </form>

        <div class="mt-6 text-center">
            <a href="{{ $purpose === 'login' ? route('otp.login') : route('register') }}"
               class="text-sm text-surface-500 hover:text-surface-700 flex items-center justify-center gap-1">
                <span class="material-symbols-outlined text-base">arrow_back</span>
                تغییر شماره موبایل
            </a>
        </div>

        <div class="mt-8 text-center">
            <p class="text-xs text-surface-400">© {{ \App\Services\PersianNumberService::toPersian(\Morilog\Jalali\Jalalian::now()->format('Y')) }} تمامی حقوق محفوظ است</p>
        </div>
    </div>

    <script>
    // Countdown timer - 2 minutes
    let seconds = 120;
    const countdownEl = document.getElementById('countdown');
    const timerWrap   = document.getElementById('resend-timer');
    const resendWrap  = document.getElementById('resend-btn-wrap');

    function toPersianDigits(n) {
        return String(n).replace(/\d/g, d => '۰۱۲۳۴۵۶۷۸۹'[d]);
    }

    function updateTimer() {
        const m = Math.floor(seconds / 60);
        const s = seconds % 60;
        const display = toPersianDigits(String(m).padStart(2, '0')) + ':' + toPersianDigits(String(s).padStart(2, '0'));
        countdownEl.textContent = display;

        if (seconds <= 0) {
            timerWrap.classList.add('hidden');
            resendWrap.classList.remove('hidden');
            return;
        }
        seconds--;
        setTimeout(updateTimer, 1000);
    }

    updateTimer();

    // فقط عدد قبول کن
    document.querySelector('input[name="code"]').addEventListener('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 6);
    });
    </script>
</body>
</html>
