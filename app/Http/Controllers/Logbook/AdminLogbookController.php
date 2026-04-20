<?php

namespace App\Http\Controllers\Logbook;

use App\Models\WeeklyReport;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class AdminLogbookController extends Controller
{
    /**
     * Tampilkan daftar laporan mingguan dari mahasiswa.
     * Biasanya difilter berdasarkan status (submitted, approved, revision)
     */
    public function index(Request $request)
    {
        $status = $request->get('status', 'submitted'); 
        
        $reports = WeeklyReport::with('intern.user')
            ->where('status', $status)
            ->latest('updated_at')
            ->paginate(20);

        return view('admin.logbook.index', compact('reports', 'status'));
    }

    /**
     * Halaman detail review logbook oleh admin.
     */
    public function show(WeeklyReport $weeklyReport)
    {
        $weeklyReport->load('dailyLogs', 'intern.user', 'intern.batch');
        
        $dailyLogs = $weeklyReport->dailyLogs->sortBy('start_time')->groupBy(function($item) {
            return $item->date->format('Y-m-d');
        });

        return view('admin.logbook.show', compact('weeklyReport', 'dailyLogs'));
    }

    /**
     * Review laporan mingguan: bisa disetujui atau dikembalikan untuk revisi.
     */
    public function review(Request $request, WeeklyReport $weeklyReport)
    {
        $request->validate([
            'status' => 'required|in:approved,revision',
            'review_notes' => 'nullable|string',
        ]);

        if ($weeklyReport->status !== 'submitted' && $weeklyReport->status !== 'revision') {
            return back()->with('error', 'Hanya laporan berstatus submitted/revision yang bisa di-review.');
        }

        $weeklyReport->update([
            'status' => $request->status,
            'review_notes' => $request->review_notes,
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        if ($request->status === 'approved') {
            // Find Dosen that supervises this intern's batch
            $dosens = \App\Models\User::where('role', 'dosen')
                ->where('batch_id', $weeklyReport->intern->batch_id)
                ->get();
            
            if ($dosens->isNotEmpty()) {
                \Illuminate\Support\Facades\Notification::send($dosens, new \App\Notifications\LogbookApprovedNotification($weeklyReport));
            }
        }

        return redirect()->route('admin.logbook.index', ['status' => 'submitted'])
                         ->with('success', 'Laporan berhasil divalidasi dengan status: ' . strtoupper($request->status));
    }

    /**
     * Download (Export) Laporan Mingguan Mahasiswa ke format PDF.
     */
    public function exportPdf(WeeklyReport $weeklyReport)
    {
        $weeklyReport->load('dailyLogs');
        $intern = $weeklyReport->intern->load('batch');

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('export.logbook-pdf', compact('weeklyReport', 'intern'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('Logbook_' . str_replace(' ', '_', $intern->full_name) . '_Minggu_' . $weeklyReport->week_number . '.pdf');
    }
}
