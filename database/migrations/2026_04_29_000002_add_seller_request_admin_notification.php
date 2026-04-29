<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add seller_request_admin notification event
        \DB::table('notification_settings')->insert([
            'event_key' => 'seller_request_admin',
            'event_label' => 'درخواست فروشندگی جدید (ادمین)',
            'recipient' => 'admin',
            'via_database' => true,
            'via_sms' => false,
            'via_email' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        \DB::table('notification_settings')
            ->where('event_key', 'seller_request_admin')
            ->delete();
    }
};
