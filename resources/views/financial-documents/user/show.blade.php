@extends('layouts.seller')
@section('title', 'جزئیات سند - ' . $document->document_number)
@section('content')
<div class="container mx-auto px-4 py-8 max-w-5xl">
    {{-- Back Link --}}
    <a href="{{ route('financial-documents.index') }}" class="inline-flex items-center gap-1 text-sm text-gray-500 hover:text-gray-700 mb-6 transition-colors">
        <span class="material-symbols-outlined text-lg">arrow_forward</span>
        بازگشت به لیست اسناد
    </a>

    {{-- Header --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 mb-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <h1 class="text-xl font-bold text-gray-900">{{ $document->type_label }}</h1>
                    @php
                        $statusColors = ['issued' => 'bg-emerald-100 text-emerald-700', 'draft' => 'bg-yellow-100 text-yellow-700', 'void' => 'bg-rose-100 text-rose-700'];
                    @endphp
                    <span class="inline-block px-2.5 py-0.5 rounded-lg text-xs font-medium {{ $statusColors[$document->status] ?? '' }}">
                        {{ $document->status_label }}
                    </span>
                </div>
                <p class="text-sm text-gray-500 font-mono">{{ $document->document_number }}</p>
                <p class="text-sm text-gray-500 mt-1">تاریخ صدور: {{ $document->issued_at_jalali }}</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('financial-documents.pdf', $document) }}" class="inline-flex items-center gap-1.5 px-4 py-2 btn-primary-dyn text-sm text-white rounded-xl">
                    <span class="material-symbols-outlined text-lg">download</span>
                    دانلود PDF
                </a>
            </div>
        </div>
    </div>

    {{-- Content Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Document Info --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
            <h3 class="text-base font-bold text-gray-900 mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-primary-dyn">info</span>
                اطلاعات سند
            </h3>
            <div class="space-y-3">
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-sm text-gray-500">شماره سند:</span>
                    <span class="text-sm font-medium text-gray-900 font-mono">{{ $document->document_number }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-sm text-gray-500">نوع سند:</span>
                    <span class="text-sm font-medium text-gray-900">{{ $document->type_label }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-sm text-gray-500">تاریخ صدور:</span>
                    <span class="text-sm font-medium text-gray-900">{{ $document->issued_at_jalali }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-sm text-gray-500">وضعیت:</span>
                    <span class="text-sm font-medium text-gray-900">{{ $document->status_label }}</span>
                </div>
                @if($document->voided_at)
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-sm text-gray-500">تاریخ ابطال:</span>
                    <span class="text-sm font-medium text-rose-600">{{ $document->created_at_jalali }}</span>
                </div>
                @endif
            </div>
        </div>

        {{-- Amounts --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
            <h3 class="text-base font-bold text-gray-900 mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-primary-dyn">payments</span>
                جزئیات مالی
            </h3>
            <div class="space-y-3">
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-sm text-gray-500">مبلغ پایه:</span>
                    <span class="text-sm font-medium text-gray-900">{{ number_format($document->subtotal_amount) }} تومان</span>
                </div>
                @if($document->commission_amount > 0)
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-sm text-gray-500">کارمزد:</span>
                    <span class="text-sm font-medium text-orange-600">{{ number_format($document->commission_amount) }} تومان</span>
                </div>
                @endif
                @if($document->vat_amount > 0)
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-sm text-gray-500">مالیات بر ارزش افزوده:</span>
                    <span class="text-sm font-medium text-gray-900">{{ number_format($document->vat_amount) }} تومان</span>
                </div>
                @endif
                @if($document->shipping_amount > 0)
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-sm text-gray-500">هزینه ارسال:</span>
                    <span class="text-sm font-medium text-gray-900">{{ number_format($document->shipping_amount) }} تومان</span>
                </div>
                @endif
                @if($document->penalty_amount > 0)
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-sm text-gray-500">جریمه:</span>
                    <span class="text-sm font-medium text-rose-600">{{ number_format($document->penalty_amount) }} تومان</span>
                </div>
                @endif
                <div class="flex justify-between py-3 bg-blue-50 -mx-2 px-4 rounded-xl mt-2">
                    <span class="text-sm font-bold text-blue-800">مبلغ کل:</span>
                    <span class="text-sm font-bold text-blue-800">{{ number_format($document->total_amount) }} تومان</span>
                </div>
            </div>
        </div>

        {{-- Parties Info --}}
        @php $metadata = $document->metadata ?? []; @endphp
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
            <h3 class="text-base font-bold text-gray-900 mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-primary-dyn">person</span>
                اطلاعات طرفین
            </h3>
            <div class="space-y-3">
                @if(!empty($metadata['buyer_name']))
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-sm text-gray-500">خریدار:</span>
                    <span class="text-sm font-medium text-gray-900">{{ $metadata['buyer_name'] }}</span>
                </div>
                @endif
                @if(!empty($metadata['seller_name']))
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-sm text-gray-500">فروشنده:</span>
                    <span class="text-sm font-medium text-gray-900">{{ $metadata['seller_name'] }}</span>
                </div>
                @endif
                @if(!empty($metadata['seller_store_name']))
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-sm text-gray-500">فروشگاه:</span>
                    <span class="text-sm font-medium text-gray-900">{{ $metadata['seller_store_name'] }}</span>
                </div>
                @endif
                @if(!empty($metadata['listing_title']))
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-sm text-gray-500">عنوان کالا:</span>
                    <span class="text-sm font-medium text-gray-900">{{ $metadata['listing_title'] }}</span>
                </div>
                @endif
                @if(!empty($metadata['order_number']))
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-sm text-gray-500">شماره سفارش:</span>
                    <span class="text-sm font-medium text-gray-900">{{ $metadata['order_number'] }}</span>
                </div>
                @endif
            </div>
        </div>

        {{-- Legal Text --}}
        @if(!empty($metadata['legal_text']))
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 lg:col-span-2">
            <h3 class="text-base font-bold text-gray-900 mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-primary-dyn">gavel</span>
                متن حقوقی
            </h3>
            <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-sm text-amber-800 leading-relaxed">
                {{ $metadata['legal_text'] }}
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
