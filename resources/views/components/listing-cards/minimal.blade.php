@props(['listing'])
@php
    $displayPrice = $listing->bids()->orderBy('amount','desc')->value('amount') ?? $listing->starting_price;
    $isActive = $listing->status === 'active' && ($listing->ends_at === null || $listing->ends_at->isFuture());
    $isEnded  = in_array($listing->status, ['ended','completed']);
@endphp
<div class="bg-white rounded-2xl overflow-hidden hover:shadow-medium transition-all duration-300 group border border-surface-100/80 hover:border-surface-200/60 flex flex-col">

    {{-- Image --}}
    <a href="{{ route('listings.show', $listing) }}" class="relative block overflow-hidden" style="height:180px; flex-shrink:0;">
        @if($listing->images->isNotEmpty())
            <img alt="{{ $listing->title }}"
                 src="{{ url('storage/' . $listing->images->first()->file_path) }}"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
        @else
            <div class="w-full h-full bg-gradient-to-br from-surface-50 to-surface-100 flex items-center justify-center">
                <span class="material-symbols-outlined text-5xl text-surface-300">image</span>
            </div>
        @endif
        @if($isActive)
            <span class="absolute top-2.5 right-2.5 w-2.5 h-2.5 bg-emerald-500 rounded-full ring-2 ring-white"></span>
        @endif
    </a>

    {{-- Content --}}
    <div class="p-4 flex flex-col flex-1">
        <a href="{{ route('listings.show', $listing) }}">
            <h3 class="text-sm font-bold text-surface-800 line-clamp-2 group-hover:text-primary transition-colors duration-200 leading-snug mb-2.5">
                {{ $listing->title }}
            </h3>
        </a>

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
            <span class="text-[11px] font-medium text-surface-400 mb-2 inline-block bg-surface-50 px-2 py-0.5 rounded-lg">{{ $catName }}</span>
        @endif

        <div class="mt-auto pt-3 border-t border-surface-100/80 flex items-center justify-between">
            <div>
                <span class="text-lg font-black text-surface-900">
                    {{ \App\Services\PersianNumberService::convertToPersian(number_format($displayPrice)) }}
                </span>
                <span class="text-[11px] font-medium text-surface-400 mr-0.5">تومان</span>
            </div>
            <a href="{{ route('listings.show', $listing) }}"
               class="text-xs font-bold px-4 py-2 rounded-xl transition-all duration-200 active:scale-95 flex-shrink-0
                      {{ !$isActive ? 'bg-surface-100 text-surface-600 hover:bg-surface-200' : 'text-white shadow-soft hover:shadow-medium' }}"
               @if($isActive)style="background: linear-gradient(135deg, var(--color-primary, #6366f1), var(--color-primary-hover, #4f46e5));"@endif>
                {{ $isActive ? 'پیشنهاد' : 'مشاهده' }}
            </a>
        </div>

        <div class="flex items-center gap-3 mt-2.5 text-[11px] text-surface-400">
            <span class="flex items-center gap-0.5">
                <span class="material-symbols-outlined" style="font-size:13px;">gavel</span>
                {{ \App\Services\PersianNumberService::convertToPersian($listing->bids_count ?? 0) }}
            </span>
            @if($listing->ends_at && $isActive)
                <span class="flex items-center gap-0.5 mr-auto">
                    <span class="material-symbols-outlined" style="font-size:13px;">schedule</span>
                    @php
                        $h = (int)now()->diffInHours($listing->ends_at);
                        $d = (int)now()->diffInDays($listing->ends_at);
                    @endphp
                    {{ $d > 0 ? \App\Services\PersianNumberService::convertToPersian($d).' روز' : \App\Services\PersianNumberService::convertToPersian($h).' ساعت' }}
                </span>
            @endif
        </div>
    </div>
</div>
