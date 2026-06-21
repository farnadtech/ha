<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Traits\CsvExportTrait;
use App\Models\Listing;
use App\Services\AuctionService;
use App\Services\WalletService;
use Illuminate\Http\Request;

class ListingController extends Controller
{
    use CsvExportTrait;
    public function __construct(
        protected AuctionService $auctionService,
        protected WalletService $walletService
    ) {
        $this->middleware('admin');
    }

    /**
     * List all listings with admin view
     */
    public function index()
    {
        $query = Listing::with(['seller', 'images', 'pendingChanges' => function($query) {
            $query->where('status', 'pending');
        }]);

        // Search
        if (request()->filled('search')) {
            $search = request('search');
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('id', $search);
            });
        }

        // Filter by type
        if (request()->filled('type')) {
            $query->where('type', request('type'));
        }

        // Filter by status
        if (request()->filled('status')) {
            $status = request('status');
            if ($status === 'needs_approval') {
                // نیاز به تایید: pending با approved_at خالی
                $query->where('status', 'pending')->whereNull('approved_at');
            } else {
                $query->where('status', $status);
            }
        }

        // Filter by seller
        if (request()->filled('seller')) {
            $query->whereHas('seller', function($q) {
                $q->where('name', 'like', '%' . request('seller') . '%');
            });
        }

        $listings = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.listings.index', compact('listings'));
    }

    /**
     * Show detailed listing view
     */
    public function show(Listing $listing)
    {
        $listing->load([
            'store.user',
            'images',
            'bids.user',
            'participations.user'
        ]);

        $activityLogs = \App\Models\AdminActionLog::where('listing_id', $listing->id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.listings.show', compact('listing', 'activityLogs'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        $categories = \App\Models\Category::getMenuStructure();
        return view('admin.listings.create', compact('categories'));
    }

    /**
     * Store new listing created by admin
     */
    public function store()
    {
        // Convert Persian dates to Gregorian before validation
        $this->convertPersianDates();
        
        $validated = request()->validate([
            'seller_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => [
                'required',
                'exists:categories,id',
                function ($attribute, $value, $fail) {
                    $category = \App\Models\Category::find($value);
                    if ($category && $category->hasChildren()) {
                        $fail('فقط دسته‌های نهایی (بدون زیردسته) قابل انتخاب هستند.');
                    }
                },
            ],
            'condition' => 'required|string',
            'starting_price' => 'required|numeric|min:0',
            'reserve_price' => [
                'nullable',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) {
                    $startingPrice = request()->input('starting_price');
                    if ($value && $startingPrice && $value <= $startingPrice) {
                        $fail('قیمت رزرو باید بیشتر از قیمت پایه باشد.');
                    }
                },
            ],
            'buy_now_price' => [
                'nullable',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) {
                    $startingPrice = request()->input('starting_price');
                    if ($value && $startingPrice && $value <= $startingPrice) {
                        $fail('قیمت خرید فوری باید بیشتر از قیمت شروع باشد.');
                    }
                },
            ],
            'deposit_amount' => 'nullable|numeric|min:0',
            'bid_increment' => 'nullable|numeric|min:0',
            'starts_at' => 'required|date',
            'ends_at' => 'required|date|after:starts_at',
            'auto_extend' => 'nullable|boolean',
            'tags' => 'nullable|string',
            'status' => 'required|in:pending,active,suspended',
            'attributes' => 'nullable|array',
            'attributes.*' => 'nullable|string|max:255',
            'shipping_methods' => 'required|array|min:1',
            'shipping_methods.*' => 'exists:shipping_methods,id',
            'shipping_costs' => 'nullable|array',
            'shipping_costs.*' => 'nullable|numeric|min:0',
            'images' => 'nullable|array|max:8',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'category_id.required' => 'لطفاً دسته‌بندی محصول را انتخاب کنید.',
            'category_id.exists' => 'دسته‌بندی انتخاب شده معتبر نیست.',
            'title.required' => 'عنوان محصول الزامی است.',
            'description.required' => 'توضیحات محصول الزامی است.',
            'starting_price.required' => 'قیمت شروع الزامی است.',
            'buy_now_price.gt' => 'قیمت خرید فوری باید بیشتر از قیمت شروع باشد.',
            'starts_at.required' => 'زمان شروع مزایده الزامی است.',
            'ends_at.required' => 'زمان پایان مزایده الزامی است.',
            'ends_at.after' => 'زمان پایان باید بعد از زمان شروع باشد.',
            'shipping_methods.required' => 'لطفاً حداقل یک روش ارسال را انتخاب کنید.',
            'shipping_methods.min' => 'لطفاً حداقل یک روش ارسال را انتخاب کنید.',
            'images.max' => 'حداکثر 8 تصویر می‌توانید آپلود کنید.',
            'images.*.image' => 'فایل باید تصویر باشد.',
            'images.*.mimes' => 'فرمت تصویر باید jpeg, png, jpg یا gif باشد.',
            'images.*.max' => 'حجم هر تصویر نباید بیشتر از 2MB باشد.',
        ]);

        // Process tags
        if (isset($validated['tags']) && !empty($validated['tags'])) {
            $tags = array_map('trim', explode(',', $validated['tags']));
            $tags = array_filter($tags);
            $tags = array_slice($tags, 0, 5);
            $validated['tags'] = array_values($tags);
        } else {
            $validated['tags'] = [];
        }

        // تعیین وضعیت بر اساس زمان شروع
        $startsAt = \Carbon\Carbon::parse($validated['starts_at']);
        $status = $validated['status'];
        
        // اگر status فعال انتخاب شده ولی زمان شروع در آینده است، به pending تغییر بده
        if ($status === 'active' && $startsAt->isFuture()) {
            $status = 'pending';
        }

        $listing = Listing::create([
            'seller_id' => $validated['seller_id'],
            'title' => $validated['title'],
            'slug' => \Str::slug($validated['title']) . '-' . uniqid(),
            'description' => $validated['description'],
            'category_id' => $validated['category_id'],
            'condition' => $validated['condition'],
            'starting_price' => $validated['starting_price'],
            'current_price' => $validated['starting_price'],
            'buy_now_price' => $validated['buy_now_price'] ?? null,
            'deposit_amount' => $validated['deposit_amount'] ?? 0,
            'bid_increment' => $validated['bid_increment'] ?? 10000,
            'starts_at' => $validated['starts_at'],
            'ends_at' => $validated['ends_at'],
            'auto_extend' => $validated['auto_extend'] ?? false,
            'tags' => $validated['tags'],
            'status' => $status,
            'approved_at' => now(),
            'approved_by' => auth()->id(),
        ]);

        // ذخیره ویژگی‌ها
        if (isset($validated['attributes']) && is_array($validated['attributes'])) {
            foreach ($validated['attributes'] as $attributeId => $value) {
                if (!empty($value)) {
                    $listing->attributeValues()->create([
                        'category_attribute_id' => $attributeId,
                        'value' => $value,
                    ]);
                }
            }
        }

        // ذخیره روش‌های ارسال با قیمت‌های سفارشی
        if (isset($validated['shipping_methods']) && is_array($validated['shipping_methods'])) {
            $shippingData = [];
            $shippingCosts = request()->input('shipping_costs', []);
            
            foreach ($validated['shipping_methods'] as $methodId) {
                // محاسبه custom_cost_adjustment
                $baseMethod = \App\Models\ShippingMethod::find($methodId);
                $customCost = isset($shippingCosts[$methodId]) ? (float)$shippingCosts[$methodId] : $baseMethod->base_cost;
                $adjustment = $customCost - $baseMethod->base_cost;
                
                $shippingData[$methodId] = ['custom_cost_adjustment' => $adjustment];
            }
            
            $listing->shippingMethods()->sync($shippingData);
        }

        \App\Models\AdminActionLog::create([
            'listing_id' => $listing->id,
            'admin_id' => auth()->id(),
            'action' => 'create',
            'description' => 'حراجی توسط ادمین ایجاد شد',
            'icon' => 'add_circle'
        ]);

        // آپلود تصاویر
        if (request()->hasFile('images')) {
            $images = request()->file('images');
            foreach ($images as $index => $image) {
                $path = $image->store('listings', 'public');
                $listing->images()->create([
                    'file_path' => $path,
                    'file_name' => $image->getClientOriginalName(),
                    'display_order' => $index + 1
                ]);
            }
        }

        return redirect()->route('admin.listings.manage', $listing)
            ->with('success', 'حراجی با موفقیت ایجاد شد.');
    }

    /**
     * Redirect edit to manage page
     */
    public function edit(Listing $listing)
    {
        return redirect()->route('admin.listings.manage', $listing);
    }

    /**
     * Cancel listing (admin override)
     */
    public function cancel(Listing $listing)
    {
        // Release all deposits if auction
        if ($listing->type === 'auction' && $listing->status === 'active') {
            $participations = $listing->participations;
            
            foreach ($participations as $participation) {
                $this->walletService->releaseDeposit(
                    $participation->user,
                    $listing->required_deposit,
                    $listing
                );
            }
        }

        $listing->status = 'cancelled';
        $listing->save();

        return redirect()
            ->route('admin.listings.show', $listing)
            ->with('success', 'آگهی با موفقیت لغو شد.');
    }

    /**
     * Manually release deposit
     */
    public function releaseDeposit(Listing $listing, int $userId)
    {
        $user = \App\Models\User::findOrFail($userId);

        $this->walletService->releaseDeposit(
            $user,
            $listing->required_deposit,
            $listing
        );

        return redirect()
            ->route('admin.listings.show', $listing)
            ->with('success', 'سپرده با موفقیت آزاد شد.');
    }

    /**
     * Manage auction page with full controls
     */
    public function manage(Listing $listing)
    {
        $listing->load([
            'category.parent.parent',
            'store.user',
            'images',
            'bids.user',
            'participations.user',
            'pendingChanges' => function($query) {
                $query->where('status', 'pending')->latest();
            }
        ]);

        $activityLogs = \App\Models\AdminActionLog::where('listing_id', $listing->id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $categories = \App\Models\Category::getMenuStructure();

        // Build category path
        $categoryPath = collect();
        if ($listing->category_id) {
            $cat = $listing->category ?? \App\Models\Category::withoutGlobalScopes()
                ->with(['parent' => function($q) { $q->withoutGlobalScopes()->with('parent'); }])
                ->find($listing->category_id);
            if ($cat) {
                $categoryPath->prepend($cat);
                if ($cat->parent) {
                    $categoryPath->prepend($cat->parent);
                    if ($cat->parent->parent) {
                        $categoryPath->prepend($cat->parent->parent);
                    }
                }
            }
        }

        return view('admin.listings.manage', compact('listing', 'activityLogs', 'categories', 'categoryPath'));
    }

    public function updateSettings(Listing $listing)
    {
        // Convert Persian dates to Gregorian before validation
        $this->convertPersianDates();
        
        $validated = request()->validate([
            'starting_price' => 'nullable|numeric|min:0',
            'reserve_price' => [
                'nullable',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) {
                    $startingPrice = request()->input('starting_price');
                    if ($value && $startingPrice && $value <= $startingPrice) {
                        $fail('قیمت رزرو باید بیشتر از قیمت پایه باشد.');
                    }
                },
            ],
            'bid_increment' => 'nullable|numeric|min:0',
            'buy_now_price' => 'nullable|numeric|min:0',
            'deposit_amount' => 'nullable|numeric|min:0',
            'starts_at' => [
                'nullable',
                'date',
                function ($attribute, $value, $fail) use ($listing) {
                    // فقط برای حراجی‌های pending یا آینده قابل تغییر است
                    if (!$listing->isPending()) {
                        $fail('زمان شروع فقط برای حراجی‌های هنوز شروع نشده قابل تغییر است.');
                    }
                    // زمان شروع نباید در گذشته باشد
                    if ($value && \Carbon\Carbon::parse($value)->isPast()) {
                        $fail('زمان شروع نمی‌تواند در گذشته باشد.');
                    }
                },
            ],
            'ends_at' => [
                'nullable',
                'date',
                'after:starts_at',
                function ($attribute, $value, $fail) {
                    // زمان پایان نباید در گذشته باشد
                    if ($value && \Carbon\Carbon::parse($value)->isPast()) {
                        $fail('زمان پایان نمی‌تواند در گذشته باشد.');
                    }
                },
            ],
            'auto_extend' => 'nullable|boolean'
        ], [
            'ends_at.after' => 'زمان پایان باید بعد از زمان شروع باشد.',
            'ends_at.date' => 'فرمت تاریخ پایان نامعتبر است.',
            'starts_at.date' => 'فرمت تاریخ شروع نامعتبر است.',
        ]);

        $listing->update($validated);
        return response()->json(['success' => true, 'message' => 'تنظیمات با موفقیت ذخیره شد.']);
    }

    public function endEarly(Listing $listing)
    {
        if ($listing->status !== 'active') {
            return response()->json(['success' => false, 'message' => 'فقط مزایده‌های فعال قابل پایان هستند']);
        }

        // First call endAuction (which checks for active status), then update
        $this->auctionService->endAuction($listing);
        
        // Refresh the listing to get updated data
        $listing->refresh();

        return response()->json(['success' => true]);
    }

    public function suspend(Listing $listing)
    {
        try {
            $reason = request()->input('reason', 'بدون دلیل');

            $listing->update([
                'status' => 'suspended',
                'suspension_reason' => $reason,
                'approved_at' => null,
                'suspended_at' => now(),
            ]);

            \App\Models\AdminActionLog::create([
                'listing_id' => $listing->id,
                'admin_id' => auth()->id(),
                'action' => 'suspend',
                'description' => $reason,
                'icon' => 'block'
            ]);

            // ارسال نوتیفیکیشن به فروشنده از طریق سیستم سفارشی
            try {
                \App\Models\Notification::create([
                    'user_id' => $listing->seller_id,
                    'type' => 'listing_suspended',
                    'title' => 'آگهی شما تعلیق شد',
                    'message' => sprintf('آگهی "%s" توسط مدیریت تعلیق شد. دلیل: %s', $listing->title, $reason),
                    'icon' => 'block',
                    'color' => 'red',
                    'link' => route('listings.edit', $listing),
                    'is_read' => false,
                ]);
            } catch (\Exception $e) {
                \Log::error('Failed to send suspension notification: ' . $e->getMessage());
            }

            if (request()->expectsJson()) {
                return response()->json(['success' => true, 'message' => 'آگهی با موفقیت تعلیق شد']);
            }

            return back()->with('success', 'آگهی با موفقیت تعلیق شد.');
        } catch (\Exception $e) {
            if (request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return back()->with('error', $e->getMessage());
        }
    }

    public function activate(Listing $listing)
    {
        try {
            // جلوگیری از فعال‌سازی مستقیم قبل از تأیید ادمین (مسیر قبلی activate به‌اشتباه به‌جای approve صدا زده می‌شد)
            if ($listing->status === 'pending' && !$listing->approved_at) {
                $msg = 'ابتدا آگهی را از بخش «تایید و انتشار» تأیید کنید؛ فعال‌سازی مستقیم برای آگهیٔ منتظر تأیید مجاز نیست.';
                if (request()->expectsJson()) {
                    return response()->json(['success' => false, 'message' => $msg], 422);
                }
                return back()->with('error', $msg);
            }

            $now = \Carbon\Carbon::now();
            $updateData = ['status' => 'active'];

            // اگر starts_at آینده‌ست، به الان تغییر بده (شروع زودهنگام با خواست ادمین)
            if ($listing->starts_at && $listing->starts_at->isFuture()) {
                $updateData['starts_at'] = $now;
            }

            $listing->update($updateData);

            \App\Models\AdminActionLog::create([
                'listing_id' => $listing->id,
                'admin_id' => auth()->id(),
                'action' => 'activate',
                'description' => 'مزایده فعال شد',
                'icon' => 'check_circle'
            ]);

            if (request()->expectsJson()) {
                return response()->json(['success' => true, 'message' => 'آگهی با موفقیت فعال شد']);
            }

            return back()->with('success', 'آگهی با موفقیت فعال شد.');
        } catch (\Exception $e) {
            if (request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * تایید آگهی (تبدیل از draft به pending یا active)
     */
    public function approve(Listing $listing)
    {
        try {
            // SIMPLIFIED: Only pending listings can be approved
            if ($listing->status !== 'pending') {
                if (request()->expectsJson()) {
                    return response()->json(['success' => false, 'message' => 'فقط آگهی‌های در انتظار تایید قابل تایید هستند.']);
                }
                return back()->with('error', 'فقط آگهی‌های در انتظار تایید قابل تایید هستند.');
            }

            // Determine new status based on start time
            $startsAt = \Carbon\Carbon::parse($listing->starts_at);
            $newStatus = $startsAt->isFuture() ? 'pending' : 'active';
            
            $listing->update([
                'status' => $newStatus,
                'approved_at' => now(),
                'approved_by' => auth()->id()
            ]);

            \App\Models\AdminActionLog::create([
                'listing_id' => $listing->id,
                'admin_id' => auth()->id(),
                'action' => 'approve',
                'description' => 'آگهی تایید شد',
                'icon' => 'check_circle'
            ]);

            // ارسال نوتیفیکیشن به فروشنده
            try {
                \App\Models\Notification::create([
                    'user_id' => $listing->seller_id,
                    'type' => 'listing_approved',
                    'title' => 'آگهی شما تایید شد',
                    'message' => sprintf('آگهی "%s" توسط مدیریت تایید و منتشر شد.', $listing->title),
                    'icon' => 'check_circle',
                    'color' => 'green',
                    'link' => route('listings.show', $listing),
                    'is_read' => false,
                ]);
            } catch (\Exception $e) {
                // Ignore notification errors
            }

            if (request()->expectsJson()) {
                return response()->json(['success' => true, 'message' => 'آگهی با موفقیت تایید شد.']);
            }

            return back()->with('success', 'آگهی با موفقیت تایید شد.');
        } catch (\Exception $e) {
            if (request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return back()->with('error', $e->getMessage());
        }
    }

    public function reject(Request $request, Listing $listing)
    {
        try {
            if ($listing->status !== 'pending') {
                if ($request->expectsJson()) {
                    return response()->json(['success' => false, 'message' => 'فقط آگهی‌های در انتظار تایید قابل رد هستند.']);
                }
                return back()->with('error', 'فقط آگهی‌های در انتظار تایید قابل رد هستند.');
            }

            $reason = $request->input('reason', 'بدون دلیل');
            
            $listing->update([
                'status' => 'rejected',
                'rejection_reason' => $reason
            ]);

            \App\Models\AdminActionLog::create([
                'listing_id' => $listing->id,
                'admin_id' => auth()->id(),
                'action' => 'reject',
                'description' => 'آگهی رد شد: ' . $reason,
                'icon' => 'cancel'
            ]);

            // ارسال نوتیفیکیشن به فروشنده
            try {
                \App\Models\Notification::create([
                    'user_id' => $listing->seller_id,
                    'type' => 'listing_rejected',
                    'title' => 'آگهی شما رد شد',
                    'message' => sprintf('آگهی "%s" رد شد. دلیل: %s', $listing->title, $reason),
                    'icon' => 'cancel',
                    'color' => 'red',
                    'link' => route('listings.edit', $listing),
                    'is_read' => false,
                ]);
            } catch (\Exception $e) {
                // Ignore notification errors
            }

            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'message' => 'آگهی رد شد.']);
            }

            return redirect()->route('admin.listings.index')->with('success', 'آگهی رد شد.');
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return back()->with('error', $e->getMessage());
        }
    }

    public function updateTags(Listing $listing)
    {
        $listing->update(['tags' => request()->input('tags', [])]);
        return response()->json(['success' => true]);
    }

    public function getBids(Listing $listing)
    {
        $bids = $listing->bids()->with('user')->orderBy('created_at', 'desc')->get();
        return response()->json(['bids' => $bids]);
    }

    public function update(Listing $listing)
    {
        $validated = request()->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => [
                'nullable',
                'exists:categories,id',
                function ($attribute, $value, $fail) {
                    if ($value) {
                        $category = \App\Models\Category::find($value);
                        if ($category && $category->hasChildren()) {
                            $fail('فقط دسته‌های نهایی (بدون زیردسته) قابل انتخاب هستند.');
                        }
                    }
                },
            ],
            'condition' => 'nullable|string',
            'tags' => 'nullable|string',
            'attributes' => 'nullable|array',
            'attributes.*' => 'nullable|string|max:255',
            'shipping_methods' => 'required|array|min:1',
            'shipping_methods.*' => 'exists:shipping_methods,id',
            'shipping_costs' => 'nullable|array',
            'shipping_costs.*' => 'nullable|numeric|min:0',
        ], [
            'title.required' => 'عنوان محصول الزامی است.',
            'description.required' => 'توضیحات محصول الزامی است.',
            'category_id.exists' => 'دسته‌بندی انتخاب شده معتبر نیست.',
            'shipping_methods.required' => 'لطفاً حداقل یک روش ارسال را انتخاب کنید.',
            'shipping_methods.min' => 'لطفاً حداقل یک روش ارسال را انتخاب کنید.',
        ]);

        // Process tags: split by comma, trim, limit to 5
        if (isset($validated['tags']) && !empty($validated['tags'])) {
            $tags = array_map('trim', explode(',', $validated['tags']));
            $tags = array_filter($tags); // Remove empty values
            $tags = array_slice($tags, 0, 5); // Limit to 5 tags
            $validated['tags'] = array_values($tags); // Re-index array
        } else {
            $validated['tags'] = [];
        }

        $listing->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'category_id' => $validated['category_id'] ?? null,
            'condition' => $validated['condition'] ?? null,
            'tags' => $validated['tags'],
        ]);

        // به‌روزرسانی ویژگی‌ها
        if (isset($validated['attributes']) && is_array($validated['attributes'])) {
            // حذف ویژگی‌های قبلی
            $listing->attributeValues()->delete();
            
            // اضافه کردن ویژگی‌های جدید
            foreach ($validated['attributes'] as $attributeId => $value) {
                if (!empty($value)) {
                    $listing->attributeValues()->create([
                        'category_attribute_id' => $attributeId,
                        'value' => $value,
                    ]);
                }
            }
        }

        // به‌روزرسانی روش‌های ارسال با قیمت‌های سفارشی
        if (isset($validated['shipping_methods']) && is_array($validated['shipping_methods'])) {
            $shippingData = [];
            $shippingCosts = request()->input('shipping_costs', []);
            
            foreach ($validated['shipping_methods'] as $methodId) {
                // محاسبه custom_cost_adjustment
                $baseMethod = \App\Models\ShippingMethod::find($methodId);
                $customCost = isset($shippingCosts[$methodId]) ? (float)$shippingCosts[$methodId] : $baseMethod->base_cost;
                $adjustment = $customCost - $baseMethod->base_cost;
                
                $shippingData[$methodId] = ['custom_cost_adjustment' => $adjustment];
            }
            
            $listing->shippingMethods()->sync($shippingData);
        }

        \App\Models\AdminActionLog::create([
            'listing_id' => $listing->id,
            'admin_id' => auth()->id(),
            'action' => 'update',
            'description' => 'جزئیات آگهی به‌روزرسانی شد',
            'icon' => 'edit'
        ]);

        return response()->json(['success' => true]);
    }

    /**
     * حذف آگهی
     */
    public function destroy(Listing $listing)
    {
        try {
            // حذف تصاویر
            foreach ($listing->images as $image) {
                \Storage::disk('public')->delete($image->file_path);
                $image->delete();
            }

            // حذف آگهی
            $listing->delete();

            if (request()->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'آگهی با موفقیت حذف شد.']);
            }

            return redirect()
                ->route('admin.listings.index')
                ->with('success', 'آگهی با موفقیت حذف شد.');
        } catch (\Exception $e) {
            if (request()->wantsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return redirect()
                ->back()
                ->with('error', 'خطا در حذف آگهی: ' . $e->getMessage());
        }
    }

    public function uploadImage(Listing $listing)
    {
        // Check if listing already has 8 images
        if ($listing->images()->count() >= 8) {
            return response()->json([
                'success' => false,
                'message' => 'حداکثر 8 تصویر برای هر محصول مجاز است'
            ], 400);
        }

        request()->validate([
            'image' => 'required|image|max:2048'
        ]);

        $file = request()->file('image');
        $path = $file->store('listings', 'public');

        $listing->images()->create([
            'file_path' => $path,
            'file_name' => $file->getClientOriginalName(),
            'display_order' => $listing->images()->max('display_order') + 1
        ]);

        return response()->json(['success' => true]);
    }

    public function deleteImage(Listing $listing, $imageId)
    {
        $image = $listing->images()->findOrFail($imageId);
        
        // Delete file from storage
        \Storage::disk('public')->delete($image->file_path);
        
        // Delete record
        $image->delete();

        return response()->json(['success' => true]);
    }
    
    public function setMainImage(Listing $listing, $imageId)
    {
        $image = $listing->images()->findOrFail($imageId);
        
        // Set all images display_order to their current order + 1
        $listing->images()->where('id', '!=', $imageId)->increment('display_order');
        
        // Set selected image as main (display_order = 1)
        $image->update(['display_order' => 1]);
        
        // Reorder all images to have sequential display_order
        $images = $listing->images()->orderBy('display_order')->get();
        foreach ($images as $index => $img) {
            $img->update(['display_order' => $index + 1]);
        }

        return response()->json(['success' => true]);
    }
    
    /**
     * Convert Persian dates to Gregorian format
     */
    protected function convertPersianDates()
    {
        $dateFields = ['starts_at', 'ends_at'];
        
        foreach ($dateFields as $field) {
            if (request()->filled($field)) {
                $persianDate = request()->input($field);
                
                // Parse Persian date: 1404/12/01 12:00
                if (preg_match('/^(\d{4})\/(\d{1,2})\/(\d{1,2})\s+(\d{1,2}):(\d{1,2})$/', $persianDate, $matches)) {
                    $jy = (int)$matches[1];
                    $jm = (int)$matches[2];
                    $jd = (int)$matches[3];
                    $hour = (int)$matches[4];
                    $minute = (int)$matches[5];
                    
                    // Convert to Gregorian using morilog/jalali
                    $gregorian = \Morilog\Jalali\CalendarUtils::toGregorian($jy, $jm, $jd);
                    
                    // Format as Laravel datetime: YYYY-MM-DD HH:mm:ss
                    $gregorianDate = sprintf(
                        '%04d-%02d-%02d %02d:%02d:00',
                        $gregorian[0], // year
                        $gregorian[1], // month
                        $gregorian[2], // day
                        $hour,
                        $minute
                    );
                    
                    // Replace in request
                    request()->merge([$field => $gregorianDate]);
                }
            }
        }
    }

    /**
     * تایید تغییرات pending
     */
    public function approvePendingChanges(Request $request, $listingId, $changeId)
    {
        try {
            $pendingChange = \App\Models\ListingPendingChange::findOrFail($changeId);
            
            // listing رو از روی pendingChange پیدا کن (نه از URL)
            $listing = Listing::findOrFail($pendingChange->listing_id);
            
            if ($pendingChange->listing_id !== $listing->id) {
                return response()->json(['success' => false, 'message' => 'تغییرات متعلق به این آگهی نیست.'], 400);
            }
            
            if ($pendingChange->status !== 'pending') {
                return response()->json(['success' => false, 'message' => 'این تغییرات قبلاً بررسی شده است.'], 400);
            }
            
            // اعمال تغییرات به آگهی
            $changes = $pendingChange->changes;

            // فیلدهایی که نباید مستقیم به listing.update داده شوند
            $nonListingFields = ['attributes', 'shipping_methods', 'shipping_costs', 'images', 'deleted_images', 'main_image_id'];
            $listingFields = array_diff_key($changes, array_flip($nonListingFields));

            // فیلدهایی که در Listing به صورت array cast شده‌اند (مجاز است array باشند)
            $arrayFields = ['tags'];

            // سایر فیلدهایی که نباید array باشند را به string تبدیل کن
            foreach ($listingFields as $key => $value) {
                if (is_array($value) && !in_array($key, $arrayFields)) {
                    $listingFields[$key] = implode(',', $value);
                }
            }

            if (!empty($listingFields)) {
                $listing->update($listingFields);
            }

            // اعمال تصویر اصلی
            if (!empty($changes['main_image_id'])) {
                $mainImageId = (int) $changes['main_image_id'];
                // تصویر اصلی = display_order = 0، بقیه = 1+
                $listing->images()->where('id', '!=', $mainImageId)->update(['display_order' => 1]);
                $listing->images()->where('id', $mainImageId)->update(['display_order' => 0]);
            }

            // اعمال حذف تصاویر
            if (!empty($changes['deleted_images'])) {
                $deletedIds = is_array($changes['deleted_images'])
                    ? $changes['deleted_images']
                    : array_filter(explode(',', $changes['deleted_images']));
                foreach ($deletedIds as $imgId) {
                    $imgId = (int) trim($imgId);
                    if ($imgId) {
                        $img = $listing->images()->find($imgId);
                        if ($img) {
                            \Illuminate\Support\Facades\Storage::disk('public')->delete($img->file_path);
                            $img->delete();
                        }
                    }
                }
            }
            
            // به‌روزرسانی ویژگی‌ها اگر موجود باشد
            if (isset($changes['attributes']) && is_array($changes['attributes'])) {
                $listing->attributeValues()->delete();
                foreach ($changes['attributes'] as $attributeId => $value) {
                    if (!empty($value)) {
                        $listing->attributeValues()->create([
                            'category_attribute_id' => $attributeId,
                            'value' => $value,
                        ]);
                    }
                }
            }
            
            // به‌روزرسانی روش‌های ارسال اگر موجود باشد
            if (isset($changes['shipping_methods']) && is_array($changes['shipping_methods'])) {
                $listing->shippingMethods()->sync($changes['shipping_methods']);
            }
            
            // تغییر وضعیت pending change به approved
            $pendingChange->update([
                'status' => 'approved',
                'approved_at' => now(),
                'approved_by' => auth()->id(),
            ]);
            
            // ثبت لاگ
            \App\Models\AdminActionLog::create([
                'listing_id' => $listing->id,
                'admin_id' => auth()->id(),
                'action' => 'approve_changes',
                'description' => 'تغییرات pending تایید و اعمال شد',
                'icon' => 'check_circle'
            ]);
            
            // ارسال نوتیفیکیشن به فروشنده
            try {
                $listing->seller->notify(new \App\Notifications\ListingChangesApprovedNotification($listing));
            } catch (\Exception $e) {
                // Ignore notification errors
            }
            
            return response()->json(['success' => true, 'message' => 'تغییرات با موفقیت تایید و اعمال شد.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    
    /**
     * رد تغییرات pending
     */
    public function rejectPendingChanges(Request $request, $listingId, $changeId)
    {
        try {
            $pendingChange = \App\Models\ListingPendingChange::findOrFail($changeId);
            
            // listing رو از روی pendingChange پیدا کن (نه از URL)
            $listing = Listing::findOrFail($pendingChange->listing_id);
            
            if ($pendingChange->listing_id !== $listing->id) {
                return response()->json(['success' => false, 'message' => 'تغییرات متعلق به این آگهی نیست.'], 400);
            }
            
            if ($pendingChange->status !== 'pending') {
                return response()->json(['success' => false, 'message' => 'این تغییرات قبلاً بررسی شده است.'], 400);
            }
            
            $reason = $request->input('reason', 'بدون دلیل');
            
            // تغییر وضعیت pending change به rejected
            $pendingChange->update([
                'status' => 'rejected',
                'rejection_reason' => $reason,
                'approved_at' => now(),
                'approved_by' => auth()->id(),
            ]);
            
            // ثبت لاگ
            \App\Models\AdminActionLog::create([
                'listing_id' => $listing->id,
                'admin_id' => auth()->id(),
                'action' => 'reject_changes',
                'description' => 'تغییرات pending رد شد: ' . $reason,
                'icon' => 'cancel'
            ]);
            
            // ارسال نوتیفیکیشن به فروشنده
            try {
                $listing->seller->notify(new \App\Notifications\ListingChangesRejectedNotification($listing, $reason));
            } catch (\Exception $e) {
                // Ignore notification errors
            }
            
            return response()->json(['success' => true, 'message' => 'تغییرات رد شد.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * تمدید مزایده پایان یافته ناموفق
     */
    public function renew(Listing $listing)
    {
        try {
            // فقط مزایده‌های پایان یافته یا ناموفق یا فعال با زمان گذشته قابل تمدید هستند
            $isEffectivelyEnded = $listing->status === 'active' && $listing->ends_at && \Carbon\Carbon::parse($listing->ends_at)->isPast();
            if (!in_array($listing->status, ['ended', 'failed', 'completed']) && !$isEffectivelyEnded) {
                if (request()->expectsJson()) {
                    return response()->json([
                        'success' => false, 
                        'message' => 'فقط مزایده‌های پایان یافته یا ناموفق قابل تمدید هستند.'
                    ], 422);
                }
                return back()->with('error', 'فقط مزایده‌های پایان یافته یا ناموفق قابل تمدید هستند.');
            }

            // Convert Persian date to Gregorian before validation
            $dateFields = ['new_ends_at', 'new_starts_at'];
            foreach ($dateFields as $field) {
                if (request()->filled($field)) {
                    $persianDate = request()->input($field);
                    if (preg_match('/^(\d{4})\/(\d{1,2})\/(\d{1,2})\s+(\d{1,2}):(\d{1,2})$/', $persianDate, $matches)) {
                        $jy = (int)$matches[1];
                        $jm = (int)$matches[2];
                        $jd = (int)$matches[3];
                        $hour = (int)$matches[4];
                        $minute = (int)$matches[5];
                        $gregorian = \Morilog\Jalali\CalendarUtils::toGregorian($jy, $jm, $jd);
                        $gregorianDate = sprintf('%04d-%02d-%02d %02d:%02d:00', $gregorian[0], $gregorian[1], $gregorian[2], $hour, $minute);
                        request()->merge([$field => $gregorianDate]);
                    }
                }
            }

            $validated = request()->validate([
                'new_ends_at' => 'required|date|after:now',
                'new_starts_at' => 'nullable|date|before:new_ends_at',
            ]);

            $newStartsAt = $validated['new_starts_at'] ?? now();
            $newEndsAt = $validated['new_ends_at'];

            // ریست کردن وضعیت مزایده
            $listing->update([
                'status' => 'active',
                'starts_at' => $newStartsAt,
                'ends_at' => $newEndsAt,
                'current_price' => $listing->starting_price,
                'highest_bidder_id' => null,
                'current_winner_id' => null,
                'finalization_deadline' => null,
            ]);

            // پاک کردن bids قبلی
            $listing->bids()->delete();

            // پاک کردن participations قبلی و آزاد کردن سپرده‌ها
            $participations = $listing->participations;
            foreach ($participations as $participation) {
                if ($participation->deposit_status === 'paid') {
                    $this->walletService->releaseDeposit(
                        $participation->user,
                        $participation->deposit_amount,
                        $listing
                    );
                }
            }
            $listing->participations()->delete();

            \App\Models\AdminActionLog::create([
                'listing_id' => $listing->id,
                'admin_id' => auth()->id(),
                'action' => 'renew',
                'description' => 'مزایده تمدید شد - پایان جدید: ' . $newEndsAt,
                'icon' => 'update'
            ]);

            // ارسال نوتیفیکیشن به فروشنده
            try {
                \App\Models\Notification::create([
                    'user_id' => $listing->seller_id,
                    'type' => 'listing_renewed',
                    'title' => 'مزایده شما تمدید شد',
                    'message' => sprintf('مزایده "%s" توسط مدیریت تمدید شد. زمان پایان جدید: %s', 
                        $listing->title, 
                        \App\Services\JalaliDateService::toJalali($newEndsAt, 'Y/m/d H:i')
                    ),
                    'icon' => 'update',
                    'color' => 'blue',
                    'link' => route('listings.show', $listing),
                    'is_read' => false,
                ]);
            } catch (\Exception $e) {
                \Log::error('Failed to send renewal notification: ' . $e->getMessage());
            }

            if (request()->expectsJson()) {
                return response()->json([
                    'success' => true, 
                    'message' => 'مزایده با موفقیت تمدید شد.'
                ]);
            }

            return back()->with('success', 'مزایده با موفقیت تمدید شد.');
        } catch (\Exception $e) {
            if (request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return back()->with('error', $e->getMessage());
        }
    }

    public function export(Request $request)
    {
        $statusLabels = [
            'pending'   => 'در انتظار تایید',
            'active'    => 'فعال',
            'ended'     => 'پایان یافته',
            'cancelled' => 'لغو شده',
            'suspended' => 'تعلیق شده',
            'scheduled' => 'زمان‌بندی شده',
            'completed' => 'تکمیل شده',
            'failed'    => 'ناموفق',
            'rejected'  => 'رد شده',
            'draft'     => 'پیش‌نویس',
        ];
        $query = Listing::with('seller', 'category');
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('search')) $query->where('title', 'like', '%' . $request->search . '%');
        $listings = $query->orderBy('created_at', 'desc')->get();

        $rows = $listings->map(fn($l) => [
            $l->id, $l->title, $l->seller->name ?? '', $l->category->name ?? '',
            $statusLabels[$l->status] ?? $l->status,
            number_format($l->starting_price), number_format($l->current_price ?? 0),
            $l->buy_now_price ? number_format($l->buy_now_price) : '',
            $this->jalali($l->starts_at), $this->jalali($l->ends_at), $this->jalali($l->created_at),
        ]);

        return $this->csvResponse('listings-' . date('Y-m-d') . '.csv', [
            'شناسه', 'عنوان', 'فروشنده', 'دسته‌بندی', 'وضعیت',
            'قیمت شروع', 'قیمت فعلی', 'قیمت خرید فوری', 'تاریخ شروع', 'تاریخ پایان', 'تاریخ ثبت',
        ], $rows);
    }
}
