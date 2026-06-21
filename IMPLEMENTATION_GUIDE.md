# راهنمای تکمیل دو قابلیت جدید

## قابلیت‌های اضافه شده:
1. **سیستم پیام‌رسانی عمومی ادمین** - ادمین می‌تواند به کاربران پیام عمومی بفرستد
2. **دکمه تمدید مزایده** - ادمین می‌تواند مزایده‌های پایان یافته ناموفق را تمدید کند

---

## ✅ فایل‌های ایجاد شده:

### 1. Migration
- `database/migrations/2026_01_01_000001_create_admin_messages_table.php`

### 2. Models  
- `app/Models/AdminMessage.php`

### 3. Controllers
- `app/Http/Controllers/Admin/AdminMessageController.php`
- `app/Http/Controllers/UserMessageController.php`
- `app/Http/Controllers/Admin/ListingController.php` (متد renew اضافه شد)

### 4. Routes
- routes/web.php (تمام route ها اضافه شدند)

---

## 📝 مراحل تکمیل:

### مرحله 1: اجرای Migration
```bash
php artisan migrate
```

### مرحله 2: ایجاد View های ادمین برای پیام‌ها

#### فایل: `resources/views/admin/messages/index.blade.php`
```blade
@extends('layouts.admin')

@section('title', 'پیام‌های عمومی')

@section('content')
<div class="p-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-xl font-bold text-gray-800 flex items-center gap-2">
            <span class="material-symbols-outlined text-primary">campaign</span>
            پیام‌های عمومی
        </h1>
        <a href="{{ route('admin.messages.create') }}" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 flex items-center gap-2 text-sm font-medium">
            <span class="material-symbols-outlined text-[18px]">add</span>
            ارسال پیام جدید
        </a>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-xl border border-gray-200 p-4 mb-6">
        <form method="GET" class="flex gap-4 flex-wrap">
            <select name="audience" class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                <option value="">همه مخاطبین</option>
                <option value="all" {{ request('audience') === 'all' ? 'selected' : '' }}>همه کاربران</option>
                <option value="buyers" {{ request('audience') === 'buyers' ? 'selected' : '' }}>خریداران</option>
                <option value="sellers" {{ request('audience') === 'sellers' ? 'selected' : '' }}>فروشندگان</option>
            </select>
            
            <select name="priority" class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                <option value="">همه اولویت‌ها</option>
                <option value="low" {{ request('priority') === 'low' ? 'selected' : '' }}>کم</option>
                <option value="normal" {{ request('priority') === 'normal' ? 'selected' : '' }}>معمولی</option>
                <option value="high" {{ request('priority') === 'high' ? 'selected' : '' }}>زیاد</option>
            </select>
            
            <select name="status" class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                <option value="">همه وضعیت‌ها</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>فعال</option>
                <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>منقضی</option>
            </select>
            
            <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 text-sm">فیلتر</button>
        </form>
    </div>

    <!-- Messages Table -->
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">عنوان</th>
                    <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">مخاطب</th>
                    <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">اولویت</th>
                    <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">وضعیت</th>
                    <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">تاریخ</th>
                    <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">عملیات</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($messages as $message)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">
                        <div class="text-sm font-medium text-gray-900">{{ $message->title }}</div>
                        <div class="text-xs text-gray-500">{{ \Str::limit($message->message, 50) }}</div>
                    </td>
                    <td class="px-4 py-3">
                        <span class="text-xs px-2 py-1 rounded-full bg-blue-100 text-blue-800">
                            {{ $message->getTargetAudienceLabel() }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <span class="text-xs px-2 py-1 rounded-full bg-{{ $message->getPriorityColor() }}-100 text-{{ $message->getPriorityColor() }}-800">
                            {{ $message->getPriorityLabel() }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        @if($message->isActive())
                            <span class="text-xs px-2 py-1 rounded-full bg-green-100 text-green-800">فعال</span>
                        @else
                            <span class="text-xs px-2 py-1 rounded-full bg-gray-100 text-gray-800">غیرفعال</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-600">
                        {{ \App\Services\JalaliDateService::toJalali($message->created_at, 'Y/m/d H:i') }}
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.messages.show', $message) }}" class="text-blue-600 hover:text-blue-800 text-sm">مشاهده</a>
                            <form method="POST" action="{{ route('admin.messages.toggle', $message) }}" class="inline">
                                @csrf
                                <button type="submit" class="text-{{ $message->is_active ? 'red' : 'green' }}-600 hover:text-{{ $message->is_active ? 'red' : 'green' }}-800 text-sm">
                                    {{ $message->is_active ? 'غیرفعال' : 'فعال' }}
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" class="inline" onsubmit="return confirm('آیا مطمئن هستید؟')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 text-sm">حذف</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                        <span class="material-symbols-outlined text-4xl block mb-2">mail_outline</span>
                        پیامی وجود ندارد
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        
        @if($messages->hasPages())
        <div class="px-4 py-3 border-t border-gray-200">
            {{ $messages->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
```

#### فایل: `resources/views/admin/messages/create.blade.php`
```blade
@extends('layouts.admin')

@section('title', 'ارسال پیام جدید')

@section('content')
<div class="max-w-3xl mx-auto p-6">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.messages.index') }}" class="text-gray-500 hover:text-gray-700">
            <span class="material-symbols-outlined">arrow_back</span>
        </a>
        <h1 class="text-xl font-bold text-gray-800 flex items-center gap-2">
            <span class="material-symbols-outlined text-primary">campaign</span>
            ارسال پیام جدید
        </h1>
    </div>

    <form method="POST" action="{{ route('admin.messages.store') }}" class="bg-white rounded-xl border border-gray-200 p-6 space-y-6">
        @csrf
        
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">عنوان پیام *</label>
            <input type="text" name="title" value="{{ old('title') }}" required
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                   placeholder="عنوان پیام را وارد کنید">
            @error('title')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">متن پیام *</label>
            <textarea name="message" rows="6" required
                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                      placeholder="متن پیام را وارد کنید...">{{ old('message') }}</textarea>
            @error('message')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">مخاطب هدف *</label>
                <select name="target_audience" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                    <option value="all" {{ old('target_audience') === 'all' ? 'selected' : '' }}>همه کاربران</option>
                    <option value="buyers" {{ old('target_audience') === 'buyers' ? 'selected' : '' }}>خریداران</option>
                    <option value="sellers" {{ old('target_audience') === 'sellers' ? 'selected' : '' }}>فروشندگان</option>
                </select>
                @error('target_audience')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">اولویت *</label>
                <select name="priority" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                    <option value="low" {{ old('priority') === 'low' ? 'selected' : '' }}>کم</option>
                    <option value="normal" {{ old('priority') === 'normal' ? 'selected' : '' }}>معمولی</option>
                    <option value="high" {{ old('priority') === 'high' ? 'selected' : '' }}>زیاد</option>
                </select>
                @error('priority')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">زمان انقضا (اختیاری)</label>
            <input type="datetime-local" name="expires_at" value="{{ old('expires_at') }}"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
            <p class="text-xs text-gray-500 mt-1">در صورت خالی بودن، پیام همیشه فعال خواهد بود</p>
            @error('expires_at')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex gap-3 pt-4">
            <button type="submit" class="px-6 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 font-medium">
                ارسال پیام
            </button>
            <a href="{{ route('admin.messages.index') }}" class="px-6 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 font-medium">
                انصراف
            </a>
        </div>
    </form>
</div>
@endsection
```

#### فایل: `resources/views/admin/messages/show.blade.php`
```blade
@extends('layouts.admin')

@section('title', $message->title)

@section('content')
<div class="max-w-4xl mx-auto p-6">
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.messages.index') }}" class="text-gray-500 hover:text-gray-700">
                <span class="material-symbols-outlined">arrow_back</span>
            </a>
            <h1 class="text-xl font-bold text-gray-800">{{ $message->title }}</h1>
        </div>
        <div class="flex gap-2">
            <form method="POST" action="{{ route('admin.messages.toggle', $message) }}">
                @csrf
                <button type="submit" class="px-4 py-2 bg-{{ $message->is_active ? 'red' : 'green' }}-50 border border-{{ $message->is_active ? 'red' : 'green' }}-200 text-{{ $message->is_active ? 'red' : 'green' }}-700 rounded-lg hover:bg-{{ $message->is_active ? 'red' : 'green' }}-100 text-sm font-medium">
                    {{ $message->is_active ? 'غیرفعال کردن' : 'فعال کردن' }}
                </button>
            </form>
        </div>
    </div>

    <!-- Message Details -->
    <div class="bg-white rounded-xl border border-gray-200 p-6 mb-6">
        <div class="flex items-center gap-4 mb-4">
            <span class="material-symbols-outlined text-4xl text-primary">campaign</span>
            <div>
                <h2 class="text-lg font-bold text-gray-900">{{ $message->title }}</h2>
                <p class="text-sm text-gray-500">
                    ارسال شده توسط {{ $message->creator->name }} در {{ \App\Services\JalaliDateService::toJalali($message->created_at, 'Y/m/d H:i') }}
                </p>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-4 mb-6">
            <div class="p-3 bg-gray-50 rounded-lg">
                <p class="text-xs text-gray-500 mb-1">مخاطب</p>
                <p class="text-sm font-medium text-gray-900">{{ $message->getTargetAudienceLabel() }}</p>
            </div>
            <div class="p-3 bg-gray-50 rounded-lg">
                <p class="text-xs text-gray-500 mb-1">اولویت</p>
                <span class="text-xs px-2 py-1 rounded-full bg-{{ $message->getPriorityColor() }}-100 text-{{ $message->getPriorityColor() }}-800">
                    {{ $message->getPriorityLabel() }}
                </span>
            </div>
            <div class="p-3 bg-gray-50 rounded-lg">
                <p class="text-xs text-gray-500 mb-1">وضعیت</p>
                @if($message->isActive())
                    <span class="text-xs px-2 py-1 rounded-full bg-green-100 text-green-800">فعال</span>
                @else
                    <span class="text-xs px-2 py-1 rounded-full bg-gray-100 text-gray-800">غیرفعال</span>
                @endif
            </div>
        </div>

        <div class="prose max-w-none">
            <p class="text-gray-700 whitespace-pre-wrap">{{ $message->message }}</p>
        </div>
    </div>

    <!-- Readers List -->
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-4">کاربرانی که پیام را خوانده‌اند</h3>
        
        @if($readers->isEmpty())
            <p class="text-gray-500 text-center py-4">هنوز کسی این پیام را نخوانده است</p>
        @else
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">کاربر</th>
                        <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">زمان مطالعه</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($readers as $reader)
                    <tr>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $reader->name }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">
                            {{ \App\Services\JalaliDateService::toJalali($reader->pivot->read_at, 'Y/m/d H:i') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            @if($readers->hasPages())
            <div class="px-4 py-3 border-t border-gray-200 mt-4">
                {{ $readers->links() }}
            </div>
            @endif
        @endif
    </div>
</div>
@endsection
```

### مرحله 3: ایجاد View های کاربر برای پیام‌ها

#### فایل: `resources/views/messages/index.blade.php`
```blade
<x-dashboard-layout>
    <x-slot name="title">پیام‌های مدیریت</x-slot>
    <x-slot name="pageTitle">پیام‌های مدیریت</x-slot>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <!-- Header -->
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <span class="material-symbols-outlined text-blue-600 text-2xl">campaign</span>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-gray-900">پیام‌های مدیریت</h2>
                    @if($unreadCount > 0)
                        <p class="text-sm text-red-600 font-medium">@persian($unreadCount) پیام خوانده نشده</p>
                    @endif
                </div>
            </div>
            @if($unreadCount > 0)
                <button onclick="markAllRead()" class="text-sm text-primary hover:text-blue-700 font-medium flex items-center gap-2">
                    <span class="material-symbols-outlined text-lg">done_all</span>
                    <span>علامت‌گذاری همه به عنوان خوانده شده</span>
                </button>
            @endif
        </div>

        <!-- Messages List -->
        <div class="divide-y divide-gray-100">
            @forelse($messages as $message)
                <a href="{{ route('user.messages.show', $message) }}" 
                   class="block px-6 py-4 hover:bg-gray-50 transition-colors {{ !$message->isReadBy(auth()->user()) ? 'bg-blue-50/50' : '' }}">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-full bg-{{ $message->getPriorityColor() }}-100 flex items-center justify-center flex-shrink-0">
                            <span class="material-symbols-outlined text-{{ $message->getPriorityColor() }}-600 text-xl">campaign</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-1">
                                <p class="text-sm font-medium text-gray-900">{{ $message->title }}</p>
                                @if(!$message->isReadBy(auth()->user()))
                                    <span class="w-2 h-2 bg-blue-500 rounded-full"></span>
                                @endif
                            </div>
                            <p class="text-xs text-gray-600 mb-1 line-clamp-2">{{ \Str::limit($message->message, 100) }}</p>
                            <p class="text-xs text-gray-400">{{ $message->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                </a>
            @empty
                <div class="px-6 py-12 text-center">
                    <span class="material-symbols-outlined text-gray-300 text-6xl mb-3 block">mail_outline</span>
                    <p class="text-gray-500">پیامی از مدیریت وجود ندارد</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($messages->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $messages->links('vendor.pagination.custom') }}
            </div>
        @endif
    </div>

    <x-slot name="scripts">
        <script>
        function markAllRead() {
            fetch('{{ route('user.messages.mark-all-read') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    setTimeout(() => location.reload(), 500);
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }
        </script>
    </x-slot>
</x-dashboard-layout>
```

#### فایل: `resources/views/messages/show.blade.php`
```blade
<x-dashboard-layout>
    <x-slot name="title">{{ $message->title }}</x-slot>
    <x-slot name="pageTitle">پیام مدیریت</x-slot>

    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <!-- Header -->
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                        <span class="material-symbols-outlined text-blue-600 text-2xl">campaign</span>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">{{ $message->title }}</h2>
                        <p class="text-sm text-gray-500">
                            ارسال شده توسط مدیریت در {{ \App\Services\JalaliDateService::toJalali($message->created_at, 'Y/m/d H:i') }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Message Content -->
            <div class="px-6 py-6">
                <div class="prose max-w-none">
                    <p class="text-gray-700 whitespace-pre-wrap leading-relaxed">{{ $message->message }}</p>
                </div>
            </div>

            <!-- Footer -->
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                <a href="{{ route('user.messages.index') }}" class="text-sm text-primary hover:text-blue-700 font-medium flex items-center gap-2">
                    <span class="material-symbols-outlined text-lg">arrow_back</span>
                    بازگشت به لیست پیام‌ها
                </a>
            </div>
        </div>
    </div>
</x-dashboard-layout>
```

### مرحله 4: اضافه کردن منو به ادمین

فایل `resources/views/layouts/admin.blade.php` را باز کنید و در بخش پشتیبانی (around line 400-443)، این آیتم را اضافه کنید:

```blade
@if($_canTickets)
<a href="{{ route('admin.messages.index') }}"
   class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors text-sm
          {{ request()->routeIs('admin.messages.*') ? 'bg-primary/10 text-primary font-bold' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900 font-medium' }}">
    <span class="material-symbols-outlined text-[18px]">campaign</span>
    <span>پیام‌های عمومی</span>
    @php $unreadMessagesCount = \App\Models\AdminMessage::where('is_active', true)->count(); @endphp
    @if($unreadMessagesCount > 0)
        <span class="bg-blue-500 text-white text-[10px] px-1.5 py-0.5 rounded-full mr-auto">@persian($unreadMessagesCount)</span>
    @endif
</a>
@endif
```

### مرحله 5: اضافه کردن دکمه تمدید به صفحه مدیریت مزایده

فایل `resources/views/admin/listings/manage.blade.php` را باز کنید و در بخش دکمه‌ها (around line 73-118)، این کد را اضافه کنید:

```blade
@elseif(in_array($listing->status, ['ended', 'failed', 'completed']))
<button onclick="openRenewModal()" class="px-4 py-2 bg-blue-50 border border-blue-200 text-blue-700 rounded-lg hover:bg-blue-100 flex items-center gap-2 text-sm font-medium transition-colors">
    <span class="material-symbols-outlined text-[18px]">update</span>
    تمدید مزایده
</button>
```

و این مودال را به انتهای فایل اضافه کنید:

```blade
<!-- Renew Modal -->
<div id="renewModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl">
        <div class="p-6">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center">
                    <span class="material-symbols-outlined text-blue-600 text-3xl">update</span>
                </div>
                <h3 class="text-xl font-bold text-gray-900">تمدید مزایده</h3>
            </div>
            
            <p class="text-gray-600 mb-4">زمان پایان جدید را برای مزایده انتخاب کنید:</p>
            
            <form id="renewForm" method="POST" action="{{ route('admin.listings.renew', $listing) }}">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">زمان پایان جدید *</label>
                    <input type="datetime-local" name="new_ends_at" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                </div>
                
                <div class="flex gap-3">
                    <button type="button" onclick="closeRenewModal()" class="flex-1 px-4 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium">
                        انصراف
                    </button>
                    <button type="submit" class="flex-1 px-4 py-2.5 bg-primary text-white rounded-lg hover:bg-blue-700 font-medium">
                        تمدید مزایده
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function openRenewModal() {
    document.getElementById('renewModal').classList.remove('hidden');
}

function closeRenewModal() {
    document.getElementById('renewModal').classList.add('hidden');
}
</script>
@endpush
```

### مرحله 6: اضافه کردن لینک پیام‌ها به داشبورد کاربر

فایل `resources/views/layouts/app.blade.php` یا `resources/views/components/dashboard-layout.blade.php` را باز کنید و لینک زیر را به منوی کاربر اضافه کنید:

```blade
<a href="{{ route('user.messages.index') }}" class="flex items-center gap-3 px-4 py-2.5 text-gray-700 hover:bg-gray-50 transition-colors">
    <span class="material-symbols-outlined text-gray-500 text-xl">campaign</span>
    <span class="text-sm">پیام‌های مدیریت</span>
    @php
        $unreadMsgCount = auth()->check() ? \App\Models\AdminMessage::active()->forUser(auth()->user())->whereDoesntHave('readers', fn($q) => $q->where('user_id', auth()->id()))->count() : 0;
    @endphp
    @if($unreadMsgCount > 0)
        <span class="bg-red-500 text-white text-xs px-2 py-0.5 rounded-full mr-auto">@persian($unreadMsgCount)</span>
    @endif
</a>
```

---

## ✅ تست نهایی:

1. Migration را اجرا کنید: `php artisan migrate`
2. به پنل ادمین بروید و یک پیام عمومی ارسال کنید
3. با یک کاربر معمولی لاگین کنید و پیام را ببینید
4. به صفحه مدیریت یک مزایده پایان یافته بروید و دکمه تمدید را تست کنید

---

## 🎉 تمام! دو قابلیت جدید با موفقیت اضافه شدند.
