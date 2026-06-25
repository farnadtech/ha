@extends('layouts.admin')
@section('title', 'مهر دیجیتال شرکت')
@section('content')
<div class="container mx-auto px-2 sm:px-4 py-6 sm:py-8 max-w-[900px]">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-surface-900">مهر دیجیتال شرکت</h1>
        <p class="text-sm text-surface-500 mt-1">آپلود، مدیریت و تنظیمات نمایش مهر دیجیتال روی اسناد مالی</p>
    </div>

    {{-- Current Stamp Preview --}}
    <div class="bg-white rounded-2xl border border-surface-200 shadow-sm p-6 mb-6">
        <h3 class="text-lg font-bold text-surface-900 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-primary-dyn">stamp</span>
            مهر فعلی
        </h3>
        @if($settings['stamp_path'])
            <div class="flex items-center gap-6 mb-4">
                <div class="w-40 h-40 border-2 border-dashed border-surface-300 rounded-2xl flex items-center justify-center bg-surface-50 overflow-hidden">
                    <img src="{{ route('admin.financial-documents.stamp-image') }}" alt="مهر دیجیتال" class="max-w-full max-h-full object-contain">
                </div>
                <div class="space-y-2">
                    <p class="text-sm text-surface-600">آخرین تغییر: <span class="font-medium text-surface-900">@persian($settings['stamp_last_changed_at'] ?? '-')</span></p>
                    <p class="text-sm text-surface-600">توسط: <span class="font-medium text-surface-900">@persian($settings['stamp_last_changed_by'] ?? '-')</span></p>
                </div>
            </div>
            <form method="POST" action="{{ route('admin.financial-documents.stamp-delete') }}" onsubmit="return confirm('آیا از حذف مهر دیجیتال اطمینان دارید؟')">
                @csrf @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-rose-600 text-white text-sm rounded-xl hover:bg-rose-700 transition-colors">حذف مهر</button>
            </form>
        @else
            <div class="text-center py-8 text-surface-400">
                <span class="material-symbols-outlined text-4xl mb-2 block">upload_file</span>
                <p>هنوز مهر دیجیتال آپلود نشده است</p>
            </div>
        @endif
    </div>

    {{-- Upload Stamp --}}
    <div class="bg-white rounded-2xl border border-surface-200 shadow-sm p-6 mb-6">
        <h3 class="text-lg font-bold text-surface-900 mb-4">آپلود مهر جدید</h3>
        <form method="POST" action="{{ route('admin.financial-documents.stamp-upload') }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-surface-700 mb-1">فایل تصویر مهر (PNG با پس‌زمینه شفاف توصیه می‌شود)</label>
                <input type="file" name="stamp_image" accept="image/png,image/jpeg,image/jpg" required class="w-full px-3 py-2 border border-surface-200 rounded-xl text-sm file:ml-4 file:py-1 file:px-4 file:rounded-lg file:border-0 file:text-sm file:bg-primary-dyn file:text-white file:cursor-pointer">
                <p class="text-xs text-surface-400 mt-1">فرمت‌های مجاز: PNG, JPG, JPEG - حداکثر 2 مگابایت</p>
            </div>
            <button type="submit" class="px-6 py-2 bg-emerald-600 text-white text-sm rounded-xl hover:bg-emerald-700 transition-colors">آپلود مهر</button>
        </form>
    </div>

    {{-- Stamp Display Settings --}}
    <div class="bg-white rounded-2xl border border-surface-200 shadow-sm p-6">
        <h3 class="text-lg font-bold text-surface-900 mb-4">تنظیمات نمایش مهر</h3>
        <form method="POST" action="{{ route('admin.financial-documents.stamp-update') }}">
            @csrf @method('PUT')
            <div class="space-y-5">
                {{-- Enable/Disable --}}
                <div class="flex items-center justify-between">
                    <label class="text-sm font-medium text-surface-700">فعال بودن مهر دیجیتال</label>
                    <button type="button" onclick="toggleSwitch(this)" class="toggle-switch relative w-14 h-8 rounded-full transition-colors duration-200 {{ $settings['stamp_enabled'] ? 'bg-emerald-500' : 'bg-surface-300' }}">
                        <input type="checkbox" name="digital_stamp_enabled" value="1" {{ $settings['stamp_enabled'] ? 'checked' : '' }} class="sr-only">
                        <span class="toggle-dot absolute top-1 {{ $settings['stamp_enabled'] ? 'left-1' : 'left-7' }} w-6 h-6 bg-white rounded-full shadow transition-all duration-200"></span>
                    </button>
                </div>

                {{-- Position --}}
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-1">محل قرارگیری مهر</label>
                    <select name="digital_stamp_position" class="w-full px-3 py-2 border border-surface-200 rounded-xl text-sm focus:border-primary-dyn outline-none">
                        <option value="bottom-right" {{ $settings['stamp_position'] == 'bottom-right' ? 'selected' : '' }}>پایین سمت راست</option>
                        <option value="bottom-left" {{ $settings['stamp_position'] == 'bottom-left' ? 'selected' : '' }}>پایین سمت چپ</option>
                        <option value="bottom-center" {{ $settings['stamp_position'] == 'bottom-center' ? 'selected' : '' }}>وسط پایین</option>
                    </select>
                </div>

                {{-- Size --}}
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-1">اندازه مهر</label>
                    <select name="digital_stamp_size" class="w-full px-3 py-2 border border-surface-200 rounded-xl text-sm focus:border-primary-dyn outline-none">
                        <option value="small" {{ $settings['stamp_size'] == 'small' ? 'selected' : '' }}>کوچک</option>
                        <option value="medium" {{ $settings['stamp_size'] == 'medium' ? 'selected' : '' }}>متوسط</option>
                        <option value="large" {{ $settings['stamp_size'] == 'large' ? 'selected' : '' }}>بزرگ</option>
                        <option value="custom" {{ $settings['stamp_size'] == 'custom' ? 'selected' : '' }}>سفارشی</option>
                    </select>
                </div>

                {{-- Opacity --}}
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-1">شفافیت مهر (@persian($settings['stamp_opacity'])٪)</label>
                    <input type="range" name="digital_stamp_opacity" min="30" max="100" value="{{ $settings['stamp_opacity'] }}" class="w-full h-2 bg-surface-200 rounded-lg appearance-none cursor-pointer">
                </div>

                {{-- Show Logo --}}
                <div class="flex items-center justify-between">
                    <label class="text-sm font-medium text-surface-700">نمایش لوگوی شرکت کنار مهر</label>
                    <button type="button" onclick="toggleSwitch(this)" class="toggle-switch relative w-14 h-8 rounded-full transition-colors duration-200 {{ $settings['stamp_show_logo'] ? 'bg-emerald-500' : 'bg-surface-300' }}">
                        <input type="checkbox" name="digital_stamp_show_logo" value="1" {{ $settings['stamp_show_logo'] ? 'checked' : '' }} class="sr-only">
                        <span class="toggle-dot absolute top-1 {{ $settings['stamp_show_logo'] ? 'left-1' : 'left-7' }} w-6 h-6 bg-white rounded-full shadow transition-all duration-200"></span>
                    </button>
                </div>

                {{-- Per-document type toggles --}}
                <div class="border-t border-surface-100 pt-4">
                    <h4 class="text-sm font-bold text-surface-800 mb-3">نمایش مهر روی هر نوع سند</h4>
                    <div class="space-y-3">
                        @foreach([
                            'buyer_receipt' => 'رسید خرید',
                            'seller_settlement_report' => 'گزارش فروش و تسویه',
                            'platform_commission_invoice' => 'فاکتور کارمزد',
                            'penalty_receipt' => 'رسید ضبط سپرده / جریمه',
                        ] as $type => $label)
                        <div class="flex items-center justify-between">
                            <label class="text-sm text-surface-600">@persian($label)</label>
                            @php $isOn = $settings['stamp_on_' . $type]; @endphp
                            <button type="button" onclick="toggleSwitch(this)" class="toggle-switch relative w-14 h-8 rounded-full transition-colors duration-200 {{ $isOn ? 'bg-emerald-500' : 'bg-surface-300' }}">
                                <input type="checkbox" name="digital_stamp_on_{{ $type }}" value="1" {{ $isOn ? 'checked' : '' }} class="sr-only">
                                <span class="toggle-dot absolute top-1 {{ $isOn ? 'left-1' : 'left-7' }} w-6 h-6 bg-white rounded-full shadow transition-all duration-200"></span>
                            </button>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="mt-6 flex justify-end">
                <button type="submit" class="px-8 py-2.5 bg-primary-dyn text-white text-sm font-medium rounded-xl hover:opacity-90 transition-opacity">ذخیره تنظیمات</button>
            </div>
        </form>
    </div>
</div>
<script>
function toggleSwitch(btn) {
    var checkbox = btn.querySelector('input[type="checkbox"]');
    var dot = btn.querySelector('.toggle-dot');
    checkbox.checked = !checkbox.checked;
    if (checkbox.checked) {
        btn.classList.remove('bg-surface-300');
        btn.classList.add('bg-emerald-500');
        dot.classList.remove('left-7');
        dot.classList.add('left-1');
    } else {
        btn.classList.remove('bg-emerald-500');
        btn.classList.add('bg-surface-300');
        dot.classList.remove('left-1');
        dot.classList.add('left-7');
    }
}
</script>
@endsection
