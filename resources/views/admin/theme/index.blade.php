@extends('layouts.admin')
@section('title', 'شخصی‌سازی هدر و فوتر')

@section('content')
<div dir="rtl" x-data="{ tab: 'header' }">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">شخصی‌سازی هدر و فوتر</h1>
            <p class="text-sm text-gray-500 mt-1">تنظیمات در کل سایت اعمال می‌شود</p>
        </div>
        <a href="{{ route('home') }}" target="_blank"
           class="flex items-center gap-2 border border-gray-300 text-gray-600 px-4 py-2 rounded-lg text-sm hover:bg-gray-50 transition-colors">
            <span class="material-symbols-outlined text-base">open_in_new</span>
            پیش‌نمایش
        </a>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-4 flex items-center gap-2">
        <span class="material-symbols-outlined text-base">check_circle</span>
        {{ session('success') }}
    </div>
    @endif

    {{-- Tabs --}}
    <div class="flex gap-1 bg-gray-100 p-1 rounded-xl mb-6 w-fit">
        @foreach([['header','هدر عمومی','web'], ['footer','فوتر','bottom_panel_close'], ['dashboard','هدر داشبورد','dashboard']] as [$key,$label,$icon])
        <button @click="tab='{{ $key }}'"
                :class="tab==='{{ $key }}' ? 'bg-white shadow text-primary font-semibold' : 'text-gray-600 hover:text-gray-900'"
                class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm transition-all">
            <span class="material-symbols-outlined text-base">{{ $icon }}</span>
            {{ $label }}
        </button>
        @endforeach
    </div>

    <form method="POST" action="{{ route('admin.theme.save') }}" enctype="multipart/form-data">
        @csrf

        {{-- ===== HEADER TAB ===== --}}
        <div x-show="tab==='header'" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                {{-- Logo --}}
                <div class="bg-white border border-gray-200 rounded-xl p-5">
                    <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-lg">image</span>
                        لوگو
                    </h3>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">تصویر لوگو (اختیاری)</label>
                            @if($settings['header_logo'])
                                <img src="{{ url('storage/'.$settings['header_logo']) }}" class="h-10 mb-2 rounded">
                            @endif
                            <input type="file" name="header_logo_file" accept="image/*" class="text-sm text-gray-600 file:mr-2 file:py-1 file:px-3 file:rounded file:border-0 file:bg-blue-50 file:text-blue-700 file:text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">متن لوگو</label>
                            <input type="text" name="header_logo_text" value="{{ $settings['header_logo_text'] }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-primary">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">آیکون لوگو</label>
                            <div class="flex gap-2">
                                <input type="text" name="header_logo_icon" value="{{ $settings['header_logo_icon'] }}"
                                       class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-primary" placeholder="gavel">
                                <button type="button" onclick="openIconPicker(v=>document.querySelector('[name=header_logo_icon]').value=v)"
                                        class="px-3 py-2 border border-gray-300 rounded-lg text-sm text-primary hover:bg-blue-50">
                                    <span class="material-symbols-outlined text-base">grid_view</span>
                                </button>
                            </div>
                            <p class="text-xs text-gray-400 mt-1">پیش‌نمایش: <span class="material-symbols-outlined text-sm align-middle" id="header-icon-preview">{{ $settings['header_logo_icon'] }}</span></p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">سایز لوگو (px)</label>
                            <input type="number" name="header_logo_size" value="{{ $settings['header_logo_size'] ?? 40 }}" min="20" max="120"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-primary">
                        </div>
                    </div>
                </div>

                {{-- Colors & Style --}}
                <div class="bg-white border border-gray-200 rounded-xl p-5">
                    <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-lg">palette</span>
                        رنگ و استایل
                    </h3>
                    <div class="space-y-3">
                        <div class="flex items-center gap-3">
                            <label class="text-sm font-medium text-gray-700 w-32">رنگ پس‌زمینه</label>
                            <input type="color" name="header_bg" value="{{ $settings['header_bg'] }}"
                                   class="w-10 h-9 rounded border border-gray-300 cursor-pointer">
                            <input type="text" value="{{ $settings['header_bg'] }}" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm"
                                   oninput="document.querySelector('[name=header_bg]').value=this.value">
                        </div>
                        <div class="flex items-center gap-3">
                            <label class="text-sm font-medium text-gray-700 w-32">رنگ متن</label>
                            <input type="color" name="header_text_color" value="{{ $settings['header_text_color'] }}"
                                   class="w-10 h-9 rounded border border-gray-300 cursor-pointer">
                            <input type="text" value="{{ $settings['header_text_color'] }}" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm"
                                   oninput="document.querySelector('[name=header_text_color]').value=this.value">
                        </div>
                        <div class="flex items-center gap-3">
                            <label class="text-sm font-medium text-gray-700 w-32">ارتفاع هدر (px)</label>
                            <input type="number" name="header_height" value="{{ $settings['header_height'] }}" min="50" max="120"
                                   class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-primary">
                        </div>
                        <div class="flex items-center gap-3">
                            <label class="text-sm font-medium text-gray-700 w-32">هدر چسبنده</label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="header_sticky" value="1" {{ $settings['header_sticky'] ? 'checked' : '' }} class="accent-primary w-4 h-4">
                                <span class="text-sm text-gray-600">فعال</span>
                            </label>
                        </div>
                        <div class="flex items-center gap-3">
                            <label class="text-sm font-medium text-gray-700 w-32">نمایش جستجو</label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="header_show_search" value="1" {{ $settings['header_show_search'] ? 'checked' : '' }} class="accent-primary w-4 h-4">
                                <span class="text-sm text-gray-600">فعال</span>
                            </label>
                        </div>
                        <div class="flex items-center gap-3">
                            <label class="text-sm font-medium text-gray-700 w-32">منوی دسته‌بندی</label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="header_show_cats" value="1" {{ $settings['header_show_cats'] ? 'checked' : '' }} class="accent-primary w-4 h-4">
                                <span class="text-sm text-gray-600">فعال</span>
                            </label>
                        </div>
                        <div class="flex items-center gap-3">
                            <label class="text-sm font-medium text-gray-700 w-32">دکمه تخفیف‌ها</label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="header_show_discount" value="1" {{ ($settings['header_show_discount'] ?? '1') ? 'checked' : '' }} class="accent-primary w-4 h-4">
                                <span class="text-sm text-gray-600">فعال</span>
                            </label>
                        </div>
                        <div class="flex items-center gap-3">
                            <label class="text-sm font-medium text-gray-700 w-32">متن دکمه تخفیف</label>
                            <input type="text" name="header_discount_text" value="{{ $settings['header_discount_text'] ?? 'حراجی‌های داغ' }}" class="flex-1 px-3 py-1.5 border border-gray-300 rounded-lg text-sm">
                        </div>
                        <div class="flex items-center gap-3">
                            <label class="text-sm font-medium text-gray-700 w-32">لینک دکمه تخفیف</label>
                            <input type="text" name="header_discount_url" value="{{ $settings['header_discount_url'] ?? '' }}" placeholder="خالی = حراجی‌ها با بیشترین پیشنهاد" class="flex-1 px-3 py-1.5 border border-gray-300 rounded-lg text-sm">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Nav Links --}}
            <div class="bg-white border border-gray-200 rounded-xl p-5">
                <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary text-lg">menu</span>
                    لینک‌های منوی هدر (اختیاری)
                </h3>
                <div id="nav-links-container" class="space-y-3 mb-3">
                    @foreach($settings['header_nav_links'] as $i => $link)
                    <div class="nav-link-row border border-gray-200 rounded-xl overflow-hidden" data-index="{{ $i }}">
                        {{-- ردیف اصلی --}}
                        <div class="grid gap-2 p-3 bg-gray-50 items-end" style="grid-template-columns:1fr 1fr 110px auto auto;">
                            <div>
                                <label class="text-xs text-gray-500 block mb-1">عنوان</label>
                                <input type="text" name="header_nav_links[label][]" value="{{ $link['label'] }}" class="w-full px-2 py-1.5 border border-gray-300 rounded text-sm">
                            </div>
                            <div>
                                <label class="text-xs text-gray-500 block mb-1">لینک</label>
                                <input type="text" name="header_nav_links[url][]" value="{{ $link['url'] }}" class="w-full px-2 py-1.5 border border-gray-300 rounded text-sm" placeholder="/listings">
                            </div>
                            <div>
                                <label class="text-xs text-gray-500 block mb-1">آیکون</label>
                                <input type="text" name="header_nav_links[icon][]" value="{{ $link['icon'] ?? '' }}" class="w-full px-2 py-1.5 border border-gray-300 rounded text-sm" placeholder="home">
                            </div>
                            <div class="flex items-end gap-1">
                                <button type="button" onclick="toggleChildren(this)"
                                        class="p-1.5 border border-blue-200 rounded bg-blue-50 text-blue-600 hover:bg-blue-100" title="زیرمنو">
                                    <span class="material-symbols-outlined text-sm">expand_more</span>
                                </button>
                                <button type="button" onclick="this.closest('.nav-link-row').remove()"
                                        class="p-1.5 border border-red-200 rounded bg-red-50 text-red-500 hover:bg-red-100">
                                    <span class="material-symbols-outlined text-sm">delete</span>
                                </button>
                            </div>
                        </div>
                        {{-- زیرمنو سطح ۱ --}}
                        <div class="children-container {{ count($link['children'] ?? []) > 0 ? '' : 'hidden' }} border-t border-gray-200 bg-white p-3 space-y-2">
                            <p class="text-xs font-semibold text-gray-500 mb-2">زیرمنو سطح ۱</p>
                            <div class="child-rows space-y-2">
                                @foreach($link['children'] ?? [] as $j => $child)
                                <div class="child-row border border-gray-100 rounded-lg overflow-hidden">
                                    <div class="grid gap-2 p-2 bg-blue-50 items-end" style="grid-template-columns:1fr 1fr 100px auto auto;">
                                        <div>
                                            <label class="text-xs text-gray-400 block mb-1">عنوان</label>
                                            <input type="text" name="header_nav_links[child_label][{{ $i }}][]" value="{{ $child['label'] }}" class="w-full px-2 py-1.5 border border-gray-300 rounded text-sm">
                                        </div>
                                        <div>
                                            <label class="text-xs text-gray-400 block mb-1">لینک</label>
                                            <input type="text" name="header_nav_links[child_url][{{ $i }}][]" value="{{ $child['url'] }}" class="w-full px-2 py-1.5 border border-gray-300 rounded text-sm">
                                        </div>
                                        <div>
                                            <label class="text-xs text-gray-400 block mb-1">آیکون</label>
                                            <input type="text" name="header_nav_links[child_icon][{{ $i }}][]" value="{{ $child['icon'] ?? '' }}" class="w-full px-2 py-1.5 border border-gray-300 rounded text-sm">
                                        </div>
                                        <div class="flex items-end gap-1">
                                            <button type="button" onclick="toggleGrandchildren(this)"
                                                    class="p-1.5 border border-purple-200 rounded bg-purple-50 text-purple-600 hover:bg-purple-100" title="زیرمنو سطح ۲">
                                                <span class="material-symbols-outlined text-sm">expand_more</span>
                                            </button>
                                            <button type="button" onclick="this.closest('.child-row').remove()"
                                                    class="p-1.5 border border-red-200 rounded bg-red-50 text-red-500">
                                                <span class="material-symbols-outlined text-sm">delete</span>
                                            </button>
                                        </div>
                                    </div>
                                    {{-- زیرمنو سطح ۲ --}}
                                    <div class="grandchildren-container {{ count($child['children'] ?? []) > 0 ? '' : 'hidden' }} border-t border-gray-100 bg-purple-50 p-2 space-y-1">
                                        <p class="text-xs font-semibold text-gray-400 mb-1">زیرمنو سطح ۲</p>
                                        <div class="grand-rows space-y-1">
                                            @foreach($child['children'] ?? [] as $k => $grand)
                                            <div class="grand-row grid gap-2 items-center" style="grid-template-columns:1fr 1fr 90px auto;">
                                                <input type="text" name="header_nav_links[grand_label][{{ $i }}][{{ $j }}][]" value="{{ $grand['label'] }}" class="px-2 py-1 border border-gray-300 rounded text-xs" placeholder="عنوان">
                                                <input type="text" name="header_nav_links[grand_url][{{ $i }}][{{ $j }}][]" value="{{ $grand['url'] }}" class="px-2 py-1 border border-gray-300 rounded text-xs" placeholder="/url">
                                                <input type="text" name="header_nav_links[grand_icon][{{ $i }}][{{ $j }}][]" value="{{ $grand['icon'] ?? '' }}" class="px-2 py-1 border border-gray-300 rounded text-xs" placeholder="آیکون">
                                                <button type="button" onclick="this.closest('.grand-row').remove()" class="p-1 border border-red-200 rounded bg-red-50 text-red-500">
                                                    <span class="material-symbols-outlined text-xs">delete</span>
                                                </button>
                                            </div>
                                            @endforeach
                                        </div>
                                        <button type="button" onclick="addGrandchild(this, {{ $i }}, {{ $j }})"
                                                class="mt-1 text-xs text-purple-600 flex items-center gap-1 hover:underline">
                                            <span class="material-symbols-outlined text-xs">add</span> افزودن سطح ۲
                                        </button>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <button type="button" onclick="addChild(this, {{ $i }})"
                                    class="mt-1 text-xs text-blue-600 flex items-center gap-1 hover:underline">
                                <span class="material-symbols-outlined text-xs">add</span> افزودن زیرمنو
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>
                <button type="button" onclick="addNavLink()"
                        class="w-full py-2 border border-dashed border-primary rounded-lg text-primary text-sm flex items-center justify-center gap-2 hover:bg-blue-50">
                    <span class="material-symbols-outlined text-base">add</span> افزودن لینک
                </button>
            </div>

            {{-- Live Preview --}}
            <div class="bg-white border border-gray-200 rounded-xl p-5">
                <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary text-lg">preview</span>
                    پیش‌نمایش هدر
                </h3>
                <div id="header-preview" class="rounded-xl overflow-hidden border border-gray-200">
                    <div class="flex items-center justify-between px-6 gap-4" id="preview-header-bar"
                         style="background:{{ $settings['header_bg'] }}; height:{{ $settings['header_height'] }}px; color:{{ $settings['header_text_color'] }};">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-primary">
                                <span class="material-symbols-outlined text-xl" id="preview-logo-icon">{{ $settings['header_logo_icon'] }}</span>
                            </div>
                            <span class="font-black text-lg" id="preview-logo-text">{{ $settings['header_logo_text'] }}</span>
                        </div>
                        <div class="flex-1 max-w-sm mx-4">
                            @if($settings['header_show_search'])
                            <div class="bg-gray-100 rounded-lg h-9 flex items-center px-3 gap-2 text-gray-400 text-sm">
                                <span class="material-symbols-outlined text-base">search</span>
                                جستجو...
                            </div>
                            @endif
                        </div>
                        <div class="flex items-center gap-3 text-sm">
                            <span class="material-symbols-outlined">notifications</span>
                            <span class="material-symbols-outlined">account_circle</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ===== FOOTER TAB ===== --}}
        <div x-show="tab==='footer'" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                {{-- Footer Logo & Info --}}
                <div class="bg-white border border-gray-200 rounded-xl p-5">
                    <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-lg">info</span>
                        اطلاعات فوتر
                    </h3>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">تصویر لوگو فوتر</label>
                            @if($settings['footer_logo'])
                                <img src="{{ url('storage/'.$settings['footer_logo']) }}" class="h-8 mb-2 rounded">
                            @endif
                            <input type="file" name="footer_logo_file" accept="image/*" class="text-sm text-gray-600 file:mr-2 file:py-1 file:px-3 file:rounded file:border-0 file:bg-blue-50 file:text-blue-700 file:text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">متن لوگو فوتر</label>
                            <input type="text" name="footer_logo_text" value="{{ $settings['footer_logo_text'] }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-primary">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">سایز لوگو فوتر (px)</label>
                            <input type="number" name="footer_logo_size" value="{{ $settings['footer_logo_size'] ?? 32 }}" min="16" max="80"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-primary">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">توضیحات</label>
                            <textarea name="footer_description" rows="3"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-primary resize-none">{{ $settings['footer_description'] }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">متن کپی‌رایت</label>
                            <input type="text" name="footer_copyright" value="{{ $settings['footer_copyright'] }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-primary">
                        </div>
                        <div class="flex items-center gap-3">
                            <label class="text-sm font-medium text-gray-700 w-32">نمایش فوتر</label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="footer_show" value="1" {{ $settings['footer_show'] ? 'checked' : '' }} class="accent-primary w-4 h-4">
                                <span class="text-sm text-gray-600">فعال</span>
                            </label>
                        </div>
                    </div>
                </div>

                {{-- Footer Colors --}}
                <div class="bg-white border border-gray-200 rounded-xl p-5">
                    <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-lg">palette</span>
                        رنگ فوتر
                    </h3>
                    <div class="space-y-3">
                        <div class="flex items-center gap-3">
                            <label class="text-sm font-medium text-gray-700 w-32">رنگ پس‌زمینه</label>
                            <input type="color" name="footer_bg" value="{{ $settings['footer_bg'] }}"
                                   class="w-10 h-9 rounded border border-gray-300 cursor-pointer">
                            <input type="text" value="{{ $settings['footer_bg'] }}" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm"
                                   oninput="document.querySelector('[name=footer_bg]').value=this.value">
                        </div>
                        <div class="flex items-center gap-3">
                            <label class="text-sm font-medium text-gray-700 w-32">رنگ متن</label>
                            <input type="color" name="footer_text_color" value="{{ $settings['footer_text_color'] }}"
                                   class="w-10 h-9 rounded border border-gray-300 cursor-pointer">
                            <input type="text" value="{{ $settings['footer_text_color'] }}" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm"
                                   oninput="document.querySelector('[name=footer_text_color]').value=this.value">
                        </div>
                    </div>

                    {{-- Social Links --}}
                    <h4 class="font-semibold text-gray-700 mt-5 mb-3">لینک‌های شبکه اجتماعی</h4>
                    <div id="social-links-container" class="space-y-2 mb-3">
                        @foreach($settings['footer_social'] as $i => $social)
                        <div class="social-row flex items-center gap-2 p-2 bg-gray-50 rounded-lg" data-index="{{ $i }}">
                            {{-- Hidden existing image path --}}
                            <input type="hidden" name="footer_social[image][]" value="{{ $social['image'] ?? '' }}">
                            {{-- Image preview + upload --}}
                            <label class="relative w-10 h-10 rounded-lg border-2 border-dashed border-gray-300 flex items-center justify-center cursor-pointer overflow-hidden bg-white hover:border-primary transition-colors flex-shrink-0" title="آپلود آیکون (PNG/SVG)">
                                @if(!empty($social['image']))
                                    <img src="{{ url('storage/'.$social['image']) }}" class="w-full h-full object-contain p-0.5 social-preview-img" alt="">
                                @else
                                    <span class="material-symbols-outlined text-gray-400 text-base social-preview-placeholder">add_photo_alternate</span>
                                    <img src="" class="w-full h-full object-contain p-0.5 social-preview-img hidden" alt="">
                                @endif
                                <input type="file" name="footer_social_image[{{ $i }}]" accept=".png,.svg,image/png,image/svg+xml" class="absolute inset-0 opacity-0 cursor-pointer social-img-input" onchange="previewSocialImg(this)">
                            </label>
                            {{-- Label --}}
                            <input type="text" name="footer_social[label][]" value="{{ $social['label'] ?? '' }}" class="w-24 px-2 py-1.5 border border-gray-300 rounded text-sm" placeholder="نام">
                            {{-- URL --}}
                            <input type="text" name="footer_social[url][]" value="{{ $social['url'] ?? '#' }}" class="flex-1 px-2 py-1.5 border border-gray-300 rounded text-sm" placeholder="https://...">
                            <button type="button" onclick="this.closest('.social-row').remove()"
                                    class="p-1.5 border border-red-200 rounded bg-red-50 text-red-500 flex-shrink-0">
                                <span class="material-symbols-outlined text-sm">delete</span>
                            </button>
                        </div>
                        @endforeach
                    </div>
                    <button type="button" onclick="addSocialLink()"
                            class="w-full py-2 border border-dashed border-primary rounded-lg text-primary text-sm flex items-center justify-center gap-2 hover:bg-blue-50">
                        <span class="material-symbols-outlined text-base">add</span> افزودن شبکه اجتماعی
                    </button>
                </div>
            </div>

            {{-- Footer Columns --}}
            <div class="bg-white border border-gray-200 rounded-xl p-5">
                <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary text-lg">view_column</span>
                    ستون‌های فوتر
                </h3>
                <div id="footer-cols-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-3">
                    @php
                        $defaultCols = $settings['footer_columns'] ?: [
                            ['title'=>'دسترسی سریع','links'=>[['label'=>'خانه','url'=>'/'],['label'=>'مزایده‌ها','url'=>'/listings']]],
                            ['title'=>'راهنمای مشتریان','links'=>[['label'=>'قوانین','url'=>'#'],['label'=>'پرسش‌های متداول','url'=>'#']]],
                        ];
                    @endphp
                    @foreach($defaultCols as $ci => $col)
                    <div class="footer-col-card border border-gray-200 rounded-lg p-3" data-col="{{ $ci }}">
                        <div class="flex items-center justify-between mb-2">
                            <input type="text" name="footer_columns[{{ $ci }}][title]" value="{{ $col['title'] }}"
                                   class="flex-1 px-2 py-1 border border-gray-300 rounded text-sm font-semibold" placeholder="عنوان ستون">
                            <button type="button" onclick="this.closest('.footer-col-card').remove()"
                                    class="mr-2 p-1 text-red-400 hover:text-red-600">
                                <span class="material-symbols-outlined text-sm">delete</span>
                            </button>
                        </div>
                        <div class="col-links space-y-1">
                            @foreach($col['links'] ?? [] as $li => $link)
                            <div class="col-link-row flex gap-1" data-link="{{ $li }}">
                                <input type="text" name="footer_columns[{{ $ci }}][links][{{ $li }}][label]" value="{{ $link['label'] }}"
                                       class="flex-1 px-2 py-1 border border-gray-200 rounded text-xs" placeholder="عنوان">
                                <input type="text" name="footer_columns[{{ $ci }}][links][{{ $li }}][url]" value="{{ $link['url'] }}"
                                       class="flex-1 px-2 py-1 border border-gray-200 rounded text-xs" placeholder="/url">
                                <button type="button" onclick="this.closest('.col-link-row').remove()"
                                        class="text-red-400 hover:text-red-600 px-1">
                                    <span class="material-symbols-outlined text-xs">close</span>
                                </button>
                            </div>
                            @endforeach
                        </div>
                        <button type="button" onclick="addColLink(this, {{ $ci }})"
                                class="mt-2 w-full py-1 border border-dashed border-gray-300 rounded text-xs text-gray-500 hover:border-primary hover:text-primary">
                            + افزودن لینک
                        </button>
                    </div>
                    @endforeach
                </div>
                <button type="button" onclick="addFooterCol()"
                        class="py-2 px-4 border border-dashed border-primary rounded-lg text-primary text-sm flex items-center gap-2 hover:bg-blue-50">
                    <span class="material-symbols-outlined text-base">add</span> افزودن ستون
                </button>
            </div>

            {{-- Footer Bottom Links --}}
            <div class="bg-white border border-gray-200 rounded-xl p-5">
                <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary text-lg">link</span>
                    لینک‌های پایین فوتر
                </h3>
                <div id="bottom-links-container" class="space-y-2 mb-3">
                    @php
                        $bottomLinksRaw = $settings['footer_bottom_links'] ?? '[]';
                        $bottomLinks = is_array($bottomLinksRaw) ? $bottomLinksRaw : (json_decode($bottomLinksRaw, true) ?? []);
                        if (empty($bottomLinks)) {
                            $bottomLinks = [
                                ['label' => $settings['footer_privacy_text'] ?? 'حریم خصوصی', 'url' => $settings['footer_privacy_url'] ?? '#'],
                                ['label' => $settings['footer_terms_text'] ?? 'شرایط استفاده', 'url' => $settings['footer_terms_url'] ?? '#'],
                            ];
                        }
                    @endphp
                    @foreach($bottomLinks as $i => $bl)
                    <div class="bottom-link-row grid gap-2 p-2 bg-gray-50 rounded-lg" style="grid-template-columns:1fr 1fr auto;" data-index="{{ $i }}">
                        <input type="text" name="footer_bottom_links[label][]" value="{{ $bl['label'] }}" class="px-2 py-1.5 border border-gray-300 rounded text-sm" placeholder="متن لینک">
                        <input type="text" name="footer_bottom_links[url][]" value="{{ $bl['url'] }}" class="px-2 py-1.5 border border-gray-300 rounded text-sm" placeholder="/url">
                        <button type="button" onclick="this.closest('.bottom-link-row').remove()"
                                class="p-1.5 border border-red-200 rounded bg-red-50 text-red-500">
                            <span class="material-symbols-outlined text-sm">delete</span>
                        </button>
                    </div>
                    @endforeach
                </div>
                <button type="button" onclick="addBottomLink()"
                        class="w-full py-2 border border-dashed border-primary rounded-lg text-primary text-sm flex items-center justify-center gap-2 hover:bg-blue-50">
                    <span class="material-symbols-outlined text-base">add</span> افزودن لینک
                </button>
                <p class="text-xs text-gray-400 mt-2">این لینک‌ها در پایین فوتر نمایش داده می‌شوند.</p>
            </div>

            {{-- Trust Badge --}}
            <div class="bg-white border border-gray-200 rounded-xl p-5">
                <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary text-lg">verified</span>
                    نماد اعتماد
                </h3>
                <p class="text-xs text-gray-500 mb-3">می‌توانید کد HTML نماد اعتماد را وارد کنید یا یک تصویر آپلود کنید. تصویر به صورت خودکار responsive می‌شود.</p>
                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">کد HTML نماد (اختیاری)</label>
                        <textarea name="footer_trust_html" rows="4"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-primary font-mono resize-none"
                                  placeholder="<a href='...'><img src='...' /></a>">{{ $settings['footer_trust_html'] ?? '' }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">یا آپلود تصویر نماد</label>
                        @if(!empty($settings['footer_trust_image']))
                            <img src="{{ url('storage/'.$settings['footer_trust_image']) }}" class="h-16 mb-2 rounded border border-gray-200">
                        @endif
                        <input type="file" name="footer_trust_image_file" accept="image/*"
                               class="text-sm text-gray-600 file:mr-2 file:py-1 file:px-3 file:rounded file:border-0 file:bg-blue-50 file:text-blue-700 file:text-sm">
                        @if(!empty($settings['footer_trust_image']))
                            <input type="hidden" name="footer_trust_image" value="{{ $settings['footer_trust_image'] }}">
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- ===== DASHBOARD TAB ===== --}}
        <div x-show="tab==='dashboard'" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                {{-- Dashboard Logo --}}
                <div class="bg-white border border-gray-200 rounded-xl p-5">
                    <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-lg">image</span>
                        لوگوی داشبورد
                    </h3>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">تصویر لوگو</label>
                            @if($settings['dashboard_logo'])
                                <img src="{{ url('storage/'.$settings['dashboard_logo']) }}" class="h-10 mb-2 rounded">
                            @endif
                            <input type="file" name="dashboard_logo_file" accept="image/*" class="text-sm text-gray-600 file:mr-2 file:py-1 file:px-3 file:rounded file:border-0 file:bg-blue-50 file:text-blue-700 file:text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">متن لوگو</label>
                            <input type="text" name="dashboard_logo_text" value="{{ $settings['dashboard_logo_text'] }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-primary">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">آیکون لوگو</label>
                            <div class="flex gap-2">
                                <input type="text" name="dashboard_logo_icon" value="{{ $settings['dashboard_logo_icon'] }}"
                                       class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-primary" placeholder="storefront">
                                <button type="button" onclick="openIconPicker(v=>document.querySelector('[name=dashboard_logo_icon]').value=v)"
                                        class="px-3 py-2 border border-gray-300 rounded-lg text-sm text-primary hover:bg-blue-50">
                                    <span class="material-symbols-outlined text-base">grid_view</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Dashboard Colors --}}
                <div class="bg-white border border-gray-200 rounded-xl p-5">
                    <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-lg">palette</span>
                        رنگ‌های داشبورد
                    </h3>
                    <div class="space-y-3">
                        <div class="flex items-center gap-3">
                            <label class="text-sm font-medium text-gray-700 w-36">رنگ پس‌زمینه sidebar</label>
                            <input type="color" name="dashboard_sidebar_bg" value="{{ $settings['dashboard_sidebar_bg'] }}"
                                   class="w-10 h-9 rounded border border-gray-300 cursor-pointer">
                            <input type="text" value="{{ $settings['dashboard_sidebar_bg'] }}" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm"
                                   oninput="document.querySelector('[name=dashboard_sidebar_bg]').value=this.value">
                        </div>
                        <div class="flex items-center gap-3">
                            <label class="text-sm font-medium text-gray-700 w-36">رنگ اصلی (primary)</label>
                            <input type="color" name="dashboard_primary" value="{{ $settings['dashboard_primary'] }}"
                                   class="w-10 h-9 rounded border border-gray-300 cursor-pointer">
                            <input type="text" value="{{ $settings['dashboard_primary'] }}" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm"
                                   oninput="document.querySelector('[name=dashboard_primary]').value=this.value">
                        </div>
                    </div>

                    {{-- Preview --}}
                    <div class="mt-5 border border-gray-200 rounded-xl overflow-hidden">
                        <div class="flex" style="height:120px;">
                            <div class="w-40 flex flex-col p-3 gap-1" id="preview-sidebar"
                                 style="background:{{ $settings['dashboard_sidebar_bg'] }}; border-left:1px solid #e5e7eb;">
                                <div class="flex items-center gap-2 mb-2">
                                    <div class="w-6 h-6 rounded-lg flex items-center justify-center" style="background:{{ $settings['dashboard_primary'] }}20;">
                                        <span class="material-symbols-outlined text-sm" style="color:{{ $settings['dashboard_primary'] }};">{{ $settings['dashboard_logo_icon'] }}</span>
                                    </div>
                                    <span class="text-xs font-bold text-gray-800">{{ $settings['dashboard_logo_text'] }}</span>
                                </div>
                                @foreach(['داشبورد','مزایده‌ها','کیف پول'] as $item)
                                <div class="flex items-center gap-1.5 px-2 py-1 rounded-lg text-xs text-gray-600">
                                    <span class="material-symbols-outlined text-xs">chevron_left</span>
                                    {{ $item }}
                                </div>
                                @endforeach
                            </div>
                            <div class="flex-1 bg-gray-50 flex items-center justify-center text-xs text-gray-400">
                                محتوای صفحه
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Save Button --}}
        <div class="flex justify-end mt-6 pt-6 border-t border-gray-200" style="padding-bottom: max(env(safe-area-inset-bottom, 0px), 80px);">
            <button type="submit"
                    class="flex items-center gap-2 bg-primary text-white px-6 py-3 rounded-xl font-semibold hover:bg-blue-600 transition-colors shadow-sm">
                <span class="material-symbols-outlined text-base">save</span>
                ذخیره تنظیمات
            </button>
        </div>
    </form>
</div>

{{-- Icon Picker Modal --}}
<div id="theme-icon-modal" style="position:fixed;inset:0;z-index:10000;display:none;align-items:center;justify-content:center;padding:16px;" dir="rtl">
    <div style="position:absolute;inset:0;background:rgba(0,0,0,.6);" onclick="closeThemeIconPicker()"></div>
    <div style="position:relative;width:100%;max-width:800px;max-height:90vh;display:flex;flex-direction:column;background:white;border-radius:16px;box-shadow:0 25px 50px rgba(0,0,0,.25);overflow:hidden;">
        <div style="display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid #f1f5f9;flex-shrink:0;">
            <h3 style="font-size:15px;font-weight:700;color:#111827;margin:0;">انتخاب آیکون</h3>
            <button onclick="closeThemeIconPicker()" style="background:none;border:none;cursor:pointer;color:#9ca3af;">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div style="padding:12px 20px;border-bottom:1px solid #f1f5f9;flex-shrink:0;">
            <input id="theme-icon-search" type="text" placeholder="جستجوی آیکون..." oninput="filterThemeIcons(this.value)"
                   style="width:100%;padding:8px 12px;border:1px solid #e5e7eb;border-radius:8px;font-size:13px;outline:none;box-sizing:border-box;">
            <div id="theme-icon-toast" style="display:none;margin-top:8px;padding:6px 12px;background:#dcfce7;border:1px solid #86efac;color:#166534;border-radius:6px;font-size:12px;"></div>
        </div>
        <div id="theme-icon-grid" style="overflow-y:auto;padding:16px 20px;flex:1;display:grid;grid-template-columns:repeat(auto-fill,minmax(90px,1fr));gap:8px;"></div>
        <div style="padding:10px 20px;border-top:1px solid #f1f5f9;flex-shrink:0;display:flex;justify-content:space-between;align-items:center;">
            <span id="theme-icon-count" style="font-size:12px;color:#6b7280;"></span>
            <span style="font-size:11px;color:#9ca3af;">روی آیکون کلیک کنید تا انتخاب شود</span>
        </div>
    </div>
</div>

@push('scripts')
<script>
// ===== Icon Picker =====
const THEME_ICONS = [
    'home','search','settings','favorite','star','delete','edit','add','remove','close','check',
    'menu','more_vert','refresh','share','download','upload','save','copy',
    'visibility','lock','person','people','group','account_circle','face','badge',
    'email','phone','message','chat','notifications','alarm','schedule','calendar_today','event',
    'location_on','map','navigation','place','explore','public','language',
    'shopping_cart','store','storefront','inventory','local_shipping','delivery_dining',
    'payment','credit_card','wallet','account_balance','attach_money','money','receipt',
    'gavel','auction','sell','local_offer','discount','percent',
    'image','photo','camera','videocam','mic','volume_up','music_note','tv','monitor',
    'computer','laptop','phone_android','tablet','watch','keyboard',
    'wifi','bluetooth','battery_full','power',
    'folder','file_copy','description','article','book','note',
    'dashboard','widgets','grid_view','list','bar_chart','pie_chart',
    'trending_up','analytics','insights','assessment',
    'check_circle','cancel','error','warning','info','help','flag','bookmark',
    'thumb_up','grade','star_border','emoji_events',
    'verified','verified_user','security','shield','admin_panel_settings',
    'build','construction','engineering','handyman',
    'restaurant','local_cafe','fastfood',
    'flight','hotel','car_rental','directions_car','train',
    'school','science','calculate','code','terminal',
    'palette','brush','design_services',
    'sunny','cloud','water_drop',
    'pets','nature','park','eco','recycling',
    'sports_soccer','sports_basketball','sports_esports',
    'celebration','cake','card_giftcard','volunteer_activism','handshake',
    'open_in_new','link','qr_code','fingerprint',
    'tune','filter_list','sort','sync',
    'zoom_in','zoom_out','fullscreen','crop','rotate_right',
    'format_bold','format_italic','title','text_fields',
    'attach_file','cloud_upload','cloud_download','backup',
    'history','undo','redo','play_arrow','pause','stop',
    'brightness_high','dark_mode',
    'add_circle','remove_circle',
    'expand_more','expand_less','chevron_right','chevron_left',
    'arrow_upward','arrow_downward','arrow_back','arrow_forward',
    'drag_indicator','touch_app',
    'support_agent','headset_mic','forum','comment',
    'send','reply','inbox','drafts',
    'category','layers',
    'tag','new_releases','update',
    'done','done_all','task_alt',
    'block','do_not_disturb',
    'pending','hourglass_empty','timer',
    'bolt','flash_on','power_settings_new',
    'key','vpn_key','password',
    'storefront','business','corporate_fare','domain','apartment','house',
    'local_atm','point_of_sale','money_off',
    'workspace_premium','diamond','auto_awesome','stars',
    'rocket_launch','travel_explore','globe_asia',
    'format_quote','chat_bubble','sms',
];

let themeIconCallback = null;

function openIconPicker(callback) {
    themeIconCallback = callback;
    const modal = document.getElementById('theme-icon-modal');
    if (!modal) return;
    modal.style.display = 'flex';
    document.getElementById('theme-icon-search').value = '';
    renderThemeIcons(THEME_ICONS);
    setTimeout(() => document.getElementById('theme-icon-search').focus(), 100);
}

function closeThemeIconPicker() {
    document.getElementById('theme-icon-modal').style.display = 'none';
    themeIconCallback = null;
}

function renderThemeIcons(icons) {
    const grid = document.getElementById('theme-icon-grid');
    document.getElementById('theme-icon-count').textContent = icons.length + ' آیکون';
    grid.innerHTML = icons.map(icon => `
        <div onclick="selectThemeIcon('${icon}')" title="${icon}"
             style="display:flex;flex-direction:column;align-items:center;gap:4px;padding:10px 6px;border-radius:8px;border:1px solid #f3f4f6;cursor:pointer;transition:all .15s;background:white;"
             onmouseover="this.style.borderColor='#3b82f6';this.style.background='#eff6ff'"
             onmouseout="this.style.borderColor='#f3f4f6';this.style.background='white'">
            <span class="material-symbols-outlined" style="font-size:24px;color:#374151;">${icon}</span>
            <span style="font-size:9px;color:#6b7280;text-align:center;word-break:break-all;line-height:1.2;">${icon}</span>
        </div>`).join('');
}

function filterThemeIcons(query) {
    const q = query.toLowerCase().trim();
    renderThemeIcons(q ? THEME_ICONS.filter(i => i.includes(q)) : THEME_ICONS);
}

function selectThemeIcon(icon) {
    if (themeIconCallback) {
        themeIconCallback(icon);
        closeThemeIconPicker();
    }
    const toast = document.getElementById('theme-icon-toast');
    if (toast) {
        toast.textContent = '✓ کپی شد: ' + icon;
        toast.style.display = 'block';
        setTimeout(() => toast.style.display = 'none', 2000);
    }
}

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeThemeIconPicker();
});

// Nav links
function toggleChildren(btn) {
    const container = btn.closest('.nav-link-row').querySelector('.children-container');
    container.classList.toggle('hidden');
    btn.querySelector('.material-symbols-outlined').textContent =
        container.classList.contains('hidden') ? 'expand_more' : 'expand_less';
}

function toggleGrandchildren(btn) {
    const container = btn.closest('.child-row').querySelector('.grandchildren-container');
    container.classList.toggle('hidden');
    btn.querySelector('.material-symbols-outlined').textContent =
        container.classList.contains('hidden') ? 'expand_more' : 'expand_less';
}

function addNavLink() {
    const c = document.getElementById('nav-links-container');
    const i = c.querySelectorAll('.nav-link-row').length;
    const div = document.createElement('div');
    div.className = 'nav-link-row border border-gray-200 rounded-xl overflow-hidden';
    div.setAttribute('data-index', i);
    div.innerHTML = `
        <div class="grid gap-2 p-3 bg-gray-50 items-end" style="grid-template-columns:1fr 1fr 110px auto auto;">
            <div><label class="text-xs text-gray-500 block mb-1">عنوان</label>
                <input type="text" name="header_nav_links[label][]" class="w-full px-2 py-1.5 border border-gray-300 rounded text-sm"></div>
            <div><label class="text-xs text-gray-500 block mb-1">لینک</label>
                <input type="text" name="header_nav_links[url][]" class="w-full px-2 py-1.5 border border-gray-300 rounded text-sm" placeholder="/listings"></div>
            <div><label class="text-xs text-gray-500 block mb-1">آیکون</label>
                <input type="text" name="header_nav_links[icon][]" class="w-full px-2 py-1.5 border border-gray-300 rounded text-sm" placeholder="home"></div>
            <div class="flex items-end gap-1">
                <button type="button" onclick="toggleChildren(this)"
                        class="p-1.5 border border-blue-200 rounded bg-blue-50 text-blue-600 hover:bg-blue-100" title="زیرمنو">
                    <span class="material-symbols-outlined text-sm">expand_more</span>
                </button>
                <button type="button" onclick="this.closest('.nav-link-row').remove()"
                        class="p-1.5 border border-red-200 rounded bg-red-50 text-red-500">
                    <span class="material-symbols-outlined text-sm">delete</span>
                </button>
            </div>
        </div>
        <div class="children-container hidden border-t border-gray-200 bg-white p-3 space-y-2">
            <p class="text-xs font-semibold text-gray-500 mb-2">زیرمنو سطح ۱</p>
            <div class="child-rows space-y-2"></div>
            <button type="button" onclick="addChild(this, ${i})"
                    class="mt-1 text-xs text-blue-600 flex items-center gap-1 hover:underline">
                <span class="material-symbols-outlined text-xs">add</span> افزودن زیرمنو
            </button>
        </div>`;
    c.appendChild(div);
}

function addChild(btn, parentIdx) {
    const childRows = btn.closest('.children-container').querySelector('.child-rows');
    const j = childRows.querySelectorAll('.child-row').length;
    const div = document.createElement('div');
    div.className = 'child-row border border-gray-100 rounded-lg overflow-hidden';
    div.innerHTML = `
        <div class="grid gap-2 p-2 bg-blue-50 items-end" style="grid-template-columns:1fr 1fr 100px auto auto;">
            <div><label class="text-xs text-gray-400 block mb-1">عنوان</label>
                <input type="text" name="header_nav_links[child_label][${parentIdx}][]" class="w-full px-2 py-1.5 border border-gray-300 rounded text-sm"></div>
            <div><label class="text-xs text-gray-400 block mb-1">لینک</label>
                <input type="text" name="header_nav_links[child_url][${parentIdx}][]" class="w-full px-2 py-1.5 border border-gray-300 rounded text-sm"></div>
            <div><label class="text-xs text-gray-400 block mb-1">آیکون</label>
                <input type="text" name="header_nav_links[child_icon][${parentIdx}][]" class="w-full px-2 py-1.5 border border-gray-300 rounded text-sm"></div>
            <div class="flex items-end gap-1">
                <button type="button" onclick="toggleGrandchildren(this)"
                        class="p-1.5 border border-purple-200 rounded bg-purple-50 text-purple-600 hover:bg-purple-100">
                    <span class="material-symbols-outlined text-sm">expand_more</span>
                </button>
                <button type="button" onclick="this.closest('.child-row').remove()"
                        class="p-1.5 border border-red-200 rounded bg-red-50 text-red-500">
                    <span class="material-symbols-outlined text-sm">delete</span>
                </button>
            </div>
        </div>
        <div class="grandchildren-container hidden border-t border-gray-100 bg-purple-50 p-2 space-y-1">
            <p class="text-xs font-semibold text-gray-400 mb-1">زیرمنو سطح ۲</p>
            <div class="grand-rows space-y-1"></div>
            <button type="button" onclick="addGrandchild(this, ${parentIdx}, ${j})"
                    class="mt-1 text-xs text-purple-600 flex items-center gap-1 hover:underline">
                <span class="material-symbols-outlined text-xs">add</span> افزودن سطح ۲
            </button>
        </div>`;
    childRows.appendChild(div);
}

function addGrandchild(btn, parentIdx, childIdx) {
    const grandRows = btn.closest('.grandchildren-container').querySelector('.grand-rows');
    const div = document.createElement('div');
    div.className = 'grand-row grid gap-2 items-center';
    div.style.gridTemplateColumns = '1fr 1fr 90px auto';
    div.innerHTML = `
        <input type="text" name="header_nav_links[grand_label][${parentIdx}][${childIdx}][]" class="px-2 py-1 border border-gray-300 rounded text-xs" placeholder="عنوان">
        <input type="text" name="header_nav_links[grand_url][${parentIdx}][${childIdx}][]" class="px-2 py-1 border border-gray-300 rounded text-xs" placeholder="/url">
        <input type="text" name="header_nav_links[grand_icon][${parentIdx}][${childIdx}][]" class="px-2 py-1 border border-gray-300 rounded text-xs" placeholder="آیکون">
        <button type="button" onclick="this.closest('.grand-row').remove()" class="p-1 border border-red-200 rounded bg-red-50 text-red-500">
            <span class="material-symbols-outlined text-xs">delete</span>
        </button>`;
    grandRows.appendChild(div);
}

// Bottom links
function addBottomLink() {
    const c = document.getElementById('bottom-links-container');
    const div = document.createElement('div');
    div.className = 'bottom-link-row grid gap-2 p-2 bg-gray-50 rounded-lg';
    div.style.gridTemplateColumns = '1fr 1fr auto';
    div.innerHTML = `
        <input type="text" name="footer_bottom_links[label][]" class="px-2 py-1.5 border border-gray-300 rounded text-sm" placeholder="متن لینک">
        <input type="text" name="footer_bottom_links[url][]" class="px-2 py-1.5 border border-gray-300 rounded text-sm" placeholder="/url">
        <button type="button" onclick="this.closest('.bottom-link-row').remove()"
                class="p-1.5 border border-red-200 rounded bg-red-50 text-red-500">
            <span class="material-symbols-outlined text-sm">delete</span>
        </button>`;
    c.appendChild(div);
}

// Social links
let socialCount = document.querySelectorAll('.social-row').length;
function addSocialLink() {
    const c = document.getElementById('social-links-container');
    const i = socialCount++;
    const div = document.createElement('div');
    div.className = 'social-row flex items-center gap-2 p-2 bg-gray-50 rounded-lg';
    div.innerHTML = `
        <input type="hidden" name="footer_social[image][]" value="">
        <label class="relative w-10 h-10 rounded-lg border-2 border-dashed border-gray-300 flex items-center justify-center cursor-pointer overflow-hidden bg-white hover:border-primary transition-colors flex-shrink-0" title="آپلود آیکون (PNG/SVG)">
            <span class="material-symbols-outlined text-gray-400 text-base social-preview-placeholder">add_photo_alternate</span>
            <img src="" class="w-full h-full object-contain p-0.5 social-preview-img hidden" alt="">
            <input type="file" name="footer_social_image[${i}]" accept=".png,.svg,image/png,image/svg+xml" class="absolute inset-0 opacity-0 cursor-pointer social-img-input" onchange="previewSocialImg(this)">
        </label>
        <input type="text" name="footer_social[label][]" class="w-24 px-2 py-1.5 border border-gray-300 rounded text-sm" placeholder="نام">
        <input type="text" name="footer_social[url][]" class="flex-1 px-2 py-1.5 border border-gray-300 rounded text-sm" placeholder="https://...">
        <button type="button" onclick="this.closest('.social-row').remove()"
                class="p-1.5 border border-red-200 rounded bg-red-50 text-red-500 flex-shrink-0">
            <span class="material-symbols-outlined text-sm">delete</span>
        </button>`;
    c.appendChild(div);
}

function previewSocialImg(input) {
    const label = input.closest('label');
    const img = label.querySelector('.social-preview-img');
    const placeholder = label.querySelector('.social-preview-placeholder');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            img.src = e.target.result;
            img.classList.remove('hidden');
            if (placeholder) placeholder.classList.add('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Footer columns
let footerColCount = document.querySelectorAll('.footer-col-card').length;
function addFooterCol() {
    const c = document.getElementById('footer-cols-container');
    const ci = footerColCount++;
    const div = document.createElement('div');
    div.className = 'footer-col-card border border-gray-200 rounded-lg p-3';
    div.setAttribute('data-col', ci);
    div.innerHTML = `
        <div class="flex items-center justify-between mb-2">
            <input type="text" name="footer_columns[${ci}][title]" class="flex-1 px-2 py-1 border border-gray-300 rounded text-sm font-semibold" placeholder="عنوان ستون">
            <button type="button" onclick="this.closest('.footer-col-card').remove()" class="mr-2 p-1 text-red-400 hover:text-red-600">
                <span class="material-symbols-outlined text-sm">delete</span>
            </button>
        </div>
        <div class="col-links space-y-1"></div>
        <button type="button" onclick="addColLink(this, ${ci})"
                class="mt-2 w-full py-1 border border-dashed border-gray-300 rounded text-xs text-gray-500 hover:border-primary hover:text-primary">
            + افزودن لینک
        </button>`;
    c.appendChild(div);
}

function addColLink(btn, ci) {
    const container = btn.previousElementSibling;
    const li = container.querySelectorAll('.col-link-row').length;
    const div = document.createElement('div');
    div.className = 'col-link-row flex gap-1';
    div.innerHTML = `
        <input type="text" name="footer_columns[${ci}][links][${li}][label]" class="flex-1 px-2 py-1 border border-gray-200 rounded text-xs" placeholder="عنوان">
        <input type="text" name="footer_columns[${ci}][links][${li}][url]" class="flex-1 px-2 py-1 border border-gray-200 rounded text-xs" placeholder="/url">
        <button type="button" onclick="this.closest('.col-link-row').remove()" class="text-red-400 px-1">
            <span class="material-symbols-outlined text-xs">close</span>
        </button>`;
    container.appendChild(div);
}

// Live preview
document.querySelector('[name=header_bg]')?.addEventListener('input', e => {
    const bar = document.getElementById('preview-header-bar');
    if (bar) bar.style.background = e.target.value;
});
document.querySelector('[name=header_text_color]')?.addEventListener('input', e => {
    const bar = document.getElementById('preview-header-bar');
    if (bar) bar.style.color = e.target.value;
});
document.querySelector('[name=header_logo_text]')?.addEventListener('input', e => {
    const el = document.getElementById('preview-logo-text');
    if (el) el.textContent = e.target.value;
});
document.querySelector('[name=header_logo_icon]')?.addEventListener('input', e => {
    const el = document.getElementById('preview-logo-icon');
    if (el) el.textContent = e.target.value;
    const prev = document.getElementById('header-icon-preview');
    if (prev) prev.textContent = e.target.value;
});
</script>
@endpush
@endsection
