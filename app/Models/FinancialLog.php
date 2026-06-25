<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinancialLog extends Model
{
    protected $fillable = [
        'user_id',
        'action',
        'amount',
        'details',
        'ip_address',
    ];

    protected $casts = [
        'amount' => 'integer',
        'details' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Log a financial action
     */
    public static function log(string $action, ?int $userId = null, ?int $amount = null, array $details = []): static
    {
        return static::create([
            'user_id' => $userId ?? auth()->id(),
            'action' => $action,
            'amount' => $amount,
            'details' => $details,
            'ip_address' => request()->ip(),
        ]);
    }
}
