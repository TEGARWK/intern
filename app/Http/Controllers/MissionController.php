<?php

namespace App\Http\Controllers;

use App\Models\Intern;
use App\Models\Mission;
use App\Models\MissionMember;
use App\Models\MissionSubmission;
use Illuminate\Http\Request;
use Carbon\Carbon;

class MissionController extends Controller
{
    public function accept(Request $request, Mission $mission)
    {
        $intern = Intern::where('user_id', auth()->id())->firstOrFail();

        // Check if already joined
        $existing = MissionMember::where('intern_id', $intern->id)
            ->where('mission_id', $mission->id)
            ->first();

        if ($existing) {
            return back()->with('error', 'SYSTEM: ALREADY_ENROLLED_IN_MISSION.');
        }

        // Block joining Private missions (Invite Only)
        if ($mission->visibility === 'private') {
            return back()->with('error', 'SYSTEM: ACCESS_DENIED. VISUAL_ONLY_CLEARANCE.');
        }

        MissionMember::create([
            'intern_id' => $intern->id,
            'mission_id' => $mission->id,
            'base_reward' => $mission->total_reward,
            'farewell_percent' => $mission->farewell_percentage,
            'contribution_percentage' => 0, // Default to 0, must be claimed/assigned
            'final_farewell_amount' => 0,
            'final_personal_amount' => 0,
            'status' => 'joined'
        ]);

        return back()->with('success', 'SYSTEM: MISSION_ACCEPTED. GOOD LUCK, HUNTER.');
    }

    public function submit(Request $request, MissionMember $missionMember)
    {
        // Ensure user owns this mission member record
        $intern = Intern::where('user_id', auth()->id())->firstOrFail();
        if ($missionMember->intern_id !== $intern->id) {
            abort(403);
        }

        $request->validate([
            'submission_text' => 'required|string',
            'submission_link' => 'nullable|url',
        ]);

        MissionSubmission::create([
            'mission_member_id' => $missionMember->id,
            'submission_text' => $request->submission_text,
            'submission_link' => $request->submission_link,
            'submitted_at' => Carbon::now(),
        ]);

        $missionMember->update(['status' => 'pending']);

        return back()->with('success', 'SYSTEM: DATA_TRANSMITTED. PENDING_VERIFICATION.');
    }

    public function submitDailyReport(Request $request, MissionMember $missionMember)
    {
        // Ensure user owns this mission member record
        $intern = Intern::where('user_id', auth()->id())->firstOrFail();
        if ($missionMember->intern_id !== $intern->id) {
            abort(403);
        }

        $request->validate([
            'content' => 'required|string',
        ]);

        $alreadyreported = $missionMember->dailyReports()
            ->whereDate('report_date', Carbon::today())
            ->exists();

        $report = $missionMember->dailyReports()->create([
            'content' => $request->content,
            'report_date' => Carbon::today(),
        ]);

        if (!$alreadyreported) {
            \App\Models\PointsLog::create([
                'intern_id' => $intern->id,
                'source' => 'mission',
                'points' => 1,
                'reference_id' => $report->id,
                'description' => 'Daily Report: ' . $missionMember->mission->title
            ]);

            return back()->with('success', 'LOG_ENTRY_RECORDED. XP +1 ACQUIRED.');
        }

        return back()->with('success', 'LOG_ENTRY_APPENDED.');
    }

    public function updateContribution(Request $request, MissionMember $missionMember)
    {
        // Ensure user owns this mission member record
        $intern = Intern::where('user_id', auth()->id())->firstOrFail();
        if ($missionMember->intern_id !== $intern->id) {
            abort(403);
        }

        $request->validate([
            'percentage' => 'required|numeric|min:0|max:100',
        ]);

        $missionMember->update(['contribution_percentage' => $request->percentage]);

        return back()->with('success', 'CONTRIBUTION_CLAIM_UPDATED.');
    }
}
