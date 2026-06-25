@extends('layouts.admin')

@section('title', 'فیلدهای احراز هویت')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">مدیریت فیلدهای احراز هویت مرحله دوم</h1>
        <a href="{{ route('admin.kyc-fields.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            <span class="material-symbols-outlined text-sm ml-1">add</span>
            افزودن فیلد جدید
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
            <p class="text-green-800">{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
            <p class="text-red-800">{{ session('error') }}</p>
        </div>
    @endif

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">عنوان فیلد</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">نوع</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">اجباری</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">وضعیت</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">ترتیب</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">عملیات</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($fields as $field)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">{{ $field->label }}</div>
                        <div class="text-xs text-gray-500">{{ $field->field_key }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        @php
                            $typeLabels = ['text' => 'متن', 'number' => 'عدد', 'textarea' => 'متن طولانی', 'file' => 'فایل', 'image' => 'تصویر', 'date' => 'تاریخ'];
                        @endphp
                        {{ $typeLabels[$field->field_type] ?? $field->field_type }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        @if($field->is_required)
                            <span class="px-2 py-1 text-xs bg-red-100 text-red-800 rounded">اجباری</span>
                        @else
                            <span class="px-2 py-1 text-xs bg-gray-100 text-gray-800 rounded">اختیاری</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <form method="POST" action="{{ route('admin.kyc-fields.toggle', $field) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-2 py-1 text-xs rounded {{ $field->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $field->is_active ? 'فعال' : 'غیرفعال' }}
                            </button>
                        </form>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $field->sort_order }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <a href="{{ route('admin.kyc-fields.edit', $field) }}" class="text-blue-600 hover:text-blue-900 ml-3">ویرایش</a>
                        @if(!$field->is_active)
                        <form method="POST" action="{{ route('admin.kyc-fields.destroy', $field) }}" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('آیا مطمئن هستید؟')">حذف</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                        هنوز هیچ فیلد احراز هویتی تعریف نشده است.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
