<?php

namespace App\Services;

use App\Models\Reward;
use App\Models\Alert;
use Illuminate\Support\Facades\DB;

class RewardService
{
    public function addReward(User $user, float $amount): void
    {
        $cycle = getCurrentCycle();
        $reward = Reward::firstOrCreate([
            'user_id' => $user->id,
            'cycle'   => $cycle
        ]);

        if ($reward->amount >= 10) {
            return;
        }

        $newAmount = min($reward->amount + $amount, 10.00);
        $reward->update(['amount' => $newAmount]);

        // eligibility check
        if ($newAmount >= 10) {
            $rank = Reward::where('cycle', $cycle)
                ->where('amount', '>=', 10)
                ->orderBy('updated_at')
                ->count();

            if ($rank <= 50) {
                $reward->update(['eligible' => true]);
            } else {
                $reward->update(['eligible' => false]);
            }
        }
    }
}

