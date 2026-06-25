<?php

use Illuminate\Database\Migrations\Migration;
use App\Models\NotificationSetting;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add seller_contract_verification event to notification_settings
        NotificationSetting::firstOrCreate(
            ['event_key' => 'seller_contract_verification'],
            [
                'event_label'  => 'تایید قرارداد فروشندگی (کاربر)',
                'recipient'    => 'buyer',
                'via_database' => false,
                'via_sms'      => true,
                'via_email'    => false,
            ]
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        NotificationSetting::where('event_key', 'seller_contract_verification')->delete();
    }
};
