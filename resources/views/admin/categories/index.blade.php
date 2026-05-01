@extends('layouts.admin')

@section('content')
<div class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-black text-gray-900">مدیریت دسته‌بندی‌ها</h2>
            <p class="text-sm text-gray-500 mt-1">برای تغییر ترتیب، دسته‌ها را بکشید - برای مشاهده زیردسته‌ها کلیک کنید<br>
            <span class="text-xs text-blue-600">💡 می‌توانید ترتیب دسته‌های سطح 1، 2 و 3 را تغییر دهید</span></p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.categories.create') }}" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary/90 flex items-center gap-2 text-sm font-medium transition-colors">
                <span class="material-symbols-outlined text-[18px]">add</span>
                افزودن دسته‌بندی
            </a>
            <a href="{{ route('admin.category-commissions.index') }}" class="px-4 py-2 bg-orange-100 text-orange-700 rounded-lg hover:bg-orange-200 flex items-center gap-2 text-sm font-medium transition-colors">
                <span class="material-symbols-outlined text-[18px]">percent</span>
                کمیسیون دسته‌بندی‌ها
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-4">
            {{ session('error') }}
        </div>
    @endif

    <!-- Categories List -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div id="sortable-categories" class="divide-y divide-gray-200">
            @forelse($categories as $category)
            <div class="category-group" data-id="{{ $category->id }}">
                <!-- Parent Category -->
                <div class="flex items-center gap-2 p-3 sm:p-4 hover:bg-gray-50 transition-colors">
                    <span class="material-symbols-outlined text-gray-400 cursor-grab active:cursor-grabbing drag-handle shrink-0">
                        drag_indicator
                    </span>
                    
                    @if($category->children->count() > 0)
                    <button onclick="toggleChildren({{ $category->id }})" class="p-1 hover:bg-gray-200 rounded transition-colors shrink-0">
                        <span class="material-symbols-outlined text-gray-600 expand-icon" id="icon-{{ $category->id }}">
                            chevron_left
                        </span>
                    </button>
                    @else
                    <span class="w-7 shrink-0"></span>
                    @endif
                    
                    @if($category->icon)
                        <span class="material-symbols-outlined text-gray-600 shrink-0">{{ $category->icon }}</span>
                    @endif
                    
                    <div class="flex-1 min-w-0">
                        <h3 class="font-bold text-gray-900 truncate">{{ $category->name }}</h3>
                        <p class="text-xs text-gray-500">
                            @persian($category->listings()->count()) حراجی
                            @if($category->children->count() > 0)
                                • @persian($category->children->count()) زیردسته
                            @endif
                        </p>
                    </div>
                    
                    @if($category->is_active)
                        <span class="hidden sm:inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 shrink-0">
                            فعال
                        </span>
                    @else
                        <span class="hidden sm:inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 shrink-0">
                            غیرفعال
                        </span>
                    @endif
                    
                    <div class="flex items-center gap-1 shrink-0">
                        <a href="{{ route('admin.categories.edit', $category) }}" class="p-1.5 sm:p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                            <span class="material-symbols-outlined text-[18px]">edit</span>
                        </a>
                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('آیا از حذف این دسته‌بندی مطمئن هستید؟')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-1.5 sm:p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                <span class="material-symbols-outlined text-[18px]">delete</span>
                            </button>
                        </form>
                    </div>
                </div>
                
                <!-- Children Categories -->
                @if($category->children->count() > 0)
                <div id="children-{{ $category->id }}" class="hidden bg-gray-50 border-t border-gray-200">
                    <div id="sortable-children-{{ $category->id }}" class="divide-y divide-gray-200">
                    @foreach($category->children as $child)
                    <div class="child-category" data-id="{{ $child->id }}" data-parent="{{ $category->id }}">
                        <div class="flex items-center gap-2 p-3 sm:p-4 sm:pr-16 pr-10 hover:bg-gray-100 transition-colors">
                            <span class="material-symbols-outlined text-gray-400 cursor-grab active:cursor-grabbing drag-handle-child shrink-0">
                                drag_indicator
                            </span>
                            
                            @if($child->children->count() > 0)
                            <button onclick="toggleGrandchildren({{ $child->id }})" class="p-1 hover:bg-gray-200 rounded transition-colors shrink-0">
                                <span class="material-symbols-outlined text-gray-600 text-sm expand-icon" id="icon-grand-{{ $child->id }}">
                                    chevron_left
                                </span>
                            </button>
                            @else
                            <span class="text-gray-400 shrink-0">└─</span>
                            @endif
                            
                            @if($child->icon)
                                <span class="material-symbols-outlined text-gray-500 text-[20px] shrink-0">{{ $child->icon }}</span>
                            @endif
                            
                            <div class="flex-1 min-w-0">
                                <h4 class="font-medium text-gray-800 truncate">{{ $child->name }}</h4>
                                <p class="text-xs text-gray-500">
                                    @persian($child->listings()->count()) حراجی
                                    @if($child->children->count() > 0)
                                        • @persian($child->children->count()) زیردسته
                                    @endif
                                </p>
                            </div>
                            
                            @if($child->is_active)
                                <span class="hidden sm:inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 shrink-0">
                                    فعال
                                </span>
                            @else
                                <span class="hidden sm:inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 shrink-0">
                                    غیرفعال
                                </span>
                            @endif
                            
                            <div class="flex items-center gap-1 shrink-0">
                                <a href="{{ route('admin.category-attributes.index', $child) }}" class="p-1.5 sm:p-2 text-purple-600 hover:bg-purple-50 rounded-lg transition-colors" title="مدیریت ویژگی‌ها">
                                    <span class="material-symbols-outlined text-[18px]">tune</span>
                                </a>
                                <a href="{{ route('admin.categories.edit', $child) }}" class="p-1.5 sm:p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                                    <span class="material-symbols-outlined text-[18px]">edit</span>
                                </a>
                                <form action="{{ route('admin.categories.destroy', $child) }}" method="POST" class="inline" onsubmit="return confirm('آیا از حذف این زیردسته مطمئن هستید؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 sm:p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                        <span class="material-symbols-outlined text-[18px]">delete</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                        
                        <!-- Grandchildren (Level 3) -->
                        @if($child->children->count() > 0)
                        <div id="grandchildren-{{ $child->id }}" class="hidden bg-gray-100">
                            <div id="sortable-grandchildren-{{ $child->id }}" class="divide-y divide-gray-300">
                            @foreach($child->children as $grandchild)
                            <div class="grandchild-category" data-id="{{ $grandchild->id }}" data-parent="{{ $child->id }}">
                            <div class="flex items-center gap-2 p-3 sm:p-4 sm:pr-24 pr-14 hover:bg-gray-200 transition-colors">
                                <span class="material-symbols-outlined text-gray-400 cursor-grab active:cursor-grabbing drag-handle-grandchild shrink-0">
                                    drag_indicator
                                </span>
                                <span class="text-gray-400 shrink-0">└──</span>
                                
                                @if($grandchild->icon)
                                    <span class="material-symbols-outlined text-gray-500 text-[18px] shrink-0">{{ $grandchild->icon }}</span>
                                @endif
                                
                                <div class="flex-1 min-w-0">
                                    <h5 class="font-medium text-gray-700 text-sm truncate">{{ $grandchild->name }}</h5>
                                    <p class="text-xs text-gray-500">@persian($grandchild->listings()->count()) حراجی</p>
                                </div>
                                
                                @if($grandchild->is_active)
                                    <span class="hidden sm:inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 shrink-0">
                                        فعال
                                    </span>
                                @else
                                    <span class="hidden sm:inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 shrink-0">
                                        غیرفعال
                                    </span>
                                @endif
                                
                                <div class="flex items-center gap-1 shrink-0">
                                    <a href="{{ route('admin.category-attributes.index', $grandchild) }}" class="p-1.5 sm:p-2 text-purple-600 hover:bg-purple-50 rounded-lg transition-colors" title="مدیریت ویژگی‌ها">
                                        <span class="material-symbols-outlined text-[18px]">tune</span>
                                    </a>
                                    <a href="{{ route('admin.categories.edit', $grandchild) }}" class="p-1.5 sm:p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                                        <span class="material-symbols-outlined text-[18px]">edit</span>
                                    </a>
                                    <form action="{{ route('admin.categories.destroy', $grandchild) }}" method="POST" class="inline" onsubmit="return confirm('آیا از حذف این دسته مطمئن هستید؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 sm:p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                            <span class="material-symbols-outlined text-[18px]">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            </div>
                            @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                    @endforeach
                    </div>
                </div>
                @endif
            </div>
            @empty
            <div class="px-6 py-12 text-center">
                <div class="flex flex-col items-center gap-2">
                    <span class="material-symbols-outlined text-gray-400 text-5xl">category</span>
                    <p class="text-gray-500">دسته‌بندی‌ای یافت نشد</p>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
// Toggle children visibility
function toggleChildren(categoryId) {
    const childrenDiv = document.getElementById('children-' + categoryId);
    const icon = document.getElementById('icon-' + categoryId);
    
    if (childrenDiv.classList.contains('hidden')) {
        childrenDiv.classList.remove('hidden');
        icon.textContent = 'expand_more';
        
        // Initialize sortable for this children container
        initChildrenSortable(categoryId);
    } else {
        childrenDiv.classList.add('hidden');
        icon.textContent = 'chevron_left';
    }
}

// Toggle grandchildren visibility
function toggleGrandchildren(categoryId) {
    const grandchildrenDiv = document.getElementById('grandchildren-' + categoryId);
    const icon = document.getElementById('icon-grand-' + categoryId);
    
    if (grandchildrenDiv.classList.contains('hidden')) {
        grandchildrenDiv.classList.remove('hidden');
        icon.textContent = 'expand_more';
        
        // Initialize sortable for this grandchildren container
        initGrandchildrenSortable(categoryId);
    } else {
        grandchildrenDiv.classList.add('hidden');
        icon.textContent = 'chevron_left';
    }
}

// Initialize sortable for children
function initChildrenSortable(parentId) {
    const childContainer = document.getElementById('sortable-children-' + parentId);
    if (!childContainer || childContainer.sortableInstance) return;
    
    childContainer.sortableInstance = new Sortable(childContainer, {
        animation: 150,
        handle: '.drag-handle-child',
        ghostClass: 'bg-blue-50',
        onEnd: function(evt) {
            const children = Array.from(childContainer.querySelectorAll('.child-category'));
            const order = children.map((child, index) => ({
                id: child.dataset.id,
                order: index + 1
            }));

            // ارسال ترتیب جدید به سرور
            fetch('{{ route("admin.categories.reorder") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ order: order })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('ترتیب زیردسته‌ها با موفقیت ذخیره شد', 'success');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('خطا در ذخیره ترتیب زیردسته‌ها', 'error');
            });
        }
    });
}

// Initialize sortable for grandchildren
function initGrandchildrenSortable(parentId) {
    const grandchildContainer = document.getElementById('sortable-grandchildren-' + parentId);
    if (!grandchildContainer || grandchildContainer.sortableInstance) return;
    
    grandchildContainer.sortableInstance = new Sortable(grandchildContainer, {
        animation: 150,
        handle: '.drag-handle-grandchild',
        ghostClass: 'bg-blue-50',
        onEnd: function(evt) {
            const grandchildren = Array.from(grandchildContainer.querySelectorAll('.grandchild-category'));
            const order = grandchildren.map((grandchild, index) => ({
                id: grandchild.dataset.id,
                order: index + 1
            }));

            // ارسال ترتیب جدید به سرور
            fetch('{{ route("admin.categories.reorder") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ order: order })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('ترتیب زیردسته‌ها با موفقیت ذخیره شد', 'success');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('خطا در ذخیره ترتیب زیردسته‌ها', 'error');
            });
        }
    });
}

// Sortable for parent categories
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('sortable-categories');
    if (!container) return;

    // Sortable برای دسته‌های اصلی (سطح 1)
    new Sortable(container, {
        animation: 150,
        handle: '.drag-handle',
        ghostClass: 'bg-blue-50',
        onEnd: function(evt) {
            const groups = Array.from(container.querySelectorAll('.category-group'));
            const order = groups.map((group, index) => ({
                id: group.dataset.id,
                order: index + 1
            }));

            // ارسال ترتیب جدید به سرور
            fetch('{{ route("admin.categories.reorder") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ order: order })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('ترتیب با موفقیت ذخیره شد', 'success');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('خطا در ذخیره ترتیب', 'error');
            });
        }
    });
});

function showNotification(message, type) {
    const alert = document.createElement('div');
    alert.className = `fixed top-4 left-1/2 transform -translate-x-1/2 px-4 py-3 rounded-lg z-50 ${
        type === 'success' ? 'bg-green-50 border border-green-200 text-green-800' : 'bg-red-50 border border-red-200 text-red-800'
    }`;
    alert.textContent = message;
    document.body.appendChild(alert);
    setTimeout(() => alert.remove(), 3000);
}
</script>
@endsection