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
        $dosen_batch_id = Auth::user()->batch_id;

        // Mengambil seluruh mahasiswa yang berada pada batch yang sama dengan Dosen
        $query = Intern::with(['batch', 'user'])->where('batch_id', $dosen_batch_id);
        
        // Tetap menyertakan filter opsional dari request bila sewaktu-waktu ditambahkan filter UI,
        // namun untuk Dosen biasanya ini sudah difilter by exact batch di atas.
        if ($request->has('batch_id') && $request->batch_id == $dosen_batch_id) {
            $query->where('batch_id', $request->batch_id);
        }

        $students = $query->paginate(20);

        return view('dosen.students.index', compact('students'));
    }

    /**
     * Dosen: 2. Memiliki menu "Laporan" melihat laporan mingguan berstatus "Approved"
     */
    public function studentReports(Request $request)
    {
        $dosen_batch_id = Auth::user()->batch_id;

        // Mencari laporan yang sudah 'approved' hanya dari mahasiswa pada batch dosen
        $reports = WeeklyReport::with(['intern.user', 'dailyLogs'])
            ->whereHas('intern', function ($query) use ($dosen_batch_id) {
                $query->where('batch_id', $dosen_batch_id);
            })
            ->where('status', 'approved')
            ->latest('start_date')
            ->paginate(15);

        return view('dosen.reports.index', compact('reports'));
    }

    /**
     * Dosen: 3. Melihat halaman "Detail Mahasiswa" merangkum data laporan, XP, reward, dll.
     */
    public function showStudentDetail($intern_id)
    {
        $dosen_batch_id = Auth::user()->batch_id;

        // Pastikan mahasiswa tersebut benar-benar berada di batch yang sama
        $student = Intern::with([
            'user', 
            'batch', 
            'weeklyReports.dailyLogs',  // Riwayat laporan mingguan
            'leaveRequests',            // Riwayat izin (sudah ada)
            'pointsLogs',               // Cek XP / Gamifikasi
            'wallets.transactions'      // Riwayat transaksi dompet (Reward)
        ])
        ->where('batch_id', $dosen_batch_id)
        ->findOrFail($intern_id);

        return view('dosen.students.show', compact('student'));
    }

    /**
     * Dosen: 4. Melihat detail (INSPECT) laporan mingguan mahasiswa bimbingannya.
     */
    public function showLogbookDetail(WeeklyReport $weeklyReport)
    {
        $dosen_batch_id = Auth::user()->batch_id;

        // Pastikan laporan ini milik mahasiswa yang berada pada batch yang sama dengan Dosen
        if ($weeklyReport->intern->batch_id !== $dosen_batch_id) {
            abort(403, 'Akses ditolak: Mahasiswa bukan bimbingan Anda.');
        }

        if ($weeklyReport->status !== 'approved') {
            abort(403, 'Akses ditolak: Hanya laporan berstatus approved yang dapat diakses.');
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
        $dosen_batch_id = Auth::user()->batch_id;

        // Pastikan laporan ini milik mahasiswa yang berada pada batch yang sama dengan Dosen
        if ($weeklyReport->intern->batch_id !== $dosen_batch_id) {
            abort(403, 'Akses ditolak: Mahasiswa bukan bimbingan Anda.');
        }

        if ($weeklyReport->status !== 'approved') {
            abort(403, 'Akses ditolak: Hanya laporan berstatus approved yang dapat diakses.');
        }

        $weeklyReport->load('dailyLogs');
        $intern = $weeklyReport->intern->load('batch');

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('export.logbook-pdf', compact('weeklyReport', 'intern'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('Logbook_' . str_replace(' ', '_', $intern->full_name) . '_Minggu_' . $weeklyReport->week_number . '.pdf');
    }
}
