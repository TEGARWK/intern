<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MissionDailyReport extends Model
{
    protected $fillable = [
        'mission_member_id',
        'content',
        'report_date',
    ];

    protected $casts = [
        'report_date' => 'date',
    ];

    public function missionMember()
    {
        return $this->belongsTo(MissionMember::class);
    }
}
