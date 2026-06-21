<x-dashboard-layout>
    <x-slot name="title">پیام‌های مدیریت</x-slot>
    <x-slot name="pageTitle">پیام‌های مدیریت</x-slot>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <!-- Header -->
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <span class="material-symbols-outlined text-blue-600 text-2xl">campaign</span>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-gray-900">پیام‌های مدیریت</h2>
                    @if($unreadCount > 0)
                        <p class="text-sm text-red-600 font-medium mt-1">{{ $unreadCount }} پیام خوانده نشده</p>
                    @endif
                </div>
            </div>
            @if($unreadCount > 0)
                <button onclick="markAllRead()" class="text-sm text-primary hover:text-blue-700 font-medium flex items-center gap-2">
                    <span class="material-symbols-outlined text-lg">done_all</span>
                    <span>علامت‌گذاری همه به عنوان خوانده شده</span>
                </button>
            @endif
        </div>

        @if(session('success'))
        <div class="mx-6 mt-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
        @endif

        <!-- Messages List -->
        <div class="divide-y divide-gray-100">
            @forelse($messages as $message)
                <a href="{{ route('user.messages.show', $message) }}" 
                   class="block px-6 py-4 hover:bg-gray-50 transition-colors {{ !$message->isReadBy(auth()->user()) ? 'bg-blue-50/50' : '' }}">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-full bg-{{ $message->getPriorityColor() }}-100 flex items-center justify-center flex-shrink-0">
                            <span class="material-symbols-outlined text-{{ $message->getPriorityColor() }}-600 text-xl">campaign</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-1">
                                <p class="text-sm font-medium text-gray-900">{{ $message->title }}</p>
                                @if(!$message->isReadBy(auth()->user()))
                                    <span class="w-2 h-2 bg-blue-500 rounded-full flex-shrink-0"></span>
                                @endif
                            </div>
                            <p class="text-xs text-gray-600 mb-1 line-clamp-2">{{ \Str::limit($message->message, 100) }}</p>
                            <p class="text-xs text-gray-400">{{ $message->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                </a>
            @empty
                <div class="px-6 py-12 text-center">
                    <span class="material-symbols-outlined text-gray-300 text-6xl mb-3 block">mail_outline</span>
                    <p class="text-gray-500">پیامی از مدیریت وجود ندارد</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($messages->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $messages->links('vendor.pagination.custom') }}
            </div>
        @endif
    </div>

    <x-slot name="scripts">
        <script>
        function markAllRead() {
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            if (!csrfToken) {
                alert('خطا: توکن امنیتی یافت نشد');
                return;
            }
            
            fetch('{{ route('user.messages.mark-all-read') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken.content,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(data => {
                        throw new Error(data.message || 'خطا در ارتباط با سرور: ' + response.status);
                    }).catch(err => {
                        if (err.message) throw err;
                        throw new Error('خطا در ارتباط با سرور: ' + response.status);
                    });
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    // Show success message
                    const header = document.querySelector('.px-6.py-4.border-b');
                    if (header) {
                        const successMsg = document.createElement('div');
                        successMsg.className = 'mx-6 mt-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg';
                        successMsg.textContent = 'تمام پیام‌ها به عنوان خوانده شده علامت‌گذاری شدند';
                        header.parentNode.insertBefore(successMsg, header.nextSibling);
                    }
                    setTimeout(() => location.reload(), 1000);
                } else {
                    alert('خطا در علامت‌گذاری پیام‌ها');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('خطا در ارتباط با سرور: ' + error.message);
            });
        }
        </script>
    </x-slot>
</x-dashboard-layout>
