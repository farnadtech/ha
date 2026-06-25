<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KycRequest extends Model
{
    protected $fillable = [
        'user_id',
        'status',
        'submitted_data',
        'reject_reason',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'submitted_data' => 'array',
        'reviewed_at' => 'datetime',
    ];

    /**
     * Get the user who submitted this KYC request
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the admin who reviewed this request
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Get uploaded files for this request
     */
    public function files(): HasMany
    {
        return $this->hasMany(KycFile::class);
    }

    /**
     * Get status label in Persian
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending'  => 'در انتظار بررسی',
            'approved' => 'تایید شده',
            'rejected' => 'رد شده',
            default    => $this->status,
        };
    }

    /**
     * Get status color for UI badges
     */
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending'  => 'yellow',
            'approved' => 'green',
            'rejected' => 'red',
            default    => 'gray',
        };
    }

    /**
     * Check if this request is approved
     */
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    /**
     * Get uploaded file for a specific field key
     */
    public function getFileForField(string $fieldKey): ?KycFile
    {
        return $this->files()->where('field_key', $fieldKey)->first();
    }

    /**
     * Scope to get pending requests
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope to get approved requests
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope to get rejected requests
     */
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    /**
     * Scope to get latest request per user
     */
    public function scopeLatestPerUser($query)
    {
        return $query->orderBy('created_at', 'desc');
    }
}
