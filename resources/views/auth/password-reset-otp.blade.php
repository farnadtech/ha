<!DOCTYPE html>
<html dir="rtl" lang="fa">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    @php
        $siteName = \App\Models\SiteSetting::get('site_name', 'حراجیو');
        $siteFavicon = \App\Models\SiteSetting::get('site_favicon', '');
        $faviconUrl = $siteFavicon ? rtrim(config('app.url'), '/') . '/storage/' . $siteFavicon : '';
        $primaryColor = \App\Models\SiteSetting::get('color_primary', '#6366f1');
        $primaryHover = \App\Models\SiteSetting::get('color_primary_hover', '#4f46e5');
    @endphp
    <title>تایید کد | {{ $siteName }}</title>
    @if($faviconUrl)<link rel="icon" type="image/png" href="{{ $faviconUrl }}"><link rel="shortcut icon" href="{{ $faviconUrl }}">@endif
    <link href="{{ asset('css/app.css') }}" rel="stylesheet"/>
    <link href="{{ asset('css/vazirmatn-local.css') }}" rel="stylesheet"/>
    <link href="{{ asset('css/material-symbols-local.css') }}" rel="stylesheet"/>
    <style>
    body { font-family: 'Vazirmatn', sans-serif; }
    :root {
        --color-primary: {{ $primaryColor }};
        --color-primary-hover: {{ $primaryHover }};
        --color-primary-rgb: {{ hexdec(substr($primaryColor, 1, 2)) }}, {{ hexdec(substr($primaryColor, 3, 2)) }}, {{ hexdec(substr($primaryColor, 5, 2)) }};
    }
    .btn-primary-dyn { background: linear-gradient(135deg, var(--color-primary), var(--color-primary-hover)); color: #fff; transition: all 0.2s; }
    .btn-primary-dyn:hover { box-shadow: 0 4px 15px rgba(var(--color-primary-rgb), 0.35); transform: translateY(-1px); }
    .focus-ring-primary:focus { outline: none; box-shadow: 0 0 0 3px rgba(var(--color-primary-rgb), 0.2); border-color: var(--color-primary); }
    .link-primary-dyn { color: var(--color-primary); } .link-primary-dyn:hover { color: var(--color-primary-hover); }
    .bg-primary-dyn-8 { background-color: rgba(var(--color-primary-rgb), 0.08); }
    .otp-input { letter-spacing: 0.5em; text-align: center; font-size: 1.5rem; font-weight: bold; }
    </style>
</head>
<body class="bg-surface-50 text-surface-900 antialiased min-h-screen flex items-center justify-center p-4">
<div class="bg-white/95 backdrop-blur-xl rounded-3xl shadow-xl-premium w-full max-w-md p-8 sm:p-12 border border-white/60">
    <div style="display:flex; flex-direction:row; align-items:center; justify-content:center; gap:12px; margin-bottom:2rem; width:100%; direction:ltr;">
        <div class="w-10 h-10 rounded-xl flex items-center justify-center bg-primary-dyn-8">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="color: var(--color-primary);"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2L2 7l10 5 10-5-10-5z"/></svg>
        </div>
        <h1 class="text-xl font-black tracking-tight link-primary-dyn">{{ $siteName }}</h1>
    </div>
    @if($errors->any())
        <div class="bg-rose-50 border-r-4 border-rose-500 rounded-xl p-4 mb-6">
            @foreach($errors->all() as $error)
                <p class="text-sm text-rose-700 font-medium">{{ $error }}</p>
            @endforeach
        </div>
    @endif
    @if(isset($verified) && $verified)
    <div class="mb-8 text-center">
        <h2 class="text-2xl font-bold text-surface-800 mb-2">رمز عبور جدید</h2>
        <p class="text-sm text-surface-500">رمز عبور جدید خود را وارد کنید</p>
    </div>
    <form action="{{ route('password.otp.reset') }}" method="POST" class="space-y-5">
        @csrf
        <input type="hidden" name="identifier" value="{{ $identifier }}">
        <div>
            <label class="block text-sm font-medium text-surface-700 mb-1">رمز عبور جدید</label>
            <input class="w-full px-4 py-3 bg-surface-50 border border-surface-200 rounded-xl focus-ring-primary transition-colors" name="password" id="pw1" type="password" placeholder="حداقل 8 کاراکتر" required minlength="8" oninput="checkMatch()"/>
        </div>
        <div>
            <label class="block text-sm font-medium text-surface-700 mb-1">تکرار رمز عبور</label>
            <input class="w-full px-4 py-3 bg-surface-50 border border-surface-200 rounded-xl focus-ring-primary transition-colors" name="password_confirmation" id="pw2" type="password" placeholder="تکرار رمز عبور" required oninput="checkMatch()"/>
            <p id="pw-error" class="text-xs text-rose-600 mt-1 hidden">رمز عبور و تکرار آن یکسان نیستند.</p>
        </div>
        <button type="submit" id="submit-btn" disabled class="w-full bg-surface-200 text-surface-400 font-bold py-3.5 rounded-xl transition-all flex items-center justify-center gap-2 cursor-not-allowed"><span>تغییر رمز عبور</span></button>
    </form>
    <script>
    function checkMatch() {
        var p1 = document.getElementById("pw1").value;
        var p2 = document.getElementById("pw2").value;
        var btn = document.getElementById("submit-btn");
        var err = document.getElementById("pw-error");
        var ok = p1.length >= 8 && p1 === p2;
        btn.disabled = !ok;
        btn.className = ok
            ? "w-full btn-primary-dyn font-bold py-3.5 rounded-xl transition-all flex items-center justify-center gap-2"
            : "w-full bg-surface-200 text-surface-400 font-bold py-3.5 rounded-xl transition-all flex items-center justify-center gap-2 cursor-not-allowed";
        if (p2.length > 0 && p1 !== p2) { err.classList.remove("hidden"); } else { err.classList.add("hidden"); }
    }
    </script>
    @else
    <div class="mb-8 text-center">
        <h2 class="text-2xl font-bold text-surface-800 mb-2">کد تایید را وارد کنید</h2>
        <p class="text-sm text-surface-500">کد 6 رقمی ارسال شده به <span class="font-bold text-surface-700 mx-1" dir="ltr">{{ $identifier }}</span> را وارد کنید</p>
    </div>
    <form action="{{ route('password.otp.verify') }}" method="POST" class="space-y-5">
        @csrf
        <input type="hidden" name="identifier" value="{{ $identifier }}">
        <div>
            <label class="block text-sm font-medium text-surface-700 mb-2 text-center">کد تایید</label>
            <input class="otp-input w-full px-4 py-4 bg-surface-50 border-2 border-surface-200 rounded-xl focus-ring-primary transition-colors" name="code" type="text" inputmode="numeric" maxlength="6" placeholder="     " autocomplete="one-time-code" autofocus required/>
        </div>
        <div class="text-center text-sm text-surface-500" id="timer-wrap">ارسال مجدد تا <span id="countdown" class="font-bold link-primary-dyn">02:00</span></div>
        <div class="text-center hidden" id="resend-wrap"><button type="button" onclick="document.getElementById('resend-form').submit()" class="text-sm font-bold link-primary-dyn underline">ارسال مجدد کد</button></div>
        <button type="submit" class="w-full btn-primary-dyn font-bold py-3.5 rounded-xl transition-all flex items-center justify-center gap-2"><span>تایید کد</span></button>
    </form>
    <form id="resend-form" action="{{ route('password.otp.send') }}" method="POST" class="hidden">@csrf<input type="hidden" name="identifier" value="{{ $identifier }}"></form>
    <div class="mt-4 text-center"><a href="{{ route('password.request') }}" class="text-sm text-surface-500 hover:text-surface-700">تغییر شماره/ایمیل</a></div>
    <script>
    let s=120;const cd=document.getElementById("countdown"),tw=document.getElementById("timer-wrap"),rw=document.getElementById("resend-wrap");
    function tick(){const m=Math.floor(s/60),sec=s%60;cd.textContent=String(m).padStart(2,"0")+":"+String(sec).padStart(2,"0");if(s--<=0){tw.classList.add("hidden");rw.classList.remove("hidden");return;}setTimeout(tick,1000);}
    tick();
    document.querySelector("input[name=code]").addEventListener("input",function(){this.value=this.value.replace(/\D/g,"").slice(0,6);});
    </script>
    @endif
    <div class="mt-8 text-center"><p class="text-xs text-surface-400">تمامی حقوق محفوظ است</p></div>
</div>
</body>
</html>

