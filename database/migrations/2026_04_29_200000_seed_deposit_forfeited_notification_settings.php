<?php

use Illuminate\Database\Migrations\Migration;
use App\Models\NotificationSetting;

return new class extends Migration
{
    public function up(): void
    {
        $events = [
            'auction_deposit_forfeited_buyer' => [
                'label'     => 'ضبط سپرده حراجی (خریدار)',
                'recipient' => 'buyer',
            ],
            'auction_deposit_forfeited_seller' => [
                'label'     => 'ضبط سپرده حراجی (فروشنده)',
                'recipient' => 'seller',
            ],
        ];

        foreach ($events as $key => $info) {
            NotificationSetting::firstOrCreate(
                ['event_key' => $key],
                [
                    'event_label'  => $info['label'],
                    'recipient'    => $info['recipient'],
                    'via_database' => true,
                    'via_sms'      => false,
                    'via_email'    => false,
                ]
            );
        }
    }

    public function down(): void
    {
        NotificationSetting::whereIn('event_key', [
            'auction_deposit_forfeited_buyer',
            'auction_deposit_forfeited_seller',
        ])->delete();
    }
};
