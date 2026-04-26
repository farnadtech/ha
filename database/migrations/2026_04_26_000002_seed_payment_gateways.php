<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $gateways = [
            ['name' => 'zarinpal', 'display_name' => 'زرین‌پال', 'is_active' => false, 'credentials' => json_encode(['merchant_id' => '']), 'sort_order' => 1],
            ['name' => 'zibal',    'display_name' => 'زیبال',    'is_active' => false, 'credentials' => json_encode(['merchant_id' => '']), 'sort_order' => 2],
            ['name' => 'vandar',   'display_name' => 'وندار',    'is_active' => false, 'credentials' => json_encode(['api_key' => '']),     'sort_order' => 3],
            ['name' => 'payping',  'display_name' => 'پی‌پینگ',  'is_active' => false, 'credentials' => json_encode(['api_key' => '']),     'sort_order' => 4],
        ];

        $now = now();
        foreach ($gateways as $gw) {
            DB::table('payment_gateways')->updateOrInsert(
                ['name' => $gw['name']],
                array_merge($gw, ['created_at' => $now, 'updated_at' => $now])
            );
        }
    }

    public function down(): void {}
};
