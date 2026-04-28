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
        // For 'ended' listings, only release non-winners (winner's deposit is 'applied' not 'paid')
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

            // Check if wallet already has no frozen amount for this user
            // (means it was already released by createOrderFromBuyNow but deposit_status wasn't updated)
            $wallet = $participation->user->wallet;
            if (!$wallet) {
                $participation->update(['deposit_status' => 'released']);
                continue;
            }

            try {
                $depositAmt = $participation->deposit_amount > 0
                    ? $participation->deposit_amount
                    : ($listing->required_deposit ?? 0);

                if ($depositAmt > 0 && $wallet->frozen >= $depositAmt) {
                    $walletService->releaseDeposit(
                        $participation->user,
                        $depositAmt,
                        $listing
                    );
                    Log::info("ReleaseCompletedAuctionDeposits: Released deposit for user {$participation->user_id} on listing {$participation->listing_id}, amount: {$depositAmt}");
                } else {
                    // Frozen is less than deposit - already released, just update status
                    Log::info("ReleaseCompletedAuctionDeposits: Deposit already released for user {$participation->user_id} on listing {$participation->listing_id}, just updating status");
                }

                $participation->update(['deposit_status' => 'released']);

            } catch (\Exception $e) {
                Log::error("ReleaseCompletedAuctionDeposits: Failed for user {$participation->user_id} listing {$participation->listing_id}: " . $e->getMessage());
            }
        }
    }
}
