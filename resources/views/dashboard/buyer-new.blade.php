@extends('layouts.seller')
@section('page-title', 'داشبورد خریدار')
@section('page-subtitle', 'خوش آمدید، ' . auth()->user()->name . ' عزیز')

@section('slot')

{{-- Seller Request Status --}}
@if(in_array(auth()->user()->seller_status, ['none', 'rejected']))
<div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-soft border border-surface-200/60 p-6 mb-6">
    <div class="flex items-center gap-4">
        <div class="w-14 h-14 bg-primary-dyn-8 rounded-2xl flex items-center justify-center flex-shrink-0">
            <span class="material-symbols-outlined text-primary-dyn text-3xl">store</span>
        </div>
        <div class="flex-1">
            <h3 class="text-lg font-bold text-surface-900">فروشنده شوید</h3>
            @if(auth()->user()->seller_status === 'rejected')
                <p class="text-sm text-rose-600 mt-1">
                    <span class="font-bold">درخواست شما رد شد:</span>
                    {{ auth()->user()->seller_rejection_reason ?? 'اطلاعات کافی نبود' }}
                </p>
                <a href="{{ route('seller-request.create') }}" class="inline-flex items-center gap-2 mt-3 px-5 py-2.5 btn-primary-dyn rounded-xl text-sm font-bold">
                    <span class="material-symbols-outlined text-lg">refresh</span>
                    درخواست مجدد
                </a>
            @else
                <p class="text-sm text-surface-600 mt-1">با فروش محصولات، کسب‌وکار خود را گسترش دهید</p>
                <a href="{{ route('seller-request.create') }}" class="inline-flex items-center gap-2 mt-3 px-5 py-2.5 btn-primary-dyn rounded-xl text-sm font-bold">
                    <span class="material-symbols-outlined text-lg">store</span>
                    درخواست فروشندگی
                </a>
            @endif
        </div>
    </div>
</div>
@elseif(auth()->user()->seller_status === 'pending')
<div class="bg-amber-50 border border-amber-200/60 rounded-3xl p-6 mb-6">
    <div class="flex items-center gap-4">
        <div class="w-14 h-14 bg-amber-100 rounded-2xl flex items-center justify-center flex-shrink-0">
            <span class="material-symbols-outlined text-amber-600 text-3xl">hourglass_top</span>
        </div>
        <div class="flex-1">
            <h3 class="text-lg font-bold text-amber-800">درخواست در حال بررسی</h3>
            <p class="text-sm text-amber-700 mt-1">درخواست فروشندگی شما در حال بررسی می‌باشد. پس از تایید، دسترسی‌های فروشنده فعال خواهد شد.</p>
        </div>
    </div>
</div>
@endif

<!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Active Bids -->
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-2xl p-6 shadow-lg">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                            <span class="material-symbols-outlined text-3xl">gavel</span>
                        </div>
                        <span class="text-3xl font-black">{{ \App\Services\PersianNumberService::convertToPersian($activeBidsCount ?? 0) }}</span>
                    </div>
                    <h3 class="text-sm font-medium opacity-90">پیشنهادات فعال</h3>
                    <p class="text-xs opacity-75 mt-1">مزایده‌هایی که شرکت کرده‌اید</p>
                </div>

                <!-- Won Auctions -->
                <div class="bg-gradient-to-br from-green-500 to-emerald-600 text-white rounded-2xl p-6 shadow-lg">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                            <span class="material-symbols-outlined text-3xl">emoji_events</span>
                        </div>
                        <span class="text-3xl font-black">{{ \App\Services\PersianNumberService::convertToPersian($wonAuctionsCount ?? 0) }}</span>
                    </div>
                    <h3 class="text-sm font-medium opacity-90">مزایده‌های برنده شده</h3>
                    <p class="text-xs opacity-75 mt-1">تعداد مزایده‌های موفق</p>
                </div>

                <!-- Total Orders -->
                <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-2xl p-6 shadow-lg">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                            <span class="material-symbols-outlined text-3xl">shopping_bag</span>
                        </div>
                        <span class="text-3xl font-black">{{ \App\Services\PersianNumberService::convertToPersian($totalOrdersCount ?? 0) }}</span>
                    </div>
                    <h3 class="text-sm font-medium opacity-90">کل سفارشات</h3>
                    <p class="text-xs opacity-75 mt-1">تعداد کل خریدها</p>
                </div>

                <!-- Wallet Balance -->
                <div class="bg-gradient-to-br from-amber-500 to-orange-600 text-white rounded-2xl p-6 shadow-lg">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                            <span class="material-symbols-outlined text-3xl">account_balance_wallet</span>
                        </div>
                        <span class="text-2xl font-black">{{ \App\Services\PersianNumberService::convertToPersian(number_format(auth()->user()->wallet->balance ?? 0)) }}</span>
                    </div>
                    <h3 class="text-sm font-medium opacity-90">موجودی کیف پول</h3>
                    <p class="text-xs opacity-75 mt-1">تومان</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left Column -->
                <div class="lg:col-span-2 space-y-8">
                    <!-- Active Auctions -->
                    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">مزایده‌های فعال من</h3>
                                <p class="text-sm text-gray-500 mt-1">مزایده‌هایی که در آن‌ها شرکت کرده‌اید</p>
                            </div>
                            <a href="{{ route('listings.index') }}" class="text-sm font-medium text-primary hover:text-blue-700 flex items-center gap-1">
                                <span>مشاهده همه</span>
                                <span class="material-symbols-outlined text-lg">arrow_back</span>
                            </a>
                        </div>
                        <div class="p-6">
                            @forelse($myActiveBids ?? [] as $bid)
                                <div class="flex items-center gap-4 p-4 hover:bg-gray-50 rounded-xl transition-colors mb-4 last:mb-0">
                                    <img src="{{ $bid->listing->images->first()?->url ?? '/images/placeholder.jpg' }}" 
                                         alt="{{ $bid->listing->title }}" 
                                         class="w-20 h-20 object-cover rounded-lg">
                                    <div class="flex-1 min-w-0">
                                        <h4 class="font-bold text-gray-900 truncate">{{ $bid->listing->title }}</h4>
                                        <p class="text-sm text-gray-500 mt-1">پیشنهاد شما: {{ \App\Services\PersianNumberService::convertToPersian(number_format($bid->amount)) }} تومان</p>
                                        <p class="text-xs text-gray-400 mt-1">{{ $bid->created_at->diffForHumans() }}</p>
                                    </div>
                                    <a href="{{ route('listings.show', $bid->listing) }}" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium">
                                        مشاهده
                                    </a>
                                </div>
                            @empty
                                <div class="text-center py-12">
                                    <span class="material-symbols-outlined text-gray-300 text-6xl">gavel</span>
                                    <p class="text-gray-500 mt-4">هنوز در هیچ مزایده‌ای شرکت نکرده‌اید</p>
                                    <a href="{{ route('listings.index') }}" class="inline-block mt-4 px-6 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 transition-colors">
                                        مشاهده مزایده‌ها
                                    </a>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Recent Orders -->
                    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">سفارشات اخیر</h3>
                                <p class="text-sm text-gray-500 mt-1">آخرین خریدهای شما</p>
                            </div>
                            <a href="{{ route('orders.index') }}" class="text-sm font-medium text-primary hover:text-blue-700 flex items-center gap-1">
                                <span>مشاهده همه</span>
                                <span class="material-symbols-outlined text-lg">arrow_back</span>
                            </a>
                        </div>
                        <div class="p-6">
                            @forelse($recentOrders ?? [] as $order)
                                <div class="flex items-center gap-4 p-4 hover:bg-gray-50 rounded-xl transition-colors mb-4 last:mb-0">
                                    <div class="w-12 h-12 rounded-full bg-{{ $order->status === 'completed' ? 'green' : ($order->status === 'pending' ? 'yellow' : 'gray') }}-100 flex items-center justify-center">
                                        <span class="material-symbols-outlined text-{{ $order->status === 'completed' ? 'green' : ($order->status === 'pending' ? 'yellow' : 'gray') }}-600">shopping_bag</span>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h4 class="font-bold text-gray-900">سفارش #{{ \App\Services\PersianNumberService::convertToPersian($order->id) }}</h4>
                                        <p class="text-sm text-gray-500 mt-1">{{ \App\Services\PersianNumberService::convertToPersian(number_format($order->total ?? $order->total_amount ?? 0)) }} تومان</p>
                                        <p class="text-xs text-gray-400 mt-1">{{ $order->created_at->diffForHumans() }}</p>
                                    </div>
                                    <a href="{{ route('orders.show', $order) }}" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors text-sm font-medium">
                                        جزئیات
                                    </a>
                                </div>
                            @empty
                                <div class="text-center py-12">
                                    <span class="material-symbols-outlined text-gray-300 text-6xl">shopping_bag</span>
                                    <p class="text-gray-500 mt-4">هنوز سفارشی ثبت نکرده‌اید</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="space-y-8">

                </div>
            </div>
        </div>
@endsection
