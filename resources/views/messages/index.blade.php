@extends('layouts.seller')
@section('page-title', 'پیام‌های مدیریت')
@section('page-subtitle', 'مشاهده پیام‌های ارسالی از مدیریت')

@section('slot')

    <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-soft border border-surface-200/60 overflow-hidden">
        <!-- Header -->
        <div class="px-6 py-4 border-b border-surface-200/60 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-primary-dyn-8 rounded-2xl flex items-center justify-center">
                    <span class="material-symbols-outlined text-primary-dyn text-2xl">campaign</span>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-surface-900">پیام‌های مدیریت</h2>
                    @if($unreadCount > 0)
                        <p class="text-sm text-rose-600 font-medium mt-1">{{ $unreadCount }} پیام خوانده نشده</p>
                    @endif
                </div>
            </div>
            @if($unreadCount > 0)
                <button onclick="markAllRead()" class="text-sm link-primary-dyn font-medium flex items-center gap-2">
                    <span class="material-symbols-outlined text-lg">done_all</span>
                    <span>علامت‌گذاری همه به عنوان خوانده شده</span>
                </button>
            @endif
        </div>

        @if(session('success'))
        <div class="mx-6 mt-4 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl">
            {{ session('success') }}
        </div>
        @endif

        <!-- Messages List -->
        <div class="divide-y divide-surface-100">
            @forelse($messages as $message)
                <a href="{{ route('user.messages.show', $message) }}" 
                   class="block px-6 py-4 hover:bg-surface-50 transition-colors {{ !$message->isReadBy(auth()->user()) ? 'bg-primary-dyn-8' : '' }}">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-2xl bg-{{ $message->getPriorityColor() }}-100 flex items-center justify-center flex-shrink-0">
                            <span class="material-symbols-outlined text-{{ $message->getPriorityColor() }}-600 text-xl">campaign</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-1">
                                <p class="text-sm font-medium text-surface-900">{{ $message->title }}</p>
                                @if(!$message->isReadBy(auth()->user()))
                                    <span class="w-2 h-2 rounded-full flex-shrink-0" style="background: var(--color-primary);"></span>
                                @endif
                            </div>
                            <p class="text-xs text-surface-600 mb-1 line-clamp-2">{{ \Str::limit($message->message, 100) }}</p>
                            <p class="text-xs text-surface-400">{{ $message->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                </a>
            @empty
                <div class="px-6 py-12 text-center">
                    <span class="material-symbols-outlined text-surface-300 text-6xl mb-3 block">mail_outline</span>
                    <p class="text-surface-500">پیامی از مدیریت وجود ندارد</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($messages->hasPages())
            <div class="px-6 py-4 border-t border-surface-200/60">
                {{ $messages->links('vendor.pagination.custom') }}
            </div>
        @endif
    </div>

    @push('scripts')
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
    @endpush
@endsection
