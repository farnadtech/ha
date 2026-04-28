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
        // Find all unreleased deposits for completed/ended/failed listings
        $pending = AuctionParticipation::whereIn('deposit_status', ['paid', 'frozen'])
            ->whereHas('listing', fn($q) => $q->whereIn('status', ['completed', 'ended', 'failed']))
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

            try {
                $depositAmt = $participation->deposit_amount > 0
                    ? $participation->deposit_amount
                    : ($participation->listing->required_deposit ?? 0);

                if ($depositAmt > 0) {
                    $walletService->releaseDeposit(
                        $participation->user,
                        $depositAmt,
                        $participation->listing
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
