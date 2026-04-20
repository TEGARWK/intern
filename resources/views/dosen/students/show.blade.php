@extends('layouts.app')

@section('content')
<div class="space-y-6 animate-system-boot">
    
    <!-- Header Protocol -->
    <div class="flex flex-col md:flex-row justify-between items-center gap-4 border-b border-white/10 pb-4 relative">
        <div class="absolute inset-0 bg-[linear-gradient(transparent_50%,rgba(0,168,255,0.02)_50%)] bg-[length:100%_4px] pointer-events-none mix-blend-screen -z-10"></div>
        
        <div>
            <h1 class="text-3xl font-heading font-bold text-white flex items-center gap-2">
                <span class="w-1.5 h-8 bg-system-blue shadow-[0_0_15px_#00A8FF]"></span>
                OPERATIVE_PROFILE_INSPECT
            </h1>
            <p class="text-xs text-text-dim font-heading uppercase tracking-widest mt-1">
                Subject: <span class="text-system-gold">{{ $student->full_name }}</span> 
                // Tracking assigned logs & performance metrics
            </p>
        </div>
        
        <a href="{{ route('dosen.students.index') }}" 
           class="px-4 py-2 border border-white/10 bg-white/5 hover:bg-white/10 text-white rounded text-xs font-bold uppercase tracking-widest transition-all hover:border-system-blue/50 flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Back_To_Roster
        </a>
    </div>

    <!-- 1. IDENTITAS & PROFIL -->
    <div class="glass-panel p-6 rounded-xl relative overflow-hidden mb-6">
        <div class="absolute inset-0 bg-grid-animate opacity-10 mix-blend-screen pointer-events-none"></div>

        <div class="flex flex-col md:flex-row items-start md:items-center gap-6 relative z-10">
            <!-- Profile Photo/Icon -->
            <div class="w-24 h-24 rounded-lg border-2 border-system-blue/50 bg-bg-deep shrink-0 flex items-center justify-center overflow-hidden relative group">
                <div class="absolute inset-0 border-[4px] border-system-blue/20 rounded-lg animate-[spin_10s_linear_infinite] group-hover:border-system-blue/50"></div>
                @if($student->photo_path)
                    <img src="{{ asset('storage/' . $student->photo_path) }}" class="w-full h-full object-cover relative z-10">
                @else
                    <span class="text-4xl font-heading font-bold text-system-blue/50 relative z-10">{{ substr($student->full_name, 0, 1) }}</span>
                @endif
                <!-- Corner accents -->
                <div class="absolute top-0 left-0 w-2 h-2 border-t-2 border-l-2 border-system-blue z-20"></div>
                <div class="absolute top-0 right-0 w-2 h-2 border-t-2 border-r-2 border-system-blue z-20"></div>
                <div class="absolute bottom-0 left-0 w-2 h-2 border-b-2 border-l-2 border-system-blue z-20"></div>
                <div class="absolute bottom-0 right-0 w-2 h-2 border-b-2 border-r-2 border-system-blue z-20"></div>
            </div>

            <!-- Profile Info -->
            <div class="flex-1 space-y-3 w-full">
                <div>
                    <h3 class="text-xl font-heading font-bold text-white tracking-widest flex items-center gap-2 uppercase">
                        {{ $student->full_name }}
                        <span class="text-xs text-system-blue bg-system-blue/10 px-2 py-1 rounded border border-system-blue/30 font-mono tracking-wider ml-2 shadow-[0_0_10px_rgba(0,168,255,0.2)]">
                            ID: {{ $student->intern_code }}
                        </span>
                    </h3>
                    <p class="text-sm border-l-2 border-system-gold pl-2 ml-1 mt-2 text-text-dim font-mono">
                        {{ $student->school_name }} <span class="text-white/30 mx-2">//</span> Batch: <span class="text-white">{{ $student->batch->name ?? 'UNKNOWN' }}</span>
                    </p>
                </div>

                <!-- Stats Grid -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mt-4 pt-4 border-t border-white/10">
                    <div>
                        <span class="block text-[10px] text-text-dim uppercase tracking-widest mb-1">Rank_Status</span>
                        <span class="text-sm font-bold text-system-blue bg-system-blue/10 px-2 py-0.5 rounded border border-system-blue/20 uppercase tracking-widest">
                            {{ $student->rank ?? 'UNRANKED' }}
                        </span>
                    </div>
                    <div>
                        <span class="block text-[10px] text-text-dim uppercase tracking-widest mb-1">Total_XP</span>
                        <span class="text-sm font-mono text-system-gold tracking-widest">{{ number_format($student->pointsLogs->sum('points')) }}</span>
                    </div>
                    <div>
                        <span class="block text-[10px] text-text-dim uppercase tracking-widest mb-1">Comm_Link_WA</span>
                        <span class="text-sm font-mono text-white">{{ $student->whatsapp_number ?? 'OFFLINE' }}</span>
                    </div>
                    <div>
                        <span class="block text-[10px] text-text-dim uppercase tracking-widest mb-1">Comm_Link_NET</span>
                        <span class="text-sm font-mono text-white">{{ $student->user->email ?? 'OFFLINE' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. DATA GRIDS -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        <!-- RIWAYAT LAPORAN MINGGUAN (LOGBOOK) -->
        <div class="glass-panel p-6 rounded-xl border-l-2 border-l-system-blue relative overflow-hidden flex flex-col h-[400px]">
            <h4 class="text-sm font-heading font-bold text-system-blue mb-4 border-b border-white/10 pb-3 tracking-widest uppercase flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Weekly_Log_Archive
            </h4>
            
            <div class="flex-1 overflow-y-auto custom-scrollbar pr-2 space-y-3 relative z-10">
                @forelse($student->weeklyReports as $report)
                    <div class="bg-white/5 border border-white/10 p-4 rounded hover:bg-white/10 hover:border-system-blue/30 transition-all group">
                        <div class="flex justify-between items-start mb-2">
                            <span class="text-xs font-mono text-gray-300">
                                <span class="text-system-gold">CYCLE:</span> {{ $report->start_date->format('d M') }} - {{ $report->end_date->format('d M Y') }}
                            </span>
                            <span class="px-2 py-0.5 text-[9px] font-bold uppercase tracking-widest rounded border 
                                {{ $report->status == 'approved' ? 'bg-green-500/10 border-green-500/30 text-green-400' : 
                                  ($report->status == 'revision' ? 'bg-system-danger/10 border-system-danger/30 text-system-danger' : 
                                  'bg-system-blue/10 border-system-blue/30 text-system-blue') }}">
                                {{ $report->status }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between mt-2">
                            <p class="text-[10px] text-text-dim font-mono flex items-center gap-1.5 uppercase tracking-widest">
                                <span class="w-1.5 h-1.5 rounded-full {{ $report->dailyLogs->count() > 0 ? 'bg-system-blue' : 'bg-gray-600' }}"></span>
                                {{ $report->dailyLogs->count() }} Data Entries Connected
                            </p>
                            @if(in_array($report->status, ['submitted', 'approved', 'revision']))
                                <a href="{{ route('dosen.logbook.show', $report->id) }}" class="text-[10px] font-bold text-system-blue hover:text-white uppercase tracking-widest px-2 py-1 border border-system-blue/30 rounded hover:bg-system-blue/20 transition-colors">
                                    INSPECT >
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-6 border border-dashed border-white/10 rounded text-center">
                        <span class="text-[10px] text-text-dim uppercase tracking-widest opacity-50">NO_ARCHIVE_DATA_FOUND</span>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- RIWAYAT IZIN / CUTI -->
        <div class="glass-panel p-6 rounded-xl border-l-2 border-l-system-gold relative overflow-hidden flex flex-col h-[400px]">
            <h4 class="text-sm font-heading font-bold text-system-gold mb-4 border-b border-white/10 pb-3 tracking-widest uppercase flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Leave_Request_Logs
            </h4>
            
            <div class="flex-1 overflow-y-auto custom-scrollbar pr-2 space-y-3 relative z-10">
                @forelse($student->leaveRequests ?? [] as $leave)
                    <div class="bg-white/5 border border-white/10 p-4 rounded hover:bg-white/10 hover:border-system-gold/30 transition-all group">
                        <div class="flex justify-between items-start mb-2">
                            <span class="text-xs font-mono text-gray-300">
                                <span class="text-system-gold">T-DATE:</span> {{ $leave->start_date->format('d M Y') }}
                            </span>
                            <span class="px-2 py-0.5 text-[9px] font-bold uppercase tracking-widest rounded border 
                                {{ $leave->status == 'approved' ? 'bg-green-500/10 border-green-500/30 text-green-400' : 
                                  ($leave->status == 'rejected' ? 'bg-system-danger/10 border-system-danger/30 text-system-danger' : 
                                  'bg-system-gold/10 border-system-gold/30 text-system-gold') }}">
                                {{ $leave->status }}
                            </span>
                        </div>
                        <p class="text-xs text-text-dim mt-2 pl-2 border-l-2 border-white/10 italic">
                            Reason: {{ $leave->reason }}
                        </p>
                    </div>
                @empty
                    <div class="p-6 border border-dashed border-white/10 rounded text-center">
                        <span class="text-[10px] text-text-dim uppercase tracking-widest opacity-50">NO_LEAVE_RECORDS_DETECTED</span>
                    </div>
                @endforelse
            </div>
        </div>
        
    </div>
</div>
@endsection
