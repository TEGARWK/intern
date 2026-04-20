<?php

namespace App\Console\Commands;

use App\Models\AttendanceLog;
use App\Models\Holiday;
use App\Models\Intern;
use App\Models\PointsLog;
use Illuminate\Console\Command;
use Carbon\Carbon;

class CheckAbsentInterns extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'intern:check-absent';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Apply -2 XP penalty for interns who did not check in today (Absent)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = Carbon::today();

        // 1. Skip if Holiday or Weekend
        if ($this->isHoliday($today) || $today->isWeekend()) {
            $this->info('Today is a holiday or weekend. Skipping absentee check.');
            return 0;
        }

        $activeInterns = Intern::where('status', 'active')->get();
        $penaltyCount = 0;

        foreach ($activeInterns as $intern) {
            // Check if there is any check-in log for today
            $hasCheckIn = AttendanceLog::where('intern_id', $intern->id)
                ->whereDate('scan_time', $today)
                ->where('scan_type', 'check_in')
                ->exists();

            if (!$hasCheckIn) {
                // Check if they have an approved Leave Request covering today
                $hasApprovedLeave = \App\Models\LeaveRequest::where('intern_id', $intern->id)
                    ->where('status', 'approved')
                    ->where('start_date', '<=', $today)
                    ->where('end_date', '>=', $today)
                    ->exists();

                if ($hasApprovedLeave) {
                    $this->comment("Skipping intern {$intern->intern_code} (Approved Leave)");
                    continue;
                }

                // Check if they have an legacy excused absence (PointsLog) today
                $isExcused = PointsLog::where('intern_id', $intern->id)
                    ->whereIn('source', ['attendance_permission', 'attendance_sick'])
                    ->where('reference_id', $today->format('Ymd')) 
                    ->exists();

                if ($isExcused) {
                    $this->comment("Skipping intern {$intern->intern_code} (Excused via Log)");
                    continue;
                }

                // Check if already penalized for today
                $alreadyPenalized = PointsLog::where('intern_id', $intern->id)
                    ->where('source', 'attendance_absent_penalty')
                    ->where('reference_id', $today->format('Ymd'))
                    ->exists();

                if (!$alreadyPenalized) {
                    PointsLog::create([
                        'intern_id' => $intern->id,
                        'source' => 'attendance_absent_penalty',
                        'points' => -2,
                        'reference_id' => $today->format('Ymd')
                    ]);
                    $penaltyCount++;
                }
            }
        }

        $this->info("Absentee check complete. Penalties applied: {$penaltyCount}");
        return 0;
    }

    private function isHoliday($date)
    {
        $exactMatch = Holiday::whereDate('date', $date)->exists();
        if ($exactMatch) return true;

        return Holiday::where('is_recurring', true)
            ->whereMonth('date', $date->month)
            ->whereDay('date', $date->day)
            ->exists();
    }
}
