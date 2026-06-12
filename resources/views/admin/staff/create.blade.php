@extends('layouts.admin')

@section('title', 'افزودن کارمند جدید')

@section('content')
<div class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
    <!-- Header -->
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('admin.staff.index') }}" class="text-gray-600 hover:text-gray-900">
            <span class="material-symbols-outlined text-2xl">arrow_back</span>
        </a>
        <div>
            <h2 class="text-2xl font-black text-gray-900">افزودن کارمند جدید</h2>
            <p class="text-sm text-gray-500 mt-1">ایجاد حساب کارمند با دسترسی‌های دلخواه به پنل ادمین</p>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <form method="POST" action="{{ route('admin.staff.store') }}">
            @csrf

            <div class="space-y-8">
                <!-- Basic Info -->
                <div>
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined text-[22px]">person</span>
                        اطلاعات پایه
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Name -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                نام و نام خانوادگی <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   name="name" 
                                   value="{{ old('name') }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary"
                                   placeholder="مثال: علی احمدی"
                                   required>
                            @error('name')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                ایمیل <span class="text-red-500">*</span>
                            </label>
                            <input type="email" 
                                   name="email" 
                                   value="{{ old('email') }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary"
                                   placeholder="example@email.com"
                                   required>
                            @error('email')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Phone -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                شماره تماس
                            </label>
                            <input type="text" 
                                   name="phone" 
                                   value="{{ old('phone') }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary"
                                   placeholder="09123456789">
                            @error('phone')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Password -->
                <div>
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined text-[22px]">lock</span>
                        رمز عبور
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                رمز عبور <span class="text-red-500">*</span>
                            </label>
                            <input type="password" 
                                   name="password" 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary"
                                   placeholder="حداقل ۸ کاراکتر"
                                   required>
                            @error('password')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                تکرار رمز عبور <span class="text-red-500">*</span>
                            </label>
                            <input type="password" 
                                   name="password_confirmation" 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary"
                                   placeholder="تکرار رمز عبور"
                                   required>
                        </div>
                    </div>
                </div>

                <!-- Permissions -->
                <div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2 flex items-center gap-2">
                        <span class="material-symbols-outlined text-[22px]">admin_panel_settings</span>
                        دسترسی‌ها
                    </h3>
                    <p class="text-sm text-gray-500 mb-4">دسترسی‌هایی که می‌خواهید به این کارمند بدهید را انتخاب کنید.</p>

                    <div class="space-y-6">
                        @foreach($permissionGroups as $groupName => $permissions)
                        <div class="border border-gray-200 rounded-xl p-4">
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="text-sm font-bold text-gray-800">{{ $groupName }}</h4>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" 
                                           class="w-4 h-4 text-primary rounded focus:ring-primary group-toggle"
                                           data-group="{{ $loop->index }}">
                                    <span class="text-xs text-gray-500">انتخاب همه</span>
                                </label>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3" data-group-items="{{ $loop->index }}">
                                @foreach($permissions as $key => $label)
                                <label class="flex items-center gap-2 cursor-pointer p-2 rounded-lg hover:bg-gray-50 transition-colors">
                                    <input type="checkbox" 
                                           name="permissions[]" 
                                           value="{{ $key }}"
                                           {{ in_array($key, old('permissions', [])) ? 'checked' : '' }}
                                           class="w-4 h-4 text-primary rounded focus:ring-primary perm-checkbox">
                                    <span class="text-sm text-gray-700">{{ $label }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex gap-3 mt-8 pt-6 border-t border-gray-200">
                <button type="submit" class="px-6 py-2 bg-primary text-white rounded-lg hover:bg-primary/90 font-medium">
                    ایجاد کارمند
                </button>
                <a href="{{ route('admin.staff.index') }}" class="px-6 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 font-medium">
                    انصراف
                </a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.querySelectorAll('.group-toggle').forEach(function(toggle) {
    toggle.addEventListener('change', function() {
        var groupIdx = this.dataset.group;
        var checkboxes = document.querySelectorAll('[data-group-items="' + groupIdx + '"] .perm-checkbox');
        checkboxes.forEach(function(cb) {
            cb.checked = toggle.checked;
        });
    });
});
</script>
@endpush
@endsection
