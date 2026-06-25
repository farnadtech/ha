@props(['listing'])
@php
    $displayPrice = $listing->bids()->orderBy('amount','desc')->value('amount') ?? $listing->starting_price;
    $isActive = $listing->status === 'active' && ($listing->ends_at === null || \Carbon\Carbon::parse($listing->ends_at)->isFuture());
    $catName = 'بدون دسته';
    if ($listing->category) {
        $catName = $listing->category->name;
    } elseif ($listing->category_id) {
        $cat = \App\Models\Category::find($listing->category_id);
        $catName = $cat ? $cat->name : 'بدون دسته';
    }
    
    $primaryColor = \App\Models\SiteSetting::get('color_primary', '#4f46e5');
    
    $now = \Carbon\Carbon::now();
    if ($isActive && $listing->ends_at) {
        $endsAt = \Carbon\Carbon::parse($listing->ends_at);
        $diffInDays = (int) $now->diffInDays($endsAt, false);
        $diffInWeeks = (int) $now->diffInWeeks($endsAt, false);
        $diffInMonths = (int) $now->diffInMonths($endsAt, false);
        $diffInYears = (int) $now->diffInYears($endsAt, false);
        $diffInSeconds = (int) $now->diffInSeconds($endsAt, false);

        if ($diffInYears > 0) {
            $timeText = 'تا پایان حراجی: ' . \App\Services\PersianNumberService::convertToPersian($diffInYears) . ' سال';
        } elseif ($diffInMonths > 0) {
            $timeText = 'تا پایان حراجی: ' . \App\Services\PersianNumberService::convertToPersian($diffInMonths) . ' ماه';
        } elseif ($diffInWeeks > 0) {
            $timeText = 'تا پایان حراجی: ' . \App\Services\PersianNumberService::convertToPersian($diffInWeeks) . ' هفته';
        } elseif ($diffInDays > 0) {
            $timeText = 'تا پایان حراجی: ' . \App\Services\PersianNumberService::convertToPersian($diffInDays) . ' روز';
        } else {
            $hours = (int) floor($diffInSeconds / 3600);
            $minutes = (int) floor(($diffInSeconds % 3600) / 60);
            $timeText = 'تا پایان حراجی: ' . \App\Services\PersianNumberService::convertToPersian($hours) . ' ساعت و ' . \App\Services\PersianNumberService::convertToPersian($minutes) . ' دقیقه';
        }
        $timeTitle = 'پایان: ' . $endsAt->format('Y/m/d H:i');
    } else {
        $endedAt = $listing->ends_at ? \Carbon\Carbon::parse($listing->ends_at) : $listing->created_at;
        $diffInDays = (int) $endedAt->diffInDays($now, false);
        $diffInWeeks = (int) $endedAt->diffInWeeks($now, false);
        $diffInMonths = (int) $endedAt->diffInMonths($now, false);
        $diffInYears = (int) $endedAt->diffInYears($now, false);

        if ($diffInYears > 0) {
            $timeText = \App\Services\PersianNumberService::convertToPersian($diffInYears) . ' سال پیش تموم شده';
        } elseif ($diffInMonths > 0) {
            $timeText = \App\Services\PersianNumberService::convertToPersian($diffInMonths) . ' ماه پیش تموم شده';
        } elseif ($diffInWeeks > 0) {
            $timeText = \App\Services\PersianNumberService::convertToPersian($diffInWeeks) . ' هفته پیش تموم شده';
        } else {
            $timeText = \App\Services\PersianNumberService::convertToPersian($diffInDays) . ' روز پیش تموم شده';
        }
        $timeTitle = 'تاریخ پایان: ' . $endedAt->format('Y/m/d H:i');
    }
@endphp

<div class="group relative bg-white flex flex-col h-full rounded-3xl shadow-soft border border-surface-100/80 overflow-hidden transition-all duration-300 hover:shadow-large hover:-translate-y-1 hover:border-surface-200/60">
    
    {{-- Status indicator line at top --}}
    <div style="position: absolute; top: 0; left: 0; right: 0; height: 3px; background: linear-gradient(90deg, {{ $primaryColor }} 0%, {{ $primaryColor }}cc 50%, {{ $primaryColor }} 100%); border-radius: 0 0 4px 4px; opacity: 0.9; z-index: 10;"></div>
    
    {{-- Image container --}}
    <a href="{{ route('listings.show', $listing) }}" class="relative block overflow-hidden" style="aspect-ratio: 4/3; background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);">
        @if($listing->images->isNotEmpty())
            <img alt="{{ $listing->title }}" 
                 class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110"
                 src="{{ url('storage/' . $listing->images->first()->file_path) }}"/>
        @else
            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-indigo-50 via-violet-50 to-sky-50">
                <span class="material-symbols-outlined" style="font-size: 48px; color: #c7d2fe;">image</span>
            </div>
        @endif
        
        {{-- Gradient overlay --}}
        <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>
        
        {{-- Status badge --}}
        <div class="absolute top-3 z-10" style="{{ $listing->store_id ? 'right: auto; left: 12px;' : 'right: 12px;' }}">
            @if($isActive)
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/90 backdrop-blur-sm rounded-xl text-[11px] font-bold shadow-soft" style="color: {{ $primaryColor }};">
                    <span class="w-1.5 h-1.5 rounded-full animate-pulse" style="background: {{ $primaryColor }};"></span>
                    در حال حراج
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/90 backdrop-blur-sm rounded-xl text-[11px] font-bold text-surface-500 shadow-soft">
                    <span class="w-1.5 h-1.5 rounded-full bg-surface-400"></span>
                    حراج پایان یافته
                </span>
            @endif
        </div>
        
        {{-- Seller store badge --}}
        @if($listing->store_id && $listing->seller && $listing->seller->store)
            <div class="absolute top-3 right-3 z-10">
                <span class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-surface-800/80 backdrop-blur-sm rounded-xl text-[10px] font-bold text-white shadow-soft">
                    <span class="material-symbols-outlined" style="font-size: 12px;">storefront</span>
                    {{ Str::limit($listing->seller->store->name, 15) }}
                </span>
            </div>
        @endif
        
        {{-- Bids count badge --}}
        @if($listing->bids_count > 0)
            <div class="absolute bottom-3 left-3 z-10">
                <span class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-black/40 backdrop-blur-sm rounded-xl text-[10px] font-semibold text-white">
                    <span class="material-symbols-outlined" style="font-size: 12px;">gavel</span>
                    {{ \App\Services\PersianNumberService::convertToPersian($listing->bids_count) }}
                </span>
            </div>
        @endif
    </a>
    
    {{-- Content area --}}
    <div class="p-5 relative z-2 flex-1 flex flex-col">
        {{-- Category tag --}}
        <div class="mb-3">
            <span class="inline-block px-3 py-1 bg-surface-50 text-surface-500 text-[11px] font-semibold rounded-xl">
                {{ $catName }}
            </span>
        </div>
        
        {{-- Title --}}
        <a href="{{ route('listings.show', $listing) }}" class="block">
            <h3 class="text-[15px] font-extrabold text-surface-800 leading-relaxed mb-3 line-clamp-2 group-hover:text-primary transition-colors duration-200">
                {{ $listing->title }}
            </h3>
        </a>
        
        {{-- Price section --}}
        <div class="flex items-baseline gap-1.5 mb-4 pb-4 border-b border-surface-100/80">
            <span class="text-xl font-black leading-none" style="color: {{ $primaryColor }};">
                {{ \App\Services\PersianNumberService::convertToPersian(number_format($displayPrice)) }}
            </span>
            <span class="text-[11px] font-medium text-surface-400">تومان</span>
        </div>
        
        {{-- Footer meta --}}
        <div class="flex items-center gap-3 mb-4">
            <div class="flex items-center gap-3 text-[11px] text-surface-400 font-medium">
                <span class="inline-flex items-center gap-1">
                    <span class="material-symbols-outlined text-surface-300" style="font-size: 14px;">visibility</span>
                    {{ \App\Services\PersianNumberService::convertToPersian($listing->views ?? 0) }}
                </span>
                <span class="w-1 h-1 rounded-full bg-surface-200"></span>
                <span class="inline-flex items-center gap-1" title="{{ $timeTitle }}">
                    <span class="material-symbols-outlined text-surface-300" style="font-size: 14px;">schedule</span>
                    {{ $timeText }}
                </span>
            </div>
        </div>
        
        {{-- Action button --}}
        <a href="{{ route('listings.show', $listing) }}" 
           class="flex items-center justify-center gap-2 w-full py-3 mt-auto text-[13px] font-bold rounded-2xl text-white transition-all duration-200 hover:shadow-medium active:scale-[0.98]"
           style="background: {{ $primaryColor }}; box-shadow: 0 2px 8px {{ $primaryColor }}40;">
            <span>{{ $isActive ? 'مشاهده و پیشنهاد' : 'مشاهده جزئیات' }}</span>
            <span class="material-symbols-outlined text-[16px]">arrow_back</span>
        </a>
    </div>
</div>
