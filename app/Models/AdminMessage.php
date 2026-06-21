<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class AdminMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'message',
        'target_audience',
        'priority',
        'is_active',
        'expires_at',
        'created_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'expires_at' => 'datetime',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function readers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'admin_message_reads', 'message_id', 'user_id')
            ->withPivot('read_at')
            ->withTimestamps();
    }

    public function isExpired(): bool
    {
        return $this->expires_at && now()->greaterThanOrEqualTo($this->expires_at);
    }

    public function isActive(): bool
    {
        return $this->is_active && !$this->isExpired();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function($q) {
                $q->whereNull('expires_at')
                  ->orWhere('expires_at', '>', now());
            });
    }

    public function scopeForUser($query, User $user)
    {
        return $query->where(function($q) use ($user) {
            $q->where('target_audience', 'all')
              ->orWhere('target_audience', $user->role === 'seller' ? 'sellers' : 'buyers');
        });
    }

    public function isReadBy(User $user): bool
    {
        return $this->readers()->where('user_id', $user->id)->exists();
    }

    public function markAsRead(User $user): void
    {
        if (!$this->isReadBy($user)) {
            $this->readers()->attach($user->id, ['read_at' => now()]);
        }
    }

    public function getUnreadCount(User $user): int
    {
        return static::active()
            ->forUser($user)
            ->whereDoesntHave('readers', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->count();
    }

    public function getTargetAudienceLabel(): string
    {
        return match($this->target_audience) {
            'all' => 'همه کاربران',
            'buyers' => 'خریداران',
            'sellers' => 'فروشندگان',
            default => $this->target_audience,
        };
    }

    public function getPriorityLabel(): string
    {
        return match($this->priority) {
            'low' => 'کم',
            'normal' => 'معمولی',
            'high' => 'زیاد',
            default => $this->priority,
        };
    }

    public function getPriorityColor(): string
    {
        return match($this->priority) {
            'low' => 'blue',
            'normal' => 'green',
            'high' => 'red',
            default => 'gray',
        };
    }
}
