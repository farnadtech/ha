<!DOCTYPE html>
<html dir="rtl" lang="fa">
<head>
    <meta charset="UTF-8">
    <title>رسید ضبط سپرده / جریمه - {{ $document->document_number }}</title>
    <style>
        body { direction: rtl; font-family: xbriyaz; font-size: 13px; color: #1e293b; padding: 0; line-height: 1.9; margin: 0; }

        /* Header - solid red */
        .header { background-color: #991b1b; color: #ffffff; padding: 24px 30px; margin: 0; }
        .header-top { width: 100%; overflow: hidden; }
        .header-right { float: right; width: 55%; }
        .header-left { float: left; width: 45%; text-align: left; }
        .header-right .doc-title { font-size: 20px; font-weight: bold; margin-bottom: 8px; color: #ffffff; }
        .header-right .doc-number { font-size: 12px; color: #fecaca; margin-top: 3px; }
        .header-right .doc-date { font-size: 12px; color: #fecaca; margin-top: 3px; }
        .header-left .company-name { font-size: 16px; font-weight: bold; margin-bottom: 4px; color: #ffffff; }
        .header-left .company-detail { font-size: 11px; color: #fecaca; margin-top: 2px; }
        .logo { max-height: 55px; margin-bottom: 8px; }

        .badge { display: inline-block; padding: 3px 14px; border-radius: 12px; font-size: 11px; font-weight: 600; margin-top: 6px; }
        .badge-success { background: #dcfce7; color: #166534; }
        .badge-warning { background: #fef9c3; color: #854d0e; }
        .badge-danger { background: #fee2e2; color: #991b1b; }

        .body-content { padding: 25px 30px; color: #1e293b; }

        .section { margin-bottom: 22px; page-break-inside: avoid; }
        .section-title { font-size: 14px; font-weight: bold; color: #991b1b; border-bottom: 2px solid #ef4444; padding-bottom: 6px; margin-bottom: 12px; }

        .info-grid { width: 100%; }
        .info-row { margin-bottom: 6px; padding: 5px 0; border-bottom: 1px dotted #e2e8f0; }
        .info-label { display: inline-block; width: 35%; font-weight: 600; color: #475569; font-size: 12px; vertical-align: top; }
        .info-value { display: inline-block; width: 65%; color: #1e293b; font-size: 13px; vertical-align: top; }

        .amounts-table { width: 100%; border-collapse: collapse; margin-top: 10px; border: 1px solid #e2e8f0; }
        .amounts-table th, .amounts-table td { padding: 10px 14px; text-align: right; border-bottom: 1px solid #e2e8f0; font-size: 13px; color: #1e293b; }
        .amounts-table th { background: #fef2f2; color: #991b1b; font-weight: 600; font-size: 12px; }
        .amounts-table .total-row { background: #fef2f2; font-weight: bold; font-size: 14px; color: #991b1b; }
        .amounts-table .total-row td { border-top: 2px solid #ef4444; color: #991b1b; }

        .penalty-box { background: #fef2f2; border: 2px solid #ef4444; border-radius: 10px; padding: 16px; margin-top: 14px; text-align: center; }
        .penalty-box .amount { font-size: 18px; font-weight: bold; color: #dc2626; }
        .penalty-box .label { font-size: 12px; color: #991b1b; margin-bottom: 6px; }

        .reason-box { padding: 12px 16px; background: #fef2f2; border: 1px solid #fecaca; border-radius: 8px; font-size: 12px; color: #991b1b; line-height: 2; }

        .disclaimer { background: #fef2f2; border: 1px solid #fecaca; border-radius: 8px; padding: 14px 16px; font-size: 11px; color: #991b1b; margin: 20px 0; line-height: 2; }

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
                <div class="doc-title">رسید ضبط سپرده / جریمه</div>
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
            </div>
            <div style="clear: both;"></div>
        </div>
    </div>

    <div class="body-content">
        {{-- User Info --}}
        <div class="section">
            <div class="section-title">اطلاعات کاربر</div>
            <div class="info-grid">
                <div class="info-row"><div class="info-label">نام کاربر:</div><div class="info-value">{{ $metadata['user_name'] ?? '-' }}</div></div>
                <div class="info-row"><div class="info-label">ایمیل:</div><div class="info-value">{{ $metadata['user_email'] ?? '-' }}</div></div>
                <div class="info-row"><div class="info-label">شماره موبایل:</div><div class="info-value">{{ $metadata['user_phone'] ?? $metadata['user_mobile'] ?? '-' }}</div></div>
            </div>
        </div>

        {{-- Auction Info --}}
        <div class="section">
            <div class="section-title">اطلاعات مناقصه / کالا</div>
            <div class="info-grid">
                <div class="info-row"><div class="info-label">عنوان کالا:</div><div class="info-value">{{ $metadata['listing_title'] ?? '-' }}</div></div>
                <div class="info-row"><div class="info-label">شناسه مناقصه:</div><div class="info-value">@persian($metadata['auction_id'] ?? $metadata['auction_number'] ?? '-')</div></div>
                <div class="info-row"><div class="info-label">مبلغ سپرده:</div><div class="info-value">@persian(number_format($document->subtotal_amount)) تومان</div></div>
            </div>
        </div>

        {{-- Penalty Reason --}}
        <div class="section">
            <div class="section-title">دلیل ضبط سپرده / جریمه</div>
            <div class="reason-box">
                {{ $metadata['penalty_reason'] ?? $metadata['forfeit_reason'] ?? '-' }}
            </div>
        </div>

        {{-- Financial Details --}}
        <div class="section">
            <div class="section-title">جزئیات مالی</div>
            <table class="amounts-table">
                <tr><td>مبلغ سپرده / جریمه:</td><td>{{ number_format($document->subtotal_amount) }} تومان</td></tr>
                @if($document->penalty_amount > 0 && $document->penalty_amount != $document->subtotal_amount)
                <tr><td>مبلغ جریمه:</td><td>{{ number_format($document->penalty_amount) }} تومان</td></tr>
                @endif
                <tr class="total-row">
                    <td>مبلغ کل ضبط شده:</td>
                    <td>{{ number_format($document->total_amount) }} تومان</td>
                </tr>
            </table>

            <div class="penalty-box">
                <div class="label">مبلغ ضبط شده به نفع پلتفرم</div>
                <div class="amount">{{ number_format($document->total_amount) }} تومان</div>
            </div>
        </div>

        {{-- Disclaimer --}}
        <div class="disclaimer">
            <strong>توجه:</strong> این رسید به دلیل نقض قوانین و مقررات پلتفرم حراجینو توسط کاربر صادر شده است. طبق قوانین، سپرده شرکت‌کننده در مناقصه به دلیل عدم پایبندی به تعهدات ضبط گردیده است. حراجینو صرفاً بستر آنلاین معاملات است.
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
