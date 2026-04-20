<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'weekly_report_id',
        'date',
        'activity',
        'start_time',
        'end_time',
    ];

    protected $casts = [
        'date' => 'date',
        // Start time and end time will be naturally formatted via Carbon
    ];

    public function weeklyReport()
    {
        return $this->belongsTo(WeeklyReport::class);
    }
}
