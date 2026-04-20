<?php

namespace App\Http\Controllers;

use App\Models\AttendanceLog;
use App\Models\Intern;
use App\Traits\RecordsActivity;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminAttendanceController extends Controller
{
    use RecordsActivity;

    public function index(Request $request)
    {
        $query = AttendanceLog::with(['intern.user', 'petugas']);

        // Date Filter
        $date = $request->query('date', Carbon::today()->toDateString());
        $query->whereDate('scan_time', $date);

        // Status Filter
        if ($request->filled('status')) {
            if ($request->status === 'flagged') {
                $query->whereIn('status', ['flagged', 'need_approval']);
            } else {
                $query->where('status', $request->status);
            }
        }

        // Intern Filter
        if ($request->filled('intern_id')) {
            $query->where('intern_id', $request->intern_id);
        }

        $logs = $query->latest('scan_time')->paginate(30);
        $interns = Intern::with('user')->get();

        return view('admin.attendance.index', compact('logs', 'interns', 'date'));
    }

    public function approve(AttendanceLog $log)
    {
        $oldStatus = $log->status;
        $log->update(['status' => 'approved']);

        $this->audit('ATTENDANCE_APPROVED', $log, [
            'intern' => $log->intern->full_name,
            'old_status' => $oldStatus
        ]);

        return back()->with('success', 'Attendance log approved effectively.');
    }

    public function reject(AttendanceLog $log)
    {
        $oldStatus = $log->status;
        $log->update(['status' => 'rejected']);

        $this->audit('ATTENDANCE_REJECTED', $log, [
            'intern' => $log->intern->full_name,
            'old_status' => $oldStatus
        ]);

        return back()->with('error', 'Attendance log rejected and invalidated.');
    }

    /**
     * Log special status (Izin/Sakit) for an intern
     */
    public function logPermission(Request $request)
    {
        $request->validate([
            'intern_id' => 'required|exists:interns,id',
            'type' => 'required|in:permission,sick',
            'date' => 'required|date',
            'description' => 'required|string|max:255',
        ]);

        $intern = Intern::findOrFail($request->intern_id);
        $date = Carbon::parse($request->date);
        $source = 'attendance_' . $request->type; // attendance_permission or attendance_sick

        // Prevent double logging for same type on same date
        $exists = \App\Models\PointsLog::where('intern_id', $intern->id)
            ->where('source', $source)
            ->where('reference_id', $date->format('Ymd'))
            ->exists();

        if ($exists) {
            return back()->with('error', 'Operative already has a permission record for this date.');
        }

        \App\Models\PointsLog::create([
            'intern_id' => $intern->id,
            'source' => $source,
            'points' => 0, // No XP change for excused absence
            'description' => $request->description,
            'reference_id' => $date->format('Ymd')
        ]);

        $label = $request->type === 'permission' ? 'Izin (Keperluan Penting)' : 'Sakit (Sick Leave)';
        
        $this->audit('PERMISSION_LOGGED', $intern, [
            'type' => $label,
            'date' => $date->toDateString(),
            'notes' => $request->description
        ]);

        return back()->with('success', $label . ' record logged for ' . ($intern->full_name ?? $intern->user->name));
    }
}
