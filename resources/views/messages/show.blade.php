<x-dashboard-layout>
    <x-slot name="title">{{ $message->title }}</x-slot>
    <x-slot name="pageTitle">پیام مدیریت</x-slot>

    <div class="max-w-3xl mx-auto">
        <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-soft border border-surface-200/60 overflow-hidden">
            <!-- Header -->
            <div class="px-6 py-4 border-b border-surface-200/60">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-12 h-12 bg-primary-dyn-8 rounded-2xl flex items-center justify-center">
                        <span class="material-symbols-outlined text-primary-dyn text-2xl">campaign</span>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-surface-900">{{ $message->title }}</h2>
                        <p class="text-sm text-surface-500">
                            ارسال شده توسط مدیریت در {{ \App\Services\JalaliDateService::toJalali($message->created_at, 'Y/m/d H:i') }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Message Content -->
            <div class="px-6 py-6">
                <div class="prose max-w-none">
                    <p class="text-surface-700 whitespace-pre-wrap leading-relaxed">{{ $message->message }}</p>
                </div>
            </div>

            <!-- Footer -->
            <div class="px-6 py-4 bg-surface-50/80 border-t border-surface-200/60">
                <a href="{{ route('user.messages.index') }}" class="text-sm link-primary-dyn font-medium flex items-center gap-2">
                    <span class="material-symbols-outlined text-lg">arrow_back</span>
                    بازگشت به لیست پیام‌ها
                </a>
            </div>
        </div>
    </div>
</x-dashboard-layout>
