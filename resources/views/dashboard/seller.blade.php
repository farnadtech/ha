@extends('layouts.seller')

@section('title', 'داشبورد فروشنده')
@section('page-title', 'خوش آمدید، ' . (optional(auth()->user()->store)->store_name ?? auth()->user()->name) . ' 👋')
@section('page-subtitle', 'خلاصه وضعیت فروشگاه شما امروز')

@section('content')
<div class="space-y-8">

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-6 gap-4">
        <div class="bg-white/80 backdrop-blur-sm p-5 rounded-3xl border border-surface-200/60 shadow-soft flex items-center gap-3 hover:shadow-medium hover:-translate-y-0.5 transition-all">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-50 to-violet-50 text-indigo-600 flex items-center justify-center flex-shrink-0 border border-indigo-100/40">
                <span class="material-symbols-outlined text-xl">payments</span>
            </div>
            <div>
                <p class="text-xs text-surface-500">درآمد تکمیل‌شده</p>
                <h3 class="text-lg font-black text-surface-900">
                    @persian(number_format($stats['net_revenue'] ?? 0))
                    <span class="text-xs font-normal text-surface-400">ت</span>
                </h3>
            </div>
        </div>

        <div class="bg-white/80 backdrop-blur-sm p-5 rounded-3xl border border-surface-200/60 shadow-soft flex items-center gap-3 hover:shadow-medium hover:-translate-y-0.5 transition-all">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-rose-50 to-orange-50 text-rose-500 flex items-center justify-center flex-shrink-0 border border-rose-100/40">
                <span class="material-symbols-outlined text-xl">percent</span>
            </div>
            <div>
                <p class="text-xs text-surface-500">کمیسیون پرداختی</p>
                <h3 class="text-lg font-black text-surface-900">
                    @persian(number_format($stats['total_commission_paid'] ?? 0))
                    <span class="text-xs font-normal text-surface-400">ت</span>
                </h3>
            </div>
        </div>

        <div class="bg-white/80 backdrop-blur-sm p-5 rounded-3xl border border-surface-200/60 shadow-soft flex items-center gap-3 hover:shadow-medium hover:-translate-y-0.5 transition-all">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-50 to-orange-50 text-amber-600 flex items-center justify-center flex-shrink-0 border border-amber-100/40">
                <span class="material-symbols-outlined text-xl">gavel</span>
            </div>
            <div>
                <p class="text-xs text-surface-500">مزایده فعال</p>
                <h3 class="text-lg font-black text-surface-900">@persian($stats['active_auctions'] ?? 0)</h3>
            </div>
        </div>

        <div class="bg-white/80 backdrop-blur-sm p-5 rounded-3xl border border-surface-200/60 shadow-soft flex items-center gap-3 hover:shadow-medium hover:-translate-y-0.5 transition-all">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-yellow-50 to-amber-50 text-yellow-600 flex items-center justify-center flex-shrink-0 border border-yellow-100/40">
                <span class="material-symbols-outlined text-xl">pending</span>
            </div>
            <div>
                <p class="text-xs text-surface-500">نیاز به تایید</p>
                <h3 class="text-lg font-black text-surface-900">@persian($stats['pending_listings'] ?? 0)</h3>
            </div>
        </div>

        <div class="bg-white/80 backdrop-blur-sm p-5 rounded-3xl border border-surface-200/60 shadow-soft flex items-center gap-3 hover:shadow-medium hover:-translate-y-0.5 transition-all">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-violet-50 to-purple-50 text-violet-600 flex items-center justify-center flex-shrink-0 border border-violet-100/40">
                <span class="material-symbols-outlined text-xl">schedule</span>
            </div>
            <div>
                <p class="text-xs text-surface-500">منتظر شروع</p>
                <h3 class="text-lg font-black text-surface-900">@persian($stats['scheduled_listings'] ?? 0)</h3>
            </div>
        </div>

        <div class="bg-white/80 backdrop-blur-sm p-5 rounded-3xl border border-surface-200/60 shadow-soft flex items-center gap-3 hover:shadow-medium hover:-translate-y-0.5 transition-all">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-emerald-50 to-green-50 text-emerald-600 flex items-center justify-center flex-shrink-0 border border-emerald-100/40">
                <span class="material-symbols-outlined text-xl">check_circle</span>
            </div>
            <div>
                <p class="text-xs text-surface-500">تکمیل شده</p>
                <h3 class="text-lg font-black text-surface-900">@persian($stats['completed_auctions'] ?? 0)</h3>
            </div>
        </div>
    </div>

    {{-- Financial Breakdown --}}
    <div class="bg-white/80 backdrop-blur-sm rounded-3xl border border-surface-200/60 shadow-soft overflow-hidden">
        <div class="p-6 border-b border-surface-100 flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-surface-900">گزارش مالی سفارشات</h3>
                <p class="text-xs text-surface-500 mt-0.5">تفکیک درآمد بر اساس وضعیت سفارش</p>
            </div>
            <div class="text-left">
                <p class="text-xs text-surface-400">مجموع کل سفارشات</p>
                <p class="text-lg font-black text-surface-900">
                    @persian(number_format($grandTotal))
                    <span class="text-xs font-normal text-surface-400">تومان</span>
                </p>
            </div>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($financials as $status => $info)
                @if($info['count'] > 0)
                <div class="bg-{{ $info['color'] }}-50/80 border border-{{ $info['color'] }}-100/60 rounded-2xl p-4 hover:shadow-sm transition-shadow">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-medium text-{{ $info['color'] }}-700">{{ $info['label'] }}</span>
                        <span class="text-xs bg-{{ $info['color'] }}-100/80 text-{{ $info['color'] }}-700 px-2 py-0.5 rounded-xl font-bold">
                            @persian($info['count'])
                        </span>
                    </div>
                    <p class="text-base font-black text-{{ $info['color'] }}-900">
                        @persian(number_format($info['total']))
                    </p>
                    <p class="text-xs text-{{ $info['color'] }}-600 mt-0.5">تومان</p>
                    @if($grandTotal > 0)
                    <div class="mt-2 h-1 bg-{{ $info['color'] }}-100 rounded-full overflow-hidden">
                        <div class="h-full bg-{{ $info['color'] }}-400 rounded-full"
                             style="width: {{ min(100, round(($info['total'] / $grandTotal) * 100)) }}%"></div>
                    </div>
                    <p class="text-xs text-{{ $info['color'] }}-500 mt-1">
                        @persian(round(($info['total'] / $grandTotal) * 100))٪ از کل
                    </p>
                    @endif
                </div>
                @endif
                @endforeach
                @if($grandCount === 0)
                <div class="col-span-4 text-center py-8 text-surface-400">
                    <span class="material-symbols-outlined text-4xl block mb-2">receipt_long</span>
                    هنوز سفارشی ثبت نشده
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Sales Chart with period selector --}}
    <div class="bg-white/80 backdrop-blur-sm rounded-3xl border border-surface-200/60 shadow-soft overflow-hidden">
        <div class="p-6 border-b border-surface-100 flex items-center justify-between gap-4">
            <div>
                <h3 class="text-base font-bold text-surface-900">نمودار فروش</h3>
                <p class="text-xs text-surface-500 mt-0.5">شامل: تکمیل‌شده، در پردازش، ارسال‌شده، تحویل‌شده، پرداخت‌شده</p>
            </div>
            <div class="flex gap-1 flex-wrap justify-end">
                @foreach([7=>'۷ روز', 30=>'۱ ماه', 90=>'۳ ماه', 180=>'۶ ماه', 365=>'۱ سال'] as $d => $label)
                <button onclick="loadChart({{ $d }}, this)"
                        data-days="{{ $d }}"
                        class="chart-btn px-3 py-1.5 rounded-xl text-xs font-semibold transition-all {{ $d === 7 ? 'bg-gradient-to-r from-indigo-500 to-violet-500 text-white shadow-sm' : 'bg-surface-100 text-surface-600 hover:bg-surface-200' }}">
                    {{ $label }}
                </button>
                @endforeach
            </div>
        </div>
        <div class="p-6">
            <div id="chart-container" style="height:220px;position:relative;"></div>
            <div id="chart-labels" style="display:flex;gap:2px;margin-top:4px;overflow:hidden;direction:ltr;"></div>
        </div>
    </div>

    {{-- Active/Pending/Scheduled Listings --}}
    <div class="bg-white/80 backdrop-blur-sm rounded-3xl border border-surface-200/60 shadow-soft overflow-hidden">
        <div class="p-6 border-b border-surface-100 flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-surface-900">آگهی‌های من</h3>
                <p class="text-xs text-surface-500 mt-0.5">فعال، در انتظار تایید و زمان‌بندی‌شده</p>
            </div>
            <a href="{{ route('listings.create') }}"
               class="px-4 py-2 text-xs font-semibold text-white bg-gradient-to-r from-indigo-500 to-violet-500 rounded-2xl hover:shadow-md hover:-translate-y-0.5 transition-all">
                + افزودن آگهی
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-right text-sm">
                <thead>
                    <tr class="bg-surface-50/80 border-b border-surface-100 text-xs text-surface-500 font-semibold">
                        <th class="px-5 py-3.5">محصول</th>
                        <th class="px-5 py-3.5">قیمت فعلی</th>
                        <th class="px-5 py-3.5">زمان</th>
                        <th class="px-5 py-3.5 text-center">وضعیت</th>
                        <th class="px-5 py-3.5 text-center">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-100/60">
                    @forelse($activeListings as $listing)
                    <tr class="hover:bg-surface-50/50 transition-colors">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                @if($listing->images->count() > 0)
                                    <img src="{{ $listing->images->first()->url }}" alt="{{ $listing->title }}"
                                         class="w-11 h-11 rounded-xl object-cover flex-shrink-0 border border-surface-200/40">
                                @else
                                    <div class="w-11 h-11 rounded-xl bg-surface-100 flex items-center justify-center flex-shrink-0">
                                        <span class="material-symbols-outlined text-surface-400 text-base">image</span>
                                    </div>
                                @endif
                                <div>
                                    <p class="font-semibold text-surface-900">{{ Str::limit($listing->title, 30) }}</p>
                                    <p class="text-xs text-surface-400">شروع: @persian(number_format($listing->starting_price)) ت</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 font-bold text-surface-900">
                            @persian(number_format($listing->current_price ?? $listing->starting_price))
                            <span class="text-xs font-normal text-surface-400">ت</span>
                        </td>
                        <td class="px-5 py-3.5 text-surface-500 text-xs">
                            @if($listing->status === 'scheduled' && $listing->starts_at)
                                شروع: {{ $listing->starts_at->diffForHumans() }}
                            @elseif($listing->ends_at)
                                {{ $listing->ends_at > now() ? 'پایان: '.$listing->ends_at->diffForHumans() : 'پایان یافته' }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            @if($listing->status === 'active')
                                <span class="inline-flex px-2.5 py-1 rounded-xl text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100/60">فعال</span>
                            @elseif($listing->status === 'pending')
                                <span class="inline-flex px-2.5 py-1 rounded-xl text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-100/60">نیاز به تایید</span>
                            @elseif($listing->status === 'scheduled')
                                <span class="inline-flex px-2.5 py-1 rounded-xl text-xs font-semibold bg-violet-50 text-violet-700 border border-violet-100/60">منتظر شروع</span>
                            @else
                                <span class="inline-flex px-2.5 py-1 rounded-xl text-xs font-semibold bg-surface-100 text-surface-600 border border-surface-200/60">{{ $listing->status }}</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <a href="{{ route('listings.show', $listing) }}"
                               class="p-2 text-surface-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition-all inline-flex">
                                <span class="material-symbols-outlined text-base">visibility</span>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-5 py-10 text-center text-surface-400">
                            <span class="material-symbols-outlined text-4xl block mb-2">inventory_2</span>
                            هیچ آگهی‌ای وجود ندارد
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Recent Orders --}}
    @if($recentOrders->count() > 0)
    <div class="bg-white/80 backdrop-blur-sm rounded-3xl border border-surface-200/60 shadow-soft overflow-hidden">
        <div class="p-6 border-b border-surface-100">
            <h3 class="text-base font-bold text-surface-900">سفارشات اخیر</h3>
            <p class="text-xs text-surface-500 mt-0.5">آخرین سفارشات دریافت‌شده</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-right text-sm">
                <thead>
                    <tr class="bg-surface-50/80 border-b border-surface-100 text-xs text-surface-500 font-semibold">
                        <th class="px-5 py-3.5">شماره سفارش</th>
                        <th class="px-5 py-3.5">خریدار</th>
                        <th class="px-5 py-3.5">مبلغ</th>
                        <th class="px-5 py-3.5">وضعیت</th>
                        <th class="px-5 py-3.5">تاریخ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-100/60">
                    @foreach($recentOrders as $order)
                    <tr class="hover:bg-surface-50/50 transition-colors">
                        <td class="px-5 py-3.5 font-bold text-surface-900">{{ $order->order_number }}</td>
                        <td class="px-5 py-3.5 text-surface-700">{{ $order->buyer->name ?? '-' }}</td>
                        <td class="px-5 py-3.5 font-bold text-surface-900">
                            @persian(number_format($order->total))
                            <span class="text-xs font-normal text-surface-400">ت</span>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="inline-flex px-2.5 py-1 rounded-xl text-xs font-semibold {{ order_status_color($order->status) }}">
                                {{ order_status_label($order->status) }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-surface-500 text-xs">{{ $order->created_at->diffForHumans() }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

</div>

<script>
var chartData = @json($chartData);

function renderChart(data) {
    var container = document.getElementById('chart-container');
    var labelsEl  = document.getElementById('chart-labels');
    if (!container) return;

    var values = data.values.slice();
    var labels = data.labels.slice();
    var maxVal = data.max || 1;
    var hasData = values.some(function(v){ return v > 0; });

    if (!hasData) {
        container.innerHTML = '<div style="width:100%;display:flex;flex-direction:column;align-items:center;justify-content:center;color:#9ca3af;font-size:14px;gap:8px;height:100%"><span style="font-size:36px;font-family:\'Material Symbols Outlined\'">bar_chart</span><span>هنوز فروشی در این بازه ثبت نشده</span></div>';
        labelsEl.innerHTML = '';
        return;
    }

    // Limit bars
    var maxBars = 60;
    if (values.length > maxBars) {
        var step = Math.ceil(values.length / maxBars);
        var sv = [], sl = [];
        for (var i = 0; i < values.length; i += step) { sv.push(values[i]); sl.push(labels[i]); }
        values = sv; labels = sl;
        maxVal = Math.max.apply(null, values.concat([1]));
    }

    var n = values.length;
    var W = container.offsetWidth || 600;
    var H = 220;
    container.innerHTML = '<canvas id="sales-canvas" style="display:block;"></canvas>' +
        '<div id="chart-tooltip" style="position:absolute;background:rgba(15,23,42,.88);color:#fff;padding:7px 12px;border-radius:10px;font-size:12px;pointer-events:none;display:none;white-space:nowrap;z-index:10;box-shadow:0 4px 16px rgba(0,0,0,.2);"></div>';
    var canvas = document.getElementById('sales-canvas');
    var tooltipEl = document.getElementById('chart-tooltip');
    var dpr = window.devicePixelRatio || 1;
    canvas.width  = W * dpr;
    canvas.height = H * dpr;
    canvas.style.width  = W + 'px';
    canvas.style.height = H + 'px';
    var ctx = canvas.getContext('2d');
    ctx.scale(dpr, dpr);

    var padL = 10, padR = 10, padT = 20, padB = 8;
    var chartW = W - padL - padR;
    var chartH = H - padT - padB;
    var gap = chartW / n;
    var barW = Math.max(3, Math.min(gap * 0.65, 36));

    // Grid lines
    for (var g = 0; g <= 4; g++) {
        var gy = padT + chartH - (g / 4) * chartH;
        ctx.strokeStyle = g === 0 ? '#e2e8f0' : '#f1f5f9';
        ctx.lineWidth = g === 0 ? 1.5 : 1;
        ctx.beginPath(); ctx.moveTo(padL, gy); ctx.lineTo(W - padR, gy); ctx.stroke();
    }

    // Bars with gradient + rounded top
    for (var j = 0; j < n; j++) {
        var val = values[j];
        var bh = val > 0 ? Math.max(4, Math.round((val / maxVal) * chartH)) : 3;
        var bx = padL + j * gap + (gap - barW) / 2;
        var by = padT + chartH - bh;
        var r  = Math.min(5, barW / 2, bh / 2);

        if (val > 0) {
            var grad = ctx.createLinearGradient(0, by, 0, by + bh);
            grad.addColorStop(0, '#6366f1');
            grad.addColorStop(1, '#c7d2fe');
            ctx.fillStyle = grad;
            ctx.shadowColor = 'rgba(99,102,241,0.3)';
            ctx.shadowBlur = 8;
        } else {
            ctx.fillStyle = '#e2e8f0';
            ctx.shadowBlur = 0;
        }

        ctx.beginPath();
        ctx.moveTo(bx + r, by);
        ctx.lineTo(bx + barW - r, by);
        ctx.quadraticCurveTo(bx + barW, by, bx + barW, by + r);
        ctx.lineTo(bx + barW, by + bh);
        ctx.lineTo(bx, by + bh);
        ctx.lineTo(bx, by + r);
        ctx.quadraticCurveTo(bx, by, bx + r, by);
        ctx.closePath();
        ctx.fill();
        ctx.shadowBlur = 0;
    }

    // Hover tooltip
    canvas.onmousemove = function(e) {
        var rect = canvas.getBoundingClientRect();
        var mx = e.clientX - rect.left;
        var idx = Math.floor((mx - padL) / gap);
        if (idx < 0 || idx >= n) { tooltipEl.style.display = 'none'; return; }
        var v = values[idx], l = labels[idx];
        tooltipEl.style.display = 'block';
        tooltipEl.style.left = Math.min(mx + 14, W - 150) + 'px';
        tooltipEl.style.top  = '6px';
        tooltipEl.innerHTML = '<span style="color:#a5b4fc;font-size:11px;">' + l + '</span><br>' +
            (v > 0 ? '<strong style="font-size:13px;">' + Number(v).toLocaleString('fa-IR') + '</strong> تومان' : '<span style="color:#94a3b8">بدون فروش</span>');
    };
    canvas.onmouseleave = function() { tooltipEl.style.display = 'none'; };

    // X labels
    var maxLabels = 10;
    var labelStep = n > maxLabels ? Math.ceil(n / maxLabels) : 1;
    var labelsHtml = '';
    for (var k = 0; k < n; k++) {
        var parts = labels[k].split('/');
        var short = parts.length >= 3 ? parts[1] + '/' + parts[2] : labels[k];
        var show = (k % labelStep === 0) || (k === n - 1);
        labelsHtml += '<div style="flex:1;text-align:center;font-size:10px;color:#94a3b8;overflow:hidden;white-space:nowrap;min-width:0;">' + (show ? short : '') + '</div>';
    }
    labelsEl.innerHTML = labelsHtml;
}

function loadChart(days, btn) {
    // Update active button
    document.querySelectorAll('.chart-btn').forEach(function(b) {
        b.style.background = '';
        b.style.color = '';
        b.className = b.className.replace('bg-gradient-to-r from-indigo-500 to-violet-500 text-white shadow-sm', 'bg-surface-100 text-surface-600');
    });
    if (btn) {
        btn.className = btn.className.replace('bg-surface-100 text-surface-600', 'bg-gradient-to-r from-indigo-500 to-violet-500 text-white shadow-sm');
    }

    document.getElementById('chart-container').innerHTML =
        '<div style="width:100%;display:flex;align-items:center;justify-content:center;color:#9ca3af;height:100%"><span style="font-size:24px">⟳</span></div>';

    fetch('{{ route("dashboard.chart-data") }}?days=' + days, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(function(r){ return r.json(); })
    .then(function(data){ renderChart(data); })
    .catch(function(){ document.getElementById('chart-container').innerHTML = '<div style="color:red;padding:20px">خطا در بارگذاری</div>'; });
}

// Initial render
document.addEventListener('DOMContentLoaded', function() {
    renderChart(chartData);
});
</script>
@endsection
