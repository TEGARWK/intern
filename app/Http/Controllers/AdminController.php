<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $today = \Carbon\Carbon::today();
        
        // Operatives Summary
        $totalActiveInterns = \App\Models\Intern::where('status', 'active')->count();
        $totalAlumni = \App\Models\Intern::where('status', 'alumni')->count();
        
        // Attendance Today
        $presentTodayCount = \App\Models\AttendanceLog::whereDate('scan_time', $today)->distinct('intern_id')->count();
        
        // Flagged Attendance (Need Approval / Flagged)
        $flaggedAttendanceCount = \App\Models\AttendanceLog::whereIn('status', ['flagged', 'need_approval'])->count();
        
        // Mission Metrics
        $activeMissions = \App\Models\Mission::where('status', 'open')->count();
        $completedMissionCount = \App\Models\MissionMember::where('status', 'approved')->count();
        
        // Financial Metrics
        $totalRewardDisbursed = \App\Models\WalletTransaction::where('source', 'mission_reward')->sum('amount');
        
        // Top Savings Contributor
        $topContributor = \App\Models\Wallet::where('type', 'farewell')
            ->with('intern.user')
            ->orderByDesc('balance')
            ->first();
            
        // Top #1 Per Batch Preview
        // Fetch the highest XP intern from each batch
        $batches = \App\Models\Batch::with(['interns' => function($q) {
            $q->withSum('pointsLogs as total_points', 'points')->orderByDesc('total_points');
        }])->get();
        
        $topPerBatch = $batches->map(function($batch) {
            return $batch->interns->first();
        })->filter();

        // Pending Submissions for the Action Panel
        $latestSubmissions = \App\Models\MissionMember::where('status', 'pending')
            ->with(['intern.user', 'mission'])
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalActiveInterns',
            'totalAlumni',
            'presentTodayCount',
            'flaggedAttendanceCount',
            'activeMissions',
            'completedMissionCount',
            'totalRewardDisbursed',
            'topContributor',
            'topPerBatch',
            'latestSubmissions'
        ));
    }

    public function settings()
    {
        $rule = \App\Models\AttendanceRule::first();
        return view('admin.settings', compact('rule'));
    }
    public function interns()
    {
        $interns = \App\Models\Intern::with(['user', 'batch'])
            ->withSum('pointsLogs as total_points', 'points')
            ->get();
            
        return view('admin.interns.index', compact('interns'));
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'work_start_time' => 'required',
            'work_end_time' => 'required',
            'min_work_minutes' => 'required|integer',
            'late_tolerance_minutes' => 'required|integer',
        ]);

        $rule = \App\Models\AttendanceRule::first();
        $rule->update($request->all());

        return redirect()->back()->with('success', 'System Protocols Updated.');
    }
}
