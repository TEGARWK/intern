<?php

namespace App\Http\Controllers;

use App\Models\Intern;
use App\Models\PointsLog;
use App\Services\RankRewardService;
use App\Traits\RecordsActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminGamificationController extends Controller
{
    use RecordsActivity;

    protected $rankRewardService;

    public function __construct(RankRewardService $rankRewardService)
    {
        $this->rankRewardService = $rankRewardService;
    }

    public function index(Request $request)
    {
        $query = Intern::with('user')
            ->withSum('pointsLogs as total_points', 'points')
            ->orderByRaw('COALESCE(total_points, 0) DESC');

        if ($request->filled('batch_id')) {
            $query->where('batch_id', $request->batch_id);
        }

        if ($request->filled('search')) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            })->orWhere('intern_code', 'like', '%' . $request->search . '%');
        }

        $perPage = $request->input('per_page', 10);
        $interns = $query->paginate($perPage)->appends(request()->query());
        $batches = \App\Models\Batch::all();
        
        // Fetch ALL interns for the adjustment modal dropdown (searchable)
        $allInterns = Intern::with('user')->get()->sortBy('user.name');

        return view('admin.gamification.index', compact('interns', 'batches', 'allInterns'));
    }

    public function adjustXp(Request $request)
    {
        $request->validate([
            'intern_id' => 'required|exists:interns,id',
            'points' => 'required|integer',
            'reason' => 'required|string|max:255',
        ]);

        $log = PointsLog::create([
            'intern_id' => $request->intern_id,
            'source' => 'manual_adjustment',
            'points' => $request->points,
            'description' => $request->reason,
            'reference_id' => auth()->id(),
        ]);

        $intern = Intern::find($request->intern_id);
        
        // Clear cache for rank
        cache()->forget('rank_threshold_a');
        cache()->forget('rank_threshold_b');
        cache()->forget('rank_threshold_c');
        cache()->forget('rank_threshold_d');

        $intern->unsetRelation('pointsLogs');

        $this->audit('XP_ADJUSTED', $intern, [
            'points' => $request->points,
            'reason' => $request->reason
        ]);

        return back()->with('success', 'Operative consciousness shifted. XP adjusted.');
    }

    public function toggleSpecialRank(Request $request, Intern $intern)
    {
        $oldRank = $intern->rank;
        $intern->special_rank = $intern->special_rank === 'S' ? null : 'S';
        $intern->save();
        $newRank = $intern->rank;

        if ($newRank !== $oldRank) {
            $this->rankRewardService->checkAndGrantRewards($intern, $oldRank, $newRank);
        }

        $this->audit('SPECIAL_RANK_TOGGLED', $intern, [
            'rank' => $intern->special_rank ?? 'Auto'
        ]);

        return back()->with('success', 'Special rank status redefined for operative.');
    }
}
