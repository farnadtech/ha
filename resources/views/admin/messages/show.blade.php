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

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-4">
        {{ session('success') }}
    </div>
    @endif

    <!-- Message Details -->
    <div class="bg-white rounded-xl border border-gray-200 p-6 mb-6">
        <div class="flex items-center gap-4 mb-4">
            <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center">
                <span class="material-symbols-outlined text-blue-600 text-3xl">campaign</span>
            </div>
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

        @if($message->expires_at)
        <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
            <p class="text-sm text-yellow-800">
                <span class="font-bold">زمان انقضا:</span> {{ \App\Services\JalaliDateService::toJalali($message->expires_at, 'Y/m/d H:i') }}
            </p>
        </div>
        @endif
    </div>

    <!-- Readers List -->
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-primary">visibility</span>
            کاربرانی که پیام را خوانده‌اند
        </h3>
        
        @if($readers->isEmpty())
            <div class="text-center py-8">
                <span class="material-symbols-outlined text-gray-300 text-5xl block mb-2">mail_outline</span>
                <p class="text-gray-500">هنوز کسی این پیام را نخوانده است</p>
            </div>
        @else
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">کاربر</th>
                        <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">نقش</th>
                        <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">زمان مطالعه</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($readers as $reader)
                    <tr>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $reader->name }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">
                            <span class="text-xs px-2 py-1 rounded-full bg-blue-100 text-blue-800">
                                {{ $reader->role === 'seller' ? 'فروشنده' : 'خریدار' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600" dir="ltr">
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
