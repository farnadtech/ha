<x-dashboard-layout>
    <x-slot name="title">احراز هویت مرحله دوم</x-slot>
    <x-slot name="pageTitle">احراز هویت مرحله دوم</x-slot>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200/60 text-emerald-700 px-6 py-4 rounded-2xl mb-6 flex items-center gap-3 shadow-sm">
            <span class="material-symbols-outlined">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-rose-50 border border-rose-200/60 text-rose-700 px-6 py-4 rounded-2xl mb-6 flex items-center gap-3 shadow-sm">
            <span class="material-symbols-outlined">error</span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="bg-rose-50 border border-rose-200/60 text-rose-700 px-6 py-4 rounded-2xl mb-6 shadow-sm">
            <div class="flex items-center gap-3 mb-2">
                <span class="material-symbols-outlined">error</span>
                <span class="font-bold">خطاهای اعتبارسنجی:</span>
            </div>
            <ul class="list-disc list-inside mr-8">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Approved Status --}}
    @if($mode === 'approved')
        <div class="bg-emerald-50 border border-emerald-200/60 rounded-3xl p-8 text-center">
            <div class="w-20 h-20 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <span class="material-symbols-outlined text-emerald-600 text-4xl">verified</span>
            </div>
            <h2 class="text-2xl font-bold text-emerald-800 mb-2">احراز هویت تایید شده</h2>
            <p class="text-emerald-700 mb-4">حساب شما با موفقیت احراز هویت شده است. اکنون می‌توانید درخواست برداشت از کیف پول را ثبت کنید.</p>
            <div class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-100 text-emerald-800 rounded-full text-sm font-medium">
                <span class="material-symbols-outlined text-sm">event</span>
                <span>تاریخ تایید: @persian(\Morilog\Jalali\Jalalian::fromCarbon($latestKyc->reviewed_at)->format('Y/m/d'))</span>
            </div>
            <div class="mt-6">
                <a href="{{ route('wallet.show') }}" class="inline-flex items-center gap-2 btn-primary-dyn text-white px-6 py-3 rounded-xl font-medium">
                    <span class="material-symbols-outlined">account_balance_wallet</span>
                    <span>بازگشت به کیف پول</span>
                </a>
            </div>
        </div>
    @endif

    {{-- Pending Status --}}
    @if($mode === 'pending')
        <div class="bg-amber-50 border border-amber-200/60 rounded-3xl p-8 text-center">
            <div class="w-20 h-20 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <span class="material-symbols-outlined text-amber-600 text-4xl">hourglass_top</span>
            </div>
            <h2 class="text-2xl font-bold text-amber-800 mb-2">درخواست در حال بررسی</h2>
            <p class="text-amber-700 mb-4">درخواست احراز هویت شما ارسال شده و در حال بررسی توسط ادمین است. لطفا صبر کنید.</p>
            <div class="inline-flex items-center gap-2 px-4 py-2 bg-amber-100 text-amber-800 rounded-full text-sm font-medium">
                <span class="material-symbols-outlined text-sm">event</span>
                <span>تاریخ ارسال: @persian(\Morilog\Jalali\Jalalian::fromCarbon($latestKyc->created_at)->format('Y/m/d H:i'))</span>
            </div>
            <div class="mt-6">
                <a href="{{ route('wallet.show') }}" class="inline-flex items-center gap-2 px-6 py-3 border border-surface-200 text-surface-700 rounded-xl hover:bg-surface-50 transition-all font-medium">
                    <span class="material-symbols-outlined">arrow_forward</span>
                    <span>بازگشت به کیف پول</span>
                </a>
            </div>
        </div>
    @endif

    {{-- Form Mode (no request or rejected) --}}
    @if($mode === 'form')
        @if($latestKyc && $latestKyc->status === 'rejected')
            <div class="bg-rose-50 border border-rose-200/60 rounded-3xl p-6 mb-6">
                <div class="flex items-start gap-3">
                    <div class="w-12 h-12 bg-rose-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-rose-600 text-2xl">cancel</span>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-rose-800 mb-1">درخواست قبلی رد شده است</h3>
                        @if($latestKyc->reject_reason)
                            <p class="text-rose-700 mb-2">دلیل: {{ $latestKyc->reject_reason }}</p>
                        @endif
                        <p class="text-sm text-rose-600">لطفا اطلاعات را اصلاح کرده و مجددا ارسال کنید.</p>
                    </div>
                </div>
            </div>
        @endif

        @if($fields->isEmpty())
            <div class="bg-amber-50 border border-amber-200/60 rounded-3xl p-8 text-center">
                <span class="material-symbols-outlined text-4xl text-amber-500 mb-2 block">info</span>
                <p class="text-amber-800">هیچ فیلد احراز هویتی توسط ادمین تعریف نشده است. لطفا بعدا مراجعه کنید.</p>
            </div>
        @else
            <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-soft border border-surface-200/60 p-6 mb-6">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center">
                        <span class="material-symbols-outlined text-blue-600 text-2xl">verified_user</span>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-surface-800">فرم احراز هویت مرحله دوم</h2>
                        <p class="text-sm text-surface-500">لطفا اطلاعات زیر را با دقت وارد و ارسال کنید.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('kyc.store') }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    @foreach($fields as $field)
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-2">
                                {{ $field->label }}
                                @if($field->is_required)
                                    <span class="text-rose-500">*</span>
                                @endif
                            </label>

                            @if($field->field_type === 'text')
                                <input type="text" name="{{ $field->field_key }}" value="{{ old($field->field_key) }}"
                                       class="w-full px-4 py-3 border border-surface-200 rounded-xl bg-surface-50 focus-ring-primary transition-all"
                                       placeholder="{{ $field->description ?? '' }}"
                                       {{ $field->is_required ? 'required' : '' }}>

                            @elseif($field->field_type === 'number')
                                <input type="number" name="{{ $field->field_key }}" value="{{ old($field->field_key) }}"
                                       class="w-full px-4 py-3 border border-surface-200 rounded-xl bg-surface-50 focus-ring-primary transition-all"
                                       placeholder="{{ $field->description ?? '' }}"
                                       {{ $field->is_required ? 'required' : '' }}>

                            @elseif($field->field_type === 'textarea')
                                <textarea name="{{ $field->field_key }}" rows="3"
                                          class="w-full px-4 py-3 border border-surface-200 rounded-xl bg-surface-50 focus-ring-primary transition-all"
                                          placeholder="{{ $field->description ?? '' }}"
                                          {{ $field->is_required ? 'required' : '' }}>{{ old($field->field_key) }}</textarea>

                            @elseif($field->field_type === 'date')
                                <input type="tel" name="{{ $field->field_key }}" value="{{ old($field->field_key) }}"
                                       class="w-full px-4 py-3 border border-surface-200 rounded-xl bg-surface-50 focus-ring-primary transition-all jalali-date-input"
                                       data-field-key="{{ $field->field_key }}"
                                       placeholder="{{ $field->description ?? 'مثال: ۱۳۷۹/۰۳/۲۴' }}"
                                       maxlength="10"
                                       inputmode="numeric"
                                       pattern="[0-9/]*"
                                       dir="rtl"
                                       style="text-align: right;"
                                       {{ $field->is_required ? 'required' : '' }}
                                       autocomplete="off"
                                       oninput="formatJalaliDate(this)"
                                       onkeydown="preventNonNumeric(event)">

                            @elseif($field->field_type === 'image')
                                <div class="space-y-2">
                                    <input type="file" name="{{ $field->field_key }}" accept="image/*"
                                           class="w-full px-4 py-3 border border-surface-200 rounded-xl bg-surface-50 focus-ring-primary transition-all file:ml-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                                           {{ $field->is_required ? 'required' : '' }}
                                           onchange="previewImage(this, '{{ $field->field_key }}_preview')">
                                    <img id="{{ $field->field_key }}_preview" src="#" alt="" class="hidden max-w-xs rounded-xl border border-surface-200">
                                </div>

                            @elseif($field->field_type === 'file')
                                <input type="file" name="{{ $field->field_key }}"
                                       class="w-full px-4 py-3 border border-surface-200 rounded-xl bg-surface-50 focus-ring-primary transition-all file:ml-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                                       {{ $field->is_required ? 'required' : '' }}>
                            @endif

                            @if($field->description && $field->field_type !== 'text')
                                <p class="text-xs text-surface-400 mt-1">{{ $field->description }}</p>
                            @endif

                            @error($field->field_key)
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    @endforeach

                    <div class="pt-4 border-t border-surface-100">
                        <button type="submit" class="w-full btn-primary-dyn text-white px-6 py-3 rounded-xl font-medium transition-all flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined">send</span>
                            <span>ارسال درخواست احراز هویت</span>
                        </button>
                    </div>
                </form>
            </div>
        @endif
    @endif

<x-slot name="scripts">
<script>
    function previewImage(input, previewId) {
        const preview = document.getElementById(previewId);
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Auto-format Jalali date input as user types (YYYY/MM/DD)
    function formatJalaliDate(input) {
        // Get only digits
        let value = input.value.replace(/[^\d]/g, '');
        
        // Limit to 8 digits (YYYYMMDD)
        if (value.length > 8) {
            value = value.substring(0, 8);
        }
        
        // Auto-insert slashes
        let formatted = '';
        if (value.length > 0) {
            formatted = value.substring(0, Math.min(4, value.length));
        }
        if (value.length > 4) {
            formatted += '/' + value.substring(4, Math.min(6, value.length));
        }
        if (value.length > 6) {
            formatted += '/' + value.substring(6, 8);
        }
        
        input.value = formatted;
    }

    // Prevent non-numeric keys from being entered (allow control keys like Backspace, Delete, arrows)
    function preventNonNumeric(event) {
        // Allow: backspace, delete, tab, escape, enter, arrows
        if ([46, 8, 9, 27, 13, 37, 38, 39, 40].indexOf(event.keyCode) !== -1 ||
            // Allow: Ctrl+A, Ctrl+C, Ctrl+V, Ctrl+X
            (event.keyCode === 65 && event.ctrlKey === true) ||
            (event.keyCode === 67 && event.ctrlKey === true) ||
            (event.keyCode === 86 && event.ctrlKey === true) ||
            (event.keyCode === 88 && event.ctrlKey === true)) {
            return;
        }
        // Ensure that it is a number and stop the keypress
        if ((event.shiftKey || (event.keyCode < 48 || event.keyCode > 57)) && (event.keyCode < 96 || event.keyCode > 105)) {
            event.preventDefault();
        }
    }
</script>
</x-slot>

</x-dashboard-layout>
