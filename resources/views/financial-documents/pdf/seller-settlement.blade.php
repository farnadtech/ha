<!DOCTYPE html>
<html dir="rtl" lang="fa">
<head>
    <meta charset="UTF-8">
    <title>گزارش فروش و تسویه - {{ $document->document_number }}</title>
    <style>
        body { direction: rtl; font-family: xbriyaz; font-size: 13px; color: #1e293b; padding: 0; line-height: 1.9; margin: 0; }

        /* Header - solid purple */
        .header { background-color: #5b21b6; color: #ffffff; padding: 24px 30px; margin: 0; }
        .header-top { width: 100%; overflow: hidden; }
        .header-right { float: right; width: 55%; }
        .header-left { float: left; width: 45%; text-align: left; }
        .header-right .doc-title { font-size: 20px; font-weight: bold; margin-bottom: 8px; color: #ffffff; }
        .header-right .doc-number { font-size: 12px; color: #ddd6fe; margin-top: 3px; }
        .header-right .doc-date { font-size: 12px; color: #ddd6fe; margin-top: 3px; }
        .header-right .doc-type { font-size: 12px; color: #ddd6fe; margin-top: 3px; }
        .header-left .company-name { font-size: 16px; font-weight: bold; margin-bottom: 4px; color: #ffffff; }
        .header-left .company-detail { font-size: 11px; color: #ddd6fe; margin-top: 2px; }
        .logo { max-height: 55px; margin-bottom: 8px; }

        .badge { display: inline-block; padding: 3px 14px; border-radius: 12px; font-size: 11px; font-weight: 600; margin-top: 6px; }
        .badge-success { background: #dcfce7; color: #166534; }
        .badge-warning { background: #fef9c3; color: #854d0e; }
        .badge-danger { background: #fee2e2; color: #991b1b; }

        .body-content { padding: 25px 30px; color: #1e293b; }

        .section { margin-bottom: 22px; page-break-inside: avoid; }
        .section-title { font-size: 14px; font-weight: bold; color: #5b21b6; border-bottom: 2px solid #8b5cf6; padding-bottom: 6px; margin-bottom: 12px; }

        .info-grid { width: 100%; }
        .info-row { margin-bottom: 6px; padding: 5px 0; border-bottom: 1px dotted #e2e8f0; }
        .info-label { display: inline-block; width: 35%; font-weight: 600; color: #475569; font-size: 12px; vertical-align: top; }
        .info-value { display: inline-block; width: 65%; color: #1e293b; font-size: 13px; vertical-align: top; }

        .amounts-table { width: 100%; border-collapse: collapse; margin-top: 10px; border: 1px solid #e2e8f0; }
        .amounts-table th, .amounts-table td { padding: 10px 14px; text-align: right; border-bottom: 1px solid #e2e8f0; font-size: 13px; color: #1e293b; }
        .amounts-table th { background: #faf5ff; color: #5b21b6; font-weight: 600; font-size: 12px; }
        .amounts-table .total-row { background: #faf5ff; font-weight: bold; font-size: 14px; color: #5b21b6; }
        .amounts-table .total-row td { border-top: 2px solid #8b5cf6; color: #5b21b6; }
        .amounts-table .positive { color: #16a34a; }
        .amounts-table .negative { color: #dc2626; }

        .settlement-box { background: #faf5ff; border: 2px solid #8b5cf6; border-radius: 10px; padding: 16px; margin-top: 14px; text-align: center; }
        .settlement-box .amount { font-size: 18px; font-weight: bold; color: #7c3aed; }
        .settlement-box .label { font-size: 12px; color: #6b21a8; margin-bottom: 6px; }

        .disclaimer { background: #faf5ff; border: 1px solid #e9d5ff; border-radius: 8px; padding: 14px 16px; font-size: 11px; color: #6b21a8; margin: 20px 0; line-height: 2; }

        .stamp-area { text-align: center; margin-top: 20px; }
        .stamp-area img { max-width: 120px; }

        .watermark { position: fixed; top: 40%; left: 50%; transform: translate(-50%, -50%); font-size: 60px; color: rgba(239,68,68,0.08); font-weight: bold; z-index: -1; }

        .footer { background: #f8fafc; border-top: 2px solid #e2e8f0; padding: 16px 30px; text-align: center; font-size: 11px; color: #64748b; margin-top: 10px; }
        .footer p { margin-bottom: 4px; color: #64748b; }
    </style>
</head>
<body>
    @if($document->status === 'void')
        <div class="watermark">باطل شده</div>
    @endif

    {{-- Header --}}
    <div class="header">
        <div class="header-top">
            <div class="header-right">
                <div class="doc-title">گزارش فروش و تسویه حساب</div>
                <div class="doc-number">شماره سند: {{ $document->document_number }}</div>
                <div class="doc-date">تاریخ صدور: {{ $document->issued_at_jalali }}</div>
                <div class="doc-type">نوع: {{ ($metadata['is_final_settlement'] ?? $metadata['is_final'] ?? false) ? 'تسویه نهایی' : 'تسویه موقت' }}</div>
                <div>
                    <span class="badge badge-{{ $document->status === 'issued' ? 'success' : ($document->status === 'draft' ? 'warning' : 'danger') }}">
                        {{ $document->status_label }}
                    </span>
                </div>
            </div>
            <div class="header-left">
                @php $logoFullPath = $settings['logo_path'] ? storage_path('app/public/' . $settings['logo_path']) : ''; @endphp
                @if($settings['logo_path'] && file_exists($logoFullPath))
                    <img class="logo" src="{{ $logoFullPath }}" alt="لوگو">
                @endif
                <div class="company-name">{{ $settings['company_legal_name'] ?? 'پلتفرم حراجینو' }}</div>
                @if($settings['company_national_id'])
                    <div class="company-detail">شناسه ملی: {{ $settings['company_national_id'] }}</div>
                @endif
                @if($settings['company_phone'])
                    <div class="company-detail">تلفن: {{ $settings['company_phone'] }}</div>
                @endif
            </div>
            <div style="clear: both;"></div>
        </div>
    </div>

    <div class="body-content">
        {{-- Seller Info --}}
        <div class="section">
            <div class="section-title">اطلاعات فروشنده</div>
            <div class="info-grid">
                <div class="info-row"><div class="info-label">نام فروشنده:</div><div class="info-value">{{ $metadata['seller_name'] ?? '-' }}</div></div>
                <div class="info-row"><div class="info-label">نام فروشگاه:</div><div class="info-value">{{ $metadata['seller_store_name'] ?? '-' }}</div></div>
                <div class="info-row"><div class="info-label">شماره تماس:</div><div class="info-value">{{ $metadata['seller_phone'] ?? '-' }}</div></div>
                @if($metadata['seller_national_code'] ?? null)
                <div class="info-row"><div class="info-label">کد ملی:</div><div class="info-value">{{ $metadata['seller_national_code'] }}</div></div>
                @endif
                @if($metadata['seller_address'] ?? null)
                <div class="info-row"><div class="info-label">آدرس:</div><div class="info-value">{{ $metadata['seller_address'] }}</div></div>
                @endif
                @if($metadata['seller_card_number'] ?? null)
                <div class="info-row"><div class="info-label">شماره کارت:</div><div class="info-value">{{ $metadata['seller_card_number'] }}</div></div>
                @endif
                @if($metadata['seller_iban'] ?? null)
                <div class="info-row"><div class="info-label">شماره شبا:</div><div class="info-value">{{ $metadata['seller_iban'] }}</div></div>
                @endif
            </div>
        </div>

        {{-- Buyer Info --}}
        <div class="section">
            <div class="section-title">اطلاعات خریدار</div>
            <div class="info-grid">
                <div class="info-row"><div class="info-label">نام خریدار:</div><div class="info-value">{{ $metadata['buyer_name'] ?? '-' }}</div></div>
                @if($metadata['buyer_email'] ?? null)
                <div class="info-row"><div class="info-label">ایمیل:</div><div class="info-value">{{ $metadata['buyer_email'] }}</div></div>
                @endif
                @if($metadata['buyer_phone'] ?? null)
                <div class="info-row"><div class="info-label">شماره تماس:</div><div class="info-value">{{ $metadata['buyer_phone'] }}</div></div>
                @endif
                @if($metadata['buyer_national_code'] ?? null)
                <div class="info-row"><div class="info-label">کد ملی:</div><div class="info-value">{{ $metadata['buyer_national_code'] }}</div></div>
                @endif
            </div>
        </div>

        {{-- Listing Info --}}
        <div class="section">
            <div class="section-title">اطلاعات کالا و سفارش</div>
            <div class="info-grid">
                <div class="info-row"><div class="info-label">عنوان کالا:</div><div class="info-value">{{ $metadata['listing_title'] ?? '-' }}</div></div>
                <div class="info-row"><div class="info-label">شماره سفارش:</div><div class="info-value">{{ $metadata['order_number'] ?? '-' }}</div></div>
                <div class="info-row"><div class="info-label">تاریخ معامله:</div><div class="info-value">{{ $metadata['order_date'] ?? $metadata['sale_date'] ?? '-' }}</div></div>
            </div>
        </div>

        {{-- Financial Details --}}
        <div class="section">
            <div class="section-title">جزئیات مالی تسویه</div>
            <table class="amounts-table">
                <tr><td>مبلغ کل سفارش:</td><td>{{ number_format($document->subtotal_amount) }} تومان</td></tr>
                @if($document->shipping_amount > 0)
                <tr><td>هزینه ارسال (پرداخت شده به فروشنده):</td><td>{{ number_format($document->shipping_amount) }} تومان</td></tr>
                @endif
                <tr><td>درصد کارمزد پلتفرم:</td><td>{{ $metadata['commission_rate'] ?? $metadata['commission_percentage'] ?? '-' }}٪</td></tr>
                <tr><td class="negative">مبلغ کارمزد کسر شده:</td><td class="negative">{{ number_format($document->commission_amount) }} تومان</td></tr>
                @if($document->vat_amount > 0)
                <tr><td>مالیات بر ارزش افزوده:</td><td>{{ number_format($document->vat_amount) }} تومان</td></tr>
                @endif
                @if($document->penalty_amount > 0)
                <tr><td class="negative">جریمه / خسارت:</td><td class="negative">{{ number_format($document->penalty_amount) }} تومان</td></tr>
                @endif
                <tr class="total-row">
                    <td>مبلغ قابل پرداخت به فروشنده:</td>
                    <td>{{ number_format($document->total_amount) }} تومان</td>
                </tr>
            </table>

            <div class="settlement-box">
                <div class="label">مبلغ نهایی قابل پرداخت به فروشنده</div>
                <div class="amount">{{ number_format($document->total_amount) }} تومان</div>
            </div>
        </div>

        {{-- Disclaimer --}}
        <div class="disclaimer">
            <strong>توجه:</strong> این گزارش صرفاً جهت اطلاع‌رسانی مالی بین فروشنده و پلتفرم حراجینو صادر شده است. حراجینو به عنوان واسطه‌گری آنلاین عمل می‌کند و فروشنده کالا نیست. مسئولیت کیفیت و تحویل کالا بر عهده فروشنده است.
        </div>

        {{-- Stamp --}}
        @if($showStamp && $stampPath)
        <div class="stamp-area">
            <img src="{{ $stampPath }}" alt="مهر دیجیتال" style="opacity: {{ ($settings['stamp_opacity'] ?? 70) / 100 }};">
        </div>
        @endif
    </div>

    {{-- Footer --}}
    <div class="footer">
        <p>این سند به صورت الکترونیکی صادر شده و معتبر می‌باشد.</p>
        @if($settings['company_address'])
        <p style="margin-top: 4px;">{{ $settings['company_address'] }}</p>
        @endif
    </div>
</body>
</html>
