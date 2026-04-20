@extends('layouts.app')

@push('styles')
<style>
    /* Custom Scrollbar for this page */
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: rgba(255, 255, 255, 0.02); }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.1); border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(0, 168, 255, 0.3); }
</style>
@endpush

@section('content')
<div class="space-y-8 animate-system-boot pb-24 relative">
    {{-- Background Cyber Elements --}}
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
        <div class="absolute top-[-10%] right-[-5%] w-[500px] h-[500px] bg-system-blue/5 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-[-10%] left-[-10%] w-[600px] h-[600px] bg-purple-600/5 rounded-full blur-[150px]"></div>
        <div class="absolute top-[20%] left-[10%] w-2 h-2 bg-white/20 rounded-full animate-pulse"></div>
        <div class="absolute top-[80%] right-[20%] w-1 h-1 bg-white/10 rounded-full animate-ping"></div>
        {{-- Scanline Overlay --}}
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0IiBoZWlnaHQ9IjQiPgo8cmVjdCB3aWR0aD0iNCIgaGVpZ2h0PSI0IiBmaWxsPSIjZmZmIiBmaWxsLW9wYWNpdHk9IjAuMDIiLz4KPC9zdmc+')] opacity-20"></div>
    </div>

    {{-- HEADER 2.0: INTEGRATED DASHBOARD STYLE --}}
    <div class="relative z-10 flex flex-col lg:flex-row justify-between items-end gap-6 border-b border-white/5 pb-8 animate-slide-in-right">
        <div class="w-full lg:w-auto">
            <div class="flex items-center gap-4 mb-2">
                <div class="p-3 bg-system-blue/10 border border-system-blue/30 rounded-xl relative overflow-hidden group">
                    <div class="absolute inset-0 bg-system-blue/20 translate-y-full group-hover:translate-y-0 transition-transform duration-500"></div>
                    <svg class="w-8 h-8 text-system-blue relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <div>
                    <h1 class="text-4xl font-heading font-black text-white uppercase tracking-wider flex items-center gap-3 drop-shadow-[0_0_10px_rgba(255,255,255,0.3)]">
                        ABSENCE<span class="text-system-blue">_LOG</span>
                        <span class="px-2 py-0.5 rounded text-[10px] bg-white/5 border border-white/10 text-text-dim font-mono tracking-widest align-middle">V.2.0</span>
                    </h1>
                    <p class="text-xs text-text-dim font-mono uppercase tracking-[0.2em] mt-1 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                        Status: Operational // Request Protocol Active
                    </p>
                </div>
            </div>
        </div>

        {{-- ACTION BUTTON 2.0 --}}
        <a href="{{ route('intern.leave.create') }}" class="group relative w-full lg:w-auto">
            <div class="absolute inset-0 bg-system-blue blur-lg opacity-20 group-hover:opacity-40 transition-opacity duration-500"></div>
            <div class="relative px-8 py-4 bg-black border border-system-blue/50 hover:border-system-blue text-white overflow-hidden rounded-xl transition-all duration-300 hover:shadow-[0_0_30px_rgba(0,168,255,0.3)]">
                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-system-blue/10 to-transparent translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-700"></div>
                <div class="flex items-center justify-center gap-3">
                    <span class="text-xl font-bold">+</span>
                    <div class="text-left">
                        <span class="block text-[10px] text-system-blue font-mono uppercase tracking-widest leading-none">Initiate</span>
                        <span class="block text-sm font-heading font-bold uppercase tracking-widest">New Request</span>
                    </div>
                </div>
            </div>
        </a>
    </div>

    {{-- STATS MONITOR 2.0 --}}
    @php
        $stats = [
            'total' => $requests->count(),
            'approved' => $requests->where('status', 'approved')->count(),
            'pending' => $requests->where('status', 'pending')->count(),
            'rejected' => $requests->where('status', 'rejected')->count(),
        ];
    @endphp
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 relative z-10 animate-fade-in-up delay-100">
        {{-- Total --}}
        <div class="relative group p-5 bg-slate-900/40 border border-white/5 rounded-2xl overflow-hidden hover:border-white/20 transition-all">
            <div class="absolute top-0 right-0 p-3 opacity-10 group-hover:opacity-20 transition-opacity">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
            </div>
            <span class="block text-[10px] text-text-dim uppercase tracking-widest font-bold mb-1">Total Logs</span>
            <span class="text-3xl font-heading font-black text-white">{{ $stats['total'] }}</span>
            <div class="h-1 w-full bg-white/10 mt-3 rounded-full overflow-hidden">
                <div class="h-full bg-white w-full opacity-20"></div>
            </div>
        </div>

        {{-- Approved --}}
        <div class="relative group p-5 bg-green-500/5 border border-green-500/20 rounded-2xl overflow-hidden hover:border-green-500/40 hover:shadow-[0_0_20px_rgba(34,197,94,0.1)] transition-all">
            <span class="block text-[10px] text-green-500/70 uppercase tracking-widest font-bold mb-1">Authorized</span>
            <span class="text-3xl font-heading font-black text-green-500 drop-shadow-[0_0_8px_rgba(34,197,94,0.5)]">{{ $stats['approved'] }}</span>
            <div class="h-1 w-full bg-green-900/30 mt-3 rounded-full overflow-hidden">
                <div class="h-full bg-green-500 w-[{{ $stats['total'] > 0 ? ($stats['approved']/$stats['total'])*100 : 0 }}%]"></div>
            </div>
        </div>

        {{-- Pending --}}
        <div class="relative group p-5 bg-yellow-500/5 border border-yellow-500/20 rounded-2xl overflow-hidden hover:border-yellow-500/40 hover:shadow-[0_0_20px_rgba(234,179,8,0.1)] transition-all">
            <span class="block text-[10px] text-yellow-500/70 uppercase tracking-widest font-bold mb-1">Processing</span>
            <span class="text-3xl font-heading font-black text-yellow-500 drop-shadow-[0_0_8px_rgba(234,179,8,0.5)]">{{ $stats['pending'] }}</span>
            <div class="h-1 w-full bg-yellow-900/30 mt-3 rounded-full overflow-hidden">
                <div class="h-full bg-yellow-500 w-[{{ $stats['total'] > 0 ? ($stats['pending']/$stats['total'])*100 : 0 }}%] animate-pulse"></div>
            </div>
        </div>

        {{-- Rejected --}}
        <div class="relative group p-5 bg-red-500/5 border border-red-500/20 rounded-2xl overflow-hidden hover:border-red-500/40 hover:shadow-[0_0_20px_rgba(239,68,68,0.1)] transition-all">
            <span class="block text-[10px] text-red-500/70 uppercase tracking-widest font-bold mb-1">Denied</span>
            <span class="text-3xl font-heading font-black text-red-500 drop-shadow-[0_0_8px_rgba(239,68,68,0.5)]">{{ $stats['rejected'] }}</span>
            <div class="h-1 w-full bg-red-900/30 mt-3 rounded-full overflow-hidden">
                <div class="h-full bg-red-500 w-[{{ $stats['total'] > 0 ? ($stats['rejected']/$stats['total'])*100 : 0 }}%]"></div>
            </div>
        </div>
    </div>

    {{-- REQUEST LOGS 2.0 --}}
    <div class="relative z-10 animate-fade-in-up delay-200">
        <h2 class="text-xs font-heading font-bold uppercase tracking-widest text-text-dim mb-6 flex items-center gap-4">
            <span class="w-10 h-[1px] bg-white/10"></span>
            Access History
            <span class="flex-1 h-[1px] bg-white/10"></span>
        </h2>

        <div class="space-y-4">
            @forelse($requests as $request)
                @php
                    $statusStyles = match($request->status) {
                        'approved' => [
                            'border' => 'border-green-500/50',
                            'glow' => 'hover:shadow-[0_0_30px_rgba(34,197,94,0.15)]',
                            'text' => 'text-green-500',
                            'bg' => 'bg-green-500/10',
                            'status_text' => 'AUTHORIZED',
                            'icon_bg' => 'bg-green-500/20'
                        ],
                        'rejected' => [
                            'border' => 'border-red-500/50',
                            'glow' => 'hover:shadow-[0_0_30px_rgba(239,68,68,0.15)]',
                            'text' => 'text-red-500',
                            'bg' => 'bg-red-500/10',
                            'status_text' => 'DENIED',
                            'icon_bg' => 'bg-red-500/20'
                        ],
                        'pending' => [
                            'border' => 'border-yellow-500/50',
                            'glow' => 'hover:shadow-[0_0_30px_rgba(234,179,8,0.15)]',
                            'text' => 'text-yellow-500',
                            'bg' => 'bg-yellow-500/10',
                            'status_text' => 'PROCESSING',
                            'icon_bg' => 'bg-yellow-500/20'
                        ],
                        default => [
                            'border' => 'border-white/10',
                            'glow' => '',
                            'text' => 'text-text-dim',
                            'bg' => 'bg-white/5',
                            'status_text' => 'UNKNOWN',
                            'icon_bg' => 'bg-white/5'
                        ]
                    };
                @endphp

                <div class="relative group">
                    {{-- Card Connector Line --}}
                    <div class="absolute -left-[19px] top-1/2 -translate-y-1/2 w-4 h-[1px] bg-white/10 hidden md:block"></div>
                    <div class="absolute -left-[22px] top-1/2 -translate-y-1/2 w-1.5 h-1.5 rounded-full bg-white/20 hidden md:block group-hover:bg-white group-hover:shadow-[0_0_10px_white] transition-all"></div>

                    <div class="glass-panel p-0 rounded-xl border border-white/5 overflow-hidden transition-all duration-300 hover:-translate-y-1 hover:border-l-4 {{ $statusStyles['border'] }} {{ $statusStyles['glow'] }} hover:bg-white/[0.02]">
                        
                        {{-- Background Grid Pattern --}}
                        <div class="absolute inset-0 opacity-5 pointer-events-none" 
                             style="background-image: linear-gradient(rgba(255,255,255,0.05) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.05) 1px, transparent 1px); background-size: 20px 20px;">
                        </div>

                        <div class="p-6 flex flex-col md:flex-row gap-6 items-start md:items-center relative z-10">
                            {{-- 1. Date Block --}}
                            <div class="flex flex-col items-center justify-center p-3 rounded-lg bg-black/40 border border-white/10 min-w-[80px]">
                                <span class="text-[10px] text-text-dim uppercase font-bold">{{ $request->start_date->format('M') }}</span>
                                <span class="text-2xl font-heading font-black text-white">{{ $request->start_date->format('d') }}</span>
                                <span class="text-[10px] text-white/30 font-mono">{{ $request->start_date->format('Y') }}</span>
                            </div>

                            {{-- 2. Content Info --}}
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-2">
                                    <span class="px-2 py-0.5 rounded text-[9px] font-black uppercase tracking-widest border {{ $statusStyles['text'] }} {{ $statusStyles['bg'] }} {{ $statusStyles['border'] }}">
                                        {{ $statusStyles['status_text'] }}
                                    </span>
                                    <h3 class="text-lg font-heading font-bold text-white uppercase tracking-wide">
                                        {{ $request->type === 'permission' ? 'Permission Request' : ($request->type === 'sick' ? 'Sick Leave Report' : 'Absence Log') }}
                                    </h3>
                                </div>
                                <p class="text-xs text-text-dim font-mono mb-3 flex items-center gap-2">
                                    <span class="text-white/50">ID: #REQ-{{ str_pad($request->id, 5, '0', STR_PAD_LEFT) }}</span>
                                    <span class="text-white/20">|</span>
                                    <span class="text-white">{{ $request->start_date->diffInDays($request->end_date) + 1 }} Days Duration</span>
                                </p>
                                <div class="p-3 bg-white/5 rounded-lg border-l-2 {{ $statusStyles['border'] }}">
                                    <p class="text-sm text-gray-300 italic">"{{ $request->reason }}"</p>
                                    @if($request->admin_notes)
                                        <div class="mt-2 pt-2 border-t border-white/5 flex items-start gap-2">
                                            <span class="text-[9px] uppercase text-system-gold font-bold shrink-0 mt-0.5">Admin Response:</span>
                                            <p class="text-xs text-white/70">{{ $request->admin_notes }}</p>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- 3. Actions --}}
                            <div class="flex items-center gap-3 w-full md:w-auto mt-2 md:mt-0 justify-end">
                                @if($request->attachment_path)
                                    <a href="{{ Storage::url($request->attachment_path) }}" target="_blank" 
                                       class="px-4 py-2 bg-white/5 border border-white/10 rounded-lg text-xs font-bold text-text-dim uppercase tracking-widest hover:bg-white/10 hover:text-white hover:border-white/30 transition-all flex items-center gap-2 group/btn">
                                        <span>Evidence</span>
                                        <svg class="w-3 h-3 group-hover/btn:scale-125 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                    </a>
                                @endif

                                @if($request->status === 'pending')
                                    <form action="{{ route('intern.leave.destroy', $request->id) }}" method="POST" onsubmit="return confirm('Confirm cancellation of request #REQ-{{ str_pad($request->id, 5, '0', STR_PAD_LEFT) }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="w-9 h-9 flex items-center justify-center rounded-lg bg-red-500/10 border border-red-500/30 text-red-500 hover:bg-red-500 hover:text-white hover:shadow-[0_0_15px_rgba(239,68,68,0.4)] transition-all" title="Terminate Request">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                {{-- EMPTY STATE 2.0 --}}
                <div class="relative overflow-hidden rounded-2xl border border-white/10 bg-black/40 p-12 text-center group">
                     <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0IiBoZWlnaHQ9IjQiPgo8cmVjdCB3aWR0aD0iNCIgaGVpZ2h0PSI0IiBmaWxsPSIjZmZmIiBmaWxsLW9wYWNpdHk9IjAuMDIiLz4KPC9zdmc+')] opacity-50"></div>
                     <div class="relative z-10">
                        <div class="w-24 h-24 mx-auto mb-6 relative">
                            <div class="absolute inset-0 border-2 border-dashed border-white/20 rounded-full animate-[spin_10s_linear_infinite]"></div>
                            <div class="absolute inset-4 bg-white/5 rounded-full flex items-center justify-center backdrop-blur-sm">
                                <span class="text-3xl font-black text-white/10">0</span>
                            </div>
                        </div>
                        <h3 class="text-xl font-heading font-bold text-white uppercase tracking-[0.2em] mb-2">System Log Empty</h3>
                        <p class="text-sm text-text-dim font-mono max-w-md mx-auto">No absence protocols detected. Operative presence at 100% capacity.</p>
                        
                        <div class="mt-8 flex justify-center">
                            <a href="{{ route('intern.leave.create') }}" class="px-8 py-3 bg-white/5 hover:bg-white/10 border border-white/20 hover:border-white/50 text-white rounded font-heading font-bold uppercase tracking-widest transition-all hover:scale-105">
                                Initiate Protocol
                            </a>
                        </div>
                     </div>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Pagination 2.0 --}}
    @if($requests->hasPages())
        <div class="pt-8 flex justify-center relative z-10">
            <div class="bg-black/40 border border-white/10 rounded-lg p-2 backdrop-blur-md">
                {{ $requests->links() }}
            </div>
        </div>
    @endif
</div>
@endsection
