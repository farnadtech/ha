@extends('layouts.admin')

@section('title', 'ارسال پیام جدید')

@push('styles')
<link rel="stylesheet" href="{{ url('css/persian-datepicker-package.css') }}?v={{ now()->timestamp }}">
@endpush

@section('content')
<div class="max-w-3xl mx-auto p-6">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.messages.index') }}" class="text-gray-500 hover:text-gray-700">
            <span class="material-symbols-outlined">arrow_back</span>
        </a>
        <h1 class="text-xl font-bold text-gray-800 flex items-center gap-2">
            <span class="material-symbols-outlined text-primary">campaign</span>
            ارسال پیام جدید
        </h1>
    </div>

    <form method="POST" action="{{ route('admin.messages.store') }}" class="bg-white rounded-xl border border-gray-200 p-6 space-y-6">
        @csrf
        
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">عنوان پیام *</label>
            <input type="text" name="title" value="{{ old('title') }}" required
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent outline-none"
                   placeholder="عنوان پیام را وارد کنید">
            @error('title')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">متن پیام *</label>
            <textarea name="message" rows="6" required
                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent outline-none"
                      placeholder="متن پیام را وارد کنید...">{{ old('message') }}</textarea>
            @error('message')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">مخاطب هدف *</label>
                <select name="target_audience" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent outline-none">
                    <option value="all" {{ old('target_audience') === 'all' ? 'selected' : '' }}>همه کاربران</option>
                    <option value="buyers" {{ old('target_audience') === 'buyers' ? 'selected' : '' }}>خریداران</option>
                    <option value="sellers" {{ old('target_audience') === 'sellers' ? 'selected' : '' }}>فروشندگان</option>
                </select>
                @error('target_audience')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">اولویت *</label>
                <select name="priority" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent outline-none">
                    <option value="low" {{ old('priority') === 'low' ? 'selected' : '' }}>کم</option>
                    <option value="normal" {{ old('priority') === 'normal' ? 'selected' : '' }}>معمولی</option>
                    <option value="high" {{ old('priority') === 'high' ? 'selected' : '' }}>زیاد</option>
                </select>
                @error('priority')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">زمان انقضا (اختیاری)</label>
            <input type="text" name="expires_at" id="expires_at_picker"
                   class="persian-datepicker-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent outline-none"
                   placeholder="انتخاب تاریخ و زمان" autocomplete="off">
            <p class="text-xs text-gray-500 mt-1">در صورت خالی بودن، پیام همیشه فعال خواهد بود</p>
            @error('expires_at')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex gap-3 pt-4">
            <button type="submit" class="px-6 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 font-medium">
                ارسال پیام
            </button>
            <a href="{{ route('admin.messages.index') }}" class="px-6 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 font-medium">
                انصراف
            </a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="{{ url('js/persian-datepicker-package.js') }}?v={{ now()->timestamp }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const expiresAtInput = document.getElementById('expires_at_picker');
    if (expiresAtInput) {
        new PersianDatePicker(expiresAtInput, {
            minDate: 'today'
        });
    }
});
</script>
@endpush
