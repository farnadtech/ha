@props(['listing'])
@php
    $displayPrice = $listing->bids()->orderBy('amount','desc')->value('amount') ?? $listing->starting_price;
    $isActive = $listing->status === 'active' && ($listing->ends_at === null || $listing->ends_at->isFuture());
    $isEnded  = in_array($listing->status, ['ended','completed']);
    $bidsCount = $listing->bids_count ?? 0;

    // Calculate time remaining
    $timeRemaining = '';
    if ($isActive && $listing->ends_at) {
        $diff = now()->diff($listing->ends_at);
        if ($diff->d > 0) {
            $timeRemaining = \App\Services\PersianNumberService::convertToPersian($diff->d) . ' روز';
        } elseif ($diff->h > 0) {
            $timeRemaining = \App\Services\PersianNumberService::convertToPersian($diff->h) . ' ساعت';
        } else {
            $timeRemaining = \App\Services\PersianNumberService::convertToPersian($diff->i) . ' دقیقه';
        }
    }
@endphp

<div class="group relative bg-white rounded-3xl shadow-soft border border-surface-100/80 overflow-hidden transition-all duration-300 hover:shadow-large hover:-translate-y-1 hover:border-surface-200/60 flex flex-col">

    {{-- Image Section --}}
    <a href="{{ route('listings.show', $listing) }}" class="relative block overflow-hidden" style="height:220px; flex-shrink:0;">
        @if($listing->images->isNotEmpty())
            <img alt="{{ $listing->title }}"
                 src="{{ url('storage/' . $listing->images->first()->file_path) }}"
                 class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
        @else
            <div class="w-full h-full bg-gradient-to-br from-indigo-50 via-violet-50 to-sky-50 flex items-center justify-center">
                <span class="material-symbols-outlined text-5xl text-indigo-200">image</span>
            </div>
        @endif

        {{-- Gradient overlay --}}
        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/5 to-transparent opacity-80 group-hover:opacity-90 transition-opacity duration-300"></div>

        {{-- Status badge --}}
        @if($isActive)
            <span class="absolute top-3 right-3 bg-emerald-500/90 backdrop-blur-sm text-white text-[11px] font-bold px-3 py-1.5 rounded-xl shadow-soft flex items-center gap-1">
                <span class="w-1.5 h-1.5 bg-white rounded-full animate-pulse"></span>
                فعال
            </span>
        @elseif($isEnded)
            <span class="absolute top-3 right-3 bg-surface-500/90 backdrop-blur-sm text-white text-[11px] font-bold px-3 py-1.5 rounded-xl shadow-soft">
                پایان یافته
            </span>
        @endif

        {{-- Category --}}
        @php
            $catName = null;
            if ($listing->category) {
                $catName = $listing->category->name;
            } elseif ($listing->category_id) {
                $cat = \App\Models\Category::find($listing->category_id);
                $catName = $cat ? $cat->name : null;
            }
        @endphp
        @if($catName)
            <span class="absolute top-3 left-3 bg-white/20 backdrop-blur-md text-white text-[11px] font-medium px-2.5 py-1 rounded-xl border border-white/20">
                {{ $catName }}
            </span>
        @endif

        {{-- Time remaining --}}
        @if($isActive && $timeRemaining)
            <div class="absolute bottom-3 left-3 bg-black/30 backdrop-blur-md text-white text-[11px] font-medium px-2.5 py-1.5 rounded-xl border border-white/10 flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[14px]">schedule</span>
                {{ $timeRemaining }}
            </div>
        @endif

        {{-- Title on image --}}
        <div class="absolute bottom-0 right-0 left-0 p-4 pt-8">
            <h3 class="text-white font-bold text-[15px] leading-snug line-clamp-2 drop-shadow-lg">{{ $listing->title }}</h3>
        </div>
    </a>

    {{-- Content Section --}}
    <div class="p-5 flex items-center justify-between mt-auto flex-1">
        <div class="flex flex-col gap-1">
            <p class="text-[11px] font-medium text-surface-400 uppercase tracking-wider">قیمت فعلی</p>
            <div class="flex items-baseline gap-1.5">
                <span class="text-xl font-black text-surface-900 leading-none">
                    {{ \App\Services\PersianNumberService::convertToPersian(number_format($displayPrice)) }}
                </span>
                <span class="text-[11px] font-medium text-surface-400">تومان</span>
            </div>
            @if($bidsCount > 0)
                <span class="flex items-center gap-1 text-[11px] text-surface-400 mt-1">
                    <span class="material-symbols-outlined" style="font-size:13px;">gavel</span>
                    {{ \App\Services\PersianNumberService::convertToPersian($bidsCount) }} پیشنهاد
                </span>
            @endif
        </div>
        <a href="{{ route('listings.show', $listing) }}"
           class="inline-flex items-center gap-1.5 text-[13px] font-bold px-5 py-2.5 rounded-2xl transition-all duration-200 active:scale-95
                  {{ !$isActive ? 'bg-surface-100 text-surface-600 hover:bg-surface-200 hover:shadow-soft' : 'text-white shadow-soft hover:shadow-medium' }}"
           @if($isActive)style="background: linear-gradient(135deg, var(--color-primary, #6366f1), var(--color-primary-hover, #4f46e5));"@endif>
            <span>{{ $isActive ? 'شرکت در مزایده' : 'مشاهده' }}</span>
            @if($isActive)
                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
            @endif
        </a>
    </div>
</div>
