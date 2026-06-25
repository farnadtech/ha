<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Morilog\Jalali\Jalalian;

class FinancialDocument extends Model
{
    protected $fillable = [
        'document_number',
        'document_type',
        'status',
        'user_id',
        'buyer_id',
        'seller_id',
        'order_id',
        'auction_id',
        'listing_id',
        'wallet_transaction_id',
        'payment_transaction_id',
        'settlement_id',
        'subtotal_amount',
        'commission_amount',
        'vat_amount',
        'shipping_amount',
        'penalty_amount',
        'total_amount',
        'currency',
        'issued_at',
        'voided_at',
        'corrected_from_id',
        'pdf_path',
        'metadata',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'subtotal_amount' => 'integer',
        'commission_amount' => 'integer',
        'vat_amount' => 'integer',
        'shipping_amount' => 'integer',
        'penalty_amount' => 'integer',
        'total_amount' => 'integer',
        'issued_at' => 'datetime',
        'voided_at' => 'datetime',
        'metadata' => 'array',
    ];

    // Document type constants
    const TYPE_BUYER_RECEIPT = 'buyer_receipt';
    const TYPE_SELLER_SETTLEMENT_REPORT = 'seller_settlement_report';
    const TYPE_PLATFORM_COMMISSION_INVOICE = 'platform_commission_invoice';
    const TYPE_PENALTY_RECEIPT = 'penalty_receipt';

    // Status constants
    const STATUS_ISSUED = 'issued';
    const STATUS_PAID = 'paid';
    const STATUS_DEDUCTED = 'deducted';
    const STATUS_VOID = 'void';
    const STATUS_CORRECTED = 'corrected';

    // Document type prefixes
    const TYPE_PREFIXES = [
        self::TYPE_BUYER_RECEIPT => 'BUY',
        self::TYPE_SELLER_SETTLEMENT_REPORT => 'SET',
        self::TYPE_PLATFORM_COMMISSION_INVOICE => 'COM',
        self::TYPE_PENALTY_RECEIPT => 'PEN',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function correctedFrom(): BelongsTo
    {
        return $this->belongsTo(self::class, 'corrected_from_id');
    }

    public function corrections(): HasMany
    {
        return $this->hasMany(self::class, 'corrected_from_id');
    }

    // Accessors
    public function getTypeLabelAttribute(): string
    {
        return match ($this->document_type) {
            self::TYPE_BUYER_RECEIPT => 'رسید خرید',
            self::TYPE_SELLER_SETTLEMENT_REPORT => 'گزارش فروش و تسویه',
            self::TYPE_PLATFORM_COMMISSION_INVOICE => 'فاکتور کارمزد',
            self::TYPE_PENALTY_RECEIPT => 'رسید ضبط سپرده / جریمه',
            default => $this->document_type,
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_ISSUED => 'صادر شده',
            self::STATUS_PAID => 'پرداخت شده',
            self::STATUS_DEDUCTED => 'کسر شده از تسویه',
            self::STATUS_VOID => 'باطل شده',
            self::STATUS_CORRECTED => 'اصلاح شده',
            default => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_ISSUED => 'bg-blue-100 text-blue-800',
            self::STATUS_PAID => 'bg-green-100 text-green-800',
            self::STATUS_DEDUCTED => 'bg-purple-100 text-purple-800',
            self::STATUS_VOID => 'bg-red-100 text-red-800',
            self::STATUS_CORRECTED => 'bg-orange-100 text-orange-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function getIssuedAtJalaliAttribute(): string
    {
        if (!$this->issued_at) {
            return '-';
        }
        return Jalalian::fromCarbon($this->issued_at)->format('Y/m/d H:i');
    }

    public function getCreatedAtJalaliAttribute(): string
    {
        return Jalalian::fromCarbon($this->created_at)->format('Y/m/d H:i');
    }

    // Scopes
    public function scopeOfType($query, string $type)
    {
        return $query->where('document_type', $type);
    }

    public function scopeOfStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeNotVoid($query)
    {
        return $query->where('status', '!=', self::STATUS_VOID);
    }

    public function scopeForBuyer($query, int $buyerId)
    {
        return $query->where('buyer_id', $buyerId);
    }

    public function scopeForSeller($query, int $sellerId)
    {
        return $query->where('seller_id', $sellerId);
    }

    public function scopeForUser($query, int $userId)
    {
        return $query->where(function ($q) use ($userId) {
            $q->where('user_id', $userId)
              ->orWhere('buyer_id', $userId)
              ->orWhere('seller_id', $userId);
        });
    }

    public function scopeDateRange($query, ?string $from, ?string $to)
    {
        if ($from) {
            $query->whereDate('issued_at', '>=', $from);
        }
        if ($to) {
            $query->whereDate('issued_at', '<=', $to);
        }
        return $query;
    }

    public function scopeAmountRange($query, ?int $min, ?int $max)
    {
        if ($min !== null) {
            $query->where('total_amount', '>=', $min);
        }
        if ($max !== null) {
            $query->where('total_amount', '<=', $max);
        }
        return $query;
    }

    // Methods
    public function isVoid(): bool
    {
        return $this->status === self::STATUS_VOID;
    }

    public function void(): void
    {
        $this->update([
            'status' => self::STATUS_VOID,
            'voided_at' => now(),
            'updated_by' => auth()->id(),
        ]);
    }

    /**
     * Generate unique document number
     */
    public static function generateDocumentNumber(string $type): string
    {
        $prefix = self::TYPE_PREFIXES[$type] ?? 'DOC';
        $jalaliYear = Jalalian::now()->format('Y');

        // Find the latest document of this type in this year
        $lastDoc = self::where('document_number', 'LIKE', "{$prefix}-{$jalaliYear}-%")
            ->orderBy('id', 'desc')
            ->first();

        if ($lastDoc) {
            // Extract the sequence number and increment
            $parts = explode('-', $lastDoc->document_number);
            $lastNum = (int) end($parts);
            $nextNum = $lastNum + 1;
        } else {
            $nextNum = 1;
        }

        return sprintf('%s-%s-%06d', $prefix, $jalaliYear, $nextNum);
    }
}
