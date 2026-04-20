<?php

namespace App\Services;

use App\Models\Intern;
use App\Models\RankReward;
use App\Models\RankRewardClaim;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;

class RankRewardService
{
    protected $rankOrder = ['E', 'D', 'C', 'B', 'A', 'S'];

    /**
     * Check for rewards when an intern ranks up.
     */
    public function checkAndGrantRewards(Intern $intern, string $oldRank, string $newRank)
    {
        $oldIndex = array_search($oldRank, $this->rankOrder);
        $newIndex = array_search($newRank, $this->rankOrder);

        if ($newIndex <= $oldIndex) {
            return;
        }

        // Get all ranks reached in this jump (e.g., E -> C should check D and C)
        $targetRanks = array_slice($this->rankOrder, $oldIndex + 1, $newIndex - $oldIndex);

        foreach ($targetRanks as $rank) {
            $this->processRewardsForRank($intern, $rank);
        }
    }

    /**
     * Process rewards for a specific rank.
     */
    public function processRewardsForRank(Intern $intern, string $rank)
    {
        $rewards = RankReward::where('rank_name', $rank)->where('is_active', true)->get();

        foreach ($rewards as $reward) {
            // Check if already exists (avoids double granting if rank fluctuates)
            $exists = RankRewardClaim::where('intern_id', $intern->id)
                ->where('rank_reward_id', $reward->id)
                ->exists();

            if ($exists) continue;

            if ($reward->reward_type === 'money') {
                $this->grantMoneyReward($intern, $reward);
            } else {
                $this->makeItemAvailable($intern, $reward);
            }
        }
    }

    protected function grantMoneyReward(Intern $intern, RankReward $reward)
    {
        DB::transaction(function () use ($intern, $reward) {
            // Auto-create approved claim for money
            RankRewardClaim::create([
                'intern_id' => $intern->id,
                'rank_reward_id' => $reward->id,
                'rank_name' => $reward->rank_name,
                'status' => 'approved',
                'admin_note' => 'Automatic payment for reaching ' . $reward->rank_name . ' Rank',
                'processed_at' => now(),
            ]);

            $wallet = Wallet::firstOrCreate(
                ['intern_id' => $intern->id, 'type' => 'personal'],
                ['balance' => 0]
            );

            $amount = (float) $reward->reward_value;
            $wallet->increment('balance', $amount);
            WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'source' => 'rank_reward',
                'amount' => $amount,
                'direction' => 'credit',
                'description' => 'Rank Reward: ' . $reward->rank_name . ' Rank'
            ]);
        });
    }

    protected function makeItemAvailable(Intern $intern, RankReward $reward)
    {
        // Status 'available' means user can click 'Claim' in UI
        RankRewardClaim::create([
            'intern_id' => $intern->id,
            'rank_reward_id' => $reward->id,
            'rank_name' => $reward->rank_name,
            'status' => 'available', 
            'admin_note' => 'Eligible for ' . $reward->reward_value . ' - Needs user claim.',
        ]);
    }
}
