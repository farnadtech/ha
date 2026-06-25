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
    <title>ثبت‌نام | {{ $siteName }}{{ $siteTagline ? ' - ' . $siteTagline : '' }}</title>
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
    .border-primary { border-color: var(--color-primary) !important; }
    .bg-primary\/10 { background-color: color-mix(in srgb, var(--color-primary) 10%, transparent) !important; }
    .focus\:border-primary:focus { border-color: var(--color-primary) !important; }
    .hover\:bg-primary-hover:hover { background-color: var(--color-primary-hover) !important; }
    :root { --color-primary-rgb: {{ hexdec(substr($primaryColor, 1, 2)) }}, {{ hexdec(substr($primaryColor, 3, 2)) }}, {{ hexdec(substr($primaryColor, 5, 2)) }}; }
    .btn-primary-dyn { background: linear-gradient(135deg, var(--color-primary), var(--color-primary-hover)); color: #fff; transition: all 0.2s; }
    .btn-primary-dyn:hover { box-shadow: 0 4px 15px rgba(var(--color-primary-rgb), 0.35); transform: translateY(-1px); }
    .link-primary-dyn { color: var(--color-primary); } .link-primary-dyn:hover { color: var(--color-primary-hover); }
    .focus-ring-primary:focus { outline: none; box-shadow: 0 0 0 3px rgba(var(--color-primary-rgb), 0.2); border-color: var(--color-primary); }
    </style>
</head>
<body class="bg-surface-50 text-surface-800 antialiased min-h-screen flex items-center justify-center p-4">
    <div class="bg-white/90 backdrop-blur-xl rounded-3xl shadow-xl-premium overflow-hidden w-full max-w-md p-8 sm:p-12 border border-surface-200/40">
        <div style="display:flex; flex-direction:row; align-items:center; justify-content:center; gap:12px; margin-bottom:2rem; width:100%; direction:ltr;">
            @if($siteLogo)
                <img src="{{ url('storage/' . $siteLogo) }}" alt="{{ $siteName }}" class="h-10 w-auto object-contain">
            @else
                <div class="w-11 h-11 rounded-2xl flex items-center justify-center btn-primary-dyn shadow-lg">
                    <span class="material-symbols-outlined text-2xl text-white">{{ $siteIcon }}</span>
                </div>
            @endif
            <h1 class="text-xl font-black tracking-tight" style="color: var(--color-primary);">{{ $siteName }}</h1>
        </div>
        
        <div class="mb-8">
            <div class="w-16 h-16 btn-primary-dyn rounded-2xl flex items-center justify-center text-white mx-auto mb-4 shadow-lg">
                <span class="material-symbols-outlined text-4xl">person_add</span>
            </div>
            <h2 class="text-2xl font-bold text-surface-900 mb-2 text-center">ساخت حساب جدید</h2>
            <p class="text-sm text-surface-500 text-center">به بزرگترین پلتفرم حراجی آنلاین ایران بپیوندید</p>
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
        
        <!-- OTP Modal -->
        <div id="otpModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-surface-900/40 backdrop-blur-sm">
            <div class="bg-white/95 backdrop-blur-xl rounded-3xl shadow-xl-premium p-8 w-full max-w-sm mx-4 border border-surface-200/60">
                <div class="text-center mb-6">
                    <div class="w-16 h-16 bg-gradient-to-br from-emerald-500 to-green-500 rounded-2xl flex items-center justify-center text-white mx-auto mb-4 shadow-lg">
                        <span class="material-symbols-outlined text-4xl">sms</span>
                    </div>
                    <h3 class="text-xl font-bold text-surface-900 mb-1">تایید شماره موبایل</h3>
                    <p class="text-sm text-surface-500">کد ۶ رقمی ارسال شده به <span id="otpPhoneDisplay" class="font-bold text-surface-700 dir-ltr"></span> را وارد کنید</p>
                </div>

                <div id="otpModalError" class="hidden bg-rose-50 border-r-4 border-rose-400 rounded-2xl p-3 mb-4">
                    <p class="text-sm text-rose-700 font-medium" id="otpModalErrorText"></p>
                </div>

                <div class="relative mb-4">
                    <input id="otpCodeInput"
                           class="w-full px-4 py-4 bg-surface-50 border-2 border-surface-200 rounded-2xl focus-ring-primary transition-colors text-center text-2xl font-bold tracking-widest"
                           placeholder="● ● ● ● ● ●"
                           type="text"
                           inputmode="numeric"
                           maxlength="6"
                           autocomplete="one-time-code"/>
                </div>

                <button type="button" id="confirmOtpBtn"
                        class="w-full btn-primary-dyn font-bold py-3.5 rounded-2xl transition-all flex items-center justify-center gap-2 mb-3">
                    <span>تایید و ثبت‌نام</span>
                    <span class="material-symbols-outlined text-lg">check_circle</span>
                </button>

                <div class="flex items-center justify-between text-sm">
                    <button type="button" id="resendOtpBtn" class="link-primary-dyn hover:underline font-medium disabled:text-surface-400 disabled:no-underline" disabled>
                        ارسال مجدد کد
                    </button>
                    <span id="otpTimer" class="text-surface-500 font-medium"></span>
                </div>

                <button type="button" id="closeOtpModal" class="mt-4 w-full text-sm text-surface-500 hover:text-surface-700 transition-colors">
                    بازگشت به فرم
                </button>
            </div>
        </div>

        <form action="{{ route('register') }}" method="POST" class="space-y-4" id="registerForm">
            @csrf
            <input type="hidden" name="otp_code" id="otpCodeHidden"/>

            <div>
                <label class="block text-sm font-semibold text-surface-700 mb-1.5">نام و نام خانوادگی <span class="text-rose-500">*</span></label>
                <div class="relative">
                    <input class="w-full px-4 py-3 bg-surface-50 border border-surface-200 rounded-2xl focus-ring-primary transition-colors pl-10"
                           name="name" 
                           value="{{ old('name') }}"
                           placeholder="نام کامل خود را وارد کنید" 
                           type="text"
                           required/>
                    <span class="material-symbols-outlined absolute left-3 top-3.5 text-surface-400">badge</span>
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-surface-700 mb-1.5">شماره تلفن <span class="text-rose-500">*</span></label>
                <div class="relative">
                    <input class="w-full px-4 py-3 bg-surface-50 border border-surface-200 rounded-2xl focus-ring-primary transition-colors pl-10"
                           id="phone"
                           name="phone" 
                           value="{{ old('phone') }}"
                           placeholder="09123456789" 
                           type="text"
                           pattern="09[0-9]{9}"
                           maxlength="11"
                           required
                           oninput="validatePhone(this)"/>
                    <span class="material-symbols-outlined absolute left-3 top-3.5 text-surface-400">phone</span>
                </div>
                <p class="text-xs text-surface-500 mt-1">شماره موبایل باید 11 رقمی و با 09 شروع شود</p>
                <p id="phoneError" class="text-xs text-rose-600 mt-1 hidden">شماره تلفن باید 11 رقمی و با 09 شروع شود</p>
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-surface-700 mb-1.5">ایمیل <span class="text-rose-500">*</span></label>
                <div class="relative">
                    <input class="w-full px-4 py-3 bg-surface-50 border border-surface-200 rounded-2xl focus-ring-primary transition-colors pl-10"
                           name="email" 
                           value="{{ old('email') }}"
                           placeholder="example@email.com" 
                           type="email"
                           required/>
                    <span class="material-symbols-outlined absolute left-3 top-3.5 text-surface-400">mail</span>
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-surface-700 mb-1.5">رمز عبور <span class="text-rose-500">*</span></label>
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
                <label class="block text-sm font-semibold text-surface-700 mb-1.5">تکرار رمز عبور <span class="text-rose-500">*</span></label>
                <div class="relative">
                    <input class="w-full px-4 py-3 bg-surface-50 border border-surface-200 rounded-2xl focus-ring-primary transition-colors pl-10"
                           name="password_confirmation" 
                           placeholder="تکرار رمز عبور" 
                           type="password"
                           required/>
                    <span class="material-symbols-outlined absolute left-3 top-3.5 text-surface-400">lock</span>
                </div>
                <p id="passwordMatchError" class="text-xs text-rose-600 mt-1 hidden">رمز عبور و تکرار آن یکسان نیستند</p>
            </div>
            
            <div class="flex items-start pt-2">
                <input id="terms" name="terms" type="checkbox" required
                       class="h-4 w-4 text-primary focus-ring-primary border-surface-300 rounded mt-1">
                <label for="terms" class="mr-2 block text-sm text-surface-700">
                    با <a href="{{ route('pages.show', 'terms') }}" target="_blank" class="text-indigo-600 hover:text-indigo-700 font-medium underline">قوانین و مقررات</a> موافقم <span class="text-rose-500">*</span>
                </label>
            </div>
            
            <button class="w-full btn-primary-dyn font-bold py-3.5 rounded-2xl shadow-lg transition-all transform active:scale-[0.98] flex items-center justify-center gap-2" type="submit">
                <span>ایجاد حساب کاربری</span>
                <span class="material-symbols-outlined text-lg">arrow_forward</span>
            </button>
        </form>
        
        <div class="mt-6 text-center">
            <span class="text-sm text-surface-600">قبلاً ثبت‌نام کرده‌اید؟</span>
            <a class="text-sm font-bold link-primary-dyn mr-1" href="{{ route('login') }}">
                وارد شوید
            </a>
        </div>
        
        <div class="mt-8 text-center">
            <p class="text-xs text-surface-400">© {{ \App\Services\PersianNumberService::toPersian(\Morilog\Jalali\Jalalian::now()->format('Y')) }} تمامی حقوق محفوظ است</p>
        </div>
    </div>

    <script>
    var otpEnabled = {{ \App\Models\SiteSetting::get('otp_enabled', true) ? 'true' : 'false' }};
    var otpVerified = false;
    var timerInterval = null;

    function validatePhone(input) {
        var value = input.value.replace(/\D/g, '').substring(0, 11);
        input.value = value;
        var err = document.getElementById('phoneError');
        if (value.length === 11 && value.startsWith('09')) {
            input.classList.remove('border-red-500');
            err.classList.add('hidden');
        } else if (value.length > 0) {
            input.classList.add('border-red-500');
            err.classList.remove('hidden');
        } else {
            input.classList.remove('border-red-500');
            err.classList.add('hidden');
        }
    }

    function validatePasswordMatch() {
        var pw = document.querySelector('input[name="password"]').value;
        var pwc = document.querySelector('input[name="password_confirmation"]').value;
        var errEl = document.getElementById('passwordMatchError');
        if (pwc.length > 0 && pw !== pwc) {
            errEl.classList.remove('hidden');
            return false;
        }
        errEl.classList.add('hidden');
        return true;
    }

    function openOtpModal(phone) {
        document.getElementById('otpPhoneDisplay').textContent = phone;
        document.getElementById('otpCodeInput').value = '';
        document.getElementById('otpModalError').classList.add('hidden');
        document.getElementById('otpModal').classList.remove('hidden');
        document.getElementById('otpModal').classList.add('flex');
        document.getElementById('otpCodeInput').focus();
        startTimer(120);
    }

    function closeOtpModal() {
        document.getElementById('otpModal').classList.add('hidden');
        document.getElementById('otpModal').classList.remove('flex');
        clearInterval(timerInterval);
    }

    function startTimer(seconds) {
        clearInterval(timerInterval);
        var timerEl = document.getElementById('otpTimer');
        var resendBtn = document.getElementById('resendOtpBtn');
        resendBtn.disabled = true;
        var remaining = seconds;
        timerEl.textContent = formatTime(remaining);
        timerInterval = setInterval(function() {
            remaining--;
            timerEl.textContent = formatTime(remaining);
            if (remaining <= 0) {
                clearInterval(timerInterval);
                timerEl.textContent = '';
                resendBtn.disabled = false;
            }
        }, 1000);
    }

    function formatTime(s) {
        var m = Math.floor(s / 60);
        var sec = s % 60;
        return (m < 10 ? '0' + m : m) + ':' + (sec < 10 ? '0' + sec : sec);
    }

    function sendOtp(phone) {
        return fetch('{{ route("otp.register.send") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ phone: phone })
        }).then(function(res) {
            var status = res.status;
            return res.text().then(function(text) {
                try {
                    var data = JSON.parse(text);
                    data._status = status;
                    return data;
                } catch(e) {
                    // response is not JSON (PHP error page)
                    return { success: false, message: 'خطای سرور. لطفاً دوباره تلاش کنید.', _status: status };
                }
            });
        });
    }

    document.getElementById('registerForm').addEventListener('submit', function(e) {
        e.preventDefault();

        var phone = document.getElementById('phone').value;
        if (phone.length !== 11 || !phone.startsWith('09')) {
            document.getElementById('phone').classList.add('border-red-500');
            document.getElementById('phoneError').classList.remove('hidden');
            document.getElementById('phone').focus();
            return;
        }

        if (!validatePasswordMatch()) {
            document.querySelector('input[name="password_confirmation"]').focus();
            return;
        }

        if (!otpEnabled) {
            this.submit();
            return;
        }

        if (otpVerified) {
            this.submit();
            return;
        }

        var submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span>در حال ارسال کد...</span>';

        sendOtp(phone).then(function(data) {
            if (data.success) {
                openOtpModal(phone);
            } else {
                var msg = data.message;
                if (!msg && data.errors) {
                    var firstKey = Object.keys(data.errors)[0];
                    msg = data.errors[firstKey][0];
                }
                alert(msg || 'خطا در ارسال کد تایید');
            }
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<span>ایجاد حساب کاربری</span><span class="material-symbols-outlined text-lg">arrow_forward</span>';
        }).catch(function() {
            alert('خطا در اتصال به سرور');
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<span>ایجاد حساب کاربری</span><span class="material-symbols-outlined text-lg">arrow_forward</span>';
        });
    });

    document.getElementById('confirmOtpBtn').addEventListener('click', function() {
        var code = document.getElementById('otpCodeInput').value.trim();
        if (code.length !== 6) {
            document.getElementById('otpModalErrorText').textContent = 'کد تایید باید 6 رقم باشد';
            document.getElementById('otpModalError').classList.remove('hidden');
            return;
        }
        document.getElementById('otpCodeHidden').value = code;
        otpVerified = true;
        closeOtpModal();
        document.getElementById('registerForm').submit();
    });

    document.getElementById('resendOtpBtn').addEventListener('click', function() {
        var phone = document.getElementById('phone').value;
        var btn = this;
        btn.disabled = true;
        sendOtp(phone).then(function(data) {
            if (data.success) {
                document.getElementById('otpModalError').classList.add('hidden');
                startTimer(120);
            } else {
                document.getElementById('otpModalErrorText').textContent = data.message || 'خطا در ارسال مجدد';
                document.getElementById('otpModalError').classList.remove('hidden');
                btn.disabled = false;
            }
        }).catch(function() { btn.disabled = false; });
    });

    document.getElementById('closeOtpModal').addEventListener('click', closeOtpModal);

    document.getElementById('otpCodeInput').addEventListener('input', function() {
        this.value = this.value.replace(/\D/g, '').slice(0, 6);
    });

    document.getElementById('otpCodeInput').addEventListener('keydown', function(e) {
        if (e.key === 'Enter') document.getElementById('confirmOtpBtn').click();
    });

    document.querySelector('input[name="password_confirmation"]').addEventListener('input', validatePasswordMatch);
    document.querySelector('input[name="password"]').addEventListener('input', validatePasswordMatch);
    </script>
</body>
</html>