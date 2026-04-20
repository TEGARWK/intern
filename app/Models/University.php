<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class University extends Model
{
    protected $fillable = [
        'name',
        'type',
        'city',
        'address',
    ];

    public function interns(): HasMany
    {
        return $this->hasMany(Intern::class);
    }

    /**
     * Label tipe untuk tampilan UI
     */
    public function getTypeLabelAttribute(): string
    {
        return ucfirst($this->type);
    }
}
