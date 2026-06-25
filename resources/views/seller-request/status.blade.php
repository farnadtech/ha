@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">
    <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-soft border border-surface-200/60 p-8">
        <div class="text-center mb-8">
            @if($user->seller_status === 'pending')
                <span class="material-symbols-outlined text-6xl text-amber-500 mb-4">schedule</span>
                <h1 class="text-2xl font-black text-surface-900 mb-2">درخواست شما در حال بررسی است</h1>
                <p class="text-surface-600">لطفا منتظر تایید مدیریت باشید</p>
            @elseif($user->seller_status === 'active')
                <span class="material-symbols-outlined text-6xl text-emerald-500 mb-4">check_circle</span>
                <h1 class="text-2xl font-black text-surface-900 mb-2">حساب فروشندگی شما فعال است</h1>
                <p class="text-surface-600">می‌توانید محصولات خود را اضافه کنید</p>
            @elseif($user->seller_status === 'rejected')
                <span class="material-symbols-outlined text-6xl text-rose-500 mb-4">cancel</span>
                <h1 class="text-2xl font-black text-surface-900 mb-2">درخواست شما رد شد</h1>
                <p class="text-surface-600">{{ $user->seller_rejection_reason }}</p>
            @elseif($user->seller_status === 'suspended')
                <span class="material-symbols-outlined text-6xl text-rose-500 mb-4">block</span>
                <h1 class="text-2xl font-black text-surface-900 mb-2">حساب شما تعلیق شده است</h1>
                <p class="text-surface-600">{{ $user->seller_rejection_reason }}</p>
            @endif
        </div>

        <div class="bg-surface-50/80 rounded-2xl p-6 space-y-3 border border-surface-200/60">
            <div class="flex justify-between">
                <span class="text-surface-600">تاریخ درخواست:</span>
                <span class="font-bold text-surface-900">{{ \Morilog\Jalali\Jalalian::fromDateTime($user->seller_requested_at)->format('Y/m/d H:i') }}</span>
            </div>
            
            @if($user->seller_approved_at)
            <div class="flex justify-between">
                <span class="text-surface-600">تاریخ تایید:</span>
                <span class="font-bold text-surface-900">{{ \Morilog\Jalali\Jalalian::fromDateTime($user->seller_approved_at)->format('Y/m/d H:i') }}</span>
            </div>
            @endif

            <div class="flex justify-between">
                <span class="text-surface-600">وضعیت:</span>
                <span class="font-bold">
                    @if($user->seller_status === 'pending')
                        <span class="text-amber-600">در انتظار تایید</span>
                    @elseif($user->seller_status === 'active')
                        <span class="text-emerald-600">فعال</span>
                    @elseif($user->seller_status === 'rejected')
                        <span class="text-rose-600">رد شده</span>
                    @elseif($user->seller_status === 'suspended')
                        <span class="text-rose-600">تعلیق شده</span>
                    @endif
                </span>
            </div>
        </div>

        <div class="mt-6 text-center">
            <a href="{{ route('dashboard') }}" 
               class="inline-block btn-primary-dyn font-bold py-3 px-8 rounded-xl transition-colors">
                بازگشت به داشبورد
            </a>
        </div>
    </div>
</div>
@endsection
