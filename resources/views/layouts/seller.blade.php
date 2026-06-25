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
        $colorPrimary = \App\Models\SiteSetting::get('color_primary', '#135bec');
        $colorPrimaryHover = \App\Models\SiteSetting::get('color_primary_hover', '#0e4bc7');
        $colorSecondary = \App\Models\SiteSetting::get('color_secondary', '#f97316');
        $titleSuffix = $siteTagline ? ' | ' . $siteName . ' - ' . $siteTagline : ' | ' . $siteName;
    @endphp
    <title>@yield('page-title', 'داشبورد'){{ $titleSuffix }}</title>
    @if($faviconUrl)
    <link rel="icon" type="image/png" href="{{ $faviconUrl }}">
    <link rel="shortcut icon" href="{{ $faviconUrl }}">
    @endif
    <link href="{{ asset('css/app.css') }}" rel="stylesheet"/>
    <link href="{{ asset('css/vazirmatn-local.css') }}" rel="stylesheet"/>
    <link href="{{ asset('css/select-fix.css') }}" rel="stylesheet"/>
    <style>
    :root {
        --color-primary: {{ $colorPrimary }};
        --color-primary-hover: {{ $colorPrimaryHover }};
        --color-secondary: {{ $colorSecondary }};
    }
    .text-primary { color: var(--color-primary) !important; }
    .bg-primary { background-color: var(--color-primary) !important; }
    .border-primary { border-color: var(--color-primary) !important; }
    .bg-primary\/10 { background-color: color-mix(in srgb, var(--color-primary) 10%, transparent) !important; }
    .hover\:bg-primary-hover:hover { background-color: var(--color-primary-hover) !important; }
    .bg-primary-dyn-8 { background-color: rgba(var(--color-primary-rgb), 0.08); }
    .btn-primary-dyn { background: linear-gradient(135deg, var(--color-primary), var(--color-primary-hover)); color: #fff; transition: all 0.2s; }
    .btn-primary-dyn:hover { box-shadow: 0 4px 15px rgba(var(--color-primary-rgb), 0.35); transform: translateY(-1px); }
    .nav-active-dyn { color: color-mix(in srgb, var(--color-primary) 85%, black); background-color: rgba(var(--color-primary-rgb), 0.08); font-weight: 700; box-shadow: 0 1px 3px rgba(0,0,0,0.05); border: 1px solid rgba(var(--color-primary-rgb), 0.15); }
    .nav-hover-dyn:hover { color: var(--color-primary); background-color: rgba(var(--color-primary-rgb), 0.06); }
    .nav-hover-dyn:hover .nav-icon-dyn { color: var(--color-primary); }
    .nav-icon-dyn { transition: color 0.15s; }
    .focus-ring-primary:focus { outline: none; box-shadow: 0 0 0 3px rgba(var(--color-primary-rgb), 0.2); border-color: var(--color-primary); }
    .link-primary-dyn { color: var(--color-primary); }
    .link-primary-dyn:hover { color: var(--color-primary-hover); }
    </style>
    <link href="{{ asset('css/material-symbols-local.css') }}" rel="stylesheet"/>
    <style>
        body {
            font-family: 'Vazirmatn', sans-serif;
        }
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        ::-webkit-scrollbar-thumb {
            background: #d1d5db;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #9ca3af;
        }
    </style>
    @stack('styles')
    <style>
        @media (max-width: 1023px) {
            #app-sidebar { transform: translateX(100%); transition: transform 0.3s ease; }
            #app-sidebar.sidebar-open { transform: translateX(0); }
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
         class="hidden fixed inset-0 bg-surface-900/40 backdrop-blur-sm z-40 transition-opacity"></div>

    <!-- Sidebar -->
    <aside id="app-sidebar"
           class="w-64 border-l border-surface-200/60 flex flex-col h-screen fixed right-0 top-0 z-50 lg:z-30"
           style="background:{{ \App\Models\SiteSetting::get('theme_dashboard_sidebar_bg', '#ffffff') }};">
        <!-- Close button on mobile -->
        <button onclick="closeSidebar()" class="absolute top-4 left-4 p-2 text-surface-400 hover:text-surface-600 hover:bg-surface-100 rounded-xl lg:hidden transition-colors">
            <span class="material-symbols-outlined">close</span>
        </button>
        <div class="h-20 flex items-center gap-3 px-6 border-b border-surface-100">
            @php
                $dLogo = \App\Models\SiteSetting::get('theme_dashboard_logo', '');
                $dText = \App\Models\SiteSetting::get('theme_dashboard_logo_text', 'حراجآنلاین');
                $dIcon = \App\Models\SiteSetting::get('theme_dashboard_logo_icon', 'storefront');
            @endphp
            @if($dLogo)
                <img src="{{ url('storage/'.$dLogo) }}" class="h-10 w-auto object-contain" alt="{{ $dText }}">
            @else
                <div class="w-11 h-11 rounded-2xl flex items-center justify-center text-white shadow-md btn-primary-dyn">
                    <span class="material-symbols-outlined text-2xl">{{ $dIcon }}</span>
                </div>
            @endif
            <h1 class="text-xl font-black tracking-tight text-surface-900">{{ $dText }}</h1>
        </div>
        
        <nav class="flex-1 overflow-y-auto py-6 px-4 space-y-1">
            @if(auth()->user()->canSell())
                {{-- Seller Menu --}}
                <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('dashboard') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }} rounded-xl transition-colors group" href="{{ route('dashboard') }}">
                    <span class="material-symbols-outlined {{ request()->routeIs('dashboard') ? '' : 'nav-icon-dyn' }}">dashboard</span>
                    <span>داشبورد</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('my-listings') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }} rounded-xl transition-colors group" href="{{ route('my-listings') }}">
                    <span class="material-symbols-outlined {{ request()->routeIs('my-listings') ? '' : 'nav-icon-dyn' }}">inventory_2</span>
                    <span>مزایده‌های من</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('listings.create') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }} rounded-xl transition-colors group" href="{{ route('listings.create') }}">
                    <span class="material-symbols-outlined {{ request()->routeIs('listings.create') ? '' : 'nav-icon-dyn' }}">add_circle</span>
                    <span>افزودن مزایده جدید</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('wallet.show') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }} rounded-xl transition-colors group" href="{{ route('wallet.show') }}">
                    <span class="material-symbols-outlined {{ request()->routeIs('wallet.show') ? '' : 'nav-icon-dyn' }}">account_balance_wallet</span>
                    <span>کیف پول مالی</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('orders.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }} rounded-xl transition-colors group" href="{{ route('orders.index') }}">
                    <span class="material-symbols-outlined {{ request()->routeIs('orders.*') ? '' : 'nav-icon-dyn' }}">shopping_bag</span>
                    <span>سفارشات</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('financial-documents.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }} rounded-xl transition-colors group" href="{{ route('financial-documents.index') }}">
                    <span class="material-symbols-outlined {{ request()->routeIs('financial-documents.*') ? '' : 'nav-icon-dyn' }}">receipt_long</span>
                    <span>اسناد مالی</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('tickets.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }} rounded-xl transition-colors group" href="{{ route('tickets.index') }}">
                    <span class="material-symbols-outlined {{ request()->routeIs('tickets.*') ? '' : 'nav-icon-dyn' }}">confirmation_number</span>
                    <span>تیکت‌های پشتیبانی</span>
                    @php
                        $unreadTickets = \App\Models\Ticket::where(function($q){ $q->where('creator_id', auth()->id())->orWhere('recipient_id', auth()->id()); })->whereHas('messages', fn($q) => $q->where('user_id', '!=', auth()->id())->where('is_read', false))->count();
                    @endphp
                    @if($unreadTickets > 0)
                        <span class="bg-rose-500 text-white text-[10px] px-1.5 py-0.5 rounded-full mr-auto">@persian($unreadTickets)</span>
                    @endif
                </a>
                <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('user.messages.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }} rounded-xl transition-colors group" href="{{ route('user.messages.index') }}">
                    <span class="material-symbols-outlined {{ request()->routeIs('user.messages.*') ? '' : 'nav-icon-dyn' }}">campaign</span>
                    <span>پیام‌های مدیریت</span>
                    @php
                        $sellerAdminUnread = \App\Models\AdminMessage::active()->forUser(auth()->user())->whereDoesntHave('readers', fn($q) => $q->where('user_id', auth()->id()))->count();
                    @endphp
                    @if($sellerAdminUnread > 0)
                        <span class="bg-primary-dyn text-white text-[10px] px-1.5 py-0.5 rounded-full mr-auto">@persian($sellerAdminUnread)</span>
                    @endif
                </a>
                @if(auth()->user()->store)
                <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('stores.edit') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }} rounded-xl transition-colors group" href="{{ route('stores.edit') }}">
                    <span class="material-symbols-outlined {{ request()->routeIs('stores.edit') ? '' : 'nav-icon-dyn' }}">store</span>
                    <span>تنظیمات فروشگاه</span>
                </a>
                @endif
                
                <div class="pt-4 mt-4 border-t border-surface-200/60">
                    <a class="flex items-center gap-3 px-4 py-3 text-surface-600 nav-hover-dyn rounded-xl font-medium transition-colors group" href="{{ route('home') }}">
                        <span class="material-symbols-outlined nav-icon-dyn">home</span>
                        <span>بازگشت به صفحه اصلی</span>
                    </a>
                </div>
            @else
                {{-- Buyer Menu --}}
                <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('dashboard') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }} rounded-xl transition-colors group" href="{{ route('dashboard') }}">
                    <span class="material-symbols-outlined {{ request()->routeIs('dashboard') ? '' : 'nav-icon-dyn' }}">dashboard</span>
                    <span>داشبورد</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('my-bids') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }} rounded-xl transition-colors group" href="{{ route('my-bids') }}">
                    <span class="material-symbols-outlined {{ request()->routeIs('my-bids') ? '' : 'nav-icon-dyn' }}">gavel</span>
                    <span>پیشنهادات من</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('orders.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }} rounded-xl transition-colors group" href="{{ route('orders.index') }}">
                    <span class="material-symbols-outlined {{ request()->routeIs('orders.*') ? '' : 'nav-icon-dyn' }}">shopping_bag</span>
                    <span>سفارشات من</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('financial-documents.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }} rounded-xl transition-colors group" href="{{ route('financial-documents.index') }}">
                    <span class="material-symbols-outlined {{ request()->routeIs('financial-documents.*') ? '' : 'nav-icon-dyn' }}">receipt_long</span>
                    <span>اسناد مالی</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('wallet.show') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }} rounded-xl transition-colors group" href="{{ route('wallet.show') }}">
                    <span class="material-symbols-outlined {{ request()->routeIs('wallet.show') ? '' : 'nav-icon-dyn' }}">account_balance_wallet</span>
                    <span>کیف پول</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('tickets.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }} rounded-xl transition-colors group" href="{{ route('tickets.index') }}">
                    <span class="material-symbols-outlined {{ request()->routeIs('tickets.*') ? '' : 'nav-icon-dyn' }}">confirmation_number</span>
                    <span>تیکت‌های پشتیبانی</span>
                    @php
                        $buyerUnread = \App\Models\Ticket::where(function($q){ $q->where('creator_id', auth()->id())->orWhere('recipient_id', auth()->id()); })->whereHas('messages', fn($q) => $q->where('user_id', '!=', auth()->id())->where('is_read', false))->count();
                    @endphp
                    @if($buyerUnread > 0)
                        <span class="bg-rose-500 text-white text-[10px] px-1.5 py-0.5 rounded-full mr-auto">@persian($buyerUnread)</span>
                    @endif
                </a>
                <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('user.messages.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }} rounded-xl transition-colors group" href="{{ route('user.messages.index') }}">
                    <span class="material-symbols-outlined {{ request()->routeIs('user.messages.*') ? '' : 'nav-icon-dyn' }}">campaign</span>
                    <span>پیام‌های مدیریت</span>
                    @php
                        $buyerAdminUnread = \App\Models\AdminMessage::active()->forUser(auth()->user())->whereDoesntHave('readers', fn($q) => $q->where('user_id', auth()->id()))->count();
                    @endphp
                    @if($buyerAdminUnread > 0)
                        <span class="bg-primary-dyn text-white text-[10px] px-1.5 py-0.5 rounded-full mr-auto">@persian($buyerAdminUnread)</span>
                    @endif
                </a>
                
                <div class="pt-4 mt-4 border-t border-surface-200/60">
                    <a class="flex items-center gap-3 px-4 py-3 text-surface-600 nav-hover-dyn rounded-xl font-medium transition-colors group" href="{{ route('home') }}">
                        <span class="material-symbols-outlined nav-icon-dyn">home</span>
                        <span>بازگشت به صفحه اصلی</span>
                    </a>
                </div>
                
                @if(auth()->user()->seller_status === 'none')
                <div class="pt-4 border-t border-surface-200/60">
                    <a class="flex items-center gap-3 px-4 py-3.5 btn-primary-dyn rounded-2xl font-bold transition-all shadow-md hover:shadow-lg hover:-translate-y-0.5" href="{{ route('seller-request.create') }}">
                        <span class="material-symbols-outlined">store</span>
                        <span>فروشنده شوید</span>
                    </a>
                </div>
                @endif
            @endif
        </nav>
        
        <div class="p-4 border-t border-surface-100 space-y-1">
            <a href="{{ route('profile.edit') }}"
               class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('profile.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }} rounded-xl transition-colors group">
                @if(auth()->user()->avatar)
                    <img src="{{ url('storage/'.auth()->user()->avatar) }}"
                         class="rounded-full object-cover flex-shrink-0" style="width:20px;height:20px;">
                @else
                    <span class="material-symbols-outlined nav-icon-dyn">manage_accounts</span>
                @endif
                <span>ویرایش پروفایل</span>
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex items-center gap-3 w-full px-4 py-3 text-rose-500 hover:bg-rose-50 rounded-xl font-medium transition-colors">
                    <span class="material-symbols-outlined">logout</span>
                    <span>خروج از حساب</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 lg:mr-64 flex flex-col h-screen overflow-x-hidden relative w-full">
        <!-- Header -->
        <header class="h-20 bg-white/80 backdrop-blur-xl border-b border-surface-200/60 flex items-center justify-between px-4 sm:px-8 shrink-0" style="z-index: 99998;">
            <div class="flex items-center gap-3">
                <button onclick="openSidebar()" class="p-2 text-surface-500 hover:bg-surface-100 rounded-xl lg:hidden">
                    <span class="material-symbols-outlined">menu</span>
                </button>
                <div class="hidden lg:block">
                    <h2 class="text-xl font-bold text-surface-900">@yield('page-title', 'داشبورد')</h2>
                    <p class="text-sm text-surface-500">@yield('page-subtitle', 'خوش آمدید')</p>
                </div>
                <div class="lg:hidden">
                    <h2 class="text-base font-bold text-surface-900">@yield('page-title', 'داشبورد')</h2>
                </div>
            </div>
            
            <div class="flex items-center gap-4">
                <!-- Notification Dropdown - same as main layout -->
                <div class="relative" id="sellerNotifDropdown">
                    <button onclick="toggleSellerNotif()" class="relative p-2 text-surface-600 hover:text-primary-dyn hover:bg-surface-50 rounded-lg transition-colors">
                        <span class="material-symbols-outlined">notifications</span>
                        <span id="sellerNotifBadge" class="hidden absolute top-1 right-1 w-2 h-2 bg-rose-500 rounded-full"></span>
                    </button>

                    <div id="sellerNotifPanel"
                         class="hidden bg-white/80 backdrop-blur-sm rounded-3xl shadow-soft border border-surface-200/60 z-50 overflow-hidden"
                         style="position:absolute; top:calc(100% + 8px); left:0; width:320px; max-height:480px;">
                        <div class="px-4 py-3 border-b border-surface-100 flex items-center justify-between">
                            <h3 class="font-bold text-surface-800 text-sm">اعلان‌ها</h3>
                            <a href="{{ route('user.notifications.index') }}" class="text-xs text-primary hover:underline">همه</a>
                        </div>
                        <div id="sellerNotifList" class="max-h-80 overflow-y-auto">
                            <div class="px-4 py-8 text-center text-surface-400">
                                <span class="material-symbols-outlined text-3xl block mb-2">notifications</span>
                                <p class="text-sm">در حال بارگذاری...</p>
                            </div>
                        </div>
                    </div>
                </div>

                <script>
                var sellerNotifOpen = false;
                function toggleSellerNotif() {
                    sellerNotifOpen = !sellerNotifOpen;
                    var panel = document.getElementById('sellerNotifPanel');
                    if (sellerNotifOpen) {
                        panel.classList.remove('hidden');
                        if (window.innerWidth < 640) {
                            // موبایل: تمام عرض
                            panel.style.position = 'fixed';
                            panel.style.top = '64px';
                            panel.style.left = '8px';
                            panel.style.right = '8px';
                            panel.style.width = 'auto';
                        } else {
                            // دسکتاپ: absolute زیر دکمه
                            panel.style.position = 'absolute';
                            panel.style.top = 'calc(100% + 8px)';
                            panel.style.left = '0';
                            panel.style.right = 'auto';
                            panel.style.width = '320px';
                        }
                        loadSellerNotifs();
                    } else {
                        panel.classList.add('hidden');
                    }
                }
                document.addEventListener('click', function(e) {
                    var dropdown = document.getElementById('sellerNotifDropdown');
                    if (dropdown && !dropdown.contains(e.target) && sellerNotifOpen) {
                        sellerNotifOpen = false;
                        document.getElementById('sellerNotifPanel').classList.add('hidden');
                    }
                });
                function loadSellerNotifs() {
                    fetch('{{ route('user.notifications.recent') }}', {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '' },
                        credentials: 'same-origin'
                    })
                    .then(function(r){ return r.json(); })
                    .then(function(data) {
                        var badge = document.getElementById('sellerNotifBadge');
                        if (data.unread_count > 0) {
                            badge.classList.remove('hidden');
                        } else {
                            badge.classList.add('hidden');
                        }
                        var list = document.getElementById('sellerNotifList');
                        if (!data.notifications || data.notifications.length === 0) {
                            list.innerHTML = '<div class="px-4 py-8 text-center text-surface-400"><span class="material-symbols-outlined text-3xl block mb-2">notifications_off</span><p class="text-sm">اعلانی وجود ندارد</p></div>';
                            return;
                        }
                        list.innerHTML = data.notifications.map(function(n) {
                            return '<a href="' + (n.link || '#') + '" class="flex items-start gap-3 px-4 py-3 hover:bg-surface-50 border-b border-surface-50 transition-colors' + (!n.is_read ? ' bg-surface-50/30' : '') + '">' +
                                '<div class="w-9 h-9 rounded-full flex items-center justify-center flex-shrink-0 bg-' + n.color + '-100">' +
                                '<span class="material-symbols-outlined text-base text-' + n.color + '-600">' + n.icon + '</span></div>' +
                                '<div class="flex-1 min-w-0">' +
                                '<p class="text-sm ' + (!n.is_read ? 'font-semibold' : 'font-medium') + ' text-surface-900 leading-tight">' + n.title + '</p>' +
                                '<p class="text-xs text-surface-500 mt-0.5 line-clamp-2">' + n.message + '</p>' +
                                '<p class="text-xs text-surface-400 mt-1">' + n.time_ago + '</p></div>' +
                                (!n.is_read ? '<span class="w-2 h-2 bg-rose-500 rounded-full flex-shrink-0 mt-1"></span>' : '') +
                                '</a>';
                        }).join('');
                    })
                    .catch(function() {
                        document.getElementById('sellerNotifList').innerHTML = '<div class="px-4 py-8 text-center text-rose-400 text-sm">خطا در بارگذاری</div>';
                    });
                }
                document.addEventListener('DOMContentLoaded', function() {
                    fetch('{{ route('user.notifications.recent') }}', {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '' },
                        credentials: 'same-origin'
                    })
                    .then(function(r){ return r.json(); })
                    .then(function(data) {
                        var badge = document.getElementById('sellerNotifBadge');
                        if (data.unread_count > 0) { badge.classList.remove('hidden'); }
                    }).catch(function(){});
                });
                </script>
                
                <div class="relative flex-shrink-0" x-data="{ open: false }" style="z-index: 99999;">
                    <button @click="open = !open"
                            class="flex items-center gap-2 pr-3 border-r border-surface-200/60 mr-2 focus:outline-none">
                        <div class="text-left hidden sm:block">
                            <p class="text-sm font-bold text-surface-900 leading-tight">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-surface-500">{{ auth()->user()->role === 'seller' ? 'فروشنده' : 'کاربر' }}</p>
                        </div>
                        <div class="rounded-full overflow-hidden flex-shrink-0 border-2 border-surface-200/60 hover:border-primary-dyn transition-colors" style="width:32px;height:32px;min-width:32px;min-height:32px;">
                            @if(auth()->user()->avatar)
                                <img src="{{ url('storage/'.auth()->user()->avatar) }}"
                                     class="w-full h-full object-cover"
                                     alt="{{ auth()->user()->name }}">
                            @else
                                <div class="w-full h-full bg-primary/10 flex items-center justify-center text-primary font-bold text-sm">
                                    {{ mb_substr(auth()->user()->name, 0, 1) }}
                                </div>
                            @endif
                        </div>
                        <span class="material-symbols-outlined text-surface-400 text-base hidden sm:block" :class="open ? 'rotate-180' : ''">expand_more</span>
                    </button>
                    <div x-show="open" @click.away="open = false" x-transition
                         class="fixed mt-2 w-52 bg-white/80 backdrop-blur-sm rounded-3xl shadow-soft border border-surface-200/60 overflow-hidden" style="z-index: 99999;" :style="'top: ' + $el.previousElementSibling.getBoundingClientRect().bottom + 'px; left: ' + $el.previousElementSibling.getBoundingClientRect().left + 'px;'">
                        <a href="{{ route('profile.edit') }}"
                           class="flex items-center gap-3 px-4 py-3 hover:bg-surface-50 border-b border-surface-100 transition-colors">
                            <div class="rounded-full overflow-hidden flex-shrink-0 border border-surface-200/60" style="width:32px;height:32px;min-width:32px;min-height:32px;">
                                @if(auth()->user()->avatar)
                                    <img src="{{ url('storage/'.auth()->user()->avatar) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-primary/10 flex items-center justify-center text-primary font-bold text-sm">
                                        {{ mb_substr(auth()->user()->name, 0, 1) }}
                                    </div>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-surface-800 truncate">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-primary">ویرایش پروفایل</p>
                            </div>
                        </a>
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 px-4 py-2.5 text-sm text-surface-700 hover:bg-surface-50 transition-colors">
                            <span class="material-symbols-outlined text-base text-surface-400">dashboard</span>
                            داشبورد
                        </a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="flex items-center gap-2 w-full text-right px-4 py-2.5 text-sm text-rose-500 hover:bg-rose-50 transition-colors">
                                <span class="material-symbols-outlined text-base">logout</span>
                                خروج
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Dashboard Content -->
        <div id="main-content" class="flex-1 overflow-y-auto p-4 sm:p-8" style="padding-bottom: max(5rem, env(safe-area-inset-bottom, 5rem));">
            <x-verification-banner />
            @if(auth()->user()?->is_demo)
                <div class="bg-amber-50 border border-amber-300 text-amber-800 px-4 py-3 rounded-xl mb-6 flex items-center gap-3">
                    <span class="material-symbols-outlined text-amber-500">visibility</span>
                    <span>شما با حساب <strong>نمایشی</strong> وارد شده‌اید. مشاهده اطلاعات آزاد است اما هیچ تغییری ذخیره نمی‌شود.</span>
                </div>
            @endif
            @hasSection('slot')
                @yield('slot')
            @else
                @yield('content')
            @endif
        </div>
    </main>

    <!-- Alpine.js for dropdown -->
    <script>
        function openSidebar() {
            document.getElementById('app-sidebar').classList.add('sidebar-open');
            document.getElementById('sidebar-overlay').classList.remove('hidden');
        }
        function closeSidebar() {
            document.getElementById('app-sidebar').classList.remove('sidebar-open');
            document.getElementById('sidebar-overlay').classList.add('hidden');
        }
        document.addEventListener('click', function(e) {
            var sidebar = document.getElementById('app-sidebar');
            if (sidebar && !sidebar.contains(e.target) && sidebar.classList.contains('sidebar-open')) {
                var btn = document.querySelector('[onclick="openSidebar()"]');
                if (!btn || !btn.contains(e.target)) closeSidebar();
            }
        });
    </script>
    <script src="{{ asset('js/alpine.min.js') }}"></script>
    @stack('scripts')
</body>
</html>
