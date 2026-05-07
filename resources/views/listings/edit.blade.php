@extends('layouts.seller')

@section('title', 'ویرایش حراجی')
@section('page-title', 'ویرایش حراجی')
@section('page-subtitle')ویرایش اطلاعات حراجی {{ $listing->title }}@endsection

@push('styles')
<link href="{{ url('css/persian-datepicker-package.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="max-w-4xl mx-auto">
    {{-- نمایش خطاهای validation --}}
    @if ($errors->any())
        <div class="bg-red-50 border-r-4 border-red-500 rounded-2xl p-6 mb-6">
            <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-red-500 text-2xl">error</span>
                <div class="flex-1">
                    <h3 class="text-sm font-bold text-red-800 mb-2">لطفاً خطاهای زیر را برطرف کنید:</h3>
                    <ul class="list-disc list-inside text-sm text-red-700 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    @php
        $hasActiveBids = $listing->hasActiveBids();
        $hasPendingChanges = $listing->hasPendingChanges();
        $forceDuration = \App\Models\SiteSetting::get('force_auction_duration', false);
        $durationDays = \App\Models\SiteSetting::get('auction_duration_days', 7);
    @endphp

    @if($hasActiveBids)
        <div class="bg-yellow-50 border-r-4 border-yellow-500 rounded-2xl p-6 mb-6">
            <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-yellow-600 text-2xl">warning</span>
                <div class="flex-1">
                    <h3 class="text-sm font-bold text-yellow-800 mb-2">محدودیت ویرایش</h3>
                    <p class="text-sm text-yellow-700">این آگهی دارای پیشنهاد فعال است. فقط توضیحات و روش‌های ارسال قابل ویرایش هستند.</p>
                </div>
            </div>
        </div>
    @endif

    @if($hasPendingChanges)
        <div class="bg-orange-50 border-r-4 border-orange-500 rounded-2xl p-6 mb-6">
            <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-orange-600 text-2xl">pending_actions</span>
                <div class="flex-1">
                    <h3 class="text-sm font-bold text-orange-800 mb-2">ویرایش غیرفعال — تغییرات در انتظار تایید</h3>
                    <p class="text-sm text-orange-700">این آگهی دارای تغییرات در انتظار تایید ادمین است. تا زمانی که ادمین تغییرات قبلی را تایید یا رد نکند، امکان ثبت تغییر جدید وجود ندارد.</p>
                </div>
            </div>
        </div>
    @endif

    <form action="{{ route('listings.update', $listing) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Basic Info Section -->
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 space-y-6">
            <div class="flex items-center gap-3 pb-4 border-b border-gray-100">
                <span class="material-symbols-outlined text-primary text-2xl">info</span>
                <h3 class="text-lg font-bold text-gray-900">اطلاعات پایه</h3>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">عنوان حراجی <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $listing->title) }}" required
                       {{ $hasActiveBids ? 'disabled' : '' }}
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors {{ $hasActiveBids ? 'bg-gray-100 cursor-not-allowed' : '' }}"
                       placeholder="مثال: گوشی آیفون ۱۳ پرو مکس">
                @if($hasActiveBids)<input type="hidden" name="title" value="{{ $listing->title }}">@endif
                @error('title')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">توضیحات کامل <span class="text-red-500">*</span></label>
                <textarea name="description" rows="6" required
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors"
                          placeholder="توضیحات کامل محصول...">{{ old('description', $listing->description) }}</textarea>
                @error('description')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">دسته‌بندی <span class="text-red-500">*</span></label>
                @if($hasActiveBids)
                    <input type="text" value="{{ $listing->category ? $listing->category->name : 'بدون دسته' }}" disabled
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-100 cursor-not-allowed">
                    <input type="hidden" name="category_id" value="{{ $listing->category_id }}">
                @else
                    <x-category-selector :selected="$listing->category_id" />
                @endif
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">وضعیت کالا <span class="text-red-500">*</span></label>
                <select name="condition" required {{ $hasActiveBids ? 'disabled' : '' }}
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors {{ $hasActiveBids ? 'bg-gray-100 cursor-not-allowed' : '' }}">
                    <option value="new" {{ old('condition', $listing->condition) === 'new' ? 'selected' : '' }}>نو</option>
                    <option value="like_new" {{ old('condition', $listing->condition) === 'like_new' ? 'selected' : '' }}>در حد نو</option>
                    <option value="used" {{ old('condition', $listing->condition) === 'used' ? 'selected' : '' }}>دست دوم</option>
                </select>
                @if($hasActiveBids)<input type="hidden" name="condition" value="{{ $listing->condition }}">@endif
                @error('condition')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <!-- Attributes Section -->
        @if(!$hasActiveBids)
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
            <div class="flex items-center gap-3 pb-4 border-b border-gray-100 mb-6">
                <span class="material-symbols-outlined text-primary text-2xl">tune</span>
                <h3 class="text-lg font-bold text-gray-900">مشخصات فنی</h3>
            </div>
            <x-listing-attributes :listing="$listing" />
        </div>
        @endif

        <!-- Auction Settings Section -->
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 space-y-6">
            <div class="flex items-center gap-3 pb-4 border-b border-gray-100">
                <span class="material-symbols-outlined text-primary text-2xl">gavel</span>
                <h3 class="text-lg font-bold text-gray-900">تنظیمات مزایده</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @if(!$hasActiveBids)
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">قیمت شروع (تومان) <span class="text-red-500">*</span></label>
                    <input type="number" name="starting_price" value="{{ old('starting_price', $listing->starting_price) }}" required min="0"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors">
                    @error('starting_price')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                @else
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">قیمت شروع (تومان)</label>
                    <input type="text" value="{{ \App\Services\PersianNumberService::convertToPersian(number_format($listing->starting_price)) }}" disabled
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-100 cursor-not-allowed">
                    <input type="hidden" name="starting_price" value="{{ $listing->starting_price }}">
                </div>
                @endif

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        قیمت خرید فوری (تومان)
                        @if($hasActiveBids)<span class="text-xs text-blue-600">(قابل ویرایش)</span>@endif
                    </label>
                    <input type="number" name="buy_now_price" value="{{ old('buy_now_price', $listing->buy_now_price) }}" min="0"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors">
                    @if($hasActiveBids)
                        <p class="text-xs text-gray-600 mt-1">باید بالاتر از بالاترین پیشنهاد ({{ \App\Services\PersianNumberService::convertToPersian(number_format($listing->current_price)) }} تومان) باشد</p>
                    @endif
                    @error('buy_now_price')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                @if(!$hasActiveBids)
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">زمان شروع <span class="text-red-500">*</span></label>
                    <input type="text" name="starts_at" id="starts_at"
                           value="{{ old('starts_at', $listing->starts_at ? \App\Services\JalaliDateService::toJalali($listing->starts_at, 'Y/m/d H:i') : '') }}"
                           required
                           class="persian-datepicker-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors"
                           placeholder="انتخاب تاریخ و زمان" autocomplete="off" onchange="calculateEndDate()">
                    @error('starts_at')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <div id="ends_at_container" class="{{ $forceDuration ? 'hidden' : '' }}">
                    <label class="block text-sm font-medium text-gray-700 mb-2">زمان پایان <span class="text-red-500">*</span></label>
                    <input type="text" name="ends_at" id="ends_at"
                           value="{{ old('ends_at', $listing->ends_at ? \App\Services\JalaliDateService::toJalali($listing->ends_at, 'Y/m/d H:i') : '') }}"
                           {{ $forceDuration ? '' : 'required' }}
                           class="persian-datepicker-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors"
                           placeholder="انتخاب تاریخ و زمان" autocomplete="off">
                    @error('ends_at')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                @else
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">زمان شروع</label>
                    <input type="text" value="{{ \App\Services\JalaliDateService::toJalali($listing->starts_at, 'Y/m/d H:i') }}" disabled
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-100 cursor-not-allowed">
                    <input type="hidden" name="starts_at" value="{{ \App\Services\JalaliDateService::toJalali($listing->starts_at, 'Y/m/d H:i') }}">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">زمان پایان</label>
                    <input type="text" value="{{ \App\Services\JalaliDateService::toJalali($listing->ends_at, 'Y/m/d H:i') }}" disabled
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-100 cursor-not-allowed">
                    <input type="hidden" name="ends_at" value="{{ \App\Services\JalaliDateService::toJalali($listing->ends_at, 'Y/m/d H:i') }}">
                </div>
                @endif
            </div>

            @if(!$hasActiveBids && $forceDuration)
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="flex items-start gap-3">
                    <span class="material-symbols-outlined text-blue-600 mt-0.5">info</span>
                    <div>
                        <p class="text-sm font-medium text-blue-900">محاسبه خودکار زمان پایان</p>
                        <p class="text-sm text-blue-700 mt-1">زمان پایان حراجی به صورت خودکار {{ \App\Services\PersianNumberService::convertToPersian($durationDays) }} روز بعد از زمان شروع محاسبه می‌شود.</p>
                    </div>
                </div>
            </div>
            <input type="hidden" name="ends_at" id="ends_at_hidden" value="{{ old('ends_at', $listing->ends_at ? \App\Services\JalaliDateService::toJalali($listing->ends_at, 'Y/m/d H:i') : '') }}">
            @endif

            <div>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="auto_extend" value="1" {{ old('auto_extend', $listing->auto_extend) ? 'checked' : '' }}
                           class="w-4 h-4 text-primary border-gray-300 rounded focus:ring-primary">
                    <span class="text-sm text-gray-700">تمدید خودکار در صورت پیشنهاد در دقایق پایانی</span>
                </label>
            </div>
        </div>

        <!-- Shipping Methods Section -->
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
            <div class="flex items-center gap-3 pb-4 border-b border-gray-100 mb-6">
                <span class="material-symbols-outlined text-primary text-2xl">local_shipping</span>
                <h3 class="text-lg font-bold text-gray-900">روش‌های ارسال <span class="text-red-500">*</span></h3>
            </div>
            @php $shippingMethods = \App\Models\ShippingMethod::where('is_active', true)->get(); @endphp
            @if($shippingMethods->count() > 0)
            <div class="space-y-3" id="shippingMethodsContainer">
                @foreach($shippingMethods as $method)
                @php
                    $isSelected = $listing->shippingMethods->contains($method->id);
                    $customCost = $isSelected ? $listing->shippingMethods->find($method->id)->pivot->custom_cost_adjustment : '';
                @endphp
                <div class="border rounded-lg p-4 hover:bg-gray-50 transition-colors" data-method-id="{{ $method->id }}">
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input type="checkbox" name="shipping_methods[]" value="{{ $method->id }}"
                               {{ $isSelected ? 'checked' : '' }}
                               class="w-4 h-4 text-primary rounded focus:ring-primary mt-1 shipping-method-checkbox"
                               onchange="togglePriceInput(this, {{ $method->id }})">
                        <div class="flex-1">
                            <div class="flex items-center justify-between mb-2">
                                <div>
                                    <span class="font-medium text-gray-900">{{ $method->name }}</span>
                                    @if($method->estimated_days)
                                        <span class="text-xs text-gray-500 mr-2">({{ \App\Services\PersianNumberService::convertToPersian($method->estimated_days) }} روز)</span>
                                    @endif
                                </div>
                                <span class="text-sm text-gray-600">قیمت پایه: {{ \App\Services\PersianNumberService::convertToPersian(number_format($method->base_cost)) }} تومان</span>
                            </div>
                            <div class="price-adjustment-container {{ $isSelected ? '' : 'hidden' }}" id="price-container-{{ $method->id }}">
                                <label class="block text-xs text-gray-600 mb-1">مبلغ اضافه بر قیمت پایه (تومان)</label>
                                <input type="number" name="shipping_costs[{{ $method->id }}]" id="price-input-{{ $method->id }}"
                                       value="{{ $customCost ?: '' }}" min="0" step="1000" {{ $isSelected ? '' : 'disabled' }}
                                       class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                                       placeholder="مثال: 10000">
                                <p class="text-xs text-blue-600 mt-1">این مبلغ به قیمت پایه ({{ \App\Services\PersianNumberService::convertToPersian(number_format($method->base_cost)) }} تومان) اضافه می‌شود.</p>
                            </div>
                        </div>
                    </label>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-sm text-gray-500">هیچ روش ارسالی تعریف نشده است.</p>
            @endif
            @error('shipping_methods')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <!-- Images Section -->
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
            <div class="flex items-center gap-3 pb-4 border-b border-gray-100 mb-6">
                <span class="material-symbols-outlined text-primary text-2xl">image</span>
                <h3 class="text-lg font-bold text-gray-900">تصاویر محصول</h3>
            </div>
            @if($hasActiveBids)
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-4">
                    <div class="flex items-start gap-2">
                        <span class="material-symbols-outlined text-yellow-600 text-xl">lock</span>
                        <p class="text-sm text-yellow-800">به دلیل وجود پیشنهاد فعال، امکان تغییر تصاویر وجود ندارد.</p>
                    </div>
                </div>
            @else
                <p class="text-sm text-gray-600 mb-4">حداکثر 8 تصویر می‌توانید آپلود کنید. اولین تصویر به عنوان تصویر اصلی نمایش داده می‌شود.</p>
            @endif

            @if($listing->images && $listing->images->count() > 0)
            <div class="mb-6">
                <h4 class="text-sm font-medium text-gray-700 mb-3">
                    {{ $hasActiveBids ? 'تصاویر فعلی' : 'تصاویر فعلی (برای انتخاب تصویر اصلی روی عکس کلیک کنید)' }}
                </h4>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach($listing->images as $image)
                    <div class="relative group {{ $hasActiveBids ? '' : 'cursor-pointer' }}"
                         id="existing-image-{{ $image->id }}"
                         @if(!$hasActiveBids) onclick="setMainImage({{ $image->id }}, 'existing')" @endif>
                        <img src="{{ $image->url }}" alt="تصویر محصول"
                             class="w-full h-32 object-cover rounded-lg border-2 {{ $loop->first ? 'border-primary' : 'border-gray-200' }} {{ $hasActiveBids ? '' : 'hover:border-primary/50' }} transition-all">
                        @if(!$hasActiveBids)
                        <button type="button" onclick="event.stopPropagation(); showDeleteModal({{ $image->id }})"
                                class="absolute top-2 left-2 bg-red-500 hover:bg-red-600 text-white p-1.5 rounded-full opacity-0 group-hover:opacity-100 transition-opacity shadow-lg z-10">
                            <span class="material-symbols-outlined text-sm">delete</span>
                        </button>
                        @endif
                        <span class="absolute bottom-2 right-2 bg-primary text-white text-xs px-2 py-1 rounded-full main-badge-{{ $image->id }} {{ $loop->first ? '' : 'hidden' }}">تصویر اصلی</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            @if(!$hasActiveBids)
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">افزودن تصاویر جدید</label>
                    <input type="file" name="images[]" id="images" multiple accept="image/*"
                           class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-primary file:text-white hover:file:bg-blue-600 cursor-pointer">
                    <p class="text-xs text-gray-500 mt-1">فرمت‌های مجاز: JPG, PNG, GIF - حداکثر حجم هر تصویر: 2MB</p>
                    @error('images')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                    @error('images.*')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                <div id="imagePreview" class="grid grid-cols-2 md:grid-cols-4 gap-4" style="display: none;"></div>
            </div>
            <input type="hidden" name="deleted_images" id="deleted_images" value="">
            <input type="hidden" name="main_image_id" id="main_image_id" value="{{ $listing->images->first()->id ?? '' }}">
            @endif
        </div>

        <!-- Tags Section -->
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
            <div class="flex items-center gap-3 pb-4 border-b border-gray-100 mb-6">
                <span class="material-symbols-outlined text-primary text-2xl">label</span>
                <h3 class="text-lg font-bold text-gray-900">برچسب‌ها</h3>
            </div>
            @if($hasActiveBids)
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-4">
                    <div class="flex items-start gap-2">
                        <span class="material-symbols-outlined text-yellow-600 text-xl">lock</span>
                        <p class="text-sm text-yellow-800">به دلیل وجود پیشنهاد فعال، امکان تغییر برچسب‌ها وجود ندارد.</p>
                    </div>
                </div>
            @endif
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">برچسب‌ها (با کاما جدا کنید)</label>
                <input type="text" name="tags"
                       value="{{ old('tags', is_array($listing->tags) ? implode(', ', $listing->tags) : ($listing->tags ?? '')) }}"
                       {{ $hasActiveBids ? 'disabled' : '' }}
                       placeholder="مثال: لپتاپ, گیمینگ, ارزان"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors {{ $hasActiveBids ? 'bg-gray-100 cursor-not-allowed' : '' }}">
                <p class="text-xs text-gray-500 mt-1">حداکثر 5 برچسب</p>
                @if($hasActiveBids)<input type="hidden" name="tags" value="{{ is_array($listing->tags) ? implode(', ', $listing->tags) : ($listing->tags ?? '') }}">@endif
                @error('tags')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="flex gap-4">
            <button type="submit"
                    @if($hasPendingChanges) disabled @endif
                    class="flex-1 px-6 py-3 {{ $hasPendingChanges ? 'bg-gray-300 text-gray-500 cursor-not-allowed' : 'bg-primary text-white hover:bg-blue-600 shadow-lg shadow-blue-500/20' }} rounded-lg transition-colors font-bold flex items-center justify-center gap-2">
                <span class="material-symbols-outlined">{{ $hasPendingChanges ? 'lock' : 'check' }}</span>
                {{ $hasPendingChanges ? 'در انتظار تایید ادمین' : 'ثبت تغییرات' }}
            </button>
            <a href="{{ route('my-listings') }}" class="px-6 py-3 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors font-medium">
                انصراف
            </a>
        </div>
    </form>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center p-4" onclick="closeDeleteModal()">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6" onclick="event.stopPropagation()">
        <div class="flex items-center gap-4 mb-4">
            <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                <span class="material-symbols-outlined text-red-600 text-2xl">delete</span>
            </div>
            <div>
                <h3 class="text-lg font-bold text-gray-900">حذف تصویر</h3>
                <p class="text-sm text-gray-600">این عملیات قابل بازگشت نیست</p>
            </div>
        </div>
        <p class="text-gray-700 mb-6">آیا از حذف این تصویر اطمینان دارید؟</p>
        <div class="flex gap-3">
            <button type="button" onclick="confirmDelete()"
                    class="flex-1 px-4 py-2.5 bg-red-500 hover:bg-red-600 text-white font-bold rounded-lg transition-colors flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-lg">delete</span>
                <span>بله، حذف شود</span>
            </button>
            <button type="button" onclick="closeDeleteModal()"
                    class="flex-1 px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition-colors">
                انصراف
            </button>
        </div>
    </div>
</div>

<!-- Error Popup Modal -->
<div id="errorPopup" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50" style="display: none;">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 transform transition-all scale-95 opacity-0" style="transition: all 0.2s ease-out;">
        <div class="p-6">
            <div class="flex items-center justify-center w-16 h-16 mx-auto bg-red-100 rounded-full mb-4">
                <span class="material-symbols-outlined text-red-600 text-4xl">error</span>
            </div>
            <h3 class="text-xl font-bold text-gray-900 text-center mb-2" id="errorPopupTitle">خطا</h3>
            <p class="text-gray-600 text-center mb-6 leading-relaxed" id="errorPopupMessage"></p>
            <button onclick="closeErrorPopup()" class="w-full bg-red-600 text-white py-3 rounded-lg hover:bg-red-700 transition-colors font-medium">
                متوجه شدم
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ url('js/persian-datepicker-package.js') }}?v={{ now()->timestamp }}"></script>
<script>
const FORCE_DURATION = {{ $forceDuration ? 'true' : 'false' }};
const DURATION_DAYS = {{ $durationDays }};

document.addEventListener('DOMContentLoaded', function() {
    const startsAtInput = document.getElementById('starts_at');
    if (startsAtInput && !startsAtInput.dataset.pickerInitialized) {
        new PersianDatePicker(startsAtInput, { minDate: 'today' });
    }
    const endsAtInput = document.getElementById('ends_at');
    if (endsAtInput && !endsAtInput.dataset.pickerInitialized && !FORCE_DURATION) {
        new PersianDatePicker(endsAtInput);
    }
});

function calculateEndDate() {
    if (!FORCE_DURATION) return;
    const startsAtInput = document.getElementById('starts_at');
    const endsAtHidden = document.getElementById('ends_at_hidden');
    if (!startsAtInput || !endsAtHidden) return;
    const match = startsAtInput.value.match(/^(\d{4})\/(\d{1,2})\/(\d{1,2})\s+(\d{1,2}):(\d{1,2})$/);
    if (!match) return;
    let [, jy, jm, jd, hour, minute] = match.map(Number);
    let newJd = jd + DURATION_DAYS, newJm = jm, newJy = jy;
    const daysInMonth = [31,31,31,31,31,31,30,30,30,30,30,29];
    while (newJd > daysInMonth[newJm - 1]) { newJd -= daysInMonth[newJm - 1]; newJm++; if (newJm > 12) { newJm = 1; newJy++; } }
    endsAtHidden.value = `${newJy}/${String(newJm).padStart(2,'0')}/${String(newJd).padStart(2,'0')} ${String(hour).padStart(2,'0')}:${String(minute).padStart(2,'0')}`;
}

function togglePriceInput(checkbox, methodId) {
    const container = document.getElementById('price-container-' + methodId);
    const input = document.getElementById('price-input-' + methodId);
    if (checkbox.checked) { container.classList.remove('hidden'); input.disabled = false; }
    else { container.classList.add('hidden'); input.disabled = true; }
}

function showErrorPopup(title, message) {
    const popup = document.getElementById('errorPopup');
    document.getElementById('errorPopupTitle').textContent = title;
    document.getElementById('errorPopupMessage').textContent = message;
    popup.style.display = 'flex';
    popup.classList.remove('hidden');
    setTimeout(() => { popup.querySelector('.bg-white').style.transform = 'scale(1)'; popup.querySelector('.bg-white').style.opacity = '1'; }, 10);
}

function closeErrorPopup() {
    const popup = document.getElementById('errorPopup');
    popup.querySelector('.bg-white').style.transform = 'scale(0.95)';
    popup.querySelector('.bg-white').style.opacity = '0';
    setTimeout(() => { popup.style.display = 'none'; popup.classList.add('hidden'); }, 200);
}

document.getElementById('errorPopup')?.addEventListener('click', function(e) { if (e.target === this) closeErrorPopup(); });

document.querySelector('form').addEventListener('submit', function(e) {
    const checkedMethods = document.querySelectorAll('.shipping-method-checkbox:checked');
    if (checkedMethods.length === 0) {
        e.preventDefault();
        showErrorPopup('روش ارسال انتخاب نشده', 'لطفاً حداقل یک روش ارسال را انتخاب کنید.');
        document.getElementById('shippingMethodsContainer')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
        return false;
    }
    this.querySelectorAll('input[type="number"]').forEach(input => { if (input.value) input.value = input.value.replace(/,/g, ''); });
});

@if ($errors->any())
window.addEventListener('DOMContentLoaded', function() {
    const errorBox = document.querySelector('.bg-red-50');
    if (errorBox) errorBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
});
@endif

const imagesInput = document.getElementById('images');
if (imagesInput) {
    imagesInput.addEventListener('change', function(e) {
        const files = Array.from(e.target.files);
        const previewContainer = document.getElementById('imagePreview');
        previewContainer.innerHTML = '';
        if (files.length === 0) { previewContainer.style.display = 'none'; return; }
        if (files.length > 8) { showErrorPopup('تعداد تصاویر بیش از حد مجاز', 'حداکثر 8 تصویر می‌توانید انتخاب کنید.'); e.target.value = ''; return; }
        previewContainer.style.display = 'grid';
        files.forEach((file, index) => {
            if (file.size > 2 * 1024 * 1024) { showErrorPopup('حجم تصویر بیش از حد مجاز', `حجم تصویر "${file.name}" بیش از 2MB است.`); return; }
            const reader = new FileReader();
            reader.onload = function(event) {
                const div = document.createElement('div');
                div.className = 'relative group';
                div.innerHTML = `<img src="${event.target.result}" class="w-full h-32 object-cover rounded-lg border-2 border-gray-200"><div class="absolute top-2 right-2 bg-green-500 text-white text-xs px-2 py-1 rounded">جدید</div>`;
                previewContainer.appendChild(div);
            };
            reader.readAsDataURL(file);
        });
    });
}

let deletedImages = [];
let imageToDelete = null;
let mainImageId = {{ $listing->images->first()->id ?? 'null' }};

function setMainImage(imageId) {
    mainImageId = imageId;
    document.getElementById('main_image_id').value = imageId;
    document.querySelectorAll('[class*="main-badge-"]').forEach(b => b.classList.add('hidden'));
    document.querySelectorAll('[id^="existing-image-"]').forEach(img => {
        img.querySelector('img').classList.remove('border-primary');
        img.querySelector('img').classList.add('border-gray-200');
    });
    const badge = document.querySelector('.main-badge-' + imageId);
    if (badge) badge.classList.remove('hidden');
    const imgContainer = document.getElementById('existing-image-' + imageId);
    if (imgContainer) { imgContainer.querySelector('img').classList.add('border-primary'); imgContainer.querySelector('img').classList.remove('border-gray-200'); }
}

function showDeleteModal(imageId) {
    imageToDelete = imageId;
    const modal = document.getElementById('deleteModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeDeleteModal() {
    const modal = document.getElementById('deleteModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    imageToDelete = null;
}

function confirmDelete() {
    if (imageToDelete) {
        deletedImages.push(imageToDelete);
        document.getElementById('deleted_images').value = deletedImages.join(',');
        if (imageToDelete == mainImageId) {
            const remaining = document.querySelectorAll('[id^="existing-image-"]:not([style*="display: none"])');
            for (let img of remaining) {
                const imgId = img.id.replace('existing-image-', '');
                if (imgId != imageToDelete) { setMainImage(imgId); break; }
            }
        }
        const el = document.getElementById('existing-image-' + imageToDelete);
        if (el) { el.style.opacity = '0'; el.style.transform = 'scale(0.8)'; el.style.transition = 'all 0.3s ease'; setTimeout(() => { el.style.display = 'none'; }, 300); }
    }
    closeDeleteModal();
}

document.addEventListener('keydown', function(e) { if (e.key === 'Escape') { closeDeleteModal(); closeErrorPopup(); } });
</script>
@endpush
