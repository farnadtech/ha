<!DOCTYPE html>
<html dir="rtl" lang="fa">
<head>
    <meta charset="UTF-8">
    <title>رسید خرید - {{ $document->document_number }}</title>
    <style>
        body { direction: rtl; font-family: xbriyaz; font-size: 13px; color: #1e293b; padding: 0; line-height: 1.9; margin: 0; }

        /* Header - solid dark blue background */
        .header { background-color: #0c4a6e; color: #ffffff; padding: 24px 30px; margin: 0; }
        .header-top { width: 100%; overflow: hidden; }
        .header-right { float: right; width: 55%; }
        .header-left { float: left; width: 45%; text-align: left; }
        .header-right .doc-title { font-size: 20px; font-weight: bold; margin-bottom: 8px; color: #ffffff; }
        .header-right .doc-number { font-size: 12px; color: #bae6fd; margin-top: 3px; }
        .header-right .doc-date { font-size: 12px; color: #bae6fd; margin-top: 3px; }
        .header-left .company-name { font-size: 16px; font-weight: bold; margin-bottom: 4px; color: #ffffff; }
        .header-left .company-detail { font-size: 11px; color: #bae6fd; margin-top: 2px; }
        .logo { max-height: 55px; margin-bottom: 8px; }

        /* Badge */
        .badge { display: inline-block; padding: 3px 14px; border-radius: 12px; font-size: 11px; font-weight: 600; margin-top: 6px; }
        .badge-success { background: #dcfce7; color: #166534; }
        .badge-warning { background: #fef9c3; color: #854d0e; }
        .badge-danger { background: #fee2e2; color: #991b1b; }

        /* Body content */
        .body-content { padding: 25px 30px; color: #1e293b; }

        /* Section */
        .section { margin-bottom: 22px; page-break-inside: avoid; }
        .section-title { font-size: 14px; font-weight: bold; color: #0c4a6e; border-bottom: 2px solid #0ea5e9; padding-bottom: 6px; margin-bottom: 12px; }

        /* Info grid */
        .info-grid { width: 100%; }
        .info-row { margin-bottom: 6px; padding: 5px 0; border-bottom: 1px dotted #e2e8f0; }
        .info-label { display: inline-block; width: 35%; font-weight: 600; color: #475569; font-size: 12px; vertical-align: top; }
        .info-value { display: inline-block; width: 65%; color: #1e293b; font-size: 13px; vertical-align: top; }

        /* Amounts table */
        .amounts-table { width: 100%; border-collapse: collapse; margin-top: 10px; border: 1px solid #e2e8f0; }
        .amounts-table th, .amounts-table td { padding: 10px 14px; text-align: right; border-bottom: 1px solid #e2e8f0; font-size: 13px; color: #1e293b; }
        .amounts-table th { background: #f0f9ff; color: #0c4a6e; font-weight: 600; font-size: 12px; }
        .amounts-table .total-row { background: #f0f9ff; font-weight: bold; font-size: 14px; color: #0c4a6e; }
        .amounts-table .total-row td { border-top: 2px solid #0ea5e9; color: #0c4a6e; }

        /* Disclaimer */
        .disclaimer { background: #fffbeb; border: 1px solid #fde68a; border-radius: 8px; padding: 14px 16px; font-size: 11px; color: #92400e; margin: 20px 0; line-height: 2; }

        /* Stamp */
        .stamp-container { position: absolute; bottom: 80px; left: 30px; }
        .stamp-area img { max-width: 100px; }

        /* Watermark */
        .watermark { position: fixed; top: 40%; left: 50%; transform: translate(-50%, -50%); font-size: 60px; color: rgba(239,68,68,0.08); font-weight: bold; z-index: -1; }

        /* Footer */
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
                <div class="doc-title">رسید خرید</div>
                <div class="doc-number">شماره سند: {{ $document->document_number }}</div>
                <div class="doc-date">تاریخ صدور: {{ $document->issued_at_jalali }}</div>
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
                @if($settings['company_website'])
                    <div class="company-detail">{{ $settings['company_website'] }}</div>
                @endif
            </div>
            <div style="clear: both;"></div>
        </div>
    </div>

    <div class="body-content">
        {{-- Buyer Info --}}
        <div class="section">
            <div class="section-title">اطلاعات خریدار</div>
            <div class="info-grid">
                <div class="info-row"><div class="info-label">نام و نام خانوادگی:</div><div class="info-value">{{ $metadata['buyer_name'] ?? '-' }}</div></div>
                <div class="info-row"><div class="info-label">ایمیل:</div><div class="info-value">{{ $metadata['buyer_email'] ?? '-' }}</div></div>
                <div class="info-row"><div class="info-label">شماره موبایل:</div><div class="info-value">{{ $metadata['buyer_mobile'] ?? $metadata['buyer_phone'] ?? '-' }}</div></div>
                @if($metadata['buyer_national_code'] ?? null)
                <div class="info-row"><div class="info-label">کد ملی:</div><div class="info-value">{{ $metadata['buyer_national_code'] }}</div></div>
                @endif
            </div>
        </div>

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
                @if($metadata['seller_card_number'] ?? null)
                <div class="info-row"><div class="info-label">شماره کارت:</div><div class="info-value">{{ $metadata['seller_card_number'] }}</div></div>
                @endif
                @if($metadata['seller_iban'] ?? null)
                <div class="info-row"><div class="info-label">شماره شبا:</div><div class="info-value">{{ $metadata['seller_iban'] }}</div></div>
                @endif
            </div>
        </div>

        {{-- Listing Info --}}
        <div class="section">
            <div class="section-title">اطلاعات کالا و سفارش</div>
            <div class="info-grid">
                <div class="info-row"><div class="info-label">عنوان کالا:</div><div class="info-value">{{ $metadata['listing_title'] ?? '-' }}</div></div>
                <div class="info-row"><div class="info-label">دسته‌بندی:</div><div class="info-value">{{ $metadata['listing_category'] ?? '-' }}</div></div>
                <div class="info-row"><div class="info-label">شماره سفارش:</div><div class="info-value">{{ $metadata['order_number'] ?? '-' }}</div></div>
                <div class="info-row"><div class="info-label">تاریخ معامله:</div><div class="info-value">{{ $metadata['order_date'] ?? $metadata['payment_date_jalali'] ?? '-' }}</div></div>
            </div>
        </div>

        {{-- Amounts --}}
        <div class="section">
            <div class="section-title">جزئیات مالی</div>
            <table class="amounts-table">
                <tr><td>مبلغ کالا:</td><td>{{ number_format($document->subtotal_amount) }} تومان</td></tr>
                @if($document->shipping_amount > 0)
                <tr><td>هزینه ارسال:</td><td>{{ number_format($document->shipping_amount) }} تومان</td></tr>
                @endif
                <tr class="total-row"><td>مبلغ کل پرداختی:</td><td>{{ number_format($document->total_amount) }} تومان</td></tr>
                <tr><td colspan="2" style="font-size:11px;color:#64748b; background: #f8fafc;">روش پرداخت: {{ $metadata['payment_method'] ?? '-' }}</td></tr>
            </table>
        </div>

        {{-- Disclaimer --}}
        <div class="disclaimer">
            <strong>توجه:</strong> حراجینو صرفاً یک بستر آنلاین برای معاملات بین خریدار و فروشنده است. حراجینو فروشنده کالا نیست و هیچ‌گونه مسئولیتی در قبال کیفیت، اصالت یا تحویل کالا ندارد. مسئولیت کامل کالا بر عهده فروشنده است.
        </div>

        {{-- Stamp --}}
        @if($showStamp && $stampPath)
        <div class="stamp-container">
            <div class="stamp-area">
                <img src="{{ $stampPath }}" alt="مهر دیجیتال" style="opacity: {{ ($stampSettings['opacity'] ?? 70) / 100 }};">
            </div>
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
