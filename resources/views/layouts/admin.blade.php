<!DOCTYPE html>
<html dir="rtl" lang="fa">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0, viewport-fit=cover" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $siteName = \App\Models\SiteSetting::get('site_name', 'حراجیو');
        $siteTagline = \App\Models\SiteSetting::get('site_tagline', '');
        $siteFavicon = \App\Models\SiteSetting::get('site_favicon', '');
        $faviconUrl = $siteFavicon ? rtrim(config('app.url'), '/') . '/storage/' . $siteFavicon : '';
        $primaryColor = \App\Models\SiteSetting::get('color_primary', '#6366f1');
        $primaryHover = \App\Models\SiteSetting::get('color_primary_hover', '#4f46e5');
        $titleSuffix = $siteTagline ? ' | ' . $siteName . ' - ' . $siteTagline : ' | ' . $siteName;
    @endphp
    <title>@yield('title', 'داشبورد مدیریت'){{ $titleSuffix }}</title>
    @if($faviconUrl)
    <link rel="icon" type="image/png" href="{{ $faviconUrl }}">
    <link rel="shortcut icon" href="{{ $faviconUrl }}">
    @endif
    
    <link href="{{ asset('css/app.css') }}" rel="stylesheet"/>
    <link href="{{ asset('css/vazirmatn-local.css') }}" rel="stylesheet"/>
    <link href="{{ asset('css/material-symbols-local.css') }}" rel="stylesheet"/>
    <link href="{{ asset('css/select-fix.css') }}" rel="stylesheet"/>
    <style>
    :root {
        --color-primary: {{ $primaryColor }};
        --color-primary-hover: {{ $primaryHover }};
        --color-primary-rgb: {{ hexdec(substr($primaryColor, 1, 2)) }}, {{ hexdec(substr($primaryColor, 3, 2)) }}, {{ hexdec(substr($primaryColor, 5, 2)) }};
    }
    .text-primary-dyn { color: var(--color-primary) !important; }
    .bg-primary-dyn { background-color: var(--color-primary) !important; }
    .border-primary-dyn { border-color: var(--color-primary) !important; }
    .bg-primary-dyn-8 { background-color: rgba(var(--color-primary-rgb), 0.08); }
    .btn-primary-dyn { background: linear-gradient(135deg, var(--color-primary), var(--color-primary-hover)); color: #fff; transition: all 0.2s; }
    .btn-primary-dyn:hover { box-shadow: 0 4px 15px rgba(var(--color-primary-rgb), 0.35); transform: translateY(-1px); }
    .nav-active-dyn { color: color-mix(in srgb, var(--color-primary) 85%, black); background-color: rgba(var(--color-primary-rgb), 0.08); font-weight: 700; box-shadow: 0 1px 3px rgba(0,0,0,0.05); border: 1px solid rgba(var(--color-primary-rgb), 0.15); }
    .nav-hover-dyn:hover { color: var(--color-primary); background-color: rgba(var(--color-primary-rgb), 0.06); }
    .nav-hover-dyn:hover .nav-icon-dyn { color: var(--color-primary); }
    .focus-ring-primary:focus { outline: none; box-shadow: 0 0 0 3px rgba(var(--color-primary-rgb), 0.2); border-color: var(--color-primary); }
    .link-primary-dyn { color: var(--color-primary); }
    .link-primary-dyn:hover { color: var(--color-primary-hover); }
    body { font-family: 'Vazirmatn', 'Manrope', sans-serif; }
        ::-webkit-scrollbar {
            width: 5px;
            height: 5px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: #e2e8f0;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #cbd5e1;
        }
        
        /* حذف کامل فلش پیش‌فرض مرورگر */
        select {
            appearance: none !important;
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
        }
        
        /* حذف فلش Tailwind Forms */
        [type='text'],
        [type='email'],
        [type='url'],
        [type='password'],
        [type='number'],
        [type='date'],
        [type='datetime-local'],
        [type='month'],
        [type='search'],
        [type='tel'],
        [type='time'],
        [type='week'],
        [multiple],
        textarea,
        select {
            background-image: none !important;
            background-position: 0 0 !important;
            padding-right: 0.75rem !important;
        }
        
        /* فلش سفارشی در سمت چپ */
        select:not(.no-arrow):not(.pdp-month-select):not(.pdp-year-select) {
            background-color: white !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3E%3C/svg%3E") !important;
            background-repeat: no-repeat !important;
            background-position: left 0.5rem center !important;
            background-size: 1.5em 1.5em !important;
            padding-left: 2.5rem !important;
            padding-right: 0.75rem !important;
        }
        
        /* Notification Styles */
        .notification {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            min-width: 300px;
            max-width: 500px;
            padding: 16px 20px;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            display: flex;
            align-items: center;
            gap: 12px;
            z-index: 9999;
            animation: slideDown 0.3s ease-out;
        }
        
        .notification.success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border-radius: 1.5rem;
        }
        
        .notification.error {
            background: linear-gradient(135deg, #f43f5e 0%, #e11d48 100%);
            color: white;
            border-radius: 1.5rem;
        }
        
        .notification.warning {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: white;
            border-radius: 1.5rem;
        }
        
        .notification.info {
            background: linear-gradient(135deg, #6366f1 0%, #7c3aed 100%);
            color: white;
            border-radius: 1.5rem;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateX(-50%) translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(-50%) translateY(0);
            }
        }
        
        @keyframes slideUp {
            from {
                opacity: 1;
                transform: translateX(-50%) translateY(0);
            }
            to {
                opacity: 0;
                transform: translateX(-50%) translateY(-20px);
            }
        }
        
        .notification.hiding {
            animation: slideUp 0.3s ease-out forwards;
        }
    </style>
    
    @stack('styles')
    <style>
        /* Mobile sidebar */
        @media (max-width: 1023px) {
            #app-sidebar {
                transform: translateX(100%);
                transition: transform 0.3s ease;
            }
            #app-sidebar.sidebar-open {
                transform: translateX(0);
            }
        }
        @media (min-width: 1024px) {
            #app-sidebar { transform: translateX(0) !important; }
            #sidebar-overlay { display: none !important; }
        }
        /* Safe area for mobile - fix bottom content cutoff */
        @media (max-width: 1023px) {
            #main-content {
                padding-bottom: max(env(safe-area-inset-bottom, 0px), 80px) !important;
            }
        }
    </style>
</head>
<body class="bg-surface-50 text-surface-800 antialiased min-h-screen flex overflow-hidden">
    <!-- Mobile Overlay -->
    <div id="sidebar-overlay" onclick="closeSidebar()"
         class="hidden fixed inset-0 bg-surface-900/40 backdrop-blur-sm z-40"></div>

    <!-- Sidebar -->
    <aside id="app-sidebar"
           class="w-72 border-l border-surface-200/60 flex flex-col h-screen fixed right-0 top-0 z-50 lg:z-30 shadow-soft"
           style="background:{{ \App\Models\SiteSetting::get('theme_dashboard_sidebar_bg', '#ffffff') }};">
        <!-- Close button on mobile -->
        <button onclick="closeSidebar()" class="absolute top-4 left-4 p-2 text-surface-400 hover:text-surface-600 hover:bg-surface-100 rounded-xl lg:hidden transition-colors">
            <span class="material-symbols-outlined">close</span>
        </button>
        <div class="h-20 flex items-center gap-3 px-6 border-b border-surface-100">
            @php
                $adLogo = \App\Models\SiteSetting::get('theme_dashboard_logo', '');
                $adText = \App\Models\SiteSetting::get('theme_dashboard_logo_text', 'پرشینآدمین');
                $adIcon = \App\Models\SiteSetting::get('theme_dashboard_logo_icon', 'gavel');
            @endphp
            @if($adLogo)
                <img src="{{ url('storage/'.$adLogo) }}" class="h-10 w-auto object-contain" alt="{{ $adText }}">
            @else
                <div class="w-11 h-11 btn-primary-dyn rounded-2xl flex items-center justify-center text-white shadow-md">
                    <span class="material-symbols-outlined text-2xl">{{ $adIcon }}</span>
                </div>
            @endif
            <h1 class="text-xl font-black tracking-tight text-surface-900">{{ $adText }}</h1>
        </div>
        
        @php
            $isAuctionGroup   = request()->routeIs('admin.listings.*') || request()->routeIs('admin.categories.*') || request()->routeIs('admin.category-attributes.*') || request()->routeIs('admin.bids.*');
            $isUsersGroup     = request()->routeIs('admin.users.*') || request()->routeIs('admin.sellers.*') || request()->routeIs('admin.store-name-requests.*') || request()->routeIs('admin.seller-reviews.*') || request()->routeIs('admin.staff.*') || request()->routeIs('admin.seller-fields.*');
            $isOrdersGroup    = request()->routeIs('admin.orders.*') || request()->routeIs('admin.financial-reports.*') || request()->routeIs('admin.accounting.*') || request()->routeIs('admin.withdrawals.*') || request()->routeIs('admin.shipping-methods.*') || request()->routeIs('admin.payment-transactions.*') || request()->routeIs('admin.financial-documents.*');
            $isSupportGroup   = request()->routeIs('admin.tickets.*') || request()->routeIs('admin.comments.*') || request()->routeIs('admin.newsletter.*') || request()->routeIs('admin.notifications.*') || request()->routeIs('admin.messages.*');
            $isKycGroup       = request()->routeIs('admin.kyc-fields.*') || request()->routeIs('admin.kyc-requests.*');
            $isSettingsGroup  = request()->routeIs('admin.settings.*') || request()->routeIs('admin.homepage.*') || request()->routeIs('admin.theme.*') || request()->routeIs('admin.pages.*') || request()->routeIs('admin.notification-settings.*') || request()->routeIs('admin.sms-gateways.*') || request()->routeIs('admin.payment-gateways.*') || request()->routeIs('admin.sitemap.*') || request()->routeIs('admin.company-settings.*') || request()->routeIs('admin.financial-documents.stamp*') || request()->routeIs('admin.seller-contract.*');
            // Permission helpers for staff menu visibility
            $_isAdmin = auth()->user()->isAdmin();
            $_has = fn(...$perms) => $_isAdmin || auth()->user()->hasAnyPermission($perms);
            $_canListings    = $_has('view_listings', 'manage_listings');
            $_canCategories  = $_has('manage_categories');
            $_canUsers       = $_has('view_users', 'manage_users');
            $_canSellers     = $_has('manage_sellers');
            $_canReviews     = $_has('manage_sellers'); // reviews under seller management
            $_canStaff       = $_isAdmin; // only admin
            $_canOrders      = $_has('view_orders', 'manage_orders');
            $_canReports     = $_has('view_financial_reports');
            $_canFinDocs     = $_has('view_financial_documents');
            $_canWithdrawals = $_has('manage_withdrawals');
            $_canShipping    = $_has('manage_orders'); // shipping under orders
            $_canTickets     = $_has('view_tickets', 'manage_tickets');
            $_canComments    = $_has('manage_comments');
            $_canNewsletter  = $_has('manage_comments'); // newsletter under support
            $_canMessages    = $_isAdmin; // admin messages
            $_canSettings    = $_has('manage_settings');
            $_canHomepage    = $_has('manage_homepage');
            $_canPages       = $_has('manage_pages');
            $_canNotifSet    = $_has('manage_notification_settings');
            $_canSms         = $_has('manage_sms_gateways');
            $_canPayments    = $_has('manage_payment_gateways');
            $_canSitemap     = $_has('manage_sitemap');
        @endphp

        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-0.5">

            {{-- داشبورد --}}
            <a href="{{ route('admin.dashboard') }}"
               class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-2xl transition-all
                      {{ request()->routeIs('admin.dashboard') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }}">
                <span class="material-symbols-outlined text-[20px]">dashboard</span>
                <span class="text-sm">داشبورد</span>
            </a>

            {{-- ── مزایده‌ها ── --}}
            @if($_canListings || $_canCategories)
            <div x-data="{ open: {{ $isAuctionGroup ? 'true' : 'false' }} }">
                <button @click="open = !open"
                        class="w-full flex items-center gap-3 px-3 py-2 mt-3 text-xs font-bold text-surface-400 uppercase tracking-wider hover:text-surface-600 transition-colors">
                    <span class="material-symbols-outlined text-[16px]">gavel</span>
                    <span>مزایده‌ها</span>
                    <span class="material-symbols-outlined text-[16px] mr-auto transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
                </button>
                <div x-show="open" class="space-y-0.5 pr-3">
                    @if($_canListings)
                    <a href="{{ route('admin.listings.index') }}"
                       class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-2xl transition-all text-sm
                              {{ request()->routeIs('admin.listings.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }}">
                        <span class="material-symbols-outlined text-[18px]">sell</span>
                        <span>مدیریت آگهی‌ها</span>
                        @php $pendingChangesCount = \App\Models\ListingPendingChange::pending()->count(); @endphp
                        @if($pendingChangesCount > 0)
                            <span class="bg-orange-500 text-white text-[10px] px-1.5 py-0.5 rounded-full mr-auto">@persian($pendingChangesCount)</span>
                        @endif
                    </a>
                    @endif
                    @if($_canCategories)
                    <a href="{{ route('admin.categories.index') }}"
                       class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-2xl transition-all text-sm
                              {{ request()->routeIs('admin.categories.*') || request()->routeIs('admin.category-attributes.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }}">
                        <span class="material-symbols-outlined text-[18px]">category</span>
                        <span>دسته‌بندی‌ها</span>
                    </a>
                    @endif
                </div>
            </div>
            @endif

            {{-- ── کاربران ── --}}
            @if($_canUsers || $_canSellers || $_canReviews || $_canStaff)
            <div x-data="{ open: {{ $isUsersGroup ? 'true' : 'false' }} }">
                <button @click="open = !open"
                        class="w-full flex items-center gap-3 px-3 py-2 mt-3 text-xs font-bold text-surface-400 uppercase tracking-wider hover:text-surface-600 transition-colors">
                    <span class="material-symbols-outlined text-[16px]">group</span>
                    <span>کاربران</span>
                    <span class="material-symbols-outlined text-[16px] mr-auto transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
                </button>
                <div x-show="open" class="space-y-0.5 pr-3">
                    @if($_canUsers)
                    <a href="{{ route('admin.users.index') }}"
                       class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-2xl transition-all text-sm
                              {{ request()->routeIs('admin.users.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }}">
                        <span class="material-symbols-outlined text-[18px]">manage_accounts</span>
                        <span>مدیریت کاربران</span>
                    </a>
                    @endif
                    @if($_canSellers)
                    <a href="{{ route('admin.sellers.index') }}"
                       class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-2xl transition-all text-sm
                              {{ request()->routeIs('admin.sellers.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }}">
                        <span class="material-symbols-outlined text-[18px]">storefront</span>
                        <span>فروشندگان</span>
                        @php $pendingSellersCount = \App\Models\User::where('seller_status', 'pending')->count(); @endphp
                        @if($pendingSellersCount > 0)
                            <span class="text-rose-500 px-1.5 py-0.5 rounded-full mr-auto">@persian($pendingSellersCount)</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.seller-fields.index') }}"
                       class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-2xl transition-all text-sm
                              {{ request()->routeIs('admin.seller-fields.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }}">
                        <span class="material-symbols-outlined text-[18px]">dynamic_form</span>
                        <span>فیلدهای فروشندگی</span>
                    </a>
                    <a href="{{ route('admin.store-name-requests.index') }}"
                       class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-2xl transition-all text-sm
                              {{ request()->routeIs('admin.store-name-requests.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }}">
                        <span class="material-symbols-outlined text-[18px]">edit_note</span>
                        <span>تغییر نام فروشگاه</span>
                        @php $pendingStoreNameCount = \App\Models\Store::whereNotNull('pending_store_name')->count(); @endphp
                        @if($pendingStoreNameCount > 0)
                            <span class="text-rose-500 px-1.5 py-0.5 rounded-full mr-auto">@persian($pendingStoreNameCount)</span>
                        @endif
                    </a>
                    @endif
                    @if($_canReviews)
                    <a href="{{ route('admin.seller-reviews.index') }}"
                       class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-2xl transition-all text-sm
                              {{ request()->routeIs('admin.seller-reviews.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }}">
                        <span class="material-symbols-outlined text-[18px]">rate_review</span>
                        <span>نظرات فروشندگان</span>
                        @php $pendingReviewsCount = \App\Models\SellerReview::pending()->count(); @endphp
                        @if($pendingReviewsCount > 0)
                            <span class="text-rose-500 px-1.5 py-0.5 rounded-full mr-auto">@persian($pendingReviewsCount)</span>
                        @endif
                    </a>
                    @endif
                    @if($_canStaff)
                    <a href="{{ route('admin.staff.index') }}"
                       class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-2xl transition-all text-sm
                              {{ request()->routeIs('admin.staff.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }}">
                        <span class="material-symbols-outlined text-[18px]">badge</span>
                        <span>مدیریت کارمندان</span>
                    </a>
                    @endif
                </div>
            </div>
            @endif

            {{-- ── احراز هویت ── --}}
            @if($_isAdmin)
            <div x-data="{ open: {{ $isKycGroup ? 'true' : 'false' }} }">
                <button @click="open = !open"
                        class="w-full flex items-center gap-3 px-3 py-2 mt-3 text-xs font-bold text-surface-400 uppercase tracking-wider hover:text-surface-600 transition-colors">
                    <span class="material-symbols-outlined text-[16px]">verified_user</span>
                    <span>احراز هویت</span>
                    <span class="material-symbols-outlined text-[16px] mr-auto transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
                </button>
                <div x-show="open" class="space-y-0.5 pr-3">
                    <a href="{{ route('admin.kyc-fields.index') }}"
                       class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-2xl transition-all text-sm
                              {{ request()->routeIs('admin.kyc-fields.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }}">
                        <span class="material-symbols-outlined text-[18px]">dynamic_form</span>
                        <span>فیلدهای احراز هویت</span>
                    </a>
                    <a href="{{ route('admin.kyc-requests.index') }}"
                       class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-2xl transition-all text-sm
                              {{ request()->routeIs('admin.kyc-requests.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }}">
                        <span class="material-symbols-outlined text-[18px]">fact_check</span>
                        <span>درخواست‌های احراز هویت</span>
                        @php $pendingKycCount = \App\Models\KycRequest::where('status', 'pending')->count(); @endphp
                        @if($pendingKycCount > 0)
                            <span class="text-rose-500 px-1.5 py-0.5 rounded-full mr-auto">@persian($pendingKycCount)</span>
                        @endif
                    </a>
                </div>
            </div>
            @endif

            {{-- ── سفارشات و مالی ── --}}
            @if($_canOrders || $_canReports || $_canFinDocs || $_canWithdrawals || $_canShipping)
            <div x-data="{ open: {{ $isOrdersGroup ? 'true' : 'false' }} }">
                <button @click="open = !open"
                        class="w-full flex items-center gap-3 px-3 py-2 mt-3 text-xs font-bold text-surface-400 uppercase tracking-wider hover:text-surface-600 transition-colors">
                    <span class="material-symbols-outlined text-[16px]">payments</span>
                    <span>سفارشات و مالی</span>
                    <span class="material-symbols-outlined text-[16px] mr-auto transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
                </button>
                <div x-show="open" class="space-y-0.5 pr-3">
                    @if($_canOrders)
                    <a href="{{ route('admin.orders.index') }}"
                       class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors text-sm
                              {{ request()->routeIs('admin.orders.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }}">
                        <span class="material-symbols-outlined text-[18px]">shopping_bag</span>
                        <span>سفارشات</span>
                    </a>
                    <a href="{{ route('admin.payment-transactions.index') }}"
                       class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors text-sm
                              {{ request()->routeIs('admin.payment-transactions.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }}">
                        <span class="material-symbols-outlined text-[18px]">receipt_long</span>
                        <span>تراکنش‌های پرداخت</span>
                        @php $pendingTransactionsCount = \App\Models\WalletTransaction::where('type', 'deposit')->where('status', 'pending')->count(); @endphp
                        @if($pendingTransactionsCount > 0)
                            <span class="bg-amber-500 text-white text-[10px] px-1.5 py-0.5 rounded-full mr-auto">@persian($pendingTransactionsCount)</span>
                        @endif
                    </a>
                    @endif
                    @if($_canReports)
                    <a href="{{ route('admin.financial-reports.index') }}"
                       class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors text-sm
                              {{ request()->routeIs('admin.financial-reports.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }}">
                        <span class="material-symbols-outlined text-[18px]">bar_chart</span>
                        <span>گزارشات مالی</span>
                    </a>
                    <a href="{{ route('admin.accounting.index') }}"
                       class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors text-sm
                              {{ request()->routeIs('admin.accounting.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }}">
                        <span class="material-symbols-outlined text-[18px]">account_balance</span>
                        <span>حسابداری</span>
                    </a>
                    @endif
                    @if($_canFinDocs || $_isAdmin)
                    <a href="{{ route('admin.financial-documents.index') }}"
                       class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors text-sm
                              {{ request()->routeIs('admin.financial-documents.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }}">
                        <span class="material-symbols-outlined text-[18px]">receipt</span>
                        <span>اسناد مالی</span>
                    </a>
                    @endif
                    @if($_canWithdrawals)
                    <a href="{{ route('admin.withdrawals.index') }}"
                       class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors text-sm
                              {{ request()->routeIs('admin.withdrawals.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }}">
                        <span class="material-symbols-outlined text-[18px]">account_balance</span>
                        <span>درخواست‌های برداشت</span>
                        @php $pendingWithdrawCount = \App\Models\WithdrawalRequest::where('status','pending')->count(); @endphp
                        @if($pendingWithdrawCount > 0)
                            <span class="text-rose-500 px-1.5 py-0.5 rounded-full mr-auto">@persian($pendingWithdrawCount)</span>
                        @endif
                    </a>
                    @endif
                    @if($_canShipping)
                    <a href="{{ route('admin.shipping-methods.index') }}"
                       class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors text-sm
                              {{ request()->routeIs('admin.shipping-methods.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }}">
                        <span class="material-symbols-outlined text-[18px]">local_shipping</span>
                        <span>روش‌های ارسال</span>
                    </a>
                    @endif
                </div>
            </div>
            @endif

            {{-- ── پشتیبانی ── --}}
            @if($_canTickets || $_canComments || $_canNewsletter || $_canMessages)
            <div x-data="{ open: {{ $isSupportGroup ? 'true' : 'false' }} }">
                <button @click="open = !open"
                        class="w-full flex items-center gap-3 px-3 py-2 mt-3 text-xs font-bold text-surface-400 uppercase tracking-wider hover:text-surface-600 transition-colors">
                    <span class="material-symbols-outlined text-[16px]">support_agent</span>
                    <span>پشتیبانی</span>
                    <span class="material-symbols-outlined text-[16px] mr-auto transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
                </button>
                <div x-show="open" class="space-y-0.5 pr-3">
                    @if($_canTickets)
                    <a href="{{ route('admin.tickets.index') }}"
                       class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors text-sm
                              {{ request()->routeIs('admin.tickets.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }}">
                        <span class="material-symbols-outlined text-[18px]">confirmation_number</span>
                        <span>تیکت‌های پشتیبانی</span>
                        @php $openTickets = \App\Models\Ticket::where('status', 'open')->count(); @endphp
                        @if($openTickets > 0)
                            <span class="text-rose-500 px-1.5 py-0.5 rounded-full mr-auto">@persian($openTickets)</span>
                        @endif
                    </a>
                    @endif
                    @if($_canComments)
                    <a href="{{ route('admin.comments.index') }}"
                       class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors text-sm
                              {{ request()->routeIs('admin.comments.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }}">
                        <span class="material-symbols-outlined text-[18px]">help</span>
                        <span>پرسش‌های محصولات</span>
                        @php $pendingCommentsCount = \App\Models\ListingComment::pending()->whereNull('parent_id')->count(); @endphp
                        @if($pendingCommentsCount > 0)
                            <span class="text-rose-500 px-1.5 py-0.5 rounded-full mr-auto">@persian($pendingCommentsCount)</span>
                        @endif
                    </a>
                    @endif
                    @if($_canNewsletter)
                    <a href="{{ route('admin.newsletter.index') }}"
                       class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors text-sm
                              {{ request()->routeIs('admin.newsletter.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }}">
                        <span class="material-symbols-outlined text-[18px]">mail</span>
                        <span>خبرنامه</span>
                    </a>
                    @endif
                    @if($_canMessages)
                    <a href="{{ route('admin.messages.index') }}"
                       class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors text-sm
                              {{ request()->routeIs('admin.messages.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }}">
                        <span class="material-symbols-outlined text-[18px]">campaign</span>
                        <span>پیام‌های عمومی</span>
                    </a>
                    @endif
                </div>
            </div>
            @endif

            {{-- ── تنظیمات ── --}}
            @if($_canSettings || $_canHomepage || $_canPages || $_canNotifSet || $_canSms || $_canPayments || $_canSitemap)
            <div x-data="{ open: {{ $isSettingsGroup ? 'true' : 'false' }} }">
                <button @click="open = !open"
                        class="w-full flex items-center gap-3 px-3 py-2 mt-3 text-xs font-bold text-surface-400 uppercase tracking-wider hover:text-surface-600 transition-colors">
                    <span class="material-symbols-outlined text-[16px]">settings</span>
                    <span>تنظیمات</span>
                    <span class="material-symbols-outlined text-[16px] mr-auto transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
                </button>
                <div x-show="open" class="space-y-0.5 pr-3">
                    @if($_canSettings)
                    <a href="{{ route('admin.settings.general') }}"
                       class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors text-sm
                              {{ request()->routeIs('admin.settings.general') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }}">
                        <span class="material-symbols-outlined text-[18px]">tune</span>
                        <span>تنظیمات عمومی</span>
                    </a>
                    <a href="{{ route('admin.settings.index') }}"
                       class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors text-sm
                              {{ request()->routeIs('admin.settings.index') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }}">
                        <span class="material-symbols-outlined text-[18px]">manage_history</span>
                        <span>تنظیمات سیستم</span>
                    </a>
                    <a href="{{ route('admin.seller-contract.index') }}"
                       class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors text-sm
                              {{ request()->routeIs('admin.seller-contract.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }}">
                        <span class="material-symbols-outlined text-[18px]">description</span>
                        <span>قرارداد فروشندگی</span>
                    </a>
                    @endif
                    @if($_canHomepage)
                    <a href="{{ route('admin.homepage.index') }}"
                       class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors text-sm
                              {{ request()->routeIs('admin.homepage.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }}">
                        <span class="material-symbols-outlined text-[18px]">dashboard_customize</span>
                        <span>صفحه اصلی</span>
                    </a>
                    @endif
                    @if($_isAdmin)
                    <a href="{{ route('admin.theme.index') }}"
                       class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors text-sm
                              {{ request()->routeIs('admin.theme.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }}">
                        <span class="material-symbols-outlined text-[18px]">style</span>
                        <span>هدر و فوتر</span>
                    </a>
                    @endif
                    @if($_canPages)
                    <a href="{{ route('admin.pages.index') }}"
                       class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors text-sm
                              {{ request()->routeIs('admin.pages.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }}">
                        <span class="material-symbols-outlined text-[18px]">article</span>
                        <span>مدیریت صفحات</span>
                    </a>
                    @endif
                    @if($_canNotifSet)
                    <a href="{{ route('admin.notification-settings.index') }}"
                       class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors text-sm
                              {{ request()->routeIs('admin.notification-settings.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }}">
                        <span class="material-symbols-outlined text-[18px]">notifications_active</span>
                        <span>تنظیمات اعلان‌ها</span>
                    </a>
                    @endif
                    @if($_canSms)
                    <a href="{{ route('admin.sms-gateways.index') }}"
                       class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors text-sm
                              {{ request()->routeIs('admin.sms-gateways.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }}">
                        <span class="material-symbols-outlined text-[18px]">sms</span>
                        <span>درگاه‌های پیامک</span>
                    </a>
                    @endif
                    @if($_canPayments)
                    <a href="{{ route('admin.payment-gateways.index') }}"
                       class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors text-sm
                              {{ request()->routeIs('admin.payment-gateways.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }}">
                        <span class="material-symbols-outlined text-[18px]">credit_card</span>
                        <span>درگاه‌های پرداخت</span>
                    </a>
                    @endif
                    @if(Route::has('admin.email-settings.index'))
                    <a href="{{ route('admin.email-settings.index') }}"
                       class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors text-sm
                              {{ request()->routeIs('admin.email-settings.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }}">
                        <span class="material-symbols-outlined text-[18px]">mail</span>
                        <span>تنظیمات ایمیل</span>
                    </a>
                    @endif
                    @if($_isAdmin)
                    <a href="{{ route('admin.update.index') }}"
                       class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors text-sm
                              {{ request()->routeIs('admin.update.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }}">
                        <span class="material-symbols-outlined text-[18px]">system_update</span>
                        <span>آپدیت سیستم</span>
                    </a>
                    <a href="{{ route('admin.cron-setup') }}"
                       class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors text-sm
                              {{ request()->routeIs('admin.cron-setup') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }}">
                        <span class="material-symbols-outlined text-[18px]">schedule</span>
                        <span>راه‌اندازی Cron Job</span>
                    </a>
                    @endif
                    @if($_canSitemap)
                    <a href="{{ route('admin.sitemap.index') }}"
                       class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors text-sm
                              {{ request()->routeIs('admin.sitemap.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }}">
                        <span class="material-symbols-outlined text-[18px]">map</span>
                        <span>نقشه سایت</span>
                    </a>
                    @endif
                    @if($_isAdmin)
                    <a href="{{ route('admin.company-settings.index') }}"
                       class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors text-sm
                              {{ request()->routeIs('admin.company-settings.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }}">
                        <span class="material-symbols-outlined text-[18px]">business</span>
                        <span>اطلاعات حقوقی شرکت</span>
                    </a>
                    <a href="{{ route('admin.financial-documents.stamp-settings') }}"
                       class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors text-sm
                              {{ request()->routeIs('admin.financial-documents.stamp*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }}">
                        <span class="material-symbols-outlined text-[18px]">stamp</span>
                        <span>مهر دیجیتال شرکت</span>
                    </a>
                    @endif
                </div>
            </div>
            @endif

        </nav>

        <div class="p-4 border-t border-surface-100">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center gap-3 w-full px-4 py-3 text-rose-500 hover:bg-rose-50 rounded-2xl font-medium transition-all">
                    <span class="material-symbols-outlined">logout</span>
                    <span>خروج از حساب</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 lg:mr-72 flex flex-col h-screen overflow-hidden relative w-full">
        <!-- Header -->
        <header class="h-20 bg-white/80 backdrop-blur-xl border-b border-surface-200/60 flex items-center justify-between px-4 sm:px-8 shrink-0" style="z-index: 99998;">
            <div class="flex items-center gap-3">
                <button onclick="openSidebar()" class="p-2 text-surface-500 hover:bg-surface-100 rounded-xl lg:hidden transition-colors">
                    <span class="material-symbols-outlined">menu</span>
                </button>
                <div class="lg:hidden">
                    <h1 class="text-base font-bold text-surface-900">داشبورد</h1>
                </div>
                <div class="hidden lg:block">
                <h2 class="text-xl font-bold text-surface-900">داشبورد</h2>
            </div>
            </div>
            
            <div class="flex items-center gap-4">
                {{-- Mobile search button - فقط موبایل --}}
                <button onclick="toggleAdminMobileSearch()" class="sm:hidden p-2 text-surface-500 hover:text-primary-dyn rounded-xl transition-colors">
                    <span class="material-symbols-outlined">search</span>
                </button>

                <div class="relative hidden sm:block" x-data="adminSearch()" @click.away="open = false">
                    <span class="material-symbols-outlined absolute left-3 top-2.5 text-surface-400 text-[20px] pointer-events-none">search</span>
                    <input
                        x-model="query"
                        @input.debounce.200ms="search()"
                        @focus="if(query.length > 0) open = true"
                        @keydown.escape="open = false"
                        @keydown.arrow-down.prevent="moveDown()"
                        @keydown.arrow-up.prevent="moveUp()"
                        @keydown.enter.prevent="goTo()"
                        class="w-64 h-10 pl-10 pr-4 bg-surface-50 border border-surface-200 rounded-xl text-sm focus:border-primary-dyn focus-ring-primary transition-all outline-none text-surface-800"
                        placeholder="جستجو در پنل..."
                        type="text"
                        autocomplete="off"
                    />

                    {{-- Dropdown --}}
                    <div x-show="open && results.length > 0"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 -translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="absolute top-12 left-0 w-80 bg-white/95 backdrop-blur-xl rounded-3xl shadow-xl-premium border border-surface-200/60 z-50 overflow-hidden"
                         style="display:none">
                        <template x-for="(item, index) in results" :key="index">
                            <a :href="item.url"
                               :class="index === active ? 'bg-primary-dyn-8 text-primary-dyn' : 'text-surface-700 hover:bg-surface-50'"
                               class="flex items-center gap-3 px-4 py-3 transition-colors border-b border-surface-100 last:border-0">
                                <span class="material-symbols-outlined text-[18px] text-surface-400" x-text="item.icon"></span>
                                <div>
                                    <p class="text-sm font-medium" x-text="item.label"></p>
                                    <p class="text-xs text-surface-400" x-text="item.group"></p>
                                </div>
                            </a>
                        </template>
                    </div>
                    <div x-show="open && query.length > 0 && results.length === 0"
                         class="absolute top-12 left-0 w-72 bg-white/95 backdrop-blur-xl rounded-3xl shadow-xl-premium border border-surface-200/60 z-50 px-4 py-6 text-center text-sm text-surface-400"
                         style="display:none">
                        نتیجه‌ای یافت نشد
                    </div>
                </div>

                {{-- Admin Mobile Search Overlay --}}
                <div id="adminMobileSearchOverlay" class="hidden fixed inset-0 z-50 bg-black/50 sm:hidden" onclick="toggleAdminMobileSearch()"></div>
                <div id="adminMobileSearchBar" class="hidden fixed top-0 left-0 right-0 z-50 bg-white shadow-lg p-3 sm:hidden">
                    <div class="flex gap-2" x-data="adminSearch()" @click.away="open = false">
                        <div class="relative flex-1">
                            <span class="material-symbols-outlined absolute left-3 top-2.5 text-surface-400 text-[18px] pointer-events-none">search</span>
                            <input
                                x-model="query"
                                @input.debounce.200ms="search()"
                                @focus="if(query.length > 0) open = true"
                                @keydown.escape="open = false; toggleAdminMobileSearch()"
                                @keydown.arrow-down.prevent="moveDown()"
                                @keydown.arrow-up.prevent="moveUp()"
                                @keydown.enter.prevent="goTo()"
                                class="w-full h-11 pl-10 pr-4 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:border-primary focus:ring-1 focus:ring-primary outline-none"
                                placeholder="جستجو در پنل..."
                                type="text"
                                autocomplete="off"
                                id="adminMobileSearchInput"
                            />
                            <div x-show="open && results.length > 0"
                                 class="absolute top-12 left-0 right-0 bg-white rounded-xl shadow-xl border border-gray-200 z-50 overflow-hidden"
                                 style="display:none">
                                <template x-for="(result, index) in results" :key="index">
                                    <a :href="result.url" 
                                       class="flex items-center gap-3 px-4 py-3 border-b border-gray-100 transition-colors" 
                                       style="background:white; color:#111827;"
                                       :style="index === active ? 'background:#eff6ff;' : ''"
                                       @click="open = false; toggleAdminMobileSearch()">
                                        <span class="material-symbols-outlined text-[18px]" style="color:#9ca3af;" x-text="result.icon || 'link'"></span>
                                        <div>
                                            <p class="text-sm font-medium" style="color:#1f2937;" x-text="result.title"></p>
                                            <p class="text-xs" style="color:#9ca3af;" x-text="result.description || result.group || ''"></p>
                                        </div>
                                    </a>
                                </template>
                            </div>
                        </div>
                        <button type="button" onclick="toggleAdminMobileSearch()" class="p-2 text-gray-500 rounded-xl border border-gray-200">
                            <span class="material-symbols-outlined">close</span>
                        </button>
                    </div>
                </div>
                
                <!-- Notifications Dropdown -->
                <div class="relative" x-data="notificationDropdown()">
                    <button @click="toggleDropdown()" class="p-2.5 text-surface-500 hover:text-primary-dyn hover:bg-primary-dyn-8 rounded-xl transition-all relative">
                        <span class="material-symbols-outlined">notifications</span>
                        <span x-show="unreadCount > 0" class="absolute top-1.5 right-1.5 w-2.5 h-2.5 bg-gradient-to-r from-rose-500 to-orange-500 rounded-full border-2 border-white"></span>
                    </button>
                    
                    <!-- Dropdown Menu -->
                    <div x-show="open" 
                         @click.away="open = false"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         class="fixed mt-2 w-80 bg-white/95 backdrop-blur-xl rounded-3xl shadow-xl-premium border border-surface-200/60"
                         style="z-index: 99999; display: none;"
                         :style="window.innerWidth < 640 ? 'position:fixed;top:60px;left:8px;right:8px;width:auto;max-width:100%;z-index:99999;' : 'top: ' + $el.previousElementSibling.getBoundingClientRect().bottom + 'px; left: ' + $el.previousElementSibling.getBoundingClientRect().left + 'px;'"
                        
                        <!-- Header -->
                        <div class="px-4 py-3 border-b border-surface-100 flex items-center justify-between">
                            <h3 class="font-bold text-surface-900">اعلان‌ها</h3>
                            <span x-text="unreadCount > 0 ? unreadCount + ' اعلان جدید' : 'اعلانی جدید نیست'" class="text-xs text-surface-500"></span>
                        </div>
                        
                        <!-- Notifications List -->
                        <div class="max-h-96 overflow-y-auto">
                            <template x-if="loading">
                                <div class="px-4 py-8 text-center">
                                    <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-primary-dyn"></div>
                                    <p class="text-sm text-surface-500 mt-2">در حال بارگذاری...</p>
                                </div>
                            </template>
                            
                            <template x-if="!loading && (!notifications || notifications.length === 0)">
                                <div class="px-4 py-8 text-center">
                                    <span class="material-symbols-outlined text-surface-300 text-5xl mb-2">notifications_off</span>
                                    <p class="text-sm text-surface-500">اعلانی وجود ندارد</p>
                                </div>
                            </template>
                            
                            <template x-for="notification in notifications" :key="notification.id">
                                <a :href="notification.link ? '{{ route('admin.notifications.read', '') }}/' + notification.id : '#'" 
                                   class="block px-4 py-3 hover:bg-surface-50 transition-colors border-b border-surface-100">
                                    <div class="flex items-start gap-3">
                                        <div :class="'w-10 h-10 rounded-full bg-' + notification.color + '-100 flex items-center justify-center flex-shrink-0'">
                                            <span :class="'material-symbols-outlined text-' + notification.color + '-600 text-xl'" x-text="notification.icon"></span>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-surface-900 mb-1" x-text="notification.title"></p>
                                            <p class="text-xs text-surface-600 mb-1" x-text="notification.message"></p>
                                            <p class="text-xs text-surface-400" x-text="notification.time_ago"></p>
                                        </div>
                                        <span x-show="!notification.is_read" :class="'w-2 h-2 bg-' + notification.color + '-500 rounded-full flex-shrink-0 mt-2'"></span>
                                    </div>
                                </a>
                            </template>
                        </div>
                        
                        <!-- Footer -->
                        <div class="px-4 py-3 border-t border-surface-100 text-center">
                            <a href="{{ route('admin.notifications.index') }}" class="text-sm text-primary-dyn hover:text-primary-dyn font-semibold">مشاهده همه اعلان‌ها</a>
                        </div>
                    </div>
                </div>
                
                <!-- User Profile Dropdown -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center gap-3 pr-4 border-r border-surface-200/60 mr-2 hover:bg-surface-50 rounded-2xl py-2 px-3 transition-all">
                        <div class="text-left hidden sm:block">
                            <p class="text-sm font-bold text-surface-900">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-surface-500">مدیر سیستم</p>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-surface-100 overflow-hidden border-2 border-surface-200/60 shadow-sm flex items-center justify-center">
                            <span class="material-symbols-outlined text-surface-500">person</span>
                        </div>
                    </button>
                    
                    <!-- Dropdown Menu -->
                    <div x-show="open" 
                         @click.away="open = false"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         class="fixed mt-2 w-56 bg-white/95 backdrop-blur-xl rounded-3xl shadow-xl-premium border border-surface-200/60 py-2"
                         style="z-index: 99999; display: none;"
                         :style="'top: ' + $el.previousElementSibling.getBoundingClientRect().bottom + 'px; left: ' + $el.previousElementSibling.getBoundingClientRect().left + 'px;'">
                        
                        <div class="px-4 py-3 border-b border-surface-100">
                            <p class="text-sm font-bold text-surface-900">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-surface-500">{{ auth()->user()->email }}</p>
                        </div>
                        
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 text-surface-700 hover:bg-surface-50 transition-colors">
                            <span class="material-symbols-outlined text-surface-400 text-xl">home</span>
                            <span class="text-sm">بازگشت به سایت</span>
                        </a>
                        
                        <a href="{{ route('wallet.show') }}" class="flex items-center gap-3 px-4 py-2.5 text-surface-700 hover:bg-surface-50 transition-colors">
                            <span class="material-symbols-outlined text-surface-400 text-xl">account_balance_wallet</span>
                            <span class="text-sm">کیف پول</span>
                        </a>
                        
                        <div class="border-t border-surface-100 my-2"></div>
                        
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex items-center gap-3 w-full px-4 py-2.5 text-rose-500 hover:bg-rose-50 transition-colors">
                                <span class="material-symbols-outlined text-xl">logout</span>
                                <span class="text-sm">خروج از حساب</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <div id="main-content" class="flex-1 overflow-y-auto p-4 sm:p-8" style="padding-bottom: max(5rem, env(safe-area-inset-bottom, 5rem));">
            @if(auth()->user()?->is_demo)
                <div class="bg-amber-50 border border-amber-200/60 text-amber-800 px-5 py-4 rounded-2xl mb-6 flex items-center gap-3">
                    <span class="material-symbols-outlined text-amber-500">visibility</span>
                    <span>شما با حساب <strong>نمایشی</strong> وارد شده‌اید. مشاهده اطلاعات آزاد است اما هیچ تغییری ذخیره نمی‌شود.</span>
                </div>
            @endif

            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200/60 text-emerald-700 px-5 py-4 rounded-2xl mb-6">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-rose-50 border border-rose-200/60 text-rose-700 px-5 py-4 rounded-2xl mb-6">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <script>
        // Sidebar toggle
        function openSidebar() {
            document.getElementById('app-sidebar').classList.add('sidebar-open');
            document.getElementById('sidebar-overlay').classList.remove('hidden');
        }
        function closeSidebar() {
            document.getElementById('app-sidebar').classList.remove('sidebar-open');
            document.getElementById('sidebar-overlay').classList.add('hidden');
        }
        // Close sidebar on outside click
        document.addEventListener('click', function(e) {
            var sidebar = document.getElementById('app-sidebar');
            var overlay = document.getElementById('sidebar-overlay');
            if (sidebar && !sidebar.contains(e.target) && sidebar.classList.contains('sidebar-open')) {
                var hamburger = document.querySelector('[onclick="openSidebar()"]');
                if (!hamburger || !hamburger.contains(e.target)) {
                    closeSidebar();
                }
            }
        });
    </script>

    <script>
        // Alpine.js Notification Dropdown Component
        function notificationDropdown() {
            return {
                open: false,
                loading: false,
                notifications: [],
                unreadCount: 0,
                
                init() {
                    this.loadNotifications();
                },
                
                toggleDropdown() {
                    this.open = !this.open;
                    if (this.open && (!this.notifications || this.notifications.length === 0)) {
                        this.loadNotifications();
                    }
                },
                
                loadNotifications() {
                    this.loading = true;
                    
                    fetch('{{ route('admin.notifications.recent') }}', {
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        this.notifications = data.notifications || [];
                        this.unreadCount = data.unread_count || 0;
                        this.loading = false;
                    })
                    .catch(error => {
                        console.error('Error loading notifications:', error);
                        this.notifications = [];
                        this.unreadCount = 0;
                        this.loading = false;
                    });
                }
            }
        }
    </script>
    
    <!-- Confirm Modal -->
    <div id="confirmModal" class="hidden fixed inset-0 bg-surface-900/40 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white/95 backdrop-blur-xl rounded-3xl max-w-md w-full shadow-xl-premium border border-surface-200/60 transform transition-all">
            <div class="p-6">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-50 to-orange-50 flex items-center justify-center border border-amber-100/40">
                        <span class="material-symbols-outlined text-amber-600 text-3xl">warning</span>
                    </div>
                    <h3 id="confirmTitle" class="text-xl font-bold text-surface-900"></h3>
                </div>
                <p id="confirmMessage" class="text-surface-600 mb-6 leading-relaxed"></p>
                <div class="flex gap-3">
                    <button id="confirmCancel" class="flex-1 px-4 py-2.5 border border-surface-200 text-surface-700 rounded-2xl hover:bg-surface-50 font-medium transition-all">
                        انصراف
                    </button>
                    <button id="confirmOk" class="flex-1 px-4 py-2.5 bg-gradient-to-r from-rose-500 to-orange-500 text-white rounded-2xl hover:shadow-md font-medium transition-all">
                        تایید
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Prompt Modal (for text input) -->
    <div id="promptModal" class="hidden fixed inset-0 bg-surface-900/40 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white/95 backdrop-blur-xl rounded-3xl max-w-md w-full shadow-xl-premium border border-surface-200/60 transform transition-all">
            <div class="p-6">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-12 h-12 rounded-2xl bg-primary-dyn-8 border border-primary-dyn/15 rounded-2xl flex items-center justify-center">
                        <span class="material-symbols-outlined text-primary-dyn text-3xl">edit_note</span>
                    </div>
                    <h3 id="promptTitle" class="text-xl font-bold text-surface-900"></h3>
                </div>
                <p id="promptMessage" class="text-surface-600 mb-4 leading-relaxed"></p>
                <textarea id="promptInput" 
                          rows="3"
                          class="w-full px-4 py-3 border border-surface-200 rounded-2xl focus-ring-primary mb-4 text-surface-800 bg-surface-50"
                          placeholder="متن خود را وارد کنید..."></textarea>
                <div class="flex gap-3">
                    <button id="promptCancel" class="flex-1 px-4 py-2.5 border border-surface-200 text-surface-700 rounded-2xl hover:bg-surface-50 font-medium transition-all">
                        انصراف
                    </button>
                    <button id="promptOk" class="flex-1 px-4 py-2.5 btn-primary-dyn text-white rounded-2xl hover:shadow-md font-medium transition-all">
                        تایید
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Notification System
        function showNotification(message, type = 'success') {
            // Remove existing notifications
            const existing = document.querySelectorAll('.notification');
            existing.forEach(n => n.remove());
            
            // Create notification element
            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            
            // Icon based on type
            const icons = {
                success: 'check_circle',
                error: 'error',
                warning: 'warning',
                info: 'info'
            };
            
            notification.innerHTML = `
                <span class="material-symbols-outlined text-2xl">${icons[type] || 'info'}</span>
                <span class="flex-1 font-medium">${message}</span>
                <button onclick="this.parentElement.remove()" class="hover:opacity-70 transition-opacity">
                    <span class="material-symbols-outlined">close</span>
                </button>
            `;
            
            document.body.appendChild(notification);
            
            // Auto remove after 5 seconds
            setTimeout(() => {
                notification.classList.add('hiding');
                setTimeout(() => notification.remove(), 300);
            }, 5000);
        }
        
        // Confirm Modal System
        function showConfirmModal(title, message, okText = 'تایید', cancelText = 'انصراف', onConfirm = null) {
            const modal = document.getElementById('confirmModal');
            const titleEl = document.getElementById('confirmTitle');
            const messageEl = document.getElementById('confirmMessage');
            const okBtn = document.getElementById('confirmOk');
            const cancelBtn = document.getElementById('confirmCancel');
            
            titleEl.textContent = title;
            messageEl.textContent = message;
            okBtn.textContent = okText;
            cancelBtn.textContent = cancelText;
            
            modal.classList.remove('hidden');
            
            // Remove old event listeners
            const newOkBtn = okBtn.cloneNode(true);
            const newCancelBtn = cancelBtn.cloneNode(true);
            okBtn.parentNode.replaceChild(newOkBtn, okBtn);
            cancelBtn.parentNode.replaceChild(newCancelBtn, cancelBtn);
            
            // Add new event listeners
            newOkBtn.addEventListener('click', () => {
                modal.classList.add('hidden');
                if (onConfirm) onConfirm();
            });
            
            newCancelBtn.addEventListener('click', () => {
                modal.classList.add('hidden');
            });
            
            // Close on outside click
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    modal.classList.add('hidden');
                }
            });
        }
        
        // Prompt Modal System (for text input)
        function showPromptModal(title, message, okText = 'تایید', cancelText = 'انصراف', onConfirm = null) {
            const modal = document.getElementById('promptModal');
            const titleEl = document.getElementById('promptTitle');
            const messageEl = document.getElementById('promptMessage');
            const inputEl = document.getElementById('promptInput');
            const okBtn = document.getElementById('promptOk');
            const cancelBtn = document.getElementById('promptCancel');
            
            titleEl.textContent = title;
            messageEl.textContent = message;
            okBtn.textContent = okText;
            cancelBtn.textContent = cancelText;
            inputEl.value = '';
            
            modal.classList.remove('hidden');
            inputEl.focus();
            
            // Remove old event listeners
            const newOkBtn = okBtn.cloneNode(true);
            const newCancelBtn = cancelBtn.cloneNode(true);
            okBtn.parentNode.replaceChild(newOkBtn, okBtn);
            cancelBtn.parentNode.replaceChild(newCancelBtn, cancelBtn);
            
            // Add new event listeners
            newOkBtn.addEventListener('click', () => {
                const value = inputEl.value.trim();
                modal.classList.add('hidden');
                if (onConfirm) onConfirm(value);
            });
            
            newCancelBtn.addEventListener('click', () => {
                modal.classList.add('hidden');
            });
            
            // Close on outside click
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    modal.classList.add('hidden');
                }
            });
            
            // Submit on Enter key
            inputEl.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    const value = inputEl.value.trim();
                    modal.classList.add('hidden');
                    if (onConfirm) onConfirm(value);
                }
            });
        }
        
        // Global error handler for fetch
        window.handleFetchError = function(error, defaultMessage = 'خطا در ارتباط با سرور') {
            console.error('Error:', error);
            showNotification(defaultMessage, 'error');
        };
    </script>
    
    <script>
    function adminSearch() {
        return {
            query: '',
            open: false,
            active: 0,
            results: [],
            pages: [
                { label: 'داشبورد', url: '{{ route("admin.dashboard") }}', icon: 'dashboard', group: 'عمومی', keywords: 'خانه آمار' },
                { label: 'مدیریت آگهی‌ها', url: '{{ route("admin.listings.index") }}', icon: 'sell', group: 'مزایده‌ها', keywords: 'حراج مزایده آگهی لیست' },
                { label: 'دسته‌بندی‌ها', url: '{{ route("admin.categories.index") }}', icon: 'category', group: 'مزایده‌ها', keywords: 'کتگوری گروه' },
                { label: 'مدیریت کاربران', url: '{{ route("admin.users.index") }}', icon: 'manage_accounts', group: 'کاربران', keywords: 'یوزر اکانت' },
                { label: 'فروشندگان', url: '{{ route("admin.sellers.index") }}', icon: 'storefront', group: 'کاربران', keywords: 'فروشگاه seller' },
                { label: 'فیلدهای فروشندگی', url: '{{ route("admin.seller-fields.index") }}', icon: 'dynamic_form', group: 'کاربران', keywords: 'فیلد seller field动态 custom' },
                { label: 'تغییر نام فروشگاه', url: '{{ route("admin.store-name-requests.index") }}', icon: 'edit_note', group: 'کاربران', keywords: 'store name' },
                { label: 'نظرات فروشندگان', url: '{{ route("admin.seller-reviews.index") }}', icon: 'rate_review', group: 'کاربران', keywords: 'review امتیاز' },
                { label: 'سفارشات', url: '{{ route("admin.orders.index") }}', icon: 'shopping_bag', group: 'سفارشات و مالی', keywords: 'order خرید' },
                { label: 'گزارشات مالی', url: '{{ route("admin.financial-reports.index") }}', icon: 'bar_chart', group: 'سفارشات و مالی', keywords: 'درآمد کمیسیون report' },
                { label: 'درخواست‌های برداشت', url: '{{ route("admin.withdrawals.index") }}', icon: 'account_balance', group: 'سفارشات و مالی', keywords: 'پول کیف پول withdrawal' },
                { label: 'روش‌های ارسال', url: '{{ route("admin.shipping-methods.index") }}', icon: 'local_shipping', group: 'سفارشات و مالی', keywords: 'پست shipping حمل' },
                { label: 'درگاه‌های پرداخت', url: '{{ route("admin.payment-gateways.index") }}', icon: 'credit_card', group: 'سفارشات و مالی', keywords: 'زرین پال payment gateway بانک' },
                { label: 'تیکت‌های پشتیبانی', url: '{{ route("admin.tickets.index") }}', icon: 'confirmation_number', group: 'پشتیبانی', keywords: 'ticket support' },
                { label: 'پرسش‌های محصولات', url: '{{ route("admin.comments.index") }}', icon: 'help', group: 'پشتیبانی', keywords: 'سوال comment نظر' },
                { label: 'خبرنامه', url: '{{ route("admin.newsletter.index") }}', icon: 'mail', group: 'پشتیبانی', keywords: 'ایمیل email newsletter' },
                { label: 'تنظیمات عمومی', url: '{{ route("admin.settings.general") }}', icon: 'tune', group: 'تنظیمات', keywords: 'نام سایت لوگو فاویکون آدرس تلفن ایمیل' },
                { label: 'رنگ‌بندی و تم سایت', url: '{{ route("admin.settings.general") }}', icon: 'palette', group: 'تنظیمات عمومی', keywords: 'رنگ تم color theme پس‌زمینه primary secondary' },
                { label: 'شبکه‌های اجتماعی', url: '{{ route("admin.settings.general") }}', icon: 'share', group: 'تنظیمات عمومی', keywords: 'اینستاگرام تلگرام واتساپ social instagram telegram' },
                { label: 'فوتر سایت', url: '{{ route("admin.settings.general") }}', icon: 'web', group: 'تنظیمات عمومی', keywords: 'footer متن پایین' },
                { label: 'تنظیمات سیستم', url: '{{ route("admin.settings.index") }}', icon: 'manage_history', group: 'تنظیمات', keywords: 'سپرده کمیسیون مزایده otp احراز هویت' },
                { label: 'قرارداد فروشندگی', url: '{{ route("admin.seller-contract.index") }}', icon: 'description', group: 'تنظیمات', keywords: 'contract قرارداد seller فروشندگی تایید' },
                { label: 'تنظیمات سپرده', url: '{{ route("admin.settings.index") }}', icon: 'savings', group: 'تنظیمات سیستم', keywords: 'deposit سپرده ضمانت' },
                { label: 'تنظیمات کمیسیون', url: '{{ route("admin.settings.index") }}', icon: 'percent', group: 'تنظیمات سیستم', keywords: 'commission درصد کارمزد' },
                { label: 'تنظیمات کیف پول', url: '{{ route("admin.settings.index") }}', icon: 'account_balance_wallet', group: 'تنظیمات سیستم', keywords: 'wallet شارژ برداشت مالیات' },
                { label: 'تنظیمات OTP و پیامک', url: '{{ route("admin.settings.index") }}', icon: 'sms', group: 'تنظیمات سیستم', keywords: 'otp sms کد تایید موبایل' },
                { label: 'تنظیمات فروشندگان', url: '{{ route("admin.settings.index") }}', icon: 'storefront', group: 'تنظیمات سیستم', keywords: 'seller approval تایید' },
                { label: 'تنظیمات آگهی‌ها', url: '{{ route("admin.settings.index") }}', icon: 'sell', group: 'تنظیمات سیستم', keywords: 'listing approval bid increment' },
                { label: 'صفحه اصلی', url: '{{ route("admin.homepage.index") }}', icon: 'dashboard_customize', group: 'تنظیمات', keywords: 'home بلوک بنر slider' },
                { label: 'هدر و فوتر', url: '{{ route("admin.theme.index") }}', icon: 'style', group: 'تنظیمات', keywords: 'header footer menu navbar' },
                { label: 'مدیریت صفحات', url: '{{ route("admin.pages.index") }}', icon: 'article', group: 'تنظیمات', keywords: 'page درباره ما تماس' },
                { label: 'تنظیمات اعلان‌ها', url: '{{ route("admin.notification-settings.index") }}', icon: 'notifications_active', group: 'تنظیمات', keywords: 'notification email اعلان' },
                { label: 'درگاه‌های پیامک', url: '{{ route("admin.sms-gateways.index") }}', icon: 'sms', group: 'تنظیمات', keywords: 'sms gateway kavenegar melipayamak' },
                { label: 'تنظیمات ایمیل', url: '{{ Route::has("admin.email-settings.index") ? route("admin.email-settings.index") : "#" }}', icon: 'mail', group: 'تنظیمات', keywords: 'email smtp mail ایمیل' },
            ],
            search() {
                const q = this.query.trim().toLowerCase();
                if (q.length === 0) { this.open = false; this.results = []; return; }
                this.results = this.pages.filter(p =>
                    p.label.toLowerCase().includes(q) ||
                    p.group.toLowerCase().includes(q) ||
                    (p.keywords && p.keywords.toLowerCase().includes(q))
                ).slice(0, 8);
                this.active = 0;
                this.open = true;
            },
            moveDown() { if (this.active < this.results.length - 1) this.active++; },
            moveUp()   { if (this.active > 0) this.active--; },
            goTo()     { if (this.results[this.active]) window.location.href = this.results[this.active].url; },
        };
    }
    </script>
    <script src="{{ asset('js/alpine.min.js') }}"></script>
    @stack('scripts')
    <script>
    function toggleAdminMobileSearch() {
        var overlay = document.getElementById('adminMobileSearchOverlay');
        var bar = document.getElementById('adminMobileSearchBar');
        if (!overlay || !bar) return;
        var isHidden = overlay.classList.contains('hidden');
        overlay.classList.toggle('hidden');
        bar.classList.toggle('hidden');
        if (isHidden) {
            setTimeout(function() {
                var inp = document.getElementById('adminMobileSearchInput');
                if (inp) inp.focus();
            }, 100);
        }
    }
    </script>

    {{-- Global Confirm Modal — جایگزین browser confirm() --}}
    <div id="g-confirm-modal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.45);align-items:center;justify-content:center">
        <div style="background:#fff;border-radius:16px;padding:24px;width:100%;max-width:360px;margin:16px;box-shadow:0 20px 60px rgba(0,0,0,0.2)">
            <div style="display:flex;align-items:center;gap:12px;margin-bottom:10px">
                <div style="width:40px;height:40px;border-radius:12px;background:#fff3cd;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                    <span class="material-symbols-outlined" style="color:#f59e0b">warning</span>
                </div>
                <p id="g-confirm-msg" style="font-size:15px;font-weight:700;color:#111827;margin:0"></p>
            </div>
            <p id="g-confirm-sub" style="font-size:13px;color:#6b7280;margin:0 0 20px 52px"></p>
            <div style="display:flex;gap:10px">
                <button id="g-confirm-cancel" style="flex:1;padding:10px;border:1px solid #e5e7eb;border-radius:10px;background:#fff;color:#374151;font-size:14px;font-weight:600;cursor:pointer;font-family:inherit">انصراف</button>
                <button id="g-confirm-ok" style="flex:1;padding:10px;border:none;border-radius:10px;background:#135bec;color:#fff;font-size:14px;font-weight:700;cursor:pointer;font-family:inherit">تأیید</button>
            </div>
        </div>
    </div>
    <script>
    (function() {
        var modal = document.getElementById('g-confirm-modal');
        var msgEl = document.getElementById('g-confirm-msg');
        var subEl = document.getElementById('g-confirm-sub');
        var okBtn = document.getElementById('g-confirm-ok');
        var cancelBtn = document.getElementById('g-confirm-cancel');
        var _resolve = null;

        function showConfirm(msg, sub) {
            msgEl.textContent = msg || 'آیا مطمئن هستید؟';
            subEl.textContent = sub || '';
            subEl.style.display = sub ? 'block' : 'none';
            modal.style.display = 'flex';
            return new Promise(function(resolve) { _resolve = resolve; });
        }

        okBtn.addEventListener('click', function() {
            modal.style.display = 'none';
            if (_resolve) { _resolve(true); _resolve = null; }
        });
        cancelBtn.addEventListener('click', function() {
            modal.style.display = 'none';
            if (_resolve) { _resolve(false); _resolve = null; }
        });
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                modal.style.display = 'none';
                if (_resolve) { _resolve(false); _resolve = null; }
            }
        });

        // Override window.confirm
        window.confirm = function(msg) {
            console.warn('sync confirm() intercepted — use confirmAsync() instead');
            return true; // fallback sync
        };

        // تبدیل همه onsubmit/onclick confirm به async
        // فرم‌هایی که data-no-global-confirm دارن skip میشن (مثل صفحه آپدیت)
        window.addEventListener('DOMContentLoaded', function() {
            // فرم‌هایی که onsubmit دارن
            document.querySelectorAll('form[onsubmit*="confirm"]').forEach(function(form) {
                if (form.hasAttribute('data-no-global-confirm')) return;
                var orig = form.getAttribute('onsubmit');
                var match = orig.match(/confirm\(['"]([^'"]+)['"]\)/);
                var msg = match ? match[1] : 'آیا مطمئن هستید؟';
                form.removeAttribute('onsubmit');
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    var f = this;
                    showConfirm(msg).then(function(ok) { if (ok) f.submit(); });
                });
            });

            // دکمه‌هایی که onclick دارن
            document.querySelectorAll('[onclick*="confirm"]').forEach(function(el) {
                if (el.hasAttribute('data-no-global-confirm') || el.closest('[data-no-global-confirm]')) return;
                // confirmAction تابع سفارشی صفحه آپدیته — skip کن
                if (el.getAttribute('onclick') && el.getAttribute('onclick').includes('confirmAction(')) return;
                var orig = el.getAttribute('onclick');
                var match = orig.match(/confirm\(['"]([^'"]+)['"]\)/);
                var msg = match ? match[1] : 'آیا مطمئن هستید؟';
                var form = el.closest('form');
                if (form) {
                    el.removeAttribute('onclick');
                    el.addEventListener('click', function(e) {
                        e.preventDefault();
                        showConfirm(msg).then(function(ok) { if (ok) form.submit(); });
                    });
                } else {
                    el.removeAttribute('onclick');
                    el.addEventListener('click', function(e) {
                        e.preventDefault();
                        var origFn = new Function(orig.replace(/return confirm\([^)]+\)/, 'return true'));
                        showConfirm(msg).then(function(ok) { if (ok) origFn.call(el); });
                    });
                }
            });
        });

        // expose برای استفاده مستقیم
        window.confirmAsync = showConfirm;
    })();
    </script>
</body>
</html>
