@extends('layouts.admin')

@section('title', 'راه‌اندازی Cron Job')
@section('page-title', 'راه‌اندازی Cron Job')
@section('header-title', 'راه‌اندازی Cron Job')
@section('header-subtitle', 'تنظیم زمان‌بندی خودکار برای عملکرد صحیح سیستم')

@section('content')
@php
    $cronCommand = "{$phpPath} {$artisanPath} schedule:run >> /dev/null 2>&1";
    $cronCommandSimple = "{$phpPath} {$artisanPath} schedule:run";
@endphp
<div class="max-w-3xl mx-auto space-y-6">

    {{-- هشدار مهم --}}
    <div class="bg-red-50 border border-red-200 rounded-2xl p-5 flex items-start gap-4">
        <span class="material-symbols-outlined text-red-500 text-3xl shrink-0">warning</span>
        <div>
            <p class="font-bold text-red-800 text-base">Cron Job ضروری است</p>
            <p class="text-sm text-red-700 mt-1">بدون تنظیم Cron Job، مزایده‌ها به موقع پایان نمی‌یابند، پرداخت‌ها آزاد نمی‌شوند و اعلان‌های خودکار ارسال نمی‌شوند.</p>
        </div>
    </div>

    {{-- دستور Cron اصلی --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
        <div class="flex items-center gap-3 mb-5">
            <div class="w-10 h-10 rounded-xl bg-primary/10 text-primary flex items-center justify-center">
                <span class="material-symbols-outlined text-xl">schedule</span>
            </div>
            <div>
                <h2 class="text-lg font-bold text-gray-900">Cron Job اصلی (Laravel Schedule)</h2>
                <p class="text-sm text-gray-500">این دستور را در Cron Jobs هاست خود وارد کنید</p>
            </div>
        </div>

        <div class="relative group rounded-xl overflow-hidden mb-3" style="background:#1e1e2e">
            <pre id="cron-cmd" class="p-4 text-sm font-mono leading-relaxed overflow-x-auto whitespace-pre-wrap break-all" style="color:#a6e3a1;margin:0">{{ $cronCommand }}</pre>
            <button onclick="copyCron('cron-cmd')" class="absolute top-3 left-3 opacity-0 group-hover:opacity-100 transition-opacity text-white text-xs px-3 py-1.5 rounded-lg flex items-center gap-1" style="background:rgba(255,255,255,0.15)">
                <span class="material-symbols-outlined text-[14px]">content_copy</span>
                کپی
            </button>
        </div>
        <p class="text-xs text-gray-400 mb-4">زمان‌بندی: هر دقیقه یک بار (استاندارد Laravel)</p>

        {{-- نسخه ساده برای هاست‌هایی که >> رو قبول نمیکنن --}}
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
            <p class="text-xs font-bold text-amber-800 mb-2 flex items-center gap-1">
                <span class="material-symbols-outlined text-sm">warning</span>
                اگر هاست شما خطای "Command chaining operators are not allowed" داد (مثل پارس‌پک):
            </p>
            <div class="relative group rounded-lg overflow-hidden" style="background:#1e1e2e">
                <pre id="cron-cmd-simple" class="p-3 text-sm font-mono overflow-x-auto whitespace-pre-wrap break-all" style="color:#a6e3a1;margin:0">{{ $cronCommandSimple }}</pre>
                <button onclick="copyCron('cron-cmd-simple')" class="absolute top-2 left-2 opacity-0 group-hover:opacity-100 transition-opacity text-white text-xs px-2 py-1 rounded flex items-center gap-1" style="background:rgba(255,255,255,0.15)">
                    <span class="material-symbols-outlined text-[14px]">content_copy</span>
                    کپی
                </button>
            </div>
            <p class="text-xs text-amber-700 mt-2">این نسخه بدون ریدایرکت خروجی است و با همه هاست‌ها سازگار است.</p>
        </div>

        {{-- نسخه پارس‌پک که فقط PHP file اجازه داره --}}
        <div class="bg-red-50 border border-red-200 rounded-xl p-4 mt-3">
            <p class="text-xs font-bold text-red-800 mb-2 flex items-center gap-1">
                <span class="material-symbols-outlined text-sm">error</span>
                اگر هاست شما خطای "Only PHP scripts are allowed" داد (پارس‌پک):
            </p>
            <p class="text-xs text-red-700 mb-2">فایل <code class="bg-red-100 px-1 rounded font-mono">cron.php</code> در root پروژه وجود دارد. از این دستور استفاده کنید:</p>
            <div class="relative group rounded-lg overflow-hidden" style="background:#1e1e2e">
                <pre id="cron-cmd-parsapack" class="p-3 text-sm font-mono overflow-x-auto whitespace-pre-wrap break-all" style="color:#a6e3a1;margin:0">{{ $phpPath }} {{ $rootPath }}/cron.php</pre>
                <button onclick="copyCron('cron-cmd-parsapack')" class="absolute top-2 left-2 opacity-0 group-hover:opacity-100 transition-opacity text-white text-xs px-2 py-1 rounded flex items-center gap-1" style="background:rgba(255,255,255,0.15)">
                    <span class="material-symbols-outlined text-[14px]">content_copy</span>
                    کپی
                </button>
            </div>
            <p class="text-xs text-red-700 mt-2">این فایل PHP مستقیماً Laravel schedule را اجرا می‌کند.</p>
        </div>
    </div>

    {{-- Cron Job دوم: پردازش صف اعلان‌ها --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
        <div class="flex items-center gap-3 mb-5">
            <div class="w-10 h-10 rounded-xl bg-blue-500/10 text-blue-600 flex items-center justify-center">
                <span class="material-symbols-outlined text-xl">notifications_active</span>
            </div>
            <div>
                <h2 class="text-lg font-bold text-gray-900">Cron Job دوم: پردازش اعلان‌ها</h2>
                <p class="text-sm text-gray-500">برای ارسال خودکار اعلان‌های ایمیل و SMS</p>
            </div>
        </div>

        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-4">
            <p class="text-sm text-blue-800 font-medium mb-2">چرا این Cron Job نیاز است؟</p>
            <ul class="text-xs text-blue-700 space-y-1 mr-4">
                <li>• ارسال اعلان‌های ایمیل و SMS به صورت ناهمزمان (بدون کند شدن سایت)</li>
                <li>• پردازش صف اعلان‌ها هر دقیقه</li>
                <li>• جلوگیری از timeout در ارسال اعلان‌های دسته‌جمعی</li>
            </ul>
        </div>

        <div class="relative group rounded-xl overflow-hidden mb-3" style="background:#1e1e2e">
            <pre id="cron-notification" class="p-4 text-sm font-mono leading-relaxed overflow-x-auto whitespace-pre-wrap break-all" style="color:#a6e3a1;margin:0">{{ $phpPath }} {{ base_path('public/process-notifications.php') }}</pre>
            <button onclick="copyCron('cron-notification')" class="absolute top-3 left-3 opacity-0 group-hover:opacity-100 transition-opacity text-white text-xs px-3 py-1.5 rounded-lg flex items-center gap-1" style="background:rgba(255,255,255,0.15)">
                <span class="material-symbols-outlined text-[14px]">content_copy</span>
                کپی
            </button>
        </div>
        <p class="text-xs text-gray-400">زمان‌بندی: هر دقیقه یک بار (مانند Cron اصلی)</p>

        <div class="mt-4 p-3 bg-green-50 border border-green-200 rounded-lg text-xs text-green-800">
            <strong>✓ این فایل از قبل ساخته شده:</strong> فایل <code class="bg-green-100 px-1 rounded font-mono">public/process-notifications.php</code> آماده است و نیازی به تغییر ندارد.
        </div>
    </div>

    {{-- خلاصه Cron Jobs مورد نیاز --}}
    <div class="bg-gradient-to-br from-purple-50 to-blue-50 border border-purple-200 rounded-2xl p-6">
        <div class="flex items-center gap-3 mb-4">
            <span class="material-symbols-outlined text-purple-600 text-2xl">checklist</span>
            <h3 class="font-bold text-gray-900">خلاصه: دو Cron Job مورد نیاز</h3>
        </div>
        
        <div class="space-y-3">
            <div class="bg-white rounded-xl p-4 border border-purple-100">
                <div class="flex items-center gap-2 mb-2">
                    <span class="w-6 h-6 rounded-full bg-purple-500 text-white text-xs font-bold flex items-center justify-center">1</span>
                    <span class="font-bold text-gray-800">Laravel Schedule (اصلی)</span>
                </div>
                <div class="mr-8">
                    <p class="text-xs text-gray-600 mb-2">مدیریت مزایده‌ها، پرداخت‌ها، و تسک‌های زمان‌بندی شده</p>
                    <div class="grid grid-cols-5 gap-1 text-center text-[10px] mb-2">
                        @foreach(['*', '*', '*', '*', '*'] as $val)
                        <div class="bg-gray-100 rounded px-1 py-0.5 font-mono">{{ $val }}</div>
                        @endforeach
                    </div>
                    <code class="text-[10px] bg-gray-100 px-2 py-1 rounded block overflow-x-auto">{{ $cronCommand }}</code>
                </div>
            </div>

            <div class="bg-white rounded-xl p-4 border border-blue-100">
                <div class="flex items-center gap-2 mb-2">
                    <span class="w-6 h-6 rounded-full bg-blue-500 text-white text-xs font-bold flex items-center justify-center">2</span>
                    <span class="font-bold text-gray-800">پردازش اعلان‌ها</span>
                </div>
                <div class="mr-8">
                    <p class="text-xs text-gray-600 mb-2">ارسال ایمیل و SMS از صف اعلان‌ها</p>
                    <div class="grid grid-cols-5 gap-1 text-center text-[10px] mb-2">
                        @foreach(['*', '*', '*', '*', '*'] as $val)
                        <div class="bg-gray-100 rounded px-1 py-0.5 font-mono">{{ $val }}</div>
                        @endforeach
                    </div>
                    <code class="text-[10px] bg-gray-100 px-2 py-1 rounded block overflow-x-auto">{{ $phpPath }} {{ base_path('public/process-notifications.php') }}</code>
                </div>
            </div>
        </div>

        <div class="mt-4 p-3 bg-purple-100 rounded-lg text-xs text-purple-900">
            <strong>نکته مهم:</strong> هر دو Cron Job باید با زمان‌بندی <code class="bg-purple-200 px-1 rounded">* * * * *</code> (هر دقیقه) تنظیم شوند.
        </div>
    </div>

    {{-- آموزش cPanel --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-gray-100 flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-orange-100 text-orange-600 flex items-center justify-center">
                <span class="material-symbols-outlined text-[18px]">terminal</span>
            </div>
            <h3 class="font-bold text-gray-900">آموزش تنظیم در cPanel (هر دو Cron Job)</h3>
        </div>
        <div class="p-5 space-y-4">
            <div class="flex gap-4">
                <div class="w-7 h-7 rounded-full bg-primary text-white text-sm font-bold flex items-center justify-center shrink-0">۱</div>
                <div>
                    <p class="font-medium text-gray-800">وارد cPanel هاست خود شوید</p>
                    <p class="text-sm text-gray-500 mt-0.5">از طریق آدرس <code class="bg-gray-100 px-1 rounded text-xs">yourdomain.com/cpanel</code> یا پنل هاست</p>
                </div>
            </div>
            <div class="flex gap-4">
                <div class="w-7 h-7 rounded-full bg-primary text-white text-sm font-bold flex items-center justify-center shrink-0">۲</div>
                <div>
                    <p class="font-medium text-gray-800">بخش <strong>Cron Jobs</strong> را پیدا کنید</p>
                    <p class="text-sm text-gray-500 mt-0.5">در قسمت Advanced یا جستجو در cPanel</p>
                </div>
            </div>
            
            {{-- Cron Job اول --}}
            <div class="bg-purple-50 border border-purple-200 rounded-xl p-4">
                <p class="font-bold text-purple-900 text-sm mb-3 flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-purple-500 text-white text-xs flex items-center justify-center">1</span>
                    اضافه کردن Cron Job اول: Laravel Schedule
                </p>
                <div class="space-y-3 mr-7">
                    <div>
                        <p class="text-xs text-gray-700 font-medium mb-1">زمان‌بندی:</p>
                        <div class="grid grid-cols-5 gap-2 text-center text-xs">
                            @foreach(['Minute' => '*', 'Hour' => '*', 'Day' => '*', 'Month' => '*', 'Weekday' => '*'] as $label => $val)
                            <div class="bg-white border border-purple-200 rounded-lg p-2">
                                <div class="font-mono font-bold text-gray-800 text-base">{{ $val }}</div>
                                <div class="text-gray-400 mt-0.5">{{ $label }}</div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div>
                        <p class="text-xs text-gray-700 font-medium mb-1">Command:</p>
                        <div class="rounded-lg overflow-hidden" style="background:#1e1e2e">
                            <pre class="p-3 text-xs font-mono overflow-x-auto whitespace-pre-wrap break-all" style="color:#a6e3a1;margin:0">{{ $cronCommand }}</pre>
                        </div>
                    </div>
                    <button onclick="copyCron('cron-cmd')" class="text-xs px-3 py-1.5 bg-purple-500 text-white rounded-lg hover:bg-purple-600 flex items-center gap-1">
                        <span class="material-symbols-outlined text-sm">content_copy</span>
                        کپی دستور
                    </button>
                </div>
            </div>

            {{-- Cron Job دوم --}}
            <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
                <p class="font-bold text-blue-900 text-sm mb-3 flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-blue-500 text-white text-xs flex items-center justify-center">2</span>
                    اضافه کردن Cron Job دوم: پردازش اعلان‌ها
                </p>
                <div class="space-y-3 mr-7">
                    <div>
                        <p class="text-xs text-gray-700 font-medium mb-1">زمان‌بندی:</p>
                        <div class="grid grid-cols-5 gap-2 text-center text-xs">
                            @foreach(['Minute' => '*', 'Hour' => '*', 'Day' => '*', 'Month' => '*', 'Weekday' => '*'] as $label => $val)
                            <div class="bg-white border border-blue-200 rounded-lg p-2">
                                <div class="font-mono font-bold text-gray-800 text-base">{{ $val }}</div>
                                <div class="text-gray-400 mt-0.5">{{ $label }}</div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div>
                        <p class="text-xs text-gray-700 font-medium mb-1">Command:</p>
                        <div class="rounded-lg overflow-hidden" style="background:#1e1e2e">
                            <pre class="p-3 text-xs font-mono overflow-x-auto whitespace-pre-wrap break-all" style="color:#a6e3a1;margin:0">{{ $phpPath }} {{ base_path('public/process-notifications.php') }}</pre>
                        </div>
                    </div>
                    <button onclick="copyCron('cron-notification')" class="text-xs px-3 py-1.5 bg-blue-500 text-white rounded-lg hover:bg-blue-600 flex items-center gap-1">
                        <span class="material-symbols-outlined text-sm">content_copy</span>
                        کپی دستور
                    </button>
                </div>
            </div>

            <div class="flex gap-4">
                <div class="w-7 h-7 rounded-full bg-green-500 text-white text-sm font-bold flex items-center justify-center shrink-0">✓</div>
                <div>
                    <p class="font-medium text-gray-800">هر دو Cron Job را با <strong>Add New Cron Job</strong> اضافه کنید</p>
                    <p class="text-sm text-gray-500 mt-0.5">پس از اضافه کردن، باید دو Cron Job فعال در لیست خود ببینید.</p>
                </div>
            </div>
        </div>
    </div>


    {{-- آموزش DirectAdmin --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-gray-100 flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center">
                <span class="material-symbols-outlined text-[18px]">dns</span>
            </div>
            <h3 class="font-bold text-gray-900">آموزش تنظیم در DirectAdmin</h3>
        </div>
        <div class="p-5 space-y-3 text-sm text-gray-700">
            <p class="font-medium text-gray-900 mb-2">برای هر دو Cron Job:</p>
            <p>۱. وارد DirectAdmin شوید → <strong>Advanced Features</strong> → <strong>Cronjobs</strong></p>
            <p>۲. روی <strong>Add Another Cronjob</strong> کلیک کنید</p>
            <p>۳. تمام فیلدهای زمانی را <code class="bg-gray-100 px-1 rounded">*</code> بگذارید</p>
            <p>۴. <strong>Cron Job اول:</strong> دستور Laravel Schedule را وارد کنید</p>
            <p>۵. دوباره <strong>Add Another Cronjob</strong> کلیک کنید</p>
            <p>۶. <strong>Cron Job دوم:</strong> دستور پردازش اعلان‌ها را وارد کنید</p>
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 text-xs">
                <strong>نکته:</strong> در DirectAdmin هم باید دو Cron Job جداگانه ایجاد کنید، هر کدام با زمان‌بندی <code class="bg-blue-100 px-1 rounded">* * * * *</code>
            </div>
        </div>
    </div>

    {{-- مسیرهای مهم --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
        <h3 class="font-bold text-gray-900 mb-4">اطلاعات مسیر سرور</h3>
        <div class="space-y-2 text-sm">
            <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                <span class="text-gray-500 w-28 shrink-0">مسیر PHP:</span>
                <code class="font-mono text-gray-800 break-all">{{ $phpPath }}</code>
            </div>
            <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                <span class="text-gray-500 w-28 shrink-0">مسیر artisan:</span>
                <code class="font-mono text-gray-800 break-all">{{ $artisanPath }}</code>
            </div>
            <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                <span class="text-gray-500 w-28 shrink-0">مسیر root:</span>
                <code class="font-mono text-gray-800 break-all">{{ $rootPath }}</code>
            </div>
        </div>
        <div class="mt-4 p-3 bg-amber-50 border border-amber-200 rounded-lg text-xs text-amber-800">
            <strong>نکته:</strong> اگر مسیر PHP روی هاست متفاوت است، از پشتیبانی هاستینگ بپرسید یا
            <code class="bg-amber-100 px-1 rounded">/usr/local/bin/php</code> را امتحان کنید.
            مسیر artisan باید مسیر کامل پوشه نصب سایت + <code class="bg-amber-100 px-1 rounded">/artisan</code> باشد.
        </div>
    </div>

    <a href="{{ route('admin.update.index') }}" class="flex items-center gap-2 text-sm text-gray-500 hover:text-gray-700">
        <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
        بازگشت به صفحه آپدیت
    </a>

</div>

<script>
function copyCron(id) {
    const text = document.getElementById(id).textContent.trim();
    navigator.clipboard.writeText(text).then(() => {
        const btn = event.target.closest('button');
        const orig = btn.innerHTML;
        btn.innerHTML = '<span class="material-symbols-outlined text-[14px]">check</span> کپی شد';
        setTimeout(() => { btn.innerHTML = orig; }, 2000);
    });
}
</script>
@endsection
