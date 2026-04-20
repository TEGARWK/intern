<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mission extends Model
{
    protected $fillable = [
        'title',
        'description',
        'rank', // E, D, C, B, A, S
        'priority', // low, medium, high
        'status', // open, in_progress, completed
        'reward_type', // xp, money, mixed
        'total_reward', // money amount
        'xp_reward', // xp amount
        'visibility', // public, private
        'completed_at',
        'deadline',
        'farewell_percentage',
    ];

    protected $casts = [
        'completed_at' => 'datetime',
        'deadline' => 'datetime',
        'total_reward' => 'decimal:2',
        'xp_reward' => 'integer',
        'money_reward' => 'decimal:2', // if total_reward is money
    ];

    public function members()
    {
        return $this->hasMany(MissionMember::class);
    }

    public function milestones()
    {
        return $this->hasMany(MissionMilestone::class)->orderBy('order');
    }

    // Reports are on member level
    public function dailyReports()
    {
        return $this->hasManyThrough(MissionDailyReport::class, MissionMember::class);
    }
}
