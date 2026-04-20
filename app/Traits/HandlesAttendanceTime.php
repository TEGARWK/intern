<?php

namespace App\Traits;

use Carbon\Carbon;
use App\Models\AttendanceLog;
use App\Models\AttendanceRule;

trait HandlesAttendanceTime
{
    /**
     * Calculate detailed work breakdown (Regular vs Overtime)
     */
    public function calculateWorkBreakdown($internId, $date, $endTime)
    {
        $rules = AttendanceRule::first();
        $workEnd = Carbon::parse($rules->work_end_time)->setDateFrom($date);
        $gracePeriodEnd = $workEnd->copy()->addMinutes(20);
        $maxOvertimeEnd = $workEnd->copy()->addMinutes($rules->max_overtime_minutes ?? 240);

        $logs = AttendanceLog::where('intern_id', $internId)
            ->whereDate('scan_time', $date)
            ->orderBy('scan_time', 'asc')
            ->get();

        $totalRegularSeconds = 0;
        $totalOvertimeSeconds = 0;
        $tempStart = null;

        foreach ($logs as $log) {
            $logTime = Carbon::parse($log->scan_time);
            
            if (in_array($log->scan_type, ['work_start', 'break_end', 'overtime_start'])) {
                $tempStart = $logTime;
            } elseif (in_array($log->scan_type, ['work_stop', 'break_start', 'check_out']) && $tempStart) {
                $this->splitSession($tempStart, $logTime, $workEnd, $gracePeriodEnd, $maxOvertimeEnd, $totalRegularSeconds, $totalOvertimeSeconds);
                $tempStart = null;
            }
        }

        if ($tempStart) {
            $this->splitSession($tempStart, $endTime, $workEnd, $gracePeriodEnd, $maxOvertimeEnd, $totalRegularSeconds, $totalOvertimeSeconds);
        }

        return [
            'regular_minutes' => $totalRegularSeconds / 60,
            'overtime_minutes' => $totalOvertimeSeconds / 60,
            'total_hours' => ($totalRegularSeconds + $totalOvertimeSeconds) / 3600
        ];
    }

    private function splitSession($start, $end, $workEnd, $graceEnd, $maxEnd, &$regSec, &$otSec)
    {
        // Limit session end to max allowed overtime (4h)
        if ($end->gt($maxEnd)) $end = $maxEnd;
        if ($start->gt($maxEnd)) return;

        // Grace Period Logic:
        // If the session ends before OR AT the grace period limit (17:10), it's all regular.
        if ($end->lte($graceEnd)) {
             if ($start->lt($workEnd)) {
                 $regSec += $start->diffInSeconds($end);
                 return;
             }
        }
        
        // If session crossed workEnd or ended after grace period:
        // 1. Regular part (from start up to workEnd)
        if ($start->lt($workEnd)) {
            $regEnd = $end->min($workEnd);
            $regSec += $start->diffInSeconds($regEnd);
            $start = $regEnd;
        }
        
        // 2. Overtime part (from workEnd or start onwards)
        if ($end->gt($workEnd)) {
            $otStart = $start->max($workEnd);
            $otSec += $otStart->diffInSeconds($end);
        }
    }

    /**
     * Settle and log attendance XP (Regular & Overtime)
     */
    public function settleAttendanceXP($internId)
    {
        $rules = AttendanceRule::first();
        $today = Carbon::today();
        $breakdown = $this->calculateWorkBreakdown($internId, $today, Carbon::now());

        // 1. Regular XP Calculation
        $baseXp = $rules->checkout_xp ?? 20;
        $multiplier = $rules->checkout_xp_multiplier ?? 1.5;
        $regularXP = round($baseXp * $multiplier);

        if ($regularXP > 0) {
            \App\Models\PointsLog::updateOrCreate(
                [
                    'intern_id' => $internId,
                    'reference_id' => $today->format('Ymd') . '_REGULAR',
                    'source' => 'attendance_regular'
                ],
                ['points' => $regularXP]
            );
        }

        // 2. Overtime XP Calculation
        $overtimeRate = $rules->overtime_xp ?? 10;
        $overtimeFullHours = floor($breakdown['overtime_minutes'] / 60);
        $overtimeXP = $overtimeFullHours * $overtimeRate;

        if ($overtimeXP > 0) {
            \App\Models\PointsLog::updateOrCreate(
                [
                    'intern_id' => $internId,
                    'reference_id' => $today->format('Ymd') . '_OVERTIME',
                    'source' => 'attendance_overtime'
                ],
                ['points' => $overtimeXP]
            );
        }

        return [
            'regular' => $regularXP,
            'overtime' => $overtimeXP
        ];
    }
}
