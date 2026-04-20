<?php

namespace App\Http\Controllers;

use App\Models\RankReward;
use App\Models\RankRewardClaim;
use App\Traits\RecordsActivity;
use Illuminate\Http\Request;

class AdminRankRewardController extends Controller
{
    use RecordsActivity;

    public function index()
    {
        $rewards = RankReward::orderByRaw("FIELD(rank_name, 'S', 'A', 'B', 'C', 'D', 'E')")->get();
        return view('admin.rank_rewards.index', compact('rewards'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'rank_name' => 'required|string|in:S,A,B,C,D',
            'reward_type' => 'required|string|in:money,item',
            'reward_value' => 'required|string',
            'description' => 'nullable|string',
        ]);

        $reward = RankReward::create($request->all());

        $this->audit('RANK_REWARD_CREATED', $reward, [
            'rank' => $reward->rank_name,
            'type' => $reward->reward_type,
            'value' => $reward->reward_value
        ]);

        return back()->with('success', 'Rank reward protocol initialized.');
    }

    public function destroy(RankReward $rankReward)
    {
        $rankReward->delete();
        return back()->with('success', 'Rank reward protocol terminated.');
    }

    public function claims(Request $request)
    {
        $query = RankRewardClaim::with(['intern.user', 'reward'])
            ->orderBy('created_at', 'DESC');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $claims = $query->paginate(20);
        return view('admin.rank_rewards.claims', compact('claims'));
    }

    public function processClaim(Request $request, RankRewardClaim $claim)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
            'admin_note' => 'nullable|string'
        ]);

        $claim->update([
            'status' => $request->status,
            'admin_note' => $request->admin_note,
            'processed_at' => now(),
            'processed_by' => auth()->id()
        ]);

        $this->audit('RANK_REWARD_CLAIM_PROCESSED', $claim->intern, [
            'reward' => $claim->reward->reward_value,
            'status' => $request->status
        ]);

        return back()->with('success', 'Claim status updated successfully.');
    }
}
