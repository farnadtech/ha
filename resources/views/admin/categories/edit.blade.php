@extends('layouts.admin')

@section('content')
<div class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
    <!-- Header -->
    <div class="mb-6">
        <h2 class="text-2xl font-black text-gray-900">ویرایش دسته‌بندی: {{ $category->name }}</h2>
        <p class="text-sm text-gray-500 mt-1">ویرایش اطلاعات دسته‌بندی</p>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
        <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- نام دسته‌بندی -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">نام دسته‌بندی *</label>
                    <input type="text" 
                           name="name" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary @error('name') border-red-500 @enderror" 
                           value="{{ old('name', $category->name) }}" 
                           required>
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- نامک (Slug) -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">نامک (Slug)</label>
                    <input type="text" 
                           name="slug" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary @error('slug') border-red-500 @enderror" 
                           value="{{ old('slug', $category->slug) }}">
                    @error('slug')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                <!-- دسته والد -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">دسته والد</label>
                    <select name="parent_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary @error('parent_id') border-red-500 @enderror">
                        <option value="">دسته اصلی</option>
                        @foreach($parentCategories as $parent)
                            @if($parent->id != $category->id)
                            <optgroup label="{{ $parent->name }}">
                                <option value="{{ $parent->id }}" {{ old('parent_id', $category->parent_id) == $parent->id ? 'selected' : '' }}>
                                    {{ $parent->name }} (سطح ۱)
                                </option>
                                @if($parent->children && count($parent->children) > 0)
                                    @foreach($parent->children as $child)
                                        @if($child->id != $category->id)
                                        <option value="{{ $child->id }}" {{ old('parent_id', $category->parent_id) == $child->id ? 'selected' : '' }}>
                                            &nbsp;&nbsp;└─ {{ $child->name }} (سطح ۲)
                                        </option>
                                        @endif
                                    @endforeach
                                @endif
                            </optgroup>
                            @endif
                        @endforeach
                    </select>
                    @error('parent_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- آیکون -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">آیکون (Material Icons)</label>
                    <div class="flex gap-2 items-center mb-2">
                        <input type="text" 
                               name="icon" 
                               id="iconInput"
                               class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary @error('icon') border-red-500 @enderror" 
                               value="{{ old('icon', $category->icon) }}"
                               oninput="updateIconPreview(this.value)">
                        <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center border border-gray-200">
                            <span class="material-symbols-outlined text-gray-600" id="iconPreviewCat">{{ old('icon', $category->icon) ?: 'category' }}</span>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-1.5 p-3 bg-gray-50 rounded-lg border border-gray-200 max-h-32 overflow-y-auto">
                        @foreach(['category','devices','directions_car','home','checkroom','menu_book','sports_soccer','gavel','sell','storefront','shopping_bag','favorite','star','local_offer','inventory_2','diamond','watch','camera_alt','headphones','laptop','phone_android','tv','kitchen','chair','bed','local_florist','pets','toys','sports','fitness_center','restaurant','coffee','cake','local_pizza','wine_bar','spa','brush','palette','music_note','movie','book','school','work','business','account_balance','local_hospital','local_pharmacy','directions_bike','flight','hotel','beach_access','park','forest','agriculture','construction','engineering','science','biotech','recycling'] as $ico)
                        <button type="button" onclick="selectIcon('{{ $ico }}')" title="{{ $ico }}"
                                class="w-8 h-8 flex items-center justify-center rounded hover:bg-primary/10 hover:text-primary transition-colors text-gray-600 icon-btn {{ old('icon', $category->icon) === $ico ? 'bg-primary/20 text-primary' : '' }}">
                            <span class="material-symbols-outlined text-[18px]">{{ $ico }}</span>
                        </button>
                        @endforeach
                    </div>
                    @error('icon')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- تصویر دسته‌بندی -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">تصویر دسته‌بندی</label>
                    <div class="space-y-3">
                        @if($category->image)
                            <div class="relative inline-block">
                                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="w-24 h-24 object-cover rounded-lg border border-gray-200">
                                <div class="absolute -top-2 -right-2 bg-green-500 text-white text-xs px-2 py-1 rounded-full">تصویر فعلی</div>
                            </div>
                        @endif
                        <div class="flex items-center gap-3">
                            <input type="file" 
                                   name="image" 
                                   id="categoryImage"
                                   accept="image/jpeg,image/jpg,image/png,image/gif,image/webp"
                                   class="hidden"
                                   onchange="previewCategoryImage(this)">
                            <label for="categoryImage" 
                                   class="cursor-pointer px-4 py-2 bg-gray-100 hover:bg-gray-200 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 transition-colors flex items-center gap-2">
                                <span class="material-symbols-outlined text-lg">upload</span>
                                {{ $category->image ? 'تغییر تصویر' : 'انتخاب تصویر' }}
                            </label>
                            <span class="text-xs text-gray-500">حداکثر 2MB - فرمت‌های: JPG, PNG, GIF, WebP</span>
                        </div>
                        <div id="imagePreviewContainer" class="hidden">
                            <div class="relative inline-block">
                                <img id="imagePreview" src="" alt="پیش‌نمایش تصویر" class="w-24 h-24 object-cover rounded-lg border border-gray-200">
                                <button type="button" onclick="removeCategoryImage()" 
                                        class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 text-white rounded-full flex items-center justify-center text-xs hover:bg-red-600 transition-colors">
                                    <span class="material-symbols-outlined text-sm">close</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    @error('image')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- توضیحات -->
            <div class="mt-6">
                <label class="block text-sm font-bold text-gray-700 mb-2">توضیحات</label>
                <textarea name="description" 
                          rows="3"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary @error('description') border-red-500 @enderror">{{ old('description', $category->description) }}</textarea>
                @error('description')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- فعال/غیرفعال -->
            <div class="mt-6">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" 
                           name="is_active" 
                           class="w-4 h-4 text-primary border-gray-300 rounded focus:ring-primary" 
                           value="1" 
                           {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
                    <span class="text-sm font-medium text-gray-700">فعال</span>
                </label>
            </div>

            <!-- دکمه‌ها -->
            <div class="flex items-center gap-3 mt-8 pt-6 border-t border-gray-200">
                <button type="submit" class="px-6 py-2.5 bg-primary text-white rounded-lg hover:bg-primary/90 transition-colors font-medium">
                    ذخیره تغییرات
                </button>
                <a href="{{ route('admin.categories.index') }}" class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors font-medium">
                    انصراف
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function selectIcon(icon) {
    document.getElementById('iconInput').value = icon;
    document.getElementById('iconPreviewCat').textContent = icon;
    document.querySelectorAll('.icon-btn').forEach(b => b.classList.remove('bg-primary/20','text-primary'));
    event.currentTarget.classList.add('bg-primary/20','text-primary');
}
function updateIconPreview(val) {
    document.getElementById('iconPreviewCat').textContent = val || 'category';
}
function previewCategoryImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('imagePreview').src = e.target.result;
            document.getElementById('imagePreviewContainer').classList.remove('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
function removeCategoryImage() {
    document.getElementById('categoryImage').value = '';
    document.getElementById('imagePreview').src = '';
    document.getElementById('imagePreviewContainer').classList.add('hidden');
}
</script>
@endpush
