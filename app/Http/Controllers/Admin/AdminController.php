<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $now = now();

        // محاسبه ابتدا و انتهای ماه شمسی جاری و قبلی
        $jalaliNow    = \Morilog\Jalali\Jalalian::fromCarbon($now);
        $jYear        = $jalaliNow->getYear();
        $jMonth       = $jalaliNow->getMonth();

        // ابتدای ماه شمسی جاری → میلادی
        $monthAgo = \Morilog\Jalali\Jalalian::fromFormat('Y/m/d', sprintf('%d/%02d/01', $jYear, $jMonth))
            ->toCarbon()->startOfDay();

        // ماه قبل شمسی
        if ($jMonth === 1) {
            $prevJYear  = $jYear - 1;
            $prevJMonth = 12;
        } else {
            $prevJYear  = $jYear;
            $prevJMonth = $jMonth - 1;
        }
        // تعداد روزهای ماه قبل (ماه‌های ۱-۶ = ۳۱ روز، ۷-۱۱ = ۳۰ روز، ۱۲ = ۲۹/۳۰)
        $prevMonthDays = $prevJMonth <= 6 ? 31 : ($prevJMonth <= 11 ? 30 : (\Morilog\Jalali\Jalalian::isLeapYear($prevJYear) ? 30 : 29));

        $twoMonthsAgo = \Morilog\Jalali\Jalalian::fromFormat('Y/m/d', sprintf('%d/%02d/01', $prevJYear, $prevJMonth))
            ->toCarbon()->startOfDay();
        $prevMonthEnd = \Morilog\Jalali\Jalalian::fromFormat('Y/m/d', sprintf('%d/%02d/%02d', $prevJYear, $prevJMonth, $prevMonthDays))
            ->toCarbon()->endOfDay();

        $weekAgo     = $now->copy()->subDays(7);
        $twoWeeksAgo = $now->copy()->subDays(14);

        // درآمد سایت = واریزی‌های کمیسیون به کیف پول سایت
        $siteUser = User::getSiteAccount();
        $siteWalletId = $siteUser?->wallet?->id;
        
        if ($siteWalletId) {
            // کمیسیون‌های ماه جاری
            $siteRevenueLastMonth = \App\Models\WalletTransaction::where('wallet_id', $siteWalletId)
                ->where('created_at', '>=', $monthAgo)
                ->where(function($q) {
                    $q->where('type', 'order_cancellation_penalty_revenue')
                      ->orWhere(function($q2) {
                          $q2->where('type', 'deposit')
                             ->where(function($q3) {
                                 $q3->where('description', 'LIKE', '%کمیسیون%')
                                    ->orWhere('description', 'LIKE', '%سهم سایت از سپرده ضبط شده%')
                                    ->orWhere('description', 'LIKE', '%کارمزد بازنده مزایده%')
                                    ->orWhere('description', 'LIKE', '%ضبط سپرده%')
                                    ->orWhere('description', 'LIKE', '%جریمه%');
                             });
                      });
                })
                ->sum('amount');
            
            // کمیسیون‌های ماه قبل
            $siteRevenuePrevMonth = \App\Models\WalletTransaction::where('wallet_id', $siteWalletId)
                ->whereBetween('created_at', [$twoMonthsAgo, $prevMonthEnd])
                ->where(function($q) {
                    $q->where('type', 'order_cancellation_penalty_revenue')
                      ->orWhere(function($q2) {
                          $q2->where('type', 'deposit')
                             ->where(function($q3) {
                                 $q3->where('description', 'LIKE', '%کمیسیون%')
                                    ->orWhere('description', 'LIKE', '%سهم سایت از سپرده ضبط شده%')
                                    ->orWhere('description', 'LIKE', '%کارمزد بازنده مزایده%')
                                    ->orWhere('description', 'LIKE', '%ضبط سپرده%')
                                    ->orWhere('description', 'LIKE', '%جریمه%');
                             });
                      });
                })
                ->sum('amount');
        } else {
            $siteRevenueLastMonth = 0;
            $siteRevenuePrevMonth = 0;
        }
        
        $revenueGrowth = $siteRevenuePrevMonth > 0
            ? round((($siteRevenueLastMonth - $siteRevenuePrevMonth) / $siteRevenuePrevMonth) * 100)
            : ($siteRevenueLastMonth > 0 ? 100 : 0);

        // Active auctions
        $activeAuctions = Listing::where('status', 'active')->count();
        $activeAuctionsLastWeek = Listing::where('status', 'active')
            ->where('created_at', '>=', $weekAgo)->count();
        $activeAuctionsPrevWeek = Listing::where('status', 'active')
            ->whereBetween('created_at', [$twoWeeksAgo, $weekAgo])->count();
        $auctionsGrowth = $activeAuctionsPrevWeek > 0
            ? round((($activeAuctionsLastWeek - $activeAuctionsPrevWeek) / $activeAuctionsPrevWeek) * 100)
            : ($activeAuctionsLastWeek > 0 ? 100 : 0);

        // تعداد کل کاربران (غیر ادمین) با رشد ماهانه
        $totalUsers = User::where('role', '!=', 'admin')->count();
        $usersThisMonth = User::where('role', '!=', 'admin')
            ->where('created_at', '>=', $monthAgo)->count();
        $usersPrevMonth = User::where('role', '!=', 'admin')
            ->whereBetween('created_at', [$twoMonthsAgo, $monthAgo])->count();
        $usersGrowth = $usersPrevMonth > 0
            ? round((($usersThisMonth - $usersPrevMonth) / $usersPrevMonth) * 100)
            : ($usersThisMonth > 0 ? 100 : 0);

        // Pending approvals - only listings that truly need admin review (no approved_at)
        $pendingListings = Listing::where('status', 'pending')->whereNull('approved_at')->count();
        $pendingSellerCount = User::where('seller_status', 'pending')->count();

        $stats = [
            'total_sales'       => $siteRevenueLastMonth,
            'prev_month_sales'  => $siteRevenuePrevMonth,
            'sales_growth'      => $revenueGrowth,
            'active_auctions'   => $activeAuctions,
            'auctions_growth'   => $auctionsGrowth,
            'active_users'      => $totalUsers,
            'users_growth'      => $usersGrowth,
            'pending_approvals' => $pendingListings + $pendingSellerCount,
            'pending_listings'  => $pendingListings,
            'pending_sellers'   => $pendingSellerCount,
        ];

        // Chart: active auctions per day for last 7 days
        $chartData = [];
        $chartLabels = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = $now->copy()->subDays($i);
            $chartLabels[] = $day->locale('fa')->dayName;
            // Count auctions that were active on this day
            $chartData[] = Listing::where('status', 'active')
                ->whereDate('created_at', '<=', $day->toDateString())
                ->whereDate('ends_at', '>=', $day->toDateString())
                ->count();
        }

        // Pending sellers
        $pendingSellers = User::where('seller_status', 'pending')
            ->with('store')
            ->orderBy('seller_requested_at', 'desc')
            ->take(4)
            ->get();

        // Recent listings
        $recentListings = Listing::with(['seller.store', 'images'])
            ->latest()
            ->paginate(10);

        return view('admin.dashboard', compact(
            'stats', 'pendingSellers', 'recentListings', 'chartData', 'chartLabels'
        ));
    }

    /**
     * Release all pending deposits for completed listings
     */
    public function releaseAllPendingDeposits()
    {
        $walletService = app(\App\Services\WalletService::class);

        // Find all completed listings with unreleased deposits
        $pendingParticipations = \App\Models\AuctionParticipation::whereIn('deposit_status', ['paid', 'frozen'])
            ->whereHas('listing', fn($q) => $q->whereIn('status', ['completed', 'ended', 'failed']))
            ->with(['user', 'listing'])
            ->get();

        $released = [];
        $errors = [];

        foreach ($pendingParticipations as $participation) {
            if (!$participation->user || !$participation->listing) continue;

            try {
                $depositAmt = $participation->deposit_amount > 0
                    ? $participation->deposit_amount
                    : ($participation->listing->required_deposit ?? 0);

                if ($depositAmt > 0) {
                    $walletService->releaseDeposit(
                        $participation->user,
                        $depositAmt,
                        $participation->listing
                    );
                }
                $participation->update(['deposit_status' => 'released']);
                $released[] = [
                    'user_id'    => $participation->user_id,
                    'email'      => $participation->user->email,
                    'listing_id' => $participation->listing_id,
                    'amount'     => $depositAmt,
                ];
            } catch (\Exception $e) {
                $errors[] = "user {$participation->user_id} listing {$participation->listing_id}: " . $e->getMessage();
            }
        }

        return response()->json([
            'success'  => true,
            'released' => $released,
            'errors'   => $errors,
            'total'    => count($released),
        ]);
    }

    public function debugListing(int $listingId)
    {
        // Check categories with is_active status
        $cats = \Illuminate\Support\Facades\DB::table('categories')
            ->whereIn('id', [79, 82])
            ->get(['id', 'name', 'is_active', 'parent_id']);
        
        // Activate all inactive categories
        $activated = \Illuminate\Support\Facades\DB::table('categories')
            ->where('is_active', 0)
            ->update(['is_active' => 1]);

        return response()->json([
            'categories_before' => $cats,
            'activated_count'   => $activated,
            'message'           => 'All inactive categories have been activated',
        ]);
    }

    public function checkSettings()
    {
        // Also fix cancellation_penalty_site_percentage to match forfeit_to_site_percentage
        $forfeitPct = (float) \App\Models\SiteSetting::get('forfeit_to_site_percentage', 100);
        \App\Models\SiteSetting::set('cancellation_penalty_site_percentage', $forfeitPct, 'decimal');

        $keys = [
            'cancellation_penalty_site_percentage',
            'forfeit_to_site_percentage',
            'order_cancellation_penalty_type',
            'order_cancellation_penalty_value',
            'commission_percentage',
            'commission_payer',
        ];

        $settings = [];
        foreach ($keys as $key) {
            $settings[$key] = \App\Models\SiteSetting::get($key, 'NOT SET');
        }

        return response()->json([
            'settings' => $settings,
            'fixed' => 'cancellation_penalty_site_percentage synced to forfeit_to_site_percentage = ' . $forfeitPct,
        ]);
    }

    /**
     * Fix penalty split for a specific order (transfer seller's share from site wallet)
     */
    public function fixPenaltySplit(string $orderNumber, int $sellerPct = 0)
    {
        try {
            // If sellerPct not provided, read from settings
            if ($sellerPct === 0) {
                $sitePercentage = (float) \App\Models\SiteSetting::get('cancellation_penalty_site_percentage', 100);
                $sellerPct = (int)(100 - $sitePercentage);
            }

            if ($sellerPct <= 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'سهم فروشنده 0 است. مقدار را در URL مشخص کنید: /fix-penalty-split/' . $orderNumber . '/20',
                    'current_site_pct' => \App\Models\SiteSetting::get('cancellation_penalty_site_percentage', 100),
                ]);
            }

            $order = \App\Models\Order::where('order_number', $orderNumber)
                ->with('seller')
                ->firstOrFail();

            $siteUser = User::getSiteAccount();
            $siteWallet = $siteUser->wallet;

            $sellerPercentage = $sellerPct;
            $penaltyTx = \App\Models\WalletTransaction::where('wallet_id', $siteWallet->id)
                ->where('type', 'order_cancellation_penalty_revenue')
                ->where('description', 'like', '%' . $orderNumber . '%')
                ->first();

            if (!$penaltyTx) {
                return response()->json(['success' => false, 'message' => 'تراکنش جریمه یافت نشد']);
            }

            // Check if seller share already paid
            $sellerSharePaid = \App\Models\WalletTransaction::where('wallet_id', '!=', $siteWallet->id)
                ->where('type', 'deposit')
                ->where('description', 'like', '%سهم فروشنده از جریمه%' . $orderNumber . '%')
                ->exists();

            if ($sellerSharePaid) {
                return response()->json(['success' => false, 'message' => 'سهم فروشنده قبلاً پرداخت شده']);
            }

            $totalPenalty = $penaltyTx->amount;
            $sellerAmount = (int) ($totalPenalty * $sellerPercentage / 100);

            // Deduct from site wallet
            $siteWallet->balance = max(0, $siteWallet->balance - $sellerAmount);
            $siteWallet->save();

            // Add to seller wallet
            $sellerWallet = \App\Models\Wallet::where('user_id', $order->seller_id)->first();
            if ($sellerWallet) {
                $sellerWallet->balance += $sellerAmount;
                $sellerWallet->save();

                \App\Models\WalletTransaction::create([
                    'wallet_id'      => $sellerWallet->id,
                    'user_id'        => $order->seller_id,
                    'type'           => 'deposit',
                    'amount'         => $sellerAmount,
                    'final_amount'   => $sellerAmount,
                    'balance_before' => $sellerWallet->balance - $sellerAmount,
                    'balance_after'  => $sellerWallet->balance,
                    'frozen_before'  => $sellerWallet->frozen,
                    'frozen_after'   => $sellerWallet->frozen,
                    'reference_type' => \App\Models\Order::class,
                    'reference_id'   => $order->id,
                    'status'         => 'completed',
                    'description'    => sprintf('سهم فروشنده از جریمه لغو سفارش #%s (اصلاح دستی)', $orderNumber),
                ]);
            }

            return response()->json([
                'success'          => true,
                'order_number'     => $orderNumber,
                'total_penalty'    => $totalPenalty,
                'seller_share'     => $sellerAmount,
                'seller_percentage' => $sellerPercentage,
                'site_new_balance' => $siteWallet->fresh()->balance,
            ]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    /**
     * Fix penalty revenue that went to wrong wallet (admin user instead of site account)
     */
    public function fixPenaltyRevenue()
    {
        try {
            $siteUser = User::getOrCreateSiteAccount();
            $siteWallet = $siteUser->wallet;

            // Find all penalty revenue transactions NOT in site wallet
            $wrongTransactions = \App\Models\WalletTransaction::where('type', 'order_cancellation_penalty_revenue')
                ->where('wallet_id', '!=', $siteWallet->id)
                ->get();

            $moved = [];
            foreach ($wrongTransactions as $tx) {
                // Move amount from wrong wallet to site wallet
                $wrongWallet = \App\Models\Wallet::find($tx->wallet_id);
                if ($wrongWallet) {
                    // Deduct from wrong wallet
                    $wrongWallet->balance = max(0, $wrongWallet->balance - $tx->amount);
                    $wrongWallet->save();
                }

                // Add to site wallet
                $siteWallet->balance += $tx->amount;
                $siteWallet->save();

                // Update transaction to point to site wallet
                $tx->wallet_id = $siteWallet->id;
                $tx->user_id   = $siteUser->id;
                $tx->save();

                $moved[] = [
                    'tx_id'       => $tx->id,
                    'amount'      => $tx->amount,
                    'description' => $tx->description,
                ];
            }

            $siteUser->refresh();

            return response()->json([
                'success'          => true,
                'moved_count'      => count($moved),
                'moved'            => $moved,
                'site_new_balance' => $siteUser->wallet->balance,
            ]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    /**
     * Fix unreleased deposits for a listing (after buy-now purchase)
     */
    public function fixUnreleasedDeposits(int $listingId)
    {
        try {
            $listing = \App\Models\Listing::findOrFail($listingId);
            $walletService = app(\App\Services\WalletService::class);

            $participations = \App\Models\AuctionParticipation::where('listing_id', $listingId)
                ->where('deposit_status', 'paid')
                ->with('user')
                ->get();

            $released = [];
            foreach ($participations as $participation) {
                if ($participation->user && $participation->deposit_amount > 0) {
                    $walletService->releaseDeposit(
                        $participation->user,
                        $participation->deposit_amount,
                        $listing
                    );
                    $participation->update(['deposit_status' => 'released']);
                    $released[] = [
                        'user_id'   => $participation->user_id,
                        'email'     => $participation->user->email,
                        'amount'    => $participation->deposit_amount,
                    ];
                }
            }

            return response()->json([
                'success'  => true,
                'listing'  => $listing->title,
                'released' => $released,
            ]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    /**
     * Fix missing commission for an order
     */
    public function fixMissingCommission(string $orderNumber)
    {
        try {
            $order = \App\Models\Order::where('order_number', $orderNumber)
                ->with(['items.listing', 'buyer', 'seller'])
                ->firstOrFail();

            $siteUser = User::getOrCreateSiteAccount();
            $siteWallet = $siteUser->wallet;

            // Check if commission already paid to site wallet
            $alreadyPaid = \App\Models\WalletTransaction::where('wallet_id', $siteWallet->id)
                ->where('description', 'like', '%' . $orderNumber . '%')
                ->exists();

            if ($alreadyPaid) {
                return response()->json([
                    'success' => false,
                    'message' => 'کمیسیون این سفارش قبلاً پرداخت شده است',
                ]);
            }

            $orderItem = $order->items()->first();
            $listing = $orderItem?->listing;
            $commissionService = app(\App\Services\CommissionService::class);
            $walletService = app(\App\Services\WalletService::class);

            $commission = $commissionService->calculateCommission($order->subtotal ?? $order->total, $listing?->category_id);

            // Deposit commission to site wallet
            $walletService->addFunds(
                $siteUser,
                $commission,
                sprintf('کمیسیون سفارش #%s (اصلاح دستی)', $orderNumber)
            );

            $siteUser->refresh();

            return response()->json([
                'success'          => true,
                'order_number'     => $orderNumber,
                'order_total'      => $order->total,
                'commission_paid'  => $commission,
                'site_new_balance' => $siteUser->wallet->balance,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function createSiteWallet()
    {
        try {
            // Run migration manually without artisan (to avoid conflicts)
            $migrateOutput = 'manual';
            
            // Add is_site_account column if not exists
            if (!\Illuminate\Support\Facades\Schema::hasColumn('users', 'is_site_account')) {
                \Illuminate\Support\Facades\DB::statement('ALTER TABLE users ADD COLUMN is_site_account TINYINT(1) NOT NULL DEFAULT 0 AFTER role');
                $migrateOutput .= ' | added is_site_account column';
            }
            
            // Add cancellation_penalty_site_percentage setting ONLY if not exists
            $exists = \Illuminate\Support\Facades\DB::table('site_settings')
                ->where('key', 'cancellation_penalty_site_percentage')
                ->exists();
            if (!$exists) {
                \Illuminate\Support\Facades\DB::table('site_settings')->insert(
                    ['key' => 'cancellation_penalty_site_percentage', 'value' => '100', 'type' => 'decimal']
                );
                $migrateOutput .= ' | added cancellation_penalty_site_percentage setting';
            } else {
                $migrateOutput .= ' | cancellation_penalty_site_percentage already exists';
            }
            
            // Mark migration as run to avoid future conflicts
            \Illuminate\Support\Facades\DB::table('migrations')->updateOrInsert(
                ['migration' => '2026_04_28_000001_add_is_site_account_to_users_and_ensure_wallets'],
                ['batch' => \Illuminate\Support\Facades\DB::table('migrations')->max('batch') + 1]
            );

            // Get or create site account
            $siteUser = User::getOrCreateSiteAccount();
            $siteUser->refresh();

            // Ensure all users have wallets
            $usersWithoutWallet = User::whereDoesntHave('wallet')->get();
            $walletsCreated = 0;
            foreach ($usersWithoutWallet as $user) {
                \App\Models\Wallet::create(['user_id' => $user->id, 'balance' => 0, 'frozen' => 0]);
                $walletsCreated++;
            }

            // All wallets info
            $wallets = \App\Models\Wallet::with('user')->get()->map(fn($w) => [
                'wallet_id'       => $w->id,
                'user_id'         => $w->user_id,
                'email'           => $w->user?->email,
                'is_site_account' => $w->user?->is_site_account,
                'balance'         => $w->balance,
            ]);

            // All wallet transactions
            $transactions = \App\Models\WalletTransaction::orderBy('created_at', 'desc')
                ->limit(20)
                ->get()
                ->map(fn($t) => [
                    'id'          => $t->id,
                    'wallet_id'   => $t->wallet_id,
                    'type'        => $t->type,
                    'amount'      => $t->amount,
                    'description' => $t->description,
                    'created_at'  => $t->created_at,
                ]);

            // Order info
            $order = \App\Models\Order::where('order_number', 'ORD-69F07F1B5DD2C')->first();

            return response()->json([
                'success'          => true,
                'migrate_output'   => $migrateOutput,
                'site_user_id'     => $siteUser->id,
                'site_wallet_id'   => $siteUser->wallet?->id,
                'site_balance'     => $siteUser->wallet?->balance,
                'wallets_created'  => $walletsCreated,
                'all_wallets'      => $wallets,
                'recent_transactions' => $transactions,
                'order'            => $order ? [
                    'id'                  => $order->id,
                    'status'              => $order->status,
                    'total'               => $order->total,
                    'payment_released_at' => $order->payment_released_at,
                ] : null,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);
        }
    }
}
