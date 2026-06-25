@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto px-4 py-8">
    <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-soft border border-surface-200/60 p-8">
        <div class="text-center mb-8">
            <span class="material-symbols-outlined text-6xl text-primary mb-4">verified_user</span>
            <h1 class="text-2xl font-black text-surface-900 mb-2">تایید قرارداد فروشندگی</h1>
            <p class="text-surface-600 text-sm">کد ۶ رقمی ارسال شده به شماره تلفن خود را وارد کنید</p>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl mb-6">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-6">
            <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-blue-600 mt-0.5">sms</span>
                <div class="text-sm text-blue-800">
                    <p>کد تایید به شماره <strong>{{ $requestPhone ?? auth()->user()->phone }}</strong> ارسال شد.</p>
                    @if(isset($expiry) && $expiry)
                        <p class="mt-1 text-xs text-blue-600">
                            اعتبار کد تا: <span id="expiryTimer" data-expiry="{{ $expiry->timestamp }}">
                                {{ $expiry->diffInMinutes(now()) }} دقیقه
                            </span>
                        </p>
                    @endif
                </div>
            </div>
        </div>

        <form action="{{ route('seller-request.verify-contract') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label class="block text-sm font-bold text-surface-700 mb-3 text-center">کد تایید</label>
                <input type="text" name="otp_code" value="{{ old('otp_code') }}"
                       class="w-full text-center text-3xl font-mono tracking-widest border-surface-200 rounded-xl focus-ring-primary bg-surface-50 py-4"
                       placeholder="------"
                       maxlength="6"
                       dir="ltr"
                       required
                       autofocus
                       autocomplete="one-time-code">
                @error('otp_code')
                    <p class="text-red-500 text-sm mt-2 text-center">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" 
                    class="w-full btn-primary-dyn font-bold py-3 px-6 rounded-xl transition-colors flex items-center justify-center gap-2">
                <span class="material-symbols-outlined">check_circle</span>
                <span>تایید و ارسال درخواست</span>
            </button>
        </form>

        <div class="mt-6 text-center">
            <form action="{{ route('seller-request.resend-otp') }}" method="POST" class="inline">
                @csrf
                <button type="submit" id="resendBtn"
                        class="text-sm text-primary-dyn hover:underline font-medium flex items-center gap-1 mx-auto">
                    <span class="material-symbols-outlined text-base">refresh</span>
                    <span>ارسال مجدد کد</span>
                </button>
            </form>
        </div>

        <div class="mt-4 text-center">
            <a href="{{ route('seller-request.create') }}" 
               class="text-sm text-surface-500 hover:text-surface-700">
                بازگشت به فرم درخواست
            </a>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Countdown timer for OTP expiry
    const expiryEl = document.getElementById('expiryTimer');
    if (expiryEl) {
        const expiryTimestamp = parseInt(expiryEl.dataset.expiry) * 1000;
        
        function updateTimer() {
            const now = Date.now();
            const remaining = Math.max(0, Math.floor((expiryTimestamp - now) / 1000));
            const minutes = Math.floor(remaining / 60);
            const seconds = remaining % 60;
            
            if (remaining <= 0) {
                expiryEl.textContent = 'منقضی شده';
                expiryEl.classList.add('text-red-600');
                return;
            }
            
            expiryEl.textContent = `${minutes}:${seconds.toString().padStart(2, '0')} دقیقه`;
            requestAnimationFrame(updateTimer);
        }
        
        updateTimer();
    }

    // Auto-format OTP input (LTR numbers only)
    const otpInput = document.querySelector('input[name="otp_code"]');
    if (otpInput) {
        otpInput.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    }
</script>
@endpush
@endsection
