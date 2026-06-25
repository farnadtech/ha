@extends('layouts.seller')
@section('title', 'اسناد مالی من')
@section('content')
<div class="container mx-auto px-4 py-8 max-w-6xl">
    {{-- Page Header --}}
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900 flex items-center gap-3">
            <span class="material-symbols-outlined text-primary-dyn text-3xl">receipt_long</span>
            اسناد مالی من
        </h1>
        <p class="text-sm text-gray-500 mt-1">مشاهده و دانلود تمام اسناد مالی شامل رسیدهای خرید، گزارش‌های تسویه و سایر اسناد</p>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-4 mb-6">
        <form method="GET" action="{{ route('financial-documents.index') }}" class="flex flex-wrap gap-3 items-end">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-xs font-medium text-gray-600 mb-1">جستجو</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="شماره سند یا عنوان..." class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:border-blue-500 outline-none">
            </div>
            <div class="min-w-[160px]">
                <label class="block text-xs font-medium text-gray-600 mb-1">نوع سند</label>
                <select name="document_type" class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:border-blue-500 outline-none">
                    <option value="">همه</option>
                    <option value="buyer_receipt" {{ request('document_type') == 'buyer_receipt' ? 'selected' : '' }}>رسید خرید</option>
                    <option value="seller_settlement_report" {{ request('document_type') == 'seller_settlement_report' ? 'selected' : '' }}>گزارش تسویه</option>
                    <option value="penalty_receipt" {{ request('document_type') == 'penalty_receipt' ? 'selected' : '' }}>ضبط سپرده</option>
                </select>
            </div>
            <div class="min-w-[140px]">
                <label class="block text-xs font-medium text-gray-600 mb-1">وضعیت</label>
                <select name="status" class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:border-blue-500 outline-none">
                    <option value="">همه</option>
                    <option value="issued" {{ request('status') == 'issued' ? 'selected' : '' }}>صادر شده</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>پیش‌نویس</option>
                    <option value="void" {{ request('status') == 'void' ? 'selected' : '' }}>باطل شده</option>
                </select>
            </div>
            <button type="submit" class="px-5 py-2 btn-primary-dyn text-sm rounded-xl">اعمال فیلتر</button>
            @if(request()->hasAny(['search', 'document_type', 'status']))
            <a href="{{ route('financial-documents.index') }}" class="px-4 py-2 text-sm text-gray-500 hover:text-gray-700 border border-gray-200 rounded-xl">حذف فیلتر</a>
            @endif
        </form>
    </div>

    {{-- Documents Table --}}
    @if($documents->count() > 0)
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-4 py-3 text-right font-medium text-gray-600">شماره سند</th>
                        <th class="px-4 py-3 text-right font-medium text-gray-600">نوع</th>
                        <th class="px-4 py-3 text-right font-medium text-gray-600">تاریخ صدور</th>
                        <th class="px-4 py-3 text-right font-medium text-gray-600">مبلغ</th>
                        <th class="px-4 py-3 text-right font-medium text-gray-600">وضعیت</th>
                        <th class="px-4 py-3 text-center font-medium text-gray-600">عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($documents as $doc)
                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 font-mono text-xs text-gray-700">{{ $doc->document_number }}</td>
                        <td class="px-4 py-3">
                            @php
                                $typeColors = [
                                    'buyer_receipt' => 'bg-blue-100 text-blue-700',
                                    'seller_settlement_report' => 'bg-purple-100 text-purple-700',
                                    'platform_commission_invoice' => 'bg-amber-100 text-amber-700',
                                    'penalty_receipt' => 'bg-red-100 text-red-700',
                                ];
                            @endphp
                            <span class="inline-block px-2 py-0.5 rounded-lg text-xs font-medium {{ $typeColors[$doc->document_type] ?? 'bg-gray-100 text-gray-700' }}">
                                {{ $doc->type_label }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $doc->issued_at_jalali }}</td>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ number_format($doc->total_amount) }} تومان</td>
                        <td class="px-4 py-3">
                            @php
                                $statusColors = ['issued' => 'bg-emerald-100 text-emerald-700', 'draft' => 'bg-yellow-100 text-yellow-700', 'void' => 'bg-rose-100 text-rose-700'];
                            @endphp
                            <span class="inline-block px-2 py-0.5 rounded-lg text-xs font-medium {{ $statusColors[$doc->status] ?? 'bg-gray-100 text-gray-600' }}">
                                {{ $doc->status_label }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center gap-1">
                                <a href="{{ route('financial-documents.show', $doc) }}" class="p-1.5 rounded-lg hover:bg-gray-100 text-gray-500 hover:text-blue-600 transition-colors" title="مشاهده">
                                    <span class="material-symbols-outlined text-lg">visibility</span>
                                </a>
                                <a href="{{ route('financial-documents.pdf', $doc) }}" class="p-1.5 rounded-lg hover:bg-gray-100 text-gray-500 hover:text-emerald-600 transition-colors" title="دانلود PDF">
                                    <span class="material-symbols-outlined text-lg">download</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($documents->hasPages())
        <div class="px-4 py-3 border-t border-gray-100">
            {{ $documents->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
    @else
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-12 text-center">
        <span class="material-symbols-outlined text-5xl text-gray-300 mb-3 block">receipt_long</span>
        <p class="text-gray-500 text-sm">هیچ سند مالی یافت نشد</p>
    </div>
    @endif
</div>
@endsection
