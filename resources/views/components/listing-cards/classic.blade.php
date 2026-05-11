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
    
    // رنگ اصلی را از تنظیمات سایت بخوان
    $primaryColor = \App\Models\SiteSetting::get('color_primary', '#135bec');
    
    // محاسبه متن زمان بر اساس وضعیت حراج - فقط یک واحد مهم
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

<div class="group relative bg-white flex flex-col h-full" 
     style="border-radius: 14px; overflow: hidden; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);"
     onmouseover="this.style.transform='translateY(-6px)';"
     onmouseout="this.style.transform='translateY(0)';">
    {{-- Subtle outer shadow that intensifies on hover --}}
    <div style="position: absolute; inset: 0; border-radius: 14px; box-shadow: 0 1px 3px rgba(0,0,0,0.05), 0 1px 2px rgba(0,0,0,0.03); transition: box-shadow 0.4s cubic-bezier(0.4, 0, 0.2, 1); pointer-events: none; z-index: 0;"
         class="group-hover:!shadow-[0_20px_50px_{{ str_replace('#', '', $primaryColor) }}1f,0_8px_20px_rgba(0,0,0,0.08)]"></div>
    
    {{-- Status indicator line at top - site primary color --}}
    <div style="position: absolute; top: 0; left: 0; right: 0; height: 3px; background: linear-gradient(90deg, {{ $primaryColor }} 0%, {{ $primaryColor }}cc 50%, {{ $primaryColor }} 100%); border-radius: 0 0 4px 4px; opacity: 0.9; z-index: 10;"></div>
    
    {{-- Image container with custom aspect ratio and overlay --}}
    <a href="{{ route('listings.show', $listing) }}" style="position: relative; display: block; aspect-ratio: 4/3; overflow: hidden; border-radius: 14px 14px 0 0; background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);">
        @if($listing->images->isNotEmpty())
            <img alt="{{ $listing->title }}" 
                 style="width: 100%; height: 100%; object-fit: cover; display: block; transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);"
                 class="group-hover:scale-[1.06]"
                 src="{{ url('storage/' . $listing->images->first()->file_path) }}"/>
        @else
            <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);">
                <span class="material-symbols-outlined" style="font-size: 48px; color: #cbd5e1;">image</span>
            </div>
        @endif
        
        {{-- Gradient overlay on image --}}
        <div style="position: absolute; bottom: 0; left: 0; right: 0; height: 45%; background: linear-gradient(to top, rgba(0,0,0,0.25) 0%, transparent 100%); pointer-events: none;"></div>
        
        {{-- Status badge - floating on image with primary color --}}
        <div style="position: absolute; top: 12px; {{ $listing->store_id ? 'left' : 'right' }}: 12px; z-index: 5;">
            @if($isActive)
                <span style="display: inline-flex; align-items: center; gap: 4px; padding: 5px 10px; background: rgba(255,255,255,0.95); backdrop-filter: blur(8px); border-radius: 20px; font-size: 11px; font-weight: 700; color: {{ $primaryColor }}; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                    <span style="width: 6px; height: 6px; border-radius: 50%; background: {{ $primaryColor }}; animation: pulse 2s infinite;"></span>
                    در حال حراج
                </span>
            @else
                <span style="display: inline-flex; align-items: center; gap: 4px; padding: 5px 10px; background: rgba(255,255,255,0.95); backdrop-filter: blur(8px); border-radius: 20px; font-size: 11px; font-weight: 700; color: #6b7280; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                    <span style="width: 6px; height: 6px; border-radius: 50%; background: #9ca3af;"></span>
                    حراج پایان یافته
                </span>
            @endif
        </div>
        
        {{-- Seller store badge (if exists) --}}
        @if($listing->store_id && $listing->seller && $listing->seller->store)
            <div style="position: absolute; top: 12px; right: 12px; z-index: 5;">
                <span style="display: inline-flex; align-items: center; gap: 3px; padding: 5px 10px; background: rgba(30,58,138,0.88); backdrop-filter: blur(8px); border-radius: 20px; font-size: 10px; font-weight: 700; color: white; box-shadow: 0 2px 8px rgba(0,0,0,0.12);">
                    <span class="material-symbols-outlined" style="font-size: 12px;">storefront</span>
                    {{ Str::limit($listing->seller->store->name, 15) }}
                </span>
            </div>
        @endif
        
        {{-- Bids count badge at bottom left --}}
        @if($listing->bids_count > 0)
            <div style="position: absolute; bottom: 10px; left: 10px; z-index: 5;">
                <span style="display: inline-flex; align-items: center; gap: 3px; padding: 4px 8px; background: rgba(0,0,0,0.55); backdrop-filter: blur(4px); border-radius: 6px; font-size: 10px; font-weight: 600; color: white;">
                    <span class="material-symbols-outlined" style="font-size: 12px;">gavel</span>
                    {{ \App\Services\PersianNumberService::convertToPersian($listing->bids_count) }}
                </span>
            </div>
        @endif
    </a>
    
    {{-- Content area --}}
    <div style="padding: 16px 18px 18px; position: relative; z-index: 2; flex: 1; display: flex; flex-direction: column;">
        {{-- Category tag --}}
        <div style="margin-bottom: 10px;">
            <span style="display: inline-block; padding: 3px 10px; background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%); color: #64748b; font-size: 11px; font-weight: 600; border-radius: 6px; letter-spacing: 0.2px;">
                {{ $catName }}
            </span>
        </div>
        
        {{-- Title --}}
        <a href="{{ route('listings.show', $listing) }}" style="text-decoration: none; display: block;">
            <h3 style="font-size: 15px; font-weight: 800; color: #1e293b; line-height: 1.55; margin: 0 0 12px 0; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; transition: color 0.25s ease;"
                class="group-hover:!text-[{{ $primaryColor }}]">
                {{ $listing->title }}
            </h3>
        </a>
        
        {{-- Price section with custom styling --}}
        <div style="display: flex; align-items: baseline; gap: 6px; margin-bottom: 14px; padding-bottom: 14px; border-bottom: 1px solid #f1f5f9;">
            <span style="font-size: 20px; font-weight: 900; color: {{ $primaryColor }}; letter-spacing: -0.5px; line-height: 1;">
                {{ \App\Services\PersianNumberService::convertToPersian(number_format($displayPrice)) }}
            </span>
            <span style="font-size: 12px; font-weight: 500; color: #94a3b8;">تومان</span>
        </div>
        
        {{-- Footer meta info --}}
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px;">
            <div style="display: flex; align-items: center; gap: 12px; font-size: 11px; color: #94a3b8; font-weight: 500;">
                <span style="display: inline-flex; align-items: center; gap: 3px;">
                    <span class="material-symbols-outlined" style="font-size: 14px; color: #cbd5e1;">visibility</span>
                    {{ \App\Services\PersianNumberService::convertToPersian($listing->views ?? 0) }}
                </span>
                <span style="width: 3px; height: 3px; border-radius: 50%; background: #e2e8f0;"></span>
                <span style="display: inline-flex; align-items: center; gap: 3px;" title="{{ $timeTitle }}">
                    <span class="material-symbols-outlined" style="font-size: 14px; color: #cbd5e1;">schedule</span>
                    {{ $timeText }}
                </span>
            </div>
        </div>
        
        {{-- Action button with dynamic primary color --}}
        <a href="{{ route('listings.show', $listing) }}" 
           style="display: flex; align-items: center; justify-content: center; gap: 6px; width: 100%; padding: 10px 0; margin-top: auto; background: {{ $primaryColor }}; color: white; font-size: 13px; font-weight: 700; border-radius: 10px; text-decoration: none; transition: all 0.25s ease; box-shadow: 0 2px 8px {{ $primaryColor }}40;"
           onmouseover="this.style.filter='brightness(1.1)'; this.style.boxShadow='0 4px 16px {{ $primaryColor }}60'; this.style.transform='translateY(-1px)';"
           onmouseout="this.style.filter='brightness(1)'; this.style.boxShadow='0 2px 8px {{ $primaryColor }}40'; this.style.transform='translateY(0)';"
           class="group/btn">
            <span>{{ $isActive ? 'مشاهده و پیشنهاد' : 'مشاهده جزئیات' }}</span>
            <span class="material-symbols-outlined" style="font-size: 16px; transition: transform 0.25s ease;" class="group-hover/btn:translate-x-[-2px]">arrow_back</span>
        </a>
    </div>
</div>

<style>
@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.4; }
}
</style>
