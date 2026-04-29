@extends('layouts.admin')

@section('title', 'تراکنش‌های پرداخت')
@section('header-title', 'تراکنش‌های پرداخت')
@section('header-subtitle', 'مدیریت و پیگیری تمام تراکنش‌های واریز کیف پول')

@push('styles')
<link href="{{ asset('css/persian-datepicker-package.css') }}" rel="stylesheet"/>
@endpush

@section('content')
<div class="p-4 sm:p-8 space-y-6">

    {{-- آمار کلی --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">کل تراکنش‌ها</p>
                    <p class="text-2xl font-bold text-gray-900">@persian($stats['total_transactions'])</p>
                </div>
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
                    <span class="material-symbols-outlined text-blue-600">receipt_long</span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">موفق</p>
                    <p class="text-2xl font-bold text-green-600">@persian($stats['completed_transactions'])</p>
                </div>
                <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center">
                    <span class="material-symbols-outlined text-green-600">check_circle</span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">در انتظار</p>
                    <p class="text-2xl font-bold text-yellow-600">@persian($stats['pending_transactions'])</p>
                </div>
                <div class="w-12 h-12 bg-yellow-50 rounded-xl flex items-center justify-center">
                    <span class="material-symbols-outlined text-yellow-600">pending</span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">ناموفق</p>
                    <p class="text-2xl font-bold text-red-600">@persian($stats['failed_transactions'])</p>
                </div>
                <div class="w-12 h-12 bg-red-50 rounded-xl flex items-center justify-center">
                    <span class="material-symbols-outlined text-red-600">cancel</span>
                </div>
            </div>
        </div>
    </div>

    {{-- آمار مالی --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl p-6 border-2 border-blue-100">
            <div class="flex items-center justify-between mb-3">
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
                    <span class="material-symbols-outlined text-blue-600 text-2xl">payments</span>
                </div>
            </div>
            <p class="text-sm text-gray-600 mb-1">مجموع واریز به کیف پول</p>
            <p class="text-2xl font-bold text-gray-900">@persian(number_format($stats['total_amount']))</p>
            <p class="text-xs text-gray-500 mt-1">تومان — مبلغی که به کیف پول اضافه شده</p>
        </div>

        <div class="bg-white rounded-2xl p-6 border-2 border-purple-100">
            <div class="flex items-center justify-between mb-3">
                <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center">
                    <span class="material-symbols-outlined text-purple-600 text-2xl">receipt</span>
                </div>
            </div>
            <p class="text-sm text-gray-600 mb-1">مجموع مالیات دریافتی</p>
            <p class="text-2xl font-bold text-gray-900">@persian(number_format($stats['total_tax']))</p>
            <p class="text-xs text-gray-500 mt-1">تومان — مالیات بر ارزش افزوده</p>
        </div>

        <div class="bg-white rounded-2xl p-6 border-2 border-green-100">
            <div class="flex items-center justify-between mb-3">
                <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center">
                    <span class="material-symbols-outlined text-green-600 text-2xl">account_balance_wallet</span>
                </div>
            </div>
            <p class="text-sm text-gray-600 mb-1">مجموع پرداخت کاربران</p>
            <p class="text-2xl font-bold text-gray-900">@persian(number_format($stats['total_final_amount']))</p>
            <p class="text-xs text-gray-500 mt-1">تومان — مبلغ واقعی پرداخت شده (شامل مالیات)</p>
        </div>
    </div>

    {{-- آمار درگاه‌ها --}}
    @if($stats['gateway_stats']->isNotEmpty())
    <div class="bg-white rounded-2xl p-6 border border-gray-100">
        <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined">analytics</span>
            آمار درگاه‌های پرداخت
        </h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($stats['gateway_stats'] as $gateway)
            @php
                $percentage = $stats['total_transactions'] > 0 ? round(($gateway->count / $stats['total_transactions']) * 100, 1) : 0;
            @endphp
            <div class="bg-gray-50 rounded-xl p-4 relative overflow-hidden">
                <div class="absolute bottom-0 left-0 right-0 h-1 bg-gray-200">
                    <div class="h-full bg-primary transition-all duration-500" style="width: {{ $percentage }}%"></div>
                </div>
                <p class="text-sm text-gray-600 mb-2 font-medium">{{ $gateway->gateway }}</p>
                <p class="text-xl font-bold text-gray-900">@persian($gateway->count) تراکنش</p>
                <p class="text-sm text-gray-500 mt-1">@persian(number_format($gateway->total)) تومان</p>
                <p class="text-xs text-primary mt-2 font-medium">@persian($percentage)% از کل</p>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- فیلترها --}}
    <div class="bg-white rounded-2xl p-6 border border-gray-100">
        <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">جستجو</label>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="نام، موبایل، شناسه تراکنش..."
                       class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">وضعیت</label>
                <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent">
                    <option value="">همه</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>موفق</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>در انتظار</option>
                    <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>ناموفق</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">درگاه</label>
                <select name="gateway" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent">
                    <option value="">همه</option>
                    @foreach($gateways as $gateway)
                    <option value="{{ $gateway->name }}" {{ request('gateway') == $gateway->name ? 'selected' : '' }}>
                        {{ $gateway->display_name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">از تاریخ</label>
                <input type="text" id="from_date" name="from_date" value="{{ request('from_date') }}"
                       placeholder="انتخاب تاریخ"
                       class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent cursor-pointer">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">تا تاریخ</label>
                <input type="text" id="to_date" name="to_date" value="{{ request('to_date') }}"
                       placeholder="انتخاب تاریخ"
                       class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent cursor-pointer">
            </div>

            <div class="sm:col-span-2 lg:col-span-5 flex gap-2">
                <button type="submit" class="px-6 py-2 bg-primary text-white rounded-xl hover:bg-primary/90 transition-colors flex items-center gap-2">
                    <span class="material-symbols-outlined text-[20px]">search</span>
                    جستجو
                </button>
                <a href="{{ route('admin.payment-transactions.index') }}" class="px-6 py-2 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-colors">
                    پاک کردن فیلترها
                </a>
                <a href="{{ route('admin.payment-transactions.export', request()->all()) }}" 
                   class="px-6 py-2 bg-green-600 text-white rounded-xl hover:bg-green-700 transition-colors flex items-center gap-2 mr-auto">
                    <span class="material-symbols-outlined text-[20px]">download</span>
                    خروجی CSV
                </a>
            </div>
        </form>
    </div>

    {{-- جدول تراکنش‌ها --}}
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-600 uppercase">شناسه</th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-600 uppercase">کاربر</th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-600 uppercase">مبلغ</th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-600 uppercase">مالیات</th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-600 uppercase">مبلغ نهایی</th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-600 uppercase">درگاه</th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-600 uppercase">کد پیگیری</th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-600 uppercase">وضعیت</th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-600 uppercase">تاریخ</th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-600 uppercase">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($transactions as $transaction)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4">
                            <span class="text-sm font-mono text-gray-900">#{{ $transaction->id }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $transaction->wallet->user->name }}</p>
                                <p class="text-xs text-gray-500">{{ $transaction->wallet->user->phone }}</p>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm font-medium text-gray-900">@persian(number_format($transaction->amount))</span>
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $taxPct = ($transaction->amount > 0 && $transaction->tax_amount > 0)
                                    ? round(($transaction->tax_amount / $transaction->amount) * 100, 1)
                                    : 0;
                            @endphp
                            <span class="text-sm text-gray-600" title="{{ $taxPct > 0 ? $taxPct . '%' : '' }}">
                                @persian(number_format($transaction->tax_amount))
                                @if($taxPct > 0)
                                    <span class="text-xs text-gray-400">({{ $taxPct }}%)</span>
                                @endif
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm font-bold text-gray-900">@persian(number_format($transaction->final_amount))</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm text-gray-700">{{ $transaction->gateway }}</span>
                        </td>
                        <td class="px-6 py-4">
                            @if($transaction->reference_id)
                                <span class="text-xs font-mono text-gray-700 bg-gray-100 px-2 py-1 rounded">{{ $transaction->reference_id }}</span>
                            @else
                                <span class="text-xs text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($transaction->status === 'completed')
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-green-50 text-green-700 text-xs font-medium rounded-lg">
                                    <span class="material-symbols-outlined text-[16px]">check_circle</span>
                                    موفق
                                </span>
                            @elseif($transaction->status === 'pending')
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-yellow-50 text-yellow-700 text-xs font-medium rounded-lg">
                                    <span class="material-symbols-outlined text-[16px]">pending</span>
                                    در انتظار
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-red-50 text-red-700 text-xs font-medium rounded-lg">
                                    <span class="material-symbols-outlined text-[16px]">cancel</span>
                                    ناموفق
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm text-gray-600">@jalali($transaction->created_at)</span>
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ route('admin.payment-transactions.show', $transaction->id) }}" 
                               class="inline-flex items-center gap-1 text-primary hover:text-primary/80 text-sm font-medium">
                                <span class="material-symbols-outlined text-[18px]">visibility</span>
                                جزئیات
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <span class="material-symbols-outlined text-5xl text-gray-300">receipt_long</span>
                                <p class="text-gray-500">تراکنشی یافت نشد</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($transactions->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $transactions->links('vendor.pagination.custom') }}
        </div>
        @endif
    </div>

</div>
@endsection

@push('scripts')
<script src="{{ asset('js/persian-datepicker-package.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var fromInput = document.getElementById('from_date');
    var toInput   = document.getElementById('to_date');

    new PersianDatePicker(fromInput, { timePicker: false, autoClose: true });
    new PersianDatePicker(toInput,   { timePicker: false, autoClose: true });

    // خروجی تقویم datetime-local هست، فقط بخش تاریخ رو نگه دار
    [fromInput, toInput].forEach(function(el) {
        el.addEventListener('change', function() {
            if (this.value && this.value.includes('T')) {
                this.value = this.value.split('T')[0];
            }
        });
    });
});
</script>
@endpush
