<!DOCTYPE html>
<html dir="rtl" lang="fa">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0, viewport-fit=cover" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $siteName = \App\Models\SiteSetting::get('site_name', config('app.name'));
        $siteFavicon = \App\Models\SiteSetting::get('site_favicon', '');
        $faviconUrl = $siteFavicon ? rtrim(config('app.url'), '/') . '/storage/' . $siteFavicon : '';
        $primaryColor = \App\Models\SiteSetting::get('color_primary', '#6366f1');
        $primaryHover = \App\Models\SiteSetting::get('color_primary_hover', '#4f46e5');
    @endphp
    @if($faviconUrl)
    <link rel="icon" type="image/png" href="{{ $faviconUrl }}">
    <link rel="shortcut icon" href="{{ $faviconUrl }}">
    @endif
    <title>{{ $title ?? 'داشبورد' }} - {{ $siteName }}</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet"/>
    <link href="{{ asset('css/vazirmatn-local.css') }}" rel="stylesheet"/>
    <style>
    @font-face {
        font-family: 'Material Symbols Outlined';
        font-style: normal;
        font-weight: 100 700;
        font-display: block;
        src: url('{{ asset('fonts/MaterialSymbolsOutlined.woff2') }}') format('woff2');
    }
    .material-symbols-outlined {
        font-family: 'Material Symbols Outlined';
        font-weight: normal;
        font-style: normal;
        font-size: 24px;
        line-height: 1;
        letter-spacing: normal;
        text-transform: none;
        display: inline-block;
        white-space: nowrap;
        direction: ltr;
        -webkit-font-feature-settings: 'liga';
        font-feature-settings: 'liga';
        -webkit-font-smoothing: antialiased;
    }
    :root {
        --color-primary: {{ $primaryColor }};
        --color-primary-hover: {{ $primaryHover }};
        --color-primary-rgb: {{ hexdec(substr($primaryColor, 1, 2)) }}, {{ hexdec(substr($primaryColor, 3, 2)) }}, {{ hexdec(substr($primaryColor, 5, 2)) }};
    }
    .text-primary-dyn { color: var(--color-primary) !important; }
    .bg-primary-dyn { background-color: var(--color-primary) !important; }
    .border-primary-dyn { border-color: var(--color-primary) !important; }
    .bg-primary-dyn-8 { background-color: rgba(var(--color-primary-rgb), 0.08); }
    .bg-primary-dyn-50 { background-color: rgba(var(--color-primary-rgb), 0.5); }
    .border-primary-dyn-15 { border-color: rgba(var(--color-primary-rgb), 0.15); }
    .btn-primary-dyn {
        background: linear-gradient(135deg, var(--color-primary), var(--color-primary-hover));
        color: #fff;
        transition: all 0.2s;
    }
    .btn-primary-dyn:hover {
        box-shadow: 0 4px 15px rgba(var(--color-primary-rgb), 0.35);
        transform: translateY(-1px);
    }
    .nav-active-dyn {
        color: color-mix(in srgb, var(--color-primary) 85%, black);
        background-color: rgba(var(--color-primary-rgb), 0.08);
        font-weight: 700;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        border: 1px solid rgba(var(--color-primary-rgb), 0.15);
    }
    .nav-hover-dyn:hover {
        color: var(--color-primary);
        background-color: rgba(var(--color-primary-rgb), 0.06);
    }
    .nav-hover-dyn:hover .nav-icon-dyn { color: var(--color-primary); }
    .focus-ring-primary:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(var(--color-primary-rgb), 0.2);
        border-color: var(--color-primary);
    }
    .link-primary-dyn { color: var(--color-primary); }
    .link-primary-dyn:hover { color: var(--color-primary-hover); }
    </style>
    <style>
        body {
            font-family: 'Vazirmatn', sans-serif;
        }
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
        .dropdown {
            position: relative;
        }
        .dropdown-menu {
            display: none;
            position: fixed;
            top: 64px;
            left: 8px;
            right: 8px;
            width: auto;
            max-width: 100%;
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(24px) saturate(180%);
            -webkit-backdrop-filter: blur(24px) saturate(180%);
            border-radius: 1.5rem;
            border: 1px solid rgba(226,232,240,0.6);
            box-shadow: 0 20px 60px rgba(0,0,0,0.08), 0 4px 16px rgba(0,0,0,0.04);
            max-height: 400px;
            overflow-y: auto;
            z-index: 9999;
        }
        @media (min-width: 640px) {
            .dropdown-menu {
                position: absolute;
                top: 100%;
                left: 0;
                right: auto;
                width: 340px;
                max-width: 340px;
                margin-top: 0.75rem;
            }
        }
        .dropdown.active .dropdown-menu {
            display: block;
        }
        [x-cloak] { display: none !important; }
    </style>
    {{ $styles ?? '' }}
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
        @php
            $dashLogo = \App\Models\SiteSetting::get('theme_dashboard_logo', '');
            $dashText = \App\Models\SiteSetting::get('theme_dashboard_logo_text', 'حراجآنلاین');
            $dashIcon = \App\Models\SiteSetting::get('theme_dashboard_logo_icon', 'storefront');
        @endphp
        <div class="h-20 flex items-center gap-3 px-6 border-b border-surface-100">
            @if($dashLogo)
                <img src="{{ url('storage/'.$dashLogo) }}" class="h-10 w-auto object-contain" alt="{{ $dashText }}">
            @else
                <div class="w-11 h-11 rounded-2xl flex items-center justify-center text-white shadow-md btn-primary-dyn">
                    <span class="material-symbols-outlined text-2xl">{{ $dashIcon }}</span>
                </div>
            @endif
            <h1 class="text-xl font-black tracking-tight text-surface-900">{{ $dashText }}</h1>
        </div>
        
        <nav class="flex-1 overflow-y-auto py-6 px-4 space-y-1">
            @if(auth()->user()->canSell())
                {{-- Seller Menu --}}
                <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('dashboard') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }} rounded-xl transition-colors group" href="{{ route('dashboard') }}">
                    <span class="material-symbols-outlined nav-icon-dyn {{ request()->routeIs('dashboard') ? '' : 'transition-colors' }}">dashboard</span>
                    <span>داشبورد</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('my-listings') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }} rounded-xl transition-colors group" href="{{ route('my-listings') }}">
                    <span class="material-symbols-outlined nav-icon-dyn {{ request()->routeIs('my-listings') ? '' : 'transition-colors' }}">inventory_2</span>
                    <span>مزایده‌های من</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('listings.create') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }} rounded-xl transition-colors group" href="{{ route('listings.create') }}">
                    <span class="material-symbols-outlined nav-icon-dyn {{ request()->routeIs('listings.create') ? '' : 'transition-colors' }}">add_circle</span>
                    <span>افزودن مزایده جدید</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('wallet.show') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }} rounded-xl transition-colors group" href="{{ route('wallet.show') }}">
                    <span class="material-symbols-outlined nav-icon-dyn {{ request()->routeIs('wallet.show') ? '' : 'transition-colors' }}">account_balance_wallet</span>
                    <span>کیف پول مالی</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('orders.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }} rounded-xl transition-colors group" href="{{ route('orders.index') }}">
                    <span class="material-symbols-outlined nav-icon-dyn {{ request()->routeIs('orders.*') ? '' : 'transition-colors' }}">shopping_bag</span>
                    <span>سفارشات</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('tickets.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }} rounded-xl transition-colors group" href="{{ route('tickets.index') }}">
                    <span class="material-symbols-outlined nav-icon-dyn {{ request()->routeIs('tickets.*') ? '' : 'transition-colors' }}">confirmation_number</span>
                    <span>تیکت‌های پشتیبانی</span>
                    @php
                        $sellerUnread = \App\Models\Ticket::where(function($q){ $q->where('creator_id', auth()->id())->orWhere('recipient_id', auth()->id()); })->whereHas('messages', fn($q) => $q->where('user_id', '!=', auth()->id())->where('is_read', false))->count();
                    @endphp
                    @if($sellerUnread > 0)
                        <span class="bg-gradient-to-r from-rose-500 to-orange-500 text-white text-[10px] px-2 py-0.5 rounded-xl mr-auto font-bold">@persian($sellerUnread)</span>
                    @endif
                </a>
                <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('user.messages.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }} rounded-xl transition-colors group" href="{{ route('user.messages.index') }}">
                    <span class="material-symbols-outlined nav-icon-dyn {{ request()->routeIs('user.messages.*') ? '' : 'transition-colors' }}">campaign</span>
                    <span>پیام‌های مدیریت</span>
                    @php
                        $sellerAdminUnread = \App\Models\AdminMessage::active()->forUser(auth()->user())->whereDoesntHave('readers', fn($q) => $q->where('user_id', auth()->id()))->count();
                    @endphp
                    @if($sellerAdminUnread > 0)
                        <span class="btn-primary-dyn text-white text-[10px] px-2 py-0.5 rounded-xl mr-auto font-bold">@persian($sellerAdminUnread)</span>
                    @endif
                </a>
                @if(auth()->user()->store)
                <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('stores.edit') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }} rounded-xl transition-colors group" href="{{ route('stores.edit') }}">
                    <span class="material-symbols-outlined nav-icon-dyn {{ request()->routeIs('stores.edit') ? '' : 'transition-colors' }}">store</span>
                    <span>تنظیمات فروشگاه</span>
                </a>
                @endif
                
                <div class="pt-4 mt-4 border-t border-surface-200/60">
                    <a class="flex items-center gap-3 px-4 py-3 text-surface-500 nav-hover-dyn rounded-xl font-medium transition-colors group" href="{{ route('home') }}">
                        <span class="material-symbols-outlined nav-icon-dyn transition-colors">home</span>
                        <span>بازگشت به صفحه اصلی</span>
                    </a>
                </div>
            @else
                {{-- Buyer Menu --}}
                <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('dashboard') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }} rounded-xl transition-colors" href="{{ route('dashboard') }}">
                    <span class="material-symbols-outlined nav-icon-dyn">dashboard</span>
                    <span>داشبورد</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('my-bids') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }} rounded-xl transition-colors group" href="{{ route('my-bids') }}">
                    <span class="material-symbols-outlined nav-icon-dyn transition-colors">gavel</span>
                    <span>پیشنهادات من</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('orders.index') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }} rounded-xl transition-colors group" href="{{ route('orders.index') }}">
                    <span class="material-symbols-outlined nav-icon-dyn transition-colors">shopping_bag</span>
                    <span>سفارشات من</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('wallet.show') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }} rounded-xl transition-colors group" href="{{ route('wallet.show') }}">
                    <span class="material-symbols-outlined nav-icon-dyn transition-colors">account_balance_wallet</span>
                    <span>کیف پول</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('tickets.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }} rounded-xl transition-colors group" href="{{ route('tickets.index') }}">
                    <span class="material-symbols-outlined nav-icon-dyn transition-colors">confirmation_number</span>
                    <span>تیکت‌های پشتیبانی</span>
                    @php
                        $buyerUnreadCount = \App\Models\Ticket::where(function($q){ $q->where('creator_id', auth()->id())->orWhere('recipient_id', auth()->id()); })->whereHas('messages', fn($q) => $q->where('user_id', '!=', auth()->id())->where('is_read', false))->count();
                    @endphp
                    @if($buyerUnreadCount > 0)
                        <span class="bg-gradient-to-r from-rose-500 to-orange-500 text-white text-[10px] px-2 py-0.5 rounded-xl mr-auto font-bold">@persian($buyerUnreadCount)</span>
                    @endif
                </a>
                <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('user.messages.*') ? 'nav-active-dyn' : 'text-surface-600 nav-hover-dyn font-medium' }} rounded-xl transition-colors group" href="{{ route('user.messages.index') }}">
                    <span class="material-symbols-outlined nav-icon-dyn transition-colors">campaign</span>
                    <span>پیام‌های مدیریت</span>
                    @php
                        $buyerAdminUnread = \App\Models\AdminMessage::active()->forUser(auth()->user())->whereDoesntHave('readers', fn($q) => $q->where('user_id', auth()->id()))->count();
                    @endphp
                    @if($buyerAdminUnread > 0)
                        <span class="btn-primary-dyn text-white text-[10px] px-2 py-0.5 rounded-xl mr-auto font-bold">@persian($buyerAdminUnread)</span>
                    @endif
                </a>
                
                <div class="pt-4 mt-4 border-t border-surface-200/60">
                    <a class="flex items-center gap-3 px-4 py-3 text-surface-500 nav-hover-dyn rounded-xl font-medium transition-colors group" href="{{ route('home') }}">
                        <span class="material-symbols-outlined nav-icon-dyn transition-colors">home</span>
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
                         class="w-7 h-7 rounded-xl object-cover flex-shrink-0 border border-surface-200/60">
                @else
                    <span class="material-symbols-outlined nav-icon-dyn transition-colors">manage_accounts</span>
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
                <!-- Hamburger - mobile only -->
                <button onclick="openSidebar()" class="p-2 text-surface-500 hover:bg-surface-100 rounded-xl lg:hidden transition-colors">
                    <span class="material-symbols-outlined">menu</span>
                </button>
                <div class="hidden lg:block">
                    <h2 class="text-xl font-bold text-surface-900">{{ $pageTitle ?? 'داشبورد' }}</h2>
                    <p class="text-sm text-surface-500">خوش آمدید، {{ auth()->user()->name }} عزیز</p>
                </div>
                <div class="lg:hidden">
                    <h2 class="text-base font-bold text-surface-900">{{ $pageTitle ?? 'داشبورد' }}</h2>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <div class="dropdown" id="notificationsDropdown">
                    <button onclick="toggleDropdown('notificationsDropdown')" class="relative p-2.5 text-surface-500 hover:text-primary-dyn nav-hover-dyn rounded-xl transition-all">
                        <span class="material-symbols-outlined">notifications</span>
                        @php
                            $unreadNotifications = auth()->user()->notifications()->where('is_read', false)->get();
                            $unreadCount = $unreadNotifications->count();
                        @endphp
                        @if($unreadCount > 0)
                        <span class="absolute top-1.5 right-1.5 w-2.5 h-2.5 bg-gradient-to-r from-rose-500 to-orange-500 rounded-full ring-2 ring-white"></span>
                        @endif
                    </button>
                    
                    <div class="dropdown-menu">
                        <div class="p-4 border-b border-surface-100 flex items-center justify-between">
                            <h3 class="font-bold text-surface-900">اعلان‌ها</h3>
                            @if($unreadCount > 0)
                            <span class="bg-gradient-to-r from-rose-500 to-orange-500 text-white text-[10px] px-2 py-0.5 rounded-xl font-bold">@persian($unreadCount) جدید</span>
                            @endif
                        </div>
                        <div class="max-h-80 overflow-y-auto">
                            @php
                                $allNotifications = auth()->user()->notifications()->orderBy('created_at', 'desc')->limit(10)->get();
                            @endphp
                            @forelse($allNotifications as $notification)
                                @php
                                    $notifLink = $notification->link ?? '#';
                                    if ($notifLink !== '#' && (str_starts_with($notifLink, 'http://') || str_starts_with($notifLink, 'https://'))) {
                                        $parsed = parse_url($notifLink);
                                        $notifLink = ($parsed['path'] ?? '/') . (isset($parsed['query']) ? '?' . $parsed['query'] : '');
                                    }
                                @endphp
                                <a href="{{ $notifLink }}" class="block p-4 hover:bg-surface-50 transition-colors border-b border-surface-100/60 {{ !$notification->is_read ? 'bg-primary-dyn-8' : '' }}">
                                    <div class="flex items-start gap-3">
                                        <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-{{ $notification->color }}-50 to-{{ $notification->color }}-100/60 flex items-center justify-center shrink-0 border border-{{ $notification->color }}-100/40">
                                            <span class="material-symbols-outlined text-{{ $notification->color }}-600 text-xl">{{ $notification->icon ?? 'notifications' }}</span>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-semibold text-surface-900">{{ $notification->title }}</p>
                                            <p class="text-xs text-surface-500 mt-1 line-clamp-2">{{ $notification->message }}</p>
                                            <p class="text-xs text-surface-400 mt-1.5">{{ $notification->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <div class="p-8 text-center">
                                    <span class="material-symbols-outlined text-surface-300 text-4xl">notifications_off</span>
                                    <p class="text-surface-500 text-sm mt-2">اعلانی وجود ندارد</p>
                                </div>
                            @endforelse
                        </div>
                        @if($allNotifications->count() > 0)
                        <div class="p-3 border-t border-surface-100">
                            <a href="{{ route('user.notifications.index') }}" class="block text-center text-sm link-primary-dyn font-semibold">
                                مشاهده همه اعلان‌ها
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
                
                <div class="relative flex-shrink-0" x-data="{ open: false }" style="z-index: 99999;">
                    <button @click="open = !open"
                            class="flex items-center gap-2 pr-3 border-r border-surface-200/60 mr-2 focus:outline-none">
                        <div class="text-left hidden sm:block">
                            <p class="text-sm font-bold text-surface-900 leading-tight">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-surface-500">{{ auth()->user()->canSell() ? 'فروشنده' : 'خریدار' }}</p>
                        </div>
                        <div class="rounded-xl overflow-hidden flex-shrink-0 border-2 border-surface-200/60 hover:border-primary-dyn transition-colors" style="width:36px;height:36px;min-width:36px;min-height:36px;">
                            @if(auth()->user()->avatar)
                                <img src="{{ url('storage/'.auth()->user()->avatar) }}"
                                     class="w-full h-full object-cover"
                                     alt="{{ auth()->user()->name }}">
                            @else
                                <div class="w-full h-full btn-primary-dyn flex items-center justify-center text-white font-bold text-sm">
                                    {{ mb_substr(auth()->user()->name, 0, 1) }}
                                </div>
                            @endif
                        </div>
                        <span class="material-symbols-outlined text-surface-400 text-base hidden sm:block transition-transform duration-200" :class="open ? 'rotate-180' : ''">expand_more</span>
                    </button>
                    <div x-show="open" @click.away="open = false" x-transition
                         class="absolute left-0 mt-2 w-56 bg-white/95 backdrop-blur-xl rounded-3xl shadow-xl-premium border border-surface-200/60 overflow-hidden" style="z-index: 99999;">
                        <a href="{{ route('profile.edit') }}"
                           class="flex items-center gap-3 px-4 py-3.5 hover:bg-surface-50 border-b border-surface-100 transition-colors">
                            <div class="rounded-xl overflow-hidden flex-shrink-0 border border-surface-200/60" style="width:36px;height:36px;min-width:36px;min-height:36px;">
                                @if(auth()->user()->avatar)
                                    <img src="{{ url('storage/'.auth()->user()->avatar) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full btn-primary-dyn flex items-center justify-center text-white font-bold text-sm">
                                        {{ mb_substr(auth()->user()->name, 0, 1) }}
                                    </div>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-surface-900 truncate">{{ auth()->user()->name }}</p>
                                <p class="text-xs link-primary-dyn">ویرایش پروفایل</p>
                            </div>
                        </a>
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 px-4 py-3 text-sm text-surface-700 hover:bg-surface-50 transition-colors">
                            <span class="material-symbols-outlined text-base text-surface-400">dashboard</span>
                            داشبورد
                        </a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="flex items-center gap-2 w-full text-right px-4 py-3 text-sm text-rose-500 hover:bg-rose-50 transition-colors">
                                <span class="material-symbols-outlined text-base">logout</span>
                                خروج
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <div id="main-content" class="flex-1 overflow-y-auto p-4 sm:p-8" style="padding-bottom: max(5rem, env(safe-area-inset-bottom, 5rem));">

            <x-verification-banner />

            {{ $slot }}
        </div>
    </main>

    <script>
        function toggleDropdown(id) {
            const dropdown = document.getElementById(id);
            dropdown.classList.toggle('active');
            
            // Close other dropdowns
            document.querySelectorAll('.dropdown').forEach(d => {
                if (d.id !== id) d.classList.remove('active');
            });
        }
        
        // Close dropdowns when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.dropdown')) {
                document.querySelectorAll('.dropdown').forEach(d => d.classList.remove('active'));
            }
        });
    </script>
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
    {{ $scripts ?? '' }}
</body>
</html>
