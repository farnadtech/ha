<!DOCTYPE html>
<html dir="rtl" lang="fa">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    @php
        $siteFavicon = \App\Models\SiteSetting::get('site_favicon', '');
        $faviconUrl = $siteFavicon ? rtrim(config('app.url'), '/') . '/storage/' . $siteFavicon : '';
    @endphp
    <title>تایید کد | {{ \App\Models\SiteSetting::get('site_name', 'حراج‌استون') }}</title>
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
<body class="bg-gray-50 text-gray-900 antialiased min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden w-full max-w-md p-8 sm:p-12">

        <x-auth-header />

        <div class="mb-8">
            <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center text-green-600 mx-auto mb-4">
                <span class="material-symbols-outlined text-4xl">mark_email_read</span>
            </div>
            <h2 class="text-2xl font-bold text-gray-900 mb-2 text-center">کد تایید را وارد کنید</h2>
            <p class="text-sm text-gray-500 text-center">
                کد ۶ رقمی به شماره
                <span class="font-bold text-gray-700 mx-1" dir="ltr">{{ $phone }}</span>
                ارسال شد
            </p>
        </div>

        @if($errors->any())
            <div class="bg-red-50 border-r-4 border-red-500 rounded-lg p-4 mb-6">
                <div class="flex items-start">
                    <span class="material-symbols-outlined text-red-500 ml-3">error</span>
                    <div class="flex-1">
                        @foreach($errors->all() as $error)
                            <p class="text-sm text-red-700 font-medium">{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        <form action="{{ route('otp.login.verify') }}" method="POST" class="space-y-5">
            @csrf
            <input type="hidden" name="phone" value="{{ $phone }}">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2 text-center">کد تایید</label>
                <input class="otp-input w-full px-4 py-4 bg-gray-50 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors"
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
            <div class="text-center text-sm text-gray-500" id="resend-timer">
                ارسال مجدد کد تا
                <span id="countdown" class="font-bold text-primary">۰۲:۰۰</span>
            </div>

            <!-- دکمه ارسال مجدد (مخفی تا پایان تایمر) -->
            <div class="text-center hidden" id="resend-btn-wrap">
                <button type="button" onclick="document.getElementById('resend-form').submit()"
                        class="text-sm font-bold text-primary hover:text-primary-hover underline">
                    ارسال مجدد کد
                </button>
            </div>

            <button type="submit"
                    class="w-full bg-primary hover:bg-primary-hover text-white font-bold py-3.5 rounded-xl shadow-lg shadow-blue-500/30 transition-all transform active:scale-[0.98] flex items-center justify-center gap-2">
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
               class="text-sm text-gray-500 hover:text-gray-700 flex items-center justify-center gap-1">
                <span class="material-symbols-outlined text-base">arrow_back</span>
                تغییر شماره موبایل
            </a>
        </div>

        <div class="mt-8 text-center">
            <p class="text-xs text-gray-400">© {{ \App\Services\PersianNumberService::toPersian(\Morilog\Jalali\Jalalian::now()->format('Y')) }} تمامی حقوق محفوظ است</p>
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
