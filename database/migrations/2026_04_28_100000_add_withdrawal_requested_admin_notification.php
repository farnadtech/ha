<?php

use Illuminate\Database\Migrations\Migration;
use App\Models\NotificationSetting;

return new class extends Migration
{
    public function up(): void
    {
        NotificationSetting::firstOrCreate(
            ['event_key' => 'withdrawal_requested_admin'],
            [
                'event_label'  => 'درخواست برداشت جدید (ادمین)',
                'recipient'    => 'admin',
                'via_database' => true,
                'via_sms'      => false,
                'via_email'    => false,
            ]
        );
    }

    public function down(): void
    {
        NotificationSetting::where('event_key', 'withdrawal_requested_admin')->delete();
    }
};
