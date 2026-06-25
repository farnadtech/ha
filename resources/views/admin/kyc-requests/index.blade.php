@extends('layouts.admin')

@section('title', 'درخواست‌های احراز هویت')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">درخواست‌های احراز هویت مرحله دوم</h1>
        @php
            $pendingCount = \App\Models\KycRequest::where('status', 'pending')->count();
        @endphp
        @if($pendingCount > 0)
            <span class="px-3 py-1.5 bg-amber-100 text-amber-800 rounded-full text-sm font-medium">
                @persian($pendingCount) درخواست در انتظار بررسی
            </span>
        @endif
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200/60 text-emerald-700 px-5 py-4 rounded-2xl mb-6 flex items-center gap-3">
            <span class="material-symbols-outlined">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Filters --}}
    <div class="bg-white rounded-2xl shadow-sm border border-surface-200/60 p-6 mb-6">
        <form method="GET" action="{{ route('admin.kyc-requests.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            {{-- Status Filter --}}
            <div>
                <label class="block text-sm font-medium text-surface-700 mb-2">وضعیت</label>
                <select name="status" class="w-full px-4 py-2.5 border border-surface-200 rounded-xl bg-surface-50 focus-ring-primary transition-all">
                    <option value="all" {{ request('status') == 'all' || !request('status') ? 'selected' : '' }}>همه</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>در انتظار بررسی</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>تایید شده</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>رد شده</option>
                </select>
            </div>

            {{-- Search --}}
            <div>
                <label class="block text-sm font-medium text-surface-700 mb-2">جستجو</label>
                <input type="text" name="search" value="{{ request('search') }}"
                       class="w-full px-4 py-2.5 border border-surface-200 rounded-xl bg-surface-50 focus-ring-primary transition-all"
                       placeholder="نام، ایمیل یا موبایل کاربر...">
            </div>

            {{-- From Date --}}
            <div>
                <label class="block text-sm font-medium text-surface-700 mb-2">از تاریخ</label>
                <input type="text" name="from_date" value="{{ request('from_date') }}" id="from_date"
                       class="w-full px-4 py-2.5 border border-surface-200 rounded-xl bg-surface-50 focus-ring-primary transition-all date-picker"
                       placeholder="1405/01/01">
            </div>

            {{-- To Date --}}
            <div>
                <label class="block text-sm font-medium text-surface-700 mb-2">تا تاریخ</label>
                <input type="text" name="to_date" value="{{ request('to_date') }}" id="to_date"
                       class="w-full px-4 py-2.5 border border-surface-200 rounded-xl bg-surface-50 focus-ring-primary transition-all date-picker"
                       placeholder="1405/12/29">
            </div>

            <div class="md:col-span-4 flex gap-3">
                <button type="submit" class="btn-primary-dyn text-white px-6 py-2.5 rounded-xl font-medium transition-all flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">search</span>
                    <span>اعمال فیلتر</span>
                </button>
                <a href="{{ route('admin.kyc-requests.index') }}" class="px-6 py-2.5 border border-surface-200 text-surface-700 rounded-xl hover:bg-surface-50 transition-all">
                    پاک کردن فیلترها
                </a>
            </div>
        </form>
    </div>

    {{-- Requests Table --}}
    <div class="bg-white rounded-2xl shadow-sm border border-surface-200/60 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">کاربر</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">وضعیت</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">تاریخ ارسال</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">بررسی‌کننده</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">عملیات</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($requests as $kycRequest)
                <tr class="hover:bg-surface-50 transition-colors">
                    <td class="px-6 py-4">
                        <div>
                            <div class="text-sm font-medium text-gray-900">{{ $kycRequest->user->name ?? '-' }}</div>
                            <div class="text-xs text-gray-500">{{ $kycRequest->user->email ?? '-' }}</div>
                            @if($kycRequest->user->phone)
                                <div class="text-xs text-gray-500">@persian($kycRequest->user->phone)</div>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @php
                            $statusColors = [
                                'pending' => 'bg-amber-100 text-amber-800',
                                'approved' => 'bg-emerald-100 text-emerald-800',
                                'rejected' => 'bg-rose-100 text-rose-800',
                            ];
                        @endphp
                        <span class="px-2.5 py-1 text-xs font-medium rounded-full {{ $statusColors[$kycRequest->status] ?? 'bg-gray-100 text-gray-800' }}">
                            {{ $kycRequest->status_label }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        @persian(\Morilog\Jalali\Jalalian::fromCarbon($kycRequest->created_at)->format('Y/m/d H:i'))
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        @if($kycRequest->reviewer)
                            {{ $kycRequest->reviewer->name }}
                        @else
                            <span class="text-surface-400">-</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <a href="{{ route('admin.kyc-requests.show', $kycRequest) }}" 
                           class="text-blue-600 hover:text-blue-900 ml-3 inline-flex items-center gap-1">
                            <span class="material-symbols-outlined text-sm">visibility</span>
                            <span>مشاهده</span>
                        </a>
                        @if($kycRequest->status === 'pending')
                            <form method="POST" action="{{ route('admin.kyc-requests.approve', $kycRequest) }}" class="inline ml-3">
                                @csrf
                                <button type="submit" class="text-emerald-600 hover:text-emerald-900 inline-flex items-center gap-1">
                                    <span class="material-symbols-outlined text-sm">check_circle</span>
                                    <span>تایید</span>
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                        <span class="material-symbols-outlined text-4xl text-surface-300 mb-2 block">inbox</span>
                        هیچ درخواست احراز هویتی یافت نشد.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($requests->hasPages())
    <div class="mt-6">
        {{ $requests->withQueryString()->links() }}
    </div>
    @endif
</div>

@push('styles')
    <link href="{{ asset('css/persian-datepicker-package.css') }}" rel="stylesheet">
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof persianDatepicker !== 'undefined') {
            new persianDatepicker('#from_date', {
                format: 'YYYY/MM/DD',
                autoClose: true
            });
            new persianDatepicker('#to_date', {
                format: 'YYYY/MM/DD',
                autoClose: true
            });
        }
    });
</script>
@endpush
@endsection
