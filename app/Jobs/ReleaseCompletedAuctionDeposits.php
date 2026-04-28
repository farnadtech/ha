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
        // Only release deposits for:
        // 1. 'completed' listings (buy-now winner) - release ALL participants
        // 2. 'failed' listings - release ALL participants
        // 3. 'ended' listings - release LOSERS only (not the winner who still needs to pay)
        // NOTE: 'ended' winner's deposit status is 'applied' not 'paid', so they won't be touched

        $pending = AuctionParticipation::whereIn('deposit_status', ['paid', 'frozen'])
            ->whereHas('listing', function ($q) {
                $q->whereIn('status', ['completed', 'failed'])
                  ->orWhere(function ($q2) {
                      // For 'ended' listings, only release non-winners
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

            // Double-check: don't release winner's deposit for 'ended' listings
            $listing = $participation->listing;
            if ($listing->status === 'ended' && $listing->current_winner_id === $participation->user_id) {
                continue;
            }

            try {
                $depositAmt = $participation->deposit_amount > 0
                    ? $participation->deposit_amount
                    : ($listing->required_deposit ?? 0);

                if ($depositAmt > 0) {
                    $walletService->releaseDeposit(
                        $participation->user,
                        $depositAmt,
                        $listing
                    );
                }

                $participation->update(['deposit_status' => 'released']);
                Log::info("ReleaseCompletedAuctionDeposits: Released deposit for user {$participation->user_id} on listing {$participation->listing_id}, amount: {$depositAmt}");

            } catch (\Exception $e) {
                Log::error("ReleaseCompletedAuctionDeposits: Failed for user {$participation->user_id} listing {$participation->listing_id}: " . $e->getMessage());
            }
        }
    }
}
