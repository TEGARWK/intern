@extends('layouts.app')

@section('content')
<div class="space-y-6 animate-system-boot">
    
    <!-- Header Protocol -->
    <div class="flex flex-col md:flex-row justify-between items-center gap-4 border-b border-white/10 pb-4 relative">
        <!-- Scanline subtle -->
        <div class="absolute inset-0 bg-[linear-gradient(transparent_50%,rgba(0,168,255,0.02)_50%)] bg-[length:100%_4px] pointer-events-none mix-blend-screen -z-10"></div>
        
        <div>
            <h1 class="text-3xl font-heading font-bold text-white flex items-center gap-2">
                <span class="w-1.5 h-8 bg-system-blue shadow-[0_0_15px_#00A8FF]"></span>
                OPERATIVE_ACTIVITY_LOG
            </h1>
            <p class="text-xs text-text-dim font-heading uppercase tracking-widest mt-1">
                Subject: <span class="text-system-gold">{{ $weeklyReport->intern->full_name }}</span> 
                // Sector: <span class="text-white">{{ $weeklyReport->intern->batch->name ?? 'UNKNOWN' }}</span>
            </p>
        </div>
        <div class="flex items-center gap-3">
            @if(in_array($weeklyReport->status, ['submitted', 'approved', 'revision']))
                <a href="{{ route('admin.logbook.pdf', $weeklyReport->id) }}" target="_blank" class="px-3 py-2 text-[10px] md:text-xs font-bold uppercase tracking-widest rounded transition-all bg-system-blue/10 hover:bg-system-blue/20 text-system-blue border border-system-blue/50 flex items-center gap-2 shadow-[0_0_10px_rgba(0,168,255,0.2)]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    EXPORT_PDF
                </a>
            @endif
            <a href="{{ route('admin.logbook.index', ['status' => $weeklyReport->status]) }}" 
               class="px-4 py-2 border border-white/10 bg-white/5 hover:bg-white/10 text-white rounded text-xs font-bold uppercase tracking-widest transition-all hover:border-system-blue/50 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Abort_Review
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-500/10 border border-green-500/50 text-green-400 px-4 py-3 rounded flex items-center gap-3">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span class="text-sm font-mono">{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="bg-system-danger/10 border border-system-danger/50 text-system-danger px-4 py-3 rounded flex items-center gap-3">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span class="text-sm font-mono">{{ session('error') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Left Column: Activity Feed -->
        <div class="lg:col-span-2 space-y-4">
            <div class="glass-panel p-6 rounded-xl border-l-4 
                {{ $weeklyReport->status === 'approved' ? 'border-l-green-500' : ($weeklyReport->status === 'revision' ? 'border-l-system-danger' : 'border-l-system-blue') }} relative overflow-hidden">
                
                <div class="flex justify-between items-center mb-6 pb-4 border-b border-white/10">
                    <h3 class="text-lg font-heading font-bold text-white tracking-widest uppercase">
                        CYCLE: {{ $weeklyReport->start_date->format('d M') }} >> {{ $weeklyReport->end_date->format('d M Y') }}
                    </h3>
                    <span class="px-3 py-1 text-[10px] font-bold uppercase tracking-widest rounded-full border
                        {{ $weeklyReport->status == 'approved' ? 'bg-green-500/10 border-green-500/30 text-green-400 shadow-[0_0_10px_rgba(34,197,94,0.2)]' : 
                          ($weeklyReport->status == 'revision' ? 'bg-system-danger/10 border-system-danger/30 text-system-danger shadow-[0_0_10px_rgba(230,30,37,0.2)]' : 
                          'bg-system-blue/10 border-system-blue/30 text-system-blue shadow-[0_0_10px_rgba(0,168,255,0.2)]') }}">
                        {{ $weeklyReport->status }}
                    </span>
                </div>

                <div class="space-y-6 relative z-10">
                    @forelse($dailyLogs as $date => $logs)
                        <div class="glass-panel p-5 rounded-xl border border-white/10 overflow-hidden relative group">
                             <div class="flex items-center gap-3 mb-4 pb-3 border-b border-white/5">
                                <span class="w-2 h-2 rounded-full bg-system-gold shadow-[0_0_5px_#FFD700]"></span>
                                <span class="font-heading font-bold text-white uppercase tracking-[0.1em] text-sm">
                                    {{ \Carbon\Carbon::parse($date)->translatedFormat('l, d M Y') }}
                                </span>
                            </div>
                            
                            <div class="space-y-4">
                                @foreach($logs as $log)
                                    <div class="bg-bg-deep border border-white/5 p-4 rounded-lg hover:border-system-blue/30 transition-all">
                                        <div class="flex justify-between items-start mb-2">
                                            <span class="text-xs text-system-blue bg-system-blue/10 px-2 py-1 rounded border border-system-blue/10 font-mono tracking-wider">
                                                {{ \Carbon\Carbon::parse($log->start_time)->format('H:i') }} – {{ \Carbon\Carbon::parse($log->end_time)->format('H:i') }}
                                            </span>
                                        </div>
                                        <p class="text-sm text-gray-400 whitespace-pre-line leading-relaxed pl-2 border-l border-white/10">
                                            {{ $log->activity }}
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @empty
                        <div class="p-6 bg-system-danger/5 text-system-danger rounded border border-system-danger/20 text-sm italic font-mono flex items-center gap-3">
                            <svg class="w-5 h-5 flex-shrink-0 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            CRITICAL: Operative submitted logbook without recording any daily activities.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Right Column: Verification Command Center -->
        <div class="lg:col-span-1">
            <div class="glass-panel p-6 rounded-xl relative overflow-hidden lg:sticky top-[100px]">
                <div class="absolute inset-0 bg-grid-animate opacity-10 mix-blend-screen pointer-events-none"></div>

                <h3 class="text-sm font-heading font-bold text-system-blue mb-4 border-b border-white/10 pb-3 tracking-widest uppercase flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    Validation_Unit
                </h3>

                @if($weeklyReport->status === 'submitted' || $weeklyReport->status === 'revision')
                    <form action="{{ route('admin.logbook.review', $weeklyReport->id) }}" method="POST" class="space-y-5 relative z-10">
                        @csrf
                        
                        <div>
                            <label class="block text-xs font-heading tracking-widest text-text-dim uppercase mb-2">Verdict Decision</label>
                            <div class="relative">
                                <select name="status" class="block w-full pl-3 pr-10 py-2.5 text-sm bg-bg-deep border border-white/10 text-white focus:outline-none focus:ring-1 focus:ring-system-blue focus:border-system-blue rounded hover:border-white/20 transition-colors appearance-none" required>
                                    <option value="" disabled selected class="bg-bg-deep text-text-dim">-- SELECT_VERDICT --</option>
                                    <option value="approved" class="bg-bg-deep text-green-400 font-bold">APPROVE_LOG</option>
                                    <option value="revision" class="bg-bg-deep text-system-danger font-bold">REJECT_REQUEST_REVISION</option>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-text-dim">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-heading tracking-widest text-text-dim uppercase mb-2">Intel / Notes <span class="text-[10px] text-white/30 ml-1">(Optional)</span></label>
                            <textarea name="review_notes" rows="5" 
                                class="block w-full text-sm bg-bg-deep border border-white/10 text-white focus:outline-none focus:ring-1 focus:ring-system-blue focus:border-system-blue rounded placeholder-white/20 p-3 custom-scrollbar" 
                                placeholder="Input tactical feedback for the operative...">{{ old('review_notes', $weeklyReport->review_notes) }}</textarea>
                            <p class="mt-2 text-[10px] text-system-danger uppercase tracking-wider font-mono"><span class="font-bold">NOTE:</span> Mandatory if rejecting (Revision).</p>
                        </div>

                        <button type="submit" class="w-full relative group bg-system-blue text-bg-deep font-heading font-bold uppercase tracking-widest py-3 rounded overflow-hidden transition-all hover:shadow-[0_0_20px_rgba(0,168,255,0.4)]">
                            <span class="relative z-10">EXECUTE_VERDICT</span>
                            <div class="absolute inset-0 bg-white/20 translate-y-full group-hover:translate-y-0 transition-transform flex items-center justify-center"></div>
                        </button>
                    </form>
                @else
                    <div class="bg-green-500/10 p-5 rounded-lg border border-green-500/30">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse shadow-[0_0_5px_#22c55e]"></span>
                            <h4 class="font-heading font-bold text-green-400 uppercase tracking-widest text-sm">VALIDATION_COMPLETE</h4>
                        </div>
                        <p class="text-[11px] text-gray-400 font-mono mb-4 leading-relaxed tracking-wide">
                            Access granted. This weekly log has been securely encrypted and classified as APPROVED. Available for Supervisor oversight.
                        </p>
                        @if($weeklyReport->review_notes)
                            <div class="mt-4 pt-3 border-t border-green-500/20">
                                <span class="text-[10px] text-green-500/70 font-mono uppercase">>> Authorized Notes:</span>
                                <p class="text-sm text-green-100 mt-1 italic whitespace-pre-line border-l-2 border-green-500/30 pl-2">"{{ $weeklyReport->review_notes }}"</p>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection
