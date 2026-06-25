<?php

namespace App\Services;

use App\Models\WalletTransaction;
use App\Models\AuctionParticipation;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WithdrawalRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class AccountingService
{
    // ─── Section 1: Financial Summary ───

    public function getFinancialSummary(): array
    {
        $siteWallet = $this->getSiteWallet();

        // Total platform turnover (all gateway payments)
        $totalTurnover = WalletTransaction::where('type', 'deposit')
            ->where('status', 'completed')
            ->whereNull('reference_type')
            ->sum('amount');

        // Also add payment gateway deposits
        $totalTurnover += WalletTransaction::where('type', 'deposit')
            ->where('status', 'completed')
            ->whereNotNull('reference_type')
            ->where('description', 'NOT LIKE', '%کمیسیون%')
            ->where('description', 'NOT LIKE', '%سهم سایت%')
            ->where('description', 'NOT LIKE', '%ضبط%')
            ->where('description', 'NOT LIKE', '%جریمه%')
            ->sum('amount');

        // Real company revenue
        $commissionIncome = $this->getTotalCommissionIncome();
        $forfeitedDeposits = $this->getTotalForfeitedDeposits();
        $penaltyIncome = $this->getTotalPenaltyIncome();
        $realRevenue = $commissionIncome + $forfeitedDeposits + $penaltyIncome;

        // Total platform debt to users
        $userWalletBalance = Wallet::whereHas('user', fn($q) => $q->where('is_site_account', false))
            ->sum('balance');
        $activeDeposits = AuctionParticipation::whereIn('deposit_status', ['paid', 'frozen'])
            ->sum('deposit_amount');
        $sellerUnsettled = $this->getSellerUnsettledShare();
        $pendingWithdrawals = WithdrawalRequest::where('status', 'approved')->sum('amount');

        // Gateway fees
        $gatewayFees = WalletTransaction::where('type', 'gateway_fee')
            ->sum('amount');

        return [
            'total_turnover' => $totalTurnover,
            'real_revenue' => $realRevenue,
            'commission_income' => $commissionIncome,
            'forfeited_deposits' => $forfeitedDeposits,
            'penalty_income' => $penaltyIncome,
            'total_debt_to_users' => $userWalletBalance + $activeDeposits + $sellerUnsettled + $pendingWithdrawals,
            'user_wallet_balance' => $userWalletBalance,
            'active_deposits' => $activeDeposits,
            'seller_unsettled' => $sellerUnsettled,
            'pending_withdrawals' => $pendingWithdrawals,
            'gateway_fees' => $gatewayFees,
        ];
    }

    // ─── Section 2: Company Revenue ───

    public function getCompanyRevenue(?Carbon $start = null, ?Carbon $end = null): array
    {
        $siteWalletId = $this->getSiteWalletId();
        if (!$siteWalletId) return $this->emptyRevenue();

        $baseQuery = WalletTransaction::where('wallet_id', $siteWalletId)
            ->where('status', 'completed');

        // Auction commission
        $auctionCommission = (clone $baseQuery)
            ->where('type', 'credit')
            ->where('description', 'LIKE', '%کمیسیون%')
            ->when($start && $end, fn($q) => $q->whereBetween('created_at', [$start, $end]))
            ->sum('amount');

        // Buy-now commission
        $buyNowCommission = (clone $baseQuery)
            ->where('type', 'deposit')
            ->where('description', 'LIKE', '%کمیسیون%')
            ->where('description', 'LIKE', '%خرید فوری%')
            ->when($start && $end, fn($q) => $q->whereBetween('created_at', [$start, $end]))
            ->sum('amount');

        // Forfeited deposits
        $forfeited = (clone $baseQuery)
            ->where(function($q) {
                $q->where('type', 'order_cancellation_penalty_revenue')
                  ->orWhere(function($q2) {
                      $q2->where('type', 'deposit')
                         ->where(function($q3) {
                             $q3->where('description', 'LIKE', '%سهم سایت از سپرده ضبط شده%')
                                ->orWhere('description', 'LIKE', '%کارمزد بازنده مزایده%')
                                ->orWhere('description', 'LIKE', '%ضبط سپرده%');
                         });
                  });
            })
            ->when($start && $end, fn($q) => $q->whereBetween('created_at', [$start, $end]))
            ->sum('amount');

        // Penalties
        $penalties = (clone $baseQuery)
            ->where('type', 'order_cancellation_penalty_revenue')
            ->when($start && $end, fn($q) => $q->whereBetween('created_at', [$start, $end]))
            ->sum('amount');

        $total = $auctionCommission + $buyNowCommission + $forfeited;

        // Period breakdown
        $today = (clone $baseQuery)->where('created_at', '>=', Carbon::today());
        $todayRevenue = $today->where(function($q) {
            $q->where('type', 'credit')->where('description', 'LIKE', '%کمیسیون%')
              ->orWhere('type', 'order_cancellation_penalty_revenue')
              ->orWhere(function($q2) {
                  $q2->where('type', 'deposit')
                     ->where(function($q3) {
                         $q3->where('description', 'LIKE', '%سهم سایت از سپرده ضبط شده%')
                            ->orWhere('description', 'LIKE', '%کارمزد بازنده مزایده%')
                            ->orWhere('description', 'LIKE', '%ضبط سپرده%')
                            ->orWhere('description', 'LIKE', '%جریمه%');
                     });
              });
        })->sum('amount');

        $weekRevenue = (clone $baseQuery)
            ->where('created_at', '>=', Carbon::today()->startOfWeek())
            ->where(function($q) {
                $q->where('type', 'credit')->where('description', 'LIKE', '%کمیسیون%')
                  ->orWhere('type', 'order_cancellation_penalty_revenue')
                  ->orWhere(function($q2) {
                      $q2->where('type', 'deposit')
                         ->where(function($q3) {
                             $q3->where('description', 'LIKE', '%سهم سایت از سپرده ضبط شده%')
                                ->orWhere('description', 'LIKE', '%کارمزد بازنده مزایده%')
                                ->orWhere('description', 'LIKE', '%ضبط سپرده%')
                                ->orWhere('description', 'LIKE', '%جریمه%');
                         });
                  });
            })->sum('amount');

        $monthRevenue = (clone $baseQuery)
            ->where('created_at', '>=', Carbon::today()->startOfMonth())
            ->where(function($q) {
                $q->where('type', 'credit')->where('description', 'LIKE', '%کمیسیون%')
                  ->orWhere('type', 'order_cancellation_penalty_revenue')
                  ->orWhere(function($q2) {
                      $q2->where('type', 'deposit')
                         ->where(function($q3) {
                             $q3->where('description', 'LIKE', '%سهم سایت از سپرده ضبط شده%')
                                ->orWhere('description', 'LIKE', '%کارمزد بازنده مزایده%')
                                ->orWhere('description', 'LIKE', '%ضبط سپرده%')
                                ->orWhere('description', 'LIKE', '%جریمه%');
                         });
                  });
            })->sum('amount');

        $allTimeRevenue = (clone $baseQuery)
            ->where(function($q) {
                $q->where('type', 'credit')->where('description', 'LIKE', '%کمیسیون%')
                  ->orWhere('type', 'order_cancellation_penalty_revenue')
                  ->orWhere(function($q2) {
                      $q2->where('type', 'deposit')
                         ->where(function($q3) {
                             $q3->where('description', 'LIKE', '%سهم سایت از سپرده ضبط شده%')
                                ->orWhere('description', 'LIKE', '%کارمزد بازنده مزایده%')
                                ->orWhere('description', 'LIKE', '%ضبط سپرده%')
                                ->orWhere('description', 'LIKE', '%جریمه%');
                         });
                  });
            })->sum('amount');

        return [
            'auction_commission' => $auctionCommission,
            'buy_now_commission' => $buyNowCommission,
            'forfeited_deposits' => $forfeited,
            'penalties' => $penalties,
            'total' => $total,
            'today' => $todayRevenue,
            'this_week' => $weekRevenue,
            'this_month' => $monthRevenue,
            'all_time' => $allTimeRevenue,
        ];
    }

    // ─── Section 3: User Trust Funds ───

    public function getUserTrustFunds(): array
    {
        $userWalletBalance = Wallet::whereHas('user', fn($q) => $q->where('is_site_account', false))
            ->sum('balance');

        $activeDeposits = AuctionParticipation::whereIn('deposit_status', ['paid', 'frozen'])
            ->sum('deposit_amount');

        $releasedNotWithdrawn = AuctionParticipation::where('deposit_status', 'released')
            ->sum('deposit_amount');

        $sellerUnsettled = $this->getSellerUnsettledShare();

        $pendingWithdrawals = WithdrawalRequest::whereIn('status', ['pending', 'approved'])->sum('amount');

        return [
            'user_wallet_balance' => $userWalletBalance,
            'active_deposits' => $activeDeposits,
            'released_not_withdrawn' => $releasedNotWithdrawn,
            'seller_unsettled' => $sellerUnsettled,
            'pending_withdrawals' => $pendingWithdrawals,
            'total' => $userWalletBalance + $activeDeposits + $releasedNotWithdrawn + $sellerUnsettled + $pendingWithdrawals,
        ];
    }

    // ─── Section 4: Auction Deposits Report ───

    public function getDepositsReport(?string $status = null, ?int $perPage = 20)
    {
        $query = AuctionParticipation::with(['user', 'listing'])
            ->orderBy('created_at', 'desc');

        if ($status) {
            $query->where('deposit_status', $status);
        }

        return $query->paginate($perPage);
    }

    public function getDepositStats(): array
    {
        return [
            'active_count' => AuctionParticipation::whereIn('deposit_status', ['paid', 'frozen'])->count(),
            'active_amount' => AuctionParticipation::whereIn('deposit_status', ['paid', 'frozen'])->sum('deposit_amount'),
            'forfeited_count' => AuctionParticipation::where('deposit_status', 'forfeited')->count(),
            'forfeited_amount' => AuctionParticipation::where('deposit_status', 'forfeited')->sum('deposit_amount'),
            'released_count' => AuctionParticipation::where('deposit_status', 'released')->count(),
            'released_amount' => AuctionParticipation::where('deposit_status', 'released')->sum('deposit_amount'),
            'applied_count' => AuctionParticipation::where('deposit_status', 'applied')->count(),
            'applied_amount' => AuctionParticipation::where('deposit_status', 'applied')->sum('deposit_amount'),
        ];
    }

    // ─── Section 5: Orders Report ───

    public function getOrdersReport(?string $status = null, ?int $perPage = 20)
    {
        $query = Order::with(['buyer', 'seller', 'items'])
            ->orderBy('created_at', 'desc');

        if ($status) {
            $query->where('status', $status);
        }

        return $query->paginate($perPage);
    }

    public function getOrderStats(): array
    {
        $totalOrders = Order::count();
        $gmv = Order::whereIn('status', ['paid', 'processing', 'shipped', 'delivered', 'completed'])->sum('total');
        $avgAmount = $totalOrders > 0 ? $gmv / max(1, Order::whereIn('status', ['paid', 'processing', 'shipped', 'delivered', 'completed'])->count()) : 0;
        $totalCommission = $this->getTotalCommissionIncome();

        return [
            'total_orders' => $totalOrders,
            'gmv' => $gmv,
            'average_amount' => $avgAmount,
            'total_commission' => $totalCommission,
        ];
    }

    // ─── Section 6: Seller Settlements ───

    public function getWithdrawalsReport(?string $status = null, ?int $perPage = 20)
    {
        $query = WithdrawalRequest::with('user')
            ->orderBy('created_at', 'desc');

        if ($status) {
            $query->where('status', $status);
        }

        return $query->paginate($perPage);
    }

    public function getWithdrawalStats(): array
    {
        return [
            'total_settled' => WithdrawalRequest::where('status', 'approved')->sum('amount'),
            'total_pending' => WithdrawalRequest::whereIn('status', ['pending'])->sum('amount'),
            'open_requests' => WithdrawalRequest::where('status', 'pending')->count(),
        ];
    }

    // ─── Section 7: Financial Transactions ───

    public function getTransactionsReport(array $filters = [], ?int $perPage = 20)
    {
        $query = WalletTransaction::with('wallet.user')
            ->orderBy('created_at', 'desc');

        if (!empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }
        if (!empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }
        if (!empty($filters['start_date'])) {
            $query->where('created_at', '>=', $filters['start_date']);
        }
        if (!empty($filters['end_date'])) {
            $query->where('created_at', '<=', $filters['end_date']);
        }
        if (!empty($filters['reference_id'])) {
            $query->where('reference_id', $filters['reference_id']);
        }

        return $query->paginate($perPage);
    }

    public function getTransactionTypes(): array
    {
        return [
            'deposit' => 'شارژ کیف پول',
            'withdrawal' => 'برداشت از کیف پول',
            'freeze_deposit' => 'مسدودسازی سپرده',
            'release_deposit' => 'آزادسازی سپرده',
            'deduct_frozen' => 'کسر از مسدودی',
            'credit' => 'کمیسیون',
            'order_cancellation_penalty' => 'جریمه لغو سفارش',
            'order_cancellation_penalty_revenue' => 'درآمد جریمه',
            'unfreeze_refund' => 'بازگشت وجه',
            'gateway_fee' => 'کارمزد درگاه',
        ];
    }

    // ─── Section 8: Escrow Funds ───

    public function getEscrowFunds(): array
    {
        $userWallets = Wallet::whereHas('user', fn($q) => $q->where('is_site_account', false))
            ->sum('balance');

        $activeDeposits = AuctionParticipation::whereIn('deposit_status', ['paid', 'frozen'])
            ->sum('deposit_amount');

        $sellerDebt = $this->getSellerUnsettledShare();

        $pendingWithdrawals = WithdrawalRequest::whereIn('status', ['pending', 'approved'])->sum('amount');

        return [
            'user_wallets' => $userWallets,
            'active_deposits' => $activeDeposits,
            'seller_debt' => $sellerDebt,
            'pending_withdrawals' => $pendingWithdrawals,
            'total' => $userWallets + $activeDeposits + $sellerDebt + $pendingWithdrawals,
        ];
    }

    // ─── Section 9: Exports ───

    public function exportTransactions(array $filters = [], string $format = 'csv'): string
    {
        $query = WalletTransaction::with('wallet.user')->orderBy('created_at', 'desc');

        if (!empty($filters['type'])) $query->where('type', $filters['type']);
        if (!empty($filters['user_id'])) $query->where('user_id', $filters['user_id']);
        if (!empty($filters['start_date'])) $query->where('created_at', '>=', $filters['start_date']);
        if (!empty($filters['end_date'])) $query->where('created_at', '<=', $filters['end_date']);

        $transactions = $query->limit(10000)->get();
        $typeLabels = $this->getTransactionTypes();

        $bom = "\xEF\xBB\xBF";
        $csv = $bom . "شناسه,کاربر,نوع تراکنش,مبلغ,موجودی قبل,موجودی بعد,مرجع,تاریخ\n";

        foreach ($transactions as $t) {
            $csv .= sprintf(
                "%d,%s,%s,%s,%s,%s,%s,%s\n",
                $t->id,
                $t->wallet->user->name ?? '-',
                $typeLabels[$t->type] ?? $t->type,
                number_format($t->amount),
                number_format($t->balance_before ?? 0),
                number_format($t->balance_after ?? 0),
                $t->reference_id ?? '-',
                $t->created_at ? \Morilog\Jalali\Jalalian::fromCarbon($t->created_at)->format('Y/m/d H:i') : '-'
            );
        }

        return $csv;
    }

    public function exportOrders(?string $status = null): string
    {
        $query = Order::with(['buyer', 'seller'])->orderBy('created_at', 'desc');
        if ($status) $query->where('status', $status);
        $orders = $query->limit(10000)->get();

        $statusLabels = [
            'pending' => 'در انتظار پرداخت',
            'paid' => 'پرداخت شده',
            'processing' => 'در حال پردازش',
            'shipped' => 'ارسال شده',
            'delivered' => 'تحویل داده شده',
            'completed' => 'تکمیل شده',
            'cancelled' => 'لغو شده',
        ];

        $bom = "\xEF\xBB\xBF";
        $csv = $bom . "شناسه سفارش,خریدار,فروشنده,مبلغ کل,سهم فروشنده,وضعیت,تاریخ\n";

        foreach ($orders as $o) {
            $sellerShare = $o->total;
            $csv .= sprintf(
                "%s,%s,%s,%s,%s,%s,%s\n",
                $o->order_number,
                $o->buyer->name ?? '-',
                $o->seller->name ?? '-',
                number_format($o->total),
                number_format($sellerShare),
                $statusLabels[$o->status] ?? $o->status,
                $o->created_at ? \Morilog\Jalali\Jalalian::fromCarbon($o->created_at)->format('Y/m/d H:i') : '-'
            );
        }

        return $csv;
    }

    public function exportDeposits(?string $status = null): string
    {
        $query = AuctionParticipation::with(['user', 'listing'])->orderBy('created_at', 'desc');
        if ($status) $query->where('deposit_status', $status);
        $deposits = $query->limit(10000)->get();

        $statusLabels = [
            'paid' => 'پرداخت شده',
            'frozen' => 'مسدود',
            'released' => 'آزاد شده',
            'forfeited' => 'ضبط شده',
            'applied' => 'تبدیل به پرداخت',
        ];

        $bom = "\xEF\xBB\xBF";
        $csv = $bom . "شناسه مزایده,کاربر,مبلغ سپرده,وضعیت,تاریخ\n";

        foreach ($deposits as $d) {
            $csv .= sprintf(
                "%s,%s,%s,%s,%s\n",
                $d->listing->title ?? '-',
                $d->user->name ?? '-',
                number_format($d->deposit_amount),
                $statusLabels[$d->deposit_status] ?? $d->deposit_status,
                $d->created_at ? \Morilog\Jalali\Jalalian::fromCarbon($d->created_at)->format('Y/m/d H:i') : '-'
            );
        }

        return $csv;
    }

    public function exportWithdrawals(?string $status = null): string
    {
        $query = WithdrawalRequest::with('user')->orderBy('created_at', 'desc');
        if ($status) $query->where('status', $status);
        $withdrawals = $query->limit(10000)->get();

        $statusLabels = [
            'pending' => 'در انتظار بررسی',
            'approved' => 'تأیید شده',
            'rejected' => 'رد شده',
        ];

        $bom = "\xEF\xBB\xBF";
        $csv = $bom . "شناسه,فروشنده,مبلغ,شماره شبا,وضعیت,تاریخ\n";

        foreach ($withdrawals as $w) {
            $csv .= sprintf(
                "%d,%s,%s,%s,%s,%s\n",
                $w->id,
                $w->user->name ?? '-',
                number_format($w->amount),
                $w->sheba_number ?? '-',
                $statusLabels[$w->status] ?? $w->status,
                $w->created_at ? \Morilog\Jalali\Jalalian::fromCarbon($w->created_at)->format('Y/m/d H:i') : '-'
            );
        }

        return $csv;
    }

    public function exportRevenue(): string
    {
        $revenue = $this->getCompanyRevenue();

        $bom = "\xEF\xBB\xBF";
        $csv = $bom . "نوع درآمد,مبلغ (تومان)\n";
        $csv .= sprintf("کمیسیون مزایده,%s\n", number_format($revenue['auction_commission']));
        $csv .= sprintf("کمیسیون خرید فوری,%s\n", number_format($revenue['buy_now_commission']));
        $csv .= sprintf("ضبط سپرده,%s\n", number_format($revenue['forfeited_deposits']));
        $csv .= sprintf("جریمه‌ها,%s\n", number_format($revenue['penalties']));
        $csv .= sprintf("کل,%s\n", number_format($revenue['total']));
        $csv .= "\n";
        $csv .= "دوره زمانی,مبلغ (تومان)\n";
        $csv .= sprintf("امروز,%s\n", number_format($revenue['today']));
        $csv .= sprintf("این هفته,%s\n", number_format($revenue['this_week']));
        $csv .= sprintf("این ماه,%s\n", number_format($revenue['this_month']));
        $csv .= sprintf("کل,%s\n", number_format($revenue['all_time']));

        return $csv;
    }

    // ─── Section 10: Financial Log ───

    public function getFinancialLogs(?int $perPage = 20)
    {
        if (!Schema::hasTable('financial_logs')) {
            return collect([]);
        }

        return DB::table('financial_logs')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    // ─── Helpers ───

    protected function getSiteWallet(): ?Wallet
    {
        $siteUser = User::getSiteAccount();
        return $siteUser?->wallet;
    }

    protected function getSiteWalletId(): ?int
    {
        return $this->getSiteWallet()?->id;
    }

    protected function getTotalCommissionIncome(): int
    {
        $siteWalletId = $this->getSiteWalletId();
        if (!$siteWalletId) return 0;

        return WalletTransaction::where('wallet_id', $siteWalletId)
            ->where('status', 'completed')
            ->where(function($q) {
                $q->where(function($q2) {
                    $q2->where('type', 'credit')->where('description', 'LIKE', '%کمیسیون%');
                })->orWhere(function($q2) {
                    $q2->where('type', 'deposit')
                       ->where('description', 'LIKE', '%کمیسیون%');
                });
            })
            ->sum('amount');
    }

    protected function getTotalForfeitedDeposits(): int
    {
        $siteWalletId = $this->getSiteWalletId();
        if (!$siteWalletId) return 0;

        return WalletTransaction::where('wallet_id', $siteWalletId)
            ->where('status', 'completed')
            ->where(function($q) {
                $q->where('type', 'deposit')
                   ->where(function($q2) {
                       $q2->where('description', 'LIKE', '%سهم سایت از سپرده ضبط شده%')
                          ->orWhere('description', 'LIKE', '%کارمزد بازنده مزایده%')
                          ->orWhere('description', 'LIKE', '%ضبط سپرده%');
                   });
            })
            ->sum('amount');
    }

    protected function getTotalPenaltyIncome(): int
    {
        $siteWalletId = $this->getSiteWalletId();
        if (!$siteWalletId) return 0;

        return WalletTransaction::where('wallet_id', $siteWalletId)
            ->where('status', 'completed')
            ->where('type', 'order_cancellation_penalty_revenue')
            ->sum('amount');
    }

    protected function getSellerUnsettledShare(): int
    {
        // Sellers' wallet balances that haven't been withdrawn
        return Wallet::whereHas('user', fn($q) => $q->where('role', 'seller'))
            ->sum('balance');
    }

    protected function emptyRevenue(): array
    {
        return [
            'auction_commission' => 0,
            'buy_now_commission' => 0,
            'forfeited_deposits' => 0,
            'penalties' => 0,
            'total' => 0,
            'today' => 0,
            'this_week' => 0,
            'this_month' => 0,
            'all_time' => 0,
        ];
    }
}
