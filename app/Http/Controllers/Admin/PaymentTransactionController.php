<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WalletTransaction;
use App\Models\PaymentGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentTransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = WalletTransaction::with(['wallet.user'])
            ->where('type', 'deposit')
            ->whereNotNull('gateway')
            ->orderBy('created_at', 'desc');

        // فیلتر بر اساس وضعیت
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // فیلتر بر اساس درگاه
        if ($request->filled('gateway')) {
            $query->where('gateway', $request->gateway);
        }

        // فیلتر بر اساس تاریخ
        if ($request->filled('from_date')) {
            $fromDate = $this->parseJalaliDate($request->from_date);
            if ($fromDate) $query->whereDate('created_at', '>=', $fromDate);
        }
        if ($request->filled('to_date')) {
            $toDate = $this->parseJalaliDate($request->to_date);
            if ($toDate) $query->whereDate('created_at', '<=', $toDate);
        }

        // جستجو بر اساس کاربر یا شناسه تراکنش
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('transaction_id', 'like', "%{$search}%")
                  ->orWhere('reference_id', 'like', "%{$search}%")
                  ->orWhereHas('wallet.user', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                  });
            });
        }

        $transactions = $query->paginate(20);

        // آمار کلی
        $stats = $this->getStats($request);

        // لیست درگاه‌ها برای فیلتر
        $gateways = PaymentGateway::all();

        return view('admin.payment-transactions.index', compact('transactions', 'stats', 'gateways'));
    }

    public function export(Request $request)
    {
        $query = WalletTransaction::with(['wallet.user'])
            ->where('type', 'deposit')
            ->whereNotNull('gateway')
            ->orderBy('created_at', 'desc');

        // اعمال فیلترها
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('gateway')) {
            $query->where('gateway', $request->gateway);
        }
        if ($request->filled('from_date')) {
            $fromDate = $this->parseJalaliDate($request->from_date);
            if ($fromDate) $query->whereDate('created_at', '>=', $fromDate);
        }
        if ($request->filled('to_date')) {
            $toDate = $this->parseJalaliDate($request->to_date);
            if ($toDate) $query->whereDate('created_at', '<=', $toDate);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('transaction_id', 'like', "%{$search}%")
                  ->orWhere('reference_id', 'like', "%{$search}%")
                  ->orWhereHas('wallet.user', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                  });
            });
        }

        $transactions = $query->get();

        $filename = 'payment-transactions-' . now()->format('Y-m-d-His') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function() use ($transactions) {
            $file = fopen('php://output', 'w');
            
            // BOM برای پشتیبانی از UTF-8 در Excel
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // هدر جدول
            fputcsv($file, [
                'شناسه',
                'نام کاربر',
                'موبایل',
                'مبلغ واریز به کیف پول (تومان)',
                'مالیات (تومان)',
                'مبلغ پرداخت شده (تومان)',
                'درگاه',
                'شناسه تراکنش',
                'کد پیگیری',
                'وضعیت',
                'تاریخ شمسی',
                'تاریخ میلادی',
            ]);

            // داده‌ها
            foreach ($transactions as $transaction) {
                $jalaliDate = $transaction->created_at
                    ? \Morilog\Jalali\Jalalian::fromCarbon($transaction->created_at)->format('Y/m/d H:i')
                    : '-';

                fputcsv($file, [
                    $transaction->id,
                    $transaction->wallet->user->name,
                    $transaction->wallet->user->phone,
                    number_format($transaction->amount),
                    number_format($transaction->tax_amount),
                    number_format($transaction->final_amount),
                    $transaction->gateway,
                    $transaction->transaction_id ?? '-',
                    $transaction->reference_id ?? '-',
                    $this->getStatusLabel($transaction->status),
                    $jalaliDate,
                    $transaction->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function show($id)
    {
        $transaction = WalletTransaction::with(['wallet.user'])->findOrFail($id);
        
        return view('admin.payment-transactions.show', compact('transaction'));
    }

    private function getStats(Request $request)
    {
        $query = WalletTransaction::where('type', 'deposit')
            ->whereNotNull('gateway');

        // اعمال فیلترهای تاریخ
        if ($request->filled('from_date')) {
            $fromDate = $this->parseJalaliDate($request->from_date);
            if ($fromDate) $query->whereDate('created_at', '>=', $fromDate);
        }
        if ($request->filled('to_date')) {
            $toDate = $this->parseJalaliDate($request->to_date);
            if ($toDate) $query->whereDate('created_at', '<=', $toDate);
        }

        return [
            'total_transactions' => (clone $query)->count(),
            'completed_transactions' => (clone $query)->where('status', 'completed')->count(),
            'pending_transactions' => (clone $query)->where('status', 'pending')->count(),
            'failed_transactions' => (clone $query)->where('status', 'failed')->count(),
            'total_amount' => (clone $query)->where('status', 'completed')->sum('amount'),
            'total_tax' => (clone $query)->where('status', 'completed')->sum('tax_amount'),
            'total_final_amount' => (clone $query)->where('status', 'completed')->sum('final_amount'),
            'gateway_stats' => (clone $query)->where('status', 'completed')
                ->select('gateway', DB::raw('count(*) as count'), DB::raw('sum(amount) as total'))
                ->groupBy('gateway')
                ->get(),
        ];
    }

    // تبدیل تاریخ شمسی (1404/02/07) یا میلادی (2025-04-27) به میلادی
    private function parseJalaliDate(?string $date): ?string
    {
        if (!$date) return null;

        // اگر میلادی بود (YYYY-MM-DD) همونطور برگردون
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return $date;
        }

        // شمسی: 1404/02/07
        if (preg_match('/^(\d{4})\/(\d{2})\/(\d{2})/', $date, $m)) {
            try {
                return \Morilog\Jalali\Jalalian::fromFormat('Y/m/d', "{$m[1]}/{$m[2]}/{$m[3]}")
                    ->toCarbon()
                    ->format('Y-m-d');
            } catch (\Exception $e) {
                return null;
            }
        }

        return null;
    }

    private function getStatusLabel($status)
    {
        return match($status) {
            'completed' => 'موفق',
            'pending' => 'در انتظار',
            'failed' => 'ناموفق',
            default => $status,
        };
    }
}
