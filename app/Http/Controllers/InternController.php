<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Traits\HandlesAttendanceTime;
use Carbon\Carbon;

class InternController extends Controller
{
    use HandlesAttendanceTime;

    public function dashboard()
    {
        $intern = \App\Models\Intern::where('user_id', Auth::id())->first();
        
        $todayLogs = \App\Models\AttendanceLog::where('intern_id', $intern->id)
            ->whereDate('scan_time', \Carbon\Carbon::today())
            ->orderBy('scan_time', 'desc')
            ->get();

        $lastLog = $todayLogs->first();
        $status = 'not_started'; // not_started, standby, working, on_break, finished

        if ($lastLog) {
            if ($lastLog->scan_type === 'check_in') {
                $status = 'standby';
            } elseif ($lastLog->scan_type === 'work_start' || $lastLog->scan_type === 'break_end' || $lastLog->scan_type === 'overtime_start') {
                $status = 'working';
            } elseif ($lastLog->scan_type === 'work_stop') {
                $status = 'finished';
            } elseif ($lastLog->scan_type === 'break_start') {
                $status = 'on_break';
            } elseif ($lastLog->scan_type === 'check_out') {
                $status = 'finished';
            }
        }

        // 1. Calculate Breakdown using Trait
        $breakdown = $this->calculateWorkBreakdown($intern->id, Carbon::today(), now());
        $totalSeconds = $breakdown['total_hours'] * 3600;
        
        // 2. Rules for States
        $rules = \App\Models\AttendanceRule::first();
        $workEnd = Carbon::parse($rules->work_end_time)->setDateFrom(Carbon::today());
        $graceEnd = $workEnd->copy()->addMinutes(20);
        $maxOvertime = $workEnd->copy()->addMinutes($rules->max_overtime_minutes ?? 240);

        // 3. Dynamic Status Detection & Auto-Stop
        if ($status === 'working' || $status === 'overtime') {
            if (now()->gt($maxOvertime)) {
                // AUTO STOP TRIGGER
                $this->triggerAutoStop($intern->id, $maxOvertime);
                return redirect()->route('intern.dashboard')->with('warning', 'SYSTEM_AUTO_STOP: Overtime limit exceeded. Session closed for safety.');
            } elseif (now()->gt($graceEnd)) {
                $status = 'overtime';
            }
        }

        // 4. Break Protocol Restrictions
        $hasTakenBreak = $todayLogs->where('scan_type', 'break_start')->isNotEmpty();
        
        $breakStart = \Carbon\Carbon::parse($rules->break_start_time)->setDateFrom(\Carbon\Carbon::today());
        $breakEnd = \Carbon\Carbon::parse($rules->break_end_time)->setDateFrom(\Carbon\Carbon::today());

        // Window: 15 minutes before official start until official end
        $isBreakWindow = now()->between(
            $breakStart->copy()->subMinutes(15),
            $breakEnd
        );
        $canTakeBreak = !$hasTakenBreak && $isBreakWindow;

        $isOvertimeMode = now()->gt($graceEnd);
        $overtimeMinutes = $breakdown['overtime_minutes'];


        // Calculate total XP from logs
        $totalXp = \App\Models\PointsLog::where('intern_id', $intern->id)->sum('points');

        // Ensure Wallets Exist
        $this->ensureWalletsExist($intern);

        // Fetch Financial Data
        $personalWallet = \App\Models\Wallet::where('intern_id', $intern->id)->where('type', 'personal')->first();
        $farewellWallet = \App\Models\Wallet::where('intern_id', $intern->id)->where('type', 'farewell')->first();

        // Fetch Current Operation
        $currentMissionMember = \App\Models\MissionMember::where('intern_id', $intern->id)
            ->with('mission')
            ->whereHas('mission', function($q) {
                $q->where('status', 'active');
            })
            ->latest()
            ->first();

        // Fetch Recent Logs
        $recentLogs = \App\Models\AttendanceLog::where('intern_id', $intern->id)
            ->latest()
            ->limit(5)
            ->get();

        // Fetch Leaderboard for current batch
        $leaderboard = \App\Models\Intern::where('batch_id', $intern->batch_id)
            ->with('user')
            ->withSum('pointsLogs as total_points', 'points')
            ->orderByDesc('total_points')
            ->get();

        // Find current intern rank
        $myRank = $leaderboard->search(function ($item) use ($intern) {
            return $item->id === $intern->id;
        }) + 1;

        // Check for unread rank up notification to show "Congratulations" modal
        $rankUpNotification = auth()->user()->unreadNotifications()
            ->where('data->type', 'rank_up')
            ->first();

        return view('intern.dashboard', compact(
            'status', 
            'totalSeconds', 
            'intern', 
            'totalXp', 
            'personalWallet', 
            'farewellWallet', 
            'currentMissionMember',
            'recentLogs',
            'leaderboard',
            'myRank',
            'rankUpNotification',
            'isOvertimeMode',
            'overtimeMinutes',
            'rules',
            'canTakeBreak',
            'hasTakenBreak'
        ));
    }

    public function missions()
    {
        $intern = \App\Models\Intern::where('user_id', Auth::id())->first();

        // Fetch ALL missions to ensure visibility for awareness
        // Private missions will be restricted in the UI/Controller
        $missions = \App\Models\Mission::query()
            ->with(['members' => function($q) use ($intern) {
                $q->where('intern_id', $intern->id);
            }])
            ->withCount('members')
            ->latest()
            ->get();

        // Map missions to include membership status for the current intern
        $missions->each(function($mission) {
            $member = $mission->members->first();
            $mission->membership_status = $member ? 'joined' : 'available';
            $mission->current_member_id = $member ? $member->id : null;
        });

        return view('intern.missions', compact('missions'));
    }

    public function history()
    {
        $intern = \App\Models\Intern::where('user_id', Auth::id())->first();

        $logs = \App\Models\PointsLog::where('intern_id', $intern->id)
            ->latest()
            ->paginate(20, ['*'], 'xp_page');

        $personalWallet = \App\Models\Wallet::where('intern_id', $intern->id)->where('type', 'personal')->first();
        $walletTransactions = [];
        if ($personalWallet) {
            $walletTransactions = \App\Models\WalletTransaction::where('wallet_id', $personalWallet->id)
                ->latest()
                ->paginate(20, ['*'], 'wallet_page');
        }

        return view('intern.history', compact('logs', 'intern', 'walletTransactions'));
    }

    protected function ensureWalletsExist($intern)
    {
        $types = ['personal', 'farewell'];
        foreach ($types as $type) {
            \App\Models\Wallet::firstOrCreate([
                'intern_id' => $intern->id,
                'type' => $type
            ], [
                'balance' => 0
            ]);
        }
    }

    public function rewards()
    {
        $intern = auth()->user()->internProfile;
        $claims = \App\Models\RankRewardClaim::where('intern_id', $intern->id)
            ->with('reward')
            ->orderByRaw("FIELD(status, 'available', 'pending', 'approved', 'rejected')")
            ->orderBy('created_at', 'DESC')
            ->get();
        return view('intern.rewards', compact('claims'));
    }

    public function submitClaim(\App\Models\RankRewardClaim $claim)
    {
        $intern = auth()->user()->internProfile;
        
        if ($claim->intern_id !== $intern->id || $claim->status !== 'available') {
            return back()->with('error', 'Unauthorized intervention detected.');
        }

        $claim->update([
            'status' => 'pending'
        ]);

        // Notify Admins
        $admins = \App\Models\User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new \App\Notifications\AdminRewardClaimNotification($claim));
        }

        return back()->with('success', 'Claim request transmitted to headquarters.');
    }

    /**
     * Helper: Trigger Auto-Stop when overtime limit is reached
     */
    private function triggerAutoStop($internId, $stopTime)
    {
        // 1. Create work_stop log
        \App\Models\AttendanceLog::create([
            'intern_id' => $internId,
            'petugas_id' => 2, // System auto-stop
            'scan_type' => 'work_stop',
            'scan_time' => $stopTime,
            'status' => 'flagged',
            'flag_reason' => 'AUTO_STOP_OVERTIME_LIMIT'
        ]);

        // 2. Settle XP automatically
        $this->settleAttendanceXP($internId);
    }
}
