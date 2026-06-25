@extends('layouts.app')
@section('title', 'ویرایش پروفایل')

@php
    $primaryColor = \App\Models\SiteSetting::get('color_primary', '#6366f1');
    $primaryHover = \App\Models\SiteSetting::get('color_primary_hover', '#4f46e5');
@endphp

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <style>
    :root {
        --color-primary: {{ $primaryColor }};
        --color-primary-hover: {{ $primaryHover }};
        --color-primary-rgb: {{ hexdec(substr($primaryColor, 1, 2)) }}, {{ hexdec(substr($primaryColor, 3, 2)) }}, {{ hexdec(substr($primaryColor, 5, 2)) }};
    }
    .btn-primary-dyn { background: linear-gradient(135deg, var(--color-primary), var(--color-primary-hover)); color: #fff; transition: all 0.2s; }
    .btn-primary-dyn:hover { box-shadow: 0 4px 15px rgba(var(--color-primary-rgb), 0.35); transform: translateY(-1px); }
    .focus-ring-primary:focus { outline: none; box-shadow: 0 0 0 3px rgba(var(--color-primary-rgb), 0.2); border-color: var(--color-primary); }
    .link-primary-dyn { color: var(--color-primary); } .link-primary-dyn:hover { color: var(--color-primary-hover); }
    .bg-primary-dyn-8 { background-color: rgba(var(--color-primary-rgb), 0.08); }
    </style>

    <h1 class="text-2xl font-bold text-surface-800 mb-8 flex items-center gap-2">
        <span class="material-symbols-outlined link-primary-dyn">person</span>
        ویرایش پروفایل
    </h1>

    @if(session('success'))
    <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200/60 text-emerald-700 rounded-2xl text-sm shadow-sm">
        {{ session('success') }}
    </div>
    @endif

    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
        @csrf @method('PUT')

        {{-- Avatar --}}
        <div class="bg-white/80 backdrop-blur-sm border border-surface-200/60 rounded-3xl shadow-soft p-6 mb-6">
            <h3 class="font-bold text-surface-800 mb-4">تصویر پروفایل</h3>
            <div class="flex items-center gap-6">
                <div class="relative">
                    @if($user->avatar)
                        <img src="{{ url('storage/'.$user->avatar) }}" id="avatar-preview"
                             class="w-24 h-24 rounded-2xl object-cover border-2 border-surface-200 shadow-sm">
                    @else
                        <div id="avatar-preview" class="w-24 h-24 rounded-2xl bg-primary-dyn-8 flex items-center justify-center border-2 border-surface-200">
                            <span class="material-symbols-outlined text-4xl link-primary-dyn">person</span>
                        </div>
                    @endif
                </div>
                <div class="flex-1">
                    <label class="inline-flex items-center gap-2 px-4 py-2 bg-surface-50 hover:bg-surface-100 rounded-xl cursor-pointer text-sm font-medium text-surface-700 transition-colors border border-surface-200">
                        <span class="material-symbols-outlined text-base">upload</span>
                        انتخاب تصویر
                        <input type="file" name="avatar" accept="image/*" class="hidden" onchange="previewAvatar(this)">
                    </label>
                    <p class="text-xs text-surface-400 mt-2">فرمت: JPG, PNG - حداکثر 2MB</p>
                    @error('avatar')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Basic Info --}}
        <div class="bg-white/80 backdrop-blur-sm border border-surface-200/60 rounded-3xl shadow-soft p-6 mb-6 space-y-5">
            <h3 class="font-bold text-surface-800 mb-4">اطلاعات پایه</h3>

            <div>
                <label class="block text-sm font-semibold text-surface-700 mb-2">نام و نام خانوادگی</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                       class="w-full px-3 py-2 border border-surface-200 rounded-xl bg-surface-50 text-sm focus-ring-primary transition-all" required>
                @error('name')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-surface-700 mb-2">ایمیل</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                       class="w-full px-3 py-2 border border-surface-200 rounded-xl bg-surface-50 text-sm focus-ring-primary transition-all" required>
                @error('email')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-surface-700 mb-2">شماره موبایل</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                       class="w-full px-3 py-2 border border-surface-200 rounded-xl bg-surface-50 text-sm focus-ring-primary transition-all" dir="ltr">
                @error('phone')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-surface-700 mb-2">بیوگرافی (اختیاری)</label>
                <textarea name="bio" rows="3"
                          class="w-full px-3 py-2 border border-surface-200 rounded-xl bg-surface-50 text-sm focus-ring-primary transition-all"
                          placeholder="چند خط درباره خودتان...">{{ old('bio', $user->bio) }}</textarea>
                @error('bio')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Change Password --}}
        <div class="bg-white/80 backdrop-blur-sm border border-surface-200/60 rounded-3xl shadow-soft p-6 mb-6 space-y-5">
            <h3 class="font-bold text-surface-800 mb-4">تغییر رمز عبور</h3>
            <p class="text-xs text-surface-400 mb-4">اگر نمی‌خواهید رمز عبور را تغییر دهید، این بخش را خالی بگذارید</p>

            <div>
                <label class="block text-sm font-semibold text-surface-700 mb-2">رمز عبور جدید</label>
                <input type="password" name="password"
                       class="w-full px-3 py-2 border border-surface-200 rounded-xl bg-surface-50 text-sm focus-ring-primary transition-all">
                @error('password')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-surface-700 mb-2">تکرار رمز عبور</label>
                <input type="password" name="password_confirmation"
                       class="w-full px-3 py-2 border border-surface-200 rounded-xl bg-surface-50 text-sm focus-ring-primary transition-all">
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit"
                    class="inline-flex items-center gap-2 btn-primary-dyn px-6 py-2.5 rounded-xl text-sm font-medium">
                <span class="material-symbols-outlined text-base">save</span>
                ذخیره تغییرات
            </button>
            <a href="{{ route('dashboard') }}"
               class="inline-flex items-center gap-2 border border-surface-200 text-surface-600 px-6 py-2.5 rounded-xl text-sm font-medium hover:bg-surface-50 transition-colors">
                انصراف
            </a>
        </div>
    </form>
</div>

<script>
function previewAvatar(input) {
    const preview = document.getElementById('avatar-preview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            if (preview.tagName === 'IMG') {
                preview.src = e.target.result;
            } else {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'w-24 h-24 rounded-2xl object-cover border-2 border-surface-200 shadow-sm';
                img.id = 'avatar-preview';
                preview.replaceWith(img);
            }
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
