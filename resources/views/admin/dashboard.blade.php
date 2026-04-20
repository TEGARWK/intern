@extends('layouts.app')

@section('content')
<div class="space-y-6 pb-20">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-end gap-4 border-b border-white/10 pb-4">
        <div>
            <h1 class="text-3xl font-heading font-bold text-white flex items-center gap-2">
                <span class="w-1.5 h-8 bg-primary shadow-[0_0_15px_#e61e25]"></span>
                COMMAND_CENTER
            </h1>
            <p class="text-xs text-text-dim font-heading uppercase tracking-[0.2em] mt-1">Real-time System Oversight & Logic Control</p>
        </div>
        <div class="hidden md:block text-right">
             <span class="text-[10px] text-text-dim block uppercase mb-1">System_Clock</span>
             <span class="text-sm font-mono text-white">{{ now()->format('Y-m-d H:i:s') }}</span>
        </div>
    </div>

    <!-- KPI GRID: Top Layer -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Intern Stats -->
        <div class="glass-panel p-6 rounded-2xl relative overflow-hidden group">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-primary/10 blur-3xl rounded-full"></div>
            <div class="flex justify-between items-start mb-4">
                <h3 class="text-xs font-heading font-bold uppercase tracking-widest text-text-dim">Personnel_Status</h3>
                <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
            </div>
            <div class="flex items-baseline gap-4">
                <div class="flex flex-col">
                    <span class="text-4xl font-heading font-bold text-white text-glow">{{ $totalActiveInterns }}</span>
                    <span class="text-[10px] uppercase font-bold text-green-500">Active_Operatives</span>
                </div>
                <div class="flex flex-col border-l border-white/10 pl-4 ml-auto">
                    <span class="text-2xl font-heading font-bold text-text-dim">{{ $totalAlumni }}</span>
                    <span class="text-[10px] uppercase font-bold text-text-dim">Alumni</span>
                </div>
            </div>
        </div>

        <!-- Attendance Today -->
        <div class="glass-panel p-6 rounded-2xl relative overflow-hidden group">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-system-blue/10 blur-3xl rounded-full"></div>
            <h3 class="text-xs font-heading font-bold uppercase tracking-widest text-text-dim mb-4">Daily_Presence</h3>
            <div class="flex items-center gap-6">
                <div class="text-4xl font-heading font-bold text-white">{{ $presentTodayCount }}</div>
                <div class="flex-1">
                    <div class="w-full bg-white/5 h-1.5 rounded-full overflow-hidden">
                        @php
                            $attPercent = $totalActiveInterns > 0 ? ($presentTodayCount / $totalActiveInterns) * 100 : 0;
                        @endphp
                        <div class="h-full bg-system-blue shadow-[0_0_10px_#00A8FF]" style="width: {{ $attPercent }}%"></div>
                    </div>
                    <p class="text-[10px] uppercase text-text-dim mt-2 tracking-widest">{{ number_format($attPercent, 1) }}% Coverage</p>
                </div>
            </div>
        </div>

        <!-- Flagged/Needs Approval -->
        <a href="{{ route('admin.attendance.index', ['status' => 'flagged']) }}" class="glass-panel p-6 rounded-2xl relative overflow-hidden border-l-4 border-l-system-danger bg-system-danger/5 group cursor-pointer hover:bg-system-danger/10 transition-all block">
            <h3 class="text-xs font-heading font-bold uppercase tracking-widest text-system-danger mb-4">Critical_Anomalies</h3>
            <div class="flex items-center justify-between">
                <div class="text-4xl font-heading font-bold text-white">{{ $flaggedAttendanceCount }}</div>
                <div class="px-2 py-1 bg-system-danger text-white text-[10px] font-bold rounded uppercase animate-pulse">Needs_Action</div>
            </div>
            <p class="text-[10px] text-system-danger font-bold mt-2 uppercase tracking-widest">Flagged_Attendance_Logs</p>
        </a>

        <!-- Financial Overview -->
        <div class="glass-panel p-6 rounded-2xl relative overflow-hidden group">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-system-gold/10 blur-3xl rounded-full"></div>
            <h3 class="text-xs font-heading font-bold uppercase tracking-widest text-text-dim mb-4">Reward_Ledger</h3>
            <div class="text-2xl font-heading font-bold text-white mb-1">Rp {{ number_format($totalRewardDisbursed, 0, ',', '.') }}</div>
            <div class="flex justify-between items-center text-[10px] uppercase font-bold text-system-gold">
                <span>Total_Disbursed</span>
                <span>SYSTEM_OK</span>
            </div>
        </div>
    </div>

    <!-- MIDDLE LAYER: Operations & Financial Details -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Tabungan Perpisahan Stats -->
        <div class="glass-panel p-6 rounded-2xl flex flex-col justify-between">
            <h3 class="text-xs font-heading font-bold uppercase tracking-widest text-text-dim mb-6">Farewell_Savings_Pool</h3>
            
            @if($topContributor)
                <div class="p-4 bg-white/5 rounded-xl border border-white/5 mb-6">
                    <p class="text-[10px] uppercase font-bold text-text-dim mb-2">Top_Contributor</p>
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-bold text-white">{{ $topContributor->intern->user->name }}</span>
                        <span class="text-sm font-heading font-bold text-secondary">Rp {{ number_format($topContributor->balance, 0, ',', '.') }}</span>
                    </div>
                </div>
            @endif

            <div class="space-y-4">
                <div class="flex justify-between items-center text-xs">
                    <span class="text-text-dim uppercase">Total_Pool</span>
                    <span class="text-white font-bold">Rp {{ number_format(\App\Models\Wallet::where('type', 'farewell')->sum('balance'), 0, ',', '.') }}</span>
                </div>
                <div class="w-full bg-white/5 h-1 rounded-full">
                    <div class="h-full bg-secondary w-2/3 shadow-[0_0_10px_#9D00FF]"></div>
                </div>
            </div>
        </div>

        <!-- Active Missions Panel -->
        <div class="glass-panel p-6 rounded-2xl relative overflow-hidden">
            <h3 class="text-xs font-heading font-bold uppercase tracking-widest text-text-dim mb-6">Quest_Operations</h3>
            <div class="grid grid-cols-2 gap-4">
                <div class="text-center p-4 bg-black/20 rounded border border-white/5">
                    <span class="text-4xl font-heading font-bold text-white">{{ sprintf('%02d', $activeMissions) }}</span>
                    <span class="block text-[8px] uppercase text-text-dim mt-1">Open_Objectives</span>
                </div>
                <div class="text-center p-4 bg-black/20 rounded border border-white/5">
                    <span class="text-4xl font-heading font-bold text-system-gold">{{ sprintf('%02d', $completedMissionCount) }}</span>
                    <span class="block text-[8px] uppercase text-text-dim mt-1">Clears_Total</span>
                </div>
            </div>
            <div class="mt-6">
                <button class="w-full py-2 bg-white/5 text-xs font-heading font-bold text-white uppercase tracking-widest rounded border border-white/10 hover:bg-white hover:text-bg-deep transition-all">
                    Deploy_New_Quest
                </button>
            </div>
        </div>

        <!-- Pending Approvals (Action Panel) -->
        <div class="glass-panel p-6 rounded-2xl border-l-4 border-l-primary bg-gradient-to-br from-bg-glass to-primary/5">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xs font-heading font-bold uppercase tracking-widest text-white">Pending_Audits</h3>
                <span class="px-2 py-0.5 bg-primary text-white text-[10px] font-bold rounded">{{ $latestSubmissions->count() }} NEW</span>
            </div>
            
            <div class="space-y-3">
                @forelse($latestSubmissions as $submission)
                    <div class="flex items-center justify-between p-3 bg-black/30 rounded border border-white/5 hover:border-primary/30 transition-all">
                        <div class="max-w-[150px]">
                            <p class="text-sm font-heading font-bold text-white truncate">{{ $submission->mission->title }}</p>
                            <p class="text-[10px] text-text-dim">By: {{ $submission->intern->user->name }}</p>
                        </div>
                        <a href="{{ route('admin.missions.review', $submission->id) }}" class="text-[10px] font-heading uppercase text-primary border border-primary/30 hover:bg-primary hover:text-white px-3 py-1.5 rounded transition-all">Audit</a>
                    </div>
                @empty
                    <div class="py-8 text-center">
                        <p class="text-xs text-text-dim italic">NO_PENDING_SUBMISSIONS</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- BOTTOM LAYER: Top Per Batch Slider & Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        
        <!-- Top Operatives Per Batch -->
        <div class="lg:col-span-3 glass-panel p-6 rounded-2xl">
            <h3 class="text-xs font-heading font-bold uppercase tracking-widest text-text-dim mb-6">Elite_Operatives_By_Batch</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($topPerBatch as $topIntern)
                    <div class="flex items-center gap-4 p-4 bg-white/5 rounded-xl border border-white/10 group hover:border-system-gold transition-all">
                        <div class="w-12 h-12 rounded-lg shrink-0 overflow-hidden border border-white/10">
                            @if($topIntern->photo_path)
                                <img src="{{ asset('storage/'.$topIntern->photo_path) }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-bg-deep text-white/20 font-bold">#{{ $loop->iteration }}</div>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-bold text-white truncate">{{ $topIntern->full_name ?? $topIntern->user->name }}</p>
                            <div class="flex justify-between items-center mt-1">
                                <span class="text-[10px] text-system-gold font-bold">{{ number_format($topIntern->total_points) }} XP</span>
                                <span class="text-[8px] text-text-dim uppercase tracking-tighter">{{ $topIntern->batch->name }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Quick Access -->
        <div class="glass-panel p-6 rounded-2xl flex flex-col justify-center gap-3">
             <h3 class="text-xs font-heading font-bold uppercase tracking-widest text-text-dim mb-2">Command_Links</h3>
             <a href="{{ route('admin.interns.index') }}" class="flex items-center justify-between p-4 bg-white/5 border border-white/10 rounded-xl hover:bg-primary hover:text-white transition-all group">
                <span class="text-xs font-heading font-bold uppercase tracking-widest">Personnel_Dir</span>
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
             </a>
             <button class="flex items-center justify-between p-4 bg-white/5 border border-white/10 rounded-xl hover:bg-secondary hover:text-white transition-all group">
                <span class="text-xs font-heading font-bold uppercase tracking-widest">Global_Report</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
             </button>
             <a href="{{ route('admin.settings') }}" class="flex items-center justify-between p-4 bg-white/5 border border-white/10 rounded-xl hover:bg-white hover:text-bg-deep transition-all group">
                <span class="text-xs font-heading font-bold uppercase tracking-widest">Protocols</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
             </a>
        </div>
    </div>
</div>
@endsection
