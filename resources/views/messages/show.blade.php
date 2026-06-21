<x-dashboard-layout>
    <x-slot name="title">{{ $message->title }}</x-slot>
    <x-slot name="pageTitle">پیام مدیریت</x-slot>

    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <!-- Header -->
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                        <span class="material-symbols-outlined text-blue-600 text-2xl">campaign</span>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">{{ $message->title }}</h2>
                        <p class="text-sm text-gray-500">
                            ارسال شده توسط مدیریت در {{ \App\Services\JalaliDateService::toJalali($message->created_at, 'Y/m/d H:i') }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Message Content -->
            <div class="px-6 py-6">
                <div class="prose max-w-none">
                    <p class="text-gray-700 whitespace-pre-wrap leading-relaxed">{{ $message->message }}</p>
                </div>
            </div>

            <!-- Footer -->
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                <a href="{{ route('user.messages.index') }}" class="text-sm text-primary hover:text-blue-700 font-medium flex items-center gap-2">
                    <span class="material-symbols-outlined text-lg">arrow_back</span>
                    بازگشت به لیست پیام‌ها
                </a>
            </div>
        </div>
    </div>
</x-dashboard-layout>
