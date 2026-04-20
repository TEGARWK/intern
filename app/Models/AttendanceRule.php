<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceRule extends Model
{
    protected $fillable = [
        'work_start_time',
        'work_end_time',
        'min_work_minutes',
        'late_tolerance_minutes',
        'early_leave_tolerance_minutes',
        'break_start_time',
        'break_end_time',
        'max_overtime_minutes',
        // 'latitude', 'longitude', 'radius_meters', // Removed as per user request
        'work_days',
        'checkin_xp',
        'checkout_xp',
        'checkout_xp_multiplier',
        'overtime_xp',
        'penalty_xp',
    ];

    protected $casts = [
        'work_start_time' => 'datetime:H:i',
        'work_end_time' => 'datetime:H:i',
        'break_start_time' => 'datetime:H:i',
        'break_end_time' => 'datetime:H:i',
        'work_days' => 'array',
    ];
}
