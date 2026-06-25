@extends('layouts.admin')
@section('title', 'اطلاعات حقوقی شرکت')
@section('content')
<div class="container mx-auto px-2 sm:px-4 py-6 sm:py-8 max-w-[900px]">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-surface-900">اطلاعات حقوقی و مالی شرکت</h1>
        <p class="text-sm text-surface-500 mt-1">این اطلاعات در سربرگ فاکتورها و اسناد مالی نمایش داده می‌شود</p>
    </div>
    <div class="bg-white rounded-2xl border border-surface-200 shadow-sm p-6">
        <form method="POST" action="{{ route('admin.company-settings.update') }}">
            @csrf @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-1">نام حقوقی شرکت <span class="text-rose-500">*</span></label>
                    <input type="text" name="company_legal_name" value="{{ old('company_legal_name', $settings['company_legal_name']) }}" required class="w-full px-3 py-2 border border-surface-200 rounded-xl text-sm focus:border-primary-dyn outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-1">شناسه ملی</label>
                    <input type="text" name="company_national_id" value="{{ old('company_national_id', $settings['company_national_id']) }}" class="w-full px-3 py-2 border border-surface-200 rounded-xl text-sm focus:border-primary-dyn outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-1">شماره ثبت</label>
                    <input type="text" name="company_registration_number" value="{{ old('company_registration_number', $settings['company_registration_number']) }}" class="w-full px-3 py-2 border border-surface-200 rounded-xl text-sm focus:border-primary-dyn outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-1">شماره اقتصادی</label>
                    <input type="text" name="company_economic_code" value="{{ old('company_economic_code', $settings['company_economic_code']) }}" class="w-full px-3 py-2 border border-surface-200 rounded-xl text-sm focus:border-primary-dyn outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-1">کد پستی</label>
                    <input type="text" name="company_postal_code" value="{{ old('company_postal_code', $settings['company_postal_code']) }}" class="w-full px-3 py-2 border border-surface-200 rounded-xl text-sm focus:border-primary-dyn outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-1">شماره تماس</label>
                    <input type="text" name="company_phone" value="{{ old('company_phone', $settings['company_phone']) }}" class="w-full px-3 py-2 border border-surface-200 rounded-xl text-sm focus:border-primary-dyn outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-1">ایمیل</label>
                    <input type="email" name="company_email" value="{{ old('company_email', $settings['company_email']) }}" class="w-full px-3 py-2 border border-surface-200 rounded-xl text-sm focus:border-primary-dyn outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-1">آدرس سایت</label>
                    <input type="url" name="company_website" value="{{ old('company_website', $settings['company_website']) }}" class="w-full px-3 py-2 border border-surface-200 rounded-xl text-sm focus:border-primary-dyn outline-none" dir="ltr">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-surface-700 mb-1">آدرس کامل</label>
                    <textarea name="company_address" rows="2" class="w-full px-3 py-2 border border-surface-200 rounded-xl text-sm focus:border-primary-dyn outline-none">{{ old('company_address', $settings['company_address']) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-1">نام مدیرعامل / نماینده مجاز</label>
                    <input type="text" name="company_ceo_name" value="{{ old('company_ceo_name', $settings['company_ceo_name']) }}" class="w-full px-3 py-2 border border-surface-200 rounded-xl text-sm focus:border-primary-dyn outline-none">
                </div>
            </div>
            <div class="mt-6 flex justify-end">
                <button type="submit" class="px-8 py-2.5 bg-primary-dyn text-white text-sm font-medium rounded-xl hover:opacity-90 transition-opacity">ذخیره اطلاعات</button>
            </div>
        </form>
    </div>
</div>
@endsection
