<?php

namespace Database\Seeders;

use App\Models\SmsProvider;
use App\Models\MelipayamakSetting;
use Illuminate\Database\Seeder;

class SmsProviderSeeder extends Seeder
{
    public function run()
    {
        // مهاجرت از تنظیمات قدیمی ملی پیامک
        $oldSettings = MelipayamakSetting::first();
        
        if ($oldSettings) {
            // ایجاد درگاه ملی پیامک با تنظیمات قدیمی
            SmsProvider::updateOrCreate(
                ['name' => 'melipayamak'],
                [
                    'display_name' => 'ملی پیامک',
                    'config' => [
                        'username' => $oldSettings->username,
                        'password' => $oldSettings->password,
                        'api_key' => $oldSettings->api_key,
                        'from_number' => $oldSettings->from_number,
                        'body_id' => $oldSettings->body_id,
                    ],
                    'is_active' => $oldSettings->is_active ?? false,
                    'is_default' => true
                ]
            );
        } else {
            // ایجاد درگاه‌های خالی
            SmsProvider::updateOrCreate(
                ['name' => 'melipayamak'],
                [
                    'display_name' => 'ملی پیامک',
                    'config' => [],
                    'is_active' => false,
                    'is_default' => false
                ]
            );
        }

        // ایجاد درگاه SMS.ir
        SmsProvider::updateOrCreate(
            ['name' => 'smsir'],
            [
                'display_name' => 'SMS.ir',
                'config' => [],
                'is_active' => false,
                'is_default' => false
            ]
        );
    }
}