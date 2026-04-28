<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Add is_site_account column to users table
        if (!Schema::hasColumn('users', 'is_site_account')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('is_site_account')->default(false)->after('role');
            });
        }

        // Ensure all existing users have wallets
        $usersWithoutWallet = DB::table('users')
            ->leftJoin('wallets', 'users.id', '=', 'wallets.user_id')
            ->whereNull('wallets.id')
            ->pluck('users.id');

        foreach ($usersWithoutWallet as $userId) {
            DB::table('wallets')->insert([
                'user_id'    => $userId,
                'balance'    => 0,
                'frozen'     => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Find or create the site account (first admin user)
        $siteAccount = DB::table('users')->where('is_site_account', true)->first();

        if (!$siteAccount) {
            // Try to find existing site user by email
            $siteUser = DB::table('users')->where('email', 'site@system.local')->first();

            if ($siteUser) {
                DB::table('users')->where('id', $siteUser->id)->update(['is_site_account' => true]);
                $siteUserId = $siteUser->id;
            } else {
                // Create a new site account
                $siteUserId = DB::table('users')->insertGetId([
                    'name'              => 'حساب سایت',
                    'email'             => 'site@system.local',
                    'password'          => bcrypt('site_account_' . time()),
                    'role'              => 'admin',
                    'is_site_account'   => true,
                    'email_verified_at' => now(),
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ]);
            }

            // Ensure site account has a wallet
            $existingWallet = DB::table('wallets')->where('user_id', $siteUserId)->first();
            if (!$existingWallet) {
                DB::table('wallets')->insert([
                    'user_id'    => $siteUserId,
                    'balance'    => 0,
                    'frozen'     => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_site_account');
        });
    }
};
