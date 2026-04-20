<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RankRewardClaim extends Model
{
    protected $fillable = [
        'intern_id',
        'rank_reward_id',
        'rank_name',
        'status',
        'admin_note',
        'processed_at',
        'processed_by',
    ];

    protected $casts = [
        'processed_at' => 'datetime',
    ];

    public function intern()
    {
        return $this->belongsTo(Intern::class);
    }

    public function reward()
    {
        return $this->belongsTo(RankReward::class, 'rank_reward_id');
    }

    public function processedBy()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}
