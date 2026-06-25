@extends('layouts.app')

@section('title', e($listing->title))

@php
    // Calculate buy now amounts for modal
    $userParticipation = null;
    $depositPaid = 0;
    $amountToPay = $listing->buy_now_price ?? 0;
    
    if(auth()->check() && $listing->buy_now_price) {
        $userParticipation = \App\Models\AuctionParticipation::where('listing_id', $listing->id)
            ->where('user_id', auth()->id())
            ->where('deposit_status', 'paid')
            ->first();
        
        if($userParticipation) {
            $depositPaid = $userParticipation->deposit_amount;
            $amountToPay = $listing->buy_now_price - $depositPaid;
        }
    }
@endphp

@section('content')
<div class="flex-grow w-full max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="bg-emerald-50 border-2 border-emerald-200 rounded-2xl p-5 flex items-center gap-3">
            <span class="material-symbols-outlined text-emerald-600 text-2xl">check_circle</span>
            <p class="text-emerald-800 font-medium">{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-rose-50 border-2 border-rose-200 rounded-2xl p-5 flex items-center gap-3">
            <span class="material-symbols-outlined text-rose-600 text-2xl">error</span>
            <p class="text-rose-800 font-medium">{{ session('error') }}</p>
        </div>
    @endif

    <!-- بنر تعلیق شده -->
    @if($listing->status === 'suspended')
        @php
            $suspensionHours = (int)\App\Models\SiteSetting::get('suspension_grace_hours', 24);
            $suspendedAt = $listing->suspended_at;
            $deadline = $suspendedAt ? $suspendedAt->copy()->addHours($suspensionHours) : null;
            $hoursLeft = $deadline ? (int)ceil(now()->floatDiffInHours($deadline, false)) : null;
        @endphp
        <div class="bg-rose-50 border-2 border-rose-200 rounded-2xl p-6">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-rose-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                    <span class="material-symbols-outlined text-rose-600 text-2xl">block</span>
                </div>
                <div class="flex-1">
                    <h3 class="text-lg font-bold text-rose-900 mb-1">این آگهی تعلیق شده است</h3>
                    <p class="text-rose-700 text-sm">
                        @if($listing->suspension_reason)
                            دلیل: {{ $listing->suspension_reason }}
                        @else
                            این آگهی توسط مدیریت تعلیق شده و برای عموم قابل مشاهده نیست.
                        @endif
                    </p>
                    @if($deadline && $hoursLeft > 0)
                        <p class="text-amber-700 text-sm mt-2 font-medium">
                            ⚠️ اگر این آگهی تا <strong>{{ \App\Services\PersianNumberService::convertToPersian($hoursLeft) }} ساعت دیگر</strong> اصلاح و فعال نشود، سپرده تمام شرکت‌کنندگان به صورت خودکار آزاد و حراجی ریست می‌شود.
                        </p>
                    @elseif($deadline && $hoursLeft <= 0)
                        <p class="text-rose-700 text-sm mt-2 font-medium">
                            ⏰ مهلت اصلاح به پایان رسیده است. سپرده‌ها به زودی آزاد خواهند شد.
                        </p>
                    @endif
                </div>
                @auth
                    @if(auth()->id() === $listing->seller_id)
                        <a href="{{ route('listings.edit', $listing) }}" class="btn-primary-dyn px-6 py-2.5 text-white font-bold rounded-xl transition-colors flex items-center gap-2">
                            <span class="material-symbols-outlined">edit</span>
                            ویرایش و ارسال مجدد
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    @endif

    <!-- بنر حراجی هنوز شروع نشده -->
    @if($listing->status === 'pending' && !$listing->approved_at)
        <div class="bg-amber-50 border-2 border-amber-200 rounded-2xl p-6">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-amber-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                    <span class="material-symbols-outlined text-amber-600 text-2xl">pending_actions</span>
                </div>
                <div class="flex-1">
                    <h3 class="text-lg font-bold text-amber-900 mb-1">این آگهی در انتظار تایید ادمین است</h3>
                    <p class="text-amber-700 text-sm">پس از تایید توسط مدیریت، آگهی در سایت نمایش داده خواهد شد.</p>
                </div>
            </div>
        </div>
    @elseif($listing->isPending())
        <div class="bg-primary-dyn-8 border-2 border-primary-dyn-15 rounded-2xl p-6">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-primary-dyn-10 rounded-2xl flex items-center justify-center flex-shrink-0">
                    <span class="material-symbols-outlined text-primary-dyn text-2xl">schedule</span>
                </div>
                <div class="flex-1">
                    <h3 class="text-lg font-bold text-surface-900 mb-1">این حراجی هنوز شروع نشده است</h3>
                    <p class="text-surface-600 text-sm">
                        زمان شروع: <span class="font-bold">{{ \App\Services\PersianNumberService::convertToPersian(\App\Services\JalaliDateService::toJalali($listing->starts_at, 'Y/m/d H:i')) }}</span>
                    </p>
                </div>
            </div>
        </div>
    @endif

    <!-- بنر حراجی به پایان رسیده -->
    @if($listing->status === 'failed')
        @if($listing->suspension_reason)
            {{-- failed از طریق تعلیق و عدم اصلاح فروشنده --}}
            <div class="bg-amber-50 border-2 border-amber-200 rounded-2xl p-6">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-amber-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-amber-600 text-2xl">block</span>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-lg font-bold text-amber-900 mb-1">این حراجی به علت تعلیق و عدم اصلاح فروشنده لغو شد</h3>
                        <p class="text-amber-700 text-sm">فروشنده در مهلت مقرر آگهی را اصلاح نکرد. سپرده تمام شرکت‌کنندگان آزاد شده است.</p>
                    </div>
                </div>
            </div>
        @else
            {{-- failed از طریق عدم پرداخت برنده --}}
            <div class="bg-rose-50 border-2 border-rose-200 rounded-2xl p-6">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-rose-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-rose-600 text-2xl">cancel</span>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-lg font-bold text-rose-900 mb-1">این حراجی به دلیل عدم پرداخت برنده ناموفق شد</h3>
                        <p class="text-rose-600 text-sm">برنده مزایده در موعد مقرر پرداخت را انجام نداد و سپرده وی مصادره شد.</p>
                    </div>
                </div>
            </div>
        @endif
    @elseif(($listing->hasEnded() || in_array($listing->status, ['ended', 'completed'])) && $listing->status !== 'suspended')
        @php
            $isCurrentUserWinner = auth()->check() && $listing->current_winner_id === auth()->id();
            $winnerOrder = $isCurrentUserWinner
                ? \App\Models\Order::where('buyer_id', auth()->id())
                    ->whereHas('items', fn($q) => $q->where('listing_id', $listing->id))
                    ->first()
                : null;
            $auctionFullyDone = \App\Models\Order::whereHas('items', fn($q) => $q->where('listing_id', $listing->id))
                ->whereNotIn('status', ['cancelled', 'refunded'])
                ->exists();
        @endphp

        @if($isCurrentUserWinner)
            {{-- پیام ویژه برای خریدار برنده --}}
            <div class="bg-emerald-50 border-2 border-emerald-300 rounded-2xl p-6">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-emerald-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-emerald-600 text-2xl">emoji_events</span>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-lg font-bold text-emerald-900 mb-1">🎉 شما این حراجی را برنده شدید!</h3>
                        <p class="text-emerald-700 text-sm mt-1">برای پیگیری سفارش روی دکمه مقابل کلیک کنید.</p>
                    </div>
                    @if($winnerOrder)
                        <a href="{{ route('orders.show', $winnerOrder) }}" class="btn-primary-dyn px-4 py-2 text-white text-sm font-bold rounded-xl transition-colors flex items-center gap-1 flex-shrink-0">
                            <span class="material-symbols-outlined text-sm">shopping_bag</span>
                            مشاهده سفارش
                        </a>
                    @else
                        <a href="{{ route('checkout.auction', $listing) }}" class="btn-primary-dyn px-4 py-2 text-white text-sm font-bold rounded-xl transition-colors flex items-center gap-1 flex-shrink-0">
                            <span class="material-symbols-outlined text-sm">shopping_cart_checkout</span>
                            تکمیل و پرداخت
                        </a>
                    @endif
                </div>
            </div>
        @else
            {{-- پیام برای بقیه کاربران - فقط نشون بده تموم شده --}}
            <div class="bg-surface-50 border-2 border-surface-200 rounded-2xl p-6">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-surface-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-surface-500 text-2xl">check_circle</span>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-lg font-bold text-surface-900 mb-1">این حراجی تکمیل و به پایان رسیده است</h3>
                        <p class="text-surface-500 text-sm">این آگهی دیگر فعال نیست.</p>
                    </div>
                </div>
            </div>
        @endif
    @endif

    <!-- Breadcrumb -->
    <nav aria-label="Breadcrumb" class="flex text-sm text-surface-500 mb-4">
        <ol class="inline-flex items-center space-x-1 md:space-x-3 space-x-reverse">
            <li class="inline-flex items-center">
                <a class="inline-flex items-center hover:text-primary transition-colors" href="{{ route('listings.index') }}">
                    <span class="material-symbols-outlined text-lg ml-1">home</span>
                    خانه
                </a>
            </li>
            @if($listing->category_id && $categoryPath->isNotEmpty())
                @foreach($categoryPath as $breadCat)
                    <li>
                        <div class="flex items-center">
                            <span class="material-symbols-outlined text-surface-300 mx-1 rtl:rotate-180">chevron_right</span>
                            <a class="hover:text-primary transition-colors" href="{{ route('listings.index', ['category' => $breadCat->slug]) }}">{{ $breadCat->name }}</a>
                        </div>
                    </li>
                @endforeach
            @endif
            <li aria-current="page">
                <div class="flex items-center">
                    <span class="material-symbols-outlined text-surface-300 mx-1 rtl:rotate-180">chevron_right</span>
                    <span class="text-surface-900 font-medium">{{ $listing->title }}</span>
                </div>
            </li>
        </ol>
    </nav>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Left Column - Images & Details -->
        <div class="lg:col-span-7 space-y-4">
            <!-- Main Image -->
            <div class="relative bg-white rounded-3xl overflow-hidden border border-surface-100/80 shadow-soft group">
                <div class="absolute top-4 right-4 z-10 flex gap-2">
                    @if($listing->status === 'active' && $listing->bids()->count() >= 3)
                        <span class="bg-gradient-to-r from-rose-500 to-orange-500 text-white text-xs font-bold px-3 py-1.5 rounded-xl shadow-soft animate-pulse">مزایده داغ</span>
                    @endif
                </div>
                <div class="aspect-[4/3] w-full bg-surface-50 flex items-center justify-center cursor-pointer" onclick="openLightboxFromMain()">
                    @if($listing->images->count() > 0)
                        <img alt="{{ $listing->title }}" class="w-full h-full object-cover" src="{{ url('storage/' . $listing->images->first()->file_path) }}" id="mainImage"/>
                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition-colors flex items-center justify-center">
                            <span class="material-symbols-outlined text-white text-5xl opacity-0 group-hover:opacity-100 transition-opacity">zoom_in</span>
                        </div>
                    @else
                        <span class="material-symbols-outlined text-surface-300" style="font-size: 120px;">image</span>
                    @endif
                </div>
            </div>

            <!-- Thumbnail Carousel -->
            @if($listing->images->count() > 0)
            <div class="relative">
                @if($listing->images->count() > 4)
                <button onclick="scrollGallery(-1)" class="absolute right-0 top-1/2 -translate-y-1/2 z-10 bg-white/90 hover:bg-white text-surface-700 p-2 rounded-full shadow-md transition-all hover:scale-110">
                    <span class="material-symbols-outlined">chevron_right</span>
                </button>
                <button onclick="scrollGallery(1)" class="absolute left-0 top-1/2 -translate-y-1/2 z-10 bg-white/90 hover:bg-white text-surface-700 p-2 rounded-full shadow-md transition-all hover:scale-110">
                    <span class="material-symbols-outlined">chevron_left</span>
                </button>
                @endif
                
                <div id="imageGallery" class="flex gap-3 overflow-x-auto scroll-smooth no-scrollbar pb-2">
                    @foreach($listing->images as $index => $image)
                        <button class="relative rounded-xl overflow-hidden border-2 {{ $loop->first ? 'border-primary' : 'border-surface-200 hover:border-primary/50' }} transition-all thumbnail-btn flex-shrink-0 w-20 h-20 md:w-24 md:h-24 group" 
                                onclick="changeMainImage('{{ url('storage/' . $image->file_path) }}', {{ $index }}, this)"
                                ondblclick="openLightbox({{ $index }})">
                            <img alt="Thumbnail {{ $loop->iteration }}" class="w-full h-full object-cover {{ $loop->first ? '' : 'opacity-80 hover:opacity-100' }}" src="{{ url('storage/' . $image->file_path) }}"/>
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-colors flex items-center justify-center">
                                <span class="material-symbols-outlined text-white text-xl opacity-0 group-hover:opacity-100 transition-opacity">zoom_in</span>
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Lightbox Modal -->
            <div id="lightbox" class="fixed inset-0 bg-black/70 backdrop-blur-sm z-50 hidden items-center justify-center p-4" onclick="closeLightbox()">
                <div class="relative bg-white rounded-2xl shadow-2xl max-w-5xl w-full max-h-[90vh] overflow-hidden" onclick="event.stopPropagation()">
                    <!-- Header -->
                    <div class="absolute top-0 left-0 right-0 bg-gradient-to-b from-black/50 to-transparent p-4 z-10 flex items-center justify-between">
                        <div class="text-white text-sm font-medium bg-black/30 px-3 py-1.5 rounded-full backdrop-blur-sm">
                            <span id="imageCounter">1 / {{ $listing->images->count() }}</span>
                        </div>
                        <button onclick="closeLightbox()" class="text-white hover:bg-white/20 p-2 rounded-full transition-colors backdrop-blur-sm">
                            <span class="material-symbols-outlined text-2xl">close</span>
                        </button>
                    </div>
                    
                    <!-- Navigation Buttons -->
                    @if($listing->images->count() > 1)
                    <button onclick="event.stopPropagation(); previousImage()" class="absolute right-4 top-1/2 -translate-y-1/2 bg-white hover:bg-surface-50 text-surface-700 p-3 rounded-full shadow-lg transition-all hover:scale-110 z-10">
                        <span class="material-symbols-outlined text-2xl">chevron_right</span>
                    </button>
                    
                    <button onclick="event.stopPropagation(); nextImage()" class="absolute left-4 top-1/2 -translate-y-1/2 bg-white hover:bg-surface-50 text-surface-700 p-3 rounded-full shadow-lg transition-all hover:scale-110 z-10">
                        <span class="material-symbols-outlined text-2xl">chevron_left</span>
                    </button>
                    @endif
                    
                    <!-- Main Image -->
                    <div class="flex items-center justify-center bg-surface-50 p-8" style="height: 70vh;">
                        <img id="lightboxImage" class="max-w-full max-h-full object-contain rounded-lg" src="" alt=""/>
                    </div>
                    
                    <!-- Thumbnail Strip -->
                    @if($listing->images->count() > 1)
                    <div class="bg-white border-t border-surface-200 p-4">
                        <div class="flex gap-2 overflow-x-auto no-scrollbar">
                            @foreach($listing->images as $index => $image)
                            <button onclick="event.stopPropagation(); openLightbox({{ $index }})" 
                                    class="lightbox-thumb flex-shrink-0 w-16 h-16 rounded-lg overflow-hidden border-2 transition-all {{ $loop->first ? 'border-primary' : 'border-surface-200 hover:border-primary/50' }}"
                                    data-index="{{ $index }}">
                                <img src="{{ url('storage/' . $image->file_path) }}" class="w-full h-full object-cover" alt="Thumbnail {{ $loop->iteration }}"/>
                            </button>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Buy Now, Seller Info, Shipping - Below Images --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                {{-- Buy Now Section --}}
                @if($listing->buy_now_price && $listing->buy_now_price > 0 && $listing->isActive())
                    <div class="bg-gradient-to-br from-orange-50 to-red-50 rounded-xl border border-orange-200 p-4">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="material-symbols-outlined text-orange-600">shopping_bag</span>
                            <h4 class="font-bold text-gray-900 text-sm">خرید فوری</h4>
                        </div>
                        <div class="mb-3">
                            <div class="text-2xl font-black text-orange-600 mb-1">@price($listing->buy_now_price) <span class="text-sm font-medium">تومان</span></div>
                            <p class="text-xs text-gray-600">بدون انتظار برنده شوید!</p>
                        </div>
                        @auth
                            @if(auth()->user()->role !== 'admin' && $listing->seller_id !== auth()->id())
                                <form id="buyNowForm" action="{{ route('listings.participate', $listing) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="buy_now" value="1">
                                    <button type="button" onclick="showBuyNowConfirmation()" class="w-full py-2.5 bg-gradient-to-r from-orange-500 to-red-500 hover:from-orange-600 hover:to-red-600 text-white text-sm font-bold rounded-lg shadow-md flex items-center justify-center gap-2 transition-all">
                                        <span class="material-symbols-outlined text-lg">shopping_bag</span>
                                        <span>خرید فوری</span>
                                    </button>
                                </form>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="block w-full py-2.5 bg-gradient-to-r from-orange-500 to-red-500 hover:from-orange-600 hover:to-red-600 text-white text-sm font-bold rounded-lg shadow-md flex items-center justify-center gap-2 transition-all">
                                <span class="material-symbols-outlined text-lg">shopping_bag</span>
                                <span>خرید فوری</span>
                            </a>
                        @endauth
                    </div>
                @endif

                {{-- Seller Info --}}
                <div class="bg-white rounded-2xl border border-surface-200 p-4">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="material-symbols-outlined text-primary-dyn">storefront</span>
                        <h4 class="font-bold text-surface-900 text-sm">فروشگاه</h4>
                    </div>
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-12 h-12 rounded-full bg-surface-100 border border-surface-200 flex items-center justify-center overflow-hidden flex-shrink-0">
                            @if($listing->seller->store && $listing->seller->store->logo_path)
                                <img src="{{ Storage::url($listing->seller->store->logo_path) }}" alt="{{ $listing->seller->store->store_name }}" class="w-full h-full object-cover"/>
                            @else
                                <span class="material-symbols-outlined text-surface-400 text-2xl">storefront</span>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <h5 class="font-bold text-surface-900 text-sm truncate">{{ $listing->seller->store->store_name ?? $listing->seller->name }}</h5>
                            <div class="flex items-center gap-1 mt-1">
                                <span class="material-symbols-outlined text-amber-500 text-sm">star</span>
                                <span class="text-xs font-bold text-surface-700">@persian(number_format($listing->seller->seller_rating ?? 0, 1))</span>
                                @if(($listing->seller->seller_rating_count ?? 0) > 0)
                                    <span class="text-xs text-surface-400">(@persian($listing->seller->seller_rating_count) نظر)</span>
                                @else
                                    <span class="text-xs text-surface-400">(بدون نظر)</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @if($listing->seller->store)
                        <a href="{{ route('stores.show', $listing->seller->store->slug) }}" class="block w-full text-center py-2 text-primary-dyn text-sm font-bold hover:bg-primary-dyn-8 rounded-xl transition-colors border border-primary-dyn-15">
                            مشاهده فروشگاه
                        </a>
                    @endif
                </div>

                {{-- Shipping Methods --}}
                @if($listing->shippingMethods && $listing->shippingMethods->count() > 0)
                <div class="bg-primary-dyn-8 rounded-2xl border border-primary-dyn-15 p-4">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="material-symbols-outlined text-primary-dyn">local_shipping</span>
                        <h4 class="font-bold text-surface-900 text-sm">روش‌های ارسال</h4>
                    </div>
                    <div class="space-y-2">
                        @foreach($listing->shippingMethods as $method)
                        <div class="bg-white rounded-xl p-2.5 border border-surface-100">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2 min-w-0 flex-1">
                                    <span class="material-symbols-outlined text-primary-dyn text-base flex-shrink-0">local_shipping</span>
                                    <span class="text-xs font-medium text-surface-900 truncate">{{ $method->name }}</span>
                                </div>
                                <span class="text-xs font-bold text-surface-900 whitespace-nowrap mr-2">
                                    {{ \App\Services\PersianNumberService::convertToPersian(number_format($method->base_cost + $method->pivot->custom_cost_adjustment)) }} تومان
                                </span>
                            </div>
                            @if($method->estimated_days)
                                <p class="text-xs text-surface-500 mt-1 mr-6">
                                    {{ \App\Services\PersianNumberService::convertToPersian($method->estimated_days) }} روز کاری
                                </p>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>


        </div>

        <!-- Right Column - Auction Info -->
        <div class="lg:col-span-5">
            <div class="bg-white rounded-3xl border border-surface-100/80 shadow-large p-5 lg:p-8 sticky top-24">
                <!-- Product Title & Meta -->
                <div class="mb-6">
                    <h1 class="text-2xl lg:text-3xl font-black text-surface-900 mb-3 leading-tight">{{ $listing->title }}</h1>
                    
                    <!-- Tags Section (if exists) -->
                    @php
                        $tagsArray = is_array($listing->tags) ? $listing->tags : (is_string($listing->tags) ? json_decode($listing->tags, true) : []);
                    @endphp
                    @if($tagsArray && count($tagsArray) > 0)
                    <div class="flex flex-wrap gap-2 mb-3">
                        @foreach($tagsArray as $tag)
                            <a href="{{ route('listings.index', ['tag' => trim($tag)]) }}" class="px-2.5 py-1 bg-primary-dyn-8 text-primary-dyn rounded-lg text-xs font-medium hover:bg-primary-dyn-10 transition-colors border border-primary-dyn-15">
                                #{{ trim($tag) }}
                            </a>
                        @endforeach
                    </div>
                    @endif
                    
                    <!-- Meta Info -->
                    <div class="flex items-center gap-2 flex-wrap text-sm text-surface-500">
                        <span class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-lg">category</span>
                            @if($categoryPath->isNotEmpty())
                                {{ $categoryPath->pluck('name')->join(' > ') }}
                            @else
                                بدون دسته‌بندی
                            @endif
                        </span>
                        <span class="w-1 h-1 bg-surface-300 rounded-full"></span>
                        <span class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-lg">visibility</span>
                            {{ \App\Services\PersianNumberService::convertToPersian($listing->views ?? 0) }} بازدید
                        </span>
                        <span class="w-1 h-1 bg-surface-300 rounded-full"></span>
                        @if($listing->condition)
                        @php
                            $conditionConfig = match($listing->condition) {
                                'new'      => ['label' => 'نو - آکبند',  'class' => 'text-emerald-600 bg-emerald-50'],
                                'like_new' => ['label' => 'در حد نو',    'class' => 'text-primary-dyn bg-primary-dyn-8'],
                                'used'     => ['label' => 'دست دوم',     'class' => 'text-amber-600 bg-amber-50'],
                                default    => ['label' => 'نو - آکبند',  'class' => 'text-emerald-600 bg-emerald-50'],
                            };
                        @endphp
                        <span class="{{ $conditionConfig['class'] }} font-bold px-2 py-0.5 rounded text-xs whitespace-nowrap">{{ $conditionConfig['label'] }}</span>
                        @endif
                    </div>
                </div>

                <!-- Auction Timer & Price -->
                <div class="bg-gradient-to-br from-surface-50 to-surface-100/50 rounded-2xl p-6 mb-6 border border-surface-200/60">
                    @if($listing->isActive() && $listing->ends_at)
                        <div class="flex justify-between items-start mb-4 pb-4 border-b border-surface-200 border-dashed flex-wrap gap-2">
                            <span class="text-surface-600 font-medium">زمان باقیمانده:</span>
                            <div class="overflow-x-auto max-w-full">
                                @livewire('auction-countdown', ['listing' => $listing])
                            </div>
                        </div>
                    @elseif($listing->isPending())
                        <div class="flex justify-between items-center mb-4 pb-4 border-b border-surface-200 border-dashed">
                            <span class="text-surface-600 font-medium">زمان شروع:</span>
                            <div class="flex items-center gap-2 text-primary-dyn font-bold text-lg">
                                <span class="material-symbols-outlined">schedule</span>
                                <span>{{ \App\Services\PersianNumberService::convertToPersian(\App\Services\JalaliDateService::toJalali($listing->starts_at, 'Y/m/d H:i')) }}</span>
                            </div>
                        </div>
                    @elseif($listing->hasEnded())
                        <div class="flex justify-between items-center mb-4 pb-4 border-b border-surface-200 border-dashed">
                            <span class="text-surface-600 font-medium">وضعیت:</span>
                            <div class="flex items-center gap-2 text-surface-600 font-bold text-lg">
                                <span class="material-symbols-outlined">event_busy</span>
                                <span>به پایان رسیده</span>
                            </div>
                        </div>
                    @endif
                    
                    <div class="flex justify-between items-end mb-3">
                        <div>
                            <span class="block text-surface-500 text-sm mb-1">
                                @if($listing->bids->count() > 0)
                                    بالاترین پیشنهاد فعلی
                                @else
                                    قیمت پایه
                                @endif
                            </span>
                            <div class="flex items-baseline gap-1">
                                <span class="text-3xl font-black text-primary">
                                    @php
                                        $highestBid = $listing->bids()->orderBy('amount', 'desc')->first();
                                        $currentPrice = $highestBid ? $highestBid->amount : $listing->starting_price;
                                        $isUserWinning = auth()->check() && $highestBid && $highestBid->user_id === auth()->id();
                                    @endphp
                                    @price($currentPrice)
                                </span>
                                <span class="text-surface-500 font-medium">تومان</span>
                            </div>
                            @if($isUserWinning && $listing->status === 'active')
                                <div class="flex items-center gap-1 mt-2 text-sm text-emerald-600">
                                    <span class="material-symbols-outlined text-base">check_circle</span>
                                    <span class="font-medium">شما در حال حاضر بالاترین پیشنهاد را دارید</span>
                                </div>
                            @endif
                        </div>
                        <div class="text-left">
                            <span class="block text-xs text-surface-400 mb-1">تعداد پیشنهادها</span>
                            <span class="font-bold text-surface-800 text-lg">@persian($listing->bids->count()) پیشنهاد</span>
                        </div>
                    </div>
                    
                    {{-- Deposit Info --}}
                    @php
                        $depositSetting = \App\Models\SiteSetting::where('key', 'deposit_type')->first();
                        $depositType = $depositSetting ? $depositSetting->value : 'none';
                        
                        $displayDepositAmount = 0;
                        if ($depositType === 'fixed') {
                            $fixedSetting = \App\Models\SiteSetting::where('key', 'deposit_fixed_amount')->first();
                            $displayDepositAmount = $fixedSetting ? (int)$fixedSetting->value : 0;
                        } elseif ($depositType === 'percentage') {
                            $percentageSetting = \App\Models\SiteSetting::where('key', 'deposit_percentage')->first();
                            $percentage = $percentageSetting ? (float)$percentageSetting->value : 0;
                            $displayDepositAmount = (int)($listing->starting_price * ($percentage / 100));
                        }
                    @endphp
                    @if($displayDepositAmount > 0)
                        <div class="pt-3 border-t border-surface-200">
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-surface-600 flex items-center gap-1">
                                    <span class="material-symbols-outlined text-lg">lock</span>
                                    سپرده شرکت در مزایده:
                                </span>
                                <span class="font-bold text-surface-900">@persian(number_format($displayDepositAmount)) تومان</span>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Bid Form -->
                @auth
                    @if(auth()->user()->role === 'admin')
                        <div class="mb-4">
                            <a href="{{ route('admin.listings.manage', $listing) }}" class="block w-full px-6 py-3 btn-primary-dyn text-white font-bold rounded-xl transition-all shadow-md hover:shadow-lg text-center">
                                <span class="material-symbols-outlined text-lg align-middle ml-1">admin_panel_settings</span>
                                مدیریت حراجی (ادمین)
                            </a>
                        </div>
                    @endif
                    
                    @if($listing->status === 'suspended')
                        <div class="p-6 bg-rose-50 rounded-2xl border-2 border-rose-200 text-center">
                            <span class="material-symbols-outlined text-rose-600 text-5xl mb-3">block</span>
                            <p class="text-lg text-rose-900 font-bold mb-2">این آگهی تعلیق شده است</p>
                            @if($listing->suspension_reason)
                                <p class="text-sm text-rose-700 bg-rose-100 px-4 py-2 rounded-xl inline-block">
                                    <span class="font-bold">دلیل:</span> {{ $listing->suspension_reason }}
                                </p>
                            @endif
                        </div>
                    @elseif(auth()->check() && $listing->seller_id === auth()->id())
                        {{-- Owner of the listing --}}
                        @if(in_array($listing->status, ['ended', 'completed']))
                            @php
                                $order = \App\Models\Order::where('seller_id', $listing->seller_id)
                                    ->whereHas('items', fn($q) => $q->where('listing_id', $listing->id))
                                    ->latest()->first();
                            @endphp
                            <div class="p-6 bg-primary-dyn-8 rounded-2xl border-2 border-primary-dyn-15 text-center">
                                <span class="material-symbols-outlined text-primary-dyn text-5xl mb-3">emoji_events</span>
                                <p class="text-lg text-surface-900 font-bold mb-2">حراجی به پایان رسید</p>
                                @if($listing->current_winner_id)
                                    @php $winner = \App\Models\User::find($listing->current_winner_id); @endphp
                                    <p class="text-sm text-surface-600 mb-4">
                                        برنده: <strong>{{ $winner?->name ?? 'کاربر' }}</strong>
                                        @if($listing->status === 'completed')
                                            - خرید فوری
                                        @endif
                                    </p>
                                @endif
                                @if($order)
                                    <a href="{{ route('orders.show', $order) }}" class="inline-flex items-center gap-2 px-6 py-3 btn-primary-dyn text-white font-bold rounded-xl transition-colors">
                                        <span class="material-symbols-outlined">shopping_bag</span>
                                        مشاهده سفارش
                                    </a>
                                @else
                                    <a href="{{ route('orders.index') }}" class="inline-flex items-center gap-2 px-6 py-3 btn-primary-dyn text-white font-bold rounded-xl transition-colors">
                                        <span class="material-symbols-outlined">shopping_bag</span>
                                        مشاهده سفارشات
                                    </a>
                                @endif
                            </div>
                        @else
                        <div class="p-6 bg-emerald-50 rounded-2xl border-2 border-emerald-200 text-center">
                            <span class="material-symbols-outlined text-emerald-600 text-5xl mb-3">storefront</span>
                            <p class="text-lg text-emerald-900 font-bold mb-3">این حراجی متعلق به شماست</p>
                            <a href="{{ route('listings.edit', $listing) }}" class="inline-flex items-center gap-2 px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl transition-colors">
                                <span class="material-symbols-outlined">edit</span>
                                ویرایش حراجی
                            </a>
                        </div>
                        @endif
                    @elseif($listing->isActive())
                        {{-- Show bidding form directly (no separate participation needed) --}}
                        <div class="space-y-4">
                                @if(session('bid_success'))
                                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl text-sm flex items-center gap-2">
                                        <span class="material-symbols-outlined">check_circle</span>
                                        <span>{{ session('bid_success') }}</span>
                                    </div>
                                @endif

                                @if(session('bid_error'))
                                    <div class="bg-rose-100 border border-rose-400 text-rose-700 px-4 py-3 rounded-xl text-sm flex items-center gap-2">
                                        <span class="material-symbols-outlined">error</span>
                                        <span>{{ session('bid_error') }}</span>
                                    </div>
                                @endif

                                @php
                                    $highestBid = $listing->bids->sortByDesc('amount')->first();
                                    $minimumBid = $highestBid 
                                        ? $highestBid->amount + ($listing->bid_increment ?? 1000)
                                        : $listing->starting_price;
                                    $userWallet = auth()->user()->wallet;
                                    $walletBalance = $userWallet ? $userWallet->balance : 0;
                                    
                                    // Get deposit from site settings
                                    $depositSetting = \App\Models\SiteSetting::where('key', 'deposit_type')->first();
                                    $depositType = $depositSetting ? $depositSetting->value : 'none';
                                    
                                    $depositAmount = 0;
                                    if ($depositType === 'fixed') {
                                        $fixedSetting = \App\Models\SiteSetting::where('key', 'deposit_fixed_amount')->first();
                                        $depositAmount = $fixedSetting ? (int)$fixedSetting->value : 0;
                                    } elseif ($depositType === 'percentage') {
                                        $percentageSetting = \App\Models\SiteSetting::where('key', 'deposit_percentage')->first();
                                        $percentage = $percentageSetting ? (float)$percentageSetting->value : 0;
                                        $depositAmount = (int)($listing->starting_price * ($percentage / 100));
                                    }
                                    
                                    // Check if user has already placed a bid (deposit already paid)
                                    $userHasBid = $listing->bids()->where('user_id', auth()->id())->exists();
                                    
                                    // Calculate required balance (bid + deposit if first bid)
                                    $requiredBalance = $minimumBid;
                                    if (!$userHasBid && $depositAmount > 0) {
                                        $requiredBalance += $depositAmount;
                                    }
                                @endphp

                                <form action="{{ route('bids.store') }}" method="POST" id="bidForm" onsubmit="return validateBid()">
                                    @csrf
                                    <input type="hidden" name="listing_id" value="{{ $listing->id }}">
                                    
                                    <label class="block text-sm font-bold text-surface-700 mb-3">پیشنهاد خود را وارد کنید</label>
                                    
                                    {{-- Deposit Info --}}
                                    @if($depositAmount > 0 && !$userHasBid)
                                        <div class="bg-primary-dyn-8 border border-primary-dyn-15 rounded-xl p-3 mb-3 text-sm">
                                            <div class="flex items-center gap-2 text-surface-700">
                                                <span class="material-symbols-outlined text-lg">info</span>
                                                <span>سپرده شرکت در مزایده: <strong>@persian(number_format($depositAmount))</strong> تومان</span>
                                            </div>
                                            <p class="text-xs text-surface-600 mt-1">این مبلغ برای اولین پیشنهاد شما بلوک می‌شود و پس از پایان مزایده بازگردانده می‌شود</p>
                                        </div>
                                    @endif
                                    
                                    {{-- Wallet Balance Warning - Only for first bid when deposit is required --}}
                                    @if(!$userHasBid && $depositAmount > 0 && $walletBalance < $depositAmount)
                                        <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 mb-3 text-sm">
                                            <div class="flex items-start gap-2 text-amber-800">
                                                <span class="material-symbols-outlined text-lg">warning</span>
                                                <div>
                                                    <p class="font-bold mb-1">موجودی کیف پول شما برای پرداخت سپرده کافی نیست!</p>
                                                    <p class="text-xs">موجودی فعلی: <strong>@persian(number_format($walletBalance))</strong> تومان</p>
                                                    <p class="text-xs">سپرده مزایده: <strong>@persian(number_format($depositAmount))</strong> تومان</p>
                                                    <a href="{{ route('wallet.show') }}" class="inline-block mt-2 px-3 py-1 bg-amber-600 text-white rounded-xl hover:bg-amber-700 transition-colors text-xs font-bold">
                                                        شارژ کیف پول
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                    
                                    <div class="relative mb-4">
                                        <input 
                                            type="number" 
                                            name="amount"
                                            id="bidAmount"
                                            class="block w-full text-center h-14 px-16 bg-surface-50 border-2 border-surface-200 rounded-2xl focus:border-primary focus:ring-2 focus:ring-primary/20 text-xl font-bold transition-all hover:border-surface-300"
                                            value="{{ $minimumBid }}"
                                            min="{{ $minimumBid }}"
                                            step="1000"
                                            required
                                        />
                                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-surface-500 font-medium pointer-events-none">تومان</span>
                                    </div>
                                    
                                    <div id="bidError" class="hidden text-rose-500 text-sm mb-3 flex items-center gap-2">
                                        <span class="material-symbols-outlined text-lg">error</span>
                                        <span id="bidErrorText"></span>
                                    </div>
                                    
                                    @error('amount') 
                                        <p class="text-rose-500 text-sm mb-3">{{ $message }}</p>
                                    @enderror
                                    
                                    <div class="flex gap-2 overflow-x-auto pb-2 no-scrollbar mb-4">
                                        <button type="button" onclick="incrementBid(50000)" class="whitespace-nowrap px-4 py-2 rounded-xl border border-surface-200 hover:border-primary hover:bg-primary-dyn-8 text-sm font-medium text-surface-600 hover:text-primary transition-all">
                                            + @persian(number_format(50000))
                                        </button>
                                        <button type="button" onclick="incrementBid(100000)" class="whitespace-nowrap px-4 py-2 rounded-xl border border-surface-200 hover:border-primary hover:bg-primary-dyn-8 text-sm font-medium text-surface-600 hover:text-primary transition-all">
                                            + @persian(number_format(100000))
                                        </button>
                                        <button type="button" onclick="incrementBid(200000)" class="whitespace-nowrap px-4 py-2 rounded-xl border border-surface-200 hover:border-primary hover:bg-primary-dyn-8 text-sm font-medium text-surface-600 hover:text-primary transition-all">
                                            + @persian(number_format(200000))
                                        </button>
                                    </div>
                                    
                                    <button 
                                        type="submit"
                                        id="submitBidBtn"
                                        class="w-full h-14 btn-primary-dyn text-white text-lg font-bold rounded-2xl shadow-lg flex items-center justify-center gap-2 transition-all transform active:scale-[0.99] disabled:opacity-50 disabled:cursor-not-allowed hover:-translate-y-0.5"
                                        style="box-shadow: 0 4px 14px -2px rgba(var(--color-primary-rgb), 0.4);"
                                        @if($walletBalance < $requiredBalance) disabled @endif
                                    >
                                        <span class="material-symbols-outlined">gavel</span>
                                        <span>ثبت پیشنهاد</span>
                                    </button>
                                    
                                    <p class="text-xs text-center text-surface-500 mt-2">
                                        با ثبت پیشنهاد، <a class="text-primary-dyn hover:underline" href="{{ url('page/terms') }}">قوانین مزایده</a> را می‌پذیرید.
                                    </p>
                                </form>

                                <script>
                                const minimumBid = {{ $minimumBid }};
                                const requiredBalance = {{ $requiredBalance }};
                                const walletBalance = {{ $walletBalance }};
                                const depositAmount = {{ $depositAmount }};
                                const hasParticipated = {{ $userHasBid ? 'true' : 'false' }};
                                
                                // Persian number conversion
                                const persianDigits = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
                                function toPersianNumber(num) {
                                    return num.toString().replace(/\d/g, x => persianDigits[parseInt(x)]);
                                }
                                
                                function formatNumber(num) {
                                    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                                }
                                
                                function incrementBid(amount) {
                                    const input = document.getElementById('bidAmount');
                                    const currentValue = parseInt(input.value) || minimumBid;
                                    input.value = currentValue + amount;
                                    input.focus();
                                    validateBidAmount();
                                }
                                
                                function validateBidAmount() {
                                    const input = document.getElementById('bidAmount');
                                    const errorDiv = document.getElementById('bidError');
                                    const errorText = document.getElementById('bidErrorText');
                                    const submitBtn = document.getElementById('submitBidBtn');
                                    const value = parseInt(input.value) || 0;
                                    
                                    if (value < minimumBid) {
                                        errorDiv.classList.remove('hidden');
                                        errorText.textContent = 'مبلغ پیشنهاد باید حداقل ' + toPersianNumber(formatNumber(minimumBid)) + ' تومان باشد';
                                        submitBtn.disabled = true;
                                        return false;
                                    }
                                    
                                    // Only check balance for first bid (when deposit needs to be paid)
                                    if (!hasParticipated && depositAmount > 0) {
                                        // For first bid, only check if user has enough for deposit
                                        if (walletBalance < depositAmount) {
                                            errorDiv.classList.remove('hidden');
                                            errorText.textContent = 'موجودی کیف پول شما برای پرداخت سپرده کافی نیست. مبلغ سپرده: ' + toPersianNumber(formatNumber(depositAmount)) + ' تومان، موجودی شما: ' + toPersianNumber(formatNumber(walletBalance)) + ' تومان';
                                            submitBtn.disabled = true;
                                            return false;
                                        }
                                    }
                                    // For subsequent bids, no balance check needed (deposit already paid)
                                    
                                    errorDiv.classList.add('hidden');
                                    submitBtn.disabled = false;
                                    return true;
                                }
                                
                                function validateBid() {
                                    return validateBidAmount();
                                }
                                
                                // Update validation on input change
                                document.getElementById('bidAmount').addEventListener('input', validateBidAmount);
                                
                                // Initial validation
                                validateBidAmount();
                                </script>
                        </div>
                    @elseif($listing->isPending())
                        <div class="p-4 bg-primary-dyn-8 rounded-2xl border border-primary-dyn-15 text-center">
                            <span class="material-symbols-outlined text-primary-dyn text-4xl mb-2">schedule</span>
                            <p class="text-sm text-surface-700 font-medium">این حراجی هنوز شروع نشده است</p>
                            <p class="text-xs text-surface-600 mt-1">لطفاً در زمان مقرر مراجعه کنید</p>
                        </div>
                    @elseif($listing->hasEnded())
                        <div class="p-4 bg-surface-50 rounded-2xl border border-surface-200 text-center">
                            <span class="material-symbols-outlined text-surface-400 text-4xl mb-2">event_busy</span>
                            <p class="text-sm text-surface-700 font-medium">این حراجی به پایان رسیده است</p>
                        </div>
                    @endif
                @else
                    @if($listing->status === 'suspended')
                        <div class="p-6 bg-rose-50 rounded-2xl border-2 border-rose-200 text-center">
                            <span class="material-symbols-outlined text-rose-600 text-5xl mb-3">block</span>
                            <p class="text-lg text-rose-900 font-bold mb-2">این آگهی تعلیق شده است</p>
                            @if($listing->suspension_reason)
                                <p class="text-sm text-rose-700 bg-rose-100 px-4 py-2 rounded-xl inline-block">
                                    <span class="font-bold">دلیل:</span> {{ $listing->suspension_reason }}
                                </p>
                            @endif
                        </div>
                    @elseif($listing->isActive())
                        <div class="space-y-4 mb-6">
                            <div class="p-4 bg-amber-50 rounded-2xl border border-amber-200 text-center">
                                <p class="text-sm text-amber-800 mb-3">برای شرکت در مزایده باید وارد شوید</p>
                                <a href="{{ route('login') }}" class="inline-block px-6 py-2 btn-primary-dyn text-white font-bold rounded-xl transition-colors">
                                    ورود / ثبت نام
                                </a>
                            </div>
                        </div>
                    @elseif($listing->isPending())
                        <div class="p-4 bg-primary-dyn-8 rounded-2xl border border-primary-dyn-15 text-center">
                            <span class="material-symbols-outlined text-primary-dyn text-4xl mb-2">schedule</span>
                            <p class="text-sm text-surface-700 font-medium">این حراجی هنوز شروع نشده است</p>
                        </div>
                    @elseif($listing->hasEnded())
                        <div class="p-4 bg-surface-50 rounded-2xl border border-surface-200 text-center">
                            <span class="material-symbols-outlined text-surface-400 text-4xl mb-2">event_busy</span>
                            <p class="text-sm text-surface-700 font-medium">این حراجی به پایان رسیده است</p>
                        </div>
                    @endif
                @endauth
            </div>
        </div>
    </div>

    <!-- بنر برنده شدن -->
    @if($listing->status === 'ended' && auth()->check() && $listing->current_winner_id === auth()->id())
        <div class="bg-gradient-to-r from-emerald-50 to-emerald-50/50 border-2 border-emerald-300 rounded-2xl p-6 shadow-lg mb-6">
            <div class="flex items-start gap-4">
                <div class="w-14 h-14 bg-emerald-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                    <span class="material-symbols-outlined text-emerald-600 text-3xl">celebration</span>
                </div>
                <div class="flex-1">
                    <h3 class="text-xl font-black text-emerald-900 mb-2">🎉 تبریک! شما برنده این حراجی شدید!</h3>
                    @php
                        $winningBid = $listing->bids()->where('user_id', auth()->id())->orderBy('amount', 'desc')->first();
                        $totalAmount = $winningBid ? $winningBid->amount : 0;
                        
                        // دریافت مبلغ واقعی سپرده از تراکنش freeze_deposit
                        $freezeTransaction = \App\Models\WalletTransaction::where('user_id', auth()->id())
                            ->where('reference_type', 'App\Models\Listing')
                            ->where('reference_id', $listing->id)
                            ->where('type', 'freeze_deposit')
                            ->first();
                        
                        $depositAmount = $freezeTransaction ? $freezeTransaction->amount : 0;
                        $remainingAmount = $totalAmount - $depositAmount;
                        
                        // مهلت پرداخت از تنظیمات
                        $deadlineHours = (int) \App\Models\SiteSetting::get('auction_finalize_deadline_hours', 24);
                    @endphp
                    <div class="bg-white rounded-lg p-4 mb-4 space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-surface-600">مبلغ برنده شده:</span>
                            <span class="font-bold text-surface-900">{{ \App\Services\PersianNumberService::convertToPersian(number_format($totalAmount)) }} تومان</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-surface-600">سپرده پرداخت شده:</span>
                            <span class="font-bold text-emerald-600">{{ \App\Services\PersianNumberService::convertToPersian(number_format($depositAmount)) }} تومان</span>
                        </div>
                        <div class="border-t border-surface-200 pt-2 flex justify-between">
                            <span class="text-surface-900 font-medium">مبلغ باقیمانده:</span>
                            <span class="font-black text-primary text-lg">{{ \App\Services\PersianNumberService::convertToPersian(number_format($remainingAmount)) }} تومان</span>
                        </div>
                    </div>
                    <p class="text-emerald-800 text-sm mb-4">
                        برای تکمیل خرید، آدرس و روش ارسال خود را انتخاب کنید.
                        مهلت پرداخت: <span class="font-bold">{{ \App\Services\PersianNumberService::convertToPersian(\App\Services\JalaliDateService::toJalali($listing->finalization_deadline, 'Y/m/d H:i')) }}</span>
                        ({{ \App\Services\PersianNumberService::convertToPersian($deadlineHours) }} ساعت)
                    </p>
                    <div class="bg-rose-50 border border-rose-200 rounded-xl px-4 py-3 mb-4 flex items-start gap-2">
                        <span class="material-symbols-outlined text-rose-500 text-base mt-0.5 flex-shrink-0">warning</span>
                        <p class="text-rose-700 text-xs leading-relaxed">
                            <strong>توجه:</strong> در صورت عدم تکمیل پرداخت تا مهلت مقرر، مبلغ سپرده پرداخت شده (<strong>{{ \App\Services\PersianNumberService::convertToPersian(number_format($depositAmount)) }} تومان</strong>) به نفع سایت ضبط خواهد شد.
                        </p>
                    </div>
                    <a href="{{ route('checkout.auction', $listing) }}" class="inline-flex items-center gap-2 px-6 py-3 btn-primary-dyn text-white rounded-xl font-bold transition-colors">
                        <span class="material-symbols-outlined">shopping_cart_checkout</span>
                        ادامه خرید و انتخاب آدرس
                    </a>
                </div>
            </div>
        </div>
    @endif

    <!-- Product Details & Bid History -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mt-6">
        <!-- Product Details -->
        <div class="lg:col-span-8 space-y-8">
            <!-- Tabs Section -->
            <section class="bg-white rounded-3xl border border-surface-100/80 p-6 sm:p-8 shadow-soft">
                <div class="border-b border-surface-200 mb-6 pb-2">
                    <div class="flex gap-8 overflow-x-auto no-scrollbar">
                        <button class="pb-4 border-b-2 border-primary text-primary font-bold text-lg whitespace-nowrap" onclick="showTab('description')">توضیحات محصول</button>
                        <button class="pb-4 border-b-2 border-transparent text-surface-500 hover:text-surface-800 font-medium text-lg whitespace-nowrap transition-colors" onclick="showTab('specs')">مشخصات محصول</button>
                        <button class="pb-4 border-b-2 border-transparent text-surface-500 hover:text-surface-800 font-medium text-lg whitespace-nowrap transition-colors" onclick="showTab('comments')">نظرات و پرسش‌ها</button>
                    </div>
                </div>

                <!-- Tab Content -->
                <div id="descriptionTab" class="tab-content">
                    <div class="prose max-w-none text-surface-600 leading-loose">
                        <p>{{ $listing->description }}</p>
                        
                        @if($listing->condition)
                            <ul class="list-disc list-inside space-y-2 marker:text-primary mt-4">
                                <li>وضعیت کالا: {{ condition_label($listing->condition) }}</li>
                                <li>زمان شروع: {{ \Morilog\Jalali\Jalalian::fromCarbon($listing->starts_at)->format('Y/m/d H:i') }}</li>
                                <li>زمان پایان: {{ \Morilog\Jalali\Jalalian::fromCarbon($listing->ends_at)->format('Y/m/d H:i') }}</li>
                            </ul>
                        @endif
                    </div>
                </div>

                <div id="specsTab" class="tab-content hidden">
                    @if($listing->attributeValues && $listing->attributeValues->count() > 0)
                        <h3 class="text-xl font-bold text-surface-900 mb-6 flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">settings</span>
                            مشخصات محصول
                        </h3>
                        <div class="overflow-hidden rounded-xl border border-surface-200">
                            <table class="w-full text-sm text-right">
                                <tbody class="divide-y divide-surface-200">
                                    <!-- Category -->
                                    <tr class="bg-surface-50">
                                        <td class="px-6 py-4 font-medium text-surface-900 w-1/3">دسته‌بندی</td>
                                        <td class="px-6 py-4 text-surface-600">
                                            @if($categoryPath->isNotEmpty())
                                                {{ $categoryPath->pluck('name')->join(' > ') }}
                                            @else
                                                بدون دسته‌بندی
                                            @endif
                                        </td>
                                    </tr>
                                    
                                    <!-- Custom Attributes -->
                                    @foreach($listing->attributeValues as $attrValue)
                                    <tr class="{{ $loop->iteration % 2 == 0 ? 'bg-white' : 'bg-surface-50' }}">
                                        <td class="px-6 py-4 font-medium text-surface-900 w-1/3">{{ $attrValue->attribute->name }}</td>
                                        <td class="px-6 py-4 text-surface-600">{{ $attrValue->value }}</td>
                                    </tr>
                                    @endforeach
                                    
                                    <!-- Condition -->
                                    <tr class="{{ ($listing->attributeValues->count() + 1) % 2 == 0 ? 'bg-white' : 'bg-surface-50' }}">
                                        <td class="px-6 py-4 font-medium text-surface-900 w-1/3">وضعیت</td>
                                        <td class="px-6 py-4 text-surface-600">{{ condition_label($listing->condition) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-12">
                            <span class="material-symbols-outlined text-surface-300 text-6xl mb-4">inventory_2</span>
                            <p class="text-surface-500 text-lg">مشخصات فنی برای این محصول ثبت نشده است</p>
                        </div>
                    @endif
                </div>

                <div id="commentsTab" class="tab-content hidden">
                    <div class="space-y-6">
                        <!-- Questions Section -->
                        <div>
                            <h4 class="text-lg font-bold text-surface-900 mb-4 flex items-center gap-2">
                                <span class="material-symbols-outlined">help</span>
                                پرسش‌ها (@persian($listing->comments->where('type', 'question')->count()))
                            </h4>
                            
                            @auth
                                <form method="POST" action="{{ route('listings.comments.store', $listing) }}" class="bg-surface-50 rounded-2xl p-4 mb-6">
                                    @csrf
                                    <input type="hidden" name="type" value="question">
                                    <textarea name="content" rows="3" class="w-full px-4 py-3 border border-surface-200 rounded-xl focus-ring-primary bg-white resize-none" placeholder="پرسش خود را بنویسید..." required minlength="10" maxlength="1000"></textarea>
                                    <div class="flex justify-between items-center mt-3">
                                        <span class="text-xs text-surface-500">پرسش شما پس از تایید مدیر منتشر خواهد شد</span>
                                        <button type="submit" class="btn-primary-dyn px-6 py-2 text-white rounded-xl transition-colors font-medium">
                                            ارسال پرسش
                                        </button>
                                    </div>
                                </form>
                            @else
                                <div class="bg-primary-dyn-8 rounded-2xl p-4 mb-6 text-center">
                                    <p class="text-surface-700">برای ثبت پرسش، لطفا <a href="{{ route('login') }}" class="text-primary-dyn font-bold hover:underline">وارد شوید</a></p>
                                </div>
                            @endauth
                            
                            <div class="space-y-4">
                                @forelse($listing->comments->where('type', 'question') as $question)
                                    <div class="bg-white rounded-xl border border-surface-200 p-4">
                                        <div class="flex items-start gap-3">
                                            <div class="w-10 h-10 rounded-full bg-surface-100 flex items-center justify-center flex-shrink-0">
                                                <span class="material-symbols-outlined text-surface-500">person</span>
                                            </div>
                                            <div class="flex-1">
                                                <div class="flex items-center gap-2 mb-2">
                                                    <span class="font-bold text-surface-900">{{ $question->user->name }}</span>
                                                    <span class="text-xs text-surface-400">{{ $question->created_at->diffForHumans() }}</span>
                                                </div>
                                                <p class="text-surface-700 leading-relaxed">{{ $question->content }}</p>
                                                
                                                @if($question->replies->count() > 0)
                                                    <div class="mt-4 mr-8 space-y-3">
                                                        @foreach($question->replies as $reply)
                                                            <div class="bg-emerald-50 rounded-xl p-3 border-r-4 border-emerald-500">
                                                                <div class="flex items-center gap-2 mb-2">
                                                                    <span class="material-symbols-outlined text-emerald-600 text-sm">reply</span>
                                                                    <span class="font-medium text-surface-900 text-sm">{{ $reply->user->name }}</span>
                                                                    @if($reply->user_id === $listing->seller_id)
                                                                        <span class="text-xs bg-emerald-600 text-white px-2 py-0.5 rounded-full">فروشنده</span>
                                                                    @endif
                                                                    <span class="text-xs text-surface-400">{{ $reply->created_at->diffForHumans() }}</span>
                                                                </div>
                                                                <p class="text-surface-700 text-sm">{{ $reply->content }}</p>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @endif
                                                
                                                @auth
                                                    @if(auth()->id() === $listing->seller_id && $question->replies->count() === 0)
                                                        <button onclick="toggleReplyForm('q{{ $question->id }}')" class="mt-3 text-sm text-primary hover:underline flex items-center gap-1">
                                                            <span class="material-symbols-outlined text-sm">reply</span>
                                                            پاسخ
                                                        </button>
                                                        
                                                        <form id="replyFormq{{ $question->id }}" method="POST" action="{{ route('listings.comments.store', $listing) }}" class="hidden mt-3 bg-surface-50 rounded-xl p-3">
                                                            @csrf
                                                            <input type="hidden" name="type" value="question">
                                                            <input type="hidden" name="parent_id" value="{{ $question->id }}">
                                                            <textarea name="content" rows="2" class="w-full px-3 py-2 border border-surface-200 rounded-xl focus-ring-primary resize-none text-sm" placeholder="پاسخ خود را بنویسید..." required minlength="10" maxlength="1000"></textarea>
                                                            <div class="flex gap-2 mt-2">
                                                                <button type="submit" class="btn-primary-dyn px-4 py-1.5 text-white rounded-xl transition-colors text-sm">
                                                                    ارسال پاسخ
                                                                </button>
                                                                <button type="button" onclick="toggleReplyForm('q{{ $question->id }}')" class="px-4 py-1.5 bg-surface-200 text-surface-700 rounded-xl hover:bg-surface-300 transition-colors text-sm">
                                                                    انصراف
                                                                </button>
                                                            </div>
                                                        </form>
                                                    @endif
                                                @endauth
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center py-12">
                                        <span class="material-symbols-outlined text-surface-300 text-6xl mb-4">help</span>
                                        <p class="text-surface-500">هنوز پرسشی ثبت نشده است</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- Bid History Sidebar -->
        <div class="lg:col-span-4 space-y-6">
            <section class="bg-white rounded-3xl border border-surface-100/80 p-6 shadow-soft lg:sticky lg:top-28">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-surface-900">تاریخچه پیشنهادات</h3>
                    <span class="text-xs bg-primary-dyn-8 text-primary-dyn px-3 py-1 rounded-xl font-bold">@persian($listing->bids->count()) پیشنهاد</span>
                </div>
                
                @if($listing->bids->count() > 0)
                    <div class="relative pl-4 border-r-2 border-surface-100 space-y-6 max-h-[400px] overflow-y-auto custom-scrollbar pr-2">
                        @foreach($listing->bids->sortByDesc('created_at')->take(10) as $bid)
                            <div class="relative">
                                <span class="absolute top-1 -right-[13px] w-4 h-4 {{ $loop->first ? 'bg-emerald-500 ring-2 ring-emerald-100' : 'bg-surface-300' }} rounded-full border-2 border-white"></span>
                                <div class="mr-4 {{ $loop->first ? '' : 'opacity-' . (100 - ($loop->iteration * 10)) }}">
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="font-{{ $loop->first ? 'bold' : 'medium' }} text-surface-{{ $loop->first ? '900' : '700' }} text-sm">
                                            کاربر ***@persian(substr($bid->user->phone ?? '0000', -4))
                                        </span>
                                        @if($loop->first)
                                            <span class="text-xs text-emerald-600 font-bold bg-emerald-50 px-2 py-0.5 rounded-full">برنده احتمالی</span>
                                        @endif
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="font-bold text-{{ $loop->first ? 'primary' : 'surface-600' }}">@price($bid->amount) تومان</span>
                                        <span class="text-xs text-surface-400">{{ $bid->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 text-surface-400">
                        <span class="material-symbols-outlined text-5xl mb-2">gavel</span>
                        <p class="text-sm">هنوز پیشنهادی ثبت نشده</p>
                    </div>
                @endif
            </section>

            <!-- Security Badge -->
            <div class="bg-primary-dyn-8 rounded-2xl p-5 border border-primary-dyn-15 flex items-start gap-3">
                <span class="material-symbols-outlined text-primary mt-1">shield</span>
                <div>
                    <h4 class="font-bold text-surface-900 text-sm mb-1">امنیت خرید شما تضمین شده است</h4>
                    <p class="text-xs text-surface-600 leading-relaxed">مبلغ پرداختی شما تا زمان تایید سلامت کالا توسط شما، نزد {{ \App\Models\SiteSetting::get('site_name', config('app.name')) }} به امانت می‌ماند.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Image gallery data
const images = [
    @foreach($listing->images as $image)
    '{{ url('storage/' . $image->file_path) }}',
    @endforeach
];
let currentImageIndex = 0;

function changeMainImage(imageSrc, index, element) {
    currentImageIndex = index;
    document.getElementById('mainImage').src = imageSrc;
    
    // Update active thumbnail border
    document.querySelectorAll('.thumbnail-btn').forEach(btn => {
        btn.classList.remove('border-primary');
        btn.classList.add('border-surface-200');
        const img = btn.querySelector('img');
        if (img) {
            img.classList.add('opacity-80');
            img.classList.remove('opacity-100');
        }
    });
    
    if (element) {
        element.classList.remove('border-surface-200');
        element.classList.add('border-primary');
        const img = element.querySelector('img');
        if (img) {
            img.classList.remove('opacity-80');
            img.classList.add('opacity-100');
        }
    }
}

function scrollGallery(direction) {
    const gallery = document.getElementById('imageGallery');
    const scrollAmount = 120; // Width of thumbnail + gap
    gallery.scrollBy({
        left: direction * scrollAmount,
        behavior: 'smooth'
    });
}

// Open lightbox from main image (uses current displayed image)
function openLightboxFromMain() {
    openLightbox(currentImageIndex);
}

// Lightbox functions
function openLightbox(index) {
    if (images.length === 0) return;
    
    currentImageIndex = index;
    const lightbox = document.getElementById('lightbox');
    const lightboxImage = document.getElementById('lightboxImage');
    
    lightboxImage.src = images[currentImageIndex];
    updateImageCounter();
    updateLightboxThumbnails();
    
    lightbox.classList.remove('hidden');
    lightbox.classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    const lightbox = document.getElementById('lightbox');
    lightbox.classList.add('hidden');
    lightbox.classList.remove('flex');
    document.body.style.overflow = 'auto';
}

function nextImage() {
    currentImageIndex = (currentImageIndex + 1) % images.length;
    document.getElementById('lightboxImage').src = images[currentImageIndex];
    updateImageCounter();
    updateLightboxThumbnails();
}

function previousImage() {
    currentImageIndex = (currentImageIndex - 1 + images.length) % images.length;
    document.getElementById('lightboxImage').src = images[currentImageIndex];
    updateImageCounter();
    updateLightboxThumbnails();
}

function updateImageCounter() {
    document.getElementById('imageCounter').textContent = `${currentImageIndex + 1} / ${images.length}`;
}

function updateLightboxThumbnails() {
    document.querySelectorAll('.lightbox-thumb').forEach((thumb, index) => {
        if (index === currentImageIndex) {
            thumb.classList.remove('border-surface-200');
            thumb.classList.add('border-primary');
        } else {
            thumb.classList.add('border-surface-200');
            thumb.classList.remove('border-primary');
        }
    });
}

// Keyboard navigation for lightbox
document.addEventListener('keydown', function(e) {
    const lightbox = document.getElementById('lightbox');
    if (!lightbox.classList.contains('hidden')) {
        if (e.key === 'Escape') {
            closeLightbox();
        } else if (e.key === 'ArrowLeft') {
            nextImage();
        } else if (e.key === 'ArrowRight') {
            previousImage();
        }
    }
});

// Close lightbox on background click
document.getElementById('lightbox')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeLightbox();
    }
});


function showTab(tabName) {
    // Hide all tabs
    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.classList.add('hidden');
    });
    
    // Remove active state from all buttons
    document.querySelectorAll('.border-b-2').forEach(btn => {
        btn.classList.remove('border-primary', 'text-primary', 'font-bold');
        btn.classList.add('border-transparent', 'text-surface-500', 'font-medium');
    });
    
    // Show selected tab
    document.getElementById(tabName + 'Tab').classList.remove('hidden');
    
    // Add active state to clicked button
    event.currentTarget.classList.remove('border-transparent', 'text-surface-500', 'font-medium');
    event.currentTarget.classList.add('border-primary', 'text-primary', 'font-bold');
}

// Toggle reply form
function toggleReplyForm(commentId) {
    const form = document.getElementById('replyForm' + commentId);
    if (form.classList.contains('hidden')) {
        form.classList.remove('hidden');
    } else {
        form.classList.add('hidden');
    }
}

// Custom scrollbar styles
const style = document.createElement('style');
style.textContent = `
    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
`;
document.head.appendChild(style);
</script>

<!-- Buy Now Confirmation Modal -->
@if($listing->buy_now_price && $listing->buy_now_price > 0 && $listing->isActive() && auth()->check())
@php
    // Get shipping methods from listing
    $shippingMethods = $listing->shippingMethods;
@endphp
<div id="buyNowModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-[9999] hidden items-center justify-center p-4" onclick="if(event.target === this) closeBuyNowModal()">
    <div class="bg-white rounded-3xl shadow-2xl max-w-lg w-full max-h-[90vh] flex flex-col overflow-hidden transform transition-all" onclick="event.stopPropagation()">
        <!-- Header -->
        <div class="bg-gradient-to-r from-orange-500 to-red-500 p-6 text-white flex-shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                    <span class="material-symbols-outlined text-3xl">shopping_bag</span>
                </div>
                <div>
                    <h3 class="text-xl font-black">تایید خرید فوری</h3>
                    <p class="text-sm text-white/90">بررسی جزئیات پرداخت و ارسال</p>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="p-6 overflow-y-auto flex-1">
            <div class="bg-orange-50 rounded-xl p-4 mb-6 border border-orange-200">
                <div class="flex items-start gap-3">
                    <span class="material-symbols-outlined text-orange-600 text-2xl flex-shrink-0">info</span>
                    <div class="text-sm text-surface-700 leading-relaxed">
                        با تایید این عملیات، حراجی به پایان می‌رسد و شما برنده خواهید شد.
                    </div>
                </div>
            </div>

            <!-- Shipping Method Selection -->
            @if($shippingMethods->isNotEmpty())
            <div class="mb-6">
                <label class="block text-sm font-bold text-surface-700 mb-3">روش ارسال:</label>
                <div class="space-y-2">
                    @foreach($shippingMethods as $method)
                    @php
                        $finalCost = $method->base_cost + ($method->pivot->custom_cost_adjustment ?? 0);
                    @endphp
                    <label class="flex items-center gap-3 p-3 border-2 border-surface-200 rounded-xl cursor-pointer hover:border-orange-400 transition-colors shipping-method-option">
                        <input type="radio" name="shipping_method" value="{{ $method->id }}" 
                               data-cost="{{ $finalCost }}" 
                               class="w-5 h-5 text-orange-500 shipping-method-radio"
                               onchange="updateBuyNowTotal()"
                               {{ $loop->first ? 'checked' : '' }}>
                        <div class="flex-1">
                            <div class="font-bold text-surface-900">{{ $method->name }}</div>
                            @if($method->description)
                            <div class="text-xs text-surface-600 mt-1">{{ $method->description }}</div>
                            @endif
                        </div>
                        <div class="font-bold text-orange-600">@price($finalCost) تومان</div>
                    </label>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="space-y-3 mb-6">
                <div class="flex justify-between items-center py-2 border-b border-surface-200">
                    <span class="text-surface-600">قیمت خرید فوری:</span>
                    <span class="font-bold text-surface-900">@price($listing->buy_now_price) تومان</span>
                </div>
                
                @if($shippingMethods->isNotEmpty())
                @php
                    $firstMethodCost = $shippingMethods->first()->base_cost + ($shippingMethods->first()->pivot->custom_cost_adjustment ?? 0);
                @endphp
                <div class="flex justify-between items-center py-2 border-b border-surface-200">
                    <span class="text-surface-600">هزینه ارسال:</span>
                    <span class="font-bold text-surface-900" id="shippingCostDisplay">@price($firstMethodCost) تومان</span>
                </div>
                @endif
                
                @if($userParticipation)
                <div class="flex justify-between items-center py-2 border-b border-gray-200">
                    <span class="text-surface-600">سپرده پرداخت شده:</span>
                    <span class="font-bold text-green-600">@price($depositPaid) تومان</span>
                </div>
                
                <div class="flex justify-between items-center py-3 bg-orange-50 rounded-xl px-3">
                    <span class="text-surface-900 font-medium">مبلغ قابل پرداخت:</span>
                    <span class="font-black text-orange-600 text-xl" id="totalAmountDisplay">@price($amountToPay + ($shippingMethods->isNotEmpty() ? $firstMethodCost : 0)) تومان</span>
                </div>
                
                <div class="bg-primary-dyn-8 rounded-xl p-3 text-sm text-surface-700">
                    <div class="flex items-start gap-2">
                        <span class="material-symbols-outlined text-primary-dyn text-lg flex-shrink-0">check_circle</span>
                        <span>سپرده شما آزاد شده و فقط اختلاف مبلغ از کیف پول کسر می‌شود.</span>
                    </div>
                </div>
                @else
                <div class="flex justify-between items-center py-3 bg-orange-50 rounded-xl px-3">
                    <span class="text-surface-900 font-medium">مبلغ قابل پرداخت:</span>
                    <span class="font-black text-orange-600 text-xl" id="totalAmountDisplay">@price($amountToPay + ($shippingMethods->isNotEmpty() ? $firstMethodCost : 0)) تومان</span>
                </div>
                @endif
            </div>
        </div>

        <!-- Actions (Fixed at bottom) -->
        <div class="p-6 border-t border-surface-200 bg-surface-50 flex-shrink-0">
            <div class="flex gap-3">
                <button type="button" onclick="closeBuyNowModal()" class="flex-1 px-6 py-3 bg-surface-200 hover:bg-surface-300 text-surface-700 font-bold rounded-xl transition-colors">
                    انصراف
                </button>
                <button type="button" onclick="confirmBuyNow()" class="flex-1 px-6 py-3 bg-gradient-to-r from-orange-500 to-red-500 hover:from-orange-600 hover:to-red-600 text-white font-bold rounded-xl shadow-lg transition-all flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined">check_circle</span>
                    <span>تایید و خرید</span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
const buyNowBaseAmount = {{ $amountToPay }};
const hasDeposit = {{ $userParticipation ? 'true' : 'false' }};

function updateBuyNowTotal() {
    const selectedShipping = document.querySelector('input[name="shipping_method"]:checked');
    if (selectedShipping) {
        const shippingCost = parseInt(selectedShipping.dataset.cost);
        const totalAmount = buyNowBaseAmount + shippingCost;
        
        // Update shipping cost display
        document.getElementById('shippingCostDisplay').textContent = shippingCost.toLocaleString('fa-IR') + ' تومان';
        
        // Update total amount display
        document.getElementById('totalAmountDisplay').textContent = totalAmount.toLocaleString('fa-IR') + ' تومان';
    }
}

function showBuyNowConfirmation() {
    const modal = document.getElementById('buyNowModal');
    if (modal) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }
}

function closeBuyNowModal() {
    const modal = document.getElementById('buyNowModal');
    if (modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
    }
}

function confirmBuyNow() {
    const selectedShipping = document.querySelector('input[name="shipping_method"]:checked');
    if (selectedShipping) {
        // Add shipping method to form
        const form = document.getElementById('buyNowForm');
        const shippingInput = document.createElement('input');
        shippingInput.type = 'hidden';
        shippingInput.name = 'shipping_method_id';
        shippingInput.value = selectedShipping.value;
        form.appendChild(shippingInput);
    }
    document.getElementById('buyNowForm').submit();
}

// Close modal on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeBuyNowModal();
    }
});
</script>
@endif

@endsection



<!-- Finalize Payment Modal -->
<div id="finalizeModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-[9999] hidden items-center justify-center p-4" onclick="if(event.target === this) closeFinalizeModal()">
    <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full overflow-hidden transform transition-all" onclick="event.stopPropagation()">
        <!-- Header -->
        <div class="bg-gradient-to-r from-green-500 to-emerald-500 p-6 text-white">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                    <span class="material-symbols-outlined text-3xl">payment</span>
                </div>
                <div>
                    <h3 class="text-xl font-black">تکمیل خرید</h3>
                    <p class="text-sm text-white/90">پرداخت مبلغ باقیمانده</p>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="p-6">
            <div class="bg-surface-50 rounded-xl p-4 mb-6">
                <div class="flex items-start gap-3">
                    <span class="material-symbols-outlined text-primary-dyn text-2xl flex-shrink-0">info</span>
                    <div class="text-sm text-surface-700 leading-relaxed">
                        با تایید این عملیات، مبلغ <span class="font-bold text-primary">{{ \App\Services\PersianNumberService::convertToPersian(number_format($remainingAmount)) }} تومان</span> از کیف پول شما کسر شده و سفارش شما ثبت خواهد شد.
                    </div>
                </div>
            </div>

            <div class="space-y-3 mb-6">
                <div class="flex justify-between items-center py-2 border-b border-surface-200">
                    <span class="text-surface-600">مبلغ برنده شده:</span>
                    <span class="font-bold text-surface-900">{{ \App\Services\PersianNumberService::convertToPersian(number_format($totalAmount)) }} تومان</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-surface-200">
                    <span class="text-surface-600">سپرده پرداخت شده:</span>
                    <span class="font-bold text-emerald-600">{{ \App\Services\PersianNumberService::convertToPersian(number_format($depositAmount)) }} تومان</span>
                </div>
                <div class="flex justify-between items-center py-2">
                    <span class="text-surface-900 font-medium">مبلغ باقیمانده:</span>
                    <span class="font-black text-primary text-xl">{{ \App\Services\PersianNumberService::convertToPersian(number_format($remainingAmount)) }} تومان</span>
                </div>
            </div>

            <p class="text-sm text-surface-600 mb-6 text-center">
                آیا از تکمیل خرید و پرداخت مبلغ باقیمانده اطمینان دارید؟
            </p>

            <!-- Actions -->
            <div class="flex gap-3">
                <button type="button" onclick="closeFinalizeModal()" class="flex-1 px-6 py-3 bg-surface-200 hover:bg-surface-300 text-surface-700 rounded-xl font-bold transition-colors">
                    انصراف
                </button>
                <button type="button" onclick="submitFinalizeForm()" class="flex-1 px-6 py-3 bg-gradient-to-r from-green-500 to-emerald-500 hover:from-green-600 hover:to-emerald-600 text-white rounded-xl font-bold transition-all shadow-lg hover:shadow-xl flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined">check_circle</span>
                    تایید و پرداخت
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function showFinalizeModal() {
    const modal = document.getElementById('finalizeModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeFinalizeModal() {
    const modal = document.getElementById('finalizeModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = '';
}

function submitFinalizeForm() {
    document.getElementById('finalizeForm').submit();
}

// Close on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeFinalizeModal();
    }
});
</script>
