<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class SellerFieldSubmission extends Model
{
    protected $fillable = [
        'user_id',
        'field_id',
        'field_value',
        'file_path',
    ];

    /**
     * Get the user who submitted this value
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the seller field definition
     */
    public function field(): BelongsTo
    {
        return $this->belongsTo(SellerField::class, 'field_id');
    }

    /**
     * Get file URL for admin download
     */
    public function getFileUrlAttribute(): ?string
    {
        if (!$this->file_path) {
            return null;
        }
        return route('admin.seller-field-files.download', $this->id);
    }

    /**
     * Get file size in bytes
     */
    public function getFileSizeAttribute(): ?int
    {
        if (!$this->file_path) {
            return null;
        }
        try {
            return Storage::disk('local')->size($this->file_path);
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Get original filename from file path
     */
    public function getOriginalFilenameAttribute(): ?string
    {
        if (!$this->file_path) {
            return null;
        }
        return basename($this->file_path);
    }
}
