<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Batch extends Model
{
    protected $fillable = [
        'name',
        'year',
        'is_active',
        'supervisor_name',
        'supervisor_title',
        'company_stamp_path',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function interns()
    {
        return $this->hasMany(Intern::class);
    }

    public function galleries()
    {
        return $this->hasMany(Gallery::class);
    }
}
