<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class MissionAssigned extends Notification
{
    use Queueable;

    protected $mission;

    public function __construct($mission)
    {
        $this->mission = $mission;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'title' => 'Misi Baru Ditugaskan',
            'message' => 'Anda telah ditugaskan untuk misi privat: ' . $this->mission->title,
            'mission_id' => $this->mission->id,
            'type' => 'mission_assignment'
        ];
    }
}
