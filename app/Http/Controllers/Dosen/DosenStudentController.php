<?php

namespace App\Http\Controllers\Dosen;

use App\Models\Intern;
use App\Models\WeeklyReport;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DosenStudentController extends Controller
{
    /**
     * Dosen: 1. Melihat daftar seluruh mahasiswa magang bimbingannya.
     */
    public function myStudents(Request $request)
    {
        $dosen_user = Auth::user();
        $dosen_id = $dosen_user->id;
        $viewType = $request->get('type', 'assigned'); // 'assigned' or 'all_batch'

        // Ambil batch dari Dosen, atau jika kosong ambil dari mahasiswa bimbingannya yang pertama
        $dosen_batch_id = $dosen_user->batch_id;
        if (!$dosen_batch_id) {
            $firstAssigned = Intern::where('dosen_id', $dosen_id)->first();
            $dosen_batch_id = $firstAssigned ? $firstAssigned->batch_id : null;
        }

        $query = Intern::with(['batch', 'user']);
        
        if ($viewType === 'all_batch' && $dosen_batch_id) {
            $query->where('batch_id', $dosen_batch_id);
        } else {
            // Default: Lihat yang bimbingan sendiri dulu
            $query->where('dosen_id', $dosen_id);
        }

        if ($request->has('search')) {
            $query->where('full_name', 'like', '%' . $request->search . '%');
        }

        $students = $query->paginate(20);

        return view('dosen.students.index', compact('students', 'viewType', 'dosen_batch_id'));
    }

    /**
     * Dosen: 2. Memiliki menu "Laporan" melihat laporan mingguan berstatus "Approved"
     */
    public function studentReports(Request $request)
    {
        $dosen_user = Auth::user();
        $dosen_id = $dosen_user->id;
        $dosen_batch_id = $dosen_user->batch_id;

        // Mencari laporan dari mahasiswa bimbingan sendiri (dosen_id) OR mahasiswa di batch yang sama
        $reports = WeeklyReport::with(['intern.user', 'dailyLogs'])
            ->whereHas('intern', function ($query) use ($dosen_id, $dosen_batch_id) {
                $query->where('dosen_id', $dosen_id);
                if ($dosen_batch_id) {
                    $query->orWhere('batch_id', $dosen_batch_id);
                }
            })
            ->whereIn('status', ['submitted', 'approved']) // Izinkan Dosen lihat yang baru disubmit juga
            ->latest('start_date')
            ->paginate(15);

        return view('dosen.reports.index', compact('reports'));
    }

    /**
     * Dosen: 3. Melihat halaman "Detail Mahasiswa" merangkum data laporan, XP, reward, dll.
     */
    public function showStudentDetail($intern_id)
    {
        $dosen_user = Auth::user();
        $dosen_id = $dosen_user->id;
        $dosen_batch_id = $dosen_user->batch_id;

        // Cari mahasiswa dengan filter: Milik bimbingan saya OR berada di batch saya
        $student = Intern::with([
            'user', 
            'batch', 
            'weeklyReports.dailyLogs',  
            'leaveRequests',            
            'pointsLogs',               
            'wallets.transactions',
            'missionMembers.mission',   
            'attendanceLogs' => function($q) {
                $q->orderBy('scan_time', 'desc')->take(20); 
            }
        ])
        ->where(function($query) use ($dosen_id, $dosen_batch_id) {
            $query->where('dosen_id', $dosen_id);
            if ($dosen_batch_id) {
                $query->orWhere('batch_id', $dosen_batch_id);
            }
        })
        ->findOrFail($intern_id);

        return view('dosen.students.show', compact('student'));
    }

    /**
     * Dosen: 4. Melihat detail (INSPECT) laporan mingguan mahasiswa bimbingannya.
     */
    public function showLogbookDetail(WeeklyReport $weeklyReport)
    {
        $dosen_user = Auth::user();
        $dosen_id = $dosen_user->id;
        $dosen_batch_id = $dosen_user->batch_id;

        // Pastikan laporan ini milik mahasiswa bimbingannya ATAU mahasiswa dalam batch yang sama
        $isAssigned = $weeklyReport->intern->dosen_id === $dosen_id;
        $isSameBatch = $dosen_batch_id && ($weeklyReport->intern->batch_id === $dosen_batch_id);

        if (!$isAssigned && !$isSameBatch) {
            abort(403, 'Akses ditolak: Mahasiswa bukan bimbingan Anda.');
        }

        // Dosen bisa melihat laporan submitted, approved, atau yang sedang revisi
        if (!in_array($weeklyReport->status, ['submitted', 'approved', 'revision'])) {
            abort(403, 'Akses ditolak: Laporan belum dapat diakses.');
        }

        $dailyLogs = $weeklyReport->dailyLogs->sortBy('start_time')->groupBy(function($item) {
            return $item->date->format('Y-m-d');
        });

        $startOfWeek = \Carbon\Carbon::parse($weeklyReport->start_date);
        $endOfWeek = \Carbon\Carbon::parse($weeklyReport->end_date);
        $today = \Carbon\Carbon::today();

        // Return the dedicated Dosen view which excludes Admin-only features
        return view('dosen.logbook.show', compact('weeklyReport', 'dailyLogs', 'startOfWeek', 'endOfWeek', 'today'));
    }

    /**
     * Dosen: 5. Download (Export) Laporan Mingguan Mahasiswa bimbingannya ke format PDF.
     */
    public function exportPdf(WeeklyReport $weeklyReport)
    {
        $dosen_user = Auth::user();
        $dosen_id = $dosen_user->id;
        $dosen_batch_id = $dosen_user->batch_id;

        // Pastikan laporan ini milik mahasiswa bimbingannya ATAU mahasiswa dalam batch yang sama
        $isAssigned = $weeklyReport->intern->dosen_id === $dosen_id;
        $isSameBatch = $dosen_batch_id && ($weeklyReport->intern->batch_id === $dosen_batch_id);

        if (!$isAssigned && !$isSameBatch) {
            abort(403, 'Akses ditolak: Mahasiswa bukan bimbingan Anda.');
        }

        if (!in_array($weeklyReport->status, ['submitted', 'approved'])) {
            abort(403, 'Akses ditolak: Hanya laporan berstatus submitted atau approved yang dapat di-export.');
        }

        $weeklyReport->load('dailyLogs');
        $intern = $weeklyReport->intern->load('batch');

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('export.logbook-pdf', compact('weeklyReport', 'intern'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('Logbook_' . str_replace(' ', '_', $intern->full_name) . '_Minggu_' . $weeklyReport->week_number . '.pdf');
    }
}
