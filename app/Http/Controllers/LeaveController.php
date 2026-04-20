<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\Intern;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LeaveController extends Controller
{
    public function index()
    {
        $intern = Intern::where('user_id', auth()->id())->firstOrFail();
        $requests = $intern->leaveRequests()->latest()->paginate(10);

        return view('intern.leave.index', compact('requests'));
    }

    public function create()
    {
        return view('intern.leave.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:permission,sick,other',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $intern = Intern::where('user_id', auth()->id())->firstOrFail();

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('leave_attachments', 'public');
        }

        LeaveRequest::create([
            'intern_id' => $intern->id,
            'type' => $request->type,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'reason' => $request->reason,
            'attachment_path' => $attachmentPath,
            'status' => 'pending',
        ]);

        return redirect()->route('intern.leave.index')->with('success', 'Your request has been transmitted. Waiting for command approval.');
    }

    public function destroy(LeaveRequest $leaveRequest)
    {
        // Ensure the intern owns this request
        $intern = Intern::where('user_id', auth()->id())->firstOrFail();
        
        if ($leaveRequest->intern_id !== $intern->id) {
            abort(403, 'Unauthorized action.');
        }

        // Only allow deleting pending requests
        if ($leaveRequest->status !== 'pending') {
            return back()->with('error', 'Cannot cancel a request that has already been processed.');
        }

        if ($leaveRequest->attachment_path) {
            Storage::disk('public')->delete($leaveRequest->attachment_path);
        }

        $leaveRequest->delete();

        return redirect()->route('intern.leave.index')->with('success', 'Request protocol terminated successfully.');
    }
}
