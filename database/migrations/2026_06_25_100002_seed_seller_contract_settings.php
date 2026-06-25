<?php

use Illuminate\Database\Migrations\Migration;
use App\Models\SiteSetting;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Seed default seller contract settings
        SiteSetting::set('seller_contract_enabled', '0', 'boolean', 'آیا قرارداد فروشندگی فعال است');
        SiteSetting::set('seller_contract_text', 'قرارداد فروشندگی پیش‌فرض: تمامی قوانین و مقررات سایت باید رعایت شود.', 'text', 'متن قرارداد فروشندگی');
        SiteSetting::set('seller_contract_sms_pattern_id', '', 'string', 'شناسه پترن پیامک تایید قرارداد');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove settings
        \App\Models\SiteSetting::where('key', 'seller_contract_enabled')->delete();
        \App\Models\SiteSetting::where('key', 'seller_contract_text')->delete();
        \App\Models\SiteSetting::where('key', 'seller_contract_sms_pattern_id')->delete();
    }
};
