<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\RankRewardClaim;

class AdminRewardClaimNotification extends Notification
{
    use Queueable;

    protected $claim;

    public function __construct(RankRewardClaim $claim)
    {
        $this->claim = $claim;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'title' => 'Permintaan Hadiah Baru',
            'message' => 'Operative ' . $this->claim->intern->user->name . ' telah mengajukan klaim hadiah: ' . $this->claim->reward->reward_value,
            'type' => 'reward_claim',
            'claim_id' => $this->claim->id
        ];
    }
}
