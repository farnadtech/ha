<?php

namespace App\Jobs;

use App\Models\AuctionParticipation;
use App\Models\Bid;
use App\Models\Listing;
use App\Models\Notification;
use App\Models\SiteSetting;
use App\Services\WalletService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProcessExpiredSuspensions implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(WalletService $walletService): void
    {
        $graceHours = (int) SiteSetting::get('suspension_grace_hours', 24);

        $expired = Listing::where('status', 'suspended')
            ->whereNotNull('suspended_at')
            ->where('suspended_at', '<=', now()->subHours($graceHours))
            ->get();

        Log::info('ProcessExpiredSuspensions: Found ' . $expired->count() . ' expired suspensions');

        foreach ($expired as $listing) {
            try {
                DB::transaction(function () use ($listing, $walletService) {
                    // آزاد کردن سپرده همه شرکت‌کنندگان
                    $participations = AuctionParticipation::where('listing_id', $listing->id)
                        ->where('deposit_status', 'paid')
                        ->get();

                    foreach ($participations as $participation) {
                        try {
                            $walletService->releaseDeposit(
                                $participation->user,
                                $participation->deposit_amount,
                                $listing
                            );
                            $participation->update(['deposit_status' => 'released']);

                            Notification::create([
                                'user_id' => $participation->user_id,
                                'type'    => 'deposit_released',
                                'title'   => 'سپرده شما آزاد شد',
                                'message' => sprintf('سپرده حراجی "%s" به دلیل تعلیق و عدم اصلاح در موعد مقرر آزاد شد.', $listing->title),
                                'icon'    => 'account_balance_wallet',
                                'color'   => 'green',
                                'link'    => route('wallet.show'),
                                'is_read' => false,
                            ]);
                        } catch (\Exception $e) {
                            Log::error("Failed to release deposit for participation {$participation->id}: " . $e->getMessage());
                        }
                    }

                    // حذف همه پیشنهادها
                    Bid::where('listing_id', $listing->id)->delete();

                    // حراجی به حالت failed قفل میشه - دیگه قابل ویرایش نیست
                    $listing->update([
                        'status'           => 'failed',
                        'approved_at'      => null,
                        'suspended_at'     => null,
                        'current_winner_id' => null,
                        'highest_bidder_id' => null,
                        'finalization_deadline' => null,
                    ]);

                    // اطلاع‌رسانی به فروشنده
                    Notification::create([
                        'user_id' => $listing->seller_id,
                        'type'    => 'listing_failed',
                        'title'   => 'حراجی شما ناموفق شد',
                        'message' => sprintf('حراجی "%s" به دلیل عدم اصلاح در مهلت مقرر ناموفق اعلام شد. تمام سپرده‌های شرکت‌کنندگان آزاد شدند.', $listing->title),
                        'icon'    => 'cancel',
                        'color'   => 'red',
                        'link'    => route('listings.show', $listing),
                        'is_read' => false,
                    ]);
                });

                Log::info("Expired suspension processed for listing #{$listing->id}: marked as failed");
            } catch (\Exception $e) {
                Log::error("Failed to process expired suspension for listing #{$listing->id}: " . $e->getMessage());
            }
        }
    }
}
