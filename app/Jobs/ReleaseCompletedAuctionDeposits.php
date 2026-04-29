<?php

namespace App\Jobs;

use App\Models\AuctionParticipation;
use App\Services\WalletService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ReleaseCompletedAuctionDeposits implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(WalletService $walletService): void
    {
        // Find unreleased deposits for completed/failed listings
        $pending = AuctionParticipation::whereIn('deposit_status', ['paid', 'frozen'])
            ->whereHas('listing', function ($q) {
                $q->whereIn('status', ['completed', 'failed'])
                  ->orWhere(function ($q2) {
                      $q2->where('status', 'ended')
                         ->whereColumn('auction_participations.user_id', '!=', 'listings.current_winner_id');
                  });
            })
            ->with(['user', 'listing'])
            ->get();

        if ($pending->isEmpty()) {
            return;
        }

        Log::info('ReleaseCompletedAuctionDeposits: Found ' . $pending->count() . ' unreleased deposits');

        foreach ($pending as $participation) {
            if (!$participation->user || !$participation->listing) {
                continue;
            }

            $listing = $participation->listing;

            // Safety check: never release winner's deposit for 'ended' listings
            if ($listing->status === 'ended' && $listing->current_winner_id === $participation->user_id) {
                continue;
            }

            try {
                \Illuminate\Support\Facades\DB::transaction(function () use ($participation, $listing, $walletService) {
                    // با lockForUpdate مطمئن میشیم race condition نداریم
                    $fresh = AuctionParticipation::where('id', $participation->id)
                        ->lockForUpdate()
                        ->first();

                    // اگه در این فاصله توسط OrderService آزاد شده، skip کن
                    if (!$fresh || !in_array($fresh->deposit_status, ['paid', 'frozen'])) {
                        return;
                    }

                    $wallet = $participation->user->wallet;
                    if (!$wallet) {
                        $fresh->update(['deposit_status' => 'released']);
                        return;
                    }

                    $depositAmt = $fresh->deposit_amount > 0
                        ? $fresh->deposit_amount
                        : ($listing->required_deposit ?? 0);

                    // اول status رو آپدیت کن تا دوباره پیکاپ نشه
                    $fresh->update(['deposit_status' => 'released']);

                    if ($depositAmt > 0 && $wallet->frozen >= $depositAmt) {
                        $walletService->releaseDeposit(
                            $participation->user,
                            $depositAmt,
                            $listing
                        );
                        Log::info("ReleaseCompletedAuctionDeposits: Released deposit for user {$participation->user_id} on listing {$participation->listing_id}, amount: {$depositAmt}");
                    } else {
                        Log::info("ReleaseCompletedAuctionDeposits: Deposit already released for user {$participation->user_id} on listing {$participation->listing_id}");
                    }
                });

            } catch (\Exception $e) {
                Log::error("ReleaseCompletedAuctionDeposits: Failed for user {$participation->user_id} listing {$participation->listing_id}: " . $e->getMessage());
            }
        }
    }
}
