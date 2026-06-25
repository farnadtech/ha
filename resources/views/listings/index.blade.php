@extends('layouts.app')
@section('title', 'صفحه اصلی')

@section('content')
@php
    $blocks    = json_decode(\App\Models\HomepageSetting::get('blocks', '[]'), true) ?? [];
    $cardStyle = \App\Models\HomepageSetting::get('card_style', 'classic');

    $colsMap = [
        2 => 'grid-cols-1 sm:grid-cols-2',
        3 => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3',
        4 => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-4',
    ];

    // آگهی‌های فعال برای استفاده در بلوک‌ها
    $allListings = $listings;
@endphp

<div class="w-full max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-16">

@foreach($blocks as $block)
@if(!($block['enabled'] ?? true)) @continue @endif
@php
    $cfg = $block['config'] ?? [];
    // visibility — اگه تنظیم نشده، پیش‌فرض نمایش در همه دستگاه‌هاست
    $visM = !isset($cfg['visible_mobile'])  || $cfg['visible_mobile']  == 1 || $cfg['visible_mobile']  === '1';
    $visT = !isset($cfg['visible_tablet'])  || $cfg['visible_tablet']  == 1 || $cfg['visible_tablet']  === '1';
    $visD = !isset($cfg['visible_desktop']) || $cfg['visible_desktop'] == 1 || $cfg['visible_desktop'] === '1';
    // ساخت class مخفی‌سازی
    // breakpoints: mobile=<640, tablet=640-1024, desktop=>1024
    if (!$visM && !$visT && !$visD) { $visClass = 'hidden'; }
    elseif ($visM && $visT && $visD) { $visClass = ''; }
    elseif (!$visM && !$visT)        { $visClass = 'hidden lg:block'; }
    elseif (!$visM && !$visD)        { $visClass = 'hidden sm:block lg:hidden'; }
    elseif (!$visT && !$visD)        { $visClass = 'sm:hidden'; }
    elseif (!$visM)                  { $visClass = 'hidden sm:block'; }
    elseif (!$visT)                  { $visClass = 'sm:hidden lg:block'; }
    else                             { $visClass = 'lg:hidden'; }
@endphp
@if($visClass !== 'hidden')
<div @if($visClass) class="{{ $visClass }}" @endif>

{{-- ===== HERO ===== --}}
@if($block['type'] === 'hero')
@php
    $mode = $cfg['mode'] ?? 'image';
@endphp

@if($mode === 'listings')
{{-- حالت اسلایدر محصولات --}}
@php
    $lFilter  = $cfg['listings_filter'] ?? 'ending_soon';
    $lCount   = (int)($cfg['listings_count'] ?? 6);
    $lBg      = $cfg['listings_bg'] ?? '#1e40af';
    $lTitle   = $cfg['listings_title'] ?? 'محصولات ویژه';
    $showSideBanners = isset($cfg['show_side_banners']) ? (bool)$cfg['show_side_banners'] : true;

    $heroListings = $allListings->where('status','active');
    $heroListings = match($lFilter) {
        'most_bids'     => $heroListings->sortByDesc('bids_count'),
        'highest_price' => $heroListings->sortByDesc(fn($l) => $l->bids()->max('amount') ?? $l->starting_price),
        'newest'        => $heroListings->sortByDesc('created_at'),
        'ending_soon'   => $heroListings->sortBy('ends_at'),
        default         => $heroListings,
    };
    $heroListings = $heroListings->take($lCount)->values();
    $sliderId = 'hero-slider-' . $block['id'];
    $lTextPos = $cfg['listings_text_pos'] ?? 'right';
    $slideContentStyle = match($lTextPos) {
        'center' => 'position:absolute; bottom:0; left:0; right:0; padding:2rem; color:white; text-align:center; display:flex; flex-direction:column; align-items:center;',
        'left'   => 'position:absolute; bottom:0; left:0; padding:2rem; color:white; text-align:left; max-width:36rem;',
        default  => 'position:absolute; bottom:0; right:0; left:0; padding:2rem; color:white;',
    };
@endphp
@php $showSideBanners = isset($cfg['show_side_banners']) ? (bool)$cfg['show_side_banners'] : true; @endphp
<section class="grid grid-cols-1 {{ $showSideBanners ? 'lg:grid-cols-12' : '' }} gap-6 h-auto lg:h-[480px]">
    {{-- اسلایدر اصلی --}}
    <div class="{{ $showSideBanners ? 'lg:col-span-8' : 'col-span-full' }} relative rounded-3xl overflow-hidden shadow-xl-premium"
         style="background-color: {{ $lBg }}">

        @if($heroListings->isNotEmpty())
        {{-- اسلاید‌ها --}}
        <div id="{{ $sliderId }}" style="position:relative; width:100%; height:100%; min-height:300px;">
            @foreach($heroListings as $i => $listing)
            @php
                $img = $listing->images->isNotEmpty() ? url('storage/' . $listing->images->first()->file_path) : null;
                $price = $listing->bids()->orderBy('amount','desc')->value('amount') ?? $listing->starting_price;
            @endphp
            <div class="hero-slide" data-slider="{{ $sliderId }}"
                 style="position:absolute; inset:0; opacity:{{ $i === 0 ? '1' : '0' }}; transition:opacity .6s ease; pointer-events:{{ $i === 0 ? 'auto' : 'none' }};">
                {{-- تصویر پس‌زمینه --}}
                @if($img)
                    <img src="{{ $img }}" alt="{{ $listing->title }}"
                         style="position:absolute; inset:0; width:100%; height:100%; object-fit:cover;">
                @endif
                <div style="position:absolute; inset:0; background:linear-gradient(to top, rgba(0,0,0,.85) 0%, rgba(0,0,0,.3) 50%, transparent 100%);"></div>

                {{-- محتوا --}}
                <div style="{{ $slideContentStyle }}">
                    @if($listing->category)
                        <span style="display:inline-block; background:rgba(255,255,255,.2); backdrop-filter:blur(4px); padding:.25rem .75rem; border-radius:999px; font-size:.75rem; font-weight:600; margin-bottom:.75rem;">
                            {{ $listing->category->name }}
                        </span>
                    @endif
                    <h2 style="font-size:clamp(1.25rem,3vw,2rem); font-weight:900; margin:0 0 .5rem; line-height:1.3;">
                        {{ $listing->title }}
                    </h2>
                    <div style="display:flex; align-items:center; gap:1rem; margin-bottom:1.25rem; flex-wrap:wrap; {{ $lTextPos === 'center' ? 'justify-content:center;' : '' }}">
                        <div style="display:flex; align-items:baseline; gap:.25rem;">
                            <span style="font-size:1.5rem; font-weight:900; color:#fbbf24;">
                                {{ \App\Services\PersianNumberService::convertToPersian(number_format($price)) }}
                            </span>
                            <span style="font-size:.875rem; opacity:.8;">تومان</span>
                        </div>
                        <span style="display:flex; align-items:center; gap:.25rem; font-size:.8rem; opacity:.7;">
                            <span class="material-symbols-outlined" style="font-size:16px;">gavel</span>
                            {{ \App\Services\PersianNumberService::convertToPersian($listing->bids_count ?? 0) }} پیشنهاد
                        </span>
                    </div>
                    <a href="{{ route('listings.show', $listing) }}"
                       style="display:inline-flex; align-items:center; gap:.5rem; background:linear-gradient(135deg, #4f46e5, #7c3aed); color:white; padding:.7rem 1.75rem; border-radius:1rem; font-weight:700; font-size:.95rem; text-decoration:none; transition:all .3s; box-shadow:0 4px 16px -2px rgb(79 70 229 / 0.3);"
                       onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 8px 24px -4px rgb(79 70 229 / 0.4)'" onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 16px -2px rgb(79 70 229 / 0.3)'">
                        شرکت در مزایده
                        <span class="material-symbols-outlined" style="font-size:18px; transform:scaleX(-1);">arrow_right_alt</span>
                    </a>
                </div>
            </div>
            @endforeach

            {{-- دکمه‌های ناوبری --}}
            @if($heroListings->count() > 1)
            <button onclick="slideHero('{{ $sliderId }}', -1)"
                    class="hero-nav-btn hero-nav-prev"
                    style="position:absolute; top:1rem; left:1rem; z-index:30; background:rgba(255,255,255,.15); backdrop-filter:blur(12px) saturate(180%); border:1px solid rgba(255,255,255,.2); color:white; width:44px; height:44px; border-radius:50%; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all .3s;"
                    onmouseover="this.style.background='rgba(255,255,255,.3)';this.style.transform='scale(1.05)'" onmouseout="this.style.background='rgba(255,255,255,.15)';this.style.transform='scale(1)'">
                <span class="material-symbols-outlined hero-arrow-icon" style="font-size:22px;">chevron_left</span>
            </button>
            <button onclick="slideHero('{{ $sliderId }}', 1)"
                    class="hero-nav-btn hero-nav-next"
                    style="position:absolute; top:1rem; left:4rem; z-index:30; background:rgba(255,255,255,.15); backdrop-filter:blur(12px) saturate(180%); border:1px solid rgba(255,255,255,.2); color:white; width:44px; height:44px; border-radius:50%; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all .3s;"
                    onmouseover="this.style.background='rgba(255,255,255,.3)';this.style.transform='scale(1.05)'" onmouseout="this.style.background='rgba(255,255,255,.15)';this.style.transform='scale(1)'">
                <span class="material-symbols-outlined hero-arrow-icon" style="font-size:22px;">chevron_right</span>
            </button>

            {{-- نقاط ناوبری --}}
            <div style="position:absolute; bottom:1rem; left:50%; transform:translateX(-50%); display:flex; gap:.4rem; z-index:30;">
                @foreach($heroListings as $i => $listing)
                <button onclick="goToSlide('{{ $sliderId }}', {{ $i }})"
                        class="hero-dot" data-slider="{{ $sliderId }}" data-index="{{ $i }}"
                        style="width:{{ $i === 0 ? '24px' : '8px' }}; height:8px; border-radius:999px; border:none; cursor:pointer; transition:all .3s; background:{{ $i === 0 ? 'white' : 'rgba(255,255,255,.4)' }};"></button>
                @endforeach
            </div>
            @endif

            {{-- عنوان بخش --}}
            <div style="position:absolute; top:1rem; right:1rem; z-index:30;">
                <span style="background:rgba(255,255,255,.15); backdrop-filter:blur(12px) saturate(180%); border:1px solid rgba(255,255,255,.2); color:white; padding:.4rem 1rem; border-radius:.75rem; font-size:.8rem; font-weight:600;">
                    {{ $lTitle }}
                </span>
            </div>
        </div>
        @else
        <div style="display:flex; align-items:center; justify-content:center; height:100%; min-height:300px; color:rgba(255,255,255,.5);">
            <p>آگهی فعالی وجود ندارد</p>
        </div>
        @endif
    </div>

    {{-- بنرهای کناری --}}
    @if($showSideBanners)
    @php
        $b1Tag   = $cfg['side_banner1_tag']   ?? 'محصولات دیجیتال';
        $b1Title = $cfg['side_banner1_title']  ?? 'گوشی و تبلت';
        $b1Desc  = $cfg['side_banner1_desc']   ?? 'جدیدترین محصولات در مزایده';
        $b1Url   = $cfg['side_banner1_url']    ?? route('listings.index');
        $b1Bg    = $cfg['side_banner1_bg']     ?? '#e0e7ff';
        $b1Color = $cfg['side_banner1_color']  ?? '#3b82f6';
        $b1Img   = $cfg['side_banner1_image']  ?? null;
        $b2Tag   = $cfg['side_banner2_tag']    ?? 'ساعت و جواهرات';
        $b2Title = $cfg['side_banner2_title']  ?? 'ساعت‌های کلاسیک';
        $b2Desc  = $cfg['side_banner2_desc']   ?? 'مزایده برندهای معتبر';
        $b2Url   = $cfg['side_banner2_url']    ?? route('listings.index');
        $b2Bg    = $cfg['side_banner2_bg']     ?? '#fff7ed';
        $b2Color = $cfg['side_banner2_color']  ?? '#f97316';
        $b2Img   = $cfg['side_banner2_image']  ?? null;
    @endphp
    <div class="lg:col-span-4 flex flex-col gap-6">
        <a href="{{ $b1Url ?: route('listings.index') }}" class="flex-1 relative rounded-3xl overflow-hidden flex items-center group shadow-soft hover:shadow-medium transition-all duration-300" style="background-color: {{ $b1Bg }}; min-height:0;">
            <div class="flex-1 p-6 z-10 min-w-0">
                <span class="font-bold text-sm block mb-1.5" style="color: {{ $b1Color }}">{{ $b1Tag }}</span>
                <h3 class="text-lg font-black text-gray-900 mb-1.5 leading-tight">{{ $b1Title }}</h3>
                <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ $b1Desc }}</p>
                <span class="font-bold text-sm flex items-center gap-1 group-hover:gap-2 transition-all" style="color: {{ $b1Color }}">مشاهده <span class="material-symbols-outlined text-sm rtl:rotate-180">chevron_right</span></span>
            </div>
            @if($b1Img)<div style="width:140px; flex-shrink:0; align-self:stretch; display:flex; align-items:center; justify-content:center; padding:4px; overflow:hidden;"><img src="{{ url('storage/' . $b1Img) }}" alt="{{ $b1Title }}" style="max-width:100%; max-height:100%; width:auto; height:auto; object-fit:contain; display:block; transition:transform .5s;" class="group-hover:scale-105"></div>@endif
        </a>
        <a href="{{ $b2Url ?: route('listings.index') }}" class="flex-1 relative rounded-3xl overflow-hidden flex items-center group shadow-soft hover:shadow-medium transition-all duration-300" style="background-color: {{ $b2Bg }}; min-height:0;">
            <div class="flex-1 p-6 z-10 min-w-0">
                <span class="font-bold text-sm block mb-1.5" style="color: {{ $b2Color }}">{{ $b2Tag }}</span>
                <h3 class="text-lg font-black text-gray-900 mb-1.5 leading-tight">{{ $b2Title }}</h3>
                <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ $b2Desc }}</p>
                <span class="font-bold text-sm flex items-center gap-1 group-hover:gap-2 transition-all" style="color: {{ $b2Color }}">مشاهده <span class="material-symbols-outlined text-sm rtl:rotate-180">chevron_right</span></span>
            </div>
            @if($b2Img)<div style="width:140px; flex-shrink:0; align-self:stretch; display:flex; align-items:center; justify-content:center; padding:4px; overflow:hidden;"><img src="{{ url('storage/' . $b2Img) }}" alt="{{ $b2Title }}" style="max-width:100%; max-height:100%; width:auto; height:auto; object-fit:contain; display:block; transition:transform .5s;" class="group-hover:scale-105"></div>@endif
        </a>
    </div>
    @endif
</section>

@else
{{-- حالت تصویری --}}
@php
    $showSideBanners = isset($cfg['show_side_banners']) ? (bool)$cfg['show_side_banners'] : true;
    $heroBanners = $cfg['image_banners'] ?? [];
    // backward compat: ساخت یک اسلاید از config قدیمی
    if (empty($heroBanners) && (!empty($cfg['title']) || !empty($cfg['subtitle']) || !empty($cfg['button_text']) || !empty($cfg['custom_image']))) {
        $heroBanners = [[
            'title'          => $cfg['title'] ?? '',
            'subtitle'       => $cfg['subtitle'] ?? '',
            'button_text'    => $cfg['button_text'] ?? '',
            'button_url'     => $cfg['button_url'] ?? '',
            'bg_color'       => $cfg['bg_color'] ?? '#1e40af',
            'text_color'     => $cfg['text_color'] ?? '#ffffff',
            'btn_bg'         => $cfg['btn_bg'] ?? '#3b82f6',
            'btn_text_color' => $cfg['btn_text_color'] ?? '#ffffff',
            'text_position'  => $cfg['text_position'] ?? 'right',
            'custom_image'   => $cfg['custom_image'] ?? null,
        ]];
    }
    $heroBanners = array_values(array_filter((array)$heroBanners, fn($b) => is_array($b)));
    $heroBannerCount = count($heroBanners);

    $sliderCfg = $cfg['image_slider'] ?? [];
    $autoplay = isset($sliderCfg['autoplay']) ? (bool)$sliderCfg['autoplay'] : true;
    $pauseOnHover = isset($sliderCfg['pause_on_hover']) ? (bool)$sliderCfg['pause_on_hover'] : true;
    $showArrows = isset($sliderCfg['show_arrows']) ? (bool)$sliderCfg['show_arrows'] : true;
    $showDots = isset($sliderCfg['show_dots']) ? (bool)$sliderCfg['show_dots'] : true;
    $intervalMs = (int)($sliderCfg['interval_ms'] ?? 5000);
    $transitionMs = (int)($sliderCfg['transition_ms'] ?? 650);
    $heightMobile = (int)($sliderCfg['height_mobile'] ?? 320);
    $heightDesktop = (int)($sliderCfg['height_desktop'] ?? 480);

    $heroImageSliderId = 'hero-image-slider-' . $block['id'];
@endphp
<section class="grid grid-cols-1 {{ $showSideBanners ? 'lg:grid-cols-12' : '' }} gap-6 h-auto lg:h-[480px]">
    <div class="{{ $showSideBanners ? 'lg:col-span-8' : 'col-span-full' }} relative rounded-3xl overflow-hidden shadow-xl-premium"
         style="background-color:#0f172a;">

        @if($heroBannerCount > 0)
        <div id="{{ $heroImageSliderId }}"
             class="hero-image-slider"
             data-autoplay="{{ $autoplay ? '1' : '0' }}"
             data-interval="{{ max(1500, $intervalMs) }}"
             data-transition="{{ max(200, $transitionMs) }}"
             data-pause-hover="{{ $pauseOnHover ? '1' : '0' }}"
             data-height-mobile="{{ max(220, $heightMobile) }}"
             data-height-desktop="{{ max(320, $heightDesktop) }}"
             style="position:relative; width:100%; min-height:{{ max(220, $heightMobile) }}px;">

            @foreach($heroBanners as $i => $bn)
                @php
                    $bnTitle = $bn['title'] ?? '';
                    $bnSub = $bn['subtitle'] ?? '';
                    $bnBtnTxt = $bn['button_text'] ?? '';
                    $bnBtnUrl = $bn['button_url'] ?? '';
                    $bnBg = $bn['bg_color'] ?? ($cfg['bg_color'] ?? '#1e40af');
                    $bnTextColor = $bn['text_color'] ?? ($cfg['text_color'] ?? '#ffffff');
                    $bnBtnBg = $bn['btn_bg'] ?? ($cfg['btn_bg'] ?? '#3b82f6');
                    $bnBtnTextColor = $bn['btn_text_color'] ?? ($cfg['btn_text_color'] ?? '#ffffff');
                    $bnTextPos = $bn['text_position'] ?? ($cfg['text_position'] ?? 'right');
                    $bnImg = $bn['custom_image'] ?? null;
                    $hasText = !empty($bnTitle) || !empty($bnSub) || !empty($bnBtnTxt);
                    $slideContentStyle = match($bnTextPos) {
                        'center' => 'position:absolute; bottom:0; left:0; right:0; padding:2rem; z-index:20; display:flex; flex-direction:column; align-items:center; text-align:center;',
                        'left'   => 'position:absolute; bottom:0; left:0; padding:2rem; z-index:20; max-width:42rem; display:flex; flex-direction:column; align-items:flex-start; text-align:left;',
                        default  => 'position:absolute; bottom:0; right:0; padding:2rem; z-index:20; max-width:42rem; display:flex; flex-direction:column; align-items:flex-start; text-align:right;',
                    };
                @endphp

                <div class="hero-image-slide" data-slider="{{ $heroImageSliderId }}"
                     style="position:absolute; inset:0; opacity:{{ $i === 0 ? '1' : '0' }}; transition:opacity {{ max(200, $transitionMs) }}ms ease; pointer-events:{{ $i === 0 ? 'auto' : 'none' }};">
                    {{-- پس زمینه --}}
                    @if($bnImg)
                        <img src="{{ url('storage/' . $bnImg) }}" alt="{{ $bnTitle ?: 'hero' }}"
                             style="position:absolute; inset:0; width:100%; height:100%; object-fit:cover;">
                    @else
                        <div style="position:absolute; inset:0; background-color:{{ $bnBg }};"></div>
                    @endif

                    {{-- overlay --}}
                    @if($hasText)
                        <div style="position:absolute; inset:0; background:linear-gradient(to top, rgba(0,0,0,.85) 0%, rgba(0,0,0,.35) 55%, rgba(0,0,0,.05) 100%);"></div>
                    @endif

                    {{-- clickable layer when no text --}}
                    @if(!$hasText && !empty($bnBtnUrl))
                        <a href="{{ $bnBtnUrl }}" style="position:absolute; inset:0; z-index:15;" aria-label="hero link"></a>
                    @endif

                    {{-- محتوا --}}
                    @if($hasText)
                        <div style="{{ $slideContentStyle }}">
                            @if(!empty($bnTitle))
                                <h2 style="font-size:clamp(1.4rem,4vw,3rem); font-weight:900; margin:0 0 1rem; line-height:1.2; color:{{ $bnTextColor }};">
                                    {{ $bnTitle }}
                                </h2>
                            @endif
                            @if(!empty($bnSub))
                                <p style="font-size:1.05rem; margin:0 0 1.5rem; opacity:.88; color:{{ $bnTextColor }};">{{ $bnSub }}</p>
                            @endif
                            @if(!empty($bnBtnTxt))
                                <a href="{{ !empty($bnBtnUrl) ? $bnBtnUrl : route('listings.index') }}"
                                   style="display:inline-flex; align-items:center; gap:8px; padding:.75rem 2rem; border-radius:.85rem; font-weight:800; font-size:1.05rem; text-decoration:none; transition:transform .2s, opacity .2s; background-color:{{ $bnBtnBg }}; color:{{ $bnBtnTextColor }};"
                                   onmouseover="this.style.opacity='.9';this.style.transform='scale(1.02)'" onmouseout="this.style.opacity='1';this.style.transform='scale(1)'">
                                    <span>{{ $bnBtnTxt }}</span>
                                    <span class="material-symbols-outlined" style="font-size:20px; transform:scaleX(-1);">arrow_right_alt</span>
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            @endforeach

            @if($heroBannerCount > 1 && $showArrows)
                <button type="button" onclick="heroImageSlideMove('{{ $heroImageSliderId }}', -1)"
                        class="hero-image-nav hero-image-prev"
                        style="position:absolute; top:1rem; left:1rem; z-index:30; background:rgba(255,255,255,.15); backdrop-filter:blur(12px) saturate(180%); border:1px solid rgba(255,255,255,.2); color:white; width:44px; height:44px; border-radius:50%; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all .3s;"
                        onmouseover="this.style.background='rgba(255,255,255,.3)';this.style.transform='scale(1.05)'" onmouseout="this.style.background='rgba(255,255,255,.15)';this.style.transform='scale(1)'">
                    <span class="material-symbols-outlined hero-arrow-icon" style="font-size:22px;">chevron_left</span>
                </button>
                <button type="button" onclick="heroImageSlideMove('{{ $heroImageSliderId }}', 1)"
                        class="hero-image-nav hero-image-next"
                        style="position:absolute; top:1rem; left:4rem; z-index:30; background:rgba(255,255,255,.15); backdrop-filter:blur(12px) saturate(180%); border:1px solid rgba(255,255,255,.2); color:white; width:44px; height:44px; border-radius:50%; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all .3s;"
                        onmouseover="this.style.background='rgba(255,255,255,.3)';this.style.transform='scale(1.05)'" onmouseout="this.style.background='rgba(255,255,255,.15)';this.style.transform='scale(1)'">
                    <span class="material-symbols-outlined hero-arrow-icon" style="font-size:22px;">chevron_right</span>
                </button>
            @endif

            @if($heroBannerCount > 1 && $showDots)
                <div style="position:absolute; bottom:1rem; left:50%; transform:translateX(-50%); display:flex; gap:.4rem; z-index:30;">
                    @for($i=0; $i<$heroBannerCount; $i++)
                        <button type="button" onclick="heroImageGoTo('{{ $heroImageSliderId }}', {{ $i }})"
                                class="hero-image-dot" data-slider="{{ $heroImageSliderId }}" data-index="{{ $i }}"
                                style="width:{{ $i === 0 ? '24px' : '8px' }}; height:8px; border-radius:999px; border:none; cursor:pointer; transition:all .3s; background:{{ $i === 0 ? 'white' : 'rgba(255,255,255,.4)' }};"></button>
                    @endfor
                </div>
            @endif
        </div>
        @else
            <div style="display:flex; align-items:center; justify-content:center; min-height:300px; color:rgba(255,255,255,.6);">
                <p>بنری برای نمایش تنظیم نشده است</p>
            </div>
        @endif
    </div>

    @if($showSideBanners)
    <div class="lg:col-span-4 flex flex-col gap-6">
        @php
            $b1Tag   = $cfg['side_banner1_tag']   ?? 'محصولات دیجیتال';
            $b1Title = $cfg['side_banner1_title']  ?? 'گوشی و تبلت';
            $b1Desc  = $cfg['side_banner1_desc']   ?? 'جدیدترین محصولات در مزایده';
            $b1Url   = $cfg['side_banner1_url']    ?? route('listings.index');
            $b1Bg    = $cfg['side_banner1_bg']     ?? '#e0e7ff';
            $b1Color = $cfg['side_banner1_color']  ?? '#3b82f6';
            $b1Img   = $cfg['side_banner1_image']  ?? null;

            $b2Tag   = $cfg['side_banner2_tag']    ?? 'ساعت و جواهرات';
            $b2Title = $cfg['side_banner2_title']  ?? 'ساعت‌های کلاسیک';
            $b2Desc  = $cfg['side_banner2_desc']   ?? 'مزایده برندهای معتبر';
            $b2Url   = $cfg['side_banner2_url']    ?? route('listings.index');
            $b2Bg    = $cfg['side_banner2_bg']     ?? '#fff7ed';
            $b2Color = $cfg['side_banner2_color']  ?? '#f97316';
            $b2Img   = $cfg['side_banner2_image']  ?? null;
        @endphp

        {{-- بنر کناری ۱ --}}
        <a href="{{ $b1Url ?: route('listings.index') }}"
           class="flex-1 relative rounded-3xl overflow-hidden flex items-center group shadow-soft hover:shadow-medium transition-all duration-300"
           style="background-color: {{ $b1Bg }}; min-height:0;">
            <div class="flex-1 p-6 z-10 min-w-0">
                <span class="font-bold text-sm block mb-1.5" style="color: {{ $b1Color }}">{{ $b1Tag }}</span>
                <h3 class="text-lg font-black text-gray-900 mb-1.5 leading-tight">{{ $b1Title }}</h3>
                <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ $b1Desc }}</p>
                <span class="font-bold text-sm flex items-center gap-1 group-hover:gap-2 transition-all" style="color: {{ $b1Color }}">
                    مشاهده <span class="material-symbols-outlined text-sm rtl:rotate-180">chevron_right</span>
                </span>
            </div>
            @if($b1Img)
                <div style="width:140px; flex-shrink:0; align-self:stretch; display:flex; align-items:center; justify-content:center; padding:4px; overflow:hidden;">
                    <img src="{{ url('storage/' . $b1Img) }}" alt="{{ $b1Title }}"
                         style="max-width:100%; max-height:100%; width:auto; height:auto; object-fit:contain; display:block; transition:transform .5s;"
                         class="group-hover:scale-105">
                </div>
            @endif
        </a>

        {{-- بنر کناری ۲ --}}
        <a href="{{ $b2Url ?: route('listings.index') }}"
           class="flex-1 relative rounded-3xl overflow-hidden flex items-center group shadow-soft hover:shadow-medium transition-all duration-300"
           style="background-color: {{ $b2Bg }}; min-height:0;">
            <div class="flex-1 p-6 z-10 min-w-0">
                <span class="font-bold text-sm block mb-1.5" style="color: {{ $b2Color }}">{{ $b2Tag }}</span>
                <h3 class="text-lg font-black text-gray-900 mb-1.5 leading-tight">{{ $b2Title }}</h3>
                <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ $b2Desc }}</p>
                <span class="font-bold text-sm flex items-center gap-1 group-hover:gap-2 transition-all" style="color: {{ $b2Color }}">
                    مشاهده <span class="material-symbols-outlined text-sm rtl:rotate-180">chevron_right</span>
                </span>
            </div>
            @if($b2Img)
                <div style="width:140px; flex-shrink:0; align-self:stretch; display:flex; align-items:center; justify-content:center; padding:4px; overflow:hidden;">
                    <img src="{{ url('storage/' . $b2Img) }}" alt="{{ $b2Title }}"
                         style="max-width:100%; max-height:100%; width:auto; height:auto; object-fit:contain; display:block; transition:transform .5s;"
                         class="group-hover:scale-105">
                </div>
            @endif
        </a>
    </div>
    @endif
</section>
@endif
@endif

{{-- ===== CATEGORIES ===== --}}
@if($block['type'] === 'categories')
@php
    $catStyle = $cfg['style'] ?? 'circle';
    $catViewMoreColor = $cfg['view_more_color'] ?? '#2563eb';
    $catCount = (int)($cfg['count'] ?? 8);
    
    // اگر دسته‌بندی‌های خاصی انتخاب شده باشند، از آنها استفاده کن
    if (!empty($cfg['category_ids']) && is_array($cfg['category_ids'])) {
        $selectedCatIds = array_map('intval', $cfg['category_ids']);
        $dbCats = \App\Models\Category::whereIn('id', $selectedCatIds)
            ->orderByRaw('FIELD(id, ' . implode(',', $selectedCatIds) . ')')
            ->take($catCount)
            ->get();
    } else {
        // در غیر این صورت، همه دسته‌های سطح یک را نمایش بده
        $dbCats = \App\Models\Category::whereNull('parent_id')
            ->orderBy('name')
            ->take($catCount)
            ->get();
    }
@endphp
<section>
    <div class="flex items-center justify-between mb-8">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-gradient-to-br from-indigo-50 to-violet-50 rounded-2xl flex items-center justify-center">
                <span class="material-symbols-outlined text-primary text-xl">category</span>
            </div>
            <h2 class="text-2xl font-black text-surface-900">{{ $cfg['title'] ?? 'دسته‌بندی‌ها' }}</h2>
        </div>
        <a class="px-5 py-2.5 text-sm font-bold transition-all rounded-2xl hover:shadow-soft" style="color: {{ $catViewMoreColor }}; background-color: {{ $catViewMoreColor }}10; text-decoration: none;" 
           href="{{ route('categories.index') }}"
           onmouseover="this.style.backgroundColor='{{ $catViewMoreColor }}20';"
           onmouseout="this.style.backgroundColor='{{ $catViewMoreColor }}10';">
            مشاهده همه
        </a>
    </div>
    <div class="flex gap-6 overflow-x-auto no-scrollbar pb-4 snap-x justify-center flex-wrap">
        @forelse($dbCats as $cat)
        <a href="{{ route('listings.index', ['category' => $cat->slug]) }}"
           class="group snap-center cursor-pointer flex-shrink-0"
           @if($catStyle === 'card') style="width:120px;" @else style="min-width:100px;" @endif>
            @if($catStyle === 'circle')
                <div class="flex flex-col items-center gap-3">
                    <div class="w-20 h-20 rounded-full flex items-center justify-center transition-all duration-300 shadow-sm cat-icon-wrap">
                        <span class="material-symbols-outlined text-3xl text-white transition-colors duration-300">{{ $cat->icon ?? 'category' }}</span>
                    </div>
                    <span class="text-sm font-medium text-gray-700 group-hover:text-primary transition-colors text-center leading-tight">{{ $cat->name }}</span>
                </div>
            @elseif($catStyle === 'card')
                <div class="w-full rounded-xl transition-all duration-300 shadow-sm overflow-hidden cat-icon-wrap">
                    <div class="flex items-center justify-center pt-4 pb-2">
                        <span class="material-symbols-outlined text-2xl text-white transition-colors duration-300">{{ $cat->icon ?? 'category' }}</span>
                    </div>
                    <div class="px-2 pb-3 text-center">
                        <span class="text-xs font-semibold text-white leading-tight block transition-colors duration-300">{{ $cat->name }}</span>
                    </div>
                </div>
            @elseif($catStyle === 'image')
                <div class="flex flex-col items-center gap-3">
                    <div class="w-24 h-24 rounded-lg overflow-hidden transition-all duration-300 shadow-md group-hover:shadow-lg group-hover:scale-105">
                        @if($cat->image)
                            <img src="{{ asset('storage/' . $cat->image) }}" alt="{{ $cat->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-primary/20 to-primary/40 flex items-center justify-center">
                                <span class="material-symbols-outlined text-3xl text-white">{{ $cat->icon ?? 'category' }}</span>
                            </div>
                        @endif
                    </div>
                    <span class="text-sm font-medium text-gray-700 group-hover:text-primary transition-colors text-center leading-tight max-w-[100px]">{{ $cat->name }}</span>
                </div>
            @else
                <div class="px-4 py-2 rounded-full text-white transition-all duration-300 text-sm font-medium whitespace-nowrap cat-icon-wrap">
                    {{ $cat->name }}
                </div>
            @endif
        </a>
        @empty
        @foreach([['devices','دیجیتال'],['checkroom','مد'],['diamond','جواهرات'],['chair','دکوراسیون'],['brush','هنر'],['directions_car','خودرو']] as [$ico,$nm])
        <a class="group flex flex-col items-center gap-3 min-w-[100px] snap-center" href="{{ route('listings.index') }}">
            <div class="w-20 h-20 rounded-full flex items-center justify-center transition-all duration-300 shadow-sm cat-icon-wrap">
                <span class="material-symbols-outlined text-3xl text-white transition-colors duration-300">{{ $ico }}</span>
            </div>
            <span class="text-sm font-medium text-gray-700 group-hover:text-primary transition-colors">{{ $nm }}</span>
        </a>
        @endforeach
        @endforelse
    </div>
</section>
@endif

{{-- ===== AUCTION LIST ===== --}}
@if($block['type'] === 'auction_list')
@php
    $fFilter   = $cfg['filter'] ?? 'ending_soon';
    $fCount    = (int)($cfg['count'] ?? 6);
    $fCols     = (int)($cfg['columns'] ?? 3);
    $fBg       = $cfg['bg_color'] ?? '#1e40af';
    $fTextDark = ($cfg['text_color'] ?? 'white') === 'dark';
    $fTitle    = $cfg['title'] ?? 'آگهی‌های ویژه';
    $fCardStyle = $cfg['card_style'] ?? 'classic';
    $fCatIds   = array_filter((array)($cfg['category_ids'] ?? []));
    // همه به integer تبدیل کن
    $fCatIds = array_values(array_map('intval', $fCatIds));

    // اگر دسته‌بندی انتخاب شده، مستقیم از DB بخون تا دقیق‌تر باشه
    if (!empty($fCatIds)) {
        // جمع‌آوری همه ID های زیردسته‌ها
        $allCatIds = $fCatIds;
        foreach ($fCatIds as $catId) {
            $childIds = \App\Models\Category::where('parent_id', $catId)->pluck('id')->toArray();
            $allCatIds = array_merge($allCatIds, array_map('intval', $childIds));
            foreach ($childIds as $childId) {
                $grandChildIds = \App\Models\Category::where('parent_id', $childId)->pluck('id')->toArray();
                $allCatIds = array_merge($allCatIds, array_map('intval', $grandChildIds));
            }
        }
        $allCatIds = array_unique($allCatIds);

        $fQuery = \App\Models\Listing::whereIn('status', ['active', 'ended', 'completed'])
            ->whereIn('category_id', $allCatIds)
            ->with('images', 'category', 'seller')
            ->withCount('bids');

        // active اول، بعد ended/completed
        $activeFirst = "CASE WHEN status = 'active' AND (ends_at IS NULL OR ends_at > NOW()) THEN 0 ELSE 1 END";

        $fListings = match($fFilter) {
            'most_bids'     => $fQuery->orderByRaw($activeFirst)->orderByDesc('bids_count'),
            'highest_price' => $fQuery->orderByRaw($activeFirst)->orderByRaw('COALESCE((SELECT MAX(amount) FROM bids WHERE bids.listing_id = listings.id), starting_price) DESC'),
            'lowest_price'  => $fQuery->orderByRaw($activeFirst)->orderByRaw('COALESCE((SELECT MAX(amount) FROM bids WHERE bids.listing_id = listings.id), starting_price) ASC'),
            'newest'        => $fQuery->orderByRaw($activeFirst)->orderByDesc('created_at'),
            'ending_soon'   => $fQuery->orderByRaw($activeFirst)->orderBy('ends_at'),
            default         => $fQuery->orderByRaw($activeFirst)->orderBy('ends_at'),
        };
        $fListings = $fListings->take($fCount)->get();
    } else {
        // بدون فیلتر دسته‌بندی از collection موجود استفاده کن
        // active اول، بعد ended/completed
        $fListings = $allListings->whereIn('status', ['active', 'ended', 'completed']);
        $fListings = $fListings->sortBy(function($l) use ($fFilter) {
            $isActive = $l->status === 'active' && ($l->ends_at === null || \Carbon\Carbon::parse($l->ends_at)->isFuture());
            $priority = $isActive ? 0 : 1;
            $secondary = match($fFilter) {
                'most_bids'     => -((int)($l->bids_count ?? 0)),
                'highest_price' => -(float)($l->starting_price ?? 0),
                'lowest_price'  => (float)($l->starting_price ?? 0),
                'newest'        => -strtotime($l->created_at ?? ''),
                default         => strtotime($l->ends_at ?? '9999-12-31'),
            };
            return [$priority, $secondary];
        });
        $fListings = $fListings->values()->take($fCount);
    }
    $fColsMap = [2=>'grid-cols-1 sm:grid-cols-2', 3=>'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3', 4=>'grid-cols-1 sm:grid-cols-2 lg:grid-cols-4'];
    $fScrollMode = !empty($cfg['scroll_mode']) && ($cfg['scroll_mode'] == 1 || $cfg['scroll_mode'] === '1');

    // ساخت URL داینامیک برای دکمه مشاهده بیشتر
    $viewMoreParams = ['sort' => $fFilter];
    if (!empty($fCatIds)) {
        if (count($fCatIds) === 1) {
            // یک دسته - از slug استفاده کن
            $singleCat = \App\Models\Category::find($fCatIds[0]);
            if ($singleCat) $viewMoreParams['category'] = $singleCat->slug;
        } else {
            // چند دسته - از category_ids[] استفاده کن
            $viewMoreParams['category_ids'] = $fCatIds;
        }
    }
    $viewMoreUrl = route('listings.index', $viewMoreParams);
    $fViewMoreColor = $cfg['view_more_color'] ?? '#60a5fa';
@endphp
@if($fListings->isNotEmpty())
@if(!$fScrollMode)
<section class="rounded-3xl overflow-hidden p-8 shadow-soft border border-surface-100/60" style="background-color: {{ $fBg }}">
    <div class="flex items-center justify-between mb-8">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 {{ $fTextDark ? 'bg-gray-900/10' : 'bg-white/20' }} rounded-2xl flex items-center justify-center">
                <span class="material-symbols-outlined {{ $fTextDark ? 'text-gray-900' : 'text-white' }} text-xl">gavel</span>
            </div>
            <div>
                <h2 class="text-2xl font-black {{ $fTextDark ? 'text-gray-900' : 'text-white' }}">{{ $fTitle }}</h2>
                @if(!empty($cfg['subtitle']))
                    <p class="{{ $fTextDark ? 'text-gray-600' : 'text-white/70' }} text-sm mt-0.5">{{ $cfg['subtitle'] }}</p>
                @endif
            </div>
        </div>
        <a href="{{ $viewMoreUrl }}" class="px-5 py-2.5 text-sm font-bold transition-all rounded-2xl hover:shadow-soft mr-auto" style="color: {{ $fViewMoreColor }}; background-color: {{ $fViewMoreColor }}10; text-decoration: none;"
           onmouseover="this.style.backgroundColor='{{ $fViewMoreColor }}20';"
           onmouseout="this.style.backgroundColor='{{ $fViewMoreColor }}10';">
            مشاهده همه
        </a>
    </div>
    <div class="grid {{ $fColsMap[$fCols] ?? 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3' }} gap-6">
        @foreach($fListings as $listing)
            <x-listing-card :listing="$listing" :card-style="$fCardStyle" />
        @endforeach
    </div>
</section>
@else
{{-- حالت اسکرول افقی --}}
@php
    $scrollId = 'hscroll-' . $block['id'];
    $scrollVisible = (int)($cfg['scroll_visible'] ?? 3);
    $scrollInterval = (int)($cfg['scroll_interval'] ?? 3);
    // عرض کارت: در دسکتاپ N کارت، در موبایل/تبلت عرض ثابت مناسب
    // از CSS clamp استفاده می‌کنیم: حداقل 260px، حداکثر 1/N عرض container
    $cardWidthStyle = "clamp(260px, calc((100% - " . (($scrollVisible - 1) * 16) . "px) / {$scrollVisible}), 400px)";
@endphp
<section class="rounded-3xl overflow-hidden p-8 shadow-soft border border-surface-100/60" style="background-color: {{ $fBg }}">
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 {{ $fTextDark ? 'bg-gray-900/10' : 'bg-white/20' }} rounded-2xl flex items-center justify-center">
                <span class="material-symbols-outlined {{ $fTextDark ? 'text-gray-900' : 'text-white' }} text-xl">gavel</span>
            </div>
            <div>
                <h2 class="text-2xl font-black {{ $fTextDark ? 'text-gray-900' : 'text-white' }}">{{ $fTitle }}</h2>
                @if(!empty($cfg['subtitle']))
                    <p class="{{ $fTextDark ? 'text-gray-600' : 'text-white/70' }} text-sm mt-0.5">{{ $cfg['subtitle'] }}</p>
                @endif
            </div>
        </div>
        <div class="flex items-center gap-2 mr-auto">
            <button onclick="hscrollMove('{{ $scrollId }}', 1)"
                    style="width:40px; height:40px; border-radius:50%; border:1px solid rgba(255,255,255,.2); cursor:pointer; display:flex; align-items:center; justify-content:center; background:rgba(255,255,255,.15); backdrop-filter:blur(12px) saturate(180%); color:white; transition:all .3s; flex-shrink:0;"
                    onmouseover="this.style.background='rgba(255,255,255,.3)';this.style.transform='scale(1.05)'" onmouseout="this.style.background='rgba(255,255,255,.15)';this.style.transform='scale(1)'">
                <span class="material-symbols-outlined" style="font-size:20px;">chevron_right</span>
            </button>
            <button onclick="hscrollMove('{{ $scrollId }}', -1)"
                    style="width:40px; height:40px; border-radius:50%; border:1px solid rgba(255,255,255,.2); cursor:pointer; display:flex; align-items:center; justify-content:center; background:rgba(255,255,255,.15); backdrop-filter:blur(12px) saturate(180%); color:white; transition:all .3s; flex-shrink:0;"
                    onmouseover="this.style.background='rgba(255,255,255,.3)';this.style.transform='scale(1.05)'" onmouseout="this.style.background='rgba(255,255,255,.15)';this.style.transform='scale(1)'">
                <span class="material-symbols-outlined" style="font-size:20px;">chevron_left</span>
            </button>
            <a href="{{ $viewMoreUrl }}" class="px-5 py-2.5 text-sm font-bold transition-all rounded-2xl hover:shadow-soft" style="color: {{ $fViewMoreColor }}; background-color: {{ $fViewMoreColor }}10; text-decoration: none;"
               onmouseover="this.style.backgroundColor='{{ $fViewMoreColor }}20';"
               onmouseout="this.style.backgroundColor='{{ $fViewMoreColor }}10';">
                مشاهده همه
            </a>
        </div>
    </div>
    <div id="{{ $scrollId }}"
         style="display:flex; gap:1rem; overflow-x:auto; padding:0.5rem 0.25rem 1rem; scroll-snap-type:x mandatory; -webkit-overflow-scrolling:touch; scrollbar-width:none; cursor:grab; user-select:none;"
         onmouseenter="hscrollPause('{{ $scrollId }}')" onmouseleave="hscrollResume('{{ $scrollId }}')">
        @foreach($fListings as $listing)
        <div data-hscroll-item style="flex:0 0 {{ $cardWidthStyle }}; scroll-snap-align:start;">
            <x-listing-card :listing="$listing" :card-style="$fCardStyle" />
        </div>
        @endforeach
    </div>
</section>
<script>
(function(){
    const id = '{{ $scrollId }}';
    const el = document.getElementById(id);
    if (!el) return;
    const intervalMs = {{ $scrollInterval }} * 1000;
    let timer = null, paused = false, isDragging = false;

    function cardW() {
        const c = el.querySelector('[data-hscroll-item]');
        return c ? c.offsetWidth + 16 : 280;
    }

    // Chrome RTL: scrollLeft=0 → اول لیست (راست)، scrollLeft=-max → آخر لیست (چپ)
    // اسکرول به چپ (آگهی بعدی) = scrollLeft منفی‌تر = scrollBy(-cardW)
    function autoStep() {
        if (paused || isDragging) return;
        const cw = cardW();
        const max = el.scrollWidth - el.clientWidth;
        // نرمال‌سازی: مقدار مطلق scrollLeft
        const absScroll = Math.abs(el.scrollLeft);
        if (absScroll >= max - cw / 2) {
            // به آخر رسیدیم، برگرد اول
            el.scrollTo({ left: 0, behavior: 'smooth' });
        } else {
            el.scrollBy({ left: -cw, behavior: 'smooth' });
        }
    }

    function start() {
        if (intervalMs <= 0) return;
        stop();
        timer = setInterval(autoStep, intervalMs);
    }
    function stop() { clearInterval(timer); timer = null; }

    // drag: موس به راست = scrollLeft بیشتر (به اول)، موس به چپ = scrollLeft کمتر (به آخر)
    let startX = 0, startScroll = 0;
    el.addEventListener('mousedown', e => {
        if (e.button !== 0) return;
        isDragging = true;
        startX = e.pageX; startScroll = el.scrollLeft;
        el.style.cursor = 'grabbing';
        el.style.scrollSnapType = 'none';
        stop(); e.preventDefault();
    });
    document.addEventListener('mousemove', e => {
        if (!isDragging) return;
        // Chrome RTL: scrollLeft منفی است، موس به راست = برگشت به اول = scrollLeft به سمت 0
        el.scrollLeft = startScroll + (e.pageX - startX);
    });
    document.addEventListener('mouseup', () => {
        if (!isDragging) return;
        isDragging = false;
        el.style.cursor = 'grab';
        el.style.scrollSnapType = 'x mandatory';
        if (!paused) start();
    });

    el.addEventListener('mouseenter', () => { paused = true; stop(); });
    el.addEventListener('mouseleave', () => { if (!isDragging) { paused = false; start(); } });

    // دکمه راست (chevron_right) = آگهی قبلی = scrollLeft بیشتر = +cardW
    // دکمه چپ (chevron_left) = آگهی بعدی = scrollLeft کمتر = -cardW
    const _p = window.hscrollPause  || function(){};
    const _r = window.hscrollResume || function(){};
    const _m = window.hscrollMove   || function(){};
    window.hscrollPause  = function(i){ if(i===id){ paused=true; stop(); } else _p(i); };
    window.hscrollResume = function(i){ if(i===id){ if(!isDragging){ paused=false; start(); } } else _r(i); };
    window.hscrollMove   = function(i, dir){
        if(i===id){
            stop();
            // dir=1 → دکمه راست → آگهی قبلی → scrollLeft به سمت 0 → +cardW
            // dir=-1 → دکمه چپ → آگهی بعدی → scrollLeft منفی‌تر → -cardW
            el.scrollBy({ left: dir * cardW(), behavior: 'smooth' });
            if(!paused) setTimeout(start, 800);
        } else _m(i, dir);
    };

    // صبر کن DOM کامل render بشه بعد شروع کن
    setTimeout(start, 300);
})();
</script>
@endif
@endif
@endif

{{-- ===== TRUST BADGES ===== --}}
@if($block['type'] === 'trust_badges')
@php
    $badges = collect($cfg['badges'] ?? []);
    $badgeCount = $badges->count();
    // max 4 per row on desktop, responsive on smaller screens
    $badgeCols = min($badgeCount, 4);
@endphp
@if($badges->isNotEmpty())
<section style="display:grid; grid-template-columns:repeat({{ $badgeCols }}, 1fr); gap:1.5rem; padding:2rem 0; border-top:1px solid #e5e7eb;"
         class="trust-badges-grid">
    @foreach($badges as $badge)
    <div class="flex items-center gap-4 bg-white p-6 rounded-2xl shadow-soft border border-surface-100/80 hover:shadow-medium hover:-translate-y-0.5 transition-all duration-300">
        <div class="w-14 h-14 bg-gradient-to-br from-indigo-50 to-violet-50 text-primary rounded-2xl flex items-center justify-center flex-shrink-0">
            <span class="material-symbols-outlined text-3xl">{{ $badge['icon'] ?? 'verified' }}</span>
        </div>
        <div>
            <h3 class="font-bold text-surface-900">{{ $badge['title'] ?? '' }}</h3>
            <p class="text-xs text-surface-500 mt-1 leading-relaxed">{{ $badge['desc'] ?? '' }}</p>
        </div>
    </div>
    @endforeach
</section>
@endif
@endif

{{-- ===== STATS ===== --}}
@if($block['type'] === 'stats')
@php
    $statItems = collect($cfg['items'] ?? []);
    $statCount = $statItems->count();
    $statCols = min($statCount, 6);
@endphp
@if($statItems->isNotEmpty())
<section style="display:grid; grid-template-columns:repeat({{ $statCols }}, 1fr); gap:1.5rem;"
         class="stats-grid">
    @foreach($statItems as $stat)
    <div class="bg-white rounded-3xl p-8 text-center shadow-soft border border-surface-100/80 hover:shadow-medium hover:-translate-y-0.5 transition-all duration-300">
        <div class="w-14 h-14 bg-gradient-to-br from-indigo-50 to-violet-50 text-primary rounded-2xl flex items-center justify-center mx-auto mb-4">
            <span class="material-symbols-outlined text-2xl">{{ $stat['icon'] ?? 'star' }}</span>
        </div>
        <div class="text-3xl font-black text-surface-900 mb-1">{{ $stat['value'] ?? '' }}</div>
        <div class="text-sm text-surface-500">{{ $stat['label'] ?? '' }}</div>
    </div>
    @endforeach
</section>
@endif
@endif

{{-- ===== NEWSLETTER ===== --}}
@if($block['type'] === 'newsletter')
@php
    $nlTitle = $cfg['title'] ?? 'عضویت در خبرنامه';
    $nlSubtitle = $cfg['subtitle'] ?? 'از جدیدترین مزایده‌ها باخبر شوید';
    $nlBg = $cfg['bg_color'] ?? '#1e40af';
@endphp
<section class="newsletter-section rounded-3xl overflow-hidden shadow-xl-premium" style="background:linear-gradient(135deg, {{ $nlBg }} 0%, {{ $nlBg }}dd 100%);">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center p-10 md:p-14">
        <div class="text-white">
            <div class="inline-flex items-center gap-2 bg-white/15 backdrop-blur-xl border border-white/20 px-4 py-2 rounded-2xl mb-5">
                <span class="material-symbols-outlined text-lg">mail</span>
                <span class="text-sm font-semibold">خبرنامه</span>
            </div>
            <h2 class="text-3xl md:text-4xl font-black mb-4 leading-tight">{{ $nlTitle }}</h2>
            <p class="text-white/85 text-base md:text-lg leading-relaxed">{{ $nlSubtitle }}</p>
        </div>
        <div>
            <form id="newsletter-form-{{ $block['id'] }}" class="flex flex-col sm:flex-row gap-3" onsubmit="subscribeNewsletter(event, '{{ $block['id'] }}')">
                @csrf
                <input type="email" name="email" required placeholder="ایمیل شما"
                       class="flex-1 px-6 py-4 rounded-2xl text-gray-900 border-2 border-transparent focus:outline-none focus:border-white/50 shadow-lg text-sm">
                <button type="submit" class="bg-white text-gray-900 font-bold px-8 py-4 rounded-2xl hover:shadow-2xl transition-all flex items-center justify-center gap-2 whitespace-nowrap hover:-translate-y-0.5">
                    <span>عضویت</span>
                    <span class="material-symbols-outlined text-lg">arrow_left</span>
                </button>
            </form>
            <div id="newsletter-message-{{ $block['id'] }}" class="mt-3 text-sm text-white/90 hidden"></div>
        </div>
    </div>
</section>
@endif

{{-- ===== BANNER ===== --}}
@if($block['type'] === 'banner')
@php
    $bannerItems = $cfg['banners'] ?? [];
    // backward compat: اگه config قدیمی بود، یه بنر از اون بساز
    if (empty($bannerItems) && (!empty($cfg['title']) || !empty($cfg['custom_image']))) {
        $bannerItems = [[
            'title'       => $cfg['title'] ?? '',
            'subtitle'    => $cfg['subtitle'] ?? '',
            'button_text' => $cfg['button_text'] ?? '',
            'button_url'  => $cfg['button_url'] ?? '',
            'bg_color'    => $cfg['bg_color'] ?? '#f59e0b',
            'custom_image'=> $cfg['custom_image'] ?? '',
        ]];
    }
    $bannerCount = count($bannerItems);
@endphp
@if($bannerCount > 0)
@php
    // max 4 per row on desktop
    $bannerCols = min($bannerCount, 4);
@endphp
<section style="display:flex; flex-wrap:wrap; gap:1rem; align-items:flex-start;" class="banner-grid">
    @foreach($bannerItems as $bn)
    @php
        $bnBg    = $bn['bg_color'] ?? '#f59e0b';
        $bnImg   = $bn['custom_image'] ?? '';
        $bnTitle = $bn['title'] ?? '';
        $bnSub   = $bn['subtitle'] ?? '';
        $bnBtnTxt= $bn['button_text'] ?? '';
        $bnBtnUrl= $bn['button_url'] ?? route('listings.index');
        $hasText = !empty($bnTitle) || !empty($bnSub) || !empty($bnBtnTxt);
        // عرض هر بنر بر اساس تعداد
        $bnWidth = $bannerCount === 1 ? '100%' : ($bannerCount === 2 ? 'calc(50% - 0.5rem)' : ($bannerCount === 3 ? 'calc(33.333% - 0.667rem)' : 'calc(25% - 0.75rem)'));
    @endphp
    <a href="{{ $bnBtnUrl ?: route('listings.index') }}"
       class="rounded-3xl overflow-hidden relative flex group cursor-pointer shadow-soft hover:shadow-medium transition-all duration-300"
       style="background-color: {{ $bnBg }}; text-decoration:none; width:{{ $bnWidth }}; flex-shrink:0;">
        @if($bnImg)
            @if(!$hasText)
                {{-- فقط عکس — سایز بر اساس عکس --}}
                <img src="{{ url('storage/' . $bnImg) }}" class="w-full h-auto object-contain group-hover:opacity-90 transition-opacity" style="display:block;">
            @else
                {{-- عکس + متن --}}
                <img src="{{ url('storage/' . $bnImg) }}" class="absolute inset-0 w-full h-full object-cover opacity-40 group-hover:opacity-50 transition-opacity">
            @endif
        @endif
        @if($hasText)
        <div class="relative z-10 flex items-center justify-between p-6 w-full" style="min-height:140px;">
            <div class="text-white flex-1 min-w-0">
                @if($bnTitle)<h2 class="text-2xl font-black mb-1 leading-tight">{{ $bnTitle }}</h2>@endif
                @if($bnSub)<p class="text-white/80">{{ $bnSub }}</p>@endif
            </div>
            @if($bnBtnTxt)
            <span class="bg-white text-gray-900 font-bold px-6 py-2.5 rounded-2xl hover:shadow-lg transition-all flex-shrink-0 mr-4 text-sm whitespace-nowrap group-hover:-translate-y-0.5">
                {{ $bnBtnTxt }}
            </span>
            @endif
        </div>
        @endif
    </a>
    @endforeach
</section>
@endif
@endif

{{-- ===== TEXT BLOCK ===== --}}
@if($block['type'] === 'text_block')
<section class="py-4" style="text-align: {{ $cfg['align'] ?? 'center' }}">
    <div class="prose max-w-none text-gray-700">{!! $cfg['content'] ?? '' !!}</div>
</section>
@endif

{{-- ===== DIVIDER ===== --}}
@if($block['type'] === 'divider')
<hr style="border-color: {{ $cfg['color'] ?? '#e5e7eb' }}">
@endif

</div>
@endif

@endforeach

</div>

@push('scripts')
<style>
@media (max-width: 640px) {
    .hero-nav-btn {
        top: 0.65rem !important;
        transform: none !important;
        width: 32px !important;
        height: 32px !important;
    }
    .hero-nav-prev {
        right: auto !important;
        left: 3.2rem !important;
    }
    .hero-nav-next {
        left: 0.6rem !important;
    }

    .hero-image-nav {
        top: 0.65rem !important;
        transform: none !important;
        width: 32px !important;
        height: 32px !important;
    }
    .hero-image-prev {
        right: auto !important;
        left: 3.2rem !important;
    }
    .hero-image-next {
        left: 0.6rem !important;
    }
}
</style>
<script>
// اسلایدر hero
const _sliderState = {};

function slideHero(id, dir) {
    const slides = document.querySelectorAll(`.hero-slide[data-slider="${id}"]`);
    const dots   = document.querySelectorAll(`.hero-dot[data-slider="${id}"]`);
    if (!slides.length) return;

    if (!_sliderState[id]) _sliderState[id] = 0;
    let cur = _sliderState[id];

    // پنهان کردن اسلاید فعلی
    slides[cur].style.opacity = '0';
    slides[cur].style.pointerEvents = 'none';
    if (dots[cur]) { dots[cur].style.width = '8px'; dots[cur].style.background = 'rgba(255,255,255,.4)'; }

    // محاسبه اسلاید بعدی
    cur = (cur + dir + slides.length) % slides.length;
    _sliderState[id] = cur;

    // نمایش اسلاید جدید
    slides[cur].style.opacity = '1';
    slides[cur].style.pointerEvents = 'auto';
    if (dots[cur]) { dots[cur].style.width = '24px'; dots[cur].style.background = 'white'; }
}

function goToSlide(id, index) {
    const slides = document.querySelectorAll(`.hero-slide[data-slider="${id}"]`);
    const dots   = document.querySelectorAll(`.hero-dot[data-slider="${id}"]`);
    if (!slides.length) return;

    const cur = _sliderState[id] || 0;
    slides[cur].style.opacity = '0';
    slides[cur].style.pointerEvents = 'none';
    if (dots[cur]) { dots[cur].style.width = '8px'; dots[cur].style.background = 'rgba(255,255,255,.4)'; }

    _sliderState[id] = index;
    slides[index].style.opacity = '1';
    slides[index].style.pointerEvents = 'auto';
    if (dots[index]) { dots[index].style.width = '24px'; dots[index].style.background = 'white'; }
}

// auto-play هر ۵ ثانیه
document.querySelectorAll('[id^="hero-slider-"]').forEach(el => {
    const id = el.id;
    const slides = el.querySelectorAll('.hero-slide');
    if (slides.length > 1) {
        setInterval(() => slideHero(id, 1), 5000);
    }
});

// ===== Hero Image Slider (admin-configurable) =====
const _heroImageState = {};

function heroImageSetHeight(el) {
    const hm = parseInt(el.dataset.heightMobile || '320', 10) || 320;
    const hd = parseInt(el.dataset.heightDesktop || '480', 10) || 480;
    const isDesktop = window.matchMedia('(min-width: 1024px)').matches;
    el.style.height = (isDesktop ? hd : hm) + 'px';
}

function heroImageApply(id, nextIdx) {
    const slides = document.querySelectorAll(`.hero-image-slide[data-slider="${id}"]`);
    const dots   = document.querySelectorAll(`.hero-image-dot[data-slider="${id}"]`);
    if (!slides.length) return;
    const cur = _heroImageState[id] ?? 0;

    slides[cur].style.opacity = '0';
    slides[cur].style.pointerEvents = 'none';
    if (dots[cur]) { dots[cur].style.width = '8px'; dots[cur].style.background = 'rgba(255,255,255,.4)'; }

    _heroImageState[id] = nextIdx;
    slides[nextIdx].style.opacity = '1';
    slides[nextIdx].style.pointerEvents = 'auto';
    if (dots[nextIdx]) { dots[nextIdx].style.width = '24px'; dots[nextIdx].style.background = 'white'; }
}

function heroImageSlideMove(id, dir) {
    const slides = document.querySelectorAll(`.hero-image-slide[data-slider="${id}"]`);
    if (!slides.length) return;
    const cur = _heroImageState[id] ?? 0;
    const next = (cur + dir + slides.length) % slides.length;
    heroImageApply(id, next);
}

function heroImageGoTo(id, index) {
    const slides = document.querySelectorAll(`.hero-image-slide[data-slider="${id}"]`);
    if (!slides.length) return;
    heroImageApply(id, index);
}

function initHeroImageSlider(el) {
    if (!el || el.dataset.inited === '1') return;
    el.dataset.inited = '1';
    heroImageSetHeight(el);
    window.addEventListener('resize', () => heroImageSetHeight(el));

    const id = el.id;
    const slides = el.querySelectorAll('.hero-image-slide');
    if (slides.length <= 1) return;

    let timer = null;
    const autoplay = el.dataset.autoplay === '1';
    const interval = Math.max(1500, parseInt(el.dataset.interval || '5000', 10) || 5000);
    const pauseHover = el.dataset.pauseHover === '1';

    const start = () => {
        if (!autoplay) return;
        stop();
        timer = setInterval(() => heroImageSlideMove(id, 1), interval);
    };
    const stop = () => { if (timer) { clearInterval(timer); timer = null; } };

    if (pauseHover) {
        el.addEventListener('mouseenter', stop);
        el.addEventListener('mouseleave', start);
    }

    // swipe (touch)
    let sx = null;
    el.addEventListener('touchstart', (e) => { sx = e.touches?.[0]?.clientX ?? null; }, {passive:true});
    el.addEventListener('touchend', (e) => {
        if (sx === null) return;
        const ex = e.changedTouches?.[0]?.clientX ?? sx;
        const dx = ex - sx;
        if (Math.abs(dx) > 40) heroImageSlideMove(id, dx > 0 ? -1 : 1);
        sx = null;
    }, {passive:true});

    start();
}

document.querySelectorAll('.hero-image-slider').forEach(initHeroImageSlider);
</script>

<script>
function subscribeNewsletter(e, blockId) {
    e.preventDefault();
    const form = document.getElementById('newsletter-form-' + blockId);
    const msg = document.getElementById('newsletter-message-' + blockId);
    const btn = form.querySelector('button[type=submit]');
    const email = form.querySelector('input[name=email]').value;

    btn.disabled = true;
    btn.innerHTML = '<span class="material-symbols-outlined animate-spin text-lg">refresh</span>';

    fetch('{{ route("newsletter.subscribe") }}', {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json'},
        body: JSON.stringify({email})
    })
    .then(r => r.json())
    .then(data => {
        msg.textContent = data.message;
        msg.classList.remove('hidden');
        if (data.success) {
            form.reset();
            msg.style.color = '#86efac';
        } else {
            msg.style.color = '#fca5a5';
        }
    })
    .catch(() => {
        msg.textContent = 'خطا در ارسال. لطفاً دوباره تلاش کنید.';
        msg.classList.remove('hidden');
        msg.style.color = '#fca5a5';
    })
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = '<span>عضویت</span><span class="material-symbols-outlined text-lg">arrow_left</span>';
    });
}
</script>

@push('styles')
<style>
/* Trust badges responsive */
@media (max-width: 768px) {
    .trust-badges-grid { grid-template-columns: repeat(2, 1fr) !important; }
}
@media (max-width: 480px) {
    .trust-badges-grid { grid-template-columns: 1fr !important; }
}
/* Stats responsive */
@media (max-width: 768px) {
    .stats-grid { grid-template-columns: repeat(2, 1fr) !important; }
}
@media (max-width: 480px) {
    .stats-grid { grid-template-columns: repeat(2, 1fr) !important; }
}
/* Banner responsive */
@media (max-width: 768px) {
    .banner-grid { grid-template-columns: repeat(2, 1fr) !important; }
}
@media (max-width: 480px) {
    .banner-grid { grid-template-columns: 1fr !important; }
}

@media (max-width: 768px) {
    .hero-arrow-icon {
        transform: scaleX(-1) !important;
    }
}
</style>
@endpush

@endpush

@endsection
