@extends('layouts.app') 

@section('content')
<div class="space-y-6 animate-system-boot">
    
    <!-- Header Protocol -->
    <div class="flex flex-col md:flex-row justify-between items-end gap-4 border-b border-white/10 pb-4 relative">
        <div class="absolute inset-0 bg-[linear-gradient(transparent_50%,rgba(0,168,255,0.02)_50%)] bg-[length:100%_4px] pointer-events-none mix-blend-screen -z-10"></div>
        
        <div>
            <h1 class="text-3xl font-heading font-bold text-white flex items-center gap-2">
                <span class="w-1.5 h-8 bg-system-blue shadow-[0_0_15px_#00A8FF]"></span>
                APPROVED_LOGS_ARCHIVE
            </h1>
            <p class="text-xs text-text-dim font-heading uppercase tracking-widest mt-1">
                Displaying validated operative records under your command.
            </p>
        </div>
    </div>

    <!-- Reports List -->
    <div class="glass-panel rounded-2xl overflow-hidden relative border border-system-blue/20">
        <div class="absolute inset-0 bg-grid-animate opacity-10 mix-blend-screen pointer-events-none"></div>
        
        <ul class="divide-y divide-white/10 relative z-10">
            @forelse ($reports as $report)
            <li class="hover:bg-white/5 transition-colors group">
                <div class="p-6">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        
                        <!-- Operative Info -->
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-bg-deep border border-system-blue/30 shrink-0 flex items-center justify-center font-heading font-bold text-system-blue shadow-[0_0_10px_rgba(0,168,255,0.1)]">
                                {{ substr($report->intern->full_name ?? $report->intern->user->name, 0, 1) }}
                            </div>
                            <div>
                                <h3 class="text-sm font-heading font-bold text-white tracking-widest uppercase group-hover:text-system-blue transition-colors">
                                    {{ $report->intern->full_name ?? $report->intern->user->name }}
                                </h3>
                                <p class="text-[10px] text-text-dim font-mono flex items-center gap-2 mt-1 uppercase tracking-widest">
                                    <span class="text-system-gold">CYCLE:</span> {{ $report->start_date->format('d M') }} >> {{ $report->end_date->format('d M Y') }}
                                </p>
                            </div>
                        </div>
                        
                        <!-- Status and Action -->
                        <div class="flex flex-col md:flex-row items-end md:items-center gap-4">
                            <span class="px-3 py-1 text-[10px] font-bold uppercase tracking-widest rounded-full bg-green-500/10 border border-green-500/30 text-green-400 shadow-[0_0_10px_rgba(34,197,94,0.2)] flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>
                                {{ $report->status }}
                            </span>
                            
                            <button onclick="document.getElementById('log-{{ $report->id }}').classList.toggle('hidden')" 
                                    class="inline-flex items-center gap-2 px-3 py-1.5 bg-white/5 hover:bg-system-blue/20 rounded border border-white/10 hover:border-system-blue/50 text-text-dim hover:text-system-blue transition-all text-[10px] font-bold uppercase tracking-widest">
                                Expand_Data // {{ $report->dailyLogs->count() }} Entries
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Daily Logs Detail (Hidden by default) -->
                    <div id="log-{{ $report->id }}" class="hidden mt-6 pt-6 border-t border-white/10">
                        <h4 class="text-xs font-heading font-bold text-system-blue mb-4 tracking-widest uppercase flex items-center gap-2">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                            ACTIVITY_DATA_STREAM
                        </h4>
                        
                        @if($report->dailyLogs->isEmpty())
                            <div class="p-4 bg-white/5 border border-dashed border-white/10 rounded text-center">
                                <span class="text-[10px] text-text-dim uppercase tracking-widest opacity-50">NO_ENTRIES_FOUND_FOR_THIS_CYCLE</span>
                            </div>
                        @else
                            <div class="space-y-3">
                                @foreach($report->dailyLogs as $log)
                                    <div class="bg-bg-deep border border-white/5 p-4 rounded hover:border-white/10 transition-all border-l-2 border-l-system-gold">
                                        <div class="flex justify-between items-start mb-2">
                                            <span class="text-xs font-bold text-white uppercase tracking-widest">
                                                {{ $log->date->format('l, d M Y') }}
                                            </span>
                                            <span class="text-[10px] font-mono text-system-blue bg-system-blue/10 px-2 py-0.5 rounded border border-system-blue/20">
                                                {{ \Carbon\Carbon::parse($log->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($log->end_time)->format('H:i') }}
                                            </span>
                                        </div>
                                        <p class="text-sm text-gray-300 whitespace-pre-line pl-2 border-l-2 border-white/10">
                                            {{ $log->activity }}
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        @if($report->review_notes)
                        <div class="mt-4 p-4 bg-system-gold/10 border border-system-gold/30 rounded-lg">
                            <h5 class="text-[10px] text-system-gold font-bold uppercase tracking-widest mb-1 flex items-center gap-2">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                ADMIN_VALIDATION_NOTES:
                            </h5>
                            <p class="text-sm text-yellow-100/80 italic font-mono pl-5 border-l-2 border-system-gold/50">"{{ $report->review_notes }}"</p>
                        </div>
                        @endif
                    </div>
                </div>
            </li>
            @empty
            <li class="p-12 text-center text-gray-500">
                <div class="w-12 h-12 border border-white/10 rounded-full flex items-center justify-center mx-auto mb-4 opacity-20">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0a2 2 0 01-2 2H6a2 2 0 01-2-2m16 0l-8 4-8-4"></path></svg>
                </div>
                <p class="text-[10px] text-text-dim italic uppercase tracking-widest opacity-80">NO_APPROVED_LOGS_AVAILABLE_FOR_INSPECTION</p>
            </li>
            @endforelse
        </ul>
    </div>

    <!-- Pagination -->
    @if($reports->hasPages())
    <div class="mt-4 p-4 bg-white/5 border border-white/10 rounded-xl">
        {{ $reports->links() }}
    </div>
    @endif
</div>
@endsection
