<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\Intern;
use App\Traits\RecordsActivity;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminLeaveController extends Controller
{
    use RecordsActivity;

    public function index(Request $request)
    {
        $query = LeaveRequest::with(['intern.user', 'approver']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('intern_id')) {
            $query->where('intern_id', $request->intern_id);
        }

        $requests = $query->latest()->paginate(15);
        $interns = Intern::with('user')->get();

        return view('admin.leave.index', compact('requests', 'interns'));
    }

    public function approve(Request $request, LeaveRequest $leaveRequest)
    {
        $leaveRequest->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'admin_notes' => $request->admin_notes
        ]);

        $this->audit('LEAVE_APPROVED', $leaveRequest, [
            'intern' => $leaveRequest->intern->full_name,
            'type' => $leaveRequest->type,
            'dates' => $leaveRequest->start_date->format('Y-m-d') . ' to ' . $leaveRequest->end_date->format('Y-m-d')
        ]);

        return back()->with('success', 'Leave request approved for ' . $leaveRequest->intern->full_name);
    }

    public function reject(Request $request, LeaveRequest $leaveRequest)
    {
        $leaveRequest->update([
            'status' => 'rejected',
            'admin_notes' => $request->admin_notes
        ]);

        $this->audit('LEAVE_REJECTED', $leaveRequest, [
            'intern' => $leaveRequest->intern->full_name,
            'reason_rejected' => $request->admin_notes
        ]);

        return back()->with('error', 'Leave request rejected for ' . $leaveRequest->intern->full_name);
    }

    public function store(Request $request)
    {
        $request->validate([
            'intern_id' => 'required|exists:interns,id',
            'type' => 'required|in:permission,sick,other',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string',
        ]);

        $leave = LeaveRequest::create([
            'intern_id' => $request->intern_id,
            'type' => $request->type,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'reason' => $request->reason,
            'status' => 'approved', // Admin manual entry is auto-approved
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        $this->audit('LEAVE_MANUAL_ENTRY', $leave, [
            'intern' => $leave->intern->full_name,
            'type' => $leave->type
        ]);

        return back()->with('success', 'Leave record created effectively.');
    }
}
