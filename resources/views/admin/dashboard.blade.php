@extends('layouts.admin')

@section('title', 'داشبورد مدیریت')
@section('page-title', 'خوش آمدید، ' . auth()->user()->name)
@section('header-subtitle', 'گزارش کلی وضعیت بازار امروز')

@php
    $_isAdm = auth()->user()->isAdmin();
    $_can = fn(...$p) => $_isAdm || auth()->user()->hasAnyPermission($p);
    $_canListings = $_can('view_listings', 'manage_listings');
    $_canManageListings = $_can('manage_listings');
    $_canSellers = $_can('manage_sellers');
@endphp

@section('content')
<div class="space-y-8">
    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-blue-50 text-primary flex items-center justify-center">
                <span class="material-symbols-outlined">attach_money</span>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">درآمد ماه جاری</p>
                <h3 class="text-2xl font-black text-gray-900 mt-1">
                    @price($stats['total_sales'])
                    <span class="text-xs font-normal text-gray-400">تومان</span>
                </h3>
                <p class="text-xs {{ $stats['sales_growth'] >= 0 ? 'text-green-500' : 'text-red-500' }} flex items-center gap-1 mt-1 font-bold">
                    <span class="material-symbols-outlined text-[14px]">{{ $stats['sales_growth'] >= 0 ? 'trending_up' : 'trending_down' }}</span>
                    @persian(abs($stats['sales_growth']))٪ {{ $stats['sales_growth'] >= 0 ? 'رشد' : 'کاهش' }} نسبت به ماه قبل
                </p>
                <p class="text-xs text-gray-400 mt-0.5">ماه قبل: @price($stats['prev_month_sales']) تومان</p>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-orange-50 text-secondary flex items-center justify-center">
                <span class="material-symbols-outlined">gavel</span>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">مزایده‌های فعال</p>
                <h3 class="text-2xl font-black text-gray-900 mt-1">@persian($stats['active_auctions'])</h3>
                <p class="text-xs {{ $stats['auctions_growth'] >= 0 ? 'text-green-500' : 'text-red-500' }} flex items-center gap-1 mt-1 font-bold">
                    <span class="material-symbols-outlined text-[14px]">{{ $stats['auctions_growth'] >= 0 ? 'trending_up' : 'trending_down' }}</span>
                    @persian(abs($stats['auctions_growth']))٪ {{ $stats['auctions_growth'] >= 0 ? 'افزایش' : 'کاهش' }}
                </p>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-purple-50 text-purple-600 flex items-center justify-center">
                <span class="material-symbols-outlined">group</span>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">کل کاربران</p>
                <h3 class="text-2xl font-black text-gray-900 mt-1">@persian($stats['active_users'])</h3>
                <p class="text-xs {{ $stats['users_growth'] >= 0 ? 'text-green-500' : 'text-red-500' }} flex items-center gap-1 mt-1 font-bold">
                    <span class="material-symbols-outlined text-[14px]">{{ $stats['users_growth'] >= 0 ? 'trending_up' : 'trending_down' }}</span>
                    @persian(abs($stats['users_growth']))٪ {{ $stats['users_growth'] >= 0 ? 'رشد ماهانه' : 'کاهش ماهانه' }}
                </p>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-yellow-50 text-yellow-600 flex items-center justify-center">
                <span class="material-symbols-outlined">verified</span>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">در انتظار تایید</p>
                <h3 class="text-2xl font-black text-gray-900 mt-1">@persian($stats['pending_approvals'])</h3>
                <p class="text-xs text-gray-400 mt-1">
                    @persian($stats['pending_sellers']) فروشنده / @persian($stats['pending_listings']) کالا
                </p>
            </div>
        </div>
    </div>

    <!-- Chart and Pending Sellers -->
    <div class="grid grid-cols-1 {{ $_canSellers ? 'lg:grid-cols-3' : '' }} gap-8">
        <!-- Activity Chart -->
        <div class="{{ $_canSellers ? 'lg:col-span-2' : '' }} bg-white p-6 rounded-2xl border border-gray-200 shadow-sm">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">مزایده‌های فعال</h3>
                    <p class="text-xs text-gray-400 mt-0.5">تعداد مزایده‌های فعال در ۷ روز گذشته</p>
                </div>
                <div class="flex items-center gap-2 text-sm text-gray-500">
                    <span class="w-3 h-3 rounded-full bg-primary inline-block"></span>
                    مزایده فعال
                </div>
            </div>
            <div class="w-full h-64">
                <canvas id="auctionChart"></canvas>
            </div>
        </div>

        <!-- Pending Sellers Approval -->
        @if($_canSellers)
        <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm flex flex-col">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-gray-900">تایید فروشندگان</h3>
                <a class="text-sm text-primary font-bold hover:underline" href="{{ route('admin.sellers.index', ['status' => 'pending']) }}">مشاهده همه</a>
            </div>
            <div class="flex-1 overflow-y-auto space-y-4 pr-1">
                @forelse($pendingSellers ?? [] as $seller)
                    <div class="flex items-center gap-3 p-3 rounded-xl bg-gray-50 border border-gray-100">
                        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-primary font-bold">
                            {{ mb_substr($seller->name, 0, 2) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <a href="{{ route('admin.sellers.show', $seller) }}" class="text-sm font-bold text-gray-900 truncate hover:text-primary transition-colors block">{{ $seller->name }}</a>
                            <p class="text-xs text-gray-500 truncate">{{ $seller->store->store_name ?? 'فروشگاه' }}</p>
                        </div>
                        <div class="flex gap-1">
                            <form method="POST" action="{{ route('admin.sellers.approve', $seller) }}" class="inline">
                                @csrf
                                <button type="submit" class="p-1.5 text-green-600 bg-green-100 rounded-lg hover:bg-green-200 transition-colors" title="تایید فروشنده">
                                    <span class="material-symbols-outlined text-lg">check</span>
                                </button>
                            </form>
                            <button type="button" onclick="showRejectModal({{ $seller->id }}, '{{ $seller->name }}')" class="p-1.5 text-red-600 bg-red-100 rounded-lg hover:bg-red-200 transition-colors" title="رد درخواست">
                                <span class="material-symbols-outlined text-lg">close</span>
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-gray-400">
                        <span class="material-symbols-outlined text-5xl mb-2">check_circle</span>
                        <p class="text-sm">همه فروشندگان تایید شده‌اند</p>
                    </div>
                @endforelse
            </div>
        </div>
        @endif
    </div>
    @if($_canListings)
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h3 class="text-lg font-bold text-gray-900">آخرین مزایده‌ها</h3>
                <p class="text-sm text-gray-500 mt-1">لیست ۱۰ مزایده آخر ثبت شده در سیستم</p>
            </div>
            <div class="flex gap-2">
                <button class="px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">فیلترها</button>
                <button class="px-4 py-2 text-sm font-medium text-white bg-primary rounded-lg hover:bg-blue-600 transition-colors shadow-lg shadow-blue-500/20">خروجی اکسل</button>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-right">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-100 text-xs text-gray-500 font-semibold uppercase tracking-wider">
                        <th class="px-6 py-4">نام محصول</th>
                        <th class="px-6 py-4">فروشنده</th>
                        <th class="px-6 py-4">آخرین پیشنهاد</th>
                        <th class="px-6 py-4 text-center">وضعیت</th>
                        <th class="px-6 py-4 text-center">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($recentListings ?? [] as $listing)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-lg bg-gray-100 overflow-hidden shrink-0">
                                        @if($listing->images->count() > 0)
                                            <img alt="{{ $listing->title }}" class="w-full h-full object-cover" src="{{ url('storage/' . $listing->images->first()->file_path) }}"/>
                                        @else
                                            <div class="w-full h-full flex items-center justify-center">
                                                <span class="material-symbols-outlined text-gray-400">image</span>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-gray-900">{{ $listing->title }}</p>
                                        <p class="text-xs text-gray-500">شناسه: #@persian($listing->id)</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-gray-700">{{ $listing->seller->store->store_name ?? $listing->seller->name }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-bold text-gray-900">
                                    @price($listing->current_price ?? $listing->starting_price)
                                    <span class="text-xs font-normal text-gray-500">تومان</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($listing->status === 'active')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">فعال</span>
                                @elseif($listing->status === 'pending' && $listing->approved_at)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">در انتظار شروع</span>
                                @elseif($listing->status === 'pending')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">در انتظار تایید</span>
                                @elseif($listing->status === 'ended')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">پایان یافته</span>
                                @elseif($listing->status === 'completed')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">تکمیل شده</span>
                                @elseif($listing->status === 'suspended')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800">معلق شده</span>
                                @elseif($listing->status === 'cancelled')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">لغو شده</span>
                                @elseif($listing->status === 'failed')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">ناموفق</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">نامشخص</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.listings.show', $listing) }}" class="p-1.5 text-gray-500 hover:text-primary hover:bg-blue-50 rounded-lg transition-colors">
                                        <span class="material-symbols-outlined text-lg">visibility</span>
                                    </a>
                                    @if($_canManageListings)
                                    <a href="{{ route('admin.listings.edit', $listing) }}" class="p-1.5 text-gray-500 hover:text-primary hover:bg-blue-50 rounded-lg transition-colors">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                    </a>
                                    <form method="POST" action="{{ route('admin.listings.destroy', $listing) }}" class="inline" onsubmit="return confirm('آیا مطمئن هستید؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-gray-500 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                            <span class="material-symbols-outlined text-lg">delete</span>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                                <span class="material-symbols-outlined text-5xl mb-2">inbox</span>
                                <p>هیچ مزایده‌ای یافت نشد</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if(isset($recentListings) && $recentListings->count() > 0)
            <div class="p-4 border-t border-gray-100 flex items-center justify-between">
                <span class="text-xs text-gray-500">نمایش @persian($recentListings->firstItem() ?? 1) تا @persian($recentListings->lastItem() ?? 10) از @persian($recentListings->total()) مورد</span>
                <div class="flex gap-1">
                    @if($recentListings->onFirstPage())
                        <span class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 text-gray-300">
                            <span class="material-symbols-outlined text-sm">chevron_right</span>
                        </span>
                    @else
                        <a href="{{ $recentListings->previousPageUrl() }}" class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 text-gray-500 hover:bg-gray-50">
                            <span class="material-symbols-outlined text-sm">chevron_right</span>
                        </a>
                    @endif
                    
                    @foreach($recentListings->getUrlRange(1, $recentListings->lastPage()) as $page => $url)
                        @if($page == $recentListings->currentPage())
                            <span class="w-8 h-8 flex items-center justify-center rounded-lg bg-primary text-white font-medium text-sm">@persian($page)</span>
                        @else
                            <a href="{{ $url }}" class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 text-gray-500 hover:bg-gray-50 text-sm">@persian($page)</a>
                        @endif
                    @endforeach
                    
                    @if($recentListings->hasMorePages())
                        <a href="{{ $recentListings->nextPageUrl() }}" class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 text-gray-500 hover:bg-gray-50">
                            <span class="material-symbols-outlined text-sm">chevron_left</span>
                        </a>
                    @else
                        <span class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 text-gray-300">
                            <span class="material-symbols-outlined text-sm">chevron_left</span>
                        </span>
                    @endif
                </div>
            </div>
        @endif
    </div>
    @endif
</div>

@if($_canSellers)
<!-- Reject Seller Modal -->
<div id="rejectModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-gray-900">رد درخواست فروشندگی</h3>
            <button onclick="closeRejectModal()" class="text-gray-400 hover:text-gray-600">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <form id="rejectForm" method="POST" action="">
            @csrf
            <div class="mb-4">
                <p class="text-sm text-gray-600 mb-3">آیا از رد درخواست فروشندگی <span id="sellerName" class="font-bold"></span> مطمئن هستید؟</p>
                <label class="block text-sm font-medium text-gray-700 mb-2">دلیل رد درخواست:</label>
                <textarea name="reason" rows="4" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary" placeholder="لطفا دلیل رد درخواست را وارد کنید..."></textarea>
            </div>
            <div class="flex gap-2 justify-end">
                <button type="button" onclick="closeRejectModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">انصراف</button>
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700">رد درخواست</button>
            </div>
        </form>
    </div>
</div>
@endif

<script src="{{ asset('js/chart.umd.min.js') }}"></script>
<script>
@if($_canSellers)
function showRejectModal(sellerId, sellerName) {
    const modal = document.getElementById('rejectModal');
    const form = document.getElementById('rejectForm');
    const nameSpan = document.getElementById('sellerName');
    
    form.action = `{{ url('admin/sellers') }}/${sellerId}/reject`;
    nameSpan.textContent = sellerName;
    modal.classList.remove('hidden');
}

function closeRejectModal() {
    const modal = document.getElementById('rejectModal');
    modal.classList.add('hidden');
}

// Close modal on outside click
document.getElementById('rejectModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeRejectModal();
    }
});
@endif

// Auction Chart
(function() {
    const labels = @json($chartLabels);
    const data   = @json($chartData);

    const ctx = document.getElementById('auctionChart');
    if (!ctx) return;

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'مزایده فعال',
                data: data,
                borderColor: '#135bec',
                backgroundColor: 'rgba(19,91,236,0.08)',
                borderWidth: 2.5,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#135bec',
                pointBorderWidth: 2,
                pointRadius: 5,
                fill: true,
                tension: 0.4,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    rtl: true,
                    callbacks: {
                        label: ctx => ' ' + ctx.parsed.y + ' مزایده فعال',
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { font: { family: 'Tahoma', size: 11 }, color: '#9ca3af' }
                },
                y: {
                    beginAtZero: true,
                    grid: { color: '#f3f4f6', drawBorder: false },
                    ticks: {
                        font: { family: 'Tahoma', size: 11 },
                        color: '#9ca3af',
                        stepSize: 1,
                        precision: 0,
                    }
                }
            }
        }
    });
})();
</script>
@endsection
