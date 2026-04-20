<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceLog extends Model
{
    protected $fillable = [
        'intern_id',
        'petugas_id',
        'scan_type',
        'scan_time',
        'status',
        'flag_reason',
    ];

    protected $casts = [
        'scan_time' => 'datetime',
    ];

    public function intern()
    {
        return $this->belongsTo(Intern::class);
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}
