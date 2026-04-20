<?php

namespace App\Http\Controllers;

use App\Models\AttendanceLog;
use App\Models\AttendanceRule;
use App\Models\Holiday;
use App\Models\Intern;
use App\Models\PointsLog;
use App\Traits\RecordsActivity;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PetugasScanController extends Controller
{
    use RecordsActivity;

    /**
     * Process QR code scan from petugas scanner
     */
    public function processScan(Request $request)
    {
        $request->validate([
            'qr_code' => 'required|string',
        ]);

        $qrCode = trim($request->qr_code);
        $now = Carbon::now();
        $today = Carbon::today();

        // Get attendance rules from admin settings
        $rules = AttendanceRule::first();
        if (!$rules) {
            return response()->json([
                'success' => false,
                'message' => 'SYSTEM_ERROR: Attendance rules not configured. Contact admin.',
                'type' => 'error'
            ]);
        }

        // Check if today is a holiday
        if ($this->isHoliday($today)) {
            return response()->json([
                'success' => false,
                'message' => 'SCAN_BLOCKED: Today is a system holiday. No attendance required.',
                'type' => 'warning'
            ]);
        }

        // Check if today is an active work day
        $dayName = $now->format('l'); // e.g. "Monday"
        $workDays = $rules->work_days ?? ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        if (!in_array($dayName, $workDays)) {
            return response()->json([
                'success' => false,
                'message' => 'SCAN_BLOCKED: Today (' . strtoupper($dayName) . ') is not a designated work day.',
                'type' => 'warning'
            ]);
        }

        // Find intern by QR code
        $intern = Intern::where('qr_code', $qrCode)
            ->orWhere('intern_code', $qrCode)
            ->with(['user', 'batch'])
            ->first();

        if (!$intern) {
            return response()->json([
                'success' => false,
                'message' => 'SCAN_FAILED: Unknown operative code.',
                'type' => 'error'
            ]);
        }

        // Check intern status
        if ($intern->status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'SCAN_REJECTED: Operative status is ' . strtoupper($intern->status),
                'type' => 'error'
            ]);
        }

        // Determine action based on today's logs
        $todayCheckIn = AttendanceLog::where('intern_id', $intern->id)
            ->whereDate('scan_time', $today)
            ->where('scan_type', 'check_in')
            ->first();

        $todayCheckOut = AttendanceLog::where('intern_id', $intern->id)
            ->whereDate('scan_time', $today)
            ->where('scan_type', 'check_out')
            ->first();

        // Already checked out today
        if ($todayCheckOut) {
            return response()->json([
                'success' => false,
                'message' => 'CYCLE_COMPLETE: Operative already logged out today.',
                'intern' => $this->formatInternData($intern),
                'type' => 'warning'
            ]);
        }

        // Determine scan type
        $scanType = $todayCheckIn ? 'check_out' : 'check_in';
        $xpAwarded = 0;
        $status = 'normal';
        $flagReason = null;

        if ($scanType === 'check_in') {
            // Check for late penalty using admin settings
            $workStart = Carbon::parse($rules->work_start_time);
            $limit = $workStart->copy()->addMinutes($rules->late_tolerance_minutes ?? 15);
            
            if ($now->format('H:i:s') > $limit->format('H:i:s')) {
                $status = 'flagged';
                $flagReason = 'LATE_CHECK_IN';
                // Award Penalty (offset check-in bonus)
                $this->awardXP($intern->id, 'attendance_penalty', $rules->penalty_xp ?? -5);
            }

            // Award check-in XP
            $xpAwarded = $rules->checkin_xp ?? 5;
            $this->awardXP($intern->id, 'scan_check_in', $xpAwarded);

        } else {
            // Check-out logic
            
            // Check for early leave using admin settings
            $workEnd = Carbon::parse($rules->work_end_time);
            $earlyLeaveLimit = $workEnd->copy()->subMinutes($rules->early_leave_tolerance_minutes ?? 15);
            
            if ($now->format('H:i:s') < $earlyLeaveLimit->format('H:i:s')) {
                $status = 'flagged';
                $flagReason = 'EARLY_LEAVE';
                // Award Penalty
                $this->awardXP($intern->id, 'attendance_penalty', $rules->penalty_xp ?? -5);
            }

            // Calculate work hours
            $hoursWorked = $this->calculateWorkHours($intern->id, $today, $now);
            
            // Get minimum work hours from admin settings (convert minutes to hours)
            $minWorkHours = ($rules->min_work_minutes ?? 480) / 60; // Default 8 hours

            if ($hoursWorked >= $minWorkHours) {
                // Fair XP Calculation: Base + (Multiplier * Hours)
                $baseXp = $rules->checkout_xp ?? 0;
                $multiplier = $rules->checkout_xp_multiplier ?? 2.0;

                $xpAwarded = $baseXp + (int) floor($hoursWorked * $multiplier);
                
                $this->awardXP($intern->id, 'scan_check_out', $xpAwarded);
            }
        }

        // Create attendance log
        AttendanceLog::create([
            'intern_id' => $intern->id,
            'petugas_id' => auth()->id(),
            'scan_type' => $scanType,
            'scan_time' => $now,
            'status' => $status,
            'flag_reason' => $flagReason
        ]);

        // Audit log
        $this->audit('SCAN_' . strtoupper($scanType), $intern, [
            'petugas' => auth()->user()->name,
            'time' => $now->format('H:i:s'),
            'xp_awarded' => $xpAwarded,
            'flagged' => $status === 'flagged',
            'flag_reason' => $flagReason,
        ]);

        $actionLabel = $scanType === 'check_in' ? 'CHECK_IN' : 'CHECK_OUT';
        $message = $scanType === 'check_in' 
            ? "LOGIN CONFIRMED. Work cycle started. +{$xpAwarded} XP"
            : "LOGOUT CONFIRMED. +{$xpAwarded} XP awarded.";

        if ($status === 'flagged') {
            $message .= " [FLAGGED: {$flagReason}]";
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'type' => 'success',
            'action' => $actionLabel,
            'intern' => $this->formatInternData($intern),
            'xp_awarded' => $xpAwarded,
            'flagged' => $status === 'flagged',
            'flag_reason' => $flagReason,
        ]);
    }

    /**
     * Check if a date is a holiday or weekend
     */
    private function isHoliday(Carbon $date): bool
    {
        // Check exact date match
        $exactMatch = Holiday::whereDate('date', $date)->exists();
        if ($exactMatch) return true;

        // Check recurring holidays (same month and day, any year)
        $recurringMatch = Holiday::where('is_recurring', true)
            ->whereMonth('date', $date->month)
            ->whereDay('date', $date->day)
            ->exists();
        
        return $recurringMatch;
    }

    /**
     * Calculate total work hours for an intern on a given day
     */
    private function calculateWorkHours(int $internId, Carbon $date, Carbon $checkoutTime): float
    {
        $logs = AttendanceLog::where('intern_id', $internId)
            ->whereDate('scan_time', $date)
            ->orderBy('scan_time', 'asc')
            ->get();

        $totalSeconds = 0;
        $tempStart = null;

        foreach ($logs as $log) {
            if (in_array($log->scan_type, ['check_in', 'break_end'])) {
                $tempStart = Carbon::parse($log->scan_time);
            } elseif (in_array($log->scan_type, ['break_start']) && $tempStart) {
                $totalSeconds += $tempStart->diffInSeconds(Carbon::parse($log->scan_time));
                $tempStart = null;
            }
        }

        // Add time from last work start to now (checkout time)
        if ($tempStart) {
            $totalSeconds += $tempStart->diffInSeconds($checkoutTime);
        }

        return $totalSeconds / 3600; // Convert to hours
    }

    /**
     * Award XP to intern (Supports negative for penalties)
     */
    private function awardXP(int $internId, string $source, int $points): void
    {
        if ($points == 0) return;

        PointsLog::create([
            'intern_id' => $internId,
            'source' => $source,
            'points' => $points,
            'reference_id' => Carbon::today()->format('Ymd')
        ]);
    }

    /**
     * Format intern data for response
     */
    private function formatInternData(Intern $intern): array
    {
        return [
            'id' => $intern->id,
            'code' => $intern->intern_code,
            'name' => $intern->full_name ?? $intern->user?->name,
            'batch' => $intern->batch?->name,
            'photo' => $intern->photo_path ? asset('storage/' . $intern->photo_path) : null,
            'rank' => $intern->rank,
        ];
    }
}
