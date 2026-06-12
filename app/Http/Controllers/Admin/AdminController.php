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

        $jalaliNow    = \Morilog\Jalali\Jalalian::fromCarbon($now);
        $jYear        = $jalaliNow->getYear();
        $jMonth       = $jalaliNow->getMonth();

        $monthAgo = \Morilog\Jalali\Jalalian::fromFormat('Y/m/d', sprintf('%d/%02d/01', $jYear, $jMonth))
            ->toCarbon()->startOfDay();

        if ($jMonth === 1) {
            $prevJYear  = $jYear - 1;
            $prevJMonth = 12;
        } else {
            $prevJYear  = $jYear;
            $prevJMonth = $jMonth - 1;
        }
        $prevMonthDays = $prevJMonth <= 6 ? 31 : ($prevJMonth <= 11 ? 30 : (\Morilog\Jalali\Jalalian::isLeapYear($prevJYear) ? 30 : 29));

        $twoMonthsAgo = \Morilog\Jalali\Jalalian::fromFormat('Y/m/d', sprintf('%d/%02d/01', $prevJYear, $prevJMonth))
            ->toCarbon()->startOfDay();
        $prevMonthEnd = \Morilog\Jalali\Jalalian::fromFormat('Y/m/d', sprintf('%d/%02d/%02d', $prevJYear, $prevJMonth, $prevMonthDays))
            ->toCarbon()->endOfDay();

        $weekAgo     = $now->copy()->subDays(7);
        $twoWeeksAgo = $now->copy()->subDays(14);

        $siteUser = User::getSiteAccount();
        $siteWalletId = $siteUser?->wallet?->id;

        if ($siteWalletId) {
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

        $activeAuctions = Listing::where('status', 'active')->count();
        $activeAuctionsLastWeek = Listing::where('status', 'active')->where('created_at', '>=', $weekAgo)->count();
        $activeAuctionsPrevWeek = Listing::where('status', 'active')->whereBetween('created_at', [$twoWeeksAgo, $weekAgo])->count();
        $auctionsGrowth = $activeAuctionsPrevWeek > 0
            ? round((($activeAuctionsLastWeek - $activeAuctionsPrevWeek) / $activeAuctionsPrevWeek) * 100)
            : ($activeAuctionsLastWeek > 0 ? 100 : 0);

        $totalUsers = User::whereNotIn('role', ['admin', 'staff'])->count();
        $usersThisMonth = User::whereNotIn('role', ['admin', 'staff'])->where('created_at', '>=', $monthAgo)->count();
        $usersPrevMonth = User::whereNotIn('role', ['admin', 'staff'])->whereBetween('created_at', [$twoMonthsAgo, $monthAgo])->count();
        $usersGrowth = $usersPrevMonth > 0
            ? round((($usersThisMonth - $usersPrevMonth) / $usersPrevMonth) * 100)
            : ($usersThisMonth > 0 ? 100 : 0);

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

        $chartData = [];
        $chartLabels = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = $now->copy()->subDays($i);
            $chartLabels[] = $day->locale('fa')->dayName;
            $chartData[] = Listing::where('status', 'active')
                ->whereDate('created_at', '<=', $day->toDateString())
                ->whereDate('ends_at', '>=', $day->toDateString())
                ->count();
        }

        $pendingSellers = User::where('seller_status', 'pending')
            ->with('store')
            ->orderBy('seller_requested_at', 'desc')
            ->take(4)
            ->get();

        $recentListings = Listing::with(['seller.store', 'images'])
            ->latest()
            ->paginate(10);

        return view('admin.dashboard', compact(
            'stats', 'pendingSellers', 'recentListings', 'chartData', 'chartLabels'
        ));
    }

    public function releaseAllPendingDeposits()
    {
        $walletService = app(\App\Services\WalletService::class);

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
}
