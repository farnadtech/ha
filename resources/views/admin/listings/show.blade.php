@extends('layouts.admin')

@section('title', 'جزئیات آگهی - ' . $listing->title)

@section('content')
<div class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.listings.index') }}" class="text-gray-600 hover:text-gray-900">
                <span class="material-symbols-outlined text-2xl">arrow_forward</span>
            </a>
            <div>
                <h2 class="text-2xl font-black text-gray-900">جزئیات آگهی</h2>
                <p class="text-sm text-gray-500 mt-1">مشاهده اطلاعات کامل آگهی</p>
            </div>
        </div>
        
        <a href="{{ route('admin.listings.manage', $listing) }}" 
           class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary/90 flex items-center gap-2 text-sm font-medium">
            <span class="material-symbols-outlined text-[18px]">settings</span>
            مدیریت پیشرفته
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Listing Info Card -->
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <div class="flex items-start gap-4 mb-6">
                    @if($listing->images->first())
                    <img src="{{ url('storage/' . $listing->images->first()->file_path) }}" 
                         alt="{{ $listing->title }}"
                         class="w-32 h-32 rounded-lg object-cover">
                    @else
                    <div class="w-32 h-32 rounded-lg bg-gray-200 flex items-center justify-center">
                        <span class="material-symbols-outlined text-gray-400 text-4xl">image</span>
                    </div>
                    @endif
                    
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-2">
                            <h3 class="text-xl font-bold text-gray-900">{{ $listing->title }}</h3>
                            @if($listing->status === 'active')
                                <span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">فعال</span>
                            @elseif($listing->status === 'pending' && $listing->approved_at)
                                <span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800">در انتظار شروع</span>
                            @elseif($listing->status === 'pending')
                                <span class="px-2 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-800">در انتظار</span>
                            @elseif($listing->status === 'completed')
                                <span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800">تکمیل شده</span>
                            @elseif($listing->status === 'cancelled')
                                <span class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-800">لغو شده</span>
                            @elseif($listing->status === 'suspended')
                                <span class="px-2 py-1 text-xs font-medium rounded-full bg-orange-100 text-orange-800">معلق</span>
                            @elseif($listing->status === 'ended')
                                <span class="px-2 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-800">پایان یافته</span>
                            @elseif($listing->status === 'failed')
                                <span class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-800">ناموفق</span>
                            @else
                                <span class="px-2 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-800">نامشخص</span>
                            @endif
                        </div>
                        <p class="text-sm text-gray-600 mb-3">{{ $listing->description }}</p>
                        <div class="flex items-center gap-4 text-sm text-gray-500">
                            <span>شناسه: {{ \App\Services\PersianNumberService::convertToPersian($listing->id) }}</span>
                            <span>•</span>
                            <span>{{ \App\Services\JalaliDateService::toJalali($listing->created_at, 'Y/m/d') }}</span>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="p-3 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-500 mb-1">نوع</p>
                        <p class="text-sm font-bold text-gray-900">
                            @if($listing->type === 'auction')
                                مزایده
                            @elseif($listing->type === 'direct_sale')
                                فروش مستقیم
                            @else
                                ترکیبی
                            @endif
                        </p>
                    </div>
                    
                    <div class="p-3 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-500 mb-1">قیمت پایه</p>
                        <p class="text-sm font-bold text-gray-900 font-mono">
                            {{ \App\Services\PersianNumberService::convertToPersian(number_format($listing->starting_price)) }}
                        </p>
                    </div>
                    
                    <div class="p-3 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-500 mb-1">قیمت فعلی</p>
                        <p class="text-sm font-bold text-primary font-mono">
                            @php
                                $highestBid = $listing->bids()->orderBy('amount', 'desc')->first();
                                $currentPrice = $highestBid ? $highestBid->amount : $listing->starting_price;
                            @endphp
                            {{ \App\Services\PersianNumberService::convertToPersian(number_format($currentPrice)) }}
                        </p>
                    </div>
                    
                    @if($listing->buy_now_price)
                    <div class="p-3 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-500 mb-1">خرید فوری</p>
                        <p class="text-sm font-bold text-gray-900 font-mono">
                            {{ \App\Services\PersianNumberService::convertToPersian(number_format($listing->buy_now_price)) }}
                        </p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Auction Details -->
            @if($listing->type === 'auction' || $listing->type === 'both')
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined">gavel</span>
                    جزئیات مزایده
                </h3>
                
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">زمان شروع</p>
                        <p class="text-sm font-medium text-gray-900">
                            {{ \App\Services\JalaliDateService::toJalali($listing->starts_at, 'Y/m/d H:i') }}
                        </p>
                    </div>
                    
                    <div>
                        <p class="text-sm text-gray-500 mb-1">زمان پایان</p>
                        <p class="text-sm font-medium text-gray-900">
                            {{ \App\Services\JalaliDateService::toJalali($listing->ends_at, 'Y/m/d H:i') }}
                        </p>
                    </div>
                    
                    <div>
                        <p class="text-sm text-gray-500 mb-1">سپرده شرکت</p>
                        <p class="text-sm font-medium text-gray-900 font-mono">
                            {{ \App\Services\PersianNumberService::convertToPersian(number_format($listing->required_deposit)) }} تومان
                        </p>
                    </div>
                    
                    <div>
                        <p class="text-sm text-gray-500 mb-1">تعداد پیشنهادات</p>
                        <p class="text-sm font-medium text-gray-900">
                            {{ \App\Services\PersianNumberService::convertToPersian($listing->bids->count()) }} پیشنهاد
                        </p>
                    </div>
                    
                    <div>
                        <p class="text-sm text-gray-500 mb-1">تعداد شرکت‌کنندگان</p>
                        <p class="text-sm font-medium text-gray-900">
                            {{ \App\Services\PersianNumberService::convertToPersian($listing->participations->count()) }} نفر
                        </p>
                    </div>
                    
                    <div>
                        <p class="text-sm text-gray-500 mb-1">تمدید خودکار</p>
                        <p class="text-sm font-medium text-gray-900">
                            {{ $listing->auto_extend ? 'فعال' : 'غیرفعال' }}
                        </p>
                    </div>
                </div>
            </div>
            @endif

            <!-- Bids List -->
            @if($listing->bids->count() > 0)
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined">format_list_bulleted</span>
                    لیست پیشنهادات
                </h3>
                
                <div class="space-y-2">
                    @foreach($listing->bids->sortByDesc('created_at')->take(10) as $index => $bid)
                    <div class="flex items-center justify-between p-3 {{ $index === 0 ? 'bg-blue-50 border border-blue-100' : 'bg-gray-50' }} rounded-lg">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full {{ $index === 0 ? 'bg-blue-200' : 'bg-gray-200' }} flex items-center justify-center text-sm font-bold {{ $index === 0 ? 'text-blue-700' : 'text-gray-600' }}">
                                {{ mb_substr($bid->user->name, 0, 2) }}
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $bid->user->name }}</p>
                                <p class="text-xs text-gray-500">{{ \App\Services\JalaliDateService::toJalali($bid->created_at, 'Y/m/d H:i') }}</p>
                            </div>
                        </div>
                        <div class="text-left">
                            <p class="text-sm font-bold {{ $index === 0 ? 'text-primary' : 'text-gray-900' }} font-mono">
                                {{ \App\Services\PersianNumberService::convertToPersian(number_format($bid->amount)) }}
                            </p>
                            <p class="text-xs text-gray-500">تومان</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Seller Info -->
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined">storefront</span>
                    فروشنده
                </h3>
                
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 rounded-full bg-purple-100 flex items-center justify-center text-purple-700 font-bold">
                        {{ mb_substr($listing->seller->name, 0, 2) }}
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-900">{{ $listing->seller->name }}</p>
                        <p class="text-xs text-gray-500">{{ $listing->store->name }}</p>
                    </div>
                </div>
                
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">ایمیل:</span>
                        <span class="text-gray-900">{{ $listing->seller->email }}</span>
                    </div>
                    @if($listing->seller->phone)
                    <div class="flex justify-between">
                        <span class="text-gray-500">تلفن:</span>
                        <span class="text-gray-900 font-mono">{{ \App\Services\PersianNumberService::convertToPersian($listing->seller->phone) }}</span>
                    </div>
                    @endif
                    <div class="flex justify-between">
                        <span class="text-gray-500">عضویت:</span>
                        <span class="text-gray-900">{{ \App\Services\JalaliDateService::toJalali($listing->seller->created_at, 'Y/m/d') }}</span>
                    </div>
                </div>
                
                <a href="{{ route('admin.users.show', $listing->seller) }}" 
                   class="mt-4 block text-center py-2 px-4 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm font-medium transition-colors">
                    مشاهده پروفایل
                </a>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">عملیات سریع</h3>
                
                <div class="space-y-2">
                    @if($listing->status === 'pending' && !$listing->approved_at)
                    <button type="button" onclick="approveListing()"
                            class="w-full py-2 px-4 bg-green-50 hover:bg-green-100 text-green-700 rounded-lg text-sm font-medium transition-colors flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">check_circle</span>
                        تایید و انتشار
                    </button>
                    <button type="button" onclick="rejectListing()"
                            class="w-full py-2 px-4 bg-red-50 hover:bg-red-100 text-red-700 rounded-lg text-sm font-medium transition-colors flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">cancel</span>
                        رد کردن
                    </button>
                    @elseif($listing->status === 'pending' && $listing->approved_at)
                    <div class="w-full py-3 px-4 bg-blue-50 border border-blue-100 rounded-lg text-sm text-blue-800 text-center leading-relaxed">
                        <span class="material-symbols-outlined text-[20px] align-middle">schedule</span>
                        تایید شده؛ تا زمان شروع برنامه‌ریزی‌شده به‌صورت «در انتظار شروع» باقی می‌ماند و در لیست عمومی طبق تنظیمات سایت نمایش داده می‌شود.
                    </div>
                    <button type="button" onclick="forceActivateListing()"
                            class="w-full py-2 px-4 bg-amber-50 hover:bg-amber-100 text-amber-900 rounded-lg text-sm font-medium transition-colors flex items-center justify-center gap-2 border border-amber-200">
                        <span class="material-symbols-outlined text-[18px]">bolt</span>
                        شروع فوری مزایده (همین الان فعال شود)
                    </button>
                    @endif
                    
                    @if($listing->status === 'active')
                    <button onclick="suspendListing()" 
                            class="w-full py-2 px-4 bg-orange-50 hover:bg-orange-100 text-orange-700 rounded-lg text-sm font-medium transition-colors flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">block</span>
                        تعلیق آگهی
                    </button>
                    @endif
                    
                    <a href="{{ route('listings.show', $listing) }}" 
                       target="_blank"
                       class="w-full py-2 px-4 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-lg text-sm font-medium transition-colors flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">open_in_new</span>
                        مشاهده در سایت
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function approveListing() {
    if (!confirm('آیا این آگهی را تأیید می‌کنید؟ اگر زمان شروع در آینده باشد، مانند حراج در حال برگزاری فعال نمی‌شود؛ فقط با دکمهٔ «شروع فوری» می‌توانید همین الان فعالش کنید.')) return;
    fetch('{{ route('admin.listings.approve', $listing) }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({})
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) location.reload();
        else alert(data.message || 'خطا در تایید');
    })
    .catch(() => alert('خطا در ارتباط با سرور'));
}

function rejectListing() {
    const reason = prompt('دلیل رد آگهی (اختیاری):') || 'بدون دلیل';
    fetch('{{ route('admin.listings.reject', $listing) }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ reason })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) window.location.href = '{{ route('admin.listings.index') }}';
        else alert(data.message || 'خطا در رد آگهی');
    })
    .catch(() => alert('خطا در ارتباط با سرور'));
}

function forceActivateListing() {
    if (!confirm('زمان شروع به «همین الان» تغییر می‌کند و آگهی به‌صورت فعال منتشر می‌شود. ادامه می‌دهید؟')) return;
    fetch('{{ route('admin.listings.activate', $listing) }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || 'خطا');
        }
    })
    .catch(() => alert('خطا در ارتباط با سرور'));
}

function suspendListing() {
    const reason = prompt('لطفاً دلیل تعلیق را وارد کنید:');
    if (reason) {
        fetch('{{ route('admin.listings.suspend', $listing) }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ reason: reason })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        });
    }
}
</script>
@endpush
@endsection


