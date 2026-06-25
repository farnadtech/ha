@props(['listing'])
@php
    $displayPrice = $listing->bids()->orderBy('amount','desc')->value('amount') ?? $listing->starting_price;
    $isActive = $listing->status === 'active' && ($listing->ends_at === null || $listing->ends_at->isFuture());
    $isEnded  = in_array($listing->status, ['ended','completed']);
@endphp
<div class="bg-white rounded-3xl overflow-hidden hover:shadow-medium transition-all duration-300 group border border-surface-100/80 hover:border-surface-200/60 flex" style="min-height:130px;">

    {{-- Image - fixed size --}}
    <a href="{{ route('listings.show', $listing) }}"
       class="relative flex-shrink-0 overflow-hidden bg-surface-50"
       style="width:140px; min-height:130px;">
        @if($listing->images->isNotEmpty())
            <img alt="{{ $listing->title }}"
                 src="{{ url('storage/' . $listing->images->first()->file_path) }}"
                 class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
        @else
            <div class="absolute inset-0 flex items-center justify-center bg-surface-50">
                <span class="material-symbols-outlined text-4xl text-surface-300">image</span>
            </div>
        @endif
        {{-- Status dot --}}
        @if($isActive)
            <span class="absolute top-2.5 right-2.5 w-2.5 h-2.5 bg-emerald-500 rounded-full ring-2 ring-white"></span>
        @endif
    </a>

    {{-- Content --}}
    <div class="flex-1 p-4 flex flex-col justify-between min-w-0">
        <div>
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
                <span class="text-[11px] font-medium text-surface-400 block mb-1">{{ $catName }}</span>
            @endif
            <a href="{{ route('listings.show', $listing) }}">
                <h3 class="text-sm font-bold text-surface-800 line-clamp-2 group-hover:text-primary transition-colors duration-200 leading-snug">
                    {{ $listing->title }}
                </h3>
            </a>
        </div>

        <div class="flex items-end justify-between mt-3">
            <div>
                <div class="flex items-baseline gap-1.5">
                    <span class="text-lg font-black text-surface-900 leading-none">
                        {{ \App\Services\PersianNumberService::convertToPersian(number_format($displayPrice)) }}
                    </span>
                    <span class="text-[11px] font-medium text-surface-400">تومان</span>
                </div>
                <span class="flex items-center gap-0.5 text-[11px] text-surface-400 mt-1.5">
                    <span class="material-symbols-outlined" style="font-size:13px;">gavel</span>
                    {{ \App\Services\PersianNumberService::convertToPersian($listing->bids_count ?? 0) }}
                </span>
            </div>
            <a href="{{ route('listings.show', $listing) }}"
               class="text-xs font-bold px-4 py-2 rounded-xl transition-all duration-200 active:scale-95 flex-shrink-0
                      {{ !$isActive ? 'bg-surface-100 text-surface-600 hover:bg-surface-200' : 'text-white shadow-soft hover:shadow-medium' }}"
               @if($isActive)style="background: linear-gradient(135deg, var(--color-primary, #6366f1), var(--color-primary-hover, #4f46e5));"@endif>
                {{ $isActive ? 'پیشنهاد' : 'مشاهده' }}
            </a>
        </div>
    </div>
</div>
