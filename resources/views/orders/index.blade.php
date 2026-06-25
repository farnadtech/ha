@extends('layouts.seller')
@section('page-title', 'سفارشات من')
@section('page-subtitle', 'مدیریت سفارشات خرید و فروش')

@section('slot')

    <div class="space-y-6">
            <!-- Tabs -->
            <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-soft border border-surface-200/60 mb-6">
                <div class="flex items-center justify-between border-b border-surface-200/60 px-2">
                    <nav class="flex -mb-px">
                        <a href="{{ route('orders.index', ['role' => 'buyer']) }}" 
                           class="py-4 px-6 text-center border-b-2 font-medium text-sm transition-colors flex items-center gap-2 {{ $role === 'buyer' ? 'border-primary-dyn text-primary-dyn' : 'border-transparent text-surface-500 hover:text-surface-700 hover:border-surface-300' }}">
                            <span class="material-symbols-outlined text-xl">shopping_bag</span>
                            <span>خریدهای من</span>
                            @if($role === 'buyer')
                                <span class="mr-2 bg-primary-dyn-8 text-primary-dyn py-1 px-2 rounded-xl text-xs font-bold">@persian($orders->count())</span>
                            @endif
                        </a>
                        <a href="{{ route('orders.index', ['role' => 'seller']) }}" 
                           class="py-4 px-6 text-center border-b-2 font-medium text-sm transition-colors flex items-center gap-2 {{ $role === 'seller' ? 'border-primary-dyn text-primary-dyn' : 'border-transparent text-surface-500 hover:text-surface-700 hover:border-surface-300' }}">
                            <span class="material-symbols-outlined text-xl">store</span>
                            <span>فروش‌های من</span>
                            @if($role === 'seller')
                                <span class="mr-2 bg-primary-dyn-8 text-primary-dyn py-1 px-2 rounded-xl text-xs font-bold">@persian($orders->count())</span>
                            @endif
                        </a>
                    </nav>
                    @if(!$orders->isEmpty())
                    <a href="{{ route('orders.export', request()->query()) }}" class="flex items-center gap-1.5 px-3 py-1.5 bg-surface-100 hover:bg-surface-200 text-surface-700 rounded-xl text-sm font-medium transition-colors ml-2">
                        <span class="material-symbols-outlined text-[18px]">download</span>
                        خروجی Excel
                    </a>
                    @endif
                </div>
            </div>

            <!-- Search & Filter -->
            <form method="GET" action="{{ route('orders.index') }}" class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-soft border border-surface-200/60 p-5 flex flex-wrap gap-3 items-end">
                <input type="hidden" name="role" value="{{ $role }}">
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-xs text-surface-500 mb-1">جستجو</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-surface-400 text-[18px]">search</span>
                        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="شماره سفارش یا نام محصول..." class="w-full pr-3 pl-9 py-2.5 border border-surface-200 rounded-xl text-sm focus-ring-primary bg-surface-50">
                    </div>
                </div>
                <div class="min-w-[160px]">
                    <label class="block text-xs text-surface-500 mb-1">وضعیت</label>
                    <select name="status" class="no-arrow w-full px-3 py-2.5 border border-surface-200 rounded-xl text-sm focus-ring-primary bg-surface-50">
                        <option value="">همه وضعیت‌ها</option>
                        @foreach(['pending' => 'در انتظار', 'processing' => 'در حال پردازش', 'shipped' => 'ارسال شده', 'delivered' => 'تحویل داده شده', 'completed' => 'تکمیل شده', 'cancelled' => 'لغو شده'] as $val => $label)
                            <option value="{{ $val }}" {{ ($status ?? '') === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="px-4 py-2.5 btn-primary-dyn rounded-xl text-sm font-medium flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[18px]">filter_list</span>
                    اعمال فیلتر
                </button>
                @if($search || $status)
                <a href="{{ route('orders.index', ['role' => $role]) }}" class="px-4 py-2.5 bg-surface-100 text-surface-600 rounded-xl text-sm font-medium hover:bg-surface-200 transition-colors">
                    پاک کردن
                </a>
                @endif
            </form>

            @if($orders->isEmpty())
                <!-- Empty State -->
                <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-soft border border-surface-200/60 py-16 px-6">
                    <div class="max-w-md mx-auto text-center">
                        <div class="w-24 h-24 bg-surface-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="material-symbols-outlined text-surface-400" style="font-size: 60px;">receipt_long</span>
                        </div>
                        <h3 class="text-xl font-bold text-surface-800 mb-2">
                            @if($role === 'buyer')
                                هنوز سفارشی ثبت نکرده‌اید
                            @else
                                هنوز سفارشی دریافت نکرده‌اید
                            @endif
                        </h3>
                        <p class="text-surface-500 mb-6">
                            @if($role === 'buyer')
                                برای خرید محصولات، به صفحه اصلی بروید و مزایده‌ها را مشاهده کنید.
                            @else
                                وقتی کاربران از شما خرید کنند، سفارشات اینجا نمایش داده می‌شود.
                            @endif
                        </p>
                        @if($role === 'buyer')
                            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 btn-primary-dyn px-6 py-3 rounded-2xl font-bold shadow-lg">
                                <span class="material-symbols-outlined">home</span>
                                رفتن به صفحه اصلی
                            </a>
                        @endif
                    </div>
                </div>
            @else
                <!-- Orders List -->
                <div class="space-y-4">
                    @foreach($orders as $order)
                        <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-soft border border-surface-200/60 hover:shadow-medium hover:-translate-y-0.5 transition-all">
                            <div class="p-6">
                                <!-- Order Header -->
                                <div class="flex items-center justify-between mb-4 pb-4 border-b border-surface-200/60">
                                    <div class="flex items-center space-x-4 space-x-reverse">
                                        <div>
                                            <h3 class="text-lg font-bold text-surface-800">
                                                سفارش #{{ $order->order_number }}
                                            </h3>
                                            <p class="text-sm text-surface-500 mt-1 flex items-center gap-1">
                                                <span class="material-symbols-outlined text-sm">schedule</span>
                                                {{ \Morilog\Jalali\Jalalian::fromDateTime($order->created_at)->format('Y/m/d H:i') }}
                                            </p>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-center space-x-3 space-x-reverse">
                                        <!-- Status Badge -->
                                        @php
                                            $statusConfig = [
                                                'pending' => ['text' => 'در انتظار پردازش', 'class' => 'bg-amber-50 text-amber-700 border border-amber-200/60'],
                                                'processing' => ['text' => 'در حال پردازش', 'class' => 'bg-primary-dyn-8 text-primary-dyn border border-primary-dyn-15'],
                                                'shipped' => ['text' => 'ارسال شده', 'class' => 'bg-violet-50 text-violet-700 border border-violet-200/60'],
                                                'delivered' => ['text' => 'تحویل داده شده', 'class' => 'bg-emerald-50 text-emerald-700 border border-emerald-200/60'],
                                                'cancelled' => ['text' => 'لغو شده', 'class' => 'bg-rose-50 text-rose-700 border border-rose-200/60'],
                                            ];
                                            $status = $statusConfig[$order->status] ?? ['text' => $order->status, 'class' => 'bg-surface-100 text-surface-800 border border-surface-200/60'];
                                        @endphp
                                        <span class="px-3 py-1 rounded-xl text-sm font-medium {{ $status['class'] }}">
                                            {{ $status['text'] }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Order Info -->
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-primary-dyn-8 rounded-xl flex items-center justify-center ml-3">
                                            <span class="material-symbols-outlined text-primary-dyn">person</span>
                                        </div>
                                        <div>
                                            <p class="text-xs text-surface-500">
                                                @if($role === 'buyer')
                                                    فروشنده
                                                @else
                                                    خریدار
                                                @endif
                                            </p>
                                            <p class="text-sm font-medium text-surface-800">
                                                @if($role === 'buyer')
                                                    {{ $order->seller->name }}
                                                @else
                                                    {{ $order->buyer->name }}
                                                @endif
                                            </p>
                                        </div>
                                    </div>

                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center ml-3">
                                            <span class="material-symbols-outlined text-emerald-600">inventory_2</span>
                                        </div>
                                        <div>
                                            <p class="text-xs text-surface-500">تعداد اقلام</p>
                                            <p class="text-sm font-medium text-surface-800">@persian($order->items->count()) مورد</p>
                                        </div>
                                    </div>

                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-violet-50 rounded-xl flex items-center justify-center ml-3">
                                            <span class="material-symbols-outlined text-violet-600">payments</span>
                                        </div>
                                        <div>
                                            <p class="text-xs text-surface-500">مبلغ کل</p>
                                            <p class="text-sm font-bold text-surface-800">@persian(number_format($order->total)) تومان</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Order Items Preview -->
                                <div class="bg-surface-50/80 rounded-2xl p-4 mb-4">
                                    <div class="space-y-2">
                                        @foreach($order->items->take(2) as $item)
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center">
                                                    @if($item->listing->images->isNotEmpty())
                                                        <img src="{{ url('storage/' . $item->listing->images->first()->file_path) }}" 
                                                             alt="{{ $item->listing->title }}"
                                                             class="w-12 h-12 object-cover rounded-xl ml-3">
                                                    @else
                                                        <div class="w-12 h-12 bg-surface-200 rounded-xl ml-3 flex items-center justify-center">
                                                            <span class="material-symbols-outlined text-surface-400">image</span>
                                                        </div>
                                                    @endif
                                                    <div>
                                                        <p class="text-sm font-medium text-surface-800">{{ $item->listing->title }}</p>
                                                        <p class="text-xs text-surface-500">تعداد: @persian($item->quantity)</p>
                                                    </div>
                                                </div>
                                                <p class="text-sm font-medium text-surface-800">@persian(number_format($item->subtotal)) تومان</p>
                                            </div>
                                        @endforeach
                                        
                                        @if($order->items->count() > 2)
                                            <p class="text-xs text-surface-500 text-center pt-2">
                                                و @persian($order->items->count() - 2) مورد دیگر...
                                            </p>
                                        @endif
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div class="flex items-center justify-between pt-4 border-t border-surface-200/60">
                                    <div class="flex items-center space-x-2 space-x-reverse">
                                        @if($order->tracking_number)
                                            <span class="text-sm text-surface-600 flex items-center gap-1">
                                                <span class="material-symbols-outlined text-sm">local_shipping</span>
                                                کد رهگیری: <span class="font-medium">{{ $order->tracking_number }}</span>
                                            </span>
                                        @endif
                                    </div>
                                    
                                    <div class="flex items-center space-x-2 space-x-reverse">
                                        <a href="{{ route('orders.show', $order) }}" 
                                           class="px-4 py-2 btn-primary-dyn rounded-xl text-sm font-medium flex items-center gap-1 shadow-lg">
                                            <span class="material-symbols-outlined text-lg">visibility</span>
                                            مشاهده جزئیات
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
    </div>
@endsection