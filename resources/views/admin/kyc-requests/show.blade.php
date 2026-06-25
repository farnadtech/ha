@extends('layouts.admin')

@section('title', 'جزئیات درخواست احراز هویت')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.kyc-requests.index') }}" class="p-2 text-surface-500 hover:bg-surface-100 rounded-xl transition-colors">
                <span class="material-symbols-outlined">arrow_forward</span>
            </a>
            <h1 class="text-2xl font-bold">جزئیات درخواست احراز هویت</h1>
        </div>
        <div class="flex items-center gap-3">
            @php
                $statusColors = [
                    'pending' => 'bg-amber-100 text-amber-800 border-amber-200',
                    'approved' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                    'rejected' => 'bg-rose-100 text-rose-800 border-rose-200',
                ];
            @endphp
            <span class="px-3 py-1.5 text-sm font-medium rounded-full border {{ $statusColors[$kycRequest->status] ?? 'bg-gray-100 text-gray-800 border-gray-200' }}">
                {{ $kycRequest->status_label }}
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200/60 text-emerald-700 px-5 py-4 rounded-2xl mb-6 flex items-center gap-3">
            <span class="material-symbols-outlined">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- User Info Card --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-sm border border-surface-200/60 p-6 mb-6">
                <h2 class="text-lg font-bold mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary-dyn">person</span>
                    اطلاعات کاربر
                </h2>
                <div class="space-y-3">
                    <div>
                        <label class="text-xs text-surface-500">نام و نام خانوادگی</label>
                        <p class="font-medium text-surface-800">{{ $kycRequest->user->name ?? '-' }}</p>
                    </div>
                    <div>
                        <label class="text-xs text-surface-500">ایمیل</label>
                        <p class="font-medium text-surface-800" dir="ltr">{{ $kycRequest->user->email ?? '-' }}</p>
                    </div>
                    @if($kycRequest->user->phone)
                    <div>
                        <label class="text-xs text-surface-500">شماره موبایل</label>
                        <p class="font-medium text-surface-800" dir="ltr">@persian($kycRequest->user->phone)</p>
                    </div>
                    @endif
                    <div>
                        <label class="text-xs text-surface-500">نقش</label>
                        <p class="font-medium text-surface-800">
                            @php
                                $roleLabels = ['buyer' => 'خریدار', 'seller' => 'فروشنده', 'admin' => 'مدیر'];
                            @endphp
                            {{ $roleLabels[$kycRequest->user->role] ?? $kycRequest->user->role }}
                        </p>
                    </div>
                    <div>
                        <label class="text-xs text-surface-500">تاریخ ثبت‌نام</label>
                        <p class="font-medium text-surface-800">@persian(\Morilog\Jalali\Jalalian::fromCarbon($kycRequest->user->created_at)->format('Y/m/d'))</p>
                    </div>
                </div>
            </div>

            {{-- Request Info --}}
            <div class="bg-white rounded-2xl shadow-sm border border-surface-200/60 p-6">
                <h2 class="text-lg font-bold mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary-dyn">info</span>
                    اطلاعات درخواست
                </h2>
                <div class="space-y-3">
                    <div>
                        <label class="text-xs text-surface-500">تاریخ ارسال</label>
                        <p class="font-medium text-surface-800">@persian(\Morilog\Jalali\Jalalian::fromCarbon($kycRequest->created_at)->format('Y/m/d H:i'))</p>
                    </div>
                    @if($kycRequest->reviewed_at)
                    <div>
                        <label class="text-xs text-surface-500">تاریخ بررسی</label>
                        <p class="font-medium text-surface-800">@persian(\Morilog\Jalali\Jalalian::fromCarbon($kycRequest->reviewed_at)->format('Y/m/d H:i'))</p>
                    </div>
                    @endif
                    @if($kycRequest->reviewer)
                    <div>
                        <label class="text-xs text-surface-500">بررسی‌کننده</label>
                        <p class="font-medium text-surface-800">{{ $kycRequest->reviewer->name }}</p>
                    </div>
                    @endif
                    @if($kycRequest->reject_reason)
                    <div>
                        <label class="text-xs text-surface-500">دلیل رد</label>
                        <p class="text-sm text-rose-700 bg-rose-50 rounded-xl p-3">{{ $kycRequest->reject_reason }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Submitted Data --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-sm border border-surface-200/60 p-6 mb-6">
                <h2 class="text-lg font-bold mb-6 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary-dyn">description</span>
                    اطلاعات ارسال شده
                </h2>

                @if($kycRequest->submitted_data && count($kycRequest->submitted_data) > 0)
                    <div class="space-y-4">
                        @php
                            $typeLabels = ['text' => 'متن', 'number' => 'عدد', 'textarea' => 'متن طولانی', 'file' => 'فایل', 'image' => 'تصویر', 'date' => 'تاریخ'];
                        @endphp
                        @foreach($fields as $field)
                            @php
                                $value = $kycRequest->submitted_data[$field->field_key] ?? null;
                                $file = $kycRequest->getFileForField($field->field_key);
                            @endphp

                            @if($value || $file)
                            <div class="border border-surface-200 rounded-xl p-4">
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="text-sm font-bold text-surface-800">{{ $field->label }}</span>
                                    <span class="text-xs text-surface-400">({{ $typeLabels[$field->field_type] ?? $field->field_type }})</span>
                                    @if($field->is_required)
                                        <span class="text-xs text-rose-500">*</span>
                                    @endif
                                </div>

                                @if(in_array($field->field_type, ['file', 'image']))
                                    {{-- File/Image field --}}
                                    @if($file)
                                        @if($field->field_type === 'image')
                                            <div class="mt-2">
                                                <img src="{{ route('admin.kyc-files.download', $file) }}" 
                                                     alt="{{ $file->original_filename }}"
                                                     class="max-w-xs rounded-xl border border-surface-200"
                                                     onerror="this.src=''; this.alt='تصویر قابل نمایش نیست'; this.classList.add('bg-surface-100', 'p-4');">
                                            </div>
                                        @endif
                                        <a href="{{ route('admin.kyc-files.download', $file) }}" 
                                           class="inline-flex items-center gap-2 mt-2 text-sm text-blue-600 hover:text-blue-800">
                                            <span class="material-symbols-outlined text-sm">download</span>
                                            <span>{{ $file->original_filename }}</span>
                                        </a>
                                    @else
                                        <p class="text-sm text-surface-400">فایلی ارسال نشده است</p>
                                    @endif
                                @elseif($field->field_type === 'textarea')
                                    <p class="text-sm text-surface-800 bg-surface-50 rounded-lg p-3 whitespace-pre-wrap">{{ $value }}</p>
                                @else
                                    <p class="text-sm text-surface-800">{{ $value }}</p>
                                @endif
                            </div>
                            @endif
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 text-surface-400">
                        <span class="material-symbols-outlined text-4xl mb-2 block">inbox</span>
                        <p>اطلاعات متنی ارسال نشده است</p>
                    </div>
                @endif

                {{-- Show uploaded files that might not be in submitted_data --}}
                @if($kycRequest->files->count() > 0)
                    <div class="mt-6 pt-6 border-t border-surface-100">
                        <h3 class="text-sm font-bold text-surface-700 mb-3">فایل‌های ارسال شده</h3>
                        <div class="space-y-2">
                            @foreach($kycRequest->files as $file)
                                <a href="{{ route('admin.kyc-files.download', $file) }}" 
                                   class="flex items-center gap-3 p-3 bg-surface-50 rounded-xl hover:bg-surface-100 transition-colors">
                                    <span class="material-symbols-outlined text-primary-dyn">attach_file</span>
                                    <div class="flex-1">
                                        <p class="text-sm font-medium text-surface-800">{{ $file->original_filename }}</p>
                                        <p class="text-xs text-surface-400">{{ $file->field_key }}</p>
                                    </div>
                                    <span class="material-symbols-outlined text-surface-400">download</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- Actions --}}
            @if($kycRequest->status === 'pending')
            <div class="bg-white rounded-2xl shadow-sm border border-surface-200/60 p-6">
                <h2 class="text-lg font-bold mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary-dyn">gavel</span>
                    اقدام
                </h2>

                <div class="flex flex-col sm:flex-row gap-4">
                    {{-- Approve Button --}}
                    <form method="POST" action="{{ route('admin.kyc-requests.approve', $kycRequest) }}" class="flex-1">
                        @csrf
                        <button type="submit" 
                                class="w-full bg-emerald-500 text-white px-6 py-3 rounded-xl hover:bg-emerald-600 transition-all font-medium flex items-center justify-center gap-2 shadow-sm"
                                onclick="return confirm('آیا از تایید این درخواست اطمینان دارید؟')">
                            <span class="material-symbols-outlined">check_circle</span>
                            <span>تایید درخواست</span>
                        </button>
                    </form>

                    {{-- Reject Button --}}
                    <button type="button" onclick="openRejectModal()"
                            class="flex-1 bg-rose-500 text-white px-6 py-3 rounded-xl hover:bg-rose-600 transition-all font-medium flex items-center justify-center gap-2 shadow-sm">
                        <span class="material-symbols-outlined">cancel</span>
                        <span>رد درخواست</span>
                    </button>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

{{-- Reject Modal --}}
<div id="rejectModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full shadow-xl border border-surface-200/60">
        <div class="p-6">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-12 h-12 bg-rose-50 rounded-2xl flex items-center justify-center">
                    <span class="material-symbols-outlined text-rose-500 text-2xl">cancel</span>
                </div>
                <h3 class="text-xl font-bold text-surface-900">رد درخواست</h3>
            </div>
            
            <form method="POST" action="{{ route('admin.kyc-requests.reject', $kycRequest) }}">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-surface-700 mb-2">دلیل رد درخواست <span class="text-rose-500">*</span></label>
                    <textarea name="reject_reason" rows="4" required
                              class="w-full px-4 py-3 border border-surface-200 rounded-xl bg-surface-50 focus-ring-primary transition-all"
                              placeholder="لطفا دلیل رد درخواست را وارد کنید..."></textarea>
                </div>

                <div class="flex gap-3">
                    <button type="button" onclick="closeRejectModal()" class="flex-1 px-4 py-2.5 border border-surface-200 text-surface-700 rounded-xl hover:bg-surface-50 font-medium transition-all">
                        انصراف
                    </button>
                    <button type="submit" class="flex-1 px-4 py-2.5 bg-rose-500 text-white rounded-xl hover:bg-rose-600 font-medium transition-all">
                        تایید و رد
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function openRejectModal() {
        document.getElementById('rejectModal').classList.remove('hidden');
    }
    function closeRejectModal() {
        document.getElementById('rejectModal').classList.add('hidden');
    }
    // Close modal on outside click
    document.getElementById('rejectModal').addEventListener('click', function(e) {
        if (e.target === this) closeRejectModal();
    });
</script>
@endpush
@endsection
