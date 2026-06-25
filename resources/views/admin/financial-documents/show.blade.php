@extends('layouts.admin')

@section('title', $document->type_label . ' - ' . $document->document_number)

@section('content')
<div class="container mx-auto px-2 sm:px-4 py-6 sm:py-8 max-w-[1200px]">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
        <div>
            <a href="{{ route('admin.financial-documents.index') }}" class="text-sm text-surface-500 hover:text-primary-dyn mb-2 inline-flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                بازگشت به لیست اسناد
            </a>
            <h1 class="text-2xl font-bold text-surface-900">@persian($document->type_label)</h1>
            <p class="text-sm text-surface-500 mt-1">شماره سند: @persian($document->document_number)</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.financial-documents.pdf', $document) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 text-white text-sm rounded-xl hover:bg-emerald-700 transition-colors">
                <span class="material-symbols-outlined text-[18px]">download</span>
                دانلود PDF
            </a>
            <form method="POST" action="{{ route('admin.financial-documents.regenerate-pdf', $document) }}" class="inline">
                @csrf
                <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white text-sm rounded-xl hover:bg-blue-700 transition-colors">
                    <span class="material-symbols-outlined text-[18px]">refresh</span>
                    بازتولید PDF
                </button>
            </form>
            @if(!$document->isVoid())
            <form method="POST" action="{{ route('admin.financial-documents.void', $document) }}" onsubmit="return confirm('آیا از ابطال این سند اطمینان دارید؟')" class="inline">
                @csrf
                <input type="hidden" name="reason" value="ابطال توسط مدیر">
                <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 bg-rose-600 text-white text-sm rounded-xl hover:bg-rose-700 transition-colors">
                    <span class="material-symbols-outlined text-[18px]">cancel</span>
                    ابطال سند
                </button>
            </form>
            @endif
        </div>
    </div>

    {{-- Document Info --}}
    @php $meta = $document->metadata ?? []; @endphp
    <div class="bg-white rounded-2xl border border-surface-200 shadow-sm p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Left Column --}}
            <div class="space-y-4">
                <h3 class="text-lg font-bold text-surface-900 border-b border-surface-100 pb-2">اطلاعات سند</h3>
                <div class="flex justify-between py-2 border-b border-surface-50">
                    <span class="text-sm text-surface-500">شماره سند:</span>
                    <span class="text-sm font-medium text-surface-900 font-mono">@persian($document->document_number)</span>
                </div>
                <div class="flex justify-between py-2 border-b border-surface-50">
                    <span class="text-sm text-surface-500">نوع سند:</span>
                    <span class="text-sm font-medium text-surface-900">@persian($document->type_label)</span>
                </div>
                <div class="flex justify-between py-2 border-b border-surface-50">
                    <span class="text-sm text-surface-500">تاریخ صدور:</span>
                    <span class="text-sm font-medium text-surface-900">@persian($document->issued_at_jalali)</span>
                </div>
                <div class="flex justify-between py-2 border-b border-surface-50">
                    <span class="text-sm text-surface-500">وضعیت:</span>
                    <span class="px-2 py-1 rounded-lg text-xs font-medium {{ $document->status_color }}">@persian($document->status_label)</span>
                </div>
                <div class="flex justify-between py-2 border-b border-surface-50">
                    <span class="text-sm text-surface-500">شماره سفارش:</span>
                    <span class="text-sm font-medium text-surface-900">@persian($meta['order_number'] ?? '-')</span>
                </div>
                @if($document->order)
                <div class="flex justify-between py-2 border-b border-surface-50">
                    <span class="text-sm text-surface-500">لینک سفارش:</span>
                    <a href="{{ route('admin.orders.show', $document->order) }}" class="text-sm text-blue-600 hover:underline">مشاهده سفارش</a>
                </div>
                @endif

                {{-- Amounts --}}
                <h3 class="text-lg font-bold text-surface-900 border-b border-surface-100 pb-2 pt-4">مبالغ</h3>
                @if($document->subtotal_amount > 0)
                <div class="flex justify-between py-2 border-b border-surface-50">
                    <span class="text-sm text-surface-500">مبلغ ناخالص:</span>
                    <span class="text-sm font-medium text-surface-900">@persian(number_format($document->subtotal_amount)) تومان</span>
                </div>
                @endif
                @if($document->commission_amount > 0)
                <div class="flex justify-between py-2 border-b border-surface-50">
                    <span class="text-sm text-surface-500">مبلغ کمیسیون:</span>
                    <span class="text-sm font-medium text-surface-900">@persian(number_format($document->commission_amount)) تومان</span>
                </div>
                @endif
                @if($document->vat_amount > 0)
                <div class="flex justify-between py-2 border-b border-surface-50">
                    <span class="text-sm text-surface-500">مالیات بر ارزش افزوده:</span>
                    <span class="text-sm font-medium text-surface-900">@persian(number_format($document->vat_amount)) تومان</span>
                </div>
                @endif
                @if($document->shipping_amount > 0)
                <div class="flex justify-between py-2 border-b border-surface-50">
                    <span class="text-sm text-surface-500">هزینه ارسال:</span>
                    <span class="text-sm font-medium text-surface-900">@persian(number_format($document->shipping_amount)) تومان</span>
                </div>
                @endif
                @if($document->penalty_amount > 0)
                <div class="flex justify-between py-2 border-b border-surface-50">
                    <span class="text-sm text-surface-500">مبلغ جریمه:</span>
                    <span class="text-sm font-medium text-rose-600">@persian(number_format($document->penalty_amount)) تومان</span>
                </div>
                @endif
                <div class="flex justify-between py-3 bg-surface-50 rounded-xl px-3 mt-2">
                    <span class="text-sm font-bold text-surface-800">مبلغ کل:</span>
                    <span class="text-sm font-bold text-surface-900">@persian(number_format($document->total_amount)) تومان</span>
                </div>
            </div>

            {{-- Right Column --}}
            <div class="space-y-4">
                <h3 class="text-lg font-bold text-surface-900 border-b border-surface-100 pb-2">طرفین معامله</h3>
                @if($document->buyer)
                <div class="flex justify-between py-2 border-b border-surface-50">
                    <span class="text-sm text-surface-500">خریدار:</span>
                    <span class="text-sm font-medium text-surface-900">@persian($document->buyer->name)</span>
                </div>
                @endif
                @if($document->seller)
                <div class="flex justify-between py-2 border-b border-surface-50">
                    <span class="text-sm text-surface-500">فروشنده:</span>
                    <span class="text-sm font-medium text-surface-900">@persian($document->seller->name)</span>
                </div>
                @endif
                @if($document->listing)
                <div class="flex justify-between py-2 border-b border-surface-50">
                    <span class="text-sm text-surface-500">کالا:</span>
                    <a href="{{ route('admin.listings.show', $document->listing) }}" class="text-sm text-blue-600 hover:underline">@persian($document->listing->title)</a>
                </div>
                @endif

                {{-- Additional Info from Metadata --}}
                @if(!empty($meta['payment_method']))
                <div class="flex justify-between py-2 border-b border-surface-50">
                    <span class="text-sm text-surface-500">روش پرداخت:</span>
                    <span class="text-sm font-medium text-surface-900">@persian($meta['payment_method'])</span>
                </div>
                @endif
                @if(!empty($meta['settlement_status']))
                <div class="flex justify-between py-2 border-b border-surface-50">
                    <span class="text-sm text-surface-500">وضعیت تسویه:</span>
                    <span class="text-sm font-medium text-surface-900">@persian($meta['settlement_status'] === 'ready' ? 'آماده تسویه' : 'در انتظار')</span>
                </div>
                @endif
                @if(!empty($meta['forfeit_reason']))
                <div class="py-2 border-b border-surface-50">
                    <span class="text-sm text-surface-500 block mb-1">دلیل ضبط:</span>
                    <span class="text-sm font-medium text-rose-600">@persian($meta['forfeit_reason'])</span>
                </div>
                @endif

                {{-- Legal Text --}}
                @if(!empty($meta['legal_text']))
                <div class="mt-6 p-4 bg-amber-50 border border-amber-200 rounded-xl">
                    <h4 class="text-xs font-bold text-amber-800 mb-2">متن حقوقی:</h4>
                    <p class="text-xs text-amber-700 leading-relaxed">@persian($meta['legal_text'])</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
