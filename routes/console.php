<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\AttendanceLog;
use Carbon\Carbon;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// SYSTEM: Midnight Protocol - Secure all open duty cycles at 00:00
Schedule::call(function () {
    $yesterday = Carbon::yesterday();
    
    // Find unique interns who checked in yesterday
    $internsWithActivity = AttendanceLog::whereDate('scan_time', $yesterday)
        ->where('scan_type', 'check_in')
        ->distinct()
        ->pluck('intern_id');
        
    foreach ($internsWithActivity as $internId) {
        $hasCheckedOut = AttendanceLog::where('intern_id', $internId)
            ->whereDate('scan_time', $yesterday)
            ->where('scan_type', 'check_out')
            ->exists();
            
        if (!$hasCheckedOut) {
            // Force Closure at the end of the day
            AttendanceLog::create([
                'intern_id' => $internId,
                'petugas_id' => 2, // SYSTEM
                'scan_type' => 'check_out',
                'scan_time' => $yesterday->copy()->setTime(23, 59, 59),
                'status' => 'flagged',
                'flag_reason' => 'SYSTEM_MIDNIGHT_CLEANUP'
            ]);
        }
    }
})->dailyAt('00:00')->name('attendance-cleanup');
