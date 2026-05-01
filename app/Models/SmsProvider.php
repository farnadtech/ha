<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SmsProvider extends Model
{
    protected $fillable = [
        'name',
        'display_name', 
        'config',
        'is_active',
        'is_default'
    ];

    protected $casts = [
        'config' => 'array',
        'is_active' => 'boolean',
        'is_default' => 'boolean'
    ];

    /**
     * دریافت درگاه فعال
     */
    public static function getActive(): ?self
    {
        return static::where('is_active', true)->first();
    }

    /**
     * دریافت درگاه پیش‌فرض
     */
    public static function getDefault(): ?self
    {
        return static::where('is_default', true)->first();
    }

    /**
     * تنظیم به عنوان درگاه پیش‌فرض
     */
    public function setAsDefault(): void
    {
        // ابتدا همه را غیرپیش‌فرض کن
        static::query()->update(['is_default' => false]);
        
        // این درگاه را پیش‌فرض کن
        $this->update(['is_default' => true]);
    }

    /**
     * بررسی اینکه آیا درگاه پیکربندی شده است
     */
    public function isConfigured(): bool
    {
        $config = $this->config ?? [];
        
        switch ($this->name) {
            case 'melipayamak':
                return !empty($config['username']) && 
                       (!empty($config['password']) || !empty($config['api_key']));
                       
            case 'smsir':
                // اگر template_id موجود باشد، فقط api_key کافی است
                if (!empty($config['template_id'])) {
                    return !empty($config['api_key']);
                }
                // در غیر این صورت هم api_key و هم line_number لازم است
                return !empty($config['api_key']) && !empty($config['line_number']);
                
            default:
                return false;
        }
    }

    /**
     * دریافت کلاس درایور مربوطه
     */
    public function getDriverClass(): ?string
    {
        switch ($this->name) {
            case 'melipayamak':
                return \App\Services\SmsDrivers\MelipayamakDriver::class;
            case 'smsir':
                return \App\Services\SmsDrivers\SmsIrDriver::class;
            default:
                return null;
        }
    }
}