<?php

namespace App\Http\Controllers\Logbook;

use Carbon\Carbon;
use App\Models\DailyLog;
use App\Models\WeeklyReport;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class InternLogbookController extends Controller
{
    private function currentInternId(): int
    {
        $internProfile = Auth::user()?->internProfile;

        abort_unless($internProfile, 403, 'Profil intern belum lengkap. Hubungi admin.');

        return $internProfile->id;
    }

    /**
     * Tampilkan daftar laporan mingguan untuk Mahasiswa.
     */
    public function index()
    {
        $intern_id = $this->currentInternId();
        
        // Mengambil daftar laporan mingguan intern ybs
        $weeklyReports = WeeklyReport::where('intern_id', $intern_id)
            ->orderByDesc('start_date')
            ->paginate(10);

        return view('intern.logbook.index', compact('weeklyReports'));
    }

    /**
     * Buat sebuah Laporan Mingguan baru 
     */
    public function storeWeeklyReport(Request $request)
    {
        $request->validate([
            'week_number' => 'required|integer|min:1',
            'start_date' => 'required|date',
        ]);

        $intern_id = $this->currentInternId();
        $startDate = Carbon::parse($request->start_date);

        if ($startDate->dayOfWeek !== Carbon::MONDAY) {
            return back()->with('error', 'Tanggal mulai laporan harus hari Senin.');
        }
        
        // Asumsi laporan magang dari start_date sampai +4 hari ke depan (Senin ke Jumat)
        $endDate = $startDate->copy()->addDays(4);

        // Cek jika sudah ada report untuk minggu tersebut / di tanggal tersebut
        $exists = WeeklyReport::where('intern_id', $intern_id)
            ->where(function($query) use ($startDate, $request) {
                $query->where('start_date', $startDate->toDateString())
                      ->orWhere('week_number', $request->week_number);
            })->exists();

        if ($exists) {
            return back()->with('error', 'Laporan mingguan untuk tanggal mulai atau minggu ini sudah pernah dibuat.');
        }

        WeeklyReport::create([
            'intern_id' => $intern_id,
            'week_number' => $request->week_number,
            'start_date' => $startDate->toDateString(),
            'end_date' => $endDate->toDateString(),
            'status' => 'draft'
        ]);

        return back()->with('success', 'Laporan mingguan baru berhasil dibuat. Silakan klik laporan tersebut untuk mengisi log harian.');
    }

    /**
     * Tampilkan detail laporan mingguan (tempat form pengisian harian)
     */
    public function show(WeeklyReport $weeklyReport)
    {
        if ($weeklyReport->intern_id !== $this->currentInternId()) {
            abort(403);
        }

        // Group all daily logs by date (multiple activities per day)
        $dailyLogs = $weeklyReport->dailyLogs
            ->sortBy('start_time')
            ->groupBy(function($item) {
                return $item->date->format('Y-m-d');
            });

        $startOfWeek = Carbon::parse($weeklyReport->start_date);
        $endOfWeek = Carbon::parse($weeklyReport->end_date);
        $today = Carbon::today();

        return view('intern.logbook.show', compact('weeklyReport', 'dailyLogs', 'startOfWeek', 'endOfWeek', 'today'));
    }

    /**
     * Store a new daily log activity (supports multiple per day).
     */
    public function saveDailyLog(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'activity' => 'required|string',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'weekly_report_id' => 'required|exists:weekly_reports,id'
        ]);

        $intern_id = $this->currentInternId();
        $inputDate = Carbon::parse($request->date);
        $today = Carbon::today();

        $weeklyReport = WeeklyReport::where('intern_id', $intern_id)
                                    ->findOrFail($request->weekly_report_id);

        // 1. Business Logic RESTRICTION
        if ($inputDate->isAfter($today)) {
            return back()->with('error', 'Anda tidak bisa mengisi logbook untuk hari yang belum terlewati.');
        }

        if ($inputDate->isBefore(Carbon::parse($weeklyReport->start_date)) || $inputDate->isAfter(Carbon::parse($weeklyReport->end_date))) {
             return back()->with('error', 'Tanggal log berada di luar rentang laporan mingguan yang dipilih.');
        }

        if (in_array($weeklyReport->status, ['submitted', 'approved'])) {
            return back()->with('error', 'Laporan minggu ini sudah dikunci (submitted/approved).');
        }

        // 2. Insert a new Daily Log (multiple allowed per day)
        DailyLog::create([
            'weekly_report_id' => $weeklyReport->id,
            'date'             => $inputDate->toDateString(),
            'activity'         => $request->activity,
            'start_time'       => $request->start_time,
            'end_time'         => $request->end_time,
        ]);

        return back()->with('success', 'Aktivitas harian berhasil ditambahkan.');
    }

    /**
     * Delete a specific daily log activity.
     */
    public function deleteDailyLog(DailyLog $dailyLog)
    {
        $intern_id = $this->currentInternId();
        $weeklyReport = $dailyLog->weeklyReport;

        if ($weeklyReport->intern_id !== $intern_id) {
            abort(403);
        }

        if (in_array($weeklyReport->status, ['submitted', 'approved'])) {
            return back()->with('error', 'Laporan minggu ini sudah dikunci, tidak bisa menghapus aktivitas.');
        }

        $dailyLog->delete();

        return back()->with('success', 'Aktivitas berhasil dihapus.');
    }

    /**
     * Submit Laporan Mingguan ke Admin / Dosen
     */
    public function submitWeeklyReport(Request $request, WeeklyReport $weeklyReport)
    {
        if ($weeklyReport->intern_id !== $this->currentInternId()) {
            abort(403);
        }

        $today = Carbon::today();

        // if (!in_array($today->dayOfWeek, [Carbon::FRIDAY, Carbon::SATURDAY, Carbon::SUNDAY])) {
        //      return back()->with('error', 'Pengumpulan laporan hanya bisa dilakukan pada akhir pekan (Jumat/Sabtu/Minggu).');
        // }

        if ($weeklyReport->status === 'approved') {
            return back()->with('error', 'Laporan sudah disetujui sebelumnya.');
        }

        $weeklyReport->update(['status' => 'submitted']);

        return back()->with('success', 'Laporan mingguan berhasil di-submit ke sistem.');
    }

    /**
     * Generate PDF untuk Laporan Mingguan
     */
    public function exportPdf(WeeklyReport $weeklyReport)
    {
        if ($weeklyReport->intern_id !== $this->currentInternId()) {
            abort(403);
        }

        $weeklyReport->load('dailyLogs', 'reviewer');
        $intern = Auth::user()->internProfile->load('batch', 'user');

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('export.logbook-pdf', compact('weeklyReport', 'intern'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('Logbook_' . str_replace(' ', '_', $intern->full_name) . '_Minggu_' . $weeklyReport->start_date . '.pdf');
    }
}
