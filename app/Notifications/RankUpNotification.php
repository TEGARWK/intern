<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class RankUpNotification extends Notification
{
    use Queueable;

    protected $newRank;

    public function __construct($newRank)
    {
        $this->newRank = $newRank;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'title' => 'Selamat! Naik Peringkat',
            'message' => 'Luar biasa! Peringkat Anda sekarang telah naik menjadi ' . $this->newRank . '-Rank. Teruslah berkembang!',
            'type' => 'rank_up',
            'new_rank' => $this->newRank
        ];
    }
}
