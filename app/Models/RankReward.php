<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RankReward extends Model
{
    protected $fillable = [
        'rank_name',
        'reward_type',
        'reward_value',
        'reward_image',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function claims()
    {
        return $this->hasMany(RankRewardClaim::class);
    }
}
