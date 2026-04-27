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

    {{-- دستور Cron --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
        <div class="flex items-center gap-3 mb-5">
            <div class="w-10 h-10 rounded-xl bg-primary/10 text-primary flex items-center justify-center">
                <span class="material-symbols-outlined text-xl">schedule</span>
            </div>
            <div>
                <h2 class="text-lg font-bold text-gray-900">دستور Cron Job</h2>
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

    {{-- آموزش cPanel --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-gray-100 flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-orange-100 text-orange-600 flex items-center justify-center">
                <span class="material-symbols-outlined text-[18px]">terminal</span>
            </div>
            <h3 class="font-bold text-gray-900">آموزش تنظیم در cPanel</h3>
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
            <div class="flex gap-4">
                <div class="w-7 h-7 rounded-full bg-primary text-white text-sm font-bold flex items-center justify-center shrink-0">۳</div>
                <div>
                    <p class="font-medium text-gray-800">زمان‌بندی را روی <strong>Every Minute</strong> تنظیم کنید</p>
                    <p class="text-sm text-gray-500 mt-0.5">یا مقادیر زیر را دستی وارد کنید:</p>
                    <div class="mt-2 grid grid-cols-5 gap-2 text-center text-xs">
                        @foreach(['Minute' => '*', 'Hour' => '*', 'Day' => '*', 'Month' => '*', 'Weekday' => '*'] as $label => $val)
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-2">
                            <div class="font-mono font-bold text-gray-800 text-base">{{ $val }}</div>
                            <div class="text-gray-400 mt-0.5">{{ $label }}</div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="flex gap-4">
                <div class="w-7 h-7 rounded-full bg-primary text-white text-sm font-bold flex items-center justify-center shrink-0">۴</div>
                <div>
                    <p class="font-medium text-gray-800">در فیلد <strong>Command</strong> دستور زیر را وارد کنید:</p>
                    <div class="mt-2 rounded-lg overflow-hidden" style="background:#1e1e2e">
                        <pre class="p-3 text-xs font-mono overflow-x-auto whitespace-pre-wrap break-all" style="color:#a6e3a1;margin:0">{{ $cronCommand }}</pre>
                    </div>
                </div>
            </div>
            <div class="flex gap-4">
                <div class="w-7 h-7 rounded-full bg-green-500 text-white text-sm font-bold flex items-center justify-center shrink-0">✓</div>
                <div>
                    <p class="font-medium text-gray-800">روی <strong>Add New Cron Job</strong> کلیک کنید</p>
                    <p class="text-sm text-gray-500 mt-0.5">تنظیم کامل شد. سیستم هر دقیقه به صورت خودکار اجرا می‌شود.</p>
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
            <p>۱. وارد DirectAdmin شوید → <strong>Advanced Features</strong> → <strong>Cronjobs</strong></p>
            <p>۲. روی <strong>Add Another Cronjob</strong> کلیک کنید</p>
            <p>۳. تمام فیلدهای زمانی را <code class="bg-gray-100 px-1 rounded">*</code> بگذارید</p>
            <p>۴. در فیلد Command دستور بالا را وارد کنید و ذخیره کنید</p>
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
