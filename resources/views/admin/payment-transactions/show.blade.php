@extends('layouts.admin')

@section('title', 'جزئیات تراکنش #' . $transaction->id)
@section('header-title', 'جزئیات تراکنش')
@section('header-subtitle', 'اطلاعات کامل تراکنش پرداخت')

@push('styles')
<style>
    .copy-btn {
        cursor: pointer;
        transition: all 0.2s;
    }
    .copy-btn:hover {
        transform: scale(1.1);
    }
    .copy-btn:active {
        transform: scale(0.95);
    }
</style>
@endpush

@section('content')
<div class="p-4 sm:p-8 space-y-6">

    {{-- دکمه بازگشت --}}
    <div>
        <a href="{{ route('admin.payment-transactions.index') }}" 
           class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-900 transition-colors">
            <span class="material-symbols-outlined">arrow_forward</span>
            <span>بازگشت به لیست تراکنش‌ها</span>
        </a>
    </div>

    {{-- وضعیت تراکنش --}}
    <div class="bg-white rounded-2xl p-6 border border-gray-100">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-900">وضعیت تراکنش</h2>
            @if($transaction->status === 'completed')
                <span class="inline-flex items-center gap-2 px-4 py-2 bg-green-50 text-green-700 text-sm font-bold rounded-xl">
                    <span class="material-symbols-outlined">check_circle</span>
                    پرداخت موفق
                </span>
            @elseif($transaction->status === 'pending')
                <span class="inline-flex items-center gap-2 px-4 py-2 bg-yellow-50 text-yellow-700 text-sm font-bold rounded-xl">
                    <span class="material-symbols-outlined">pending</span>
                    در انتظار تایید
                </span>
            @else
                <span class="inline-flex items-center gap-2 px-4 py-2 bg-red-50 text-red-700 text-sm font-bold rounded-xl">
                    <span class="material-symbols-outlined">cancel</span>
                    پرداخت ناموفق
                </span>
            @endif
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-4">
                <div>
                    <p class="text-sm text-gray-500 mb-1">شناسه تراکنش</p>
                    <p class="text-lg font-bold text-gray-900">#{{ $transaction->id }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 mb-1">تاریخ ایجاد</p>
                    <p class="text-base font-medium text-gray-900">@jalali($transaction->created_at)</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 mb-1">درگاه پرداخت</p>
                    <p class="text-base font-medium text-gray-900">{{ $transaction->gateway }}</p>
                </div>
            </div>

            <div class="space-y-4">
                <div>
                    <p class="text-sm text-gray-500 mb-1">شناسه تراکنش درگاه</p>
                    <div class="flex items-center gap-2">
                        <p class="text-base font-mono text-gray-900" id="transaction-id">{{ $transaction->transaction_id ?? '-' }}</p>
                        @if($transaction->transaction_id)
                        <button onclick="copyToClipboard('transaction-id')" class="copy-btn text-gray-400 hover:text-primary">
                            <span class="material-symbols-outlined text-[20px]">content_copy</span>
                        </button>
                        @endif
                    </div>
                </div>
                <div>
                    <p class="text-sm text-gray-500 mb-1">کد پیگیری</p>
                    <div class="flex items-center gap-2">
                        <p class="text-base font-mono text-gray-900" id="reference-id">{{ $transaction->reference_id ?? '-' }}</p>
                        @if($transaction->reference_id)
                        <button onclick="copyToClipboard('reference-id')" class="copy-btn text-gray-400 hover:text-primary">
                            <span class="material-symbols-outlined text-[20px]">content_copy</span>
                        </button>
                        @endif
                    </div>
                </div>
                <div>
                    <p class="text-sm text-gray-500 mb-1">توضیحات</p>
                    <p class="text-base text-gray-900">{{ $transaction->description ?? '-' }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- اطلاعات مالی --}}
    <div class="bg-white rounded-2xl p-6 border border-gray-100">
        <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
            <span class="material-symbols-outlined">payments</span>
            اطلاعات مالی
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-blue-50 rounded-xl p-4">
                <p class="text-sm text-blue-600 mb-2">مبلغ اصلی</p>
                <p class="text-2xl font-bold text-blue-900">@persian(number_format($transaction->amount))</p>
                <p class="text-xs text-blue-600 mt-1">تومان</p>
            </div>

            <div class="bg-purple-50 rounded-xl p-4">
                <p class="text-sm text-purple-600 mb-2">مالیات (9%)</p>
                <p class="text-2xl font-bold text-purple-900">@persian(number_format($transaction->tax_amount))</p>
                <p class="text-xs text-purple-600 mt-1">تومان</p>
            </div>

            <div class="bg-green-50 rounded-xl p-4">
                <p class="text-sm text-green-600 mb-2">مبلغ نهایی</p>
                <p class="text-2xl font-bold text-green-900">@persian(number_format($transaction->final_amount))</p>
                <p class="text-xs text-green-600 mt-1">تومان</p>
            </div>
        </div>

        <div class="mt-6 p-4 bg-gray-50 rounded-xl">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500 mb-1">موجودی قبل از تراکنش</p>
                    <p class="text-lg font-medium text-gray-900">@persian(number_format($transaction->balance_before)) تومان</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 mb-1">موجودی بعد از تراکنش</p>
                    <p class="text-lg font-medium text-gray-900">@persian(number_format($transaction->balance_after)) تومان</p>
                </div>
            </div>
        </div>
    </div>

    {{-- اطلاعات کاربر --}}
    <div class="bg-white rounded-2xl p-6 border border-gray-100">
        <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
            <span class="material-symbols-outlined">person</span>
            اطلاعات کاربر
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-4">
                <div>
                    <p class="text-sm text-gray-500 mb-1">نام کاربر</p>
                    <p class="text-base font-medium text-gray-900">{{ $transaction->wallet->user->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 mb-1">شماره موبایل</p>
                    <p class="text-base font-medium text-gray-900 dir-ltr text-right">{{ $transaction->wallet->user->phone }}</p>
                </div>
            </div>

            <div class="space-y-4">
                <div>
                    <p class="text-sm text-gray-500 mb-1">ایمیل</p>
                    <p class="text-base font-medium text-gray-900">{{ $transaction->wallet->user->email ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 mb-1">موجودی فعلی کیف پول</p>
                    <p class="text-base font-bold text-primary">@persian(number_format($transaction->wallet->balance)) تومان</p>
                </div>
            </div>
        </div>

        <div class="mt-6 flex gap-3">
            <a href="{{ route('admin.users.show', $transaction->wallet->user->id) }}" 
               class="inline-flex items-center gap-2 px-4 py-2 bg-primary text-white rounded-xl hover:bg-primary/90 transition-colors">
                <span class="material-symbols-outlined text-[20px]">person</span>
                مشاهده پروفایل کاربر
            </a>
            <a href="{{ route('admin.wallet.show', $transaction->wallet->user->id) }}" 
               class="inline-flex items-center gap-2 px-4 py-2 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-colors">
                <span class="material-symbols-outlined text-[20px]">account_balance_wallet</span>
                مشاهده کیف پول
            </a>
        </div>
    </div>

    {{-- تاریخچه تغییرات --}}
    @if($transaction->status === 'completed')
    <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl p-6 border border-green-100">
        <div class="flex items-start gap-4">
            <div class="w-12 h-12 bg-green-500 rounded-xl flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-white text-2xl">verified</span>
            </div>
            <div>
                <h3 class="text-lg font-bold text-green-900 mb-2">تراکنش با موفقیت تکمیل شد</h3>
                <p class="text-sm text-green-700">
                    این تراکنش با موفقیت تایید شده و مبلغ 
                    <span class="font-bold">@persian(number_format($transaction->amount)) تومان</span>
                    به کیف پول کاربر اضافه شده است.
                </p>
                @if($transaction->reference_id)
                <p class="text-sm text-green-700 mt-2">
                    کد پیگیری: <span class="font-mono font-bold">{{ $transaction->reference_id }}</span>
                </p>
                @endif
            </div>
        </div>
    </div>
    @elseif($transaction->status === 'failed')
    <div class="bg-gradient-to-br from-red-50 to-rose-50 rounded-2xl p-6 border border-red-100">
        <div class="flex items-start gap-4">
            <div class="w-12 h-12 bg-red-500 rounded-xl flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-white text-2xl">error</span>
            </div>
            <div>
                <h3 class="text-lg font-bold text-red-900 mb-2">تراکنش ناموفق بود</h3>
                <p class="text-sm text-red-700">
                    این تراکنش به دلایلی ناموفق بوده و مبلغی به کیف پول کاربر اضافه نشده است.
                </p>
            </div>
        </div>
    </div>
    @else
    <div class="bg-gradient-to-br from-yellow-50 to-amber-50 rounded-2xl p-6 border border-yellow-100">
        <div class="flex items-start gap-4">
            <div class="w-12 h-12 bg-yellow-500 rounded-xl flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-white text-2xl">schedule</span>
            </div>
            <div>
                <h3 class="text-lg font-bold text-yellow-900 mb-2">تراکنش در انتظار تایید</h3>
                <p class="text-sm text-yellow-700">
                    این تراکنش هنوز تکمیل نشده و در انتظار تایید از درگاه پرداخت است.
                </p>
            </div>
        </div>
    </div>
    @endif

</div>
@endsection

@push('scripts')
<script>
function copyToClipboard(elementId) {
    const element = document.getElementById(elementId);
    const text = element.textContent;
    
    navigator.clipboard.writeText(text).then(() => {
        // نمایش پیام موفقیت
        showNotification('کپی شد!', 'success');
    }).catch(err => {
        console.error('خطا در کپی کردن:', err);
        showNotification('خطا در کپی کردن', 'error');
    });
}

function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.innerHTML = `
        <span class="material-symbols-outlined">${type === 'success' ? 'check_circle' : 'error'}</span>
        <span>${message}</span>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.classList.add('hiding');
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 300);
    }, 2000);
}
</script>
@endpush
