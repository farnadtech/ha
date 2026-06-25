@extends('layouts.admin')

@section('title', 'حسابداری')

@section('content')
<div class="container mx-auto px-2 sm:px-4 py-6 sm:py-8 max-w-[1600px]">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
        <div>
            <h1 class="text-2xl lg:text-3xl font-bold text-surface-900">پنل حسابداری</h1>
            <p class="text-sm text-surface-500 mt-1">داشبورد مالی مرکزی پلتفرم</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.accounting.export', ['type' => 'transactions']) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 text-white text-sm rounded-xl hover:bg-emerald-700 transition-colors">
                <span class="material-symbols-outlined text-[18px]">download</span>
                خروجی تراکنش‌ها
            </a>
            <a href="{{ route('admin.accounting.export', ['type' => 'orders']) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white text-sm rounded-xl hover:bg-blue-700 transition-colors">
                <span class="material-symbols-outlined text-[18px]">download</span>
                خروجی سفارشات
            </a>
            <a href="{{ route('admin.accounting.export', ['type' => 'revenue']) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-purple-600 text-white text-sm rounded-xl hover:bg-purple-700 transition-colors">
                <span class="material-symbols-outlined text-[18px]">download</span>
                خروجی درآمدها
            </a>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════
         SECTION 1: Financial Summary
         ═══════════════════════════════════════════════════════════════ --}}
    <div class="mb-8">
        <h2 class="text-lg font-bold text-surface-900 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-primary-dyn">summary</span>
            خلاصه مالی کل پلتفرم
        </h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4">
            {{-- Total Turnover --}}
            <div class="bg-gradient-to-br from-blue-500 to-blue-700 rounded-2xl p-4 text-white shadow-lg">
                <p class="text-blue-100 text-xs mb-1">کل گردش مالی</p>
                <p class="text-lg sm:text-xl font-bold">@persian(number_format($summary['total_turnover']))</p>
                <p class="text-blue-200 text-[10px] mt-1">تومان</p>
            </div>
            {{-- Real Revenue --}}
            <div class="bg-gradient-to-br from-emerald-500 to-emerald-700 rounded-2xl p-4 text-white shadow-lg">
                <p class="text-emerald-100 text-xs mb-1">درآمد واقعی شرکت</p>
                <p class="text-lg sm:text-xl font-bold">@persian(number_format($summary['real_revenue']))</p>
                <p class="text-emerald-200 text-[10px] mt-1">تومان</p>
            </div>
            {{-- Total Debt --}}
            <div class="bg-gradient-to-br from-rose-500 to-rose-700 rounded-2xl p-4 text-white shadow-lg">
                <p class="text-rose-100 text-xs mb-1">کل بدهی به کاربران</p>
                <p class="text-lg sm:text-xl font-bold">@persian(number_format($summary['total_debt_to_users']))</p>
                <p class="text-rose-200 text-[10px] mt-1">تومان</p>
            </div>
            {{-- User Wallets --}}
            <div class="bg-white rounded-2xl p-4 border border-surface-200 shadow-sm">
                <p class="text-surface-500 text-xs mb-1">موجودی کیف پول کاربران</p>
                <p class="text-lg sm:text-xl font-bold text-surface-900">@persian(number_format($summary['user_wallet_balance']))</p>
                <p class="text-surface-400 text-[10px] mt-1">تومان</p>
            </div>
            {{-- Active Deposits --}}
            <div class="bg-white rounded-2xl p-4 border border-surface-200 shadow-sm">
                <p class="text-surface-500 text-xs mb-1">سپرده‌های فعال مزایده</p>
                <p class="text-lg sm:text-xl font-bold text-surface-900">@persian(number_format($summary['active_deposits']))</p>
                <p class="text-surface-400 text-[10px] mt-1">تومان</p>
            </div>
            {{-- Gateway Fees --}}
            <div class="bg-white rounded-2xl p-4 border border-surface-200 shadow-sm">
                <p class="text-surface-500 text-xs mb-1">کارمزد پرداختی به درگاه</p>
                <p class="text-lg sm:text-xl font-bold text-surface-900">@persian(number_format($summary['gateway_fees']))</p>
                <p class="text-surface-400 text-[10px] mt-1">تومان</p>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════
         SECTION 2: Company Revenue
         ═══════════════════════════════════════════════════════════════ --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded-2xl border border-surface-200 shadow-sm p-5">
            <h2 class="text-lg font-bold text-surface-900 mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-emerald-600">payments</span>
                درآمدهای شرکت
            </h2>
            <div class="space-y-3">
                <div class="flex justify-between items-center py-2 border-b border-surface-100">
                    <span class="text-sm text-surface-600">درآمد کمیسیون مزایده</span>
                    <span class="font-bold text-surface-900">@persian(number_format($revenue['auction_commission'])) تومان</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-surface-100">
                    <span class="text-sm text-surface-600">درآمد کمیسیون خرید فوری</span>
                    <span class="font-bold text-surface-900">@persian(number_format($revenue['buy_now_commission'])) تومان</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-surface-100">
                    <span class="text-sm text-surface-600">درآمد ضبط سپرده</span>
                    <span class="font-bold text-surface-900">@persian(number_format($revenue['forfeited_deposits'])) تومان</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-surface-100">
                    <span class="text-sm text-surface-600">درآمد جریمه‌ها</span>
                    <span class="font-bold text-surface-900">@persian(number_format($revenue['penalties'])) تومان</span>
                </div>
                <div class="flex justify-between items-center py-3 bg-emerald-50 rounded-xl px-3 mt-2">
                    <span class="text-sm font-bold text-emerald-800">جمع کل درآمد</span>
                    <span class="font-bold text-emerald-800 text-lg">@persian(number_format($revenue['total'])) تومان</span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-surface-200 shadow-sm p-5">
            <h2 class="text-lg font-bold text-surface-900 mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-blue-600">calendar_month</span>
                درآمد بر اساس دوره زمانی
            </h2>
            <div class="space-y-3">
                <div class="flex justify-between items-center py-3 px-3 bg-blue-50 rounded-xl">
                    <span class="text-sm text-blue-800">درآمد امروز</span>
                    <span class="font-bold text-blue-800">@persian(number_format($revenue['today'])) تومان</span>
                </div>
                <div class="flex justify-between items-center py-3 px-3 bg-indigo-50 rounded-xl">
                    <span class="text-sm text-indigo-800">درآمد این هفته</span>
                    <span class="font-bold text-indigo-800">@persian(number_format($revenue['this_week'])) تومان</span>
                </div>
                <div class="flex justify-between items-center py-3 px-3 bg-purple-50 rounded-xl">
                    <span class="text-sm text-purple-800">درآمد این ماه</span>
                    <span class="font-bold text-purple-800">@persian(number_format($revenue['this_month'])) تومان</span>
                </div>
                <div class="flex justify-between items-center py-3 px-3 bg-emerald-50 rounded-xl">
                    <span class="text-sm text-emerald-800">درآمد کل</span>
                    <span class="font-bold text-emerald-800">@persian(number_format($revenue['all_time'])) تومان</span>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════
         SECTION 3: User Trust Funds
         ═══════════════════════════════════════════════════════════════ --}}
    <div class="mb-8">
        <h2 class="text-lg font-bold text-surface-900 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-amber-600">security</span>
            وضعیت وجوه امانی کاربران
        </h2>
        <div class="bg-gradient-to-r from-amber-50 to-orange-50 rounded-2xl border border-amber-200/60 p-5">
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                <div class="text-center">
                    <p class="text-xs text-surface-500 mb-1">موجودی کیف پول کاربران</p>
                    <p class="text-base font-bold text-surface-900">@persian(number_format($trustFunds['user_wallet_balance']))</p>
                    <p class="text-[10px] text-surface-400">تومان</p>
                </div>
                <div class="text-center">
                    <p class="text-xs text-surface-500 mb-1">سپرده‌های فعال مزایده</p>
                    <p class="text-base font-bold text-surface-900">@persian(number_format($trustFunds['active_deposits']))</p>
                    <p class="text-[10px] text-surface-400">تومان</p>
                </div>
                <div class="text-center">
                    <p class="text-xs text-surface-500 mb-1">سپرده آزاد شده ولی برداشت نشده</p>
                    <p class="text-base font-bold text-surface-900">@persian(number_format($trustFunds['released_not_withdrawn']))</p>
                    <p class="text-[10px] text-surface-400">تومان</p>
                </div>
                <div class="text-center">
                    <p class="text-xs text-surface-500 mb-1">سهم تسویه نشده فروشندگان</p>
                    <p class="text-base font-bold text-surface-900">@persian(number_format($trustFunds['seller_unsettled']))</p>
                    <p class="text-[10px] text-surface-400">تومان</p>
                </div>
                <div class="text-center">
                    <p class="text-xs text-surface-500 mb-1">برداشت‌های در انتظار پرداخت</p>
                    <p class="text-base font-bold text-surface-900">@persian(number_format($trustFunds['pending_withdrawals']))</p>
                    <p class="text-[10px] text-surface-400">تومان</p>
                </div>
                <div class="text-center bg-white/60 rounded-xl p-3">
                    <p class="text-xs text-amber-700 font-bold mb-1">جمع کل وجوه امانی</p>
                    <p class="text-lg font-black text-amber-800">@persian(number_format($trustFunds['total']))</p>
                    <p class="text-[10px] text-amber-600">تومان</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════
         SECTION 4: Auction Deposits Report
         ═══════════════════════════════════════════════════════════════ --}}
    <div class="mb-8">
        <h2 class="text-lg font-bold text-surface-900 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-violet-600">savings</span>
            گزارش مزایده‌ها و سپرده‌ها
        </h2>

        {{-- Deposit Stats --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-4">
            <div class="bg-white rounded-xl border border-surface-200 p-4 text-center">
                <p class="text-xs text-surface-500 mb-1">سپرده‌های فعال (تعداد)</p>
                <p class="text-xl font-bold text-blue-600">@persian($depositStats['active_count'])</p>
            </div>
            <div class="bg-white rounded-xl border border-surface-200 p-4 text-center">
                <p class="text-xs text-surface-500 mb-1">مبلغ کل سپرده‌های فعال</p>
                <p class="text-xl font-bold text-blue-600">@persian(number_format($depositStats['active_amount']))</p>
            </div>
            <div class="bg-white rounded-xl border border-surface-200 p-4 text-center">
                <p class="text-xs text-surface-500 mb-1">سپرده‌های ضبط شده (تعداد)</p>
                <p class="text-xl font-bold text-rose-600">@persian($depositStats['forfeited_count'])</p>
            </div>
            <div class="bg-white rounded-xl border border-surface-200 p-4 text-center">
                <p class="text-xs text-surface-500 mb-1">مبلغ کل سپرده‌های ضبط شده</p>
                <p class="text-xl font-bold text-rose-600">@persian(number_format($depositStats['forfeited_amount']))</p>
            </div>
        </div>

        {{-- Deposit Filter --}}
        <div class="flex flex-wrap gap-2 mb-3">
            <a href="{{ route('admin.accounting.index') }}" class="px-3 py-1.5 text-xs rounded-lg {{ !request('deposit_status') ? 'bg-primary-dyn text-white' : 'bg-surface-100 text-surface-600 hover:bg-surface-200' }}">همه</a>
            <a href="{{ route('admin.accounting.index', ['deposit_status' => 'frozen']) }}" class="px-3 py-1.5 text-xs rounded-lg {{ request('deposit_status') == 'frozen' ? 'bg-primary-dyn text-white' : 'bg-surface-100 text-surface-600 hover:bg-surface-200' }}">فعال</a>
            <a href="{{ route('admin.accounting.index', ['deposit_status' => 'released']) }}" class="px-3 py-1.5 text-xs rounded-lg {{ request('deposit_status') == 'released' ? 'bg-primary-dyn text-white' : 'bg-surface-100 text-surface-600 hover:bg-surface-200' }}">آزاد شده</a>
            <a href="{{ route('admin.accounting.index', ['deposit_status' => 'forfeited']) }}" class="px-3 py-1.5 text-xs rounded-lg {{ request('deposit_status') == 'forfeited' ? 'bg-primary-dyn text-white' : 'bg-surface-100 text-surface-600 hover:bg-surface-200' }}">ضبط شده</a>
            <a href="{{ route('admin.accounting.index', ['deposit_status' => 'applied']) }}" class="px-3 py-1.5 text-xs rounded-lg {{ request('deposit_status') == 'applied' ? 'bg-primary-dyn text-white' : 'bg-surface-100 text-surface-600 hover:bg-surface-200' }}">تبدیل به پرداخت</a>
            <a href="{{ route('admin.accounting.export', ['type' => 'deposits', 'deposit_status' => request('deposit_status')]) }}" class="mr-auto px-3 py-1.5 text-xs rounded-lg bg-emerald-100 text-emerald-700 hover:bg-emerald-200">
                <span class="material-symbols-outlined text-[14px] align-middle">download</span> خروجی
            </a>
        </div>

        {{-- Deposit Table --}}
        <div class="bg-white rounded-2xl border border-surface-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-surface-50 border-b border-surface-200">
                        <tr>
                            <th class="px-4 py-3 text-right text-xs font-bold text-surface-500">شناسه مزایده</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-surface-500">کاربر</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-surface-500">مبلغ سپرده</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-surface-500">وضعیت</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-100">
                        @forelse($deposits as $deposit)
                        <tr class="hover:bg-surface-50 transition-colors">
                            <td class="px-4 py-3 text-surface-800">{{ $deposit->listing->title ?? '-' }}</td>
                            <td class="px-4 py-3 text-surface-800">{{ $deposit->user->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-surface-800 font-medium">@persian(number_format($deposit->deposit_amount)) تومان</td>
                            <td class="px-4 py-3">
                                @php
                                    $depositStatusLabel = match($deposit->deposit_status) {
                                        'paid', 'frozen' => 'فعال',
                                        'released' => 'آزاد شده',
                                        'forfeited' => 'ضبط شده',
                                        'applied' => 'تبدیل به پرداخت',
                                        default => $deposit->deposit_status,
                                    };
                                    $depositStatusColor = match($deposit->deposit_status) {
                                        'paid', 'frozen' => 'blue',
                                        'released' => 'green',
                                        'forfeited' => 'rose',
                                        'applied' => 'purple',
                                        default => 'gray',
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-{{ $depositStatusColor }}-100 text-{{ $depositStatusColor }}-700">{{ $depositStatusLabel }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="px-4 py-8 text-center text-surface-400">سپرده‌ای یافت نشد</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($deposits->hasPages())
            <div class="px-4 py-3 border-t border-surface-100">
                {{ $deposits->appends(request()->query())->links() }}
            </div>
            @endif
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════
         SECTION 5: Orders Report
         ═══════════════════════════════════════════════════════════════ --}}
    <div class="mb-8">
        <h2 class="text-lg font-bold text-surface-900 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-cyan-600">shopping_bag</span>
            گزارش سفارش‌ها و معاملات
        </h2>

        {{-- Order Stats --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-4">
            <div class="bg-white rounded-xl border border-surface-200 p-4 text-center">
                <p class="text-xs text-surface-500 mb-1">تعداد کل معاملات</p>
                <p class="text-xl font-bold text-surface-900">@persian($orderStats['total_orders'])</p>
            </div>
            <div class="bg-white rounded-xl border border-surface-200 p-4 text-center">
                <p class="text-xs text-surface-500 mb-1">ارزش کل معاملات (GMV)</p>
                <p class="text-xl font-bold text-blue-600">@persian(number_format($orderStats['gmv']))</p>
            </div>
            <div class="bg-white rounded-xl border border-surface-200 p-4 text-center">
                <p class="text-xs text-surface-500 mb-1">میانگین مبلغ معامله</p>
                <p class="text-xl font-bold text-surface-900">@persian(number_format($orderStats['average_amount']))</p>
            </div>
            <div class="bg-white rounded-xl border border-surface-200 p-4 text-center">
                <p class="text-xs text-surface-500 mb-1">مجموع کمیسیون پلتفرم</p>
                <p class="text-xl font-bold text-emerald-600">@persian(number_format($orderStats['total_commission']))</p>
            </div>
        </div>

        {{-- Order Filter --}}
        <div class="flex flex-wrap gap-2 mb-3">
            <a href="{{ route('admin.accounting.index') }}" class="px-3 py-1.5 text-xs rounded-lg {{ !request('order_status') ? 'bg-primary-dyn text-white' : 'bg-surface-100 text-surface-600 hover:bg-surface-200' }}">همه</a>
            <a href="{{ route('admin.accounting.index', ['order_status' => 'pending']) }}" class="px-3 py-1.5 text-xs rounded-lg {{ request('order_status') == 'pending' ? 'bg-primary-dyn text-white' : 'bg-surface-100 text-surface-600 hover:bg-surface-200' }}">در انتظار پرداخت</a>
            <a href="{{ route('admin.accounting.index', ['order_status' => 'paid']) }}" class="px-3 py-1.5 text-xs rounded-lg {{ request('order_status') == 'paid' ? 'bg-primary-dyn text-white' : 'bg-surface-100 text-surface-600 hover:bg-surface-200' }}">پرداخت شده</a>
            <a href="{{ route('admin.accounting.index', ['order_status' => 'shipped']) }}" class="px-3 py-1.5 text-xs rounded-lg {{ request('order_status') == 'shipped' ? 'bg-primary-dyn text-white' : 'bg-surface-100 text-surface-600 hover:bg-surface-200' }}">ارسال شده</a>
            <a href="{{ route('admin.accounting.index', ['order_status' => 'completed']) }}" class="px-3 py-1.5 text-xs rounded-lg {{ request('order_status') == 'completed' ? 'bg-primary-dyn text-white' : 'bg-surface-100 text-surface-600 hover:bg-surface-200' }}">تکمیل شده</a>
            <a href="{{ route('admin.accounting.index', ['order_status' => 'cancelled']) }}" class="px-3 py-1.5 text-xs rounded-lg {{ request('order_status') == 'cancelled' ? 'bg-primary-dyn text-white' : 'bg-surface-100 text-surface-600 hover:bg-surface-200' }}">لغو شده</a>
        </div>

        {{-- Order Table --}}
        <div class="bg-white rounded-2xl border border-surface-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-surface-50 border-b border-surface-200">
                        <tr>
                            <th class="px-4 py-3 text-right text-xs font-bold text-surface-500">شناسه سفارش</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-surface-500">خریدار</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-surface-500">فروشنده</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-surface-500">قیمت نهایی</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-surface-500">وضعیت</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-surface-500">تاریخ</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-100">
                        @forelse($orders as $order)
                        <tr class="hover:bg-surface-50 transition-colors">
                            <td class="px-4 py-3 text-surface-800 font-medium">{{ $order->order_number }}</td>
                            <td class="px-4 py-3 text-surface-800">{{ $order->buyer->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-surface-800">{{ $order->seller->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-surface-800 font-medium">@persian(number_format($order->total)) تومان</td>
                            <td class="px-4 py-3">
                                @php
                                    $orderStatusColor = match($order->status) {
                                        'pending' => 'yellow',
                                        'paid', 'processing' => 'blue',
                                        'shipped', 'delivered' => 'green',
                                        'completed' => 'emerald',
                                        'cancelled', 'refunded' => 'rose',
                                        default => 'gray',
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-{{ $orderStatusColor }}-100 text-{{ $orderStatusColor }}-700">{{ $order->status_label }}</span>
                            </td>
                            <td class="px-4 py-3 text-surface-500 text-xs">
                                {{ $order->created_at ? \Morilog\Jalali\Jalalian::fromCarbon($order->created_at)->format('Y/m/d') : '-' }}
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-surface-400">سفارشی یافت نشد</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($orders->hasPages())
            <div class="px-4 py-3 border-t border-surface-100">
                {{ $orders->appends(request()->query())->links() }}
            </div>
            @endif
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════
         SECTION 6: Seller Settlements
         ═══════════════════════════════════════════════════════════════ --}}
    <div class="mb-8">
        <h2 class="text-lg font-bold text-surface-900 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-teal-600">account_balance_wallet</span>
            گزارش تسویه فروشندگان
        </h2>

        {{-- Withdrawal Stats --}}
        <div class="grid grid-cols-3 gap-3 mb-4">
            <div class="bg-white rounded-xl border border-surface-200 p-4 text-center">
                <p class="text-xs text-surface-500 mb-1">کل مبلغ تسویه شده</p>
                <p class="text-xl font-bold text-emerald-600">@persian(number_format($withdrawalStats['total_settled']))</p>
            </div>
            <div class="bg-white rounded-xl border border-surface-200 p-4 text-center">
                <p class="text-xs text-surface-500 mb-1">کل مبلغ در انتظار تسویه</p>
                <p class="text-xl font-bold text-amber-600">@persian(number_format($withdrawalStats['total_pending']))</p>
            </div>
            <div class="bg-white rounded-xl border border-surface-200 p-4 text-center">
                <p class="text-xs text-surface-500 mb-1">تعداد درخواست‌های باز</p>
                <p class="text-xl font-bold text-surface-900">@persian($withdrawalStats['open_requests'])</p>
            </div>
        </div>

        {{-- Withdrawal Filter --}}
        <div class="flex flex-wrap gap-2 mb-3">
            <a href="{{ route('admin.accounting.index') }}" class="px-3 py-1.5 text-xs rounded-lg {{ !request('withdrawal_status') ? 'bg-primary-dyn text-white' : 'bg-surface-100 text-surface-600 hover:bg-surface-200' }}">همه</a>
            <a href="{{ route('admin.accounting.index', ['withdrawal_status' => 'pending']) }}" class="px-3 py-1.5 text-xs rounded-lg {{ request('withdrawal_status') == 'pending' ? 'bg-primary-dyn text-white' : 'bg-surface-100 text-surface-600 hover:bg-surface-200' }}">در انتظار بررسی</a>
            <a href="{{ route('admin.accounting.index', ['withdrawal_status' => 'approved']) }}" class="px-3 py-1.5 text-xs rounded-lg {{ request('withdrawal_status') == 'approved' ? 'bg-primary-dyn text-white' : 'bg-surface-100 text-surface-600 hover:bg-surface-200' }}">تأیید شده</a>
            <a href="{{ route('admin.accounting.index', ['withdrawal_status' => 'rejected']) }}" class="px-3 py-1.5 text-xs rounded-lg {{ request('withdrawal_status') == 'rejected' ? 'bg-primary-dyn text-white' : 'bg-surface-100 text-surface-600 hover:bg-surface-200' }}">رد شده</a>
            <a href="{{ route('admin.accounting.export', ['type' => 'withdrawals', 'withdrawal_status' => request('withdrawal_status')]) }}" class="mr-auto px-3 py-1.5 text-xs rounded-lg bg-emerald-100 text-emerald-700 hover:bg-emerald-200">
                <span class="material-symbols-outlined text-[14px] align-middle">download</span> خروجی
            </a>
        </div>

        {{-- Withdrawal Table --}}
        <div class="bg-white rounded-2xl border border-surface-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-surface-50 border-b border-surface-200">
                        <tr>
                            <th class="px-4 py-3 text-right text-xs font-bold text-surface-500">شناسه</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-surface-500">فروشنده</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-surface-500">مبلغ</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-surface-500">شماره شبا</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-surface-500">تاریخ</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-surface-500">وضعیت</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-100">
                        @forelse($withdrawals as $w)
                        <tr class="hover:bg-surface-50 transition-colors">
                            <td class="px-4 py-3 text-surface-800">@persian($w->id)</td>
                            <td class="px-4 py-3 text-surface-800">{{ $w->user->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-surface-800 font-medium">@persian(number_format($w->amount)) تومان</td>
                            <td class="px-4 py-3 text-surface-500 text-xs font-mono">@persian($w->sheba_number ?? '-') </td>
                            <td class="px-4 py-3 text-surface-500 text-xs">{{ $w->created_at ? \Morilog\Jalali\Jalalian::fromCarbon($w->created_at)->format('Y/m/d') : '-' }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-{{ $w->status_color }}-100 text-{{ $w->status_color }}-700">{{ $w->status_label }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-surface-400">درخواستی یافت نشد</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($withdrawals->hasPages())
            <div class="px-4 py-3 border-t border-surface-100">
                {{ $withdrawals->appends(request()->query())->links() }}
            </div>
            @endif
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════
         SECTION 7: Financial Transactions
         ═══════════════════════════════════════════════════════════════ --}}
    <div class="mb-8">
        <h2 class="text-lg font-bold text-surface-900 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-indigo-600">receipt_long</span>
            گزارش تراکنش‌های مالی
        </h2>

        {{-- Transaction Filters --}}
        <form method="GET" action="{{ route('admin.accounting.index') }}" class="bg-white rounded-2xl border border-surface-200 p-4 mb-4">
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
                <div>
                    <label class="block text-xs text-surface-500 mb-1">نوع تراکنش</label>
                    <select name="transaction_type" class="w-full px-3 py-2 border border-surface-200 rounded-xl text-sm bg-white">
                        <option value="">همه</option>
                        @foreach($transactionTypes as $key => $label)
                            <option value="{{ $key }}" {{ request('transaction_type') == $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-surface-500 mb-1">شناسه کاربر</label>
                    <input type="text" name="transaction_user_id" value="{{ request('transaction_user_id') }}" class="w-full px-3 py-2 border border-surface-200 rounded-xl text-sm" placeholder="ID کاربر">
                </div>
                <div>
                    <label class="block text-xs text-surface-500 mb-1">از تاریخ</label>
                    <input type="text" name="transaction_start_date" value="{{ request('transaction_start_date') }}" class="w-full px-3 py-2 border border-surface-200 rounded-xl text-sm" placeholder="1405/01/01">
                </div>
                <div>
                    <label class="block text-xs text-surface-500 mb-1">تا تاریخ</label>
                    <input type="text" name="transaction_end_date" value="{{ request('transaction_end_date') }}" class="w-full px-3 py-2 border border-surface-200 rounded-xl text-sm" placeholder="1405/12/29">
                </div>
                <div>
                    <label class="block text-xs text-surface-500 mb-1">شناسه مرجع</label>
                    <input type="text" name="transaction_reference_id" value="{{ request('transaction_reference_id') }}" class="w-full px-3 py-2 border border-surface-200 rounded-xl text-sm" placeholder="ID">
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="flex-1 px-4 py-2 btn-primary-dyn text-white rounded-xl text-sm">فیلتر</button>
                    <a href="{{ route('admin.accounting.export', ['type' => 'transactions', 'transaction_type' => request('transaction_type'), 'transaction_user_id' => request('transaction_user_id'), 'transaction_start_date' => request('transaction_start_date'), 'transaction_end_date' => request('transaction_end_date')]) }}" class="px-3 py-2 bg-emerald-600 text-white rounded-xl text-sm hover:bg-emerald-700">
                        <span class="material-symbols-outlined text-[18px]">download</span>
                    </a>
                </div>
            </div>
        </form>

        {{-- Transaction Table --}}
        <div class="bg-white rounded-2xl border border-surface-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-surface-50 border-b border-surface-200">
                        <tr>
                            <th class="px-4 py-3 text-right text-xs font-bold text-surface-500">شناسه</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-surface-500">کاربر</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-surface-500">نوع</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-surface-500">مبلغ</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-surface-500">موجودی قبل</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-surface-500">موجودی بعد</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-surface-500">مرجع</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-surface-500">تاریخ</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-100">
                        @forelse($transactions as $t)
                        <tr class="hover:bg-surface-50 transition-colors">
                            <td class="px-4 py-3 text-surface-800">@persian($t->id)</td>
                            <td class="px-4 py-3 text-surface-800">{{ $t->wallet->user->name ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-surface-100 text-surface-700">{{ $transactionTypes[$t->type] ?? $t->type }}</span>
                            </td>
                            <td class="px-4 py-3 font-medium {{ $t->amount >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">@persian(number_format($t->amount))</td>
                            <td class="px-4 py-3 text-surface-500">@persian(number_format($t->balance_before ?? 0))</td>
                            <td class="px-4 py-3 text-surface-500">@persian(number_format($t->balance_after ?? 0))</td>
                            <td class="px-4 py-3 text-surface-500 text-xs">{{ $t->reference_id ?? '-' }}</td>
                            <td class="px-4 py-3 text-surface-500 text-xs">{{ $t->created_at ? \Morilog\Jalali\Jalalian::fromCarbon($t->created_at)->format('Y/m/d H:i') : '-' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="8" class="px-4 py-8 text-center text-surface-400">تراکنشی یافت نشد</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($transactions->hasPages())
            <div class="px-4 py-3 border-t border-surface-100">
                {{ $transactions->appends(request()->query())->links() }}
            </div>
            @endif
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════
         SECTION 8: Escrow Funds Report
         ═══════════════════════════════════════════════════════════════ --}}
    <div class="mb-8">
        <h2 class="text-lg font-bold text-surface-900 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-orange-600">balance</span>
            گزارش وجوه امانی
        </h2>
        <div class="bg-gradient-to-r from-orange-50 to-amber-50 rounded-2xl border border-orange-200/60 p-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
                <div class="bg-white/70 rounded-xl p-4 text-center">
                    <p class="text-xs text-surface-500 mb-1">موجودی کیف پول کاربران</p>
                    <p class="text-lg font-bold text-surface-900">@persian(number_format($escrowFunds['user_wallets']))</p>
                </div>
                <div class="bg-white/70 rounded-xl p-4 text-center">
                    <p class="text-xs text-surface-500 mb-1">سپرده‌های فعال</p>
                    <p class="text-lg font-bold text-surface-900">@persian(number_format($escrowFunds['active_deposits']))</p>
                </div>
                <div class="bg-white/70 rounded-xl p-4 text-center">
                    <p class="text-xs text-surface-500 mb-1">بدهی به فروشندگان</p>
                    <p class="text-lg font-bold text-surface-900">@persian(number_format($escrowFunds['seller_debt']))</p>
                </div>
                <div class="bg-white/70 rounded-xl p-4 text-center">
                    <p class="text-xs text-surface-500 mb-1">برداشت‌های در انتظار</p>
                    <p class="text-lg font-bold text-surface-900">@persian(number_format($escrowFunds['pending_withdrawals']))</p>
                </div>
                <div class="bg-orange-100/80 rounded-xl p-4 text-center border-2 border-orange-300">
                    <p class="text-xs text-orange-700 font-bold mb-1">کل وجوه نگهداری شده</p>
                    <p class="text-xl font-black text-orange-800">@persian(number_format($escrowFunds['total']))</p>
                    <p class="text-[10px] text-orange-600">تومان</p>
                </div>
            </div>
            <div class="bg-white/50 rounded-xl p-4 text-sm text-surface-700 leading-relaxed">
                <strong>فرمول:</strong>
                کل وجوه نگهداری شده = موجودی کیف پول کاربران + سپرده‌های فعال + بدهی به فروشندگان + برداشت‌های در انتظار
                <br>
                <strong class="text-orange-700">این عدد نشان می‌دهد چه مقدار پول متعلق به کاربران است.</strong>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════
         SECTION 9: Export Reports
         ═══════════════════════════════════════════════════════════════ --}}
    <div class="mb-8">
        <h2 class="text-lg font-bold text-surface-900 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-green-600">file_download</span>
            خروجی گزارش‌ها
        </h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
            <a href="{{ route('admin.accounting.export', ['type' => 'transactions']) }}" class="bg-white rounded-2xl border border-surface-200 p-4 text-center hover:shadow-md transition-shadow group">
                <span class="material-symbols-outlined text-3xl text-indigo-500 mb-2 block group-hover:scale-110 transition-transform">receipt_long</span>
                <p class="text-sm font-medium text-surface-800">تراکنش‌ها</p>
                <p class="text-[10px] text-surface-400 mt-1">CSV / Excel</p>
            </a>
            <a href="{{ route('admin.accounting.export', ['type' => 'orders']) }}" class="bg-white rounded-2xl border border-surface-200 p-4 text-center hover:shadow-md transition-shadow group">
                <span class="material-symbols-outlined text-3xl text-cyan-500 mb-2 block group-hover:scale-110 transition-transform">shopping_bag</span>
                <p class="text-sm font-medium text-surface-800">سفارش‌ها</p>
                <p class="text-[10px] text-surface-400 mt-1">CSV / Excel</p>
            </a>
            <a href="{{ route('admin.accounting.export', ['type' => 'deposits']) }}" class="bg-white rounded-2xl border border-surface-200 p-4 text-center hover:shadow-md transition-shadow group">
                <span class="material-symbols-outlined text-3xl text-violet-500 mb-2 block group-hover:scale-110 transition-transform">savings</span>
                <p class="text-sm font-medium text-surface-800">سپرده‌ها</p>
                <p class="text-[10px] text-surface-400 mt-1">CSV / Excel</p>
            </a>
            <a href="{{ route('admin.accounting.export', ['type' => 'withdrawals']) }}" class="bg-white rounded-2xl border border-surface-200 p-4 text-center hover:shadow-md transition-shadow group">
                <span class="material-symbols-outlined text-3xl text-teal-500 mb-2 block group-hover:scale-110 transition-transform">account_balance</span>
                <p class="text-sm font-medium text-surface-800">تسویه‌ها</p>
                <p class="text-[10px] text-surface-400 mt-1">CSV / Excel</p>
            </a>
            <a href="{{ route('admin.accounting.export', ['type' => 'revenue']) }}" class="bg-white rounded-2xl border border-surface-200 p-4 text-center hover:shadow-md transition-shadow group">
                <span class="material-symbols-outlined text-3xl text-emerald-500 mb-2 block group-hover:scale-110 transition-transform">payments</span>
                <p class="text-sm font-medium text-surface-800">درآمدها</p>
                <p class="text-[10px] text-surface-400 mt-1">CSV / Excel</p>
            </a>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════
         SECTION 10: Financial Log
         ═══════════════════════════════════════════════════════════════ --}}
    <div class="mb-8">
        <h2 class="text-lg font-bold text-surface-900 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-gray-600">history</span>
            لاگ تغییرات مالی
        </h2>
        <div class="bg-white rounded-2xl border border-surface-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-surface-50 border-b border-surface-200">
                        <tr>
                            <th class="px-4 py-3 text-right text-xs font-bold text-surface-500">کاربر / ادمین</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-surface-500">عملیات</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-surface-500">مقدار تغییر</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-surface-500">زمان</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-surface-500">IP</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-100">
                        @forelse($financialLogs as $log)
                        <tr class="hover:bg-surface-50 transition-colors">
                            <td class="px-4 py-3 text-surface-800">{{ $log->user->name ?? 'سیستم' }}</td>
                            <td class="px-4 py-3 text-surface-800">{{ $log->action }}</td>
                            <td class="px-4 py-3 text-surface-800 font-medium">@persian(number_format($log->amount ?? 0)) تومان</td>
                            <td class="px-4 py-3 text-surface-500 text-xs">{{ $log->created_at ? \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($log->created_at))->format('Y/m/d H:i') : '-' }}</td>
                            <td class="px-4 py-3 text-surface-400 text-xs font-mono">{{ $log->ip_address ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-surface-400">لاگی ثبت نشده است</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if(method_exists($financialLogs, 'hasPages') && $financialLogs->hasPages())
            <div class="px-4 py-3 border-t border-surface-100">
                {{ $financialLogs->appends(request()->query())->links() }}
            </div>
            @endif
        </div>
    </div>

</div>
@endsection
