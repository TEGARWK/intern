<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MissionMilestone extends Model
{
    protected $fillable = [
        'mission_id',
        'title',
        'description',
        'status',
        'order',
    ];

    public function mission()
    {
        return $this->belongsTo(Mission::class);
    }
}
