<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InternController extends Controller
{
    public function dashboard()
    {
        $intern = \App\Models\Intern::where('user_id', Auth::id())->first();
        
        $todayLogs = \App\Models\AttendanceLog::where('intern_id', $intern->id)
            ->whereDate('scan_time', \Carbon\Carbon::today())
            ->orderBy('scan_time', 'desc')
            ->get();

        $lastLog = $todayLogs->first();
        $status = 'not_started'; // not_started, standby, working, on_break, finished

        $totalSeconds = 0;
        $tempStart = null;

        if ($lastLog) {
            if ($lastLog->scan_type === 'check_in') {
                $status = 'standby';
            } elseif ($lastLog->scan_type === 'work_start' || $lastLog->scan_type === 'break_end') {
                $status = 'working';
            } elseif ($lastLog->scan_type === 'work_stop') {
                $status = 'standby';
            } elseif ($lastLog->scan_type === 'break_start') {
                $status = 'on_break';
            } elseif ($lastLog->scan_type === 'check_out') {
                $status = 'finished';
            }
        }

        // Calculate worked time from logs
        // Sort ascending to process chronologically
        $sortedLogs = $todayLogs->sortBy('scan_time');
        
        foreach ($sortedLogs as $log) {
            // Update tempStart on work_start, break_end, or overtime_start
            if (in_array($log->scan_type, ['work_start', 'break_end', 'overtime_start'])) {
                $tempStart = $log->scan_time;
                if ($log->scan_type === 'overtime_start') {
                    $status = 'working'; // Overtime functions as working
                }
            } elseif (in_array($log->scan_type, ['work_stop', 'break_start', 'check_out']) && $tempStart) {
                $totalSeconds += $tempStart->diffInSeconds($log->scan_time);
                $tempStart = null;
                
                if ($log->scan_type === 'work_stop' && $log->flag_reason === 'AUTO_STOP_8_HOURS') {
                    $status = 'standby'; 
                }
            }
        }

        // If currently working, add time since last start to now
        if ($status === 'working' && $tempStart) {
            $totalSeconds += $tempStart->diffInSeconds(now());
        }

        // Check if user has an active overtime session
        $hasActiveOvertime = $todayLogs->where('scan_type', 'overtime_start')
            ->where('scan_time', '>=', $todayLogs->where('scan_type', 'work_stop')->max('scan_time') ?? \Carbon\Carbon::today())
            ->isNotEmpty();

        if ($hasActiveOvertime) {
            $status = 'overtime';
        }

        // OVERRIDE: If total time >= 8 hours (28800 sec) and they haven't explicitly started overtime, cap at 28800
        if ($totalSeconds >= 28800 && $status === 'working' && !$hasActiveOvertime) {
            $status = 'standby';
            $totalSeconds = 28800; // Cap at 8 hrs
        }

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
            'rankUpNotification'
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
}
