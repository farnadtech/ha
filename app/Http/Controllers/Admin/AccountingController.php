<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AccountingService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AccountingController extends Controller
{
    public function __construct(
        protected AccountingService $accountingService
    ) {}

    /**
     * Main accounting dashboard page
     */
    public function index(Request $request)
    {
        $summary = $this->accountingService->getFinancialSummary();
        $revenue = $this->accountingService->getCompanyRevenue();
        $trustFunds = $this->accountingService->getUserTrustFunds();
        $depositStats = $this->accountingService->getDepositStats();
        $orderStats = $this->accountingService->getOrderStats();
        $withdrawalStats = $this->accountingService->getWithdrawalStats();
        $escrowFunds = $this->accountingService->getEscrowFunds();
        $transactionTypes = $this->accountingService->getTransactionTypes();

        // Deposits table
        $deposits = $this->accountingService->getDepositsReport(
            $request->input('deposit_status'),
            10
        );

        // Orders table
        $orders = $this->accountingService->getOrdersReport(
            $request->input('order_status'),
            10
        );

        // Withdrawals table
        $withdrawals = $this->accountingService->getWithdrawalsReport(
            $request->input('withdrawal_status'),
            10
        );

        // Transactions table with filters
        $transactions = $this->accountingService->getTransactionsReport([
            'type' => $request->input('transaction_type'),
            'user_id' => $request->input('transaction_user_id'),
            'start_date' => $request->input('transaction_start_date'),
            'end_date' => $request->input('transaction_end_date'),
            'reference_id' => $request->input('transaction_reference_id'),
        ], 15);

        // Financial logs
        $financialLogs = $this->accountingService->getFinancialLogs(10);

        return view('admin.accounting.index', compact(
            'summary',
            'revenue',
            'trustFunds',
            'depositStats',
            'orderStats',
            'withdrawalStats',
            'escrowFunds',
            'transactionTypes',
            'deposits',
            'orders',
            'withdrawals',
            'transactions',
            'financialLogs'
        ));
    }

    /**
     * Export reports
     */
    public function export(Request $request)
    {
        $type = $request->input('type', 'transactions');
        $format = $request->input('format', 'csv');

        $content = match ($type) {
            'transactions' => $this->accountingService->exportTransactions([
                'type' => $request->input('transaction_type'),
                'user_id' => $request->input('transaction_user_id'),
                'start_date' => $request->input('transaction_start_date'),
                'end_date' => $request->input('transaction_end_date'),
            ]),
            'orders' => $this->accountingService->exportOrders($request->input('order_status')),
            'deposits' => $this->accountingService->exportDeposits($request->input('deposit_status')),
            'withdrawals' => $this->accountingService->exportWithdrawals($request->input('withdrawal_status')),
            'revenue' => $this->accountingService->exportRevenue(),
            default => '',
        };

        $filename = sprintf('accounting-%s-%s.csv', $type, now()->format('Y-m-d-His'));

        return response($content)
            ->header('Content-Type', 'text/csv; charset=UTF-8')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"")
            ->header('Content-Transfer-Encoding', 'binary');
    }
}
