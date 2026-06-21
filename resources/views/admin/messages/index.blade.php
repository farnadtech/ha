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

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-4">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4">
        {{ session('error') }}
    </div>
    @endif

    <!-- Filters -->
    <div class="bg-white rounded-xl border border-gray-200 p-4 mb-6">
        <form method="GET" class="flex gap-4 flex-wrap">
            <select name="audience" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:border-primary focus:ring-1 focus:ring-primary outline-none">
                <option value="">همه مخاطبین</option>
                <option value="all" {{ request('audience') === 'all' ? 'selected' : '' }}>همه کاربران</option>
                <option value="buyers" {{ request('audience') === 'buyers' ? 'selected' : '' }}>خریداران</option>
                <option value="sellers" {{ request('audience') === 'sellers' ? 'selected' : '' }}>فروشندگان</option>
            </select>
            
            <select name="priority" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:border-primary focus:ring-1 focus:ring-primary outline-none">
                <option value="">همه اولویت‌ها</option>
                <option value="low" {{ request('priority') === 'low' ? 'selected' : '' }}>کم</option>
                <option value="normal" {{ request('priority') === 'normal' ? 'selected' : '' }}>معمولی</option>
                <option value="high" {{ request('priority') === 'high' ? 'selected' : '' }}>زیاد</option>
            </select>
            
            <select name="status" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:border-primary focus:ring-1 focus:ring-primary outline-none">
                <option value="">همه وضعیت‌ها</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>فعال</option>
                <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>منقضی</option>
            </select>
            
            <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 text-sm font-medium">فیلتر</button>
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
                        <div class="text-xs text-gray-500 mt-1">{{ \Str::limit($message->message, 50) }}</div>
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
                    <td class="px-4 py-3 text-sm text-gray-600" dir="ltr">
                        {{ \App\Services\JalaliDateService::toJalali($message->created_at, 'Y/m/d H:i') }}
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex gap-3">
                            <a href="{{ route('admin.messages.show', $message) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">مشاهده</a>
                            <form method="POST" action="{{ route('admin.messages.toggle', $message) }}" class="inline">
                                @csrf
                                <button type="submit" class="text-{{ $message->is_active ? 'red' : 'green' }}-600 hover:text-{{ $message->is_active ? 'red' : 'green' }}-800 text-sm font-medium">
                                    {{ $message->is_active ? 'غیرفعال' : 'فعال' }}
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" class="inline" onsubmit="return confirm('آیا مطمئن هستید؟')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium">حذف</button>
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
