@extends('layouts.app')

@section('content')
<div class="space-y-6 animate-system-boot pb-20">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-end gap-4 border-b border-white/10 pb-4">
        <div>
            <h1 class="text-3xl font-heading font-bold text-white flex items-center gap-2">
                <span class="w-1.5 h-8 bg-system-blue shadow-[0_0_15px_#00A8FF]"></span>
                ATTENDANCE_AUDIT
            </h1>
            <p class="text-xs text-text-dim font-heading uppercase tracking-widest mt-1">Daily Log Synchronization // Anomaly Detection</p>
        </div>
        
        <div class="flex items-center gap-4 bg-white/5 border border-white/10 px-4 py-2 rounded-xl">
             <span class="text-[10px] text-text-dim uppercase font-bold">Selected_Date</span>
             <span class="text-xs font-mono text-white">{{ Carbon\Carbon::parse($date)->format('Y-m-d') }}</span>
        </div>
    </div>

    <!-- Filters & Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Search Filter -->
        <div class="lg:col-span-8 glass-panel p-4 rounded-xl">
            <form action="{{ route('admin.attendance.index') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-center h-full">
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 flex-1 w-full">
                    <!-- Date Filter -->
                    <div class="space-y-1">
                        <label class="text-[9px] uppercase font-bold text-text-dim ml-1">Timeline</label>
                        <input type="date" name="date" value="{{ $date }}" 
                            class="w-full bg-bg-deep border border-white/10 rounded-lg px-3 py-2 text-xs text-white focus:border-system-blue outline-none transition-all">
                    </div>
                    <!-- Status Filter -->
                    <div class="space-y-1">
                        <label class="text-[9px] uppercase font-bold text-text-dim ml-1">Signal_Type</label>
                        <select name="status" class="w-full bg-bg-deep border border-white/10 rounded-lg px-3 py-2 text-xs text-white outline-none focus:border-system-blue transition-all">
                            <option value="">All Status</option>
                            <option value="normal" {{ request('status') == 'normal' ? 'selected' : '' }}>Normal</option>
                            <option value="flagged" {{ request('status') == 'flagged' ? 'selected' : '' }}>Flagged (Anomaly)</option>
                            <option value="need_approval" {{ request('status') == 'need_approval' ? 'selected' : '' }}>Needs Audit</option>
                            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Sync Approved</option>
                            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Invalidated</option>
                        </select>
                    </div>
                    <!-- Intern Filter -->
                    <div class="space-y-1">
                        <label class="text-[9px] uppercase font-bold text-text-dim ml-1">Operative</label>
                        <select name="intern_id" class="w-full bg-bg-deep border border-white/10 rounded-lg px-3 py-2 text-xs text-white outline-none focus:border-system-blue transition-all">
                            <option value="">All Personnel</option>
                            @foreach($interns as $intern)
                                <option value="{{ $intern->id }}" {{ request('intern_id') == $intern->id ? 'selected' : '' }}>{{ $intern->user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="w-full px-4 py-2 bg-white/5 border border-white/10 rounded-lg text-[10px] font-bold text-white uppercase hover:bg-white/10 transition-all">
                            Search_Matrix
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Quick Permission (Izin/Sakit) -->
        <div class="lg:col-span-4 glass-panel p-4 rounded-xl border-l-4 border-l-system-gold">
            <h4 class="text-[10px] font-heading font-bold text-system-gold uppercase mb-3 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                Override: Excused Absence
            </h4>
            <form action="{{ route('admin.attendance.permission') }}" method="POST" class="space-y-3">
                @csrf
                <input type="hidden" name="date" value="{{ $date }}">
                <div class="grid grid-cols-2 gap-3">
                    <select name="intern_id" required class="w-full bg-bg-deep border border-yellow-500/30 rounded-lg px-3 py-2 text-xs text-white outline-none focus:border-system-gold transition-all">
                        <option value="" disabled selected>Select Operative</option>
                        @foreach($interns as $intern)
                            <option value="{{ $intern->id }}">{{ $intern->user->name }}</option>
                        @endforeach
                    </select>
                    <select name="type" required class="w-full bg-bg-deep border border-yellow-500/30 rounded-lg px-3 py-2 text-xs text-white outline-none focus:border-system-gold transition-all">
                        <option value="permission">Izin (Keperluan Penting)</option>
                        <option value="sick">Sakit (Sick Leave)</option>
                    </select>
                </div>
                <div>
                    <textarea name="description" placeholder="Reason (e.g. Urusan Keluarga, Sakit Gigi)" required 
                        class="w-full bg-bg-deep border border-yellow-500/30 rounded-lg px-3 py-2 text-xs text-white outline-none focus:border-system-gold transition-all h-20 resize-none"></textarea>
                </div>
                <button type="submit" class="w-full px-4 py-2 bg-system-gold/20 border border-system-gold/50 rounded-lg text-[9px] font-black text-system-gold uppercase hover:bg-system-gold hover:text-bg-deep transition-all">
                    Register_Excused_Status
                </button>
            </form>
        </div>
    </div>

    <!-- Attendance Table -->
    <div class="glass-panel rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white/5 border-b border-white/10">
                        <th class="p-4 text-[10px] uppercase font-bold text-text-dim tracking-widest">Timestamp</th>
                        <th class="p-4 text-[10px] uppercase font-bold text-text-dim tracking-widest">Operative</th>
                        <th class="p-4 text-[10px] uppercase font-bold text-text-dim tracking-widest">Transmission</th>
                        <th class="p-4 text-[10px] uppercase font-bold text-text-dim tracking-widest">Status</th>
                        <th class="p-4 text-[10px] uppercase font-bold text-text-dim tracking-widest text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($logs as $log)
                        <tr class="hover:bg-white/5 transition-colors group {{ $log->status === 'flagged' || $log->status === 'need_approval' ? 'bg-system-danger/5' : '' }}">
                            <td class="p-4">
                                <span class="text-xs font-mono text-white">{{ $log->scan_time->format('H:i:s') }}</span>
                                <span class="block text-[8px] text-text-dim uppercase tracking-tighter">{{ $log->scan_time->format('d M Y') }}</span>
                            </td>
                            <td class="p-4">
                                <div class="flex flex-col">
                                    <span class="text-sm font-bold text-white">{{ $log->intern->full_name }}</span>
                                    <span class="text-[10px] text-text-dim font-mono tracking-tighter">{{ $log->intern->intern_code }}</span>
                                </div>
                            </td>
                            <td class="p-4">
                                <span class="px-2 py-0.5 rounded text-[8px] font-bold border 
                                    {{ $log->scan_type === 'check_in' ? 'bg-green-500/10 text-green-500 border-green-500/30' : 
                                       ($log->scan_type === 'check_out' ? 'bg-system-blue/10 text-system-blue border-system-blue/30' : 
                                       ($log->scan_type === 'overtime_start' ? 'bg-purple-500/10 text-purple-500 border-purple-500/30' : 
                                       'bg-white/5 text-text-dim border-white/10')) }}">
                                    {{ strtoupper($log->scan_type) }}
                                </span>
                            </td>
                            <td class="p-4">
                                @if($log->status === 'flagged' || $log->status === 'need_approval')
                                    <div class="flex flex-col gap-1">
                                        <span class="px-2 py-0.5 w-max bg-system-danger text-white text-[8px] font-bold rounded animate-pulse">
                                            {{ strtoupper($log->status) }}
                                        </span>
                                        @if($log->flag_reason)
                                            <span class="text-[8px] text-system-danger font-mono italic max-w-[200px] truncate" title="{{ $log->flag_reason }}">
                                                REASON: {{ $log->flag_reason }}
                                            </span>
                                        @endif
                                    </div>
                                @else
                                    <span class="px-2 py-0.5 rounded text-[8px] font-bold border
                                        {{ $log->status === 'approved' || $log->status === 'normal' ? 'bg-green-500/10 text-green-500 border-green-500/30' : 
                                           ($log->status === 'rejected' ? 'bg-system-danger/10 text-system-danger border-system-danger/30' : 
                                           'bg-white/5 text-text-dim border-white/10') }}">
                                        {{ strtoupper($log->status) }}
                                    </span>
                                @endif
                            </td>
                            <td class="p-4 text-right">
                                <div class="flex justify-end gap-2">
                                    @if($log->status === 'flagged' || $log->status === 'need_approval')
                                        <form action="{{ route('admin.attendance.approve', $log->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="px-3 py-1 bg-green-500 text-white text-[9px] font-bold rounded uppercase hover:bg-green-600 transition-all">Approve</button>
                                        </form>
                                        <form action="{{ route('admin.attendance.reject', $log->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="px-3 py-1 bg-system-danger text-white text-[9px] font-bold rounded uppercase hover:bg-red-600 transition-all">Reject</button>
                                        </form>
                                    @else
                                        <span class="text-[8px] text-text-dim uppercase italic">Sector_Locked</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-12 text-center text-sm text-text-dim italic">NO_TRANSMISSION_RECORDS_FOR_THIS_TIMELINE</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($logs->hasPages())
            <div class="p-4 bg-white/5 border-t border-white/10">
                {{ $logs->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
