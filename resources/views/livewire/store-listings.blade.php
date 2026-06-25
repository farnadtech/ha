<div dir="rtl">
    <div class="mb-6 flex gap-3">
        <button 
            wire:click="setFilter('all')"
            class="px-4 py-2 rounded-lg transition {{ $filterType === 'all' ? 'btn-primary-dyn rounded-xl' : 'bg-surface-200 text-surface-700 hover:bg-surface-300' }}"
        >
            همه
        </button>
        <button 
            wire:click="setFilter('auction')"
            class="px-4 py-2 rounded-lg transition {{ $filterType === 'auction' ? 'btn-primary-dyn rounded-xl' : 'bg-surface-200 text-surface-700 hover:bg-surface-300' }}"
        >
            مزایده
        </button>
        <button 
            wire:click="setFilter('direct_sale')"
            class="px-4 py-2 rounded-lg transition {{ $filterType === 'direct_sale' ? 'btn-primary-dyn rounded-xl' : 'bg-surface-200 text-surface-700 hover:bg-surface-300' }}"
        >
            فروش مستقیم
        </button>
        <button 
            wire:click="setFilter('hybrid')"
            class="px-4 py-2 rounded-lg transition {{ $filterType === 'hybrid' ? 'btn-primary-dyn rounded-xl' : 'bg-surface-200 text-surface-700 hover:bg-surface-300' }}"
        >
            ترکیبی
        </button>
    </div>

    @if($listings->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($listings as $listing)
                <div class="bg-white rounded-2xl shadow-soft border border-surface-100/80 overflow-hidden hover:shadow-xl transition">
                    @if($listing->images->count() > 0)
                        <img 
                            src="{{ url('storage/' . $listing->images->first()->file_path) }}" 
                            alt="{{ $listing->title }}"
                            class="w-full h-48 object-cover"
                        >
                    @else
                        <div class="w-full h-48 bg-surface-100 flex items-center justify-center">
                            <span class="text-surface-400">بدون تصویر</span>
                        </div>
                    @endif

                    <div class="p-4">
                        <div class="mb-2">
                            @if($listing->type === 'auction')
                                <span class="inline-block bg-primary-dyn-8 text-primary-dyn text-xs px-2 py-1 rounded">مزایده</span>
                            @elseif($listing->type === 'direct_sale')
                                <span class="inline-block bg-emerald-100 text-emerald-700 text-xs px-2 py-1 rounded">فروش مستقیم</span>
                            @else
                                <span class="inline-block bg-primary-dyn-8 text-primary-dyn text-xs px-2 py-1 rounded">ترکیبی</span>
                            @endif
                        </div>

                        <h3 class="text-lg font-bold mb-2">{{ $listing->title }}</h3>
                        
                        @if($listing->type === 'auction' || $listing->type === 'hybrid')
                            <p class="text-surface-600 mb-2">
                                قیمت پایه: <span class="font-bold">@currency($listing->base_price)</span>
                            </p>
                        @endif

                        @if($listing->type === 'direct_sale' || $listing->type === 'hybrid')
                            <p class="text-surface-600 mb-2">
                                قیمت: <span class="font-bold text-emerald-600">@currency($listing->price)</span>
                            </p>
                        @endif

                        <a 
                            href="{{ route('listings.show', $listing->id) }}"
                            class="block text-center btn-primary-dyn rounded-xl px-4 py-2 rounded hover:bg-primary-dyn transition"
                        >
                            مشاهده جزئیات
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $listings->links() }}
        </div>
    @else
        <div class="text-center py-12 bg-surface-50 rounded-2xl">
            <p class="text-surface-500 text-lg">هیچ آگهی فعالی یافت نشد</p>
        </div>
    @endif
</div>
