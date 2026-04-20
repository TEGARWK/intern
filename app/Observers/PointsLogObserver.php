<?php

namespace App\Observers;

use App\Models\PointsLog;
use App\Models\Intern;
use App\Notifications\RankUpNotification;
use App\Services\RankRewardService;

class PointsLogObserver
{
    protected $rankRewardService;

    public function __construct(RankRewardService $rankRewardService)
    {
        $this->rankRewardService = $rankRewardService;
    }

    public function created(PointsLog $pointsLog)
    {
        $intern = $pointsLog->intern;
        if (!$intern) return;

        // Force reload points sum if needed, but since we are in 'created', 
        // the sum might already include this log.
        // Let's calculate $newPoints safely.
        $newPoints = $intern->pointsLogs()->sum('points');
        $oldPoints = $newPoints - $pointsLog->points;

        $oldRank = Intern::calculateRank($oldPoints);
        $newRank = Intern::calculateRank($newPoints);

        if ($newRank !== $oldRank) {
            // 1. Send Notification
            if ($intern->user) {
                $intern->user->notify(new RankUpNotification($newRank));
            }

            // 2. Grant Rewards
            $this->rankRewardService->checkAndGrantRewards($intern, $oldRank, $newRank);
        }
    }
}
