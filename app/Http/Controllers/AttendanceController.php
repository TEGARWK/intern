<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Intern;
use Illuminate\Http\Request;
use App\Models\AttendanceLog;
use App\Models\AttendanceRule;
use App\Traits\HandlesAttendanceTime;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    use HandlesAttendanceTime;

    public function checkIn(Request $request)
    {
        $intern = Intern::where('user_id', Auth::id())->firstOrFail();
        $now = Carbon::now();
        $today = Carbon::today();

        $rules = AttendanceRule::first();
        $workDays = $rules->work_days ?? ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        $currentDay = $now->format('l');

        if ($this->isHoliday($today) || !in_array($currentDay, $workDays)) {
            return back()->with('error', 'SYSTEM_LOCKED: No duty cycle required on holidays or outside work days.');
        }
        
        // Prevent double check-in
        $todayLog = AttendanceLog::where('intern_id', $intern->id)
            ->whereDate('scan_time', $today)
            ->where('scan_type', 'check_in')
            ->first();

        if ($todayLog) {
            return back()->with('error', 'You have already checked in today.');
        }

        // Check Rules for Late Penalty & Hard Cut-off
        $rules = AttendanceRule::first();
        $workStart = Carbon::parse($rules->work_start_time);
        $tolerance = $rules->late_tolerance_minutes ?? 30;
        $limit = $workStart->copy()->addMinutes($tolerance);
        
        // 2. Hard Cut-off Check (Too late to scan)
        if ($now->format('H:i:s') > $limit->format('H:i:s')) {
             return back()->with('error', 'SYSTEM_LOCKED: Entry window closed. You are past the ' . $tolerance . ' min tolerance limit (' . $limit->format('H:i') . ').');
        }

        $status = 'normal';
        $flagReason = null;
        $isLate = false;

        if ($now->gt($workStart)) {
            $status = 'flagged';
            $flagReason = 'LATE_CHECK_IN';
            $isLate = true;
            $this->awardXP($intern->id, 'attendance_penalty', $rules->penalty_xp ?? -10);
        }

        $this->awardXP($intern->id, 'attendance_arrival', $rules->checkin_xp ?? 10);

        AttendanceLog::create([
            'intern_id' => $intern->id,
            'petugas_id' => 2, // SYSTEM
            'scan_type' => 'check_in',
            'scan_time' => $now,
            'status' => $status,
            'flag_reason' => $flagReason
        ]);

        $msg = "SYSTEM: ACCESS GRANTED. WELCOME BACK, OPERATIVE.";
        if ($isLate) {
            $msg .= " [STATUS: TARDY DETECTED]";
        }

        return back()->with('success', $msg);
    }

    public function startWork()
    {
        $intern = Intern::where('user_id', Auth::id())->firstOrFail();
        
        // Verify they have checked in
        $hasCheckedIn = AttendanceLog::where('intern_id', $intern->id)
            ->whereDate('scan_time', Carbon::today())
            ->where('scan_type', 'check_in')
            ->exists();

        if (!$hasCheckedIn) {
            return back()->with('error', 'DANGER: You must check in before starting work cycle.');
        }

        // Prevent double start
        $lastWorkLog = AttendanceLog::where('intern_id', $intern->id)
            ->whereDate('scan_time', Carbon::today())
            ->whereIn('scan_type', ['work_start', 'work_stop', 'check_out'])
            ->orderBy('scan_time', 'desc')
            ->first();

        if ($lastWorkLog && $lastWorkLog->scan_type === 'work_start') {
            return back()->with('error', 'Work cycle is already active.');
        }

        AttendanceLog::create([
            'intern_id' => $intern->id,
            'petugas_id' => 2,
            'scan_type' => 'work_start',
            'scan_time' => Carbon::now(),
            'status' => 'normal'
        ]);

        return back()->with('success', 'SYSTEM: WORK CYCLE INITIALIZED. TIMER STARTED.');
    }

    public function stopWork()
    {
        $intern = Intern::where('user_id', Auth::id())->firstOrFail();
        
        $lastWorkLog = AttendanceLog::where('intern_id', $intern->id)
            ->whereDate('scan_time', Carbon::today())
            ->whereIn('scan_type', ['work_start', 'work_stop', 'check_out'])
            ->orderBy('scan_time', 'desc')
            ->first();

        if (!$lastWorkLog || $lastWorkLog->scan_type !== 'work_start') {
            return back()->with('error', 'No active work cycle detected.');
        }

        AttendanceLog::create([
            'intern_id' => $intern->id,
            'petugas_id' => 2,
            'scan_type' => 'work_stop',
            'scan_time' => Carbon::now(),
            'status' => 'normal'
        ]);

        // Settle XP immediately on stop
        $this->settleAttendanceXP($intern->id);

        return back()->with('success', 'SYSTEM: WORK CYCLE SUSPENDED. TIMER PAUSED.');
    }

    public function autoStopWork()
    {
        $intern = Intern::where('user_id', Auth::id())->firstOrFail();
        
        $lastWorkLog = AttendanceLog::where('intern_id', $intern->id)
            ->whereDate('scan_time', Carbon::today())
            ->whereIn('scan_type', ['work_start', 'work_stop', 'check_out', 'break_end', 'overtime_start'])
            ->orderBy('scan_time', 'desc')
            ->first();

        if (!$lastWorkLog || in_array($lastWorkLog->scan_type, ['work_stop', 'check_out'])) {
            return back();
        }

        $now = Carbon::now();
        $breakdown = $this->calculateWorkBreakdown($intern->id, Carbon::today(), $now);
        
        // Rules: Max 4 hours overtime OR total session cleanup
        if ($breakdown['overtime_minutes'] >= 240) {
            AttendanceLog::create([
                'intern_id' => $intern->id,
                'petugas_id' => 2,
                'scan_type' => 'work_stop',
                'scan_time' => $now,
                'status' => 'flagged',
                'flag_reason' => 'AUTO_STOP_MAX_OVERTIME'
            ]);
            return back()->with('error', 'SYSTEM: MAXIMUM OVERTIME (4H) REACHED. SESSION TERMINATED.');
        }

        return back();
    }

    public function startOvertime()
    {
        $intern = Intern::where('user_id', Auth::id())->firstOrFail();

        // Check if already 8 hours
        $hoursWorked = $this->calculateWorkHours($intern->id, Carbon::today(), Carbon::now());
        if ($hoursWorked < 8) {
             return back()->with('error', 'Overtime protocol requires completion of standard 8-hour duty.');
        }

        AttendanceLog::create([
            'intern_id' => $intern->id,
            'petugas_id' => 2,
            'scan_type' => 'overtime_start',
            'scan_time' => Carbon::now(),
            'status' => 'normal'
        ]);

        return back()->with('success', 'SYSTEM: OVERTIME PROTOCOL ENGAGED. TIMER RESUMED.');
    }

    public function startBreak()
    {
        $intern = Intern::where('user_id', Auth::id())->firstOrFail();
        $today = Carbon::today();
        
        // 1. One Break Per Day Validation
        $hasTakenBreak = AttendanceLog::where('intern_id', $intern->id)
            ->whereDate('scan_time', $today)
            ->where('scan_type', 'break_start')
            ->exists();
            
        if ($hasTakenBreak) {
            return back()->with('error', 'REST_PROTOCOL_DENIED: You have already utilized your daily break allocation.');
        }

        // 2. Check if currently Overtime
        $rules = AttendanceRule::first();
        $workEnd = Carbon::parse($rules->work_end_time)->setDateFrom($today);
        $graceEnd = $workEnd->copy()->addMinutes(10);
        
        if (Carbon::now()->gt($graceEnd)) {
            return back()->with('error', 'BREAK_DENIED: Resting protocol is disabled during Overtime mode.');
        }
        
        AttendanceLog::create([
            'intern_id' => $intern->id,
            'petugas_id' => 2,
            'scan_type' => 'break_start',
            'scan_time' => Carbon::now(),
            'status' => 'normal'
        ]);

        return back()->with('success', 'SYSTEM: BREAK MODE ENGAGED.');
    }

    public function endBreak()
    {
        $intern = Intern::where('user_id', Auth::id())->firstOrFail();
        
        AttendanceLog::create([
            'intern_id' => $intern->id,
            'petugas_id' => 2,
            'scan_type' => 'break_end',
            'scan_time' => Carbon::now(),
            'status' => 'normal'
        ]);

        return back()->with('success', 'SYSTEM: WORK CYCLE RESUMED.');
    }

    public function checkOut()
    {
        $intern = Intern::where('user_id', Auth::id())->firstOrFail();
        $now = Carbon::now();
        $today = Carbon::today();

        // 1. Double Checkout Check
        $alreadyCheckedOut = AttendanceLog::where('intern_id', $intern->id)
            ->whereDate('scan_time', $today)
            ->where('scan_type', 'check_out')
            ->exists();

        if ($alreadyCheckedOut) {
            return back()->with('error', 'You have already checked out today.');
        }

        $rules = AttendanceRule::first();
        $status = 'normal';
        $flagReason = null;

        // 2. Early Leave Penalty
        $workEnd = Carbon::parse($rules->work_end_time);
        $earlyLeaveLimit = $workEnd->copy()->subMinutes($rules->early_leave_tolerance_minutes ?? 15);
        
        if ($now->format('H:i:s') < $earlyLeaveLimit->format('H:i:s')) {
            $status = 'flagged';
            $flagReason = 'EARLY_LEAVE';
            // Use penalty_xp from rules
            $this->awardXP($intern->id, 'attendance_penalty', $rules->penalty_xp ?? -1);
        }

        // Save the checkout log
        AttendanceLog::create([
            'intern_id' => $intern->id,
            'petugas_id' => 2,
            'scan_type' => 'check_out',
            'scan_time' => $now,
            'status' => $status,
            'flag_reason' => $flagReason
        ]);

        // 3. Calculate Work Breakdown & Award XP
        $breakdown = $this->calculateWorkBreakdown($intern->id, $today, $now);
        $minWorkHours = ($rules->min_work_minutes ?? 480) / 60;
        $hoursWorked = $breakdown['total_hours'];

        $xpAwarded = 0;
        $earnedXp = false;
        
        if ($hoursWorked >= $minWorkHours) {
        // Settle XP (Regular & Overtime)
        $xpResults = $this->settleAttendanceXP($intern->id);
        $xpAwarded = $xpResults['regular'] + $xpResults['overtime'];
        $earnedXp = ($xpAwarded > 0);
        }

        // Final output processing
        $netAward = $xpAwarded + ($status === 'flagged' ? ($rules->penalty_xp ?? -10) : 0);
        $xpDisplay = $netAward >= 0 ? "+{$netAward}" : "{$netAward}";

        if ($status === 'flagged' && $flagReason === 'EARLY_LEAVE') {
             $msg = "SYSTEM_WARNING: Early leave detected. Penalty applied. [NET: {$xpDisplay} XP]";
        } elseif (!$earnedXp) {
             $msg = "SYSTEM_ALERT: Total duty hours incomplete (< " . floor($minWorkHours) . "h). No completion XP awarded.";
             return back()->with('warning', $msg);
        } else {
             $msg = "SYSTEM: LOGOUT CONFIRMED. [REG: " . round($breakdown['regular_minutes']/60, 1) . "h | OT: " . round($breakdown['overtime_minutes']/60, 1) . "h] [NET: {$xpDisplay} XP] awarded.";
        }

        return back()->with('success', $msg);
    }

    /**
     * Helper: Check if date is holiday
     */
    private function isHoliday($date)
    {
        $exactMatch = \App\Models\Holiday::whereDate('date', $date)->exists();
        if ($exactMatch) return true;

        return \App\Models\Holiday::where('is_recurring', true)
            ->whereMonth('date', $date->month)
            ->whereDay('date', $date->day)
            ->exists();
    }

    /**
     * Helper: Award XP
     */
    private function awardXP($internId, $source, $points)
    {
        if ($points == 0) return;
        
        \App\Models\PointsLog::create([
            'intern_id' => $internId,
            'source' => $source,
            'points' => $points,
            'reference_id' => Carbon::today()->format('Ymd')
        ]);
    }
}
