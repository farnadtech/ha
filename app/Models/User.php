<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * All available permissions grouped by section for staff management
     */
    public const AVAILABLE_PERMISSIONS = [
        'مزایده‌ها' => [
            'view_listings'      => 'مشاهده آگهی‌ها',
            'manage_listings'    => 'مدیریت آگهی‌ها',
            'manage_categories'  => 'مدیریت دسته‌بندی‌ها',
        ],
        'کاربران' => [
            'view_users'          => 'مشاهده کاربران',
            'manage_users'        => 'مدیریت کاربران',
            'manage_sellers'      => 'مدیریت فروشندگان',
            'manage_store_names'  => 'مدیریت نام فروشگاه',
            'manage_reviews'      => 'مدیریت نظرات',
        ],
        'سفارشات و مالی' => [
            'view_orders'          => 'مشاهده سفارشات',
            'manage_orders'        => 'مدیریت سفارشات',
            'view_transactions'    => 'مشاهده تراکنش‌ها',
            'view_reports'         => 'مشاهده گزارشات مالی',
            'view_financial_documents' => 'مشاهده اسناد مالی',
            'manage_withdrawals'   => 'مدیریت برداشت‌ها',
            'manage_shipping'      => 'مدیریت روش‌های ارسال',
        ],
        'پشتیبانی' => [
            'view_tickets'        => 'مشاهده تیکت‌ها',
            'manage_tickets'      => 'مدیریت تیکت‌ها',
            'manage_comments'     => 'مدیریت پرسش‌های محصولات',
            'manage_newsletter'   => 'مدیریت خبرنامه',
        ],
        'تنظیمات' => [
            'view_settings'            => 'مشاهده تنظیمات',
            'manage_settings'          => 'مدیریت تنظیمات سیستم',
            'manage_homepage'          => 'مدیریت صفحه اصلی',
            'manage_theme'             => 'مدیریت هدر و فوتر',
            'manage_pages'             => 'مدیریت صفحات',
            'manage_notifications'     => 'مدیریت تنظیمات اعلان',
            'manage_sms'               => 'مدیریت درگاه پیامک',
            'manage_payments'          => 'مدیریت درگاه پرداخت',
            'manage_email'             => 'مدیریت تنظیمات ایمیل',
            'manage_sitemap'           => 'مدیریت نقشه سایت',
        ],
    ];

    protected $fillable = [
        'name',
        'avatar',
        'bio',
        'username',
        'email',
        'phone',
        'password',
        'role',
        'permissions',
        'is_site_account',
        'is_demo',
        'seller_status',
        'seller_requested_at',
        'seller_approved_at',
        'seller_rejection_reason',
        'seller_request_data',
        'seller_rating',
        'seller_rating_count',
        'phone_verified_at',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'phone_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_demo' => 'boolean',
        'is_site_account' => 'boolean',
        'seller_requested_at' => 'datetime',
        'seller_approved_at' => 'datetime',
        'seller_request_data' => 'array',
        'permissions' => 'array',
    ];

    // Relationships
    public function wallet(): HasOne
    {
        return $this->hasOne(Wallet::class);
    }

    public function store(): HasOne
    {
        return $this->hasOne(Store::class);
    }

    public function listings(): HasMany
    {
        return $this->hasMany(Listing::class, 'seller_id');
    }

    public function bids(): HasMany
    {
        return $this->hasMany(Bid::class);
    }

    public function participations(): HasMany
    {
        return $this->hasMany(AuctionParticipation::class);
    }

    public function buyerOrders(): HasMany
    {
        return $this->hasMany(Order::class, 'buyer_id');
    }

    public function sellerOrders(): HasMany
    {
        return $this->hasMany(Order::class, 'seller_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'buyer_id');
    }

    public function wonAuctions(): HasMany
    {
        return $this->hasMany(Listing::class, 'current_winner_id')
            ->where('status', 'completed')
            ->where('type', 'auction');
    }

    public function cart(): HasOne
    {
        return $this->hasOne(Cart::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function sellerReviews(): HasMany
    {
        return $this->hasMany(SellerReview::class, 'seller_id');
    }

    public function buyerReviews(): HasMany
    {
        return $this->hasMany(SellerReview::class, 'buyer_id');
    }

    /**
     * Get KYC requests submitted by this user
     */
    public function kycRequests(): HasMany
    {
        return $this->hasMany(KycRequest::class);
    }

    /**
     * Get seller field submissions by this user
     */
    public function sellerFieldSubmissions(): HasMany
    {
        return $this->hasMany(SellerFieldSubmission::class);
    }

    /**
     * Check if user has an approved KYC Stage 2 verification
     */
    public function hasApprovedKyc(): bool
    {
        return $this->kycRequests()->approved()->exists();
    }

    /**
     * Get the latest KYC request for this user
     */
    public function getLatestKycRequest(): ?KycRequest
    {
        return $this->kycRequests()->latestPerUser()->first();
    }

    /**
     * Update seller rating based on approved reviews
     */
    public function updateSellerRating(): void
    {
        $ratings = $this->sellerReviews()
            ->approved()
            ->pluck('rating');
        
        if ($ratings->isEmpty()) {
            $this->update([
                'seller_rating' => 0,
                'seller_rating_count' => 0,
            ]);
            return;
        }
        
        $this->update([
            'seller_rating' => round($ratings->avg(), 2),
            'seller_rating_count' => $ratings->count(),
        ]);
    }

    // Role accessor methods
    public function isBuyer(): bool
    {
        return $this->role === 'buyer';
    }

    public function isSeller(): bool
    {
        return $this->role === 'seller';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }

    public function isStaffOrAdmin(): bool
    {
        return in_array($this->role, ['admin', 'staff']);
    }

    /**
     * Check if user has a specific permission.
     * Admins always have all permissions.
     */
    public function hasPermission(string $permission): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        $perms = $this->permissions ?? [];
        return in_array($permission, $perms);
    }

    /**
     * Check if user has any of the given permissions.
     * Admins always pass.
     */
    public function hasAnyPermission(array $permissions): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        $perms = $this->permissions ?? [];
        return !empty(array_intersect($permissions, $perms));
    }

    /**
     * Get all assigned permissions as flat array.
     * For admins returns all available permission keys.
     */
    public function getAllPermissions(): array
    {
        if ($this->isAdmin()) {
            return collect(self::AVAILABLE_PERMISSIONS)
                ->values()
                ->flatMap(fn($group) => array_keys($group))
                ->toArray();
        }

        return $this->permissions ?? [];
    }

    /**
     * Get the site account user (used for commission deposits)
     */
    public static function getSiteAccount(): ?self
    {
        return static::where('is_site_account', true)->first();
    }

    /**
     * Get or create the site account user
     */
    public static function getOrCreateSiteAccount(): self
    {
        $siteUser = static::where('is_site_account', true)->first();

        if (!$siteUser) {
            $siteUser = static::create([
                'name'            => 'حساب سایت',
                'email'           => 'site@system.local',
                'password'        => bcrypt('site_account_' . time()),
                'role'            => 'admin',
                'is_site_account' => true,
                'email_verified_at' => now(),
            ]);
        }

        // Ensure wallet exists
        if (!$siteUser->wallet) {
            \App\Models\Wallet::create([
                'user_id' => $siteUser->id,
                'balance' => 0,
                'frozen'  => 0,
            ]);
            $siteUser->refresh();
        }

        return $siteUser;
    }

    /**
     * آیا کاربر احراز هویت شده (ایمیل یا شماره تلفن تایید شده)
     * اگر ادمین احراز هویت رو غیرفعال کرده باشه، همه تایید شده محسوب می‌شن
     */
    public function isVerified(): bool
    {
        // اگر احراز هویت در تنظیمات غیرفعال شده
        if (!\App\Models\SiteSetting::get('require_user_verification', true)) {
            return true;
        }

        return !is_null($this->email_verified_at) || !is_null($this->phone_verified_at);
    }

    // Scope methods
    public function scopeBuyers($query)
    {
        return $query->where('role', 'buyer');
    }

    public function scopeSellers($query)
    {
        return $query->where('role', 'seller');
    }

    public function scopeAdmins($query)
    {
        return $query->where('role', 'admin');
    }

    public function scopeStaff($query)
    {
        return $query->where('role', 'staff');
    }

    // Seller status methods
    public function canSell(): bool
    {
        return $this->seller_status === 'active';
    }

    public function hasRequestedSeller(): bool
    {
        return in_array($this->seller_status, ['pending', 'active', 'suspended']);
    }

    public function isSellerPending(): bool
    {
        return $this->seller_status === 'pending';
    }

    public function isSellerActive(): bool
    {
        return $this->seller_status === 'active';
    }

    public function isSellerSuspended(): bool
    {
        return $this->seller_status === 'suspended';
    }

    public function isSellerRejected(): bool
    {
        return $this->seller_status === 'rejected';
    }

    public function scopeSellerPending($query)
    {
        return $query->where('seller_status', 'pending');
    }

    public function scopeSellerActive($query)
    {
        return $query->where('seller_status', 'active');
    }

    public function scopeSellerSuspended($query)
    {
        return $query->where('seller_status', 'suspended');
    }

    /**
     * Send the password reset notification.
     *
     * @param  string  $token
     * @return void
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new \App\Notifications\ResetPasswordNotification($token));
    }
}
