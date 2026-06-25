<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class KycFile extends Model
{
    protected $fillable = [
        'kyc_request_id',
        'field_key',
        'file_path',
        'original_filename',
    ];

    /**
     * Get the KYC request this file belongs to
     */
    public function kycRequest(): BelongsTo
    {
        return $this->belongsTo(KycRequest::class);
    }

    /**
     * Get the file URL for admin download
     */
    public function getFileUrlAttribute(): string
    {
        return route('admin.kyc-files.download', $this->id);
    }

    /**
     * Get file size in bytes
     */
    public function getFileSizeAttribute(): int
    {
        return Storage::disk('local')->size($this->file_path);
    }

    /**
     * Get file extension
     */
    public function getFileExtensionAttribute(): string
    {
        return pathinfo($this->original_filename, PATHINFO_EXTENSION);
    }
}
