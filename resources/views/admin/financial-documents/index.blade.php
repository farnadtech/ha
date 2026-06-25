@extends('layouts.admin')

@section('title', 'اسناد مالی')

@push('styles')
<link href="{{ asset('css/persian-datepicker-package.css') }}" rel="stylesheet"/>
@endpush

@section('content')
<div class="container mx-auto px-2 sm:px-4 py-6 sm:py-8 max-w-[1600px]">

    {{-- Flash Messages --}}
    @if(session('success'))
    <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-800 text-sm">
        ✅ {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="mb-6 p-4 bg-rose-50 border border-rose-200 rounded-xl text-rose-800 text-sm">
        ❌ {{ session('error') }}
    </div>
    @endif


    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
        <div>
            <h1 class="text-2xl lg:text-3xl font-bold text-surface-900">اسناد مالی</h1>
            <p class="text-sm text-surface-500 mt-1">مدیریت و مشاهده اسناد مالی پلتفرم</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <form method="POST" action="{{ route('admin.financial-documents.generate') }}" onsubmit="return confirm('آیا از ایجاد اسناد مالی برای تمام سفارشات تکمیل‌شده اطمینان دارید؟\n\nاین عمل به طور خودکار رسید خرید، گزارش تسویه و فاکتور کارمزد را برای هر سفارش ایجاد می‌کند.')" class="inline">
                @csrf
                <button type="submit" style="background-color: #4f46e5; color: white;" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-xl shadow-sm hover:shadow transition-all hover:bg-indigo-700">
                    <span class="material-symbols-outlined text-[18px]">auto_fix_high</span>
                    ایجاد خودکار تمام فاکتورها
                </button>
            </form>
            <a href="{{ route('admin.financial-documents.export', request()->query()) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 text-white text-sm rounded-xl hover:bg-emerald-700 transition-colors">
                <span class="material-symbols-outlined text-[18px]">download</span>
                خروجی CSV
            </a>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-7 gap-3 mb-8">
        <div class="bg-white rounded-2xl border border-surface-200 p-4 text-center">
            <p class="text-xs text-surface-500 mb-1">کل اسناد</p>
            <p class="text-xl font-bold text-surface-900">@persian($stats['total'])</p>
        </div>
        <div class="bg-blue-50 rounded-2xl border border-blue-200 p-4 text-center cursor-pointer hover:bg-blue-100 transition-colors" onclick="filterByType('buyer_receipt')">
            <p class="text-xs text-blue-600 mb-1">رسید خرید</p>
            <p class="text-xl font-bold text-blue-800">@persian($stats['buyer_receipts'])</p>
        </div>
        <div class="bg-purple-50 rounded-2xl border border-purple-200 p-4 text-center cursor-pointer hover:bg-purple-100 transition-colors" onclick="filterByType('seller_settlement_report')">
            <p class="text-xs text-purple-600 mb-1">گزارش فروش</p>
            <p class="text-xl font-bold text-purple-800">@persian($stats['settlement_reports'])</p>
        </div>
        <div class="bg-emerald-50 rounded-2xl border border-emerald-200 p-4 text-center cursor-pointer hover:bg-emerald-100 transition-colors" onclick="filterByType('platform_commission_invoice')">
            <p class="text-xs text-emerald-600 mb-1">فاکتور کارمزد</p>
            <p class="text-xl font-bold text-emerald-800">@persian($stats['commission_invoices'])</p>
        </div>
        <div class="bg-rose-50 rounded-2xl border border-rose-200 p-4 text-center cursor-pointer hover:bg-rose-100 transition-colors" onclick="filterByType('penalty_receipt')">
            <p class="text-xs text-rose-600 mb-1">ضبط سپرده/جریمه</p>
            <p class="text-xl font-bold text-rose-800">@persian($stats['penalty_receipts'])</p>
        </div>
        <div class="bg-gradient-to-br from-emerald-500 to-emerald-700 rounded-2xl p-4 text-white text-center">
            <p class="text-xs text-emerald-100 mb-1">درآمد کارمزد</p>
            <p class="text-lg font-bold">@persian(number_format($stats['total_revenue']))</p>
            <p class="text-[10px] text-emerald-200">تومان</p>
        </div>
        <div class="bg-gradient-to-br from-rose-500 to-rose-700 rounded-2xl p-4 text-white text-center">
            <p class="text-xs text-rose-100 mb-1">جمع جرایم</p>
            <p class="text-lg font-bold">@persian(number_format($stats['total_penalties']))</p>
            <p class="text-[10px] text-rose-200">تومان</p>
        </div>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-2xl border border-surface-200 shadow-sm p-5 mb-6">
        <form method="GET" action="{{ route('admin.financial-documents.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="block text-xs font-medium text-surface-600 mb-1">جستجو</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="شماره سند، نام خریدار/فروشنده..." class="w-full px-3 py-2 border border-surface-200 rounded-xl text-sm focus:border-primary-dyn focus:ring-1 focus:ring-primary-dyn outline-none">
            </div>
            <div>
                <label class="block text-xs font-medium text-surface-600 mb-1">نوع سند</label>
                <select name="document_type" class="w-full px-3 py-2 border border-surface-200 rounded-xl text-sm focus:border-primary-dyn outline-none">
                    <option value="">همه</option>
                    <option value="buyer_receipt" {{ request('document_type') == 'buyer_receipt' ? 'selected' : '' }}>رسید خرید</option>
                    <option value="seller_settlement_report" {{ request('document_type') == 'seller_settlement_report' ? 'selected' : '' }}>گزارش فروش و تسویه</option>
                    <option value="platform_commission_invoice" {{ request('document_type') == 'platform_commission_invoice' ? 'selected' : '' }}>فاکتور کارمزد</option>
                    <option value="penalty_receipt" {{ request('document_type') == 'penalty_receipt' ? 'selected' : '' }}>ضبط سپرده / جریمه</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-surface-600 mb-1">وضعیت</label>
                <select name="status" class="w-full px-3 py-2 border border-surface-200 rounded-xl text-sm focus:border-primary-dyn outline-none">
                    <option value="">همه</option>
                    <option value="issued" {{ request('status') == 'issued' ? 'selected' : '' }}>صادر شده</option>
                    <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>پرداخت شده</option>
                    <option value="deducted" {{ request('status') == 'deducted' ? 'selected' : '' }}>کسر شده</option>
                    <option value="void" {{ request('status') == 'void' ? 'selected' : '' }}>باطل شده</option>
                    <option value="corrected" {{ request('status') == 'corrected' ? 'selected' : '' }}>اصلاح شده</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-surface-600 mb-1">از تاریخ</label>
                <input type="text" id="from_date" name="from_date" value="{{ request('from_date') }}" placeholder="انتخاب تاریخ" class="w-full px-3 py-2 border border-surface-200 rounded-xl text-sm focus:border-primary-dyn outline-none cursor-pointer persian-datepicker-input">
            </div>
            <div>
                <label class="block text-xs font-medium text-surface-600 mb-1">تا تاریخ</label>
                <input type="text" id="to_date" name="to_date" value="{{ request('to_date') }}" placeholder="انتخاب تاریخ" class="w-full px-3 py-2 border border-surface-200 rounded-xl text-sm focus:border-primary-dyn outline-none cursor-pointer persian-datepicker-input">
            </div>
            <div>
                <label class="block text-xs font-medium text-surface-600 mb-1">مبلغ از (تومان)</label>
                <input type="number" name="min_amount" value="{{ request('min_amount') }}" class="w-full px-3 py-2 border border-surface-200 rounded-xl text-sm focus:border-primary-dyn outline-none">
            </div>
            <div>
                <label class="block text-xs font-medium text-surface-600 mb-1">مبلغ تا (تومان)</label>
                <input type="number" name="max_amount" value="{{ request('max_amount') }}" class="w-full px-3 py-2 border border-surface-200 rounded-xl text-sm focus:border-primary-dyn outline-none">
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="px-6 py-2 bg-primary-dyn text-white text-sm rounded-xl hover:opacity-90 transition-opacity">اعمال فیلتر</button>
                <a href="{{ route('admin.financial-documents.index') }}" class="px-4 py-2 bg-surface-100 text-surface-600 text-sm rounded-xl hover:bg-surface-200 transition-colors">پاک کردن</a>
            </div>
        </form>
    </div>

    {{-- Documents Table --}}
    <div class="bg-white rounded-2xl border border-surface-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-surface-50 border-b border-surface-200">
                    <tr>
                        <th class="px-4 py-3 text-right font-medium text-surface-600">شماره سند</th>
                        <th class="px-4 py-3 text-right font-medium text-surface-600">نوع</th>
                        <th class="px-4 py-3 text-right font-medium text-surface-600">تاریخ صدور</th>
                        <th class="px-4 py-3 text-right font-medium text-surface-600">طرف حساب</th>
                        <th class="px-4 py-3 text-right font-medium text-surface-600">مبلغ کل</th>
                        <th class="px-4 py-3 text-right font-medium text-surface-600">وضعیت</th>
                        <th class="px-4 py-3 text-center font-medium text-surface-600">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-100">
                    @forelse($documents as $doc)
                    <tr class="hover:bg-surface-50/50 transition-colors">
                        <td class="px-4 py-3 font-mono text-xs text-surface-800">@persian($doc->document_number)</td>
                        <td class="px-4 py-3">
                            @php
                                $typeColors = [
                                    'buyer_receipt' => 'bg-blue-100 text-blue-800',
                                    'seller_settlement_report' => 'bg-purple-100 text-purple-800',
                                    'platform_commission_invoice' => 'bg-emerald-100 text-emerald-800',
                                    'penalty_receipt' => 'bg-rose-100 text-rose-800',
                                ];
                            @endphp
                            <span class="px-2 py-1 rounded-lg text-xs font-medium {{ $typeColors[$doc->document_type] ?? 'bg-gray-100' }}">
                                @persian($doc->type_label)
                            </span>
                        </td>
                        <td class="px-4 py-3 text-surface-600">@persian($doc->issued_at_jalali)</td>
                        <td class="px-4 py-3 text-surface-800">
                            @if($doc->document_type === 'buyer_receipt')
                                @persian($doc->buyer ? $doc->buyer->name : ($doc->metadata['buyer_name'] ?? '-'))
                            @else
                                @persian($doc->seller ? $doc->seller->name : ($doc->metadata['seller_name'] ?? '-'))
                            @endif
                        </td>
                        <td class="px-4 py-3 font-medium text-surface-900">@persian(number_format($doc->total_amount)) <span class="text-xs text-surface-400">تومان</span></td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded-lg text-xs font-medium {{ $doc->status_color }}">
                                @persian($doc->status_label)
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-1">
                                <a href="{{ route('admin.financial-documents.show', $doc) }}" class="p-1.5 text-surface-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="مشاهده">
                                    <span class="material-symbols-outlined text-[18px]">visibility</span>
                                </a>
                                <a href="{{ route('admin.financial-documents.pdf', $doc) }}" class="p-1.5 text-surface-400 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors" title="دانلود PDF">
                                    <span class="material-symbols-outlined text-[18px]">download</span>
                                </a>
                                <a href="{{ route('admin.financial-documents.preview', $doc) }}" target="_blank" class="p-1.5 text-surface-400 hover:text-purple-600 hover:bg-purple-50 rounded-lg transition-colors" title="پیش‌نمایش PDF">
                                    <span class="material-symbols-outlined text-[18px]">picture_as_pdf</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center text-surface-400">
                            <span class="material-symbols-outlined text-4xl mb-2 block">receipt_long</span>
                            <p>سندی یافت نشد</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($documents->hasPages())
        <div class="px-4 py-3 border-t border-surface-100">
            {{ $documents->links() }}
        </div>
        @endif
    </div>
</div>

<script>
function filterByType(type) {
    const url = new URL(window.location.href);
    url.searchParams.set('document_type', type);
    window.location.href = url.toString();
}
</script>
@endsection

@push('scripts')
<script src="{{ asset('js/persian-datepicker-package.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var fromInput = document.getElementById('from_date');
    var toInput = document.getElementById('to_date');

    new PersianDatePicker(fromInput, { timePicker: false, autoClose: true });
    new PersianDatePicker(toInput, { timePicker: false, autoClose: true });
});
</script>
@endpush
