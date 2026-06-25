@extends('layouts.admin')

@section('title', 'قرارداد فروشندگی')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">تنظیمات قرارداد فروشندگی</h1>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
            <p class="text-green-800">{{ session('success') }}</p>
        </div>
    @endif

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

    <form method="POST" action="{{ route('admin.seller-contract.update') }}">
        @csrf

        {{-- Enable/Disable Contract --}}
        <div class="bg-white rounded-2xl shadow-sm border border-surface-200/60 p-6 mb-6">
            <h2 class="text-lg font-bold text-surface-900 mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined">toggle_on</span>
                وضعیت قرارداد
            </h2>
            <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox" name="contract_enabled" value="1"
                       {{ $contractEnabled ? 'checked' : '' }}
                       class="sr-only peer"
                       onchange="this.nextElementSibling.classList.toggle('bg-primary-dyn', this.checked); this.nextElementSibling.classList.toggle('bg-surface-200', !this.checked); this.nextElementSibling.querySelector('span').classList.toggle('translate-x-full', this.checked);">
                <div class="w-11 h-6 {{ $contractEnabled ? 'bg-primary-dyn' : 'bg-surface-200' }} peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-rgb/20 rounded-full relative transition-colors duration-200">
                    <span class="absolute top-[2px] {{ $contractEnabled ? 'translate-x-full' : '' }} start-[2px] bg-white border border-surface-300 rounded-full h-5 w-5 transition-transform duration-200"></span>
                </div>
                <span class="mr-3 text-sm font-medium text-surface-700">
                    فعال‌سازی قرارداد فروشندگی (کاربر باید قبل از ارسال درخواست، قرارداد را تایید کند)
                </span>
            </label>
        </div>

        {{-- Contract Text --}}
        <div class="bg-white rounded-2xl shadow-sm border border-surface-200/60 p-6 mb-6">
            <h2 class="text-lg font-bold text-surface-900 mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined">description</span>
                متن قرارداد
            </h2>
            <textarea name="contract_text" rows="12"
                      class="w-full px-4 py-3 border border-surface-200 rounded-xl bg-surface-50 focus-ring-primary transition-all text-sm leading-7"
                      placeholder="متن قرارداد فروشندگی را اینجا وارد کنید...">{{ $contractText }}</textarea>
            <p class="text-xs text-surface-400 mt-2">این متن در پنجره تایید قرارداد به کاربر نمایش داده خواهد شد.</p>
        </div>

        {{-- SMS Settings Notice --}}
        <div class="bg-blue-50 border border-blue-200 rounded-2xl p-6 mb-6">
            <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-blue-600 text-2xl">info</span>
                <div>
                    <h3 class="text-sm font-bold text-blue-900 mb-2">تنظیمات پیامک OTP قرارداد</h3>
                    <p class="text-sm text-blue-800">
                        برای تنظیم شناسه پترن پیامک تایید قرارداد فروشندگی، به صفحه 
                        <a href="{{ route('admin.notification-settings.index') }}" class="font-bold underline hover:no-underline">تنظیمات اعلان‌ها</a> 
                        مراجعه کنید و رویداد "تایید قرارداد فروشندگی (کاربر)" را پیدا کنید.
                    </p>
                </div>
            </div>
        </div>

        {{-- Preview --}}
        <div class="bg-white rounded-2xl shadow-sm border border-surface-200/60 p-6 mb-6">
            <h2 class="text-lg font-bold text-surface-900 mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined">preview</span>
                پیش‌نمایش
            </h2>
            <div class="bg-surface-50 rounded-xl p-4 border border-surface-200">
                <div class="flex items-center gap-2 mb-3">
                    <span class="material-symbols-outlined text-primary-dyn">gavel</span>
                    <span class="font-bold text-surface-900">قرارداد فروشندگی</span>
                </div>
                <div class="text-sm text-surface-700 leading-7 max-h-40 overflow-y-auto whitespace-pre-wrap">
                    {{ Str::limit($contractText, 500) ?: 'متن قراردادی وارد نشده است...' }}
                </div>
                <div class="mt-4 pt-4 border-t border-surface-200 flex items-center gap-3">
                    <div class="flex-1">
                        <label class="block text-xs text-surface-500 mb-1">کد تایید پیامکی</label>
                        <div class="flex gap-2">
                            <input type="text" disabled placeholder="------" class="w-24 px-3 py-2 border border-surface-200 rounded-lg bg-surface-100 text-center" dir="ltr">
                            <span class="text-xs text-surface-400 self-center">۶ رقم</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary-dyn text-white px-6 py-3 rounded-xl font-medium transition-all flex items-center gap-2">
                <span class="material-symbols-outlined">save</span>
                <span>ذخیره تنظیمات</span>
            </button>
        </div>
    </form>
</div>
@endsection
