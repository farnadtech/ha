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
        // Seed admin notification events
        \App\Models\NotificationSetting::seedDefaults();
        
        // Clear notification settings cache
        \Illuminate\Support\Facades\Cache::flush();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove admin notification events
        \DB::table('notification_settings')->whereIn('event_key', [
            'new_order_admin',
            'new_bid_admin',
            'new_listing_admin',
            'new_user_admin',
        ])->delete();
    }
};
