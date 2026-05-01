@extends('layouts.admin')

@section('content')
<div class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-black text-gray-900">درگاه‌های پیامک</h2>
            <p class="text-sm text-gray-500 mt-1">مدیریت و پیکربندی درگاه‌های ارسال پیامک</p>
        </div>
    </div>

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-4">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('test_success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-4">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-green-600">check_circle</span>
                <div>
                    <strong>تست موفق:</strong> {{ session('test_success') }}
                    @if(session('test_response'))
                        <details class="mt-2">
                            <summary class="cursor-pointer text-sm">نمایش پاسخ سرور</summary>
                            <pre class="mt-2 text-xs bg-gray-100 p-2 rounded overflow-x-auto">{{ session('test_response') }}</pre>
                        </details>
                    @endif
                </div>
            </div>
        </div>
    @endif

    @if(session('test_error'))
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-4">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-red-600">error</span>
                <div>
                    <strong>تست ناموفق:</strong> {{ session('test_error') }}
                    @if(session('test_response'))
                        <details class="mt-2">
                            <summary class="cursor-pointer text-sm">نمایش پاسخ سرور</summary>
                            <pre class="mt-2 text-xs bg-gray-100 p-2 rounded overflow-x-auto">{{ session('test_response') }}</pre>
                        </details>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <!-- درگاه فعال -->
    @if($activeProvider)
    <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
        <div class="flex items-center gap-3">
            <span class="material-symbols-outlined text-green-600">check_circle</span>
            <div>
                <h3 class="font-semibold text-green-800">درگاه فعال: {{ $activeProvider->display_name }}</h3>
                <p class="text-sm text-green-600">همه پیامک‌های سایت از طریق این درگاه ارسال می‌شوند</p>
            </div>
        </div>
    </div>
    @else
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
        <div class="flex items-center gap-3">
            <span class="material-symbols-outlined text-yellow-600">warning</span>
            <div>
                <h3 class="font-semibold text-yellow-800">هیچ درگاهی فعال نیست</h3>
                <p class="text-sm text-yellow-600">برای ارسال پیامک، یکی از درگاه‌ها را پیکربندی و فعال کنید</p>
            </div>
        </div>
    </div>
    @endif

    <!-- درگاه‌های موجود -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- ===== ملی پیامک ===== --}}
        @php $melipayamak = $providers->where('name', 'melipayamak')->first(); @endphp
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                            <span class="material-symbols-outlined text-blue-600">sms</span>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900">ملی پیامک</h3>
                            <p class="text-sm text-gray-500">Melipayamak.com</p>
                        </div>
                    </div>
                    @if($melipayamak && $melipayamak->is_active)
                        <span class="px-3 py-1 bg-green-100 text-green-800 text-sm font-medium rounded-full">فعال</span>
                    @endif
                </div>
            </div>

            {{-- فرم ذخیره تنظیمات --}}
            <form action="{{ route('admin.sms-gateways.store') }}" method="POST" class="p-6">
                @csrf
                <input type="hidden" name="name" value="melipayamak">

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">نام کاربری *</label>
                        <input type="text" name="config[username]"
                               value="{{ old('config.username', $melipayamak->config['username'] ?? '') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                               placeholder="نام کاربری ملی پیامک" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">رمز عبور</label>
                        <input type="password" name="config[password]"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                               placeholder="رمز عبور (اختیاری اگر API Key دارید)">
                        @if($melipayamak && !empty($melipayamak->config['password']))
                            <p class="text-xs text-gray-500 mt-1">رمز عبور ذخیره شده است</p>
                        @endif
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">کلید API</label>
                        <input type="text" name="config[api_key]"
                               value="{{ old('config.api_key', $melipayamak->config['api_key'] ?? '') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                               placeholder="کلید API (اولویت بالاتر از رمز عبور)">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">شماره فرستنده</label>
                        <input type="text" name="config[from_number]"
                               value="{{ old('config.from_number', $melipayamak->config['from_number'] ?? '') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                               placeholder="شماره فرستنده (اختیاری)">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">شناسه پترن (Body ID)</label>
                        <input type="text" name="config[body_id]"
                               value="{{ old('config.body_id', $melipayamak->config['body_id'] ?? '') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                               placeholder="شناسه پترن برای ارسال کد OTP">
                    </div>
                </div>

                <div class="mt-6">
                    <button type="submit" class="w-full px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary/90 transition-colors">
                        ذخیره تنظیمات
                    </button>
                </div>
            </form>

            {{-- دکمه‌های فعال/غیرفعال - خارج از فرم بالا --}}
            @if($melipayamak)
            <div class="px-6 pb-4 flex gap-3">
                @if($melipayamak->is_active)
                    <form action="{{ route('admin.sms-gateways.deactivate', $melipayamak) }}" method="POST" class="flex-1">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="w-full px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">
                            غیرفعال کردن
                        </button>
                    </form>
                @else
                    <form action="{{ route('admin.sms-gateways.activate', $melipayamak) }}" method="POST" class="flex-1">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="w-full px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                            فعال‌سازی
                        </button>
                    </form>
                @endif
            </div>

            {{-- تست --}}
            <div class="border-t border-gray-200 p-6">
                <form action="{{ route('admin.sms-gateways.test', $melipayamak) }}" method="POST" class="flex gap-3">
                    @csrf
                    <input type="text" name="test_phone"
                           class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                           placeholder="09123456789" pattern="09[0-9]{9}" required>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        تست ارسال
                    </button>
                </form>
            </div>
            @endif
        </div>

        {{-- ===== SMS.ir ===== --}}
        @php $smsir = $providers->where('name', 'smsir')->first(); @endphp
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                            <span class="material-symbols-outlined text-purple-600">message</span>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900">SMS.ir</h3>
                            <p class="text-sm text-gray-500">sms.ir</p>
                        </div>
                    </div>
                    @if($smsir && $smsir->is_active)
                        <span class="px-3 py-1 bg-green-100 text-green-800 text-sm font-medium rounded-full">فعال</span>
                    @endif
                </div>
            </div>

            {{-- فرم ذخیره تنظیمات --}}
            <form action="{{ route('admin.sms-gateways.store') }}" method="POST" class="p-6">
                @csrf
                <input type="hidden" name="name" value="smsir">

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">کلید API *</label>
                        <input type="text" name="config[api_key]"
                               value="{{ old('config.api_key', $smsir->config['api_key'] ?? '') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                               placeholder="کلید API از پنل SMS.ir" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">شماره خط</label>
                        <input type="text" name="config[line_number]"
                               value="{{ old('config.line_number', $smsir->config['line_number'] ?? '') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                               placeholder="شماره خط ارسال (اجباری برای پیامک ساده)">
                        <p class="text-xs text-gray-500 mt-1">برای ارسال با الگو اختیاری است</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">شناسه الگو (Template ID)</label>
                        <input type="text" name="config[template_id]"
                               value="{{ old('config.template_id', $smsir->config['template_id'] ?? '') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                               placeholder="شناسه الگو برای ارسال کد OTP">
                        <p class="text-xs text-gray-500 mt-1">در صورت وجود، از این الگو برای ارسال کد OTP استفاده می‌شود</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">نام متغیر OTP در پترن</label>
                        <input type="text" name="config[otp_param_name]"
                               value="{{ old('config.otp_param_name', $smsir->config['otp_param_name'] ?? 'OTP') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent font-mono"
                               placeholder="OTP" dir="ltr">
                        <p class="text-xs text-gray-500 mt-1">
                            نام متغیری که در پترن SMS.ir تعریف کردید —
                            اگر پترن شما <code class="bg-gray-100 px-1 rounded">#OTP#</code> داره، اینجا <code class="bg-gray-100 px-1 rounded">OTP</code> بنویسید
                        </p>
                    </div>
                </div>

                <div class="mt-6">
                    <button type="submit" class="w-full px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary/90 transition-colors">
                        ذخیره تنظیمات
                    </button>
                </div>
            </form>

            {{-- دکمه‌های فعال/غیرفعال - خارج از فرم بالا --}}
            @if($smsir)
            <div class="px-6 pb-4 flex gap-3">
                @if($smsir->is_active)
                    <form action="{{ route('admin.sms-gateways.deactivate', $smsir) }}" method="POST" class="flex-1">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="w-full px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">
                            غیرفعال کردن
                        </button>
                    </form>
                @else
                    <form action="{{ route('admin.sms-gateways.activate', $smsir) }}" method="POST" class="flex-1">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="w-full px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                            فعال‌سازی
                        </button>
                    </form>
                @endif
            </div>

            {{-- تست --}}
            <div class="border-t border-gray-200 p-6">
                <form action="{{ route('admin.sms-gateways.test', $smsir) }}" method="POST" class="flex gap-3">
                    @csrf
                    <input type="text" name="test_phone"
                           class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                           placeholder="09123456789" pattern="09[0-9]{9}" required>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        تست ارسال
                    </button>
                </form>
            </div>
            @endif
        </div>
    </div>

    <!-- راهنما -->
    <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
        <h3 class="font-semibold text-blue-900 mb-3">راهنمای استفاده</h3>
        <div class="space-y-2 text-sm text-blue-800">
            <p>• فقط یک درگاه می‌تواند در هر زمان فعال باشد</p>
            <p>• ابتدا تنظیمات را ذخیره کنید، سپس درگاه را فعال کنید</p>
            <p>• قبل از فعال‌سازی، حتماً درگاه را تست کنید</p>
            <p>• برای SMS.ir: کلید API از پنل کاربری دریافت کنید</p>
            <p>• برای ملی پیامک: می‌توانید از رمز عبور یا کلید API استفاده کنید</p>
        </div>
    </div>
</div>
@endsection
