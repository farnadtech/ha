<!DOCTYPE html>
<html dir="rtl" lang="fa">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $siteName = \App\Models\SiteSetting::get('site_name', config('app.name'));
        $siteFavicon = \App\Models\SiteSetting::get('site_favicon', '');
        $faviconUrl = $siteFavicon ? rtrim(config('app.url'), '/') . '/storage/' . $siteFavicon : '';
    @endphp
    @if($faviconUrl)
    <link rel="icon" type="image/png" href="{{ $faviconUrl }}">
    <link rel="shortcut icon" href="{{ $faviconUrl }}">
    @endif
    <title>داشبورد خریدار - {{ $siteName }}</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet"/>
    <link href="{{ asset('css/vazirmatn-local.css') }}" rel="stylesheet"/>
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
    </style>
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
            background: white;
            border-radius: 0.75rem;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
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
                width: 320px;
                max-width: 320px;
                margin-top: 0.5rem;
            }
        }
        .dropdown.active .dropdown-menu {
            display: block;
        }
    </style>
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
    <style>
        @media (max-width: 1023px) {
            #app-sidebar { transform: translateX(100%); transition: transform 0.3s ease; }
            #app-sidebar.sidebar-open { transform: translateX(0); }
        }
        @media (min-width: 1024px) {
            #app-sidebar { transform: translateX(0) !important; }
            #sidebar-overlay { display: none !important; }
        }
    </style>
</head>
<body class="bg-background-light text-[#0d121b] antialiased min-h-screen flex overflow-hidden">
    <!-- Mobile Overlay -->
    <div id="sidebar-overlay" onclick="closeSidebar()"
         class="hidden fixed inset-0 bg-black/50 z-40"></div>

    <!-- Sidebar -->
    <aside id="app-sidebar"
           class="w-64 border-l border-gray-200 flex flex-col h-screen fixed right-0 top-0 z-50 lg:z-30"
           style="background:{{ \App\Models\SiteSetting::get('theme_dashboard_sidebar_bg', '#ffffff') }};">
        <!-- Close button on mobile -->
        <button onclick="closeSidebar()" class="absolute top-4 left-4 p-1.5 text-gray-400 hover:text-gray-600 lg:hidden">
            <span class="material-symbols-outlined">close</span>
        </button>
        <div class="h-20 flex items-center gap-3 px-6 border-b border-gray-100">
            @php
                $bLogo = \App\Models\SiteSetting::get('theme_dashboard_logo', '');
                $bText = \App\Models\SiteSetting::get('theme_dashboard_logo_text', 'حراجآنلاین');
                $bIcon = \App\Models\SiteSetting::get('theme_dashboard_logo_icon', 'storefront');
            @endphp
            @if($bLogo)
                <img src="{{ url('storage/'.$bLogo) }}" class="h-10 w-auto object-contain" alt="{{ $bText }}">
            @else
                <div class="w-10 h-10 bg-primary/10 rounded-xl flex items-center justify-center text-primary">
                    <span class="material-symbols-outlined text-2xl">{{ $bIcon }}</span>
                </div>
            @endif
            <h1 class="text-xl font-black tracking-tight text-[#0d121b]">{{ $bText }}</h1>
        </div>
        
        <nav class="flex-1 overflow-y-auto py-6 px-4 space-y-1">
            <a class="flex items-center gap-3 px-4 py-3 text-primary bg-primary/5 rounded-xl font-bold transition-colors" href="{{ route('dashboard') }}">
                <span class="material-symbols-outlined">dashboard</span>
                <span>داشبورد</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:text-primary hover:bg-gray-50 rounded-xl font-medium transition-colors group" href="{{ route('my-bids') }}">
                <span class="material-symbols-outlined group-hover:text-primary transition-colors">gavel</span>
                <span>پیشنهادات من</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:text-primary hover:bg-gray-50 rounded-xl font-medium transition-colors group" href="{{ route('orders.index') }}">
                <span class="material-symbols-outlined group-hover:text-primary transition-colors">shopping_bag</span>
                <span>سفارشات من</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:text-primary hover:bg-gray-50 rounded-xl font-medium transition-colors group" href="{{ route('wallet.show') }}">
                <span class="material-symbols-outlined group-hover:text-primary transition-colors">account_balance_wallet</span>
                <span>کیف پول</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:text-primary hover:bg-gray-50 rounded-xl font-medium transition-colors group" href="{{ route('tickets.index') }}">
                <span class="material-symbols-outlined group-hover:text-primary transition-colors">confirmation_number</span>
                <span>تیکت‌های پشتیبانی</span>
                @php
                    $buyerDashUnread = \App\Models\Ticket::where(function($q){ $q->where('creator_id', auth()->id())->orWhere('recipient_id', auth()->id()); })->whereHas('messages', fn($q) => $q->where('user_id', '!=', auth()->id())->where('is_read', false))->count();
                @endphp
                @if($buyerDashUnread > 0)
                    <span class="bg-red-500 text-white text-[10px] px-1.5 py-0.5 rounded-full mr-auto">{{ $buyerDashUnread }}</span>
                @endif
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:text-primary hover:bg-gray-50 rounded-xl font-medium transition-colors group" href="{{ route('user.messages.index') }}">
                <span class="material-symbols-outlined group-hover:text-primary transition-colors">campaign</span>
                <span>پیام‌های مدیریت</span>
                @php
                    $buyerMsgUnread = \App\Models\AdminMessage::active()->forUser(auth()->user())->whereDoesntHave('readers', fn($q) => $q->where('user_id', auth()->id()))->count();
                @endphp
                @if($buyerMsgUnread > 0)
                    <span class="bg-blue-500 text-white text-[10px] px-1.5 py-0.5 rounded-full mr-auto">{{ $buyerMsgUnread }}</span>
                @endif
            </a>
            
            <div class="pt-4 mt-4 border-t border-gray-200">
                <a class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:text-primary hover:bg-gray-50 rounded-xl font-medium transition-colors group" href="{{ route('home') }}">
                    <span class="material-symbols-outlined group-hover:text-primary transition-colors">home</span>
                    <span>بازگشت به صفحه اصلی</span>
                </a>
            </div>
            
            @if(in_array(auth()->user()->seller_status, ['none', 'rejected']))
            <div class="pt-4 border-t border-gray-200">
                @if(auth()->user()->seller_status === 'rejected')
                    <div class="mb-2 px-3 py-2 bg-red-50 border border-red-200 rounded-xl text-xs text-red-700">
                        <p class="font-bold mb-0.5">درخواست فروشندگی شما رد شد:</p>
                        <p>{{ auth()->user()->seller_rejection_reason ?? 'اطلاعات کافی نبود' }}</p>
                    </div>
                @endif
                <a class="flex items-center gap-3 px-4 py-3 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-xl font-bold hover:from-green-600 hover:to-emerald-700 transition-all shadow-md" href="{{ route('seller-request.create') }}">
                    <span class="material-symbols-outlined">store</span>
                    <span>{{ auth()->user()->seller_status === 'rejected' ? 'درخواست مجدد' : 'فروشنده شوید' }}</span>
                </a>
            </div>
            @elseif(auth()->user()->seller_status === 'pending')
            <div class="pt-4 border-t border-gray-200">
                <a class="flex items-center gap-3 px-4 py-3 bg-amber-50 border border-amber-200 text-amber-700 rounded-xl font-bold" href="{{ route('seller-request.status') }}">
                    <span class="material-symbols-outlined">hourglass_top</span>
                    <span>درخواست فروشندگی شما در حال بررسی می باشد</span>
                </a>
            </div>
            @endif
        </nav>
        
        <div class="p-4 border-t border-gray-100 space-y-1">
            <a href="{{ route('profile.edit') }}"
               class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('profile.*') ? 'text-primary bg-primary/5 font-bold' : 'text-gray-600 hover:text-primary hover:bg-gray-50 font-medium' }} rounded-xl transition-colors group">
                @if(auth()->user()->avatar)
                    <img src="{{ url('storage/'.auth()->user()->avatar) }}"
                         class="rounded-full object-cover flex-shrink-0" style="width:20px;height:20px;">
                @else
                    <span class="material-symbols-outlined group-hover:text-primary transition-colors">manage_accounts</span>
                @endif
                <span>ویرایش پروفایل</span>
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex items-center gap-3 w-full px-4 py-3 text-red-500 hover:bg-red-50 rounded-xl font-medium transition-colors">
                    <span class="material-symbols-outlined">logout</span>
                    <span>خروج از حساب</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 lg:mr-64 flex flex-col h-screen overflow-hidden relative w-full">
        <!-- Header -->
        <header class="h-20 bg-white border-b border-gray-200 flex items-center justify-between px-4 sm:px-8 shrink-0">
            <div class="flex items-center gap-3">
                <button onclick="openSidebar()" class="p-2 text-gray-500 hover:bg-gray-100 rounded-lg lg:hidden">
                    <span class="material-symbols-outlined">menu</span>
                </button>
                <div class="hidden lg:block">
                    <h2 class="text-xl font-bold text-gray-800">داشبورد خریدار</h2>
                    <p class="text-sm text-gray-500">خوش آمدید، {{ auth()->user()->name }} عزیز</p>
                </div>
                <div class="lg:hidden">
                    <h2 class="text-base font-bold text-gray-800">داشبورد</h2>
                </div>
            </div>
            
            <div class="flex items-center gap-4">
                <div class="dropdown" id="notificationsDropdown">
                    <button onclick="toggleDropdown('notificationsDropdown')" class="relative p-2 text-gray-600 hover:text-primary hover:bg-gray-50 rounded-lg transition-colors">
                        <span class="material-symbols-outlined">notifications</span>
                        @php
                            $unreadNotifications = auth()->user()->notifications()->where('is_read', false)->get();
                            $unreadCount = $unreadNotifications->count();
                        @endphp
                        @if($unreadCount > 0)
                        <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                        @endif
                    </button>
                    
                    <div class="dropdown-menu">
                        <div class="p-4 border-b border-gray-100 flex items-center justify-between">
                            <h3 class="font-bold text-gray-900">اعلان‌ها</h3>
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
                                <a href="{{ $notifLink }}" class="block p-4 hover:bg-gray-50 transition-colors border-b border-gray-50 {{ !$notification->is_read ? 'bg-blue-50' : '' }}">
                                    <div class="flex items-start gap-3">
                                        <div class="w-10 h-10 rounded-full bg-{{ $notification->color }}-100 flex items-center justify-center shrink-0">
                                            <span class="material-symbols-outlined text-{{ $notification->color }}-600 text-xl">{{ $notification->icon ?? 'notifications' }}</span>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-gray-900">{{ $notification->title }}</p>
                                            <p class="text-xs text-gray-500 mt-1">{{ $notification->message }}</p>
                                            <p class="text-xs text-gray-400 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <div class="p-8 text-center">
                                    <span class="material-symbols-outlined text-gray-300 text-4xl">notifications_off</span>
                                    <p class="text-gray-500 text-sm mt-2">اعلانی وجود ندارد</p>
                                </div>
                            @endforelse
                        </div>
                        @if($allNotifications->count() > 0)
                        <div class="p-3 border-t border-gray-100">
                            <a href="{{ route('user.notifications.index') }}" class="block text-center text-sm text-primary hover:text-blue-700 font-medium">
                                مشاهده همه اعلان‌ها
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
                
                <div class="relative flex-shrink-0" x-data="{ open: false }">
                    <button @click="open = !open"
                            class="flex items-center gap-2 pr-3 border-r border-gray-200 mr-2 focus:outline-none">
                        <div class="text-left hidden sm:block">
                            <p class="text-sm font-bold text-gray-900 leading-tight">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-gray-500">خریدار</p>
                        </div>
                        <div class="rounded-full overflow-hidden flex-shrink-0 border-2 border-gray-200 hover:border-primary transition-colors" style="width:32px;height:32px;min-width:32px;min-height:32px;">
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
                        <span class="material-symbols-outlined text-gray-400 text-base hidden sm:block" :class="open ? 'rotate-180' : ''">expand_more</span>
                    </button>
                    <div x-show="open" @click.away="open = false" x-transition
                         class="absolute left-0 mt-2 w-52 bg-white rounded-xl shadow-xl border border-gray-100 z-50 overflow-hidden">
                        <a href="{{ route('profile.edit') }}"
                           class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 border-b border-gray-100 transition-colors">
                            <div class="rounded-full overflow-hidden flex-shrink-0 border border-gray-200" style="width:32px;height:32px;min-width:32px;min-height:32px;">
                                @if(auth()->user()->avatar)
                                    <img src="{{ url('storage/'.auth()->user()->avatar) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-primary/10 flex items-center justify-center text-primary font-bold text-sm">
                                        {{ mb_substr(auth()->user()->name, 0, 1) }}
                                    </div>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-gray-800 truncate">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-primary">ویرایش پروفایل</p>
                            </div>
                        </a>
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                            <span class="material-symbols-outlined text-base text-gray-400">dashboard</span>
                            داشبورد
                        </a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="flex items-center gap-2 w-full text-right px-4 py-2.5 text-sm text-red-500 hover:bg-red-50 transition-colors">
                                <span class="material-symbols-outlined text-base">logout</span>
                                خروج
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Dashboard Content -->
        <div class="flex-1 overflow-y-auto p-4 sm:p-8">
            <x-verification-banner />
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Active Bids -->
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-2xl p-6 shadow-lg">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                            <span class="material-symbols-outlined text-3xl">gavel</span>
                        </div>
                        <span class="text-3xl font-black">{{ \App\Services\PersianNumberService::convertToPersian($activeBidsCount ?? 0) }}</span>
                    </div>
                    <h3 class="text-sm font-medium opacity-90">پیشنهادات فعال</h3>
                    <p class="text-xs opacity-75 mt-1">مزایده‌هایی که شرکت کرده‌اید</p>
                </div>

                <!-- Won Auctions -->
                <div class="bg-gradient-to-br from-green-500 to-emerald-600 text-white rounded-2xl p-6 shadow-lg">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                            <span class="material-symbols-outlined text-3xl">emoji_events</span>
                        </div>
                        <span class="text-3xl font-black">{{ \App\Services\PersianNumberService::convertToPersian($wonAuctionsCount ?? 0) }}</span>
                    </div>
                    <h3 class="text-sm font-medium opacity-90">مزایده‌های برنده شده</h3>
                    <p class="text-xs opacity-75 mt-1">تعداد مزایده‌های موفق</p>
                </div>

                <!-- Total Orders -->
                <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-2xl p-6 shadow-lg">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                            <span class="material-symbols-outlined text-3xl">shopping_bag</span>
                        </div>
                        <span class="text-3xl font-black">{{ \App\Services\PersianNumberService::convertToPersian($totalOrdersCount ?? 0) }}</span>
                    </div>
                    <h3 class="text-sm font-medium opacity-90">کل سفارشات</h3>
                    <p class="text-xs opacity-75 mt-1">تعداد کل خریدها</p>
                </div>

                <!-- Wallet Balance -->
                <div class="bg-gradient-to-br from-amber-500 to-orange-600 text-white rounded-2xl p-6 shadow-lg">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                            <span class="material-symbols-outlined text-3xl">account_balance_wallet</span>
                        </div>
                        <span class="text-2xl font-black">{{ \App\Services\PersianNumberService::convertToPersian(number_format(auth()->user()->wallet->balance ?? 0)) }}</span>
                    </div>
                    <h3 class="text-sm font-medium opacity-90">موجودی کیف پول</h3>
                    <p class="text-xs opacity-75 mt-1">تومان</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left Column -->
                <div class="lg:col-span-2 space-y-8">
                    <!-- Active Auctions -->
                    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">مزایده‌های فعال من</h3>
                                <p class="text-sm text-gray-500 mt-1">مزایده‌هایی که در آن‌ها شرکت کرده‌اید</p>
                            </div>
                            <a href="{{ route('listings.index') }}" class="text-sm font-medium text-primary hover:text-blue-700 flex items-center gap-1">
                                <span>مشاهده همه</span>
                                <span class="material-symbols-outlined text-lg">arrow_back</span>
                            </a>
                        </div>
                        <div class="p-6">
                            @forelse($myActiveBids ?? [] as $bid)
                                <div class="flex items-center gap-4 p-4 hover:bg-gray-50 rounded-xl transition-colors mb-4 last:mb-0">
                                    <img src="{{ $bid->listing->images->first()?->url ?? '/images/placeholder.jpg' }}" 
                                         alt="{{ $bid->listing->title }}" 
                                         class="w-20 h-20 object-cover rounded-lg">
                                    <div class="flex-1 min-w-0">
                                        <h4 class="font-bold text-gray-900 truncate">{{ $bid->listing->title }}</h4>
                                        <p class="text-sm text-gray-500 mt-1">پیشنهاد شما: {{ \App\Services\PersianNumberService::convertToPersian(number_format($bid->amount)) }} تومان</p>
                                        <p class="text-xs text-gray-400 mt-1">{{ $bid->created_at->diffForHumans() }}</p>
                                    </div>
                                    <a href="{{ route('listings.show', $bid->listing) }}" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium">
                                        مشاهده
                                    </a>
                                </div>
                            @empty
                                <div class="text-center py-12">
                                    <span class="material-symbols-outlined text-gray-300 text-6xl">gavel</span>
                                    <p class="text-gray-500 mt-4">هنوز در هیچ مزایده‌ای شرکت نکرده‌اید</p>
                                    <a href="{{ route('listings.index') }}" class="inline-block mt-4 px-6 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 transition-colors">
                                        مشاهده مزایده‌ها
                                    </a>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Recent Orders -->
                    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">سفارشات اخیر</h3>
                                <p class="text-sm text-gray-500 mt-1">آخرین خریدهای شما</p>
                            </div>
                            <a href="{{ route('orders.index') }}" class="text-sm font-medium text-primary hover:text-blue-700 flex items-center gap-1">
                                <span>مشاهده همه</span>
                                <span class="material-symbols-outlined text-lg">arrow_back</span>
                            </a>
                        </div>
                        <div class="p-6">
                            @forelse($recentOrders ?? [] as $order)
                                <div class="flex items-center gap-4 p-4 hover:bg-gray-50 rounded-xl transition-colors mb-4 last:mb-0">
                                    <div class="w-12 h-12 rounded-full bg-{{ $order->status === 'completed' ? 'green' : ($order->status === 'pending' ? 'yellow' : 'gray') }}-100 flex items-center justify-center">
                                        <span class="material-symbols-outlined text-{{ $order->status === 'completed' ? 'green' : ($order->status === 'pending' ? 'yellow' : 'gray') }}-600">shopping_bag</span>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h4 class="font-bold text-gray-900">سفارش #{{ \App\Services\PersianNumberService::convertToPersian($order->id) }}</h4>
                                        <p class="text-sm text-gray-500 mt-1">{{ \App\Services\PersianNumberService::convertToPersian(number_format($order->total ?? $order->total_amount ?? 0)) }} تومان</p>
                                        <p class="text-xs text-gray-400 mt-1">{{ $order->created_at->diffForHumans() }}</p>
                                    </div>
                                    <a href="{{ route('orders.show', $order) }}" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors text-sm font-medium">
                                        جزئیات
                                    </a>
                                </div>
                            @empty
                                <div class="text-center py-12">
                                    <span class="material-symbols-outlined text-gray-300 text-6xl">shopping_bag</span>
                                    <p class="text-gray-500 mt-4">هنوز سفارشی ثبت نکرده‌اید</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="space-y-8">

                </div>
            </div>
        </div>
    </main>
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
</body>
</html>
