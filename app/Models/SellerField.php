<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SellerField extends Model
{
    use HasFactory;

    protected $fillable = [
        'label',
        'field_key',
        'field_type',
        'is_required',
        'description',
        'validation_rules',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_required' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Scope to get only active fields
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to order fields by sort_order
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    /**
     * Get Laravel validation rule string for this field
     */
    public function getValidationRule(): string
    {
        $rules = [];

        if ($this->is_required) {
            $rules[] = 'required';
        } else {
            $rules[] = 'nullable';
        }

        // Add type-specific rules
        switch ($this->field_type) {
            case 'text':
                $rules[] = 'string|max:255';
                break;
            case 'number':
                $rules[] = 'numeric';
                break;
            case 'textarea':
                $rules[] = 'string|max:1000';
                break;
            case 'file':
                $rules[] = 'file|max:5120'; // 5MB
                break;
            case 'image':
                $rules[] = 'image|mimes:jpeg,png,jpg,gif,webp|max:5120'; // 5MB
                break;
            case 'date':
                $rules[] = 'date';
                break;
        }

        // Add custom validation rules if defined
        if ($this->validation_rules) {
            $rules[] = $this->validation_rules;
        }

        return implode('|', $rules);
    }
}
