<?php

namespace App\Http\Controllers;

use App\Models\Mission;
use App\Models\MissionMember;
use App\Models\PointsLog;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Traits\RecordsActivity;
use App\Notifications\MissionAssigned;
use App\Notifications\RankUpNotification;
use App\Services\RankRewardService;
use Illuminate\Http\Request;

class AdminMissionController extends Controller
{
    use RecordsActivity;

    protected $rankRewardService;

    public function __construct(RankRewardService $rankRewardService)
    {
        $this->rankRewardService = $rankRewardService;
    }

    public function index(Request $request)
    {
        $query = Mission::withCount(['members' => function($q) {
            $q->where('status', 'approved');
        }]);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $missions = $query->latest()->paginate(15);
        return view('admin.missions.index', compact('missions'));
    }

    public function create()
    {
        $interns = \App\Models\Intern::orderBy('full_name')->get();
        $thresholds = \App\Models\Intern::getThresholds();
        return view('admin.missions.create', compact('interns', 'thresholds'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'rank' => 'required|in:E,D,C,B,A,S',
            'priority' => 'required|in:low,medium,high',
            'status' => 'required|in:open,closed',
            'reward_type' => 'required|in:xp,money,mixed',
            'xp_reward' => 'required|integer|min:0|max:500',
            'total_reward' => 'required|numeric|min:0', // This acts as money_reward
            'farewell_percentage' => 'required|numeric|min:0|max:100',
            'visibility' => 'required|in:public,private',
            'deadline' => 'nullable|date_format:Y-m-d\TH:i',
            'milestones' => 'nullable|array',
            'milestones.*.title' => 'required|string',
            'assign_intern_ids' => 'nullable|array',
            'assign_intern_ids.*' => 'exists:interns,id',
        ]);

        $mission = Mission::create($request->all());

        if ($request->has('milestones')) {
            foreach ($request->milestones as $index => $milestone) {
                $mission->milestones()->create([
                    'title' => $milestone['title'],
                    'status' => 'todo',
                    'order' => $index,
                ]);
            }
        }

        $this->audit('MISSION_CREATED', $mission, ['title' => $mission->title]);

        // Immediate Assignment (Multiple Operatives)
        if ($request->filled('assign_intern_ids')) {
            $internIds = $request->assign_intern_ids;
            $memberCount = count($internIds);
            // If single member, 100% contribution. If multiple, default 0% (admin will adjust later).
            $defaultContribution = $memberCount === 1 ? 100 : 0;
            
            foreach ($internIds as $internId) {
                $intern = \App\Models\Intern::find($internId);
                if ($intern) {
                    \App\Models\MissionMember::create([
                        'intern_id' => $intern->id,
                        'mission_id' => $mission->id,
                        'base_reward' => $mission->total_reward,
                        'farewell_percent' => $mission->farewell_percentage,
                        'contribution_percentage' => $defaultContribution, 
                        'final_farewell_amount' => 0,
                        'final_personal_amount' => 0,
                        'status' => 'joined'
                    ]);

                    // Send notification if private mission
                    if ($mission->visibility === 'private' && $intern->user) {
                        $intern->user->notify(new MissionAssigned($mission));
                    }

                    $this->audit('MISSION_MEMBER_ASSIGNED', $mission, ['intern' => $intern->full_name]);
                }
            }
        }

        return redirect()->route('admin.missions.index')->with('success', 'New quest initialized in the sector.');
    }

    public function show(Mission $mission)
    {
        $mission->load(['members.intern.user', 'members.submissions']);
        $interns = \App\Models\Intern::orderBy('full_name')->get();
        return view('admin.missions.show', compact('mission', 'interns'));
    }

    public function edit(Mission $mission)
    {
        $thresholds = \App\Models\Intern::getThresholds();
        return view('admin.missions.edit', compact('mission', 'thresholds'));
    }

    public function update(Request $request, Mission $mission)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'rank' => 'required|in:E,D,C,B,A,S',
            'priority' => 'required|in:low,medium,high',
            'status' => 'required|in:open,closed',
            'reward_type' => 'required|in:xp,money,mixed',
            'xp_reward' => 'required|integer|min:0',
            'total_reward' => 'required|numeric|min:0',
            'farewell_percentage' => 'required|numeric|min:0|max:100',
            'visibility' => 'required|in:public,private',
            'deadline' => 'nullable|date_format:Y-m-d\TH:i',
            'milestones' => 'nullable|array',
            'milestones.*.title' => 'required|string',
            'milestones.*.id' => 'nullable|exists:mission_milestones,id',
        ]);

        $mission->update($request->except('milestones'));

        // Sync Milestones
        if ($request->has('milestones')) {
            $inputIds = collect($request->milestones)->pluck('id')->filter()->toArray();
            
            // Delete removed milestones
            $mission->milestones()->whereNotIn('id', $inputIds)->delete();

            foreach ($request->milestones as $index => $data) {
                if (isset($data['id'])) {
                    $mission->milestones()->where('id', $data['id'])->update([
                        'title' => $data['title'],
                        'order' => $index
                    ]);
                } else {
                    $mission->milestones()->create([
                        'title' => $data['title'],
                        'status' => 'todo',
                        'order' => $index
                    ]);
                }
            }
        } else {
            // If milestones field is sent but empty, delete all? Or ignore?
            // Assuming form sends empty array if cleared.
             if ($request->has('milestones')) {
                $mission->milestones()->delete();
             }
        }

        $this->audit('MISSION_UPDATED', $mission);

        return redirect()->route('admin.missions.index')->with('success', 'Quest parameters updated.');
    }

    public function destroy(Mission $mission)
    {
        $this->audit('MISSION_DELETED', null, ['title' => $mission->title]);
        $mission->delete();

        return redirect()->route('admin.missions.index')->with('success', 'Quest removed from system.');
    }

    public function review(MissionMember $missionMember)
    {
        $missionMember->load(['intern.user', 'mission', 'submissions']);
        return view('admin.missions.review', compact('missionMember'));
    }

    public function process(MissionMember $missionMember, $action)
    {
        $missionMember->load(['intern', 'mission']);
        
        if ($action === 'approve') {
            $rewards = $missionMember->calculated_rewards;
            $intern = $missionMember->intern;
            $oldRank = $intern->rank;

            $missionMember->update([
                'status' => 'approved',
                'final_personal_amount' => $rewards['personal'],
                'final_farewell_amount' => $rewards['farewell'],
            ]);
            
            // Award XP
            if ($rewards['xp'] > 0) {
                PointsLog::create([
                    'intern_id' => $missionMember->intern_id,
                    'source' => 'mission_completion',
                    'points' => $rewards['xp'],
                    'reference_id' => $missionMember->id,
                    'description' => 'Mission Reward: ' . $missionMember->mission->title . ' (' . number_format($missionMember->contribution_percentage) . '%)'
                ]);
            }

            // Award Money: Personal
            if ($rewards['personal'] > 0) {
                $pWallet = Wallet::where('intern_id', $missionMember->intern_id)->where('type', 'personal')->first();
                if ($pWallet) {
                    $pWallet->increment('balance', $rewards['personal']);
                    WalletTransaction::create([
                        'wallet_id' => $pWallet->id,
                        'source' => 'mission_reward',
                        'amount' => $rewards['personal'],
                        'direction' => 'credit',
                        'description' => 'Reward for mission: ' . $missionMember->mission->title
                    ]);
                }
            }

            // Award Money: Farewell
            if ($rewards['farewell'] > 0) {
                $fWallet = Wallet::where('intern_id', $missionMember->intern_id)->where('type', 'farewell')->first();
                if ($fWallet) {
                    $fWallet->increment('balance', $rewards['farewell']);
                    WalletTransaction::create([
                        'wallet_id' => $fWallet->id,
                        'source' => 'mission_reward',
                        'amount' => $rewards['farewell'],
                        'direction' => 'credit',
                        'description' => 'Reward for mission: ' . $missionMember->mission->title
                    ]);
                }
            }

            $this->audit('MISSION_SUBMISSION_APPROVED', $missionMember, ['intern' => $missionMember->intern->full_name]);
            return redirect()->route('admin.missions.show', $missionMember->mission_id)->with('success', 'Audit complete. Operative rewarded.');

        } elseif ($action === 'reject') {
            $missionMember->update(['status' => 'rejected']);
            $this->audit('MISSION_SUBMISSION_REJECTED', $missionMember, ['intern' => $missionMember->intern->full_name]);
            return redirect()->route('admin.missions.show', $missionMember->mission_id)->with('error', 'Transmission rejected. Operative notified.');
        }

        return back();
    }

    public function distributeRewards(Mission $mission)
    {
        $mission->load('members');
        $members = $mission->members;
        
        // Validation: Check if mission is already closed or empty
        if ($members->isEmpty()) {
             return back()->with('error', 'No operatives assigned to this directive.');
        }

        $totalPercent = $members->sum('contribution_percentage');
        
        // Single member edge case: Auto-assign 100% if not set
        if ($members->count() === 1 && $totalPercent == 0) {
             $members->first()->update(['contribution_percentage' => 100]);
             $totalPercent = 100;
             $members = $mission->members->fresh();
        }

        // Tolerance for floating point math
        if (abs($totalPercent - 100) > 0.01) { 
             return back()->with('error', 'DISTRIBUTION_ERROR: Total contribution must be exactly 100%. Current Load: ' . $totalPercent . '%');
        }

        \Illuminate\Support\Facades\DB::transaction(function() use ($mission, $members) {
            foreach ($members as $member) {
                // Skip if already processed
                if ($member->status === 'approved' || $member->status === 'rejected') continue;

                $rewards = $member->calculated_rewards;
                $intern = $member->intern;
                $oldRank = $intern->rank;

                // Update Member Record
                $member->update([
                    'final_personal_amount' => $rewards['personal'],
                    'final_farewell_amount' => $rewards['farewell'],
                    'status' => 'approved'
                ]);

                // Award XP
                if ($rewards['xp'] > 0) {
                    PointsLog::create([
                        'intern_id' => $member->intern_id,
                        'source' => 'mission_completion',
                        'points' => $rewards['xp'],
                        'reference_id' => $member->id,
                        'description' => 'Mission Reward: ' . $mission->title . ' (' . number_format($member->contribution_percentage) . '%)'
                    ]);
                }

                // Award Money: Personal
                if ($rewards['personal'] > 0) {
                    $pWallet = Wallet::where('intern_id', $member->intern_id)->where('type', 'personal')->first();
                    if ($pWallet) {
                        $pWallet->increment('balance', $rewards['personal']);
                        WalletTransaction::create([
                            'wallet_id' => $pWallet->id,
                            'source' => 'mission_reward',
                            'amount' => $rewards['personal'],
                            'direction' => 'credit',
                            'description' => 'Mission Reward: ' . $mission->title
                        ]);
                    }
                }

                // Award Money: Farewell
                if ($rewards['farewell'] > 0) {
                    $fWallet = Wallet::where('intern_id', $member->intern_id)->where('type', 'farewell')->first();
                    if ($fWallet) {
                        $fWallet->increment('balance', $rewards['farewell']);
                        WalletTransaction::create([
                            'wallet_id' => $fWallet->id,
                            'source' => 'mission_reward',
                            'amount' => $rewards['farewell'],
                            'direction' => 'credit',
                            'description' => 'Mission Reward: ' . $mission->title
                        ]);
                    }
                }
            }

            $mission->update(['status' => 'closed']);
            $this->audit('MISSION_COMPLETED', $mission, ['title' => $mission->title]);
        });

        return redirect()->route('admin.missions.show', $mission->id)->with('success', 'Rewards cross-referenced and distributed.');
    }

    public function assign(Request $request, Mission $mission)
{
    $request->validate([
        'intern_ids' => 'required|array',
        'intern_ids.*' => 'exists:interns,id',
    ]);

    $addedCount = 0;
    foreach ($request->intern_ids as $internId) {
        // Check availability
        if (!$mission->members()->where('intern_id', $internId)->exists()) {
            $intern = \App\Models\Intern::find($internId);

            MissionMember::create([
                'intern_id' => $intern->id,
                'mission_id' => $mission->id,
                'base_reward' => $mission->total_reward,
                'farewell_percent' => $mission->farewell_percentage,
                // Default contribution to 0 if multiple, user can adjust later
                'contribution_percentage' => 0, 
                'final_farewell_amount' => 0,
                'final_personal_amount' => 0,
                'status' => 'joined' // Skip approval
            ]);

            // Notification for private missions
            if ($mission->visibility === 'private' && $intern->user) {
                $intern->user->notify(new MissionAssigned($mission));
            }

            $addedCount++;
            
            $this->audit('MISSION_MEMBER_ASSIGNED', $mission, ['title' => $mission->title, 'intern' => $intern->full_name]);
        }
    }

    if ($addedCount > 0) {
        return back()->with('success', "$addedCount Operative(s) deployed to sector.");
    }

    return back()->with('error', 'No new operatives were added. They might already be assigned.');
}
}
