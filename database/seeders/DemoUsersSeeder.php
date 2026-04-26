<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Store;
use App\Models\Wallet;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUsersSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // ─── ادمین دمو ────────────────────────────────────────────────
        $adminDemo = User::updateOrCreate(
            ['email' => 'admin@demo.com'],
            [
                'name'              => 'ادمین نمایشی',
                'username'          => 'admin_demo',
                'password'          => Hash::make('demo1234'),
                'role'              => 'admin',
                'is_demo'           => true,
                'email_verified_at' => $now,
            ]
        );

        // ─── فروشنده دمو ──────────────────────────────────────────────
        $sellerDemo = User::updateOrCreate(
            ['email' => 'seller@demo.com'],
            [
                'name'              => 'فروشنده نمایشی',
                'username'          => 'seller_demo',
                'password'          => Hash::make('demo1234'),
                'role'              => 'seller',
                'is_demo'           => true,
                'seller_status'     => 'active',
                'email_verified_at' => $now,
            ]
        );

        // ساخت فروشگاه برای فروشنده دمو
        if (!$sellerDemo->store) {
            Store::create([
                'user_id'     => $sellerDemo->id,
                'store_name'  => 'فروشگاه نمایشی',
                'slug'        => 'demo-store',
                'description' => 'این یک فروشگاه نمایشی است.',
            ]);
        }

        // ساخت کیف پول برای فروشنده دمو
        if (!$sellerDemo->wallet) {
            Wallet::create([
                'user_id' => $sellerDemo->id,
                'balance' => 5000000,
            ]);
        }

        // ─── خریدار دمو ───────────────────────────────────────────────
        $buyerDemo = User::updateOrCreate(
            ['email' => 'buyer@demo.com'],
            [
                'name'              => 'خریدار نمایشی',
                'username'          => 'buyer_demo',
                'password'          => Hash::make('demo1234'),
                'role'              => 'buyer',
                'is_demo'           => true,
                'email_verified_at' => $now,
            ]
        );

        // ساخت کیف پول برای خریدار دمو
        if (!$buyerDemo->wallet) {
            Wallet::create([
                'user_id' => $buyerDemo->id,
                'balance' => 10000000,
            ]);
        }

        $this->command->info('✓ کاربران دمو ساخته شدند:');
        $this->command->info('  ادمین:    admin@demo.com  / demo1234');
        $this->command->info('  فروشنده:  seller@demo.com / demo1234');
        $this->command->info('  خریدار:   buyer@demo.com  / demo1234');
    }
}
