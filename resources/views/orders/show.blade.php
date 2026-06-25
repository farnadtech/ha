<x-dashboard-layout>
    <x-slot name="title">جزئیات سفارش #{{ $order->order_number }}</x-slot>
    <x-slot name="pageTitle">جزئیات سفارش #{{ $order->order_number }}</x-slot>

    <div class="max-w-5xl mx-auto">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route('orders.index') }}" class="inline-flex items-center link-primary-dyn transition-colors">
                <span class="material-symbols-outlined ml-2">arrow_forward</span>
                بازگشت به لیست سفارشات
            </a>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200/60 text-emerald-700 px-5 py-4 rounded-2xl mb-6 flex items-center gap-3 shadow-sm">
                <span class="material-symbols-outlined">check_circle</span>
                {{ session('success') }}
            </div>
        @endif

        <!-- Error Message -->
        @if(session('error'))
            <div class="bg-rose-50 border border-rose-200/60 text-rose-700 px-5 py-4 rounded-2xl mb-6 flex items-center gap-3 shadow-sm">
                <span class="material-symbols-outlined">error</span>
                {{ session('error') }}
            </div>
        @endif

        <!-- Validation Errors -->
        @if($errors->any())
            <div class="bg-rose-50 border border-rose-200/60 text-rose-700 px-5 py-4 rounded-2xl mb-6 shadow-sm">
                <div class="flex items-center gap-3 mb-2">
                    <span class="material-symbols-outlined">error</span>
                    <strong>خطاها:</strong>
                </div>
                <ul class="list-disc list-inside mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Order Header -->
        <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-soft border border-surface-200/60 p-6 mb-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h1 class="text-2xl font-bold text-surface-800 mb-2">سفارش #{{ $order->order_number }}</h1>
                    <p class="text-surface-500 flex items-center gap-1">
                        <span class="material-symbols-outlined text-base">calendar_today</span>
                        {{ \Morilog\Jalali\Jalalian::fromDateTime($order->created_at)->format('Y/m/d H:i') }}
                    </p>
                </div>
                
                @php
                    $statusConfig = [
                        'pending' => ['text' => 'در انتظار پردازش', 'class' => 'bg-amber-50 text-amber-700 border border-amber-200/60'],
                        'processing' => ['text' => 'در حال پردازش', 'class' => 'bg-primary-dyn-8 text-primary-dyn border border-primary-dyn/15'],
                        'shipped' => ['text' => 'در حال ارسال', 'class' => 'bg-violet-50 text-violet-700 border border-violet-200/60'],
                        'delivered' => ['text' => 'تحویل داده شده', 'class' => 'bg-emerald-50 text-emerald-700 border border-emerald-200/60'],
                        'cancelled' => ['text' => 'لغو شده', 'class' => 'bg-rose-50 text-rose-700 border border-rose-200/60'],
                    ];
                    $status = $statusConfig[$order->status] ?? ['text' => $order->status, 'class' => 'bg-gray-100 text-gray-800'];
                @endphp
                <span class="px-4 py-2 rounded-xl text-sm font-semibold {{ $status['class'] }}">
                    {{ $status['text'] }}
                </span>
            </div>

            <!-- Order Progress -->
            <div class="mt-6">
                <div class="flex items-center justify-between relative">
                    @php
                        $steps = [
                            'pending' => 'در انتظار',
                            'processing' => 'پردازش',
                            'shipped' => 'ارسال',
                            'delivered' => 'تحویل'
                        ];
                        $currentStep = array_search($order->status, array_keys($steps));
                        if ($currentStep === false) $currentStep = -1;
                    @endphp
                    
                    @foreach($steps as $key => $label)
                        @php
                            $stepIndex = array_search($key, array_keys($steps));
                            $isActive = $stepIndex <= $currentStep;
                            $isCancelled = $order->status === 'cancelled';
                        @endphp
                        <div class="flex flex-col items-center relative z-10" style="flex: 1;">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center mb-2 transition-all duration-300 {{ $isActive && !$isCancelled ? 'btn-primary-dyn shadow-md' : 'bg-surface-100 text-surface-400' }}">
                                @if($isActive && !$isCancelled)
                                    <i class="fas fa-check"></i>
                                @else
                                    <span class="text-sm">{{ $stepIndex + 1 }}</span>
                                @endif
                            </div>
                            <span class="text-xs text-surface-500 font-medium">{{ $label }}</span>
                        </div>
                        
                        @if(!$loop->last)
                            <div class="flex-1 h-1 rounded-full transition-all duration-300 {{ $stepIndex < $currentStep && !$isCancelled ? 'btn-primary-dyn' : 'bg-surface-100' }}" style="margin: 0 -1rem; margin-top: -2rem; z-index: 0;"></div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Order Items -->
                <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-soft border border-surface-200/60 p-6">
                    <h2 class="text-lg font-bold text-surface-800 mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary-dyn">shopping_bag</span>
                        اقلام سفارش
                    </h2>
                    <div class="space-y-4">
                        @foreach($order->items as $item)
                            <div class="flex items-center border-b border-surface-100 pb-4 last:border-0 last:pb-0">
                                @if($item->listing->images->isNotEmpty())
                                    <img src="{{ url('storage/' . $item->listing->images->first()->file_path) }}" 
                                         alt="{{ $item->listing->title }}"
                                         class="w-20 h-20 object-cover rounded-2xl ml-4 shadow-sm">
                                @else
                                    <div class="w-20 h-20 bg-surface-100 rounded-2xl ml-4 flex items-center justify-center">
                                        <span class="material-symbols-outlined text-surface-300 text-3xl">image</span>
                                    </div>
                                @endif
                                
                                <div class="flex-1">
                                    <h3 class="font-semibold text-surface-800 mb-1">{{ $item->listing->title }}</h3>
                                    <p class="text-sm text-surface-500 mb-2">تعداد: {{ $item->quantity }}</p>
                                    <p class="text-sm text-surface-400">قیمت واحد: {{ number_format($item->price_snapshot) }} تومان</p>
                                </div>
                                
                                <div class="text-left">
                                    <p class="font-bold text-surface-800">{{ number_format($item->subtotal) }} تومان</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Shipping Address Form for Pending Orders -->
                @if($order->status === 'pending' && $order->buyer_id === auth()->id())
                    <div class="bg-amber-50/80 backdrop-blur-sm border-2 border-amber-200/60 rounded-3xl p-6 shadow-sm">
                        <div class="flex items-start gap-3 mb-4">
                            <div class="w-12 h-12 bg-amber-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                                <span class="material-symbols-outlined text-amber-600 text-2xl">location_on</span>
                            </div>
                            <div>
                                <h2 class="text-lg font-bold text-surface-800 mb-1">وارد کردن آدرس ارسال</h2>
                                <p class="text-sm text-surface-500">لطفا آدرس کامل خود را برای ارسال سفارش وارد کنید.</p>
                            </div>
                        </div>
                        
                        <form action="{{ route('orders.updateShippingAddress', $order) }}" method="POST" class="space-y-4">
                            @csrf
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold text-surface-700 mb-2">استان *</label>
                                    <input type="text" name="shipping_state" value="{{ old('shipping_state') }}" 
                                           class="w-full px-4 py-2.5 border border-surface-200 rounded-xl bg-surface-50 focus-ring-primary transition-all"
                                           required>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-bold text-surface-700 mb-2">شهر *</label>
                                    <input type="text" name="shipping_city" value="{{ old('shipping_city') }}" 
                                           class="w-full px-4 py-2.5 border border-surface-200 rounded-xl bg-surface-50 focus-ring-primary transition-all"
                                           required>
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-bold text-surface-700 mb-2">آدرس کامل *</label>
                                <textarea name="shipping_address" rows="3" 
                                          class="w-full px-4 py-2.5 border border-surface-200 rounded-xl bg-surface-50 focus-ring-primary transition-all"
                                          required>{{ old('shipping_address') }}</textarea>
                                <p class="text-xs text-surface-400 mt-1">خیابان، کوچه، پلاک، واحد</p>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold text-surface-700 mb-2">کد پستی *</label>
                                    <input type="text" name="shipping_postal_code" value="{{ old('shipping_postal_code') }}" 
                                           class="w-full px-4 py-2.5 border border-surface-200 rounded-xl bg-surface-50 focus-ring-primary transition-all"
                                           placeholder="۱۲۳۴۵۶۷۸۹۰"
                                           required>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-bold text-surface-700 mb-2">شماره تماس *</label>
                                    <input type="text" name="shipping_phone" value="{{ old('shipping_phone') }}" 
                                           class="w-full px-4 py-2.5 border border-surface-200 rounded-xl bg-surface-50 focus-ring-primary transition-all"
                                           placeholder="۰۹۱۲۳۴۵۶۷۸۹"
                                           required>
                                </div>
                            </div>
                            
                            <button type="submit" class="w-full px-6 py-3 btn-primary-dyn rounded-2xl font-bold shadow-lg transition-all flex items-center justify-center gap-2">
                                <span class="material-symbols-outlined">check_circle</span>
                                <span>ثبت آدرس و ادامه</span>
                            </button>
                        </form>
                    </div>
                @endif

                <!-- Shipping Address -->
                @if($order->shipping_address)
                    <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-soft border border-surface-200/60 p-6">
                        <h2 class="text-lg font-bold text-surface-800 mb-4 flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary-dyn">map</span>
                            آدرس ارسال
                        </h2>
                        <div class="space-y-2 text-surface-600">
                            <p><strong>استان:</strong> {{ $order->shipping_state }}</p>
                            <p><strong>شهر:</strong> {{ $order->shipping_city }}</p>
                            <p><strong>آدرس:</strong> {{ $order->shipping_address }}</p>
                            <p><strong>کد پستی:</strong> {{ $order->shipping_postal_code }}</p>
                            <p><strong>شماره تماس:</strong> {{ $order->shipping_phone }}</p>
                        </div>
                    </div>
                @endif

                <!-- Tracking Info -->
                @if($order->tracking_number)
                    <div class="bg-primary-dyn-8 backdrop-blur-sm border border-primary-dyn/15 rounded-3xl p-6 shadow-sm">
                        <h2 class="text-lg font-bold text-surface-800 mb-3 flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary-dyn">local_shipping</span>
                            اطلاعات ارسال
                        </h2>
                        
                        <!-- Shipping Method -->
                        @if($order->shippingMethod)
                        <div class="mb-4 pb-4 border-b border-primary-dyn/10">
                            <p class="text-sm text-surface-500 mb-1">روش ارسال</p>
                            <p class="text-lg font-bold text-surface-800">{{ $order->shippingMethod->name }}</p>
                        </div>
                        @endif
                        
                        <!-- Tracking Number -->
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <p class="text-sm text-surface-500 mb-1">کد رهگیری مرسوله</p>
                                <p class="text-xl font-bold text-surface-800">{{ $order->tracking_number }}</p>
                            </div>
                            <button onclick="navigator.clipboard.writeText('{{ $order->tracking_number }}')" 
                                    class="px-4 py-2 btn-primary-dyn rounded-xl transition-all text-sm">
                                <span class="material-symbols-outlined text-base align-middle ml-1">content_copy</span>
                                کپی
                            </button>
                        </div>

                        @if($order->buyer_id === auth()->id() && $order->status === 'shipped')
                            @php
                                $testDays = (int) \App\Models\SiteSetting::get('order_test_period_days', 7);
                                $shippedDate = $order->shipped_at ? \Carbon\Carbon::parse($order->shipped_at) : $order->updated_at;
                                $deadlineDate = $shippedDate->copy()->addDays($testDays);
                                $deadlineTimestamp = $deadlineDate->timestamp;
                            @endphp
                            <div class="bg-amber-50/80 border border-amber-200/60 rounded-2xl p-4 mt-4">
                                <div class="flex items-start gap-3">
                                    <span class="material-symbols-outlined text-amber-600 text-xl mt-1">hourglass_empty</span>
                                    <div class="text-sm text-surface-600 w-full">
                                        <p class="font-bold mb-2 text-surface-700">مهلت تست و بررسی کالا:</p>
                                        <p class="mb-3">
                                            از الان تا <strong>{{ \App\Services\PersianNumberService::convertToPersian($testDays) }} روز</strong> وقت دارید کالا را دریافت و تست کنید.
                                        </p>
                                        
                                        <!-- Countdown Timer -->
                                        <div class="bg-white/90 rounded-2xl p-4 mb-3 shadow-sm" id="countdown-timer" data-deadline="{{ $deadlineTimestamp }}">
                                            <div class="flex items-center justify-center gap-2 text-2xl font-bold" dir="ltr">
                                                <div class="text-center">
                                                    <div class="btn-primary-dyn rounded-xl px-3 py-2 min-w-[60px]" id="days">00</div>
                                                    <div class="text-xs text-surface-500 mt-1">روز</div>
                                                </div>
                                                <div class="text-surface-300">:</div>
                                                <div class="text-center">
                                                    <div class="btn-primary-dyn rounded-xl px-3 py-2 min-w-[60px]" id="hours">00</div>
                                                    <div class="text-xs text-surface-500 mt-1">ساعت</div>
                                                </div>
                                                <div class="text-surface-300">:</div>
                                                <div class="text-center">
                                                    <div class="btn-primary-dyn rounded-xl px-3 py-2 min-w-[60px]" id="minutes">00</div>
                                                    <div class="text-xs text-surface-500 mt-1">دقیقه</div>
                                                </div>
                                                <div class="text-surface-300">:</div>
                                                <div class="text-center">
                                                    <div class="btn-primary-dyn rounded-xl px-3 py-2 min-w-[60px]" id="seconds">00</div>
                                                    <div class="text-xs text-surface-500 mt-1">ثانیه</div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <p class="text-xs text-surface-400">
                                            اگر مشکلی با کالا دارید، حتماً قبل از پایان مهلت اعلام کنید. در غیر این صورت پول به فروشنده واریز می‌شود.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Order Summary -->
                <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-soft border border-surface-200/60 p-6">
                    <h2 class="text-lg font-bold text-surface-800 mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary-dyn">receipt_long</span>
                        خلاصه سفارش
                    </h2>
                    <div class="space-y-3">
                        <div class="flex justify-between text-surface-600">
                            <span>جمع کل اقلام</span>
                            <span class="font-medium">{{ number_format($order->subtotal) }} تومان</span>
                        </div>
                        <div class="flex justify-between text-surface-600">
                            <span>هزینه ارسال</span>
                            <span class="font-medium">{{ number_format($order->shipping_cost) }} تومان</span>
                        </div>
                        <div class="border-t border-surface-100 pt-3 flex justify-between font-bold text-lg text-surface-800">
                            <span>مبلغ کل</span>
                            <span>{{ number_format($order->total) }} تومان</span>
                        </div>
                    </div>
                </div>

                <!-- Buyer/Seller Info -->
                <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-soft border border-surface-200/60 p-6">
                    <h2 class="text-lg font-bold text-surface-800 mb-4">
                        @if($order->buyer_id === auth()->id())
                            اطلاعات فروشنده
                        @else
                            اطلاعات خریدار
                        @endif
                    </h2>
                    @php
                        $otherUser = $order->buyer_id === auth()->id() ? $order->seller : $order->buyer;
                    @endphp
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-primary-dyn-8 rounded-2xl flex items-center justify-center ml-3">
                            <span class="material-symbols-outlined text-primary-dyn text-xl">person</span>
                        </div>
                        <div>
                            <p class="font-semibold text-surface-800">{{ $otherUser->name }}</p>
                            <p class="text-sm text-surface-400">{{ $otherUser->email }}</p>
                        </div>
                    </div>
                    @if($otherUser->phone)
                        <div class="flex items-center text-surface-600">
                            <span class="material-symbols-outlined ml-2 text-surface-300 text-base">phone</span>
                            <span class="text-sm">{{ $otherUser->phone }}</span>
                        </div>
                    @endif
                </div>

                @php
                    // Check if this is an auction order and can be released early
                    $isAuctionOrder = $order->items->first()?->listing?->required_deposit > 0;
                    $canReleaseEarly = $order->buyer_id === auth()->id() 
                        && $order->status === 'delivered' 
                        && $isAuctionOrder
                        && !$order->payment_released_at;
                @endphp

                @if($canReleaseEarly)
                    <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-soft border border-surface-200/60 p-6">
                        <h2 class="text-lg font-bold text-surface-800 mb-4">آزادسازی پول فروشنده</h2>
                        <div class="bg-primary-dyn-8 border border-primary-dyn/15 rounded-2xl p-4 mb-4">
                            <div class="flex items-start">
                                <span class="material-symbols-outlined text-primary-dyn text-xl ml-3 mt-1">info</span>
                                <div class="text-sm text-surface-600">
                                    <p class="mb-2">
                                        اگر کالا را دریافت کرده‌اید و از کیفیت آن راضی هستید، می‌توانید پول فروشنده را زودتر آزاد کنید.
                                    </p>
                                    <p class="text-xs text-surface-400">
                                        با آزادسازی، کمیسیون کسر شده و مابقی به فروشنده واریز می‌شود.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <form action="{{ route('orders.releasePayment', $order) }}" method="POST" id="releasePaymentForm">
                            @csrf
                            @method('POST')
                            <button type="button" onclick="showReleasePaymentModal()" class="w-full px-4 py-2.5 bg-emerald-500 text-white rounded-xl hover:bg-emerald-600 transition-all font-semibold shadow-sm">
                                <span class="material-symbols-outlined ml-2 align-middle">check_circle</span>
                                آزادسازی پول فروشنده
                            </button>
                        </form>
                    </div>
                @endif
                
                <!-- Buyer confirm delivery -->
                @if($order->buyer_id === auth()->id() && $order->status === 'shipped')
                    <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-soft border border-surface-200/60 p-6">
                        <h2 class="text-lg font-bold text-surface-800 mb-4">تایید دریافت کالا</h2>
                        <div class="bg-emerald-50 border border-emerald-200/60 rounded-2xl p-4 mb-4">
                            <div class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-emerald-600 text-xl mt-1">package_2</span>
                                <div class="text-sm text-surface-600">
                                    <p class="mb-2">
                                        آیا کالا را دریافت کرده‌اید؟ با تایید دریافت، پول به فروشنده واریز می‌شود.
                                    </p>
                                    <p class="text-xs text-surface-400">
                                        لطفاً قبل از تایید، از سلامت و کیفیت کالا اطمینان حاصل کنید.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <form action="{{ route('orders.updateStatus', $order) }}" method="POST" id="confirmDeliveryForm">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="delivered">
                            <button type="button" onclick="showConfirmDeliveryModal()" class="w-full px-4 py-2.5 bg-emerald-500 text-white rounded-xl hover:bg-emerald-600 transition-all font-semibold shadow-sm">
                                <span class="material-symbols-outlined ml-2 align-middle">check_circle</span>
                                تایید دریافت کالا
                            </button>
                        </form>
                        @php $orderListing = $order->items->first()?->listing; @endphp
                        @if($orderListing)
                        <a href="{{ route('tickets.create', ['listing_id' => $orderListing->id]) }}"
                           class="mt-3 flex items-center justify-center gap-2 w-full px-4 py-2 border border-rose-300 text-rose-600 rounded-xl hover:bg-rose-50 transition-all text-sm font-medium">
                            <span class="material-symbols-outlined text-base">warning</span>
                            تحویل نگرفتم / مشکل در محصول
                        </a>
                        @endif
                    </div>
                @endif

                @if($order->seller_id === auth()->id() && $order->status === 'processing')
                    <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-soft border border-surface-200/60 p-6">
                        <h2 class="text-lg font-bold text-surface-800 mb-4">ارسال سفارش</h2>
                        
                        <div class="bg-primary-dyn-8 border border-primary-dyn/15 rounded-2xl p-4 mb-4">
                            <div class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-primary-dyn text-xl mt-1">info</span>
                                <div class="text-sm text-surface-600">
                                    <p class="mb-2">
                                        پس از تهیه کامل اقلام، کد رهگیری مرسوله را وارد کنید تا سفارش به مرحله ارسال برود.
                                    </p>
                                    <p class="text-xs text-surface-400">
                                        در صورت لغو سفارش، جریمه لغو از کیف پول شما کسر خواهد شد.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <form action="{{ route('orders.addTracking', $order) }}" method="POST" class="mb-3">
                            @csrf
                            <div class="mb-3">
                                <label for="tracking_number" class="block text-sm font-medium text-surface-700 mb-2">
                                    کد رهگیری مرسوله
                                </label>
                                <input type="text" 
                                       id="tracking_number" 
                                       name="tracking_number" 
                                       class="w-full px-4 py-2.5 border border-surface-200 rounded-xl bg-surface-50 focus-ring-primary transition-all"
                                       placeholder="کد رهگیری پست یا باربری را وارد کنید"
                                       required>
                                @error('tracking_number')
                                    <p class="text-rose-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <button type="submit" class="w-full px-4 py-2.5 bg-emerald-500 text-white rounded-xl hover:bg-emerald-600 transition-all font-semibold shadow-sm flex items-center justify-center gap-2">
                                <span class="material-symbols-outlined">local_shipping</span>
                                ثبت کد رهگیری و ارسال سفارش
                            </button>
                        </form>

                        <button type="button" onclick="showCancelOrderModal('seller')" class="w-full px-4 py-2.5 bg-rose-500 text-white rounded-xl hover:bg-rose-600 transition-all font-semibold shadow-sm flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined">cancel</span>
                            لغو سفارش
                        </button>
                    </div>
                @endif

                @if($order->buyer_id === auth()->id() && $order->status === 'processing')
                    <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-soft border border-surface-200/60 p-6">
                        <h2 class="text-lg font-bold text-surface-800 mb-4">لغو سفارش</h2>
                        
                        <div class="bg-amber-50 border border-amber-200/60 rounded-2xl p-4 mb-4">
                            <div class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-amber-600 text-xl mt-1">warning</span>
                                <div class="text-sm text-surface-600">
                                    <p class="mb-2">
                                        در صورت لغو سفارش، جریمه لغو از کیف پول شما کسر خواهد شد.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <button type="button" onclick="showCancelOrderModal('buyer')" class="w-full px-4 py-2.5 bg-rose-500 text-white rounded-xl hover:bg-rose-600 transition-all font-semibold shadow-sm flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined">cancel</span>
                            لغو سفارش
                        </button>
                    </div>
                @endif

                @if($order->buyer_id === auth()->id() && $order->status === 'delivered')
                    @php
                        $hasReview = \App\Models\SellerReview::where('order_id', $order->id)
                            ->where('buyer_id', auth()->id())
                            ->exists();
                    @endphp
                    @if(!$hasReview)
                    <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-soft border border-surface-200/60 p-6">
                        <h2 class="text-lg font-bold text-surface-800 mb-4">ثبت نظر درباره فروشنده</h2>
                        <div class="bg-primary-dyn-8 border border-primary-dyn/15 rounded-2xl p-4 mb-4">
                            <div class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-amber-500 text-xl mt-1">star</span>
                                <div class="text-sm text-surface-600">
                                    <p>از تجربه خرید خود راضی بودید؟ نظر شما به بهبود کیفیت فروشندگان کمک می‌کند.</p>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('seller-reviews.create', $order) }}" 
                           class="w-full flex items-center justify-center gap-2 px-4 py-2.5 bg-amber-500 text-white rounded-xl hover:bg-amber-600 transition-all font-bold shadow-sm">
                            <span class="material-symbols-outlined">star</span>
                            ثبت امتیاز و نظر
                        </a>
                    </div>
                    @else
                    <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-soft border border-surface-200/60 p-6">
                        <div class="flex items-center gap-3 text-emerald-700">
                            <span class="material-symbols-outlined text-xl">check_circle</span>
                            <span class="font-medium">نظر شما برای این سفارش ثبت شده است</span>
                        </div>
                    </div>
                    @endif
                @endif

                @if($order->seller_id === auth()->id() && $order->status === 'pending')
                    <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-soft border border-surface-200/60 p-6">
                        <h2 class="text-lg font-bold text-surface-800 mb-4">تغییر وضعیت سفارش</h2>
                        
                        @if($order->shipping_address)
                            <p class="text-sm text-surface-500 mb-4">خریدار آدرس ارسال را وارد کرده است. می‌توانید سفارش را به مرحله پردازش ببرید.</p>
                            <form action="{{ route('orders.updateStatus', $order) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="processing">
                                <button type="submit" class="w-full px-4 py-2.5 btn-primary-dyn rounded-xl font-semibold shadow-sm flex items-center justify-center gap-2">
                                    <span class="material-symbols-outlined">arrow_back</span>
                                    انتقال به مرحله پردازش
                                </button>
                            </form>
                        @else
                            <div class="bg-amber-50 border border-amber-200/60 rounded-2xl p-4">
                                <div class="flex items-start gap-3">
                                    <span class="material-symbols-outlined text-amber-600 text-xl mt-1">hourglass_empty</span>
                                    <div class="text-sm text-surface-600">
                                        <p class="font-bold mb-1 text-surface-700">در انتظار آدرس خریدار</p>
                                        <p>خریدار هنوز آدرس ارسال را وارد نکرده است. پس از وارد کردن آدرس، می‌توانید سفارش را به مرحله پردازش ببرید.</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Confirm Delivery Modal -->
<div id="confirmDeliveryModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-xl-premium">
        <div class="text-center mb-6">
            <div class="w-16 h-16 bg-emerald-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <span class="material-symbols-outlined text-emerald-600 text-3xl">package_2</span>
            </div>
            <h3 class="text-2xl font-bold text-surface-800 mb-2">تایید دریافت کالا</h3>
            <p class="text-surface-500">آیا کالا را دریافت کرده‌اید و از کیفیت آن راضی هستید؟</p>
        </div>
        
        <div class="bg-amber-50 border border-amber-200/60 rounded-2xl p-4 mb-6">
            <div class="flex items-start gap-2">
                <span class="material-symbols-outlined text-amber-600 mt-1">warning</span>
                <div class="text-sm text-amber-800">
                    <p class="font-bold mb-1">توجه:</p>
                    <ul class="list-disc list-inside space-y-1">
                        <li>با تایید، پول به فروشنده واریز می‌شود</li>
                        <li>این عملیات قابل بازگشت نیست</li>
                        <li>لطفاً از سلامت کالا اطمینان حاصل کنید</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="flex gap-3">
            <button type="button" onclick="closeConfirmDeliveryModal()" 
                    class="flex-1 px-4 py-3 bg-surface-100 text-surface-700 rounded-xl hover:bg-surface-200 transition-colors font-bold">
                انصراف
            </button>
            <button type="button" onclick="submitConfirmDelivery()" 
                    class="flex-1 px-4 py-3 bg-emerald-500 text-white rounded-xl hover:bg-emerald-600 transition-all font-bold shadow-sm">
                تایید دریافت
            </button>
        </div>
    </div>
</div>

<!-- Release Payment Modal -->
<div id="releasePaymentModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-xl-premium">
        <div class="text-center mb-6">
            <div class="w-16 h-16 bg-emerald-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <span class="material-symbols-outlined text-emerald-600 text-3xl">payments</span>
            </div>
            <h3 class="text-2xl font-bold text-surface-800 mb-2">آزادسازی پول فروشنده</h3>
            <p class="text-surface-500">آیا از آزادسازی پول فروشنده اطمینان دارید؟</p>
        </div>
        
        <div class="bg-rose-50 border border-rose-200/60 rounded-2xl p-4 mb-6">
            <div class="flex items-start gap-2">
                <span class="material-symbols-outlined text-rose-600 mt-1">error</span>
                <div class="text-sm text-rose-800">
                    <p class="font-bold mb-2">هشدار مهم:</p>
                    <ul class="list-disc list-inside space-y-1">
                        <li>این عملیات قابل بازگشت نیست</li>
                        <li>پول بلافاصله به فروشنده واریز می‌شود</li>
                        <li>کمیسیون سایت کسر خواهد شد</li>
                        <li>فقط در صورت رضایت کامل اقدام کنید</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="flex gap-3">
            <button type="button" onclick="closeReleasePaymentModal()" 
                    class="flex-1 px-4 py-3 bg-surface-100 text-surface-700 rounded-xl hover:bg-surface-200 transition-colors font-bold">
                انصراف
            </button>
            <button type="button" onclick="submitReleasePayment()" 
                    class="flex-1 px-4 py-3 bg-emerald-500 text-white rounded-xl hover:bg-emerald-600 transition-all font-bold shadow-sm">
                تایید آزادسازی
            </button>
        </div>
    </div>
</div>

<!-- Cancel Order Modal -->
<div id="cancelOrderModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-xl-premium">
        <div class="text-center mb-6">
            <div class="w-16 h-16 bg-rose-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <span class="material-symbols-outlined text-rose-600 text-3xl">cancel</span>
            </div>
            <h3 class="text-2xl font-bold text-surface-800 mb-2">لغو سفارش</h3>
            <p class="text-surface-500">آیا مطمئن هستید که می‌خواهید این سفارش را لغو کنید؟</p>
        </div>
        
        <div class="bg-amber-50 border border-amber-200/60 rounded-2xl p-4 mb-6">
            <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-amber-600 mt-1">warning</span>
                <div class="text-sm text-surface-600">
                    <p class="font-bold mb-2">توجه:</p>
                    <p class="mb-2">با لغو سفارش، جریمه زیر از کیف پول شما کسر خواهد شد:</p>
                    <p class="text-lg font-bold text-rose-600" id="penaltyAmount">محاسبه...</p>
                </div>
            </div>
        </div>
        
        <form id="cancelOrderForm" action="{{ route('orders.cancelWithPenalty', $order) }}" method="POST">
            @csrf
            <div class="flex gap-3">
                <button type="button" onclick="closeCancelOrderModal()" 
                        class="flex-1 px-4 py-3 bg-surface-100 text-surface-700 rounded-xl hover:bg-surface-200 transition-colors font-bold">
                    انصراف
                </button>
                <button type="submit" 
                        class="flex-1 px-4 py-3 bg-rose-500 text-white rounded-xl hover:bg-rose-600 transition-all font-bold shadow-sm">
                    تایید لغو
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function showConfirmDeliveryModal() {
    document.getElementById('confirmDeliveryModal').classList.remove('hidden');
}

function closeConfirmDeliveryModal() {
    document.getElementById('confirmDeliveryModal').classList.add('hidden');
}

function submitConfirmDelivery() {
    document.getElementById('confirmDeliveryForm').submit();
}

function showReleasePaymentModal() {
    document.getElementById('releasePaymentModal').classList.remove('hidden');
}

function closeReleasePaymentModal() {
    document.getElementById('releasePaymentModal').classList.add('hidden');
}

function submitReleasePayment() {
    document.getElementById('releasePaymentForm').submit();
}

// Close modals on outside click
document.getElementById('confirmDeliveryModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeConfirmDeliveryModal();
    }
});

document.getElementById('releasePaymentModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeReleasePaymentModal();
    }
});

document.getElementById('cancelOrderModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeCancelOrderModal();
    }
});

function showCancelOrderModal(userType) {
    console.log('showCancelOrderModal called with userType:', userType);
    
    // Calculate penalty
    const orderTotal = {{ $order->total }};
    const penaltyType = '{{ \App\Models\SiteSetting::get("order_cancellation_penalty_type", "percentage") }}';
    const penaltyValue = parseFloat('{{ \App\Models\SiteSetting::get("order_cancellation_penalty_value", 10) }}');
    
    console.log('Order total:', orderTotal);
    console.log('Penalty type:', penaltyType);
    console.log('Penalty value:', penaltyValue);
    
    let penalty = 0;
    if (penaltyType === 'percentage') {
        penalty = (orderTotal * penaltyValue) / 100;
    } else {
        penalty = penaltyValue;
    }
    
    console.log('Calculated penalty:', penalty);
    
    // Format penalty with Persian numbers
    const penaltyFormatted = new Intl.NumberFormat('fa-IR').format(penalty) + ' تومان';
    const penaltyElement = document.getElementById('penaltyAmount');
    
    if (penaltyElement) {
        penaltyElement.textContent = penaltyFormatted;
    } else {
        console.error('penaltyAmount element not found');
    }
    
    const modal = document.getElementById('cancelOrderModal');
    if (modal) {
        modal.classList.remove('hidden');
        console.log('Modal shown');
    } else {
        console.error('cancelOrderModal element not found');
    }
}

function closeCancelOrderModal() {
    console.log('closeCancelOrderModal called');
    const modal = document.getElementById('cancelOrderModal');
    if (modal) {
        modal.classList.add('hidden');
        console.log('Modal hidden');
    } else {
        console.error('cancelOrderModal element not found');
    }
}

// Countdown Timer for Test Period
const countdownElement = document.getElementById('countdown-timer');
if (countdownElement) {
    const deadline = parseInt(countdownElement.dataset.deadline) * 1000; // Convert to milliseconds
    
    function updateCountdown() {
        const now = new Date().getTime();
        const distance = deadline - now;
        
        if (distance < 0) {
            document.getElementById('days').textContent = '۰۰';
            document.getElementById('hours').textContent = '۰۰';
            document.getElementById('minutes').textContent = '۰۰';
            document.getElementById('seconds').textContent = '۰۰';
            
            // Change colors to red when expired
            document.querySelectorAll('#countdown-timer .btn-primary-dyn').forEach(el => {
                el.style.background = 'linear-gradient(135deg, #f43f5e, #e11d48)';
            });
            return;
        }
        
        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);
        
        // Convert to Persian numbers
        const persianNumbers = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
        function toPersian(num) {
            return num.toString().padStart(2, '0').split('').map(d => persianNumbers[parseInt(d)]).join('');
        }
        
        document.getElementById('days').textContent = toPersian(days);
        document.getElementById('hours').textContent = toPersian(hours);
        document.getElementById('minutes').textContent = toPersian(minutes);
        document.getElementById('seconds').textContent = toPersian(seconds);
        
        // Change color to orange when less than 24 hours
        if (distance < 24 * 60 * 60 * 1000) {
            document.querySelectorAll('#countdown-timer .btn-primary-dyn').forEach(el => {
                el.style.background = 'linear-gradient(135deg, #f59e0b, #d97706)';
            });
        }
    }
    
    updateCountdown();
    setInterval(updateCountdown, 1000);
}
</script>
</x-dashboard-layout>
