<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Intern;
use Illuminate\Http\Request;
use App\Models\AttendanceLog;
use App\Models\AttendanceRule;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function checkIn(Request $request)
    {
        $intern = Intern::where('user_id', Auth::id())->firstOrFail();
        $now = Carbon::now();
        $today = Carbon::today();

        // 1. Holiday & Weekend Check
        if ($this->isHoliday($today) || $today->isWeekend()) {
            return back()->with('error', 'SYSTEM_LOCKED: No duty cycle required on holidays or weekends.');
        }
        
        // Prevent double check-in
        $todayLog = AttendanceLog::where('intern_id', $intern->id)
            ->whereDate('scan_time', $today)
            ->where('scan_type', 'check_in')
            ->first();

        if ($todayLog) {
            return back()->with('error', 'You have already checked in today.');
        }

        // Check Rules for Late Penalty
        $rules = AttendanceRule::first();
        $workStart = Carbon::parse($rules->work_start_time);
        $limit = $workStart->copy()->addMinutes($rules->late_tolerance_minutes ?? 15);
        
        $status = 'normal';
        $flagReason = null;
        $isLate = false;

        if ($now->gt($limit)) {
            $status = 'flagged';
            $flagReason = 'LATE_CHECK_IN';
            $isLate = true;
            // Use penalty_xp from rules
            $this->awardXP($intern->id, 'attendance_penalty', $rules->penalty_xp ?? -1);
        }

        // Award points for arrival using checkin_xp from rules
        $this->awardXP($intern->id, 'attendance_arrival', $rules->checkin_xp ?? 1);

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

        // If not actively working, ignore
        if (!$lastWorkLog || in_array($lastWorkLog->scan_type, ['work_stop', 'check_out'])) {
            return back();
        }

        // Calculate how much time they have worked
        $now = Carbon::now();
        $totalHours = $this->calculateWorkHours($intern->id, Carbon::today(), $now);
        
        // If they reached / exceeded 8 hours, force a stop exactly at the 8-hour mark (approx)
        if ($totalHours >= 8) {
            AttendanceLog::create([
                'intern_id' => $intern->id,
                'petugas_id' => 2,
                'scan_type' => 'work_stop',
                'scan_time' => Carbon::now(),
                'status' => 'flagged',
                'flag_reason' => 'AUTO_STOP_8_HOURS'
            ]);
            return back()->with('error', 'SYSTEM: MAXIMUM STANDARD DUTY (8H) REACHED. AUTO-SUSPEND ENGAGED.');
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

        // 3. Calculate Work Hours & Award XP
        $hoursWorked = $this->calculateWorkHours($intern->id, $today, $now);
        $minWorkHours = ($rules->min_work_minutes ?? 480) / 60;

        $xpAwarded = 0;
        if ($hoursWorked >= $minWorkHours) {
            // Normal checkout base XP
            $baseXp = $rules->checkout_xp ?? 1;
            $xpAwarded = $baseXp;

            // Extra Overtime Calculation (+ Overtime XP per full hour over 8)
            if ($hoursWorked >= 8) {
                // Determine how many full hours of overtime they completed
                $overtimeHours = floor($hoursWorked - 8);
                if ($overtimeHours > 0) {
                    $overtimeRate = $rules->overtime_xp ?? 8;
                    $overtimePoints = $overtimeHours * $overtimeRate;
                    $xpAwarded += $overtimePoints;
                }
            }

            $this->awardXP($intern->id, 'attendance_completion', $xpAwarded);
        }

        $msg = "SYSTEM: LOGOUT CONFIRMED. +{$xpAwarded} XP AWARDED.";
        if ($status === 'flagged') {
            $penalty = abs($rules->penalty_xp ?? 1);
            $msg .= " [PENALTY: EARLY LEAVE -{$penalty} XP]";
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

    /**
     * Helper: Calculate total work hours
     */
    private function calculateWorkHours($internId, $date, $checkoutTime)
    {
        $logs = AttendanceLog::where('intern_id', $internId)
            ->whereDate('scan_time', $date)
            ->orderBy('scan_time', 'asc')
            ->get();

        $totalSeconds = 0;
        $tempStart = null;

        foreach ($logs as $log) {
            // New logic: work sessions start with work_start, break_end, or overtime_start
            if (in_array($log->scan_type, ['work_start', 'break_end', 'overtime_start'])) {
                $tempStart = Carbon::parse($log->scan_time);
            } elseif (in_array($log->scan_type, ['work_stop', 'break_start']) && $tempStart) {
                $totalSeconds += $tempStart->diffInSeconds(Carbon::parse($log->scan_time));
                $tempStart = null;
            }
        }

        // If they checked out but didn't stop work, close the last session
        if ($tempStart) {
            $totalSeconds += $tempStart->diffInSeconds($checkoutTime);
        }

        return $totalSeconds / 3600;
    }
}
