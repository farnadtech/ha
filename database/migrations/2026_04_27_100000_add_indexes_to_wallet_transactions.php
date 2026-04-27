<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wallet_transactions', function (Blueprint $table) {
            // ایندکس برای جستجوی سریع‌تر بر اساس نوع و وضعیت
            $table->index(['type', 'status', 'created_at'], 'idx_type_status_created');
            
            // ایندکس برای جستجوی بر اساس درگاه
            $table->index(['gateway', 'status'], 'idx_gateway_status');
            
            // ایندکس برای جستجوی بر اساس تاریخ
            $table->index('created_at', 'idx_created_at');
        });
    }

    public function down(): void
    {
        Schema::table('wallet_transactions', function (Blueprint $table) {
            $table->dropIndex('idx_type_status_created');
            $table->dropIndex('idx_gateway_status');
            $table->dropIndex('idx_created_at');
        });
    }
};
