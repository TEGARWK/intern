<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MissionMember extends Model
{
    protected $fillable = [
        'mission_id',
        'intern_id',
        'base_reward',
        'farewell_percent',
        'farewell_override_percent',
        'final_farewell_amount',
        'final_personal_amount',
        'locked_at',
        'status',
        'contribution_percentage',
    ];

    protected $casts = [
        'base_reward' => 'decimal:2',
        'final_farewell_amount' => 'decimal:2',
        'final_personal_amount' => 'decimal:2',
        'locked_at' => 'datetime',
    ];

    public function submissions()
    {
        return $this->hasMany(MissionSubmission::class);
    }

    public function mission()
    {
        return $this->belongsTo(Mission::class);
    }

    public function intern()
    {
        return $this->belongsTo(Intern::class);
    }

    public function dailyReports()
    {
        return $this->hasMany(MissionDailyReport::class);
    }

    /**
     * Helper to calculate rewards based on current contribution percentage
     */
    public function getCalculatedRewardsAttribute()
    {
        $ratio = $this->contribution_percentage / 100;
        $totalMoney = $this->mission->total_reward * $ratio;
        
        $farewell = $totalMoney * ($this->mission->farewell_percentage / 100);
        $personal = $totalMoney - $farewell;
        
        // XP is not split per user request
        $xp = $this->mission->xp_reward;

        return [
            'personal' => $personal,
            'farewell' => $farewell,
            'xp' => $xp,
            'total' => $totalMoney
        ];
    }
}
