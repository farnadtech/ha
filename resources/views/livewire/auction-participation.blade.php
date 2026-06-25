<div class="space-y-4">
    <div class="bg-primary-dyn-8 rounded-2xl p-6 border border-primary-dyn/15">
        <div class="flex items-start gap-4 mb-4">
            <div class="w-12 h-12 bg-primary-dyn-8 rounded-full flex items-center justify-center flex-shrink-0">
                <span class="material-symbols-outlined text-primary-dyn text-2xl">lock</span>
            </div>
            <div class="flex-1">
                <h3 class="text-lg font-bold text-surface-900 mb-2">شرکت در مزایده</h3>
                <p class="text-sm text-surface-700 mb-3">
                    برای شرکت در این مزایده، ابتدا باید مبلغ سپرده را پرداخت کنید. این مبلغ در صورت عدم برنده شدن، به کیف پول شما بازگردانده می‌شود.
                </p>
                <div class="bg-white/80 rounded-2xl p-4 border border-primary-dyn/15">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-surface-600">مبلغ سپرده مورد نیاز:</span>
                        <span class="text-2xl font-black text-primary-dyn">
                            @price($listing->required_deposit) تومان
                        </span>
                    </div>
                    <p class="text-xs text-surface-400 mt-2">
                        ({{ \App\Services\PersianNumberService::convertToPersian(10) }}٪ از قیمت پایه)
                    </p>
                </div>
            </div>
        </div>

        @if($successMessage)
            <div class="bg-emerald-50 border border-emerald-400/60 text-emerald-700 px-4 py-3 rounded-2xl text-sm mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined">check_circle</span>
                <span>{{ $successMessage }}</span>
            </div>
        @endif

        @if($errorMessage)
            <div class="bg-rose-50 border border-rose-400/60 text-rose-700 px-4 py-3 rounded-2xl text-sm mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined">error</span>
                <span>{{ $errorMessage }}</span>
            </div>
        @endif

        @if($hasParticipated)
            <div class="bg-emerald-50 border-2 border-emerald-400/60 text-emerald-700 px-4 py-3 rounded-2xl flex items-center gap-3">
                <span class="material-symbols-outlined text-2xl">check_circle</span>
                <div class="flex-1">
                    <p class="font-bold">شما در این مزایده شرکت کرده‌اید</p>
                    <p class="text-sm mt-1">اکنون می‌توانید پیشنهادات خود را ثبت کنید</p>
                </div>
            </div>
        @else
            @if($listing->status === 'active')
                <button 
                    wire:click="participate"
                    class="w-full h-14 btn-primary-dyn text-lg font-bold rounded-2xl shadow-lg flex items-center justify-center gap-2 transition-all transform active:scale-[0.99]"
                    wire:loading.attr="disabled"
                >
                    <span wire:loading.remove class="material-symbols-outlined">how_to_reg</span>
                    <span wire:loading.remove>پرداخت سپرده و شرکت در مزایده</span>
                    <span wire:loading class="flex items-center gap-2">
                        <span class="material-symbols-outlined animate-spin">progress_activity</span>
                        در حال پردازش...
                    </span>
                </button>
                
                <p class="text-xs text-center text-surface-500 mt-3">
                    با کلیک بر روی دکمه، مبلغ سپرده از کیف پول شما کسر می‌شود
                </p>
            @else
                <div class="bg-surface-100 text-surface-500 px-4 py-3 rounded-2xl text-center">
                    مزایده فعال نیست
                </div>
            @endif
        @endif
    </div>
</div>
