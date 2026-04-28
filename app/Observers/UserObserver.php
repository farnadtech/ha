<?php

namespace App\Observers;

use App\Models\User;
use App\Models\Wallet;

class UserObserver
{
    /**
     * Automatically create a wallet when a new user is created
     */
    public function created(User $user): void
    {
        if (!$user->wallet) {
            Wallet::create([
                'user_id' => $user->id,
                'balance' => 0,
                'frozen'  => 0,
            ]);
        }
    }
}
