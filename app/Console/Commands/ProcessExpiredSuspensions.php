<?php

namespace App\Console\Commands;

use App\Models\AuctionParticipation;
use App\Models\Bid;
use App\Models\Listing;
use App\Models\Notification;
use App\Models\SiteSetting;
use App\Services\WalletService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProcessExpiredSuspensions extends Command
{
    protected $signature = 'auction:process-expired-suspensions';
    protected $description = 'Reset suspended listings that were not fixed within 24 hours';

    public function __construct(protected WalletService $walletService)
    {
        parent::__construct();
    }

    public function handle(): void
    {
        // خواندن مهلت از تنظیمات (پیش‌فرض ۲۴ ساعت)
        $graceHours = (int)\App\Models\SiteSetting::get('suspension_grace_hours', 24);

        // پیدا کردن حراجی‌های تعلیق‌شده‌ای که مهلت گذشته و هنوز suspended هستند
        $expiredSuspensions = Listing::where('status', 'suspended')
            ->whereNotNull('suspended_at')
            ->where('suspended_at', '<=', now()->subHours($graceHours))
            ->get();

        foreach ($expiredSuspensions as $listing) {
            try {
                DB::transaction(function () use ($listing) {
                    // آزاد کردن سپرده همه شرکت‌کنندگان
                    $participations = AuctionParticipation::where('listing_id', $listing->id)
                        ->where('deposit_status', 'paid')
                        ->get();

                    foreach ($participations as $participation) {
                        try {
                            $this->walletService->releaseDeposit(
                                $participation->user,
                                $participation->deposit_amount,
                                $listing
                            );
                            $participation->update(['deposit_status' => 'released']);

                            // اطلاع‌رسانی به شرکت‌کننده
                            Notification::create([
                                'user_id'  => $participation->user_id,
                                'type'     => 'deposit_released',
                                'title'    => 'سپرده شما آزاد شد',
                                'message'  => sprintf('سپرده حراجی "%s" به دلیل تعلیق و عدم اصلاح در موعد مقرر آزاد شد.', $listing->title),
                                'icon'     => 'account_balance_wallet',
                                'color'    => 'green',
                                'link'     => route('wallet.show'),
                                'is_read'  => false,
                            ]);
                        } catch (\Exception $e) {
                            Log::error("Failed to release deposit for participation {$participation->id}: " . $e->getMessage());
                        }
                    }

                    // حذف همه پیشنهادها
                    Bid::where('listing_id', $listing->id)->delete();

                    // ریست کردن حراجی به حالت اولیه
                    $listing->update([
                        'status'              => 'pending',
                        'current_price'       => $listing->starting_price,
                        'current_winner_id'   => null,
                        'highest_bidder_id'   => null,
                        'finalization_deadline' => null,
                        'approved_at'         => null,
                        'suspended_at'        => null,
                    ]);

                    // اطلاع‌رسانی به فروشنده
                    Notification::create([
                        'user_id'  => $listing->seller_id,
                        'type'     => 'listing_reset',
                        'title'    => 'حراجی شما ریست شد',
                        'message'  => sprintf('حراجی "%s" به دلیل عدم اصلاح در ۲۴ ساعت، ریست شد. تمام پیشنهادها و سپرده‌ها آزاد شدند. برای فعال‌سازی مجدد باید آگهی را ویرایش و ارسال کنید.', $listing->title),
                        'icon'     => 'restart_alt',
                        'color'    => 'orange',
                        'link'     => route('listings.edit', $listing),
                        'is_read'  => false,
                    ]);
                });

                $this->info("Reset listing #{$listing->id}: {$listing->title}");
                Log::info("Expired suspension reset for listing #{$listing->id}");
            } catch (\Exception $e) {
                Log::error("Failed to process expired suspension for listing #{$listing->id}: " . $e->getMessage());
            }
        }
    }
}
