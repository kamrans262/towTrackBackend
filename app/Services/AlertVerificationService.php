<?php

namespace App\Services;

use App\Models\User;
use App\Models\Alert;
use App\Models\UserLocation;
use App\Models\Reward;
use Illuminate\Support\Facades\DB;
use App\Services\RewardService;


class AlertVerificationService
{
    // public function __construct(protected RewardService $rewardService) {}

    /**
     * Recalculate verification state based on upvotes & photo rule.
     * Rules:
     *  - With photo: >=1 upvote (by others) => verified
     *  - Without photo: >=2 upvotes (by others) => verified
     */
    public function recalculate(Alert $alert, $user_id): array
    {
        return DB::transaction(function () use ($alert,$user_id) {
            $upvotes = $alert->verifications()->where('vote_type','upvote')
                ->where('user_id', '<>', $alert->user_id)
                ->count();

            $downvotes = $alert->verifications()->where('vote_type','downvote')
                ->where('user_id', '<>', $alert->user_id)
                ->count();

            $threshold = $alert->hasPhoto() ? 1 : 2;
            $rewardAction = null;

            if ($alert->status !== 'verified' && $upvotes >= $threshold) {
                $this->markVerified($alert);
            }

            if ($alert->hasPhoto()) {
                if ($upvotes === 1) {
                    $this->addReward($alert->user, 0.50);
                }
            } elseif($upvotes === 2) {
                $this->addReward($alert->user, 0.50);
            }


            $this->updateUserLevel($alert->user_id);

            return [
                'status' => $alert->fresh()->status,
                'upvotes' => $upvotes,
                'downvotes' => $downvotes,
                'reward_action' => $rewardAction,
            ];
        });
    }

    /**
     * Admin forced verification.
     */
    public function forceVerify(Alert $alert): array
    {
        return DB::transaction(function () use ($alert) {
            $rewardAction = null;
            if ($alert->status !== 'verified') {
                $alert->update(['status' => 'verified','verified' => 1,'upvotes' => $alert->upvotes + 1]);
            }

            return [
                'status' => $alert->fresh()->status,
                'reward_action' => $rewardAction
            ];
        });
    }

    private function updateUserLevel($user_id)
    {
        $user = User::find($user_id);

        if ($user) {
            $count = $user->verifiedAlerts()->count() ?? 0;

            if ($count >= 60) {
                $user->verified_level = "Community Hero"; // 60+
                $user->level = 6;
            } elseif ($count >= 30) {
                $user->verified_level = "Community Guardian"; // 30+
                $user->level = 5;
            } elseif ($count >= 15) {
                $user->verified_level = "Community Advocate"; // 15+
                $user->level = 4;
            } elseif ($count >= 10) {
                $user->verified_level = "Community Helper"; // 10+
                $user->level = 3;
            }elseif ($count >= 5) {
                $user->verified_level = "Community Watcher"; // 5+
                $user->level = 2;
            } elseif ($count >= 1) {
                $user->verified_level = "New WHIZ"; // 1+
                $user->level = 1;
            }else {
                $user->verified_level = null; // <1 => blank
            }

            $user->total_verified_count = $count;
            $user->save();
        }

    }

    protected function markVerified(Alert $alert)
    {
        $alert->update(['status' => 'verified']);
    }

    public function addReward($user, $amount)
    {
        $cycle = getCurrentCycle();

        $reward = Reward::updateOrCreate(
            [
                'user_id' => $user->id,
                'cycle'   => $cycle,
            ],
            [
                'type'    => 'inbound',
            ]
        );

        // If the user is already at the cap, no need to update the amount or rank
        if ($reward->amount >= 10) {
            return;
        }

        // Calculate the new amount, capping it at 10.00
        $newAmount = min($reward->amount + $amount, 10.00);

        // Check if the user *just* became eligible (i.e., newAmount is 10)
        $justBecameEligible = ($newAmount >= 10);

        // Update the reward amount
        $reward->update(['amount' => $newAmount]);
        // The previous update call refreshes $reward->updated_at, which is crucial for ranking

        // Eligibility and Ranking Logic
        if ($justBecameEligible) {
            // Find the rank using the database: count how many users became eligible (updated_at <= current user)
            $rank = Reward::where('cycle', $cycle)
                ->where('amount', '>=', 10)
                ->where('updated_at', '<=', $reward->updated_at)
                ->count();

            // Update the rank and eligibility flag in a single call
            $reward->update([
                'rank'     => $rank,
                'eligible' => ($rank <= 50)
            ]);
        }
    }

    // public function addReward($user,$amount)
    // {
    //     $cycle = getCurrentCycle();
    //     $reward = Reward::updateOrCreate([
    //         'user_id' => $user->id,
    //         'cycle'   => $cycle
    //     ]);

    //     if ($reward->amount >= 10) {
    //         return;
    //     }

    //     $newAmount = min($reward->amount + $amount, 10.00);
    //     $reward->update(['amount' => $newAmount]);

    //     // eligibility check
    //     if ($newAmount >= 10) {
    //         $rank = Reward::where('cycle', $cycle)
    //             ->where('amount', '>=', 10)
    //             ->orderBy('updated_at')
    //             ->count();

    //         if ($rank <= 50) {
    //             $reward->update(['eligible' => true]);
    //         } else {
    //             $reward->update(['eligible' => false]);
    //         }
    //     }
    // }


    public function getNearbyUsers($latitude, $longitude, $radius = 1.6)
    {
        $user = auth()->user();
        return UserLocation::select('user_id', 'latitude', 'longitude')
            ->where('user_id','!=',$user->id)
            ->selectRaw(
                "(6371 * acos(cos(radians(?)) * cos(radians(latitude))
                * cos(radians(longitude) - radians(?))
                + sin(radians(?)) * sin(radians(latitude)))) AS distance",
                [$latitude, $longitude, $latitude]
            )
            ->having('distance', '<=', $radius)
            ->get();
    }

}
