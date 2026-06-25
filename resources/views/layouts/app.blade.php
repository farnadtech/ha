<!DOCTYPE html>
<html dir="rtl" lang="fa">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $siteName = \App\Models\SiteSetting::get('site_name', 'حراجیو');
        $siteTagline = \App\Models\SiteSetting::get('site_tagline', '');
        $siteDescription = \App\Models\SiteSetting::get('site_description', '');
        $siteFavicon = \App\Models\SiteSetting::get('site_favicon', '');
        $faviconUrl = $siteFavicon ? rtrim(config('app.url'), '/') . '/storage/' . $siteFavicon : '';
        $colorPrimary = \App\Models\SiteSetting::get('color_primary', '#135bec');
        $colorPrimaryHover = \App\Models\SiteSetting::get('color_primary_hover', '#0e4bc7');
        $colorSecondary = \App\Models\SiteSetting::get('color_secondary', '#f97316');
        $colorBg = \App\Models\SiteSetting::get('color_bg', '#f1f3f7');
        $colorText = \App\Models\SiteSetting::get('color_text', '#0d121b');
        $titleSuffix = $siteTagline ? ' | ' . $siteName . ' - ' . $siteTagline : ' | ' . $siteName;
    @endphp
    @if($faviconUrl)
    <link rel="icon" type="image/png" href="{{ $faviconUrl }}">
    <link rel="shortcut icon" href="{{ $faviconUrl }}">
    @endif
    <title>@yield('title', $siteName){{ $titleSuffix }}</title>
    <meta name="description" content="@yield('meta_description', $siteDescription)">
    <meta property="og:title" content="@yield('title', $siteName){{ $titleSuffix }}">
    <meta property="og:description" content="@yield('meta_description', $siteDescription)">
    <meta property="og:site_name" content="{{ $siteName }}">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet"/>
    <link href="{{ asset('css/vazirmatn-local.css') }}" rel="stylesheet"/>
    <link href="{{ asset('css/material-symbols-local.css') }}" rel="stylesheet"/>
    <link href="{{ asset('css/select-fix.css') }}" rel="stylesheet"/>
    <style>
    :root {
        --color-primary: {{ $colorPrimary }};
        --color-primary-hover: {{ $colorPrimaryHover }};
        --color-primary-rgb: {{ hexdec(substr($colorPrimary, 1, 2)) }}, {{ hexdec(substr($colorPrimary, 3, 2)) }}, {{ hexdec(substr($colorPrimary, 5, 2)) }};
        --color-secondary: {{ $colorSecondary }};
        --color-bg: {{ $colorBg }};
        --color-text: {{ $colorText }};
    }
    /* Dynamic utility classes */
    .btn-primary-dyn { background: linear-gradient(135deg, var(--color-primary), var(--color-primary-hover)); color: #fff; transition: all 0.2s; }
    .btn-primary-dyn:hover { box-shadow: 0 4px 15px rgba(var(--color-primary-rgb), 0.35); transform: translateY(-1px); }
    .focus-ring-primary:focus { outline: none; box-shadow: 0 0 0 3px rgba(var(--color-primary-rgb), 0.2); border-color: var(--color-primary); }
    .link-primary-dyn { color: var(--color-primary); } .link-primary-dyn:hover { color: var(--color-primary-hover); }
    .bg-primary-dyn-8 { background-color: rgba(var(--color-primary-rgb), 0.08); }
    .bg-primary-dyn-10 { background-color: rgba(var(--color-primary-rgb), 0.10); }
    .border-primary-dyn-15 { border-color: rgba(var(--color-primary-rgb), 0.15); }
    .text-primary-dyn { color: var(--color-primary); }
    .text-primary-dyn-hover:hover { color: var(--color-primary-hover); }
    .nav-active-dyn { background: linear-gradient(135deg, var(--color-primary), var(--color-primary-hover)); color: #fff; }
    .nav-hover-dyn:hover { background-color: rgba(var(--color-primary-rgb), 0.08); color: var(--color-primary); }
    .nav-icon-dyn { color: var(--color-primary); }
    .border-primary-dyn { border-color: var(--color-primary) !important; }
    .text-primary { color: var(--color-primary) !important; }
    .bg-primary { background-color: var(--color-primary) !important; }
    .border-primary { border-color: var(--color-primary) !important; }
    .bg-primary\/10 { background-color: color-mix(in srgb, var(--color-primary) 10%, transparent) !important; }
    .bg-primary\/5 { background-color: color-mix(in srgb, var(--color-primary) 5%, transparent) !important; }
    .border-primary\/20 { border-color: color-mix(in srgb, var(--color-primary) 20%, transparent) !important; }
    .text-secondary { color: var(--color-secondary) !important; }
    .bg-secondary { background-color: var(--color-secondary) !important; }
    .bg-secondary\/10 { background-color: color-mix(in srgb, var(--color-secondary) 10%, transparent) !important; }
    .hover\:bg-primary-hover:hover { background-color: var(--color-primary-hover) !important; }
    /* hover:bg-primary override برای CSS variable */
    .hover\:bg-primary:hover { background-color: var(--color-primary) !important; }
    /* آیکون‌های دسته‌بندی - رنگ سفید در hover */
    .group:hover .group-hover\:text-white { color: #ffffff !important; }
    .group:hover .group-hover\:bg-primary { background-color: var(--color-primary) !important; }
    /* ویجت دسته‌بندی - پیش‌فرض رنگ primary، hover رنگ primary-hover */
    .cat-icon-wrap { background-color: var(--color-primary); }
    .group:hover .cat-icon-wrap { background-color: var(--color-primary-hover) !important; }
    .focus\:border-primary:focus { border-color: var(--color-primary) !important; }
    .focus\:ring-primary\/20:focus { --tw-ring-color: color-mix(in srgb, var(--color-primary) 20%, transparent) !important; }
    .shadow-blue-500\/30 { box-shadow: 0 4px 14px color-mix(in srgb, var(--color-primary) 30%, transparent) !important; }
    body { color: var(--color-text); }
    .bg-background-light { background-color: var(--color-bg) !important; }
    [x-cloak] { display: none !important; }
    /* Premium scrollbar */
    ::-webkit-scrollbar { width: 6px; height: 6px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 999px; }
    ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    /* Premium header glass effect */
    .premium-header {
        backdrop-filter: blur(20px) saturate(180%);
        -webkit-backdrop-filter: blur(20px) saturate(180%);
    }
    
    /* Pulse animation for discount icon */
    @keyframes pulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.8; transform: scale(1.1); }
    }
    
    /* Nav pill hover effects */
    .nav-pill {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .nav-pill:hover {
        box-shadow: 0 8px 24px rgba(var(--color-primary-rgb), 0.35);
        transform: translateY(-2px) scale(1.02);
    }
    .nav-pill:active {
        transform: translateY(0) scale(0.98);
    }
    
    /* Dropdown item hover effects */
    .nav-dropdown-item {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .nav-dropdown-item:hover {
        box-shadow: 0 4px 16px rgba(var(--color-primary-rgb), 0.28);
        transform: translateX(-2px) scale(1.01);
    }
    .nav-dropdown-item:active {
        transform: translateX(0) scale(0.99);
    }
    </style>
    
    <style>
        body {
            font-family: 'Vazirmatn', 'Manrope', sans-serif;
        }
        /* Custom scrollbar for horizontal categories */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        /* Slow spin animation for hourglass */
        @keyframes spin-slow {
            from {
                transform: rotate(0deg);
            }
            to {
                transform: rotate(360deg);
            }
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
        select:not(.no-arrow) {
            background-color: white !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3E%3C/svg%3E") !important;
            background-repeat: no-repeat !important;
            background-position: left 0.5rem center !important;
            background-size: 1.5em 1.5em !important;
            padding-left: 2.5rem !important;
            padding-right: 0.75rem !important;
        }
    </style>
    
    @livewireStyles
    <style>
    [wire\:loading],[wire\:loading\.delay],[wire\:loading\.inline-block],[wire\:loading\.inline],[wire\:loading\.block],[wire\:loading\.flex],[wire\:loading\.table],[wire\:loading\.grid],[wire\:loading\.inline-flex]{display:none}
    [wire\:offline]{display:none}
    [wire\:dirty]:not(textarea):not(input):not(select){display:none}
    </style>
    <style>
    @media (max-width: 767px) {
        footer .grid > div { text-align: center !important; }
        footer .grid > div a.inline-flex { justify-content: center; }
        footer .grid > div .flex { justify-content: center; }
    }
    </style>
    @stack('styles')
</head>
<body class="bg-surface-50 text-surface-800 antialiased min-h-[100dvh] flex flex-col">
    @php
        $thBg     = \App\Models\SiteSetting::get('theme_header_bg', '#ffffff');
        $thHeight = \App\Models\SiteSetting::get('theme_header_height', '80');
        $thSticky = \App\Models\SiteSetting::get('theme_header_sticky', '1');
        $thLogo   = \App\Models\SiteSetting::get('theme_header_logo', '');
        $thText   = \App\Models\SiteSetting::get('theme_header_logo_text', $siteName);
        $thIcon   = \App\Models\SiteSetting::get('theme_header_logo_icon', 'gavel');
        $thLogoSz = max(20, (int)\App\Models\SiteSetting::get('theme_header_logo_size', '40'));
        $thSearch = \App\Models\SiteSetting::get('theme_header_show_search', '1');
        $thCats   = \App\Models\SiteSetting::get('theme_header_show_cats', '1');
        $thDiscount     = \App\Models\SiteSetting::get('theme_header_show_discount', '1');
        $thDiscountText = \App\Models\SiteSetting::get('theme_header_discount_text', 'تخفیف‌های ویژه');
        $thDiscountUrl  = \App\Models\SiteSetting::get('theme_header_discount_url', '') ?: route('listings.index', ['sort' => 'most_bids']);
        $thNavRaw = \App\Models\SiteSetting::get('theme_header_nav_links', '[]');
        $thNav    = is_array($thNavRaw) ? $thNavRaw : (json_decode($thNavRaw, true) ?? []);
        $thTextColor = \App\Models\SiteSetting::get('theme_header_text_color', '#0d121b');
    @endphp
    <!-- Sticky Header -->
    <header class="{{ $thSticky ? 'sticky top-0' : '' }} premium-header border-b border-white/40 shadow-soft" style="background:{{ str_contains($thBg, 'fff') || $thBg === '#ffffff' ? 'rgba(255,255,255,0.75)' : $thBg }}; color:{{ $thTextColor }}; z-index: 99998;">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between gap-4" style="height:{{ $thHeight }}px;">
                <!-- Right Side: Logo -->
                <div class="flex items-center gap-3 shrink-0">
                    <a href="{{ route('listings.index') }}" class="flex items-center gap-3 group">
                        @if($thLogo)
                            <img src="{{ rtrim(config('app.url'), '/') . '/storage/' . $thLogo }}" style="height:{{ $thLogoSz }}px;width:auto;object-fit:contain;" alt="{{ $thText }}">
                        @else
                            <div style="width:{{ $thLogoSz }}px;height:{{ $thLogoSz }}px;" class="bg-primary-dyn-8 rounded-2xl flex items-center justify-center text-primary shadow-soft group-hover:shadow-medium transition-shadow duration-300">
                                <span class="material-symbols-outlined" style="font-size:{{ round($thLogoSz*0.6) }}px;">{{ $thIcon }}</span>
                            </div>
                        @endif
                        <h1 class="text-2xl font-black tracking-tight bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 to-violet-600" style="color:{{ $thTextColor }};">{{ $thText }}</h1>
                    </a>
                </div>
                
                <!-- Center: Search Bar (Hidden on mobile, visible on desktop) -->
                @if($thSearch)
                <div class="hidden md:flex flex-1 max-w-2xl px-8">
                    <div class="relative w-full group">
                        <form method="GET" action="{{ route('listings.index') }}" class="relative w-full" id="searchForm">
                            <input name="search" value="{{ request('search') }}" 
                                   class="block w-full h-12 pr-5 pl-14 bg-surface-100/80 border-2 border-transparent rounded-2xl focus:bg-white focus:border-primary/30 focus:shadow-medium focus:ring-0 sm:text-sm transition-all duration-300 text-surface-800 placeholder:text-surface-400" 
                                   placeholder="جستجو در بین هزاران کالا..." 
                                   type="text"
                                   autocomplete="off"
                                   id="searchInput"/>
                            <button type="submit" class="absolute inset-y-1.5 left-1.5 btn-primary-dyn text-white px-5 rounded-xl text-sm font-semibold hover:shadow-medium transition-all duration-200 flex items-center gap-1.5 active:scale-95">
                                <span class="material-symbols-outlined text-lg">search</span>
                                <span class="hidden lg:inline">جستجو</span>
                            </button>
                        </form>
                        
                        <!-- Search Suggestions Dropdown -->
                        <div id="searchSuggestions" class="hidden absolute left-0 right-0 mt-2 bg-white/95 backdrop-blur-xl rounded-3xl shadow-xl-premium z-50 border border-surface-100 overflow-hidden animate-scale-in">
                            <div id="suggestionsList" class="max-h-96 overflow-y-auto">
                                <!-- Suggestions will be populated here -->
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Mobile Search Overlay --}}
                <div id="mobileSearchOverlay" class="hidden fixed inset-0 z-50 bg-black/50" style="display:none!important;" onclick="toggleMobileSearch()"></div>
                <div id="mobileSearchBar" class="hidden fixed left-0 right-0 z-50 bg-white shadow-lg p-3" style="display:none!important; top:64px;">
                    <form method="GET" action="{{ route('listings.index') }}" class="flex gap-2" id="mobileSearchForm">
                        <div class="relative flex-1">
                            <input name="search" value="{{ request('search') }}"
                                   class="w-full h-11 px-4 bg-gray-100 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-primary"
                                   placeholder="جستجو در بین هزاران کالا..."
                                   type="text"
                                   autocomplete="off"
                                   id="mobileSearchInput"/>
                            {{-- Mobile Live Search Suggestions --}}
                            <div id="mobileSuggestions" class="hidden absolute left-0 right-0 top-12 bg-white rounded-xl border border-gray-200 shadow-lg overflow-hidden max-h-80 overflow-y-auto z-10">
                                <div id="mobileSuggestionsList"></div>
                            </div>
                        </div>
                        <button type="submit" class="bg-primary text-white px-4 rounded-xl text-sm font-medium flex items-center gap-1">
                            <span class="material-symbols-outlined text-lg">search</span>
                        </button>
                        <button type="button" onclick="toggleMobileSearch()" class="p-2 text-gray-500 rounded-xl border border-gray-200">
                            <span class="material-symbols-outlined">close</span>
                        </button>
                    </form>
                </div>
                @endif
                
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const searchInput = document.getElementById('searchInput');
                        const searchForm = document.getElementById('searchForm');
                        const suggestionsContainer = document.getElementById('searchSuggestions');
                        const suggestionsList = document.getElementById('suggestionsList');
                        
                        let searchTimeout;
                        let currentFocus = -1;
                        
                        searchInput.addEventListener('input', function() {
                            clearTimeout(searchTimeout);
                            
                            const query = this.value.trim();
                            
                            if (query.length === 0) {
                                suggestionsContainer.classList.add('hidden');
                                currentFocus = -1;
                                return;
                            }
                            
                            if (query.length < 2) {
                                return; // Don't search for less than 2 characters
                            }
                            
                            // Show loading state
                            suggestionsList.innerHTML = `
                                <div class="px-4 py-8 text-center text-gray-400">
                                    <span class="material-symbols-outlined text-4xl mb-2 block animate-spin">progress_activity</span>
                                    <p class="text-sm">در حال جستجو...</p>
                                </div>
                            `;
                            suggestionsContainer.classList.remove('hidden');
                            
                            // Debounce the search
                            searchTimeout = setTimeout(() => {
                                performLiveSearch(query);
                            }, 300); // Wait 300ms after user stops typing
                        });
                        
                        searchInput.addEventListener('keydown', function(e) {
                            if (e.key === 'ArrowDown') {
                                e.preventDefault();
                                currentFocus++;
                                addActive(currentFocus);
                            } else if (e.key === 'ArrowUp') {
                                e.preventDefault();
                                currentFocus--;
                                addActive(currentFocus);
                            } else if (e.key === 'Enter') {
                                const activeItem = document.querySelector('#suggestionsList .autocomplete-active');
                                if (activeItem) {
                                    e.preventDefault();
                                    activeItem.click();
                                }
                                // Otherwise let form submit normally
                            } else if (e.key === 'Escape') {
                                suggestionsContainer.classList.add('hidden');
                                currentFocus = -1;
                            }
                        });
                        
                        function performLiveSearch(query) {
                            // Use Laravel route
                            const apiUrl = '{{ url("/api/listings/search") }}?q=' + encodeURIComponent(query);
                            
                            fetch(apiUrl, {
                                headers: {
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                                },
                                credentials: 'same-origin'
                            })
                            .then(response => {
                                if (!response.ok) {
                                    throw new Error('خطا در جستجو');
                                }
                                return response.json();
                            })
                            .then(data => {
                                displaySuggestions(data);
                            })
                            .catch(error => {
                                console.error('Search error:', error);
                                suggestionsList.innerHTML = `
                                    <div class="px-4 py-8 text-center text-red-500">
                                        <span class="material-symbols-outlined text-4xl mb-2 block">error</span>
                                        <p class="text-sm">خطا در جستجو</p>
                                    </div>
                                `;
                            });
                        }
                        
                        function displaySuggestions(results) {
                            if (!results || results.length === 0) {
                                suggestionsList.innerHTML = `
                                    <div class="px-4 py-8 text-center text-gray-400">
                                        <span class="material-symbols-outlined text-4xl mb-2 block">search_off</span>
                                        <p class="text-sm">نتیجه‌ای یافت نشد</p>
                                    </div>
                                `;
                                return;
                            }
                            
                            suggestionsList.innerHTML = '';
                            
                            results.forEach((result, index) => {
                                const suggestionItem = document.createElement('a');
                                suggestionItem.href = result.url;
                                suggestionItem.className = 'block px-4 py-3 hover:bg-gray-50 border-b border-gray-50 last:border-0 transition-colors';
                                
                                let imageHtml = '';
                                if (result.image_url) {
                                    imageHtml = `<div class="w-12 h-12 rounded-lg bg-gray-100 overflow-hidden flex-shrink-0">
                                                    <img src="${result.image_url}" alt="${result.title}" class="w-full h-full object-cover">
                                                 </div>`;
                                } else {
                                    imageHtml = `<div class="w-12 h-12 rounded-lg bg-gray-200 flex items-center justify-center flex-shrink-0">
                                                    <span class="material-symbols-outlined text-gray-400">image</span>
                                                 </div>`;
                                }
                                
                                const priceText = result.price ? new Intl.NumberFormat('fa-IR').format(result.price) + ' تومان' : 'قیمت تماس';
                                
                                suggestionItem.innerHTML = `
                                    <div class="flex items-center gap-3">
                                        ${imageHtml}
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-gray-900 truncate">${result.title}</p>
                                            <p class="text-xs text-primary font-bold mt-0.5">${priceText}</p>
                                        </div>
                                        <span class="material-symbols-outlined text-gray-400 text-sm">arrow_back</span>
                                    </div>
                                `;
                                
                                suggestionsList.appendChild(suggestionItem);
                            });
                            
                            currentFocus = -1;
                        }
                        
                        function addActive(i) {
                            const items = suggestionsList.getElementsByTagName('a');
                            if (!items || items.length === 0) return false;
                            
                            removeActive(items);
                            
                            if (i >= items.length) currentFocus = 0;
                            if (i < 0) currentFocus = (items.length - 1);
                            
                            if (items[currentFocus]) {
                                items[currentFocus].classList.add('autocomplete-active', 'bg-primary/10');
                                items[currentFocus].scrollIntoView({ block: 'nearest', behavior: 'smooth' });
                            }
                        }
                        
                        function removeActive(items) {
                            for (let i = 0; i < items.length; i++) {
                                items[i].classList.remove('autocomplete-active', 'bg-primary/10');
                            }
                        }
                        
                        // Hide suggestions when clicking outside
                        document.addEventListener('click', function(e) {
                            if (!searchInput.contains(e.target) && !suggestionsContainer.contains(e.target)) {
                                suggestionsContainer.classList.add('hidden');
                                currentFocus = -1;
                            }
                        });
                        
                        // Show suggestions when input is focused and has value
                        searchInput.addEventListener('focus', function() {
                            if (this.value.trim().length >= 2 && suggestionsList.children.length > 0) {
                                suggestionsContainer.classList.remove('hidden');
                            }
                        });
                    });
                </script>
                
                <!-- Left Side: User Actions -->
                <div class="flex items-center gap-2 sm:gap-4 shrink-0">
                    @if($thSearch)
                    {{-- Mobile Search Button - فقط موبایل --}}
                    <button onclick="toggleMobileSearch()" style="display:none;" id="mobileSearchBtn" class="p-2.5 text-surface-500 hover:text-primary hover:bg-primary/5 rounded-xl transition-all duration-200" aria-label="جستجو">
                        <span class="material-symbols-outlined">search</span>
                    </button>
                    <style>@media(max-width:767px){#mobileSearchBtn{display:flex!important;}}</style>
                    @endif
                    @auth
                        <!-- Notifications Dropdown -->
                        <div class="relative" id="notificationDropdown">
                            <button onclick="toggleNotifications()" class="relative p-2.5 text-surface-500 hover:text-primary hover:bg-primary/5 rounded-xl transition-all duration-200">
                                <span class="material-symbols-outlined">notifications</span>
                                <span id="notificationBadge" class="hidden absolute top-1.5 right-1.5 w-2.5 h-2.5 bg-rose-500 rounded-full ring-2 ring-white"></span>
                            </button>
                            
                            <div id="notificationMenu" class="hidden bg-white/95 backdrop-blur-xl rounded-3xl shadow-xl-premium z-50 border border-surface-100 overflow-hidden animate-scale-in"
                                 style="position:absolute; top:calc(100% + 8px); left:0; width:320px; max-height:480px;">
                                <div class="px-5 py-4 border-b border-surface-100/80 flex items-center justify-between">
                                    <h3 class="font-bold text-surface-900">اعلان‌ها</h3>
                                    <a href="{{ route('user.notifications.index') }}" class="text-xs text-primary hover:text-blue-700">مشاهده همه</a>
                                </div>
                                <div id="notificationList" class="max-h-96 overflow-y-auto">
                                    <div class="px-4 py-8 text-center text-gray-400">
                                        <span class="material-symbols-outlined text-4xl mb-2 block">notifications_off</span>
                                        <p class="text-sm">در حال بارگذاری...</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <script>
                        let notificationsOpen = false;
                        
                        function toggleNotifications() {
                            const menu = document.getElementById('notificationMenu');
                            notificationsOpen = !notificationsOpen;
                            
                            if (notificationsOpen) {
                                menu.classList.remove('hidden');
                                // موبایل: تمام عرض صفحه
                                if (window.innerWidth < 640) {
                                    menu.style.position = 'fixed';
                                    menu.style.top = '64px';
                                    menu.style.left = '8px';
                                    menu.style.right = '8px';
                                    menu.style.width = 'auto';
                                } else {
                                    // دسکتاپ: absolute زیر دکمه
                                    menu.style.position = 'absolute';
                                    menu.style.top = 'calc(100% + 8px)';
                                    menu.style.left = '0';
                                    menu.style.right = 'auto';
                                    menu.style.width = '320px';
                                }
                                loadNotifications();
                            } else {
                                menu.classList.add('hidden');
                            }
                        }
                        
                        function loadNotifications() {
                            fetch('{{ route('user.notifications.recent') }}', {
                                headers: {
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                                },
                                credentials: 'same-origin'
                            })
                            .then(res => {
                                if (!res.ok) {
                                    throw new Error(`HTTP error! status: ${res.status}`);
                                }
                                return res.json();
                            })
                            .then(data => {
                                updateNotificationBadge(data.unread_count);
                                renderNotifications(data.notifications);
                            })
                            .catch(err => {
                                console.error('Error loading notifications:', err);
                                // Show error in notification list
                                const list = document.getElementById('notificationList');
                                list.innerHTML = `
                                    <div class="px-4 py-8 text-center text-red-500">
                                        <span class="material-symbols-outlined text-4xl mb-2 block">error</span>
                                        <p class="text-sm">خطا در بارگذاری اعلان‌ها</p>
                                        <p class="text-xs mt-1">${err.message}</p>
                                    </div>
                                `;
                            });
                        }
                        
                        function updateNotificationBadge(count) {
                            const badge = document.getElementById('notificationBadge');
                            if (count > 0) {
                                badge.classList.remove('hidden');
                            } else {
                                badge.classList.add('hidden');
                            }
                        }
                        
                        function renderNotifications(notifications) {
                            const list = document.getElementById('notificationList');
                            
                            if (notifications.length === 0) {
                                list.innerHTML = `
                                    <div class="px-4 py-8 text-center text-gray-400">
                                        <span class="material-symbols-outlined text-4xl mb-2 block">notifications_off</span>
                                        <p class="text-sm">اعلانی وجود ندارد</p>
                                    </div>
                                `;
                                return;
                            }
                            
                            list.innerHTML = notifications.map(notif => `
                                <a href="${notif.link || '{{ route('user.notifications.index') }}'}" 
                                   class="block px-4 py-3 hover:bg-gray-50 border-b border-gray-50 transition-colors ${!notif.is_read ? 'bg-blue-50/30' : ''}">
                                    <div class="flex items-start gap-3">
                                        <div class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0 bg-${notif.color}-100">
                                            <span class="material-symbols-outlined text-lg text-${notif.color}-600">${notif.icon}</span>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-gray-900 mb-1">${notif.title}</p>
                                            <p class="text-xs text-gray-600 line-clamp-2">${notif.message}</p>
                                            <p class="text-xs text-gray-400 mt-1">${notif.time_ago}</p>
                                        </div>
                                        ${!notif.is_read ? '<span class="w-2 h-2 bg-blue-500 rounded-full flex-shrink-0 mt-1"></span>' : ''}
                                    </div>
                                </a>
                            `).join('');
                        }
                        
                        // Close dropdown when clicking outside
                        document.addEventListener('click', function(event) {
                            const notifDropdown = document.getElementById('notificationDropdown');
                            
                            if (notifDropdown && !notifDropdown.contains(event.target) && notificationsOpen) {
                                toggleNotifications();
                            }
                        });
                        
                        // Load badge count on page load
                        document.addEventListener('DOMContentLoaded', function() {
                            fetch('{{ route('user.notifications.recent') }}', {
                                headers: {
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                                },
                                credentials: 'same-origin'
                            })
                            .then(res => res.json())
                            .then(data => updateNotificationBadge(data.unread_count))
                            .catch(err => console.error('Error loading badge:', err));
                        });
                        </script>
                    @endauth
                    <div class="h-8 w-[1px] bg-surface-200/60 mx-1 hidden sm:block"></div>
                    @auth
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="hidden sm:flex items-center gap-2.5 px-4 py-2 text-sm font-bold text-primary bg-gradient-to-r from-indigo-50 to-violet-50 hover:from-indigo-100 hover:to-violet-100 rounded-2xl transition-all duration-200 border border-indigo-100/50 shadow-soft hover:shadow-medium">
                                @if(auth()->user()->avatar)
                                    <img src="{{ url('storage/'.auth()->user()->avatar) }}"
                                         style="width:32px;height:32px;min-width:32px;min-height:32px;"
                                         class="rounded-full object-cover border border-primary/30 flex-shrink-0"
                                         alt="{{ auth()->user()->name }}">
                                @else
                                    <span class="material-symbols-outlined text-[20px]">person</span>
                                @endif
                                <span>{{ auth()->user()->name }}</span>
                                <span class="material-symbols-outlined text-[18px]" :class="open ? 'rotate-180' : ''">expand_more</span>
                            </button>
                            <div x-show="open" x-cloak @click.away="open = false" x-transition class="fixed mt-2 w-56 bg-white/95 backdrop-blur-xl rounded-3xl shadow-xl-premium border border-surface-100 overflow-hidden" style="z-index: 99999;" :style="'top: ' + $el.previousElementSibling.getBoundingClientRect().bottom + 'px; left: ' + $el.previousElementSibling.getBoundingClientRect().left + 'px;'">
                                {{-- Profile header --}}
                                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-5 py-4 hover:bg-surface-50 rounded-t-3xl border-b border-surface-100/80 transition-colors">
                                    @if(auth()->user()->avatar)
                                        <img src="{{ url('storage/'.auth()->user()->avatar) }}"
                                             style="width:32px;height:32px;min-width:32px;min-height:32px;"
                                             class="rounded-full object-cover border border-gray-200 flex-shrink-0">
                                    @else
                                        <div style="width:32px;height:32px;min-width:32px;min-height:32px;" class="rounded-full bg-primary/10 flex items-center justify-center flex-shrink-0">
                                            <span class="material-symbols-outlined text-primary text-lg">person</span>
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-gray-800 truncate">{{ auth()->user()->name }}</p>
                                        <p class="text-xs text-primary">ویرایش پروفایل</p>
                                    </div>
                                </a>
                                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-5 py-3 text-surface-700 hover:bg-surface-50 transition-colors">
                                    <span class="material-symbols-outlined text-surface-400 text-[18px]">dashboard</span>داشبورد</a>
                                <a href="{{ route('wallet.show') }}" class="flex items-center gap-3 px-5 py-3 text-surface-700 hover:bg-surface-50 transition-colors">
                                    <span class="material-symbols-outlined text-surface-400 text-[18px]">account_balance_wallet</span>کیف پول</a>
                                <a href="{{ route('tickets.index') }}" class="flex items-center justify-between px-5 py-3 text-surface-700 hover:bg-surface-50 transition-colors">
                                    <span class="flex items-center gap-3"><span class="material-symbols-outlined text-surface-400 text-[18px]">confirmation_number</span>تیکت‌های پشتیبانی</span>
                                    @php
                                        $buyerUnread = \App\Models\Ticket::where(function($q){ $q->where('creator_id', auth()->id())->orWhere('recipient_id', auth()->id()); })->whereHas('messages', fn($q) => $q->where('user_id', '!=', auth()->id())->where('is_read', false))->count();
                                    @endphp
                                    @if($buyerUnread > 0)
                                        <span class="bg-rose-500 text-white text-[10px] px-2 py-0.5 rounded-full font-bold">{{ $buyerUnread }}</span>
                                    @endif
                                </a>
                                @if(auth()->user()->role === 'seller')
                                    <a href="{{ route('listings.create') }}" class="flex items-center gap-3 px-5 py-3 text-surface-700 hover:bg-surface-50 transition-colors">
                                        <span class="material-symbols-outlined text-surface-400 text-[18px]">add_circle</span>ایجاد آگهی</a>
                                @endif
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-3 px-5 py-3 text-rose-600 hover:bg-rose-50 rounded-b-3xl transition-colors">
                                        <span class="material-symbols-outlined text-[18px]">logout</span>خروج
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="hidden sm:flex items-center gap-2 px-5 py-2.5 text-sm font-bold text-primary bg-gradient-to-r from-indigo-50 to-violet-50 hover:from-indigo-100 hover:to-violet-100 rounded-2xl transition-all duration-200 border border-indigo-100/50 shadow-soft hover:shadow-medium">
                            <span class="material-symbols-outlined text-[20px]">person</span>
                            <span>ورود / ثبت نام</span>
                        </a>
                    @endauth
                    <button onclick="toggleMobileMenu()" class="sm:hidden p-2.5 text-surface-500 hover:text-primary hover:bg-surface-100 rounded-xl transition-all duration-200">
                        <span class="material-symbols-outlined">menu</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Drawer -->
        <div id="mobileMenuOverlay" onclick="toggleMobileMenu()" class="hidden fixed inset-0 bg-surface-900/30 backdrop-blur-sm z-40 sm:hidden"></div>
        <div id="mobileMenuDrawer" style="display:none" class="fixed top-0 right-0 h-full w-80 bg-white z-50 shadow-xl-premium transition-transform duration-300 sm:hidden overflow-y-auto premium-scrollbar">
            <div class="flex items-center justify-between p-5 border-b border-surface-100/80">
                <span class="font-bold text-surface-900 text-lg">منو</span>
                <button onclick="toggleMobileMenu()" class="p-2 text-surface-400 hover:text-surface-600 hover:bg-surface-100 rounded-xl transition-all duration-200">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <nav class="p-4 space-y-0.5">
                @auth
                    <div class="flex items-center gap-3 px-4 py-4 mb-3 bg-gradient-to-r from-indigo-50 to-violet-50 rounded-2xl border border-indigo-100/50">
                        @if(auth()->user()->avatar)
                            <img src="{{ url('storage/'.auth()->user()->avatar) }}" class="w-10 h-10 rounded-full object-cover border border-primary/30 flex-shrink-0" alt="{{ auth()->user()->name }}">
                        @else
                            <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center flex-shrink-0">
                                <span class="material-symbols-outlined text-primary">person</span>
                            </div>
                        @endif
                        <div>
                            <p class="font-bold text-surface-900 text-sm">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-primary mt-0.5">{{ auth()->user()->email }}</p>
                        </div>
                    </div>
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 text-surface-700 hover:bg-surface-50 rounded-2xl transition-all duration-200">
                        <span class="material-symbols-outlined text-surface-400">dashboard</span>داشبورد
                    </a>
                    <a href="{{ route('wallet.show') }}" class="flex items-center gap-3 px-4 py-3 text-surface-700 hover:bg-surface-50 rounded-2xl transition-all duration-200">
                        <span class="material-symbols-outlined text-surface-400">account_balance_wallet</span>کیف پول
                    </a>
                    <a href="{{ route('tickets.index') }}" class="flex items-center gap-3 px-4 py-3 text-surface-700 hover:bg-surface-50 rounded-2xl transition-all duration-200">
                        <span class="material-symbols-outlined text-surface-400">confirmation_number</span>تیکت‌های پشتیبانی
                    </a>
                    @if(auth()->user()->role === 'seller')
                        <a href="{{ route('listings.create') }}" class="flex items-center gap-3 px-4 py-3 text-surface-700 hover:bg-surface-50 rounded-2xl transition-all duration-200">
                            <span class="material-symbols-outlined text-surface-400">add_circle</span>ایجاد آگهی
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="flex items-center gap-3 px-4 py-3 text-primary font-bold hover:bg-indigo-50 rounded-2xl transition-all duration-200">
                        <span class="material-symbols-outlined">person</span>ورود / ثبت نام
                    </a>
                @endauth
                @if($thCats || count($thNav) > 0)
                    <div class="border-t border-surface-100/80 my-3"></div>
                    @foreach($thNav as $navLink)
                        @if(!empty($navLink['children']))
                        {{-- موبایل: لینک با زیرمنو accordion --}}
                        <div x-data="{ open: false }">
                            <div class="flex items-center">
                                @if(!empty($navLink['url']) && $navLink['url'] !== '#')
                                <a href="{{ $navLink['url'] }}"
                                   class="flex items-center gap-3 flex-1 px-3 py-2.5 text-gray-700 hover:bg-gray-50 rounded-xl transition-colors">
                                    @if(!empty($navLink['icon']))<span class="material-symbols-outlined text-gray-400">{{ $navLink['icon'] }}</span>@endif
                                    <span>{{ $navLink['label'] ?? '' }}</span>
                                </a>
                                @else
                                <span class="flex items-center gap-3 flex-1 px-3 py-2.5 text-gray-700">
                                    @if(!empty($navLink['icon']))<span class="material-symbols-outlined text-gray-400">{{ $navLink['icon'] }}</span>@endif
                                    <span>{{ $navLink['label'] ?? '' }}</span>
                                </span>
                                @endif
                                <button @click="open = !open"
                                        class="px-3 py-2.5 text-gray-400 hover:bg-gray-50 rounded-xl transition-colors">
                                    <span class="material-symbols-outlined text-[18px] transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
                                </button>
                            </div>
                            <div x-show="open" x-transition class="pr-4 space-y-0.5">
                                @foreach($navLink['children'] as $child)
                                    @if(!empty($child['children']))
                                    {{-- سطح ۲ accordion --}}
                                    <div x-data="{ open2: false }">
                                        <div class="flex items-center">
                                            @if(!empty($child['url']) && $child['url'] !== '#')
                                            <a href="{{ $child['url'] }}"
                                               class="flex items-center gap-2 flex-1 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded-xl transition-colors">
                                                @if(!empty($child['icon']))<span class="material-symbols-outlined text-gray-400 text-[16px]">{{ $child['icon'] }}</span>@endif
                                                <span>{{ $child['label'] ?? '' }}</span>
                                            </a>
                                            @else
                                            <span class="flex items-center gap-2 flex-1 px-3 py-2 text-sm text-gray-700">
                                                @if(!empty($child['icon']))<span class="material-symbols-outlined text-gray-400 text-[16px]">{{ $child['icon'] }}</span>@endif
                                                <span>{{ $child['label'] ?? '' }}</span>
                                            </span>
                                            @endif
                                            <button @click="open2 = !open2"
                                                    class="px-2 py-2 text-gray-400 hover:bg-gray-50 rounded-xl transition-colors">
                                                <span class="material-symbols-outlined text-[16px] transition-transform" :class="open2 ? 'rotate-180' : ''">expand_more</span>
                                            </button>
                                        </div>
                                        <div x-show="open2" x-transition class="pr-4 space-y-0.5">
                                            @foreach($child['children'] as $grand)
                                            <a href="{{ $grand['url'] ?? '#' }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-gray-600 hover:bg-gray-50 rounded-xl transition-colors">
                                                @if(!empty($grand['icon']))<span class="material-symbols-outlined text-gray-400 text-[14px]">{{ $grand['icon'] }}</span>@endif
                                                {{ $grand['label'] ?? '' }}
                                            </a>
                                            @endforeach
                                        </div>
                                    </div>
                                    @else
                                    <a href="{{ $child['url'] ?? '#' }}" class="flex items-center gap-2 px-3 py-2 text-sm text-gray-600 hover:bg-gray-50 rounded-xl transition-colors">
                                        @if(!empty($child['icon']))<span class="material-symbols-outlined text-gray-400 text-[16px]">{{ $child['icon'] }}</span>@endif
                                        {{ $child['label'] ?? '' }}
                                    </a>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        @else
                        <a href="{{ $navLink['url'] ?? '#' }}" class="flex items-center gap-3 px-3 py-2.5 text-gray-700 hover:bg-gray-50 rounded-xl transition-colors">
                            @if(!empty($navLink['icon']))<span class="material-symbols-outlined text-gray-400">{{ $navLink['icon'] }}</span>@endif
                            {{ $navLink['label'] ?? '' }}
                        </a>
                        @endif
                    @endforeach
                    @if($thDiscount)
                        <a href="{{ $thDiscountUrl }}" class="flex items-center gap-3 px-3 py-2.5 text-red-500 hover:bg-red-50 rounded-xl transition-colors">
                            <span class="material-symbols-outlined text-red-400">local_offer</span>{{ $thDiscountText }}
                        </a>
                    @endif
                @endif
                @if($thCats)
                    <div class="border-t border-surface-100/80 my-3"></div>
                    <p class="px-4 py-2 text-xs font-bold text-surface-400 uppercase tracking-wider">دسته‌بندی‌ها</p>
                    @php
                        $mobileCategories = \App\Models\Category::with(['children.children'])
                            ->where('is_active', true)
                            ->whereNull('parent_id')
                            ->orderBy('order')
                            ->get();
                    @endphp
                    @foreach($mobileCategories as $cat)
                        @if($cat->children->isNotEmpty())
                            <div x-data="{ open: false }">
                                <button @click="open = !open"
                                    class="w-full flex items-center gap-3 px-3 py-2.5 text-gray-700 hover:bg-gray-50 rounded-xl transition-colors text-right">
                                    @if($cat->icon)<span class="material-symbols-outlined text-gray-400 text-[18px]">{{ $cat->icon }}</span>@endif
                                    <span class="flex-1">{{ $cat->name }}</span>
                                    <span class="material-symbols-outlined text-gray-400 text-[18px] transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
                                </button>
                                <div x-show="open" x-transition class="pr-4 space-y-0.5">
                                    <a href="{{ route('listings.index', ['category' => $cat->slug]) }}"
                                        class="flex items-center gap-2 px-3 py-2 text-sm text-primary font-medium hover:bg-primary/5 rounded-xl transition-colors">
                                        <span class="material-symbols-outlined text-[16px]">apps</span>
                                        همه {{ $cat->name }}
                                    </a>
                                    @foreach($cat->children as $child)
                                        @if($child->children->isNotEmpty())
                                            <div x-data="{ open2: false }">
                                                <button @click="open2 = !open2"
                                                    class="w-full flex items-center gap-2 px-3 py-2 text-sm text-gray-600 hover:bg-gray-50 rounded-xl transition-colors text-right">
                                                    <span class="flex-1">{{ $child->name }}</span>
                                                    <span class="material-symbols-outlined text-gray-400 text-[16px] transition-transform" :class="open2 ? 'rotate-180' : ''">expand_more</span>
                                                </button>
                                                <div x-show="open2" x-transition class="pr-4 space-y-0.5">
                                                    <a href="{{ route('listings.index', ['category' => $child->slug]) }}"
                                                        class="flex items-center gap-2 px-3 py-1.5 text-xs text-primary hover:bg-primary/5 rounded-lg transition-colors">
                                                        همه {{ $child->name }}
                                                    </a>
                                                    @foreach($child->children as $grandchild)
                                                        <a href="{{ route('listings.index', ['category' => $grandchild->slug]) }}"
                                                            class="flex items-center gap-2 px-3 py-1.5 text-xs text-gray-500 hover:bg-gray-50 rounded-lg transition-colors">
                                                            {{ $grandchild->name }}
                                                        </a>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @else
                                            <a href="{{ route('listings.index', ['category' => $child->slug]) }}"
                                                class="flex items-center gap-2 px-3 py-2 text-sm text-gray-600 hover:bg-gray-50 rounded-xl transition-colors">
                                                {{ $child->name }}
                                            </a>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <a href="{{ route('listings.index', ['category' => $cat->slug]) }}"
                                class="flex items-center gap-3 px-3 py-2.5 text-gray-700 hover:bg-gray-50 rounded-xl transition-colors">
                                @if($cat->icon)<span class="material-symbols-outlined text-gray-400 text-[18px]">{{ $cat->icon }}</span>@endif
                                {{ $cat->name }}
                            </a>
                        @endif
                    @endforeach
                @endif
                @auth
                <div class="border-t border-surface-100/80 my-3"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-rose-600 hover:bg-rose-50 rounded-2xl transition-all duration-200">
                        <span class="material-symbols-outlined">logout</span>خروج
                    </button>
                </form>
                @endauth
            </nav>
        </div>
        <script>
        function toggleMobileMenu() {
            const drawer = document.getElementById('mobileMenuDrawer');
            const overlay = document.getElementById('mobileMenuOverlay');
            const isOpen = drawer.style.display !== 'none';
            if (isOpen) {
                drawer.style.display = 'none';
                overlay.classList.add('hidden');
            } else {
                drawer.style.display = 'block';
                overlay.classList.remove('hidden');
            }
        }
        </script>
        
        <!-- Mega Menu (Categories) -->
        @if($thCats || count($thNav) > 0)
        <div class="border-t border-white/40 hidden md:block" style="background:{{ str_contains($thBg, 'fff') || $thBg === '#ffffff' ? 'rgba(255,255,255,0.5)' : $thBg }};">
            <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
                <nav class="flex items-center gap-4 h-12">
                    @if($thCats)<x-category-megamenu />@endif
                    @foreach($thNav as $navLink)
                    @if(!empty($navLink['children']))
                    {{-- لینک با dropdown - JS-based --}}
                    <div class="relative h-full flex items-center nav-dropdown-parent">
                        <a href="{{ $navLink['url'] ?? '#' }}"
                           class="nav-pill flex items-center gap-2 text-sm font-bold px-4 py-2 rounded-2xl whitespace-nowrap relative overflow-hidden group"
                           style="color: var(--color-primary);
                                  background: rgba(255,255,255,0.6);
                                  border: 2px solid transparent;
                                  backdrop-filter: blur(12px);
                                  box-shadow: 0 2px 12px rgba(var(--color-primary-rgb), 0.12);">
                            <span class="nav-pill-bg absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300" 
                                  style="background: linear-gradient(135deg, var(--color-primary), var(--color-primary-hover));"></span>
                            @if(!empty($navLink['icon']))
                            <span class="material-symbols-outlined text-[18px] relative z-10 group-hover:text-white transition-colors duration-300">{{ $navLink['icon'] }}</span>
                            @endif
                            <span class="relative z-10 group-hover:text-white transition-colors duration-300">{{ $navLink['label'] ?? '' }}</span>
                        </a>
                        {{-- Dropdown سطح ۱ — position:relative تا سطح ۲ نسبت به این قرار بگیره --}}
                        <div class="nav-dropdown absolute top-full right-0 min-w-[220px] bg-white/95 backdrop-blur-xl border border-white/40 rounded-2xl shadow-xl-premium z-50 py-2 hidden" style="position:absolute;">
                            @foreach($navLink['children'] as $child)
                            @if(!empty($child['children']))
                            {{-- آیتم با زیرمنو سطح ۲ --}}
                            <div class="nav-dropdown-parent-sub px-2" style="position:relative;">
                                <a href="{{ $child['url'] ?? '#' }}"
                                   class="nav-dropdown-item flex items-center justify-between gap-2 px-4 py-2.5 text-sm font-semibold rounded-xl whitespace-nowrap relative overflow-hidden group"
                                   style="color: var(--color-primary);
                                          background: rgba(255,255,255,0.4);
                                          border: 1.5px solid transparent;
                                          backdrop-filter: blur(8px);
                                          box-shadow: 0 1px 6px rgba(var(--color-primary-rgb), 0.08);">
                                    <span class="nav-dropdown-item-bg absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300" 
                                          style="background: linear-gradient(135deg, var(--color-primary), var(--color-primary-hover));"></span>
                                    <span class="flex items-center gap-2 relative z-10">
                                        @if(!empty($child['icon']))<span class="material-symbols-outlined text-[18px] group-hover:text-white transition-colors duration-300">{{ $child['icon'] }}</span>@endif
                                        <span class="group-hover:text-white transition-colors duration-300">{{ $child['label'] ?? '' }}</span>
                                    </span>
                                    <span class="material-symbols-outlined text-[16px] relative z-10 group-hover:text-white transition-all duration-300 group-hover:-translate-x-1">chevron_left</span>
                                </a>
                                {{-- Dropdown سطح ۲ — right:100% نسبت به parent-sub --}}
                                <div class="nav-dropdown-sub hidden" style="position:absolute; top:0; right:100%; min-width:200px; background:rgba(255,255,255,0.95); backdrop-filter:blur(12px); border:1px solid rgba(255,255,255,0.4); border-radius:16px; box-shadow:0 12px 32px rgba(0,0,0,.12); z-index:60; padding:8px; margin-right:4px;">
                                    @foreach($child['children'] as $grand)
                                    <a href="{{ $grand['url'] ?? '#' }}"
                                       class="nav-dropdown-item flex items-center gap-2 px-4 py-2.5 text-sm font-semibold rounded-xl whitespace-nowrap relative overflow-hidden group mb-1"
                                       style="color: var(--color-primary);
                                              background: rgba(255,255,255,0.4);
                                              border: 1.5px solid transparent;
                                              backdrop-filter: blur(8px);
                                              box-shadow: 0 1px 6px rgba(var(--color-primary-rgb), 0.08);">
                                        <span class="nav-dropdown-item-bg absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300" 
                                              style="background: linear-gradient(135deg, var(--color-primary), var(--color-primary-hover));"></span>
                                        @if(!empty($grand['icon']))<span class="material-symbols-outlined text-[18px] relative z-10 group-hover:text-white transition-colors duration-300">{{ $grand['icon'] }}</span>@endif
                                        <span class="relative z-10 group-hover:text-white transition-colors duration-300">{{ $grand['label'] ?? '' }}</span>
                                    </a>
                                    @endforeach
                                </div>
                            </div>
                            @else
                            <div class="px-2">
                                <a href="{{ $child['url'] ?? '#' }}"
                                   class="nav-dropdown-item flex items-center gap-2 px-4 py-2.5 text-sm font-semibold rounded-xl whitespace-nowrap relative overflow-hidden group mb-1"
                                   style="color: var(--color-primary);
                                          background: rgba(255,255,255,0.4);
                                          border: 1.5px solid transparent;
                                          backdrop-filter: blur(8px);
                                          box-shadow: 0 1px 6px rgba(var(--color-primary-rgb), 0.08);">
                                    <span class="nav-dropdown-item-bg absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300" 
                                          style="background: linear-gradient(135deg, var(--color-primary), var(--color-primary-hover));"></span>
                                    @if(!empty($child['icon']))<span class="material-symbols-outlined text-[18px] relative z-10 group-hover:text-white transition-colors duration-300">{{ $child['icon'] }}</span>@endif
                                    <span class="relative z-10 group-hover:text-white transition-colors duration-300">{{ $child['label'] ?? '' }}</span>
                                </a>
                            </div>
                            @endif
                            @endforeach
                        </div>
                    </div>
                    @else
                    {{-- لینک ساده --}}
                    <a href="{{ $navLink['url'] ?? '#' }}" 
                       class="nav-pill flex items-center gap-2 text-sm font-bold px-4 py-2 rounded-2xl whitespace-nowrap relative overflow-hidden group"
                       style="color: var(--color-primary);
                              background: rgba(255,255,255,0.6);
                              border: 2px solid transparent;
                              backdrop-filter: blur(12px);
                              box-shadow: 0 2px 12px rgba(var(--color-primary-rgb), 0.12);">
                        <span class="nav-pill-bg absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300" 
                              style="background: linear-gradient(135deg, var(--color-primary), var(--color-primary-hover));"></span>
                        @if(!empty($navLink['icon']))
                        <span class="material-symbols-outlined text-[18px] relative z-10 group-hover:text-white transition-colors duration-300">{{ $navLink['icon'] }}</span>
                        @endif
                        <span class="relative z-10 group-hover:text-white transition-colors duration-300">{{ $navLink['label'] ?? '' }}</span>
                    </a>
                    @endif
                    @endforeach
                    @if($thDiscount)
                    <a class="whitespace-nowrap flex items-center gap-2 px-4 py-1.5 rounded-xl transition-all duration-300 font-semibold text-sm mr-auto hover:shadow-medium hover:-translate-y-0.5 active:scale-95" 
                       href="{{ $thDiscountUrl }}"
                       style="background: linear-gradient(135deg, rgba(239, 68, 68, 0.08), rgba(248, 113, 113, 0.06)); 
                              color: #dc2626; 
                              border: 1px solid rgba(239, 68, 68, 0.15);
                              backdrop-filter: blur(8px);"
                       onmouseenter="this.style.background='linear-gradient(135deg, rgba(239, 68, 68, 0.15), rgba(248, 113, 113, 0.12))'; this.style.borderColor='rgba(239, 68, 68, 0.3)';"
                       onmouseleave="this.style.background='linear-gradient(135deg, rgba(239, 68, 68, 0.08), rgba(248, 113, 113, 0.06))'; this.style.borderColor='rgba(239, 68, 68, 0.15)';">
                        <span class="material-symbols-outlined text-[16px]" style="animation: pulse 2s infinite;">local_offer</span>
                        <span>{{ $thDiscountText }}</span>
                    </a>
                    @endif
                </nav>
            </div>
        </div>
        @endif
    </header>

    <main class="flex-grow">
        @if(auth()->user()?->is_demo)
            <div class="bg-amber-50 border-b border-amber-300 text-amber-800 px-4 py-2 text-sm text-center flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-base">visibility</span>
                حساب نمایشی — فقط مشاهده، بدون امکان تغییر
            </div>
        @endif
        @yield('content')
    </main>

    <!-- Footer -->
    @php
        $tfShow   = \App\Models\SiteSetting::get('theme_footer_show', '1');
        $tfBg     = \App\Models\SiteSetting::get('theme_footer_bg', '#ffffff');
        $tfColor  = \App\Models\SiteSetting::get('theme_footer_text_color', '#6b7280');
        $tfLogo   = \App\Models\SiteSetting::get('theme_footer_logo', '');
        $tfText   = \App\Models\SiteSetting::get('theme_footer_logo_text', $siteName);
        $tfIcon   = \App\Models\SiteSetting::get('theme_footer_logo_icon', 'gavel');
        $tfLogoSz = max(16, (int)\App\Models\SiteSetting::get('theme_footer_logo_size', '32'));
        $tfDesc   = \App\Models\SiteSetting::get('theme_footer_description', 'اولین و بزرگترین پلتفرم برگزاری مزایدات آنلاین در ایران.');
        $tfCopy   = \App\Models\SiteSetting::get('theme_footer_copyright', 'تمامی حقوق این وبسایت محفوظ است © ۱۴۰۳');
        $tfPrivTxt= \App\Models\SiteSetting::get('theme_footer_privacy_text', 'حریم خصوصی');
        $tfPrivUrl= \App\Models\SiteSetting::get('theme_footer_privacy_url', '#');
        $tfTrmTxt = \App\Models\SiteSetting::get('theme_footer_terms_text', 'شرایط استفاده');
        $tfTrmUrl = \App\Models\SiteSetting::get('theme_footer_terms_url', '#');
        $tfBtmRaw = \App\Models\SiteSetting::get('theme_footer_bottom_links', '[]');
        $tfBtmLinks = is_array($tfBtmRaw) ? $tfBtmRaw : (json_decode($tfBtmRaw, true) ?? []);
        if (empty($tfBtmLinks)) {
            $tfBtmLinks = [
                ['label' => $tfPrivTxt, 'url' => $tfPrivUrl],
                ['label' => $tfTrmTxt, 'url' => $tfTrmUrl],
            ];
        }
        $tfTrustHtml = \App\Models\SiteSetting::get('theme_footer_trust_html', '');
        $tfTrustImg  = \App\Models\SiteSetting::get('theme_footer_trust_image', '');
        $tfColsRaw= \App\Models\SiteSetting::get('theme_footer_columns', '[]');
        $tfCols   = is_array($tfColsRaw) ? $tfColsRaw : (json_decode($tfColsRaw, true) ?? []);
        $tfSocRaw = \App\Models\SiteSetting::get('theme_footer_social', '[]');
        $tfSoc    = is_array($tfSocRaw) ? $tfSocRaw : (json_decode($tfSocRaw, true) ?? []);
    @endphp
    @if($tfShow)
    <footer class="border-t border-surface-100/80 pt-16 pb-8 mt-auto" style="background:{{ $tfBg }}; padding-bottom: max(2rem, env(safe-area-inset-bottom, 2rem));">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 mb-10" style="text-align: right;">
                {{-- Brand column --}}
                <div style="text-align: right;">
                    <a href="{{ route('listings.index') }}" class="inline-flex items-center gap-3 mb-5 group">
                        @if($tfLogo)
                            <img src="{{ url('storage/'.$tfLogo) }}" style="height:{{ $tfLogoSz }}px;width:auto;object-fit:contain;" alt="{{ $tfText }}">
                        @else
                            <div style="width:{{ $tfLogoSz }}px;height:{{ $tfLogoSz }}px;" class="bg-gradient-to-br from-indigo-50 to-violet-50 rounded-2xl flex items-center justify-center text-primary shadow-soft flex-shrink-0">
                                <span class="material-symbols-outlined">{{ $tfIcon }}</span>
                            </div>
                        @endif
                        <h2 class="text-xl font-black bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 to-violet-600">{{ $tfText }}</h2>
                    </a>
                    <p class="text-sm leading-relaxed mb-5" style="color:{{ $tfColor }};">{{ $tfDesc }}</p>

                    {{-- Social links --}}
                    @if(count($tfSoc) > 0)
                    <div class="flex gap-2.5 flex-wrap">
                        @foreach($tfSoc as $soc)
                        <a href="{{ $soc['url'] ?? '#' }}" target="_blank" rel="noopener"
                           title="{{ $soc['label'] ?? '' }}"
                           class="w-9 h-9 rounded-xl bg-surface-100 flex items-center justify-center hover:bg-primary hover:text-white hover:shadow-medium transition-all duration-200 overflow-hidden flex-shrink-0">
                            @if(!empty($soc['image']))
                                <img src="{{ url('storage/'.$soc['image']) }}"
                                     class="w-5 h-5 object-contain"
                                     alt="{{ $soc['label'] ?? 'social' }}">
                            @else
                                <span class="material-symbols-outlined text-gray-500 text-sm">link</span>
                            @endif
                        </a>
                        @endforeach
                    </div>
                    @else
                    <div class="flex gap-2.5">
                        <a class="w-9 h-9 rounded-xl bg-surface-100 flex items-center justify-center text-surface-500 hover:bg-primary hover:text-white hover:shadow-medium transition-all duration-200" href="#">
                            <span class="material-symbols-outlined text-sm">alternate_email</span>
                        </a>
                        <a class="w-9 h-9 rounded-xl bg-surface-100 flex items-center justify-center text-surface-500 hover:bg-primary hover:text-white hover:shadow-medium transition-all duration-200" href="#">
                            <span class="material-symbols-outlined text-sm">public</span>
                        </a>
                    </div>
                    @endif
                </div>

                {{-- Custom columns or default guide --}}
                @if(count($tfCols) > 0)
                    @foreach($tfCols as $col)
                    <div>
                        <h3 class="font-bold text-surface-900 mb-5">{{ $col['title'] ?? '' }}</h3>
                        <ul class="space-y-3 text-sm" style="color:{{ $tfColor }};">
                            @foreach($col['links'] ?? [] as $link)
                            <li><a class="hover:text-primary transition-colors duration-200" href="{{ $link['url'] ?? '#' }}">{{ $link['label'] ?? '' }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                    @endforeach
                @else
                <div>
                    <h3 class="font-bold text-surface-900 mb-5">راهنمای مشتریان</h3>
                    <ul class="space-y-3 text-sm" style="color:{{ $tfColor }};">
                        <li><a class="hover:text-primary transition-colors duration-200" href="#">قوانین و مقررات</a></li>
                        <li><a class="hover:text-primary transition-colors duration-200" href="#">رویه‌های ارسال سفارش</a></li>
                        <li><a class="hover:text-primary transition-colors duration-200" href="#">شیوه‌های پرداخت</a></li>
                        <li><a class="hover:text-primary transition-colors duration-200" href="#">پرسش‌های متداول</a></li>
                    </ul>
                </div>
                @endif

                {{-- Trust Badge --}}
                <div>
                    <h3 class="font-bold text-surface-900 mb-5">نماد اعتماد</h3>
                    @if($tfTrustHtml)
                        <div class="bg-surface-50 p-4 rounded-2xl border border-surface-100 inline-block shadow-soft">
                            {!! $tfTrustHtml !!}
                        </div>
                    @elseif($tfTrustImg)
                        <div class="bg-surface-50 p-4 rounded-2xl border border-surface-100 inline-block shadow-soft">
                            <img src="{{ url('storage/'.$tfTrustImg) }}"
                                 class="max-h-20 w-auto object-contain block"
                                 alt="نماد اعتماد">
                        </div>
                    @else
                        <div class="bg-surface-50 p-5 rounded-2xl border border-surface-100 text-center shadow-soft">
                            <p class="text-xs text-surface-400 mb-3">محل قرارگیری نماد اعتماد الکترونیک</p>
                            <div class="w-16 h-16 bg-surface-100 rounded-2xl mx-auto flex items-center justify-center">
                                <span class="material-symbols-outlined text-surface-400">verified</span>
                            </div>
                        </div>
                    @endif
                </div>

            </div>

            {{-- Bottom bar --}}
            <div class="border-t border-surface-100/80 pt-8 text-sm flex flex-col items-center md:flex-row md:justify-between gap-4 text-center md:text-right" style="color:{{ $tfColor }};">
                <p>{{ $tfCopy }}</p>
                @if(count($tfBtmLinks) > 0)
                <div class="flex gap-6 justify-center flex-wrap">
                    @foreach($tfBtmLinks as $bl)
                    <a class="hover:text-gray-900 transition-colors" href="{{ $bl['url'] ?? '#' }}">{{ $bl['label'] ?? '' }}</a>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </footer>
    @endif

    @livewireScripts
    <script defer src="{{ asset('js/alpine.min.js') }}"></script>
    @stack('scripts')
    <script>
    function toggleMobileSearch() {
        var overlay = document.getElementById('mobileSearchOverlay');
        var bar = document.getElementById('mobileSearchBar');
        if (!overlay || !bar) return;
        var isHidden = bar.style.display === 'none' || bar.style.display === '';
        if (isHidden) {
            // ارتفاع header رو بگیر
            var header = document.querySelector('header');
            var headerH = header ? header.offsetHeight : 64;
            bar.style.top = headerH + 'px';
            overlay.style.display = 'block';
            bar.style.display = 'block';
            setTimeout(function() {
                var inp = document.getElementById('mobileSearchInput');
                if (inp) inp.focus();
            }, 100);
        } else {
            overlay.style.display = 'none';
            bar.style.display = 'none';
            var sug = document.getElementById('mobileSuggestions');
            if (sug) sug.classList.add('hidden');
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        var mobileInput = document.getElementById('mobileSearchInput');
        if (!mobileInput) return;
        var mobileSuggestions = document.getElementById('mobileSuggestions');
        var mobileSuggestionsList = document.getElementById('mobileSuggestionsList');
        var mobileTimeout;

        mobileInput.addEventListener('input', function() {
            clearTimeout(mobileTimeout);
            var query = this.value.trim();
            if (query.length < 2) { mobileSuggestions.classList.add('hidden'); return; }
            mobileTimeout = setTimeout(function() {
                fetch('{{ url("/api/listings/search") }}?q=' + encodeURIComponent(query), {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest',
                               'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '' }
                })
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    mobileSuggestionsList.innerHTML = '';
                    var items = Array.isArray(data) ? data : (data.suggestions || data.results || []);
                    if (!items.length) { mobileSuggestions.classList.add('hidden'); return; }
                    items.forEach(function(item) {
                        var a = document.createElement('a');
                        a.href = item.url || ('/listings?search=' + encodeURIComponent(item.title || item.name || ''));
                        a.className = 'flex items-center gap-3 px-4 py-3 hover:bg-gray-50 border-b border-gray-100 transition-colors';
                        var imgHtml = item.image_url
                            ? '<div class="w-12 h-12 rounded-lg bg-gray-100 overflow-hidden flex-shrink-0"><img src="' + item.image_url + '" alt="" class="w-full h-full object-cover"></div>'
                            : '<div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center flex-shrink-0"><span class="material-symbols-outlined text-gray-400 text-lg">image</span></div>';
                        var priceHtml = item.price
                            ? '<p class="text-xs font-bold mt-0.5" style="color:var(--color-primary)">' + Number(item.price).toLocaleString('fa-IR') + ' تومان</p>'
                            : '';
                        a.innerHTML = imgHtml +
                            '<div class="flex-1 min-w-0"><p class="text-sm font-medium text-gray-900 truncate">' + (item.title || item.name || '') + '</p>' + priceHtml + '</div>' +
                            '<span class="material-symbols-outlined text-gray-400 text-sm">arrow_back</span>';
                        a.addEventListener('click', function() { toggleMobileSearch(); });
                        mobileSuggestionsList.appendChild(a);
                    });
                    mobileSuggestions.classList.remove('hidden');
                })
                .catch(function() { mobileSuggestions.classList.add('hidden'); });
            }, 250);
        });
    });
    </script>

    <script>
    // ===== Dropdown Nav Menu (Desktop) =====
    document.addEventListener('DOMContentLoaded', function () {
        // سطح ۱: hover روی parent اصلی
        document.querySelectorAll('.nav-dropdown-parent').forEach(function (parent) {
            var dropdown = parent.querySelector(':scope > .nav-dropdown');
            if (!dropdown) return;
            var timer;

            parent.addEventListener('mouseenter', function () {
                clearTimeout(timer);
                dropdown.classList.remove('hidden');
            });
            parent.addEventListener('mouseleave', function () {
                timer = setTimeout(function () {
                    dropdown.classList.add('hidden');
                    // بستن همه سطح ۲ها
                    dropdown.querySelectorAll('.nav-dropdown-sub').forEach(function (sub) {
                        sub.classList.add('hidden');
                    });
                }, 100);
            });

            // سطح ۲: hover روی آیتم‌های دارای زیرمنو
            dropdown.querySelectorAll('.nav-dropdown-parent-sub').forEach(function (subParent) {
                var subDropdown = subParent.querySelector(':scope > .nav-dropdown-sub');
                if (!subDropdown) return;
                var subTimer;

                subParent.addEventListener('mouseenter', function () {
                    clearTimeout(subTimer);
                    // بستن بقیه سطح ۲ها
                    dropdown.querySelectorAll('.nav-dropdown-sub').forEach(function (s) {
                        s.classList.add('hidden');
                    });
                    subDropdown.classList.remove('hidden');
                });
                subParent.addEventListener('mouseleave', function () {
                    subTimer = setTimeout(function () {
                        subDropdown.classList.add('hidden');
                    }, 100);
                });
                // وقتی موس وارد subDropdown میشه تایمر رو کنسل کن
                subDropdown.addEventListener('mouseenter', function () {
                    clearTimeout(subTimer);
                });
                subDropdown.addEventListener('mouseleave', function () {
                    subTimer = setTimeout(function () {
                        subDropdown.classList.add('hidden');
                    }, 100);
                });
            });
        });
    });
    </script>
</body>
</html>
