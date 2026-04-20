<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    protected $fillable = [
        'intern_id',
        'type',
        'balance',
    ];

    protected $casts = [
        'balance' => 'decimal:2',
    ];

    public function intern()
    {
        return $this->belongsTo(Intern::class);
    }

    public function transactions()
    {
        return $this->hasMany(WalletTransaction::class);
    }
}
