<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $row = DB::table('homepage_settings')->where('key', 'blocks')->first();
        if (!$row) return;

        $blocks = json_decode($row->value, true);
        if (!is_array($blocks)) return;

        // حذف بلاک‌های listings_grid و جایگزینی با auction_list
        $updated = [];
        foreach ($blocks as $block) {
            if (($block['type'] ?? '') === 'listings_grid') {
                // تبدیل به auction_list
                $block['type'] = 'auction_list';
                $block['config'] = [
                    'title'   => $block['config']['title'] ?? 'آخرین حراجی‌ها',
                    'filter'  => $block['config']['filter'] ?? 'ending_soon',
                    'count'   => $block['config']['count'] ?? 8,
                    'columns' => $block['config']['columns'] ?? 4,
                ];
            }
            $updated[] = $block;
        }

        DB::table('homepage_settings')
            ->where('key', 'blocks')
            ->update(['value' => json_encode($updated, JSON_UNESCAPED_UNICODE)]);
    }

    public function down(): void {}
};
