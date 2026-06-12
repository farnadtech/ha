<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Traits\CsvExportTrait;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    use CsvExportTrait;
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index(Request $request)
    {
        $query = User::with(['store', 'wallet'])->where('is_site_account', false);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filter by role
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->whereNotNull('email_verified_at');
            } else {
                $query->whereNull('email_verified_at');
            }
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->load([
            'store', 
            'wallet', 
            'listings' => function($query) {
                $query->latest()->take(5);
            }, 
            'bids', 
            'orders' => function($query) {
                $query->latest()->take(5);
            }
        ]);

        $stats = [
            'total_listings' => $user->listings()->count(),
            'active_listings' => $user->listings()->where('status', 'active')->count(),
            'total_bids' => $user->bids()->count(),
            'won_auctions' => 0, // Fixed: removed invalid query
            'total_orders' => $user->orders()->count(),
            'total_spent' => $user->orders()->sum('total') ?? 0,
        ];

        return view('admin.users.show', compact('user', 'stats'));
    }

    public function suspend(User $user)
    {
        $user->update(['status' => 'suspended']);
        
        return response()->json(['success' => true]);
    }

    public function activate(User $user)
    {
        $user->update(['status' => 'active']);
        
        return response()->json(['success' => true]);
    }

    public function verifyEmail(User $user)
    {
        $user->update(['email_verified_at' => now()]);
        
        return response()->json(['success' => true]);
    }

    /**
     * Adjust user wallet balance
     */
    public function adjustWallet(Request $request, User $user)
    {
        $request->validate([
            'amount' => 'required|numeric',
            'type' => 'required|in:add,subtract',
            'description' => 'required|string|max:500'
        ]);

        $amount = abs($request->amount);
        
        if ($request->type === 'subtract') {
            $amount = -$amount;
        }

        // Get or create wallet
        $wallet = $user->wallet;
        if (!$wallet) {
            $wallet = $user->wallet()->create(['balance' => 0]);
        }

        // Check if balance is sufficient for subtraction
        if ($amount < 0 && $wallet->balance < abs($amount)) {
            return redirect()
                ->back()
                ->withErrors(['amount' => 'موجودی کیف پول کافی نیست.']);
        }

        // Store balance before update
        $balanceBefore = $wallet->balance;

        // Update balance
        $wallet->balance += $amount;
        $wallet->save();

        // Create transaction record
        $wallet->transactions()->create([
            'user_id' => $user->id,
            'type' => $amount > 0 ? 'deposit' : 'withdrawal',
            'amount' => abs($amount),
            'final_amount' => abs($amount),
            'balance_before' => $balanceBefore,
            'balance_after' => $wallet->balance,
            'frozen_before' => $wallet->frozen ?? 0,
            'frozen_after' => $wallet->frozen ?? 0,
            'description' => $request->description,
            'status' => 'completed'
        ]);

        return redirect()
            ->route('admin.users.show', $user)
            ->with('success', 'موجودی کیف پول با موفقیت به‌روزرسانی شد.');
    }

    /**
     * حذف کاربر به همراه تمام داده‌های وابسته
     */
    public function destroy(User $user)
    {
        // جلوگیری از حذف ادمین یا حساب سایت
        if ($user->is_site_account || $user->isAdmin()) {
            return response()->json(['success' => false, 'message' => 'این حساب قابل حذف نیست.'], 403);
        }

        // حذف تمام داده‌های وابسته به ترتیب صحیح
        \App\Models\WalletTransaction::where('user_id', $user->id)->delete();
        \App\Models\Wallet::where('user_id', $user->id)->delete();
        \App\Models\Notification::where('user_id', $user->id)->delete();

        // حذف کاربر (cascade در دیتابیس بقیه را پاک می‌کند)
        $user->delete();

        return response()->json(['success' => true, 'message' => 'کاربر با موفقیت حذف شد.']);
    }

    public function changePassword(Request $request, User $user)    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ], [
            'password.required' => 'رمز عبور الزامی است.',
            'password.min' => 'رمز عبور باید حداقل ۸ کاراکتر باشد.',
            'password.confirmed' => 'تکرار رمز عبور مطابقت ندارد.',
        ]);

        $user->update([
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
        ]);

        return redirect()
            ->route('admin.users.show', $user)
            ->with('success', 'رمز عبور کاربر با موفقیت تغییر یافت.');
    }

    public function export(Request $request)
    {
        $roleLabels = ['admin' => 'مدیر', 'staff' => 'کارمند', 'seller' => 'فروشنده', 'buyer' => 'خریدار'];
        $query = User::query()->where('is_site_account', false);
        if ($request->filled('role')) $query->where('role', $request->role);
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) => $q->where('name', 'like', "%$s%")->orWhere('email', 'like', "%$s%")->orWhere('phone', 'like', "%$s%"));
        }
        $users = $query->orderBy('created_at', 'desc')->get();

        $rows = $users->map(fn($u) => [
            $u->id, $u->name, $u->email, $u->phone ?? '',
            $roleLabels[$u->role] ?? $u->role,
            ($u->email_verified_at || $u->phone_verified_at) ? 'احراز شده' : 'احراز نشده',
            $this->jalali($u->created_at),
        ]);

        return $this->csvResponse('users-' . date('Y-m-d') . '.csv', [
            'شناسه', 'نام', 'ایمیل', 'تلفن', 'نقش', 'وضعیت', 'تاریخ ثبت',
        ], $rows);
    }
}
