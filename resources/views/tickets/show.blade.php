<x-dashboard-layout pageTitle="تیکت {{ $ticket->ticket_number }}">

<div class="p-4 sm:p-8 max-w-3xl mx-auto">
    {{-- Header --}}
    <div class="flex items-center gap-3 mb-8">
        <a href="{{ route('tickets.index') }}" class="p-2 text-surface-500 hover:bg-surface-100 rounded-xl transition-colors">
            <span class="material-symbols-outlined">arrow_forward</span>
        </a>
        <div class="flex-1">
            <h1 class="text-xl font-bold text-surface-900">{{ $ticket->subject }}</h1>
            <p class="text-xs text-surface-500 mt-0.5">
                {{ $ticket->ticket_number }} &bull;
                {{ $ticket->type_label }} &bull;
                حراجی:
                @if($ticket->listing)
                    <a href="{{ route('listings.show', $ticket->listing) }}" class="link-primary-dyn hover:underline">{{ $ticket->listing->title }}</a>
                @else
                    -
                @endif
            </p>
        </div>
        <span class="text-sm px-3 py-1 rounded-xl font-medium
            {{ $ticket->status === 'open' ? 'bg-primary-dyn-8 text-primary-dyn' : ($ticket->status === 'answered' ? 'bg-emerald-50 text-emerald-700' : 'bg-surface-100 text-surface-600') }}">
            {{ $ticket->status_label }}
        </span>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200/60 text-emerald-700 px-4 py-3 rounded-2xl mb-4 text-sm">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-rose-50 border border-rose-200/60 text-rose-700 px-4 py-3 rounded-2xl mb-4 text-sm">{{ session('error') }}</div>
    @endif

    {{-- Messages --}}
    <div class="space-y-4 mb-6">
        @foreach($ticket->messages as $msg)
            @php $isMe = $msg->user_id === auth()->id(); @endphp
            <div class="flex gap-3 {{ $isMe ? 'flex-row-reverse' : '' }}">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 text-sm font-bold
                    {{ $isMe ? 'bg-primary-dyn-8 text-primary-dyn' : ($msg->user->role === 'admin' ? 'bg-rose-50 text-rose-600' : 'bg-surface-100 text-surface-600') }}">
                    {{ mb_substr($msg->user->name ?? '?', 0, 1) }}
                </div>
                <div class="max-w-[75%]">
                    <div class="flex items-center gap-2 mb-1 {{ $isMe ? 'flex-row-reverse' : '' }}">
                        <span class="text-xs font-medium text-surface-700">
                            {{ $msg->user->name ?? 'کاربر' }}
                            @if($msg->user->role === 'admin')
                                <span class="bg-rose-50 text-rose-600 text-[10px] px-1.5 py-0.5 rounded-xl mr-1 font-medium">ادمین</span>
                            @endif
                        </span>
                        <span class="text-[11px] text-surface-400">{{ $msg->created_at->diffForHumans() }}</span>
                    </div>
                    <div class="px-4 py-3 rounded-2xl text-sm leading-relaxed
                        {{ $isMe ? 'btn-primary-dyn rounded-tl-sm' : 'bg-white border border-surface-200/60 text-surface-800 rounded-tr-sm shadow-sm' }}">
                        {!! nl2br(e($msg->message)) !!}
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Reply Form --}}
    @if(!$ticket->isClosed())
        <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-soft border border-surface-200/60 p-6">
            <form action="{{ route('tickets.reply', $ticket) }}" method="POST">
                @csrf
                <label class="block text-sm font-semibold text-surface-700 mb-2">پاسخ شما</label>
                <textarea name="message" rows="4"
                    class="w-full border border-surface-200 rounded-2xl px-4 py-3 text-sm focus-ring-primary resize-none mb-3 bg-surface-50"
                    placeholder="پیام خود را بنویسید..." required maxlength="5000"></textarea>
                <div class="flex items-center justify-between">
                    <button type="submit" class="btn-primary-dyn px-6 py-2.5 rounded-xl font-medium text-sm">
                        ارسال پاسخ
                    </button>
                    @if($ticket->creator_id === auth()->id())
                        <form action="{{ route('tickets.close', $ticket) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-sm text-surface-500 hover:text-rose-600 transition-colors"
                                onclick="return confirm('آیا از بستن تیکت مطمئن هستید؟')">
                                بستن تیکت
                            </button>
                        </form>
                    @endif
                </div>
            </form>
        </div>
    @else
        <div class="bg-surface-50 border border-surface-200/60 rounded-2xl p-5 text-center text-sm text-surface-500">
            <span class="material-symbols-outlined text-surface-400 text-3xl block mb-2">lock</span>
            این تیکت بسته شده است.
        </div>
    @endif
</div>

</x-dashboard-layout>
