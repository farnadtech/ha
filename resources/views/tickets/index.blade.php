@extends('layouts.seller')
@section('page-title', 'تیکت‌های پشتیبانی')
@section('page-subtitle', 'مدیریت درخواست‌ها و مکاتبات')

@section('slot')

<div class="p-4 sm:p-8">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-surface-900">تیکت‌های پشتیبانی</h1>
            <p class="text-sm text-surface-500 mt-1">مدیریت درخواست‌ها و مکاتبات</p>
        </div>
        <a href="{{ route('tickets.create') }}" class="flex items-center gap-2 btn-primary-dyn px-5 py-2.5 rounded-2xl font-medium">
            <span class="material-symbols-outlined text-xl">add</span>
            تیکت جدید
        </a>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200/60 text-emerald-700 px-4 py-3 rounded-2xl mb-4 text-sm">{{ session('success') }}</div>
    @endif

    <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-soft border border-surface-200/60 overflow-hidden">
        @forelse($tickets as $ticket)
            @php $unread = $ticket->unreadCountFor(auth()->id()); @endphp
            <a href="{{ route('tickets.show', $ticket) }}" class="flex items-center gap-4 px-6 py-4 border-b border-surface-100 last:border-0 hover:bg-surface-50/50 transition-all hover:-translate-y-0.5">
                <div class="w-10 h-10 rounded-2xl flex items-center justify-center shrink-0
                    {{ $ticket->status === 'open' ? 'bg-primary-dyn-8 text-primary-dyn' : ($ticket->status === 'answered' ? 'bg-emerald-50 text-emerald-600' : 'bg-surface-100 text-surface-500') }}">
                    <span class="material-symbols-outlined text-xl">support_agent</span>
                </div>
                <div class="flex-1 min-w-0" style="min-width:0; overflow:hidden;">
                    <div class="flex items-center gap-2" style="min-width:0;">
                        <p class="font-{{ $unread > 0 ? 'bold' : 'medium' }} text-surface-900" style="overflow:hidden; text-overflow:ellipsis; white-space:nowrap; min-width:0; flex:1;">{{ $ticket->subject }}</p>
                        @if($unread > 0)
                            <span class="bg-gradient-to-r from-rose-500 to-orange-500 text-white text-[10px] px-2 py-0.5 rounded-xl shrink-0 font-bold">{{ $unread }}</span>
                        @endif
                    </div>
                    <p class="text-xs text-gray-500 mt-0.5">
                        {{ $ticket->ticket_number }} &bull;
                        {{ $ticket->listing->title ?? '-' }} &bull;
                        {{ $ticket->type_label }}
                    </p>
                </div>
                <div class="text-left shrink-0">
                    <span class="text-xs px-2.5 py-1 rounded-xl font-medium
                        {{ $ticket->status === 'open' ? 'bg-primary-dyn-8 text-primary-dyn' : ($ticket->status === 'answered' ? 'bg-emerald-50 text-emerald-700' : 'bg-surface-100 text-surface-600') }}">
                        {{ $ticket->status_label }}
                    </span>
                    <p class="text-xs text-surface-400 mt-1">{{ $ticket->last_reply_at?->diffForHumans() }}</p>
                </div>
            </a>
        @empty
            <div class="py-16 text-center">
                <span class="material-symbols-outlined text-surface-300 text-5xl">inbox</span>
                <p class="text-surface-500 mt-3">هیچ تیکتی وجود ندارد</p>
                <a href="{{ route('tickets.create') }}" class="mt-4 inline-flex items-center gap-2 link-primary-dyn font-medium hover:underline">
                    <span class="material-symbols-outlined text-lg">add_circle</span>
                    ایجاد اولین تیکت
                </a>
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $tickets->links() }}</div>
</div>
@endsection
