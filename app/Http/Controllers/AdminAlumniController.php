<?php

namespace App\Http\Controllers;

use App\Models\Intern;
use App\Models\Certificate;
use App\Traits\RecordsActivity;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminAlumniController extends Controller
{
    use RecordsActivity;

    public function index(Request $request)
    {
        $query = Intern::where('status', 'alumni')->with(['user', 'batch'])->latest();

        if ($request->filled('batch_id')) {
            $query->where('batch_id', $request->batch_id);
        }

        if ($request->filled('search')) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            })->orWhere('intern_code', 'like', '%' . $request->search . '%');
        }

        $alumni = $query->paginate(15);
        $batches = \App\Models\Batch::all();

        return view('admin.alumni.index', compact('alumni', 'batches'));
    }

    public function certificate(Intern $intern)
    {
        if ($intern->status !== 'alumni') {
            return back()->with('error', 'Certification only available for Alumni Status.');
        }

        $intern->load(['user', 'batch']);
        
        // Generate or fetch certificate number
        $cert = Certificate::firstOrCreate([
            'intern_id' => $intern->id
        ], [
            'certificate_number' => 'CERT-' . date('Y') . '-' . str_pad($intern->id, 4, '0', STR_PAD_LEFT),
            'issued_at' => now(),
            'pdf_path' => 'archived' // Placeholder
        ]);

        $pdf = Pdf::loadView('admin.alumni.certificate_pdf', compact('intern', 'cert'))
            ->setPaper('a4', 'landscape');

        $this->audit('CERTIFICATE_GENERATED', $intern, ['cert_no' => $cert->certificate_number]);

        return $pdf->download($cert->certificate_number . '.pdf');
    }
}
