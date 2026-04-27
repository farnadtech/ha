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
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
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
            ->orderBy('created_at', 'desc');

        // اعمال فیلترها
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('gateway')) {
            $query->where('gateway', $request->gateway);
        }
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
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
                'مبلغ (تومان)',
                'مالیات (تومان)',
                'مبلغ نهایی (تومان)',
                'درگاه',
                'شناسه تراکنش',
                'کد پیگیری',
                'وضعیت',
                'تاریخ',
            ]);

            // داده‌ها
            foreach ($transactions as $transaction) {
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
        $query = WalletTransaction::where('type', 'deposit');

        // اعمال فیلترهای تاریخ
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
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
