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
        $monthAgo = $now->copy()->startOfMonth();
        $twoMonthsAgo = $now->copy()->subMonth()->startOfMonth();
        $prevMonthEnd = $now->copy()->subMonth()->endOfMonth();
        $weekAgo = $now->copy()->subDays(7);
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

        // Pending approvals
        $pendingListings = Listing::where('status', 'pending')->count();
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
     * Temporary method to create site wallet - remove after use
     */
    public function createSiteWallet()
    {
        try {
            // Run the migration
            \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
            $migrateOutput = \Illuminate\Support\Facades\Artisan::output();

            $siteUser = User::getSiteAccount();
            
            if (!$siteUser) {
                $siteUser = User::getOrCreateSiteAccount();
            }
            
            // Ensure all users have wallets
            $usersWithoutWallet = User::whereDoesntHave('wallet')->get();
            $walletsCreated = 0;
            foreach ($usersWithoutWallet as $user) {
                \App\Models\Wallet::create([
                    'user_id' => $user->id,
                    'balance' => 0,
                    'frozen'  => 0,
                ]);
                $walletsCreated++;
            }
            
            return response()->json([
                'success'         => true,
                'message'         => 'عملیات با موفقیت انجام شد',
                'site_user_id'    => $siteUser->id,
                'wallet_id'       => $siteUser->wallet?->id,
                'balance'         => $siteUser->wallet?->balance,
                'wallets_created' => $walletsCreated,
                'migrate_output'  => $migrateOutput,
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطا: ' . $e->getMessage()
            ]);
        }
    }
}
