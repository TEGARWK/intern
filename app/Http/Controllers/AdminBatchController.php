<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Gallery;
use App\Traits\RecordsActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminBatchController extends Controller
{
    use RecordsActivity;

    public function index()
    {
        $batches = Batch::withCount('interns')->latest()->get();
        return view('admin.batches.index', compact('batches'));
    }

    public function create()
    {
        return view('admin.batches.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'year' => 'required|integer|min:2000|max:2099',
            'is_active' => 'required|boolean',
            'supervisor_name' => 'nullable|string|max:255',
            'supervisor_title' => 'nullable|string|max:255',
        ]);

        $batch = Batch::create([
            'name' => $request->name,
            'year' => $request->year,
            'is_active' => $request->is_active,
            'supervisor_name' => $request->supervisor_name,
            'supervisor_title' => $request->supervisor_title,
        ]);

        $this->audit('BATCH_CREATED', $batch, ['name' => $batch->name]);

        return redirect()->route('admin.batches.index')->with('success', 'New batch sector initialized.');
    }

    public function edit(Batch $batch)
    {
        $galleryImages = Gallery::where('type', 'photo')->latest()->get();
        return view('admin.batches.edit', compact('batch', 'galleryImages'));
    }

    public function update(Request $request, Batch $batch)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'year' => 'required|integer|min:2000|max:2099',
            'is_active' => 'required|boolean',
            'supervisor_name' => 'nullable|string|max:255',
            'supervisor_title' => 'nullable|string|max:255',
            'company_stamp_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'company_stamp_path' => 'nullable|string',
        ]);

        $stampPath = $batch->company_stamp_path;

        // Priority 1: new file upload
        if ($request->hasFile('company_stamp_file')) {
            // Delete old stamp if exists
            if ($stampPath) Storage::disk('public')->delete($stampPath);
            $stampPath = $request->file('company_stamp_file')->store('company-stamps', 'public');
        }
        // Priority 2: gallery path selection
        elseif ($request->filled('company_stamp_path')) {
            $stampPath = $request->company_stamp_path;
        }

        $batch->update([
            'name' => $request->name,
            'year' => $request->year,
            'is_active' => $request->is_active,
            'supervisor_name' => $request->supervisor_name,
            'supervisor_title' => $request->supervisor_title,
            'company_stamp_path' => $stampPath,
        ]);

        $this->audit('BATCH_UPDATED', $batch);

        return redirect()->route('admin.batches.index')->with('success', 'Batch configuration updated.');
    }

    public function toggleStatus(Batch $batch)
    {
        $batch->update(['is_active' => !$batch->is_active]);
        
        $this->audit('BATCH_STATUS_TOGGLED', $batch, [
            'status' => $batch->is_active ? 'active' : 'inactive'
        ]);

        return back()->with('success', 'Batch operational status toggled.');
    }

    public function destroy(Batch $batch)
    {
        \Illuminate\Support\Facades\DB::transaction(function () use ($batch) {
            // Load interns to delete their associated users and data
            $batch->load('interns.user');

            foreach ($batch->interns as $intern) {
                // Delete all cascaded relationships for the intern
                $intern->wallets()->delete();
                $intern->attendanceLogs()->delete();
                $intern->pointsLogs()->delete();
                $intern->missionMembers()->delete();
                $intern->leaveRequests()->delete();
                $intern->certificates()->delete();
                
                $user = $intern->user;
                
                // Delete the intern profile first
                $intern->delete();
                
                // Delete the user account
                if ($user) {
                    $user->delete();
                }
            }

            // Cleanup any related galleries
            if (method_exists($batch, 'galleries')) {
                $batch->galleries()->delete();
            }

            $this->audit('BATCH_DELETED', null, [
                'id' => $batch->id, 
                'name' => $batch->name,
                'interns_purged' => $batch->interns->count()
            ]);

            $batch->delete();
        });

        return redirect()->route('admin.batches.index')->with('success', 'Batch sector and all associated operative data have been purged from the system.');
    }
}
