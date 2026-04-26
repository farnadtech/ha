@extends('layouts.admin')
@section('title', 'تنظیمات ایمیل')
@section('content')
<div class="container mx-auto px-4 py-8 max-w-3xl">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-bold">تنظیمات ایمیل</h1>
        <a href="{{ route('admin.settings.index') }}" class="text-sm text-gray-500 hover:text-gray-700">بازگشت</a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">{{ session('success') }}</div>
    @endif

    {{-- پیشنهاد خودکار --}}
    <div class="bg-blue-50 border border-blue-200 rounded-2xl p-5 mb-6">
        <div class="flex items-start gap-3">
            <span class="material-symbols-outlined text-blue-600 text-2xl shrink-0">auto_fix_high</span>
            <div class="flex-1">
                <p class="font-bold text-blue-800 mb-1">تنظیمات پیشنهادی بر اساس هاست شما</p>
                <p class="text-sm text-blue-700 mb-3">{!! $suggestion['note'] !!}</p>
                <div class="grid grid-cols-2 gap-2 text-xs font-mono bg-white rounded-lg p-3 border border-blue-200">
                    <span class="text-gray-500">Host:</span><span class="text-gray-800">{{ $suggestion['host'] }}</span>
                    <span class="text-gray-500">Port:</span><span class="text-gray-800">{{ $suggestion['port'] }}</span>
                    <span class="text-gray-500">Encryption:</span><span class="text-gray-800">{{ $suggestion['encryption'] }}</span>
                    <span class="text-gray-500">Username:</span><span class="text-gray-800">{{ $suggestion['username'] }}</span>
                </div>
                <button type="button" onclick="applySuggestion()" class="mt-3 text-xs bg-blue-600 text-white px-4 py-1.5 rounded-lg hover:bg-blue-700 transition-colors">
                    اعمال تنظیمات پیشنهادی
                </button>
            </div>
        </div>
    </div>

    {{-- فرم تنظیمات --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 mb-6">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                <span class="material-symbols-outlined text-blue-600">mail</span>
            </div>
            <div>
                <h2 class="text-xl font-bold">تنظیمات SMTP</h2>
                <p class="text-sm text-gray-500">اطلاعات سرور ایمیل هاستینگ خود را وارد کنید</p>
            </div>
            @if($isConfigured)
                <span class="mr-auto inline-flex items-center gap-1 bg-green-100 text-green-700 text-xs font-bold px-3 py-1 rounded-full">
                    <span class="w-2 h-2 bg-green-500 rounded-full inline-block"></span> پیکربندی شده
                </span>
            @else
                <span class="mr-auto inline-flex items-center gap-1 bg-amber-100 text-amber-700 text-xs font-bold px-3 py-1 rounded-full">
                    <span class="w-2 h-2 bg-amber-500 rounded-full inline-block"></span> تنظیم نشده
                </span>
            @endif
        </div>

        <form action="{{ route('admin.email-settings.save') }}" method="POST" class="space-y-4">
            @csrf

            {{-- نوع ارسال --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">روش ارسال</label>
                <select name="mailer" id="mailerSelect" onchange="toggleSmtp()" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                    <option value="smtp" {{ $settings['mailer'] === 'smtp' ? 'selected' : '' }}>SMTP (توصیه‌شده)</option>
                    <option value="sendmail" {{ $settings['mailer'] === 'sendmail' ? 'selected' : '' }}>Sendmail (سرور لینوکس)</option>
                    <option value="log" {{ $settings['mailer'] === 'log' ? 'selected' : '' }}>Log (فقط برای تست)</option>
                </select>
            </div>

            <div id="smtpFields">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">هاست SMTP <span class="text-red-500">*</span></label>
                        <input type="text" name="host" id="hostInput" value="{{ $settings['host'] }}"
                               placeholder="mail.yourdomain.com"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm" dir="ltr"/>
                        <p class="text-xs text-gray-400 mt-1">معمولاً mail.yourdomain.com</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">پورت</label>
                        <select name="port" id="portSelect" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                            <option value="465" {{ $settings['port'] == 465 ? 'selected' : '' }}>465 (SSL - توصیه‌شده)</option>
                            <option value="587" {{ $settings['port'] == 587 ? 'selected' : '' }}>587 (TLS/STARTTLS)</option>
                            <option value="25" {{ $settings['port'] == 25 ? 'selected' : '' }}>25 (بدون رمزنگاری)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">نام کاربری (ایمیل) <span class="text-red-500">*</span></label>
                        <input type="text" name="username" id="usernameInput" value="{{ $settings['username'] }}"
                               placeholder="noreply@yourdomain.com"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm" dir="ltr"/>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">رمز عبور</label>
                        <input type="password" name="password"
                               placeholder="{{ $settings['username'] ? '••••••• (برای تغییر وارد کنید)' : 'رمز عبور ایمیل' }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm" dir="ltr"/>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">رمزنگاری</label>
                        <select name="encryption" id="encryptionSelect" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                            <option value="ssl" {{ $settings['encryption'] === 'ssl' ? 'selected' : '' }}>SSL (پورت 465)</option>
                            <option value="tls" {{ $settings['encryption'] === 'tls' ? 'selected' : '' }}>TLS (پورت 587)</option>
                            <option value="" {{ empty($settings['encryption']) ? 'selected' : '' }}>بدون رمزنگاری</option>
                        </select>
                    </div>
                </div>
            </div>

            <hr class="border-gray-100">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">آدرس ایمیل فرستنده <span class="text-red-500">*</span></label>
                    <input type="email" name="from_address" id="fromAddressInput" value="{{ $settings['from_address'] }}"
                           placeholder="noreply@yourdomain.com"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm" dir="ltr" required/>
                    <p class="text-xs text-gray-400 mt-1">باید با نام کاربری SMTP یکسان باشد</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">نام فرستنده <span class="text-red-500">*</span></label>
                    <input type="text" name="from_name" value="{{ $settings['from_name'] }}"
                           placeholder="نام سایت"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm" required/>
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-2.5 rounded-lg transition-colors text-sm">
                    ذخیره تنظیمات
                </button>
            </div>
        </form>
    </div>

    {{-- تست ارسال --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-bold mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-gray-600">send</span>
            ارسال ایمیل آزمایشی
        </h3>

        @if(session('test_success'))
            <div class="bg-green-50 border border-green-300 rounded-lg p-4 mb-4">
                <p class="text-green-700 font-medium text-sm">✓ {{ session('test_success') }}</p>
            </div>
        @endif
        @if(session('test_error'))
            <div class="bg-red-50 border border-red-300 rounded-lg p-4 mb-4">
                <p class="text-red-700 font-medium text-sm">✗ {{ session('test_error') }}</p>
            </div>
        @endif

        @if(!$isConfigured)
            <div class="bg-amber-50 border border-amber-200 rounded-lg p-4 mb-4 text-sm text-amber-700">
                ابتدا تنظیمات SMTP را ذخیره کنید.
            </div>
        @endif

        <form action="{{ route('admin.email-settings.test') }}" method="POST" class="flex gap-3">
            @csrf
            <input type="email" name="test_email" placeholder="test@example.com"
                   class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm" dir="ltr"
                   {{ !$isConfigured ? 'disabled' : '' }}/>
            <button type="submit"
                    style="{{ $isConfigured ? 'background:#374151' : 'background:#d1d5db;cursor:not-allowed' }};color:#fff;font-weight:700;padding:8px 20px;border-radius:8px;border:none;font-size:14px;display:flex;align-items:center;gap:6px;white-space:nowrap;font-family:inherit"
                    {{ !$isConfigured ? 'disabled' : '' }}>
                <span class="material-symbols-outlined" style="font-size:18px">send</span>
                ارسال تست
            </button>
        </form>
        @error('test_email')<p class="text-xs text-red-600 mt-2">{{ $message }}</p>@enderror
    </div>
</div>

<script>
function applySuggestion() {
    document.getElementById('hostInput').value = '{{ $suggestion['host'] }}';
    document.getElementById('portSelect').value = '{{ $suggestion['port'] }}';
    document.getElementById('encryptionSelect').value = '{{ $suggestion['encryption'] }}';
    document.getElementById('usernameInput').value = '{{ $suggestion['username'] }}';
    document.getElementById('fromAddressInput').value = '{{ $suggestion['from_address'] }}';
}

function toggleSmtp() {
    var mailer = document.getElementById('mailerSelect').value;
    document.getElementById('smtpFields').style.display = mailer === 'smtp' ? 'block' : 'none';
}
toggleSmtp();
</script>
@endsection
