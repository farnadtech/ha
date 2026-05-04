@extends('layouts.admin')

@section('title', 'گزارشات مالی')

@push('styles')
<link rel="stylesheet" href="{{ url('css/persian-datepicker-package.css') }}?v={{ now()->timestamp }}">
@endpush

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-8 gap-4">
        <h1 class="text-2xl lg:text-3xl font-bold">گزارشات مالی</h1>
        
        <!-- فیلتر بازه زمانی -->
        <form method="GET" action="{{ route('admin.financial-reports.index') }}" id="filterForm" class="flex flex-col sm:flex-row gap-3 w-full lg:w-auto">
            <div class="flex-1 sm:flex-none">
                <label class="block text-sm text-gray-600 mb-1">از تاریخ</label>
                <input type="text" 
                       name="start_date"
                       id="start_date"
                       value="{{ old('start_date', \Morilog\Jalali\Jalalian::fromCarbon($startDate)->format('Y/m/d H:i')) }}"
                       class="persian-datepicker-input px-4 py-2 border rounded-lg w-full sm:w-48"
                       placeholder="انتخاب تاریخ شروع"
                       autocomplete="off">
            </div>
            <div class="flex-1 sm:flex-none">
                <label class="block text-sm text-gray-600 mb-1">تا تاریخ</label>
                <input type="text" 
                       name="end_date"
                       id="end_date"
                       value="{{ old('end_date', \Morilog\Jalali\Jalalian::fromCarbon($endDate)->format('Y/m/d H:i')) }}"
                       class="persian-datepicker-input px-4 py-2 border rounded-lg w-full sm:w-48"
                       placeholder="انتخاب تاریخ پایان"
                       autocomplete="off">
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 w-full sm:w-auto">
                    اعمال فیلتر
                </button>
                <a href="{{ route('admin.financial-reports.export', ['start_date' => $startDate->format('Y-m-d'), 'end_date' => $endDate->format('Y-m-d')]) }}" 
                   class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 text-center w-full sm:w-auto">
                    دانلود CSV
                </a>
            </div>
        </form>
    </div>

    <!-- موجودی کیف پول سایت -->
    <div class="bg-gradient-to-r from-purple-600 to-blue-600 rounded-lg shadow-lg p-6 lg:p-8 mb-8 text-white">
        <h2 class="text-xl lg:text-2xl font-bold mb-4">موجودی کیف پول سایت</h2>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 lg:gap-6">
            <div>
                <p class="text-purple-200 text-sm mb-2">موجودی کل</p>
                <p class="text-2xl lg:text-3xl font-bold">@persian(number_format($siteWallet['balance'])) تومان</p>
            </div>
            <div>
                <p class="text-purple-200 text-sm mb-2">مبلغ فریز شده</p>
                <p class="text-2xl lg:text-3xl font-bold">@persian(number_format($siteWallet['frozen'])) تومان</p>
            </div>
            <div>
                <p class="text-purple-200 text-sm mb-2">قابل برداشت</p>
                <p class="text-2xl lg:text-3xl font-bold">@persian(number_format($siteWallet['available'])) تومان</p>
            </div>
        </div>
    </div>

    <!-- خلاصه درآمد -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-gray-600 text-sm font-medium">کل درآمد</h3>
                <span class="material-symbols-outlined text-green-600">payments</span>
            </div>
            <p class="text-2xl font-bold text-gray-900">@persian(number_format($summary['total_revenue'])) تومان</p>
            <p class="text-sm text-gray-500 mt-2">
                از {{ \Morilog\Jalali\Jalalian::fromCarbon($startDate)->format('Y/m/d') }} 
                تا {{ \Morilog\Jalali\Jalalian::fromCarbon($endDate)->format('Y/m/d') }}
            </p>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-gray-600 text-sm font-medium">کمیسیون‌ها</h3>
                <span class="material-symbols-outlined text-blue-600">account_balance</span>
            </div>
            <p class="text-2xl font-bold text-gray-900">@persian(number_format($summary['commissions'])) تومان</p>
            <p class="text-sm text-gray-500 mt-2">
                @persian(number_format($summary['commission_rate'], 1))% از حجم معاملات
            </p>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-gray-600 text-sm font-medium">سپرده‌های ضبط شده</h3>
                <span class="material-symbols-outlined text-red-600">block</span>
            </div>
            <p class="text-2xl font-bold text-gray-900">@persian(number_format($summary['forfeited_deposits'])) تومان</p>
            <p class="text-sm text-gray-500 mt-2">سپرده ضبط‌شده، جریمه و کسورات</p>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-gray-600 text-sm font-medium">معاملات موفق</h3>
                <span class="material-symbols-outlined text-purple-600">check_circle</span>
            </div>
            <p class="text-2xl font-bold text-gray-900">@persian(number_format($summary['successful_auctions']))</p>
            <p class="text-sm text-gray-500 mt-2">
                میانگین کمیسیون: @persian(number_format($summary['average_commission_per_sale'])) تومان
            </p>
        </div>
    </div>

    <!-- نمودار درآمد روزانه -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-8 overflow-hidden">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-lg font-bold text-gray-900">نمودار درآمد روزانه</h2>
                <p class="text-xs text-gray-500 mt-0.5">کمیسیون، سپرده ضبط‌شده و کل درآمد</p>
            </div>
        </div>
        <div id="admin-chart-container" style="position:relative;height:280px;"></div>
        <div id="admin-chart-labels" style="display:flex;gap:2px;margin-top:6px;overflow:hidden;direction:ltr;"></div>
        <div class="flex items-center gap-6 mt-4 justify-center flex-wrap">
            <span class="flex items-center gap-1.5 text-xs text-gray-500"><span style="width:12px;height:12px;border-radius:3px;background:#22c55e;display:inline-block;"></span>کل درآمد</span>
            <span class="flex items-center gap-1.5 text-xs text-gray-500"><span style="width:12px;height:12px;border-radius:3px;background:#3b82f6;display:inline-block;"></span>کمیسیون</span>
            <span class="flex items-center gap-1.5 text-xs text-gray-500"><span style="width:12px;height:12px;border-radius:3px;background:#f97316;display:inline-block;"></span>سپرده ضبط‌شده</span>
        </div>
    </div>

    <!-- آمار پلتفرم -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-xl lg:text-2xl font-bold mb-6">آمار کلی پلتفرم</h2>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
            <div class="text-center">
                <p class="text-gray-600 text-sm mb-2">کل کاربران</p>
                <p class="text-3xl font-bold text-blue-600">@persian(number_format($platformStats['total_users']))</p>
            </div>
            <div class="text-center">
                <p class="text-gray-600 text-sm mb-2">فروشندگان</p>
                <p class="text-3xl font-bold text-green-600">@persian(number_format($platformStats['total_sellers']))</p>
            </div>
            <div class="text-center">
                <p class="text-gray-600 text-sm mb-2">خریداران</p>
                <p class="text-3xl font-bold text-purple-600">@persian(number_format($platformStats['total_buyers']))</p>
            </div>
            <div class="text-center">
                <p class="text-gray-600 text-sm mb-2">حراج‌های فعال</p>
                <p class="text-3xl font-bold text-orange-600">@persian(number_format($platformStats['active_listings']))</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8 mb-8">
        <!-- فروشندگان برتر -->
        <div class="bg-white rounded-lg shadow-md p-6 overflow-hidden">
            <h2 class="text-xl lg:text-2xl font-bold mb-6">فروشندگان برتر</h2>
            <div class="space-y-4">
                @forelse($topSellers as $index => $seller)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div class="flex items-center gap-4">
                            <span class="text-2xl font-bold text-gray-400">@persian($index + 1)</span>
                            <div>
                                <p class="font-bold text-gray-900">{{ $seller['name'] }}</p>
                                <p class="text-sm text-gray-600">{{ $seller['email'] }}</p>
                            </div>
                        </div>
                        <div class="text-left">
                            <p class="font-bold text-green-600">@persian(number_format($seller['total_revenue'])) تومان</p>
                            <p class="text-sm text-gray-600">@persian($seller['total_sales']) فروش</p>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-8">داده‌ای یافت نشد</p>
                @endforelse
            </div>
        </div>

        <!-- خریداران برتر -->
        <div class="bg-white rounded-lg shadow-md p-6 overflow-hidden">
            <h2 class="text-xl lg:text-2xl font-bold mb-6">خریداران برتر</h2>
            <div class="space-y-4">
                @forelse($topBuyers as $index => $buyer)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div class="flex items-center gap-4">
                            <span class="text-2xl font-bold text-gray-400">@persian($index + 1)</span>
                            <div>
                                <p class="font-bold text-gray-900">{{ $buyer['name'] }}</p>
                                <p class="text-sm text-gray-600">{{ $buyer['email'] }}</p>
                            </div>
                        </div>
                        <div class="text-left">
                            <p class="font-bold text-blue-600">@persian(number_format($buyer['total_spent'])) تومان</p>
                            <p class="text-sm text-gray-600">@persian($buyer['total_purchases']) خرید</p>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-8">داده‌ای یافت نشد</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- آمار دسته‌بندی‌ها -->
    <div class="bg-white rounded-lg shadow-md p-6 overflow-hidden">
        <h2 class="text-xl lg:text-2xl font-bold mb-6">آمار دسته‌بندی‌ها</h2>
        <div class="overflow-x-auto -mx-6 px-6">
            <table class="w-full min-w-full">
                <thead>
                    <tr class="border-b">
                        <th class="text-right py-3 px-4 whitespace-nowrap">دسته‌بندی</th>
                        <th class="text-right py-3 px-4 whitespace-nowrap">تعداد حراج</th>
                        <th class="text-right py-3 px-4 whitespace-nowrap">ارزش کل</th>
                        <th class="text-right py-3 px-4 whitespace-nowrap">میانگین قیمت</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categoryStats as $stat)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-3 px-4 font-medium whitespace-nowrap">{{ $stat['category_name'] ?? 'نامشخص' }}</td>
                            <td class="py-3 px-4 whitespace-nowrap">@persian(number_format($stat['total_listings']))</td>
                            <td class="py-3 px-4 whitespace-nowrap">@persian(number_format($stat['total_value'])) تومان</td>
                            <td class="py-3 px-4 whitespace-nowrap">@persian(number_format($stat['average_price'])) تومان</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-8 text-gray-500">داده‌ای یافت نشد</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script src="{{ url('js/persian-datepicker-package.js') }}?v={{ now()->timestamp }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // datepickers
    const startDateInput = document.getElementById('start_date');
    if (startDateInput && !startDateInput.dataset.pickerInitialized) new PersianDatePicker(startDateInput);
    const endDateInput = document.getElementById('end_date');
    if (endDateInput && !endDateInput.dataset.pickerInitialized) new PersianDatePicker(endDateInput);

    // نمودار Canvas
    var dailyData = @json($dailyRevenue);
    var container = document.getElementById('admin-chart-container');
    var labelsEl  = document.getElementById('admin-chart-labels');
    if (!container || !dailyData || !dailyData.length) return;

    var labels   = dailyData.map(function(d){ return d.date; });
    var totals   = dailyData.map(function(d){ return d.total || 0; });
    var comms    = dailyData.map(function(d){ return d.commissions || 0; });
    var forfeits = dailyData.map(function(d){ return d.forfeited_deposits || 0; });
    var n = labels.length;
    var maxVal = Math.max.apply(null, totals.concat(comms).concat(forfeits).concat([1]));

    var W = container.offsetWidth || 800;
    var H = 280;
    container.innerHTML = '<canvas id="admin-sales-canvas" style="display:block;"></canvas>' +
        '<div id="admin-tooltip" style="position:absolute;background:rgba(15,23,42,.88);color:#fff;padding:7px 12px;border-radius:10px;font-size:12px;pointer-events:none;display:none;white-space:nowrap;z-index:10;box-shadow:0 4px 16px rgba(0,0,0,.2);"></div>';
    var canvas = document.getElementById('admin-sales-canvas');
    var tooltipEl = document.getElementById('admin-tooltip');
    var dpr = window.devicePixelRatio || 1;
    canvas.width  = W * dpr; canvas.height = H * dpr;
    canvas.style.width = W + 'px'; canvas.style.height = H + 'px';
    var ctx = canvas.getContext('2d');
    ctx.scale(dpr, dpr);

    var padL = 10, padR = 10, padT = 20, padB = 8;
    var chartW = W - padL - padR;
    var chartH = H - padT - padB;
    var gap = chartW / n;
    // 3 bars per group
    var groupW = Math.min(gap * 0.85, 48);
    var bw = groupW / 3;

    // Grid
    for (var g = 0; g <= 4; g++) {
        var gy = padT + chartH - (g / 4) * chartH;
        ctx.strokeStyle = g === 0 ? '#e2e8f0' : '#f1f5f9';
        ctx.lineWidth = g === 0 ? 1.5 : 1;
        ctx.beginPath(); ctx.moveTo(padL, gy); ctx.lineTo(W - padR, gy); ctx.stroke();
    }

    function drawBar(x, val, color1, color2) {
        if (val <= 0) return;
        var bh = Math.max(3, Math.round((val / maxVal) * chartH));
        var by = padT + chartH - bh;
        var r = Math.min(4, bw / 2, bh / 2);
        var grad = ctx.createLinearGradient(0, by, 0, by + bh);
        grad.addColorStop(0, color1); grad.addColorStop(1, color2);
        ctx.fillStyle = grad;
        ctx.shadowColor = color1 + '55'; ctx.shadowBlur = 6;
        ctx.beginPath();
        ctx.moveTo(x + r, by); ctx.lineTo(x + bw - r, by);
        ctx.quadraticCurveTo(x + bw, by, x + bw, by + r);
        ctx.lineTo(x + bw, by + bh); ctx.lineTo(x, by + bh);
        ctx.lineTo(x, by + r); ctx.quadraticCurveTo(x, by, x + r, by);
        ctx.closePath(); ctx.fill(); ctx.shadowBlur = 0;
    }

    for (var j = 0; j < n; j++) {
        var gx = padL + j * gap + (gap - groupW) / 2;
        drawBar(gx,          totals[j],   '#22c55e', '#bbf7d0');
        drawBar(gx + bw,     comms[j],    '#3b82f6', '#bfdbfe');
        drawBar(gx + bw * 2, forfeits[j], '#f97316', '#fed7aa');
    }

    // Hover
    canvas.onmousemove = function(e) {
        var rect = canvas.getBoundingClientRect();
        var mx = e.clientX - rect.left;
        var idx = Math.floor((mx - padL) / gap);
        if (idx < 0 || idx >= n) { tooltipEl.style.display = 'none'; return; }
        tooltipEl.style.display = 'block';
        tooltipEl.style.left = Math.min(mx + 14, W - 180) + 'px';
        tooltipEl.style.top = '6px';
        tooltipEl.innerHTML =
            '<span style="color:#86efac;font-size:11px;">' + labels[idx] + '</span><br>' +
            '<span style="color:#86efac;">●</span> کل: <strong>' + Number(totals[idx]).toLocaleString('fa-IR') + '</strong> ت<br>' +
            '<span style="color:#93c5fd;">●</span> کمیسیون: <strong>' + Number(comms[idx]).toLocaleString('fa-IR') + '</strong> ت<br>' +
            '<span style="color:#fdba74;">●</span> سپرده: <strong>' + Number(forfeits[idx]).toLocaleString('fa-IR') + '</strong> ت';
    };
    canvas.onmouseleave = function() { tooltipEl.style.display = 'none'; };

    // X labels
    var maxLabels = 12;
    var labelStep = n > maxLabels ? Math.ceil(n / maxLabels) : 1;
    var lHtml = '';
    for (var k = 0; k < n; k++) {
        var show = (k % labelStep === 0) || (k === n - 1);
        lHtml += '<div style="flex:1;text-align:center;font-size:10px;color:#94a3b8;overflow:hidden;white-space:nowrap;min-width:0;">' + (show ? labels[k] : '') + '</div>';
    }
    labelsEl.innerHTML = lHtml;
});
</script>
@endpush
@endsection
