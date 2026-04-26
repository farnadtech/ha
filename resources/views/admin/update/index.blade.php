@extends('layouts.admin')

@section('title', 'آپدیت سیستم')
@section('page-title', 'آپدیت سیستم')
@section('header-title', 'آپدیت سیستم')
@section('header-subtitle', 'مدیریت نسخه، آپدیت و بازگردانی')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    @foreach(['success','error','info'] as $type)
        @if(session($type))
            @php $colors = ['success'=>'green','error'=>'red','info'=>'blue']; $c = $colors[$type]; @endphp
            <div class="bg-{{ $c }}-50 border border-{{ $c }}-200 text-{{ $c }}-800 px-4 py-3 rounded-xl flex items-center gap-3">
                <span class="material-symbols-outlined text-{{ $c }}-600">{{ $type === 'success' ? 'check_circle' : ($type === 'error' ? 'error' : 'info') }}</span>
                {{ session($type) }}
            </div>
        @endif
    @endforeach

    {{-- وضعیت نسخه --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
        <div class="flex items-center gap-4 mb-5">
            <div class="w-11 h-11 rounded-xl bg-primary/10 text-primary flex items-center justify-center">
                <span class="material-symbols-outlined text-2xl">system_update</span>
            </div>
            <div>
                <h2 class="text-lg font-bold text-gray-900">وضعیت نسخه</h2>
                <p class="text-xs text-gray-400">آخرین بررسی: همین الان</p>
            </div>
            <a href="{{ route('admin.update.index') }}" class="mr-auto text-sm text-primary hover:underline flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px]">refresh</span> بررسی مجدد
            </a>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-5">
            <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-100">
                <p class="text-xs text-gray-500 mb-1">نسخه نصب شده</p>
                <p class="text-2xl font-black text-gray-900">{{ $current }}</p>
            </div>
            <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-100">
                <p class="text-xs text-gray-500 mb-1">آخرین نسخه</p>
                @if($error)
                    <p class="text-sm text-red-500 mt-2">{{ $error }}</p>
                @elseif($latest)
                    <p class="text-2xl font-black {{ $hasUpdate ? 'text-green-600' : 'text-gray-900' }}">{{ $latest }}</p>
                @else
                    <p class="text-sm text-gray-400 mt-2">نامشخص</p>
                @endif
            </div>
        </div>

        @if($hasUpdate)
            <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-4 flex items-start gap-3">
                <span class="material-symbols-outlined text-green-600 mt-0.5">new_releases</span>
                <div>
                    <p class="font-bold text-green-800">نسخه {{ $latest }} آماده نصب است</p>
                    @if($changelog)
                        <p class="text-sm text-green-700 mt-1">{{ $changelog }}</p>
                    @endif
                </div>
            </div>
            <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-3 mb-4 flex items-start gap-2">
                <span class="material-symbols-outlined text-yellow-600 text-[18px] mt-0.5">warning</span>
                <p class="text-xs text-yellow-800">قبل از آپدیت یک بکاپ کامل از فایل‌ها و دیتابیس گرفته می‌شود. در صورت بروز مشکل می‌توانید rollback کنید.</p>
            </div>
            <form method="POST" action="{{ route('admin.update.run') }}"
                  id="form-update-run">
                @csrf
                <button type="button" onclick="confirmAction('form-update-run', 'نصب آپدیت {{ $latest }}؟', 'قبل از آپدیت یک بکاپ کامل گرفته می‌شود.')"
                        class="w-full py-3 bg-primary text-white font-bold rounded-xl hover:bg-blue-600 transition-colors flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined">download</span>
                    نصب آپدیت {{ $latest }}
                </button>
            </form>
        @elseif(!$error)
            <div class="flex items-center gap-3 p-4 bg-gray-50 rounded-xl border border-gray-100">
                <span class="material-symbols-outlined text-green-500 text-3xl">verified</span>
                <div>
                    <p class="font-bold text-gray-800">سیستم به‌روز است</p>
                    <p class="text-sm text-gray-500">شما از آخرین نسخه استفاده می‌کنید</p>
                </div>
            </div>
        @endif
    </div>

    {{-- آپلود دستی --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-9 h-9 rounded-lg bg-gray-100 text-gray-600 flex items-center justify-center">
                <span class="material-symbols-outlined text-[18px]">upload_file</span>
            </div>
            <div>
                <h3 class="font-bold text-gray-900">آپلود دستی فایل آپدیت</h3>
                <p class="text-xs text-gray-500">فایل zip آپدیت را مستقیم آپلود کنید</p>
            </div>
        </div>
        <form method="POST" action="{{ route('admin.update.upload') }}" enctype="multipart/form-data">
            @csrf
            <div class="flex gap-3">
                <input type="file" name="zip_file" accept=".zip" required
                       class="flex-1 text-sm border border-gray-300 rounded-lg px-3 py-2 file:ml-3 file:py-1 file:px-3 file:rounded file:border-0 file:bg-primary/10 file:text-primary file:text-sm cursor-pointer">
                <button type="submit" style="background:#1f2937;color:#fff;font-weight:600;padding:8px 24px;border-radius:8px;border:none;font-size:14px;cursor:pointer;white-space:nowrap;font-family:inherit">
                    نصب
                </button>
            </div>
        </form>
    </div>

    {{-- بکاپ‌ها و Rollback --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-orange-100 text-orange-600 flex items-center justify-center">
                <span class="material-symbols-outlined text-[18px]">history</span>
            </div>
            <div>
                <h3 class="font-bold text-gray-900">بکاپ‌ها و بازگردانی</h3>
                <p class="text-xs text-gray-500">قبل از هر آپدیت یک بکاپ کامل ذخیره می‌شود</p>
            </div>
        </div>

        <div class="mx-4 mt-4 bg-amber-50 border border-amber-200 rounded-xl p-3 flex items-start gap-2">
            <span class="material-symbols-outlined text-amber-500 text-[18px] shrink-0 mt-0.5">info</span>
            <p class="text-xs text-amber-800">
                بازگردانی فقط <strong>دیتابیس</strong> و <strong>فایل‌هایی که در همان آپدیت تغییر کرده بودند</strong> را برمی‌گرداند.
                سایر فایل‌های سایت تغییری نمی‌کنند. برای بازگردانی کامل، از بکاپ دستی هاست استفاده کنید.
            </p>
        </div>

        @if(count($backups) > 0)
            <div class="divide-y divide-gray-100">
                @foreach($backups as $backup)
                    <div class="p-4 flex items-center gap-4">
                        <div class="w-9 h-9 rounded-lg bg-gray-100 flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-gray-500 text-[18px]">folder_zip</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-bold text-gray-900">نسخه {{ $backup['version'] }}</p>
                            <p class="text-xs text-gray-400">{{ $backup['created_at'] }} — {{ $backup['size'] }}</p>
                        </div>
                        <div class="flex gap-2 shrink-0">
                            <form method="POST" action="{{ route('admin.update.rollback') }}"
                                  id="form-rollback-{{ $loop->index }}">
                                @csrf
                                <input type="hidden" name="backup" value="{{ $backup['name'] }}">
                                <button type="button"
                                        onclick="confirmAction('form-rollback-{{ $loop->index }}', 'بازگردانی به نسخه {{ $backup['version'] }}؟', 'دیتابیس و فایل‌ها به این نسخه برگردانده می‌شوند.')"
                                        class="px-3 py-1.5 text-xs font-medium bg-orange-100 text-orange-700 rounded-lg hover:bg-orange-200 transition-colors flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[14px]">restore</span>
                                    بازگردانی
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.update.backup.delete') }}"
                                  id="form-delete-{{ $loop->index }}">
                                @csrf
                                <input type="hidden" name="backup" value="{{ $backup['name'] }}">
                                <button type="button"
                                        onclick="confirmAction('form-delete-{{ $loop->index }}', 'حذف این بکاپ؟', 'این عملیات قابل بازگشت نیست.')"
                                        class="p-1.5 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors">
                                    <span class="material-symbols-outlined text-[18px]">delete</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="p-8 text-center text-gray-400">
                <span class="material-symbols-outlined text-4xl mb-2">folder_open</span>
                <p class="text-sm">هنوز بکاپی وجود ندارد</p>
                <p class="text-xs mt-1">بکاپ‌ها قبل از هر آپدیت به صورت خودکار ساخته می‌شوند</p>
            </div>
        @endif
    </div>

    {{-- اطلاعات سیستم --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
        <h3 class="font-bold text-gray-900 mb-3">اطلاعات سیستم</h3>
        <div class="grid grid-cols-2 gap-2 text-sm">
            <div class="flex justify-between py-1.5 border-b border-gray-50">
                <span class="text-gray-500">نسخه فعلی</span>
                <span class="font-mono font-bold">{{ $current }}</span>
            </div>
            <div class="flex justify-between py-1.5 border-b border-gray-50">
                <span class="text-gray-500">PHP</span>
                <span class="font-mono">{{ PHP_VERSION }}</span>
            </div>
            <div class="flex justify-between py-1.5 border-b border-gray-50">
                <span class="text-gray-500">Laravel</span>
                <span class="font-mono">{{ app()->version() }}</span>
            </div>
            <div class="flex justify-between py-1.5 border-b border-gray-50">
                <span class="text-gray-500">دامنه نصب</span>
                <span class="font-mono text-xs text-gray-700">{{ request()->getHost() }}</span>
            </div>
            <div class="flex justify-between py-1.5 border-b border-gray-50">
                <span class="text-gray-500">سرور آپدیت</span>
                <span id="update-server-status" class="text-xs font-medium text-gray-400">در حال بررسی...</span>
            </div>
        </div>
    </div>

    {{-- لینک Cron Setup --}}
    <a href="{{ route('admin.cron-setup') }}" class="flex items-center gap-3 bg-white rounded-2xl border border-gray-200 shadow-sm p-5 hover:border-primary hover:shadow-md transition-all group">
        <div class="w-10 h-10 rounded-xl bg-green-100 text-green-600 flex items-center justify-center group-hover:bg-green-200 transition-colors">
            <span class="material-symbols-outlined text-xl">schedule</span>
        </div>
        <div class="flex-1">
            <p class="font-bold text-gray-900">راه‌اندازی Cron Job</p>
            <p class="text-xs text-gray-500">آموزش تنظیم زمان‌بندی خودکار در هاست</p>
        </div>
        <span class="material-symbols-outlined text-gray-400 group-hover:text-primary transition-colors">arrow_back_ios</span>
    </a>

</div>

{{-- Progress Overlay --}}
<div id="progress-overlay" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.6);align-items:center;justify-content:center">
    <div style="background:#fff;border-radius:20px;padding:32px 40px;width:100%;max-width:400px;margin:16px;text-align:center;box-shadow:0 25px 60px rgba(0,0,0,0.3)">
        <div id="progress-icon" style="width:56px;height:56px;border-radius:16px;background:#eff6ff;display:flex;align-items:center;justify-content:center;margin:0 auto 16px">
            <span class="material-symbols-outlined" style="color:#135bec;font-size:28px" id="progress-icon-sym">system_update</span>
        </div>
        <h3 id="progress-title" style="font-size:17px;font-weight:700;color:#111827;margin:0 0 6px">در حال پردازش...</h3>
        <p id="progress-step" style="font-size:13px;color:#6b7280;margin:0 0 20px">لطفاً صبر کنید</p>

        {{-- Progress Bar --}}
        <div style="background:#f3f4f6;border-radius:99px;height:8px;overflow:hidden;margin-bottom:12px">
            <div id="progress-bar" style="height:100%;border-radius:99px;background:linear-gradient(90deg,#135bec,#3b82f6);width:0%;transition:width 0.4s ease"></div>
        </div>
        <p id="progress-pct" style="font-size:12px;color:#9ca3af;margin:0 0 16px">۰٪</p>

        {{-- Steps --}}
        <div id="progress-steps" style="text-align:right;space-y:4px"></div>

        <p style="font-size:11px;color:#d1d5db;margin-top:16px">صفحه را نبندید و به چیزی کلیک نکنید</p>
    </div>
</div>

{{-- Confirm Modal --}}
<div id="confirm-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 backdrop-blur-sm">
    <div class="bg-white rounded-2xl shadow-xl p-6 w-full max-w-sm mx-4">
        <div class="flex items-center gap-3 mb-3">
            <div class="w-10 h-10 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center">
                <span class="material-symbols-outlined">warning</span>
            </div>
            <h3 id="modal-title" class="font-bold text-gray-900 text-base"></h3>
        </div>
        <p id="modal-desc" class="text-sm text-gray-500 mb-5"></p>
        <div class="flex gap-3">
            <button id="modal-cancel-btn" class="flex-1 py-2.5 border border-gray-200 text-gray-600 rounded-xl text-sm font-medium hover:bg-gray-50 transition-colors">
                انصراف
            </button>
            <button id="modal-confirm-btn" class="flex-1 py-2.5 bg-primary text-white rounded-xl text-sm font-bold hover:bg-blue-600 transition-colors">
                تأیید
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
// این صفحه modal و progress خودش رو داره — global confirm رو override میکنیم
</script>
@endpush

<script>
// inline script — بعد از DOM لود میشه
document.addEventListener('DOMContentLoaded', function() {

var _pendingFormId = null;
var _progressInterval = null;

// ─── Progress Overlay ─────────────────────────────────────────────────────
var progressSteps = {
    update: [
        { pct: 10, text: 'دانلود فایل آپدیت...' },
        { pct: 25, text: 'بکاپ‌گیری از فایل‌های فعلی...' },
        { pct: 45, text: 'بکاپ دیتابیس...' },
        { pct: 60, text: 'اعمال فایل‌های جدید...' },
        { pct: 80, text: 'اجرای migration های دیتابیس...' },
        { pct: 92, text: 'پاک کردن cache...' },
        { pct: 98, text: 'در حال تکمیل...' },
    ],
    rollback: [
        { pct: 15, text: 'بازگردانی فایل‌ها...' },
        { pct: 50, text: 'بازگردانی دیتابیس...' },
        { pct: 80, text: 'پاک کردن cache...' },
        { pct: 98, text: 'در حال تکمیل...' },
    ],
    upload: [
        { pct: 20, text: 'آپلود فایل...' },
        { pct: 35, text: 'بکاپ‌گیری از فایل‌های فعلی...' },
        { pct: 55, text: 'بکاپ دیتابیس...' },
        { pct: 70, text: 'اعمال فایل‌های جدید...' },
        { pct: 85, text: 'اجرای migration های دیتابیس...' },
        { pct: 95, text: 'پاک کردن cache...' },
    ],
};

function showProgress(type) {
    var overlay = document.getElementById('progress-overlay');
    var bar     = document.getElementById('progress-bar');
    var pct     = document.getElementById('progress-pct');
    var step    = document.getElementById('progress-step');
    var title   = document.getElementById('progress-title');
    var icon    = document.getElementById('progress-icon-sym');
    var stepsEl = document.getElementById('progress-steps');

    var titles = { update: 'در حال آپدیت سیستم', rollback: 'در حال بازگردانی', upload: 'در حال نصب آپدیت' };
    var icons  = { update: 'system_update', rollback: 'restore', upload: 'upload_file' };

    title.textContent = titles[type] || 'در حال پردازش...';
    icon.textContent  = icons[type] || 'settings';
    stepsEl.innerHTML = '';
    bar.style.width   = '5%';
    pct.textContent   = '۵٪';

    overlay.style.display = 'flex';

    var steps = progressSteps[type] || progressSteps.update;
    var stepIdx = 0;

    function tick() {
        if (stepIdx >= steps.length) return;
        var s = steps[stepIdx];
        bar.style.width = s.pct + '%';
        pct.textContent = s.pct + '٪';
        step.textContent = s.text;

        var li = document.createElement('div');
        li.style.cssText = 'display:flex;align-items:center;gap:6px;padding:3px 0;font-size:12px;color:#374151';
        li.innerHTML = '<span class="material-symbols-outlined" style="font-size:14px;color:#10b981">check_circle</span>' + s.text;
        stepsEl.appendChild(li);
        stepIdx++;
    }

    tick();
    _progressInterval = setInterval(tick, 1800);
}

// ─── Confirm Modal ────────────────────────────────────────────────────────
window.confirmAction = function(formId, title, desc) {
    _pendingFormId = formId;
    document.getElementById('modal-title').textContent = title;
    document.getElementById('modal-desc').textContent  = desc;
    var modal = document.getElementById('confirm-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
};

function closeModal() {
    var modal = document.getElementById('confirm-modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    _pendingFormId = null;
}

document.getElementById('modal-confirm-btn').addEventListener('click', function () {
    if (!_pendingFormId) return;

    var form = document.getElementById(_pendingFormId);
    var action = form ? (form.action || '') : '';
    var type = 'update';
    if (action.includes('rollback')) type = 'rollback';
    else if (action.includes('upload')) type = 'upload';
    else if (action.includes('backup') && action.includes('delete')) type = 'delete';

    closeModal();

    if (type !== 'delete') {
        showProgress(type);
        setTimeout(function() { if (form) form.submit(); }, 200);
    } else {
        if (form) form.submit();
    }
});

document.getElementById('modal-cancel-btn').addEventListener('click', closeModal);

document.getElementById('confirm-modal').addEventListener('click', function (e) {
    if (e.target === this) closeModal();
});

// فرم آپلود دستی
var uploadForm = document.querySelector('form[action*="upload"]');
if (uploadForm) {
    uploadForm.addEventListener('submit', function() {
        showProgress('upload');
    });
}

// ─── بررسی وضعیت سرور آپدیت ──────────────────────────────────────────────
var statusEl = document.getElementById('update-server-status');
if (statusEl) {
    fetch('{{ route("admin.update.server-status") }}')
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.online) {
                statusEl.innerHTML = '<span style="display:inline-flex;align-items:center;gap:4px;color:#16a34a"><span style="width:8px;height:8px;border-radius:50%;background:#16a34a;display:inline-block"></span>در دسترس</span>';
            } else {
                statusEl.innerHTML = '<span style="display:inline-flex;align-items:center;gap:4px;color:#dc2626"><span style="width:8px;height:8px;border-radius:50%;background:#dc2626;display:inline-block"></span>در دسترس نیست</span>';
            }
        })
        .catch(function() {
            statusEl.innerHTML = '<span style="color:#9ca3af">نامشخص</span>';
        });
}

}); // end DOMContentLoaded
</script>

@endsection
