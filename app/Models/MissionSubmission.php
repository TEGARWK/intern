<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MissionSubmission extends Model
{
    protected $fillable = [
        'mission_member_id',
        'submission_text',
        'submission_link',
        'submitted_at',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
    ];

    public function missionMember()
    {
        return $this->belongsTo(MissionMember::class);
    }
}
