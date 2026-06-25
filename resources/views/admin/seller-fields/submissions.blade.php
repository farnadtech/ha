@extends('layouts.admin')

@section('title', 'پاسخ‌های فیلدهای فروشندگی')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.sellers.show', $user) }}" class="p-2 text-surface-500 hover:bg-surface-100 rounded-xl transition-colors">
                <span class="material-symbols-outlined">arrow_forward</span>
            </a>
            <div>
                <h1 class="text-2xl font-bold">پاسخ‌های فیلدهای فروشندگی</h1>
                <p class="text-sm text-surface-500 mt-1">کاربر: {{ $user->name }} ({{ $user->email }})</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-surface-200/60 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">فیلد</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">مقدار</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">تاریخ ثبت</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($submissions as $submission)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">{{ $submission->field->label ?? 'نامشخص' }}</div>
                        <div class="text-xs text-gray-500">{{ $submission->field->field_key ?? '' }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-700">
                        @if($submission->field && in_array($submission->field->field_type, ['file', 'image']) && $submission->file_path)
                            <a href="{{ $submission->file_url }}" class="text-blue-600 hover:text-blue-800 flex items-center gap-1">
                                <span class="material-symbols-outlined text-sm">download</span>
                                {{ $submission->original_filename }}
                            </a>
                            @if($submission->field->field_type === 'image')
                                <div class="mt-2">
                                    <a href="{{ $submission->file_url }}" target="_blank">
                                        <img src="{{ $submission->file_url }}" alt="" class="max-w-xs rounded-lg border">
                                    </a>
                                </div>
                            @endif
                        @else
                            {{ $submission->field_value }}
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $submission->created_at->format('Y/m/d H:i') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="px-6 py-8 text-center text-gray-500">
                        هیچ پاسخی ثبت نشده است.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
