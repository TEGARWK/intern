@extends('layouts.app')

@section('content')
<div class="space-y-6 animate-system-boot">
    
    <!-- Header Protocol -->
    <div class="flex flex-col md:flex-row justify-between items-end gap-4 border-b border-white/10 pb-4 relative">
        <div class="absolute inset-0 bg-[linear-gradient(transparent_50%,rgba(0,168,255,0.02)_50%)] bg-[length:100%_4px] pointer-events-none mix-blend-screen -z-10"></div>
        
        <div>
            <h1 class="text-3xl font-heading font-bold text-white flex items-center gap-2">
                <span class="w-1.5 h-8 bg-system-blue shadow-[0_0_15px_#00A8FF]"></span>
                OPERATIVE_ACTIVITY_LOG
            </h1>
            <p class="text-xs text-text-dim font-heading uppercase tracking-widest mt-1">
                Historical Weekly Reports Database
            </p>
        </div>
        
        <div class="flex items-center gap-3">
            <button onclick="document.getElementById('add-report-modal').classList.remove('hidden')" class="px-4 py-2 text-xs font-bold uppercase tracking-widest rounded transition-all bg-system-blue/20 hover:bg-system-blue/40 text-system-blue border border-system-blue shadow-[0_0_10px_rgba(0,168,255,0.3)] flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                INITIATE_NEW_REPORT
            </button>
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
    @if ($errors->any())
        <div class="bg-system-danger/10 border border-system-danger/50 text-system-danger px-4 py-3 rounded">
            <ul class="list-disc list-inside text-sm font-mono">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="glass-panel rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white/5 border-b border-white/10 text-glow-blue">
                        <th class="p-4 text-xs uppercase font-bold text-text-dim tracking-widest w-1/4">Week No.</th>
                        <th class="p-4 text-xs uppercase font-bold text-text-dim tracking-widest">Period</th>
                        <th class="p-4 text-xs uppercase font-bold text-text-dim tracking-widest">Status</th>
                        <th class="p-4 text-xs uppercase font-bold text-text-dim tracking-widest text-right">Access</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5 relative">
                    <!-- Scanline subtle -->
                    <div class="absolute inset-0 bg-[linear-gradient(transparent_50%,rgba(0,168,255,0.01)_50%)] bg-[length:100%_4px] pointer-events-none mix-blend-screen"></div>

                    @forelse ($weeklyReports as $report)
                        <tr class="hover:bg-white/5 transition-colors group relative z-10 cursor-pointer" onclick="window.location='{{ route('intern.logbook.show', $report->id) }}'">
                            <td class="p-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded border border-white/10 bg-white/5 flex items-center justify-center">
                                        <span class="font-heading font-bold text-white text-lg">{{ $report->week_number }}</span>
                                    </div>
                                    <span class="text-sm font-bold text-white uppercase tracking-widest group-hover:text-system-blue transition-colors">Week {{ $report->week_number }}</span>
                                </div>
                            </td>
                            
                            <td class="p-4">
                                <div class="flex flex-col">
                                    <span class="text-sm text-gray-300 font-mono">{{ $report->start_date->format('d M') }} - {{ $report->end_date->format('d M Y') }}</span>
                                    <span class="text-[9px] text-text-dim uppercase tracking-widest mt-1"><i class="text-system-blue">>></i> LOG_TIMEFRAME</span>
                                </div>
                            </td>

                            <td class="p-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider
                                    {{ $report->status == 'approved' ? 'bg-green-500/10 text-green-400 border border-green-500/30' : 
                                      ($report->status == 'revision' ? 'bg-system-danger/10 text-system-danger border border-system-danger/30' : 
                                      ($report->status == 'submitted' ? 'bg-system-blue/10 text-system-blue border border-system-blue/30' : 
                                      'bg-bg-deep text-text-dim border border-white/10')) }}">
                                    [{{ $report->status }}]
                                </span>
                            </td>

                            <td class="p-4 text-right">
                                <a href="{{ route('intern.logbook.show', $report->id) }}" 
                                   class="inline-flex items-center gap-2 px-3 py-1.5 bg-white/5 hover:bg-system-blue/20 rounded border border-white/10 hover:border-system-blue/50 text-text-dim hover:text-system-blue transition-all text-xs font-bold uppercase tracking-widest"
                                   onclick="event.stopPropagation()">
                                    INSPECT 
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-8 text-center text-sm text-text-dim italic uppercase tracking-widest opacity-60">
                                NO_HISTORICAL_ACTIVITY_FOUND (DATABASE_EMPTY)
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($weeklyReports->hasPages())
        <div class="mt-4 p-4 bg-white/5 border border-white/10 rounded-xl">
            {{ $weeklyReports->links() }}
        </div>
    @endif
</div>

<!-- Modal Create Report -->
<div id="add-report-modal" class="hidden fixed inset-0 z-[100] flex items-center justify-center overflow-y-auto">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-black/80 backdrop-blur-sm" onclick="document.getElementById('add-report-modal').classList.add('hidden')"></div>
    
    <!-- Modal Content -->
    <div class="relative bg-[#0a0a0a] border border-white/10 w-full max-w-md m-4 rounded-xl shadow-[0_0_50px_rgba(0,168,255,0.1)] animate-system-boot">
        <!-- Scanline Overlay -->
        <div class="absolute inset-0 bg-[linear-gradient(transparent_50%,rgba(0,168,255,0.02)_50%)] bg-[length:100%_4px] pointer-events-none rounded-xl"></div>
        
        <div class="p-6 relative z-10">
            <!-- Header -->
            <div class="flex items-start justify-between mb-6 border-b border-white/10 pb-4">
                <div>
                    <h3 class="text-lg font-heading font-bold text-white uppercase tracking-widest flex items-center gap-2">
                        <span class="w-1 h-4 bg-system-blue shadow-[0_0_10px_#00A8FF]"></span>
                        INITIATE_REPORT_CYCLE
                    </h3>
                    <p class="text-[10px] text-text-dim font-mono tracking-widest mt-1">Configure New Temporal Bounds</p>
                </div>
                <button type="button" onclick="document.getElementById('add-report-modal').classList.add('hidden')" class="text-white/50 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <!-- Form -->
            <form action="{{ route('intern.logbook.weekly.store') }}" method="POST" class="space-y-5">
                @csrf
                
                <div>
                    <label class="block text-xs font-bold text-text-dim uppercase tracking-widest mb-2">Week_Number_Sequence</label>
                    <input type="number" name="week_number" required min="1" value="{{ $weeklyReports->count() + 1 }}"
                        class="w-full bg-white/5 border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-blue outline-none transition-all font-mono"
                        placeholder="e.g. 1, 2, 3">
                    <p class="text-[9px] text-text-dim mt-1 font-mono uppercase tracking-widest">Set numerical hierarchy for chronology</p>
                </div>

                <div x-data="{ showDateError: false }">
                    <label class="block text-xs font-bold text-text-dim uppercase tracking-widest mb-2">Start_Date_Param</label>
                    <input type="date" name="start_date" required 
                        class="w-full bg-white/5 border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-blue outline-none transition-all font-mono cursor-pointer relative z-20"
                        @change="if($event.target.value && new Date($event.target.value).getDay() !== 1) { showDateError = true; $event.target.value = ''; }">
                    <p class="text-[9px] text-system-gold mt-1 font-mono uppercase tracking-widest">Pilih hari Senin. End_Date (+4 Days) Auto-Generate.</p>

                    <!-- SCI-FI ALERT MODAL -->
                    <div x-show="showDateError" style="display: none;" class="fixed inset-0 z-[200] flex items-center justify-center p-4">
                        <div class="absolute inset-0 bg-black/80 backdrop-blur-sm" @click="showDateError = false"></div>
                        <div class="relative bg-bg-deep border border-red-500/50 rounded-xl max-w-sm w-full shadow-[0_0_50px_rgba(239,68,68,0.2)] overflow-hidden"
                             x-transition:enter="transition ease-out duration-300 transform"
                             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-200 transform"
                             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                             x-transition:leave-end="opacity-0 scale-95 translate-y-4">
                             
                            <!-- Red Glow -->
                            <div class="absolute -top-10 -right-10 w-32 h-32 bg-red-500/20 rounded-full blur-3xl pointer-events-none"></div>
                            
                            <div class="p-6 relative z-10 text-center">
                                <div class="w-16 h-16 mx-auto bg-red-500/10 border border-red-500/30 rounded-full flex items-center justify-center mb-4 relative overflow-hidden">
                                    <div class="absolute inset-0 bg-red-500/20 animate-pulse"></div>
                                    <svg class="w-8 h-8 text-red-500 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                </div>
                                <h3 class="text-white font-heading font-black uppercase tracking-widest text-lg mb-2 shadow-red-500/50 drop-shadow-md">INVALID_DATE_SELECTION</h3>
                                <p class="text-sm text-red-400 font-mono tracking-wide mb-6 leading-relaxed">
                                    Tanggal mulai Logbook HARUS bertepatan pada hari <span class="text-white font-bold bg-red-500/20 px-1 rounded">Senin</span>. Request ditolak.
                                </p>
                                <button type="button" @click="showDateError = false" class="px-6 py-2.5 bg-red-500/10 hover:bg-red-500 text-red-500 hover:text-white border border-red-500/50 transition-all rounded font-heading uppercase tracking-widest text-xs font-bold w-full shadow-[0_0_15px_rgba(239,68,68,0.2)]">
                                    ACKNOWLEDGE
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="pt-4 flex justify-end">
                    <button type="submit" class="px-6 py-3 bg-system-blue text-xs font-heading font-bold text-bg-deep uppercase tracking-widest rounded hover:shadow-[0_0_20px_#00A8FF] transition-all">
                        Execute_Creation
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
