<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    public function up(): void
    {
        // ─── ستون is_demo ─────────────────────────────────────────────
        if (!Schema::hasColumn('users', 'is_demo')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('is_demo')->default(false)->after('role');
            });
        }

        // ─── ساخت کاربران دمو ─────────────────────────────────────────
        $now = now();

        $adminDemo = DB::table('users')->where('email', 'admin@demo.com')->first();
        if (!$adminDemo) {
            $adminId = DB::table('users')->insertGetId([
                'name'              => 'ادمین نمایشی',
                'username'          => 'admin_demo',
                'email'             => 'admin@demo.com',
                'password'          => Hash::make('demo1234'),
                'role'              => 'admin',
                'is_demo'           => true,
                'email_verified_at' => $now,
                'created_at'        => $now,
                'updated_at'        => $now,
            ]);
        }

        $sellerDemo = DB::table('users')->where('email', 'seller@demo.com')->first();
        if (!$sellerDemo) {
            $sellerId = DB::table('users')->insertGetId([
                'name'              => 'فروشنده نمایشی',
                'username'          => 'seller_demo',
                'email'             => 'seller@demo.com',
                'password'          => Hash::make('demo1234'),
                'role'              => 'seller',
                'is_demo'           => true,
                'seller_status'     => 'active',
                'email_verified_at' => $now,
                'created_at'        => $now,
                'updated_at'        => $now,
            ]);

            // فروشگاه
            if (!DB::table('stores')->where('user_id', $sellerId)->exists()) {
                DB::table('stores')->insert([
                    'user_id'     => $sellerId,
                    'store_name'  => 'فروشگاه نمایشی',
                    'slug'        => 'demo-store',
                    'description' => 'این یک فروشگاه نمایشی است.',
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ]);
            }

            // کیف پول
            if (!DB::table('wallets')->where('user_id', $sellerId)->exists()) {
                DB::table('wallets')->insert([
                    'user_id'    => $sellerId,
                    'balance'    => 5000000,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        $buyerDemo = DB::table('users')->where('email', 'buyer@demo.com')->first();
        if (!$buyerDemo) {
            $buyerId = DB::table('users')->insertGetId([
                'name'              => 'خریدار نمایشی',
                'username'          => 'buyer_demo',
                'email'             => 'buyer@demo.com',
                'password'          => Hash::make('demo1234'),
                'role'              => 'buyer',
                'is_demo'           => true,
                'email_verified_at' => $now,
                'created_at'        => $now,
                'updated_at'        => $now,
            ]);

            // کیف پول
            if (!DB::table('wallets')->where('user_id', $buyerId)->exists()) {
                DB::table('wallets')->insert([
                    'user_id'    => $buyerId,
                    'balance'    => 10000000,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        // حذف کاربران دمو
        $emails = ['admin@demo.com', 'seller@demo.com', 'buyer@demo.com'];
        $users  = DB::table('users')->whereIn('email', $emails)->get();
        foreach ($users as $user) {
            DB::table('wallets')->where('user_id', $user->id)->delete();
            DB::table('stores')->where('user_id', $user->id)->delete();
        }
        DB::table('users')->whereIn('email', $emails)->delete();

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_demo');
        });
    }
};
