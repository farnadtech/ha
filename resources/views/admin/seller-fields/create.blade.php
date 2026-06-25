@extends('layouts.admin')

@section('title', 'افزودن فیلد فروشندگی')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.seller-fields.index') }}" class="p-2 text-surface-500 hover:bg-surface-100 rounded-xl transition-colors">
                <span class="material-symbols-outlined">arrow_forward</span>
            </a>
            <h1 class="text-2xl font-bold">افزودن فیلد فروشندگی جدید</h1>
        </div>
    </div>

    @if($errors->any())
        <div class="bg-rose-50 border border-rose-200/60 text-rose-700 px-5 py-4 rounded-2xl mb-6">
            <div class="flex items-center gap-2 mb-2">
                <span class="material-symbols-outlined">error</span>
                <span class="font-bold">خطاهای اعتبارسنجی:</span>
            </div>
            <ul class="list-disc list-inside mr-6">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-surface-200/60 p-6">
        <form method="POST" action="{{ route('admin.seller-fields.store') }}">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Label --}}
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-2">عنوان فیلد <span class="text-rose-500">*</span></label>
                    <input type="text" name="label" value="{{ old('label') }}" required
                           class="w-full px-4 py-3 border border-surface-200 rounded-xl bg-surface-50 focus-ring-primary transition-all"
                           placeholder="مثال: گواهینامه کسب‌وکار">
                    <p class="text-xs text-surface-400 mt-1">عنوان فارسی که به کاربر نمایش داده می‌شود</p>
                </div>

                {{-- Field Key --}}
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-2">کلید فیلد <span class="text-rose-500">*</span></label>
                    <input type="text" name="field_key" value="{{ old('field_key') }}" required
                           class="w-full px-4 py-3 border border-surface-200 rounded-xl bg-surface-50 focus-ring-primary transition-all"
                           placeholder="مثال: business_license" dir="ltr">
                    <p class="text-xs text-surface-400 mt-1">کلید انگلیسی (بدون فاصله و کاراکتر خاص)</p>
                </div>

                {{-- Field Type --}}
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-2">نوع فیلد <span class="text-rose-500">*</span></label>
                    <select name="field_type" required class="w-full px-4 py-3 border border-surface-200 rounded-xl bg-surface-50 focus-ring-primary transition-all">
                        <option value="">انتخاب کنید...</option>
                        <option value="text" {{ old('field_type') == 'text' ? 'selected' : '' }}>متن</option>
                        <option value="number" {{ old('field_type') == 'number' ? 'selected' : '' }}>عدد</option>
                        <option value="textarea" {{ old('field_type') == 'textarea' ? 'selected' : '' }}>متن طولانی</option>
                        <option value="file" {{ old('field_type') == 'file' ? 'selected' : '' }}>فایل</option>
                        <option value="image" {{ old('field_type') == 'image' ? 'selected' : '' }}>تصویر</option>
                        <option value="date" {{ old('field_type') == 'date' ? 'selected' : '' }}>تاریخ</option>
                    </select>
                </div>

                {{-- Sort Order --}}
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-2">ترتیب نمایش <span class="text-rose-500">*</span></label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" required min="0"
                           class="w-full px-4 py-3 border border-surface-200 rounded-xl bg-surface-50 focus-ring-primary transition-all">
                    <p class="text-xs text-surface-400 mt-1">عدد کمتر = نمایش زودتر</p>
                </div>

                {{-- Description --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-surface-700 mb-2">توضیحات</label>
                    <textarea name="description" rows="2"
                              class="w-full px-4 py-3 border border-surface-200 rounded-xl bg-surface-50 focus-ring-primary transition-all"
                              placeholder="توضیحات تکمیلی که زیر فیلد نمایش داده می‌شود (اختیاری)">{{ old('description') }}</textarea>
                </div>

                {{-- Validation Rules --}}
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-2">قوانین اعتبارسنجی</label>
                    <input type="text" name="validation_rules" value="{{ old('validation_rules') }}"
                           class="w-full px-4 py-3 border border-surface-200 rounded-xl bg-surface-50 focus-ring-primary transition-all"
                           placeholder="مثال: min:10|max:100" dir="ltr">
                    <p class="text-xs text-surface-400 mt-1">قوانین اضافی Laravel (اختیاری)</p>
                </div>

                {{-- Is Required --}}
                <div class="flex items-center gap-3 pt-8">
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_required" value="1" {{ old('is_required') ? 'checked' : '' }}
                               class="sr-only peer"
                               onchange="this.nextElementSibling.classList.toggle('bg-primary-dyn', this.checked); this.nextElementSibling.classList.toggle('bg-surface-200', !this.checked); this.nextElementSibling.querySelector('span').classList.toggle('translate-x-full', this.checked);">
                        <div class="w-11 h-6 bg-surface-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-rgb/20 rounded-full relative transition-colors duration-200">
                            <span class="absolute top-[2px] start-[2px] bg-white border border-surface-300 rounded-full h-5 w-5 transition-transform duration-200"></span>
                        </div>
                        <span class="mr-3 text-sm font-medium text-surface-700">فیلد اجباری</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center gap-3 mt-8 pt-6 border-t border-surface-100">
                <button type="submit" class="btn-primary-dyn text-white px-6 py-3 rounded-xl font-medium transition-all flex items-center gap-2">
                    <span class="material-symbols-outlined">save</span>
                    <span>ذخیره فیلد</span>
                </button>
                <a href="{{ route('admin.seller-fields.index') }}" class="px-6 py-3 border border-surface-200 text-surface-700 rounded-xl hover:bg-surface-50 transition-all">
                    انصراف
                </a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // Auto-generate field_key from label
    document.querySelector('input[name="label"]').addEventListener('input', function(e) {
        const keyInput = document.querySelector('input[name="field_key"]');
        if (!keyInput.value || keyInput.dataset.autoGenerated === 'true') {
            let key = e.target.value
                .replace(/[^a-zA-Z0-9\s]/g, '')
                .replace(/\s+/g, '_')
                .toLowerCase();
            keyInput.value = key;
            keyInput.dataset.autoGenerated = 'true';
        }
    });

    // Stop auto-generation when user manually edits field_key
    document.querySelector('input[name="field_key"]').addEventListener('input', function() {
        this.dataset.autoGenerated = 'false';
    });
</script>
@endpush
@endsection
