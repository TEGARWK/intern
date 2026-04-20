@extends('layouts.app')

@section('content')
<div class="space-y-6 animate-system-boot">
    
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-end gap-4 border-b border-white/10 pb-4">
        <div>
            <h1 class="text-3xl font-heading font-bold text-white flex items-center gap-2">
                <span class="w-1.5 h-8 bg-system-blue shadow-[0_0_15px_#00A8FF]"></span>
                LOGBOOK_REVIEW_CENTRAL
            </h1>
            <p class="text-xs text-text-dim font-heading uppercase tracking-widest mt-1">Operative weekly activity validation</p>
        </div>

        <!-- Filter Status -->
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.logbook.index', ['status' => 'submitted']) }}" 
               class="px-4 py-2 text-xs font-bold uppercase tracking-widest rounded transition-all border 
               {{ $status == 'submitted' ? 'bg-system-blue/20 text-system-blue border-system-blue shadow-[0_0_10px_rgba(0,168,255,0.3)]' : 'bg-bg-deep text-text-dim border-white/10 hover:border-system-blue/50 hover:text-white' }}">
                AWAITING_REVIEW
            </a>
            <a href="{{ route('admin.logbook.index', ['status' => 'approved']) }}" 
               class="px-4 py-2 text-xs font-bold uppercase tracking-widest rounded transition-all border 
               {{ $status == 'approved' ? 'bg-green-500/20 text-green-400 border-green-500 shadow-[0_0_10px_rgba(34,197,94,0.3)]' : 'bg-bg-deep text-text-dim border-white/10 hover:border-green-500/50 hover:text-white' }}">
                APPROVED
            </a>
            <a href="{{ route('admin.logbook.index', ['status' => 'revision']) }}" 
               class="px-4 py-2 text-xs font-bold uppercase tracking-widest rounded transition-all border 
               {{ $status == 'revision' ? 'bg-system-danger/20 text-system-danger border-system-danger shadow-[0_0_10px_rgba(230,30,37,0.3)]' : 'bg-bg-deep text-text-dim border-white/10 hover:border-system-danger/50 hover:text-white' }}">
                REVISION_REQ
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

    <div class="glass-panel rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white/5 border-b border-white/10 text-glow-blue">
                        <th class="p-4 text-xs uppercase font-bold text-text-dim tracking-widest w-1/3">Operative</th>
                        <th class="p-4 text-xs uppercase font-bold text-text-dim tracking-widest">Period</th>
                        <th class="p-4 text-xs uppercase font-bold text-text-dim tracking-widest">Status</th>
                        <th class="p-4 text-xs uppercase font-bold text-text-dim tracking-widest text-right">Access</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5 relative">
                    <!-- Scanline subtle -->
                    <div class="absolute inset-0 bg-[linear-gradient(transparent_50%,rgba(0,168,255,0.01)_50%)] bg-[length:100%_4px] pointer-events-none mix-blend-screen"></div>

                    @forelse ($reports as $report)
                        <tr class="hover:bg-white/5 transition-colors group relative z-10">
                            <td class="p-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded border border-white/10 overflow-hidden bg-bg-deep shrink-0 flex items-center justify-center font-bold text-white/50">
                                        {{ substr($report->intern->full_name ?? $report->intern->user->name ?? '?', 0, 1) }}
                                    </div>
                                    <div class="flex flex-col min-w-0">
                                        <span class="text-sm font-bold text-white truncate group-hover:text-system-blue transition-colors">{{ $report->intern->full_name ?? $report->intern->user->name ?? 'Unknown Operative' }}</span>
                                        <span class="text-[10px] text-text-dim font-mono tracking-tighter">{{ $report->intern->intern_code ?? 'NO_CODE' }}</span>
                                    </div>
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
                                      'bg-system-blue/10 text-system-blue border border-system-blue/30') }}">
                                    [{{ $report->status }}]
                                </span>
                            </td>

                            <td class="p-4 text-right">
                                <a href="{{ route('admin.logbook.show', $report->id) }}" 
                                   class="inline-flex items-center gap-2 px-3 py-1.5 bg-white/5 hover:bg-system-blue/20 rounded border border-white/10 hover:border-system-blue/50 text-text-dim hover:text-system-blue transition-all text-xs font-bold uppercase tracking-widest">
                                    Inspect 
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-8 text-center text-sm text-text-dim italic uppercase tracking-widest opacity-60">
                                NO_REPORTS_FOUND_FOR_STATUS_[{{ $status }}]
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($reports->hasPages())
        <div class="mt-4 p-4 bg-white/5 border border-white/10 rounded-xl">
            {{ $reports->links() }}
        </div>
    @endif
</div>
@endsection
