<?php

namespace App\Http\Controllers;

use App\Models\OtpRequest;
use App\Models\AuditLog;
use App\Models\User;
use App\Traits\RecordsActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminSecurityController extends Controller
{
    use RecordsActivity;

    public function index()
    {
        $otps = OtpRequest::with('intern.user')->latest()->limit(50)->get();
        
        $stats = [
            'total_24h' => OtpRequest::where('created_at', '>=', now()->subDay())->count(),
            'success_rate' => OtpRequest::where('created_at', '>=', now()->subDay())->whereNotNull('verified_at')->count(),
            'failed_attempts' => OtpRequest::where('created_at', '>=', now()->subDay())->sum('attempts'),
        ];

        $activeSessions = DB::table('sessions')->count();

        return view('admin.security.index', compact('otps', 'stats', 'activeSessions'));
    }

    public function purgeSessions()
    {
        DB::table('sessions')->truncate();
        $this->audit('SESSIONS_PURGED', null, ['reason' => 'GLOBAL_SECURITY_REBOOT']);

        return back()->with('success', 'Global session purge complete. All connections reset.');
    }
}
