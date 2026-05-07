<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // اگه ستون is_site_account وجود نداره، skip کن (migration قبلی اجرا نشده)
        if (!Schema::hasColumn('users', 'is_site_account')) {
            return;
        }

        // مطمئن بشیم یوزر site@system.local حتماً is_site_account = true داره
        DB::table('users')
            ->where('email', 'site@system.local')
            ->update(['is_site_account' => true]);
    }

    public function down(): void
    {
        //
    }
};
