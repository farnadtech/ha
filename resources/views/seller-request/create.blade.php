@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">
    <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-soft border border-surface-200/60 p-8">
        <div class="text-center mb-8">
            <span class="material-symbols-outlined text-6xl text-primary mb-4">storefront</span>
            <h1 class="text-3xl font-black text-surface-900 mb-2">فروشنده شوید</h1>
            <p class="text-surface-600">با ایجاد فروشگاه خود، محصولات خود را به فروش برسانید</p>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl mb-6">
                {{ session('error') }}
            </div>
        @endif

        @if(isset($showSuspensionWarning) && $showSuspensionWarning)
            <div class="bg-rose-50 border-2 border-rose-200 rounded-2xl p-6 mb-6">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-rose-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-rose-600 text-2xl">warning</span>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-lg font-bold text-rose-900 mb-1">حساب شما تعلیق شده است</h3>
                        <p class="text-rose-700 text-sm">
                            <span class="font-bold">دلیل تعلیق:</span> {{ auth()->user()->seller_rejection_reason ?? 'نقض قوانین پلتفرم' }}
                        </p>
                        <p class="text-rose-700 text-sm mt-2">
                            با ارسال مجدد درخواست، مدیریت مجدداً اطلاعات شما را بررسی خواهد کرد.
                        </p>
                    </div>
                </div>
            </div>
        @endif

        @if(isset($existingData))
            <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 mb-6">
                <div class="flex items-start gap-3">
                    <span class="material-symbols-outlined text-amber-600">edit</span>
                    <div class="text-sm text-amber-800">
                        <p class="font-bold mb-1">اطلاعات قبلی شما بارگذاری شد</p>
                        <p>اطلاعات درخواست قبلی شما بارگذاری شده است. می‌توانید آنها را ویرایش کرده و مجدداً ارسال کنید.</p>
                    </div>
                </div>
            </div>
        @endif

        <form action="{{ route('seller-request.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="bg-primary-dyn-8 border-primary-dyn-15 rounded-xl p-4 mb-6">
                <div class="flex items-start gap-3">
                    <span class="material-symbols-outlined text-primary-dyn">info</span>
                    <div class="text-sm text-surface-700">
                        <p class="font-bold mb-1">نکات مهم:</p>
                        <ul class="list-disc list-inside space-y-1">
                            <li>تمام اطلاعات را با دقت وارد کنید</li>
                            <li>اطلاعات شما توسط مدیریت بررسی خواهد شد</li>
                            <li>پس از تایید، می‌توانید محصولات خود را اضافه کنید</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-surface-700 mb-2">نام فروشگاه <span class="text-rose-500">*</span></label>
                <input type="text" name="store_name" value="{{ old('store_name', $existingData['store_name'] ?? '') }}" 
                       class="w-full border-surface-200 rounded-xl focus-ring-primary bg-surface-50"
                       required>
                @error('store_name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-bold text-surface-700 mb-2">توضیحات فروشگاه <span class="text-rose-500">*</span></label>
                <textarea name="store_description" rows="4" 
                          class="w-full border-surface-200 rounded-xl focus-ring-primary bg-surface-50"
                          required>{{ old('store_description', $existingData['store_description'] ?? '') }}</textarea>
                <p class="text-xs text-surface-500 mt-1">توضیحات کوتاهی درباره فروشگاه و محصولات خود بنویسید</p>
                @error('store_description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-surface-700 mb-2">شماره تماس <span class="text-rose-500">*</span></label>
                    <input type="text" name="phone" value="{{ old('phone', $existingData['phone'] ?? '') }}" 
                           class="w-full border-surface-200 rounded-xl focus-ring-primary bg-surface-50"
                           placeholder="09123456789"
                           required>
                    @error('phone')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-surface-700 mb-2">کد ملی <span class="text-rose-500">*</span></label>
                    <input type="text" name="national_id" value="{{ old('national_id', $existingData['national_id'] ?? '') }}" 
                           class="w-full border-surface-200 rounded-xl focus-ring-primary bg-surface-50"
                           maxlength="10"
                           required>
                    @error('national_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-surface-700 mb-2">آدرس (اختیاری)</label>
                <textarea name="address" rows="2" 
                          class="w-full border-surface-200 rounded-xl focus-ring-primary bg-surface-50">{{ old('address', $existingData['address'] ?? '') }}</textarea>
                @error('address')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="border-t pt-6">
                <h3 class="text-lg font-bold text-surface-900 mb-4">اطلاعات بانکی</h3>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-surface-700 mb-2">نام بانک <span class="text-rose-500">*</span></label>
                        <input type="text" name="bank_name" value="{{ old('bank_name', $existingData['bank_name'] ?? '') }}" 
                               class="w-full border-surface-200 rounded-xl focus-ring-primary bg-surface-50"
                               placeholder="مثال: ملی، ملت، پاسارگاد"
                               required>
                        @error('bank_name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-surface-700 mb-2">شماره حساب / شبا <span class="text-rose-500">*</span></label>
                        <input type="text" name="bank_account" value="{{ old('bank_account', $existingData['bank_account'] ?? '') }}" 
                               class="w-full border-surface-200 rounded-xl focus-ring-primary bg-surface-50"
                               placeholder="IR..."
                               required>
                        <p class="text-xs text-surface-500 mt-1">درآمد شما به این حساب واریز خواهد شد</p>
                        @error('bank_account')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Dynamic Seller Fields --}}
            @if(isset($sellerFields) && $sellerFields->count() > 0)
            <div class="border-t pt-6">
                <h3 class="text-lg font-bold text-surface-900 mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary-dyn">dynamic_form</span>
                    اطلاعات تکمیلی
                </h3>
                <div class="space-y-5">
                    @foreach($sellerFields as $field)
                        <div>
                            <label class="block text-sm font-bold text-surface-700 mb-2">
                                {{ $field->label }}
                                @if($field->is_required) <span class="text-rose-500">*</span> @endif
                            </label>

                            @if($field->field_type === 'text')
                                <input type="text" name="seller_field_{{ $field->field_key }}"
                                       value="{{ old("seller_field_{$field->field_key}") }}"
                                       class="w-full border-surface-200 rounded-xl focus-ring-primary bg-surface-50"
                                       {{ $field->is_required ? 'required' : '' }}>
                            @elseif($field->field_type === 'number')
                                <input type="number" name="seller_field_{{ $field->field_key }}"
                                       value="{{ old("seller_field_{$field->field_key}") }}"
                                       class="w-full border-surface-200 rounded-xl focus-ring-primary bg-surface-50"
                                       {{ $field->is_required ? 'required' : '' }}>
                            @elseif($field->field_type === 'textarea')
                                <textarea name="seller_field_{{ $field->field_key }}" rows="3"
                                          class="w-full border-surface-200 rounded-xl focus-ring-primary bg-surface-50"
                                          {{ $field->is_required ? 'required' : '' }}>{{ old("seller_field_{$field->field_key}") }}</textarea>
                            @elseif($field->field_type === 'file')
                                <input type="file" name="seller_field_{{ $field->field_key }}"
                                       class="w-full border-surface-200 rounded-xl focus-ring-primary bg-surface-50 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-primary-dyn-10 file:text-primary-dyn hover:file:bg-primary-dyn-20"
                                       {{ $field->is_required ? 'required' : '' }}>
                            @elseif($field->field_type === 'image')
                                <input type="file" name="seller_field_{{ $field->field_key }}" accept="image/*"
                                       class="w-full border-surface-200 rounded-xl focus-ring-primary bg-surface-50 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-primary-dyn-10 file:text-primary-dyn hover:file:bg-primary-dyn-20"
                                       {{ $field->is_required ? 'required' : '' }}>
                            @elseif($field->field_type === 'date')
                                <input type="tel" name="seller_field_{{ $field->field_key }}"
                                       value="{{ old("seller_field_{$field->field_key}") }}"
                                       class="w-full border-surface-200 rounded-xl focus-ring-primary bg-surface-50 jalali-date-input"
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
                            @endif

                            @if($field->description)
                                <p class="text-xs text-surface-500 mt-1">{{ $field->description }}</p>
                            @endif

                            @error("seller_field_{$field->field_key}")
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="flex items-center gap-4 pt-6">
                @if(isset($contractEnabled) && $contractEnabled)
                    <button type="button" id="submitWithContractBtn"
                            class="flex-1 btn-primary-dyn font-bold py-3 px-6 rounded-xl transition-colors">
                        ارسال درخواست
                    </button>
                @else
                    <button type="submit" 
                            class="flex-1 btn-primary-dyn font-bold py-3 px-6 rounded-xl transition-colors">
                        ارسال درخواست
                    </button>
                @endif
                <a href="{{ route('dashboard') }}" 
                   class="flex-1 bg-surface-100 hover:bg-surface-200 text-surface-700 font-bold py-3 px-6 rounded-xl text-center transition-colors">
                    انصراف
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Contract Modal --}}
@if(isset($contractEnabled) && $contractEnabled && isset($contractText))
<div id="contractModal" class="fixed inset-0 z-[99999] hidden items-center justify-center bg-black/50 backdrop-blur-sm" style="z-index: 99999;">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl mx-4 max-h-[90vh] flex flex-col">
        <div class="p-6 border-b border-surface-200 flex items-center justify-between flex-shrink-0">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-3xl text-primary-dyn">gavel</span>
                <h2 class="text-xl font-bold text-surface-900">قرارداد فروشندگی</h2>
            </div>
            <button id="closeContractModal" class="p-2 text-surface-400 hover:text-surface-600 hover:bg-surface-100 rounded-xl transition-colors">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <div class="p-6 overflow-y-auto flex-1">
            <div class="text-sm text-surface-700 leading-8 whitespace-pre-wrap bg-surface-50 rounded-xl p-5 border border-surface-200">
                {!! nl2br(e($contractText)) !!}
            </div>

            <div class="mt-6 bg-blue-50 border border-blue-200 rounded-xl p-4">
                <div class="flex items-start gap-3">
                    <span class="material-symbols-outlined text-blue-600 mt-0.5">sms</span>
                    <div class="text-sm text-blue-800">
                        <p class="font-bold mb-1">تایید با کد پیامکی</p>
                        <p>برای تایید قرارداد، یک کد ۶ رقمی به شماره تلفن شما ارسال خواهد شد.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-6 border-t border-surface-200 flex items-center gap-3 flex-shrink-0">
            <button type="button" id="acceptContractBtn"
                    class="flex-1 btn-primary-dyn font-bold py-3 px-6 rounded-xl transition-colors flex items-center justify-center gap-2">
                <span class="material-symbols-outlined">check_circle</span>
                <span>مطالعه کردم و می‌پذیرم</span>
            </button>
            <button type="button" id="cancelContractBtn"
                    class="px-6 py-3 bg-surface-100 hover:bg-surface-200 text-surface-700 font-bold rounded-xl transition-colors">
                انصراف
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const modal = document.getElementById('contractModal');
    const submitBtn = document.getElementById('submitWithContractBtn');
    const closeBtn = document.getElementById('closeContractModal');
    const cancelBtn = document.getElementById('cancelContractBtn');
    const acceptBtn = document.getElementById('acceptContractBtn');
    const form = document.querySelector('form[action="{{ route('seller-request.store') }}"]');

    submitBtn.addEventListener('click', () => {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    });

    function closeModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    closeBtn.addEventListener('click', closeModal);
    cancelBtn.addEventListener('click', closeModal);
    modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });

    acceptBtn.addEventListener('click', () => {
        acceptBtn.disabled = true;
        acceptBtn.innerHTML = '<span class="material-symbols-outlined animate-spin">hourglass_empty</span><span>در حال ارسال...</span>';
        form.submit();
    });
</script>
@endpush
@endif

@push('scripts')
<script>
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
@endpush
@endsection
