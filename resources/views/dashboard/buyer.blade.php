@extends('layouts.app')

@section('title', 'داشبورد خریدار')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8 space-y-8">
    <!-- Header -->
    <div class="mb-2">
        <h1 class="text-3xl font-black text-surface-900 mb-2">داشبورد خریدار</h1>
        <p class="text-surface-500">خوش آمدید، {{ auth()->user()->name }} عزیز 👋</p>
    </div>

    <!-- Become Seller Card -->
    @if(auth()->user()->seller_status === 'none')
        <div class="bg-gradient-to-br from-indigo-500 to-violet-600 text-white rounded-3xl shadow-xl-premium p-8 mb-8">
            <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="flex-1 text-center md:text-right">
                    <h2 class="text-3xl font-black mb-3">فروشنده شوید!</h2>
                    <p class="mb-6 text-lg opacity-90">با ثبت‌نام به عنوان فروشنده، محصولات خود را در پلتفرم ما به فروش برسانید و درآمد کسب کنید.</p>
                    <a href="{{ route('seller-request.create') }}" class="inline-flex items-center gap-2 bg-white text-indigo-600 px-8 py-4 rounded-2xl font-bold hover:bg-indigo-50 transition-all shadow-lg hover:shadow-xl hover:-translate-y-0.5">
                        <span class="material-symbols-outlined">storefront</span>
                        درخواست فروشندگی
                    </a>
                </div>
                <div class="hidden md:block">
                    <span class="material-symbols-outlined" style="font-size: 120px; opacity: 0.2;">storefront</span>
                </div>
            </div>
        </div>
    @elseif(auth()->user()->seller_status === 'pending')
        <div class="bg-gradient-to-br from-amber-50 to-yellow-50 border-2 border-amber-200/60 rounded-3xl p-8 mb-8 shadow-soft">
            <div class="flex flex-col md:flex-row items-center gap-6">
                <div class="w-16 h-16 bg-gradient-to-br from-amber-100 to-yellow-100 rounded-2xl flex items-center justify-center shrink-0 border border-amber-200/40">
                    <span class="material-symbols-outlined text-amber-600 text-4xl">schedule</span>
                </div>
                <div class="flex-1 text-center md:text-right">
                    <h3 class="text-2xl font-black text-amber-900 mb-2">درخواست فروشندگی در انتظار تایید</h3>
                    <p class="text-amber-800 text-lg">درخواست شما در حال بررسی است. پس از تایید مدیریت، می‌توانید محصولات خود را اضافه کنید.</p>
                </div>
                <a href="{{ route('seller-request.status') }}" class="inline-flex items-center gap-2 bg-amber-600 text-white px-6 py-3 rounded-2xl font-bold hover:bg-amber-700 transition-all shadow-md hover:shadow-lg hover:-translate-y-0.5 shrink-0">
                    <span class="material-symbols-outlined">visibility</span>
                    مشاهده وضعیت
                </a>
            </div>
        </div>
    @elseif(auth()->user()->seller_status === 'rejected')
        <div class="bg-gradient-to-br from-rose-50 to-orange-50 border-2 border-rose-200/60 rounded-3xl p-8 mb-8 shadow-soft">
            <div class="flex flex-col md:flex-row items-center gap-6">
                <div class="w-16 h-16 bg-gradient-to-br from-rose-100 to-orange-100 rounded-2xl flex items-center justify-center shrink-0 border border-rose-200/40">
                    <span class="material-symbols-outlined text-rose-600 text-4xl">cancel</span>
                </div>
                <div class="flex-1 text-center md:text-right">
                    <h3 class="text-2xl font-black text-rose-900 mb-2">درخواست فروشندگی رد شد</h3>
                    <p class="text-rose-800 mb-3">
                        <span class="font-bold">دلیل رد:</span> {{ auth()->user()->seller_rejection_reason ?? 'اطلاعات ارسالی کامل نبود' }}
                    </p>
                    <p class="text-rose-700">می‌توانید با رفع مشکلات، مجدداً درخواست فروشندگی دهید.</p>
                </div>
                <a href="{{ route('seller-request.create') }}" class="inline-flex items-center gap-2 bg-rose-600 text-white px-6 py-3 rounded-2xl font-bold hover:bg-rose-700 transition-all shadow-md hover:shadow-lg hover:-translate-y-0.5 shrink-0">
                    <span class="material-symbols-outlined">refresh</span>
                    درخواست مجدد
                </a>
            </div>
        </div>
    @elseif(auth()->user()->seller_status === 'suspended')
        <div class="bg-gradient-to-br from-orange-50 to-red-50 border-2 border-orange-200/60 rounded-3xl p-8 mb-8 shadow-soft">
            <div class="flex flex-col md:flex-row items-center gap-6">
                <div class="w-16 h-16 bg-gradient-to-br from-orange-100 to-red-100 rounded-2xl flex items-center justify-center shrink-0 border border-orange-200/40">
                    <span class="material-symbols-outlined text-orange-600 text-4xl">block</span>
                </div>
                <div class="flex-1 text-center md:text-right">
                    <h3 class="text-2xl font-black text-orange-900 mb-2">حساب فروشندگی شما تعلیق شده است</h3>
                    <p class="text-orange-800 mb-3">
                        <span class="font-bold">دلیل تعلیق:</span> {{ auth()->user()->seller_rejection_reason ?? 'نقض قوانین پلتفرم' }}
                    </p>
                    <p class="text-orange-700 mb-4">برای اطلاعات بیشتر با پشتیبانی تماس بگیرید.</p>
                    <a href="{{ route('seller-request.create') }}" class="inline-flex items-center gap-2 bg-orange-600 hover:bg-orange-700 text-white px-6 py-3 rounded-2xl font-bold transition-all shadow-md hover:shadow-lg hover:-translate-y-0.5">
                        <span class="material-symbols-outlined">refresh</span>
                        درخواست مجدد
                    </a>
                </div>
            </div>
        </div>
    @endif

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-soft border border-surface-200/60 p-6 hover:shadow-medium hover:-translate-y-0.5 transition-all">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-violet-50 to-purple-50 flex items-center justify-center shrink-0 border border-violet-100/40">
                    <span class="material-symbols-outlined text-violet-600 text-3xl">gavel</span>
                </div>
                <div>
                    <h3 class="text-sm text-surface-500 font-medium mb-1">مزایده‌های فعال</h3>
                    <p class="text-3xl font-black text-surface-900">@persian($stats['active_bids'] ?? 0)</p>
                </div>
            </div>
        </div>

        <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-soft border border-surface-200/60 p-6 hover:shadow-medium hover:-translate-y-0.5 transition-all">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-50 to-green-50 flex items-center justify-center shrink-0 border border-emerald-100/40">
                    <span class="material-symbols-outlined text-emerald-600 text-3xl">shopping_bag</span>
                </div>
                <div>
                    <h3 class="text-sm text-surface-500 font-medium mb-1">خریدهای اخیر</h3>
                    <p class="text-3xl font-black text-surface-900">@persian($stats['recent_purchases'] ?? 0)</p>
                </div>
            </div>
        </div>

        <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-soft border border-surface-200/60 p-6 hover:shadow-medium hover:-translate-y-0.5 transition-all">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-amber-50 to-orange-50 flex items-center justify-center shrink-0 border border-amber-100/40">
                    <span class="material-symbols-outlined text-amber-600 text-3xl">account_balance_wallet</span>
                </div>
                <div>
                    <h3 class="text-sm text-surface-500 font-medium mb-1">سپرده مسدود</h3>
                    <p class="text-2xl font-black text-surface-900">@price($stats['frozen_deposits'] ?? 0)</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Bids -->
    <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-soft border border-surface-200/60 p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-black text-surface-900">پیشنهادات فعال من</h2>
            <a href="{{ route('listings.index') }}" class="text-indigo-600 hover:text-indigo-700 font-semibold text-sm flex items-center gap-1">
                <span>مشاهده همه مزایده‌ها</span>
                <span class="material-symbols-outlined text-lg">arrow_back</span>
            </a>
        </div>
        <div class="space-y-4">
            @forelse($activeBids ?? [] as $bid)
                <div class="border border-surface-200/60 rounded-2xl p-5 hover:shadow-medium hover:border-indigo-200/60 hover:-translate-y-0.5 transition-all">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-surface-900 mb-3">{{ $bid->listing->title }}</h3>
                            <div class="flex flex-wrap gap-4 text-sm">
                                <div class="flex items-center gap-2">
                                    <span class="text-surface-500">پیشنهاد شما:</span>
                                    <span class="font-bold text-indigo-600">@price($bid->amount) تومان</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="text-surface-500">بالاترین پیشنهاد:</span>
                                    <span class="font-bold text-surface-900">@price($bid->listing->current_price) تومان</span>
                                </div>
                                @if($bid->listing->ends_at)
                                    <div class="flex items-center gap-2">
                                        <span class="material-symbols-outlined text-surface-400 text-sm">schedule</span>
                                        <span class="text-surface-600">پایان: {{ \Morilog\Jalali\Jalalian::fromDateTime($bid->listing->ends_at)->format('Y/m/d H:i') }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <a href="{{ route('listings.show', $bid->listing) }}" 
                           class="inline-flex items-center gap-2 bg-gradient-to-r from-indigo-500 to-violet-500 text-white px-6 py-3 rounded-2xl font-bold hover:shadow-md hover:-translate-y-0.5 transition-all shrink-0">
                            <span class="material-symbols-outlined">visibility</span>
                            مشاهده
                        </a>
                    </div>
                </div>
            @empty
                <div class="text-center py-12">
                    <span class="material-symbols-outlined text-surface-300 mb-4" style="font-size: 80px;">gavel</span>
                    <p class="text-surface-500 text-lg mb-4">شما در هیچ مزایده‌ای شرکت نکرده‌اید</p>
                    <a href="{{ route('listings.index') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-indigo-500 to-violet-500 text-white px-6 py-3 rounded-2xl font-bold hover:shadow-md hover:-translate-y-0.5 transition-all">
                        <span class="material-symbols-outlined">search</span>
                        مشاهده مزایده‌ها
                    </a>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-soft border border-surface-200/60 overflow-hidden">
        <div class="p-6 border-b border-surface-100">
            <h2 class="text-2xl font-black text-surface-900">سفارشات اخیر</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-right">
                <thead>
                    <tr class="bg-surface-50/80 border-b border-surface-100 text-xs text-surface-500 font-semibold">
                        <th class="px-6 py-4">شماره سفارش</th>
                        <th class="px-6 py-4">فروشنده</th>
                        <th class="px-6 py-4">مبلغ</th>
                        <th class="px-6 py-4 text-center">وضعیت</th>
                        <th class="px-6 py-4 text-center">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-100/60">
                    @forelse($recentOrders ?? [] as $order)
                        <tr class="hover:bg-surface-50/50 transition-colors">
                            <td class="px-6 py-4">
                                <span class="font-bold text-surface-900">#@persian($order->id)</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-surface-700">{{ $order->seller->name }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-bold text-surface-900">@price($order->total)</span>
                                <span class="text-xs text-surface-500">تومان</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($order->status === 'pending')
                                    <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-100/60">در انتظار پرداخت</span>
                                @elseif($order->status === 'paid')
                                    <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100/60">پرداخت شده</span>
                                @elseif($order->status === 'processing')
                                    <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-semibold bg-violet-50 text-violet-700 border border-violet-100/60">در حال پردازش</span>
                                @elseif($order->status === 'shipped')
                                    <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-semibold bg-sky-50 text-sky-700 border border-sky-100/60">ارسال شده</span>
                                @elseif($order->status === 'completed')
                                    <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100/60">تکمیل شده</span>
                                @elseif($order->status === 'cancelled')
                                    <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-100/60">لغو شده</span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-semibold {{ order_status_color($order->status) }}">
                                        {{ order_status_label($order->status) }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('orders.show', $order) }}" class="inline-flex items-center gap-1 text-indigo-600 hover:text-indigo-700 font-semibold text-sm">
                                    <span class="material-symbols-outlined text-lg">visibility</span>
                                    جزئیات
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <span class="material-symbols-outlined text-surface-300 mb-2" style="font-size: 60px;">receipt_long</span>
                                <p class="text-surface-500">هیچ سفارشی یافت نشد</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
