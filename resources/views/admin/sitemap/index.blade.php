@extends('layouts.admin')

@section('title', 'نقشه سایت')

@section('content')
<div class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
    <!-- Flash Messages -->
    @if(session('success'))
        <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-xl text-green-800 text-sm font-medium flex items-center gap-2">
            <span class="material-symbols-outlined text-[20px]">check_circle</span>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-xl text-red-800 text-sm font-medium flex items-center gap-2">
            <span class="material-symbols-outlined text-[20px]">error</span>
            {{ session('error') }}
        </div>
    @endif

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-black text-gray-900">نقشه سایت (Sitemap)</h2>
            <p class="text-sm text-gray-500 mt-1">تولید و مدیریت نقشه سایت برای موتورهای جستجو</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Sitemap URL Card -->
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-blue-600">link</span>
                </div>
                <h3 class="text-lg font-bold text-gray-900">آدرس نقشه سایت</h3>
            </div>

            <p class="text-sm text-gray-500 mb-3">این لینک را در Google Search Console ثبت کنید:</p>

            <div class="flex items-center gap-2 mb-4">
                <input type="text" 
                       id="sitemap-url" 
                       value="{{ $sitemapUrl }}" 
                       readonly
                       class="flex-1 px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm font-mono text-gray-700"
                       dir="ltr">
                <button onclick="copyUrl()" 
                        id="copy-btn"
                        class="px-4 py-2.5 bg-primary text-white rounded-lg hover:bg-primary/90 text-sm font-medium flex items-center gap-2 shrink-0">
                    <span class="material-symbols-outlined text-[18px]">content_copy</span>
                    کپی
                </button>
            </div>

            <a href="{{ $sitemapUrl }}" target="_blank" 
               class="inline-flex items-center gap-2 text-sm text-primary hover:text-primary/80 font-medium">
                <span class="material-symbols-outlined text-[18px]">open_in_new</span>
                مشاهده نقشه سایت در تب جدید
            </a>

            @if(!$exists)
            <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                <p class="text-sm text-yellow-800 flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">warning</span>
                    نقشه سایت هنوز تولید نشده است. روی دکمه زیر کلیک کنید.
                </p>
            </div>
            @endif
        </div>

        <!-- Status Card -->
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-green-50 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-green-600">analytics</span>
                </div>
                <h3 class="text-lg font-bold text-gray-900">وضعیت نقشه سایت</h3>
            </div>

            @if($meta)
            <div class="space-y-3">
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <span class="text-sm text-gray-600">آخرین بروزرسانی</span>
                    <span class="text-sm font-bold text-gray-900" dir="ltr">
                        {{ \App\Services\JalaliDateService::toJalali(\Carbon\Carbon::parse($meta['generated_at']), 'Y/m/d - H:i') }}
                    </span>
                </div>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <span class="text-sm text-gray-600">تعداد کل URL‌ها</span>
                    <span class="text-sm font-bold text-gray-900">
                        {{ \App\Services\PersianNumberService::convertToPersian($meta['url_count']) }}
                    </span>
                </div>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <span class="text-sm text-gray-600">صفحات</span>
                    <span class="text-sm font-bold text-gray-900">
                        {{ \App\Services\PersianNumberService::convertToPersian($meta['breakdown']['pages'] ?? 0) }}
                    </span>
                </div>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <span class="text-sm text-gray-600">دسته‌بندی‌ها</span>
                    <span class="text-sm font-bold text-gray-900">
                        {{ \App\Services\PersianNumberService::convertToPersian($meta['breakdown']['categories'] ?? 0) }}
                    </span>
                </div>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <span class="text-sm text-gray-600">آگهی‌ها</span>
                    <span class="text-sm font-bold text-gray-900">
                        {{ \App\Services\PersianNumberService::convertToPersian($meta['breakdown']['listings'] ?? 0) }}
                    </span>
                </div>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <span class="text-sm text-gray-600">فروشگاه‌ها</span>
                    <span class="text-sm font-bold text-gray-900">
                        {{ \App\Services\PersianNumberService::convertToPersian($meta['breakdown']['stores'] ?? 0) }}
                    </span>
                </div>
            </div>
            @else
            <div class="flex flex-col items-center justify-center py-8 text-gray-400">
                <span class="material-symbols-outlined text-5xl mb-3">info</span>
                <p class="text-sm">نقشه سایت هنوز تولید نشده است</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Generate Button -->
    <div class="bg-white rounded-xl border border-gray-200 p-6 mt-6">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 bg-purple-50 rounded-lg flex items-center justify-center">
                <span class="material-symbols-outlined text-purple-600">autorenew</span>
            </div>
            <div>
                <h3 class="text-lg font-bold text-gray-900">تولید / بروزرسانی نقشه سایت</h3>
                <p class="text-sm text-gray-500 mt-1">نقشه سایت هر روز به صورت خودکار بروزرسانی می‌شود. همچنین می‌توانید به صورت دستی آن را تولید کنید.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.sitemap.generate') }}">
            @csrf
            <button type="submit" id="generate-btn" class="px-6 py-3 bg-primary text-white rounded-lg hover:bg-primary/90 font-medium flex items-center gap-2">
                <span class="material-symbols-outlined text-[20px]" id="generate-icon">refresh</span>
                <span id="generate-text">{{ $exists ? 'بروزرسانی نقشه سایت' : 'تولید نقشه سایت' }}</span>
            </button>
        </form>
    </div>

    <!-- Google Search Console Guide -->
    <div class="bg-white rounded-xl border border-gray-200 p-6 mt-6">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 bg-orange-50 rounded-lg flex items-center justify-center">
                <span class="material-symbols-outlined text-orange-600">help</span>
            </div>
            <h3 class="text-lg font-bold text-gray-900">راهنمای ثبت در Google Search Console</h3>
        </div>

        <div class="space-y-3 text-sm text-gray-700">
            <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg">
                <span class="w-6 h-6 bg-primary text-white rounded-full flex items-center justify-center text-xs font-bold shrink-0">۱</span>
                <span>وارد <a href="https://search.google.com/search-console" target="_blank" class="text-primary hover:text-primary/80 font-medium">Google Search Console</a> شوید.</span>
            </div>
            <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg">
                <span class="w-6 h-6 bg-primary text-white rounded-full flex items-center justify-center text-xs font-bold shrink-0">۲</span>
                <span>سایت خود را انتخاب کنید و از منوی سمت چپ روی <strong>Sitemaps</strong> کلیک کنید.</span>
            </div>
            <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg">
                <span class="w-6 h-6 bg-primary text-white rounded-full flex items-center justify-center text-xs font-bold shrink-0">۳</span>
                <span>در فیلد «Add a new sitemap» عبارت <code class="bg-gray-200 px-1.5 py-0.5 rounded text-xs" dir="ltr">sitemap.xml</code> را وارد کنید.</span>
            </div>
            <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg">
                <span class="w-6 h-6 bg-primary text-white rounded-full flex items-center justify-center text-xs font-bold shrink-0">۴</span>
                <span>روی دکمه <strong>Submit</strong> کلیک کنید. گوگل به صورت خودکار نقشه سایت شما را بررسی می‌کند.</span>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function copyUrl() {
    var input = document.getElementById('sitemap-url');
    input.select();
    input.setSelectionRange(0, 99999);
    navigator.clipboard.writeText(input.value).then(function() {
        var btn = document.getElementById('copy-btn');
        btn.innerHTML = '<span class="material-symbols-outlined text-[18px]">check</span> کپی شد!';
        btn.classList.remove('bg-primary');
        btn.classList.add('bg-green-600');
        setTimeout(function() {
            btn.innerHTML = '<span class="material-symbols-outlined text-[18px]">content_copy</span> کپی';
            btn.classList.remove('bg-green-600');
            btn.classList.add('bg-primary');
        }, 2000);
    });
}
</script>
@endpush
@endsection
