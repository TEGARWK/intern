<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Intern;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // 1. Get Top Performer from EACH Batch
        $topPerformers = collect();
        $allBatches = Batch::orderBy('year', 'desc')->get();

        foreach ($allBatches as $batch) {
            $champion = Intern::where('batch_id', $batch->id)
                ->with(['batch', 'user'])
                ->withSum('pointsLogs as total_points', 'points')
                ->orderByDesc('total_points')
                ->first();

            if ($champion && $champion->total_points > 0) {
                $topPerformers->push($champion);
            }
        }
        
        // Final Sort: Compare the champions against each other
        // Priority: Rank S > Highest XP
        $topPerformers = $topPerformers->sortByDesc(function ($intern) {
            $isRankS = $intern->rank === 'S'; 
            // Rank S gets a massive priority boost (1 Billion) to ensure it beats any normal XP
            return $isRankS ? (1000000000 + $intern->total_points) : $intern->total_points;
        })->values();

        // 2. Get All Batches with intern count (with search filter)
        $query = Batch::withCount('interns');
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('year', 'like', "%{$search}%");
            });
        }
        
        $batches = $query->orderBy('year', 'desc')
            ->orderBy('name', 'desc')
            ->paginate(12)
            ->appends($request->query());

        return view('welcome', compact('topPerformers', 'batches'));
    }

    public function showBatch(Batch $batch)
    {
        // Load interns with their rank
        $interns = $batch->interns()
            ->with('user')
            ->withSum('pointsLogs as total_points', 'points')
            ->orderByDesc('total_points')
            ->get()
            ->sortBy(function($intern) {
                $rankOrder = ['S' => 0, 'A' => 1, 'B' => 2, 'C' => 3, 'D' => 4, 'E' => 5];
                return $rankOrder[$intern->rank] ?? 6;
            });

        // Load gallery items grouped by title (event folders)
        $galleryFolders = Gallery::where('batch_id', $batch->id)
            ->get()
            ->groupBy('title')
            ->map(function ($items, $title) {
                return [
                    'title' => $title ?: 'Untitled Event',
                    'count' => $items->count(),
                    'thumbnail' => $items->first(),
                    'items' => $items,
                ];
            });

        return view('batch.show', compact('batch', 'interns', 'galleryFolders'));
    }

    public function protocol()
    {
        return view('protocol');
    }
}
