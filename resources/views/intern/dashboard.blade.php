@extends('layouts.app')

@section('content')

{{-- 1. WRAPPER UTAMA DASHBOARD (ANIMATED) --}}
<div class="space-y-6 pb-24 md:pb-0 animate-fade-in-up relative z-10 md:pr-28">
    <div class="bg-aura-effect"></div>
    
    <div class="flex items-center justify-between border-b border-white/10 pb-4">
        <div>
            <h1 class="text-2xl font-heading font-bold text-white uppercase tracking-[0.2em] animate-pulse-slow">
                <span class="text-system-blue type-effect" data-text="SYSTEM"></span>_DASHBOARD
            </h1>
            <p class="text-[10px] text-text-dim uppercase tracking-widest mt-1">
                WELCOME HUNTER, <span class="text-white font-bold type-effect" data-text="{{ strtoupper(auth()->user()->name) }}" data-delay="1000"></span>
            </p>
        </div>
        <div class="hidden md:block text-right">
             <span class="block text-[9px] text-system-blue font-mono">CONNECTION_SECURE</span>
             <span class="block text-[9px] text-text-dim font-mono">PING: {{ rand(10, 40) }}ms</span>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
    
    <div class="md:col-span-12 lg:col-span-4 space-y-6">
        <div class="glass-panel p-6 rounded-2xl relative overflow-hidden group border border-white/5 hover:border-system-blue/30 hover:shadow-[0_0_20px_rgba(0,168,255,0.2)] transition-all duration-500">
            <div class="absolute top-0 left-0 w-8 h-8 border-t-2 border-l-2 border-white/20 group-hover:border-system-blue transition-colors rounded-tl-lg"></div>
            <div class="absolute bottom-0 right-0 w-8 h-8 border-b-2 border-r-2 border-white/20 group-hover:border-system-blue transition-colors rounded-br-lg"></div>
            <div class="flex items-start justify-between">
                <div class="relative">
                    <div class="w-20 h-20 bg-bg-deep rounded-xl border border-white/10 flex items-center justify-center overflow-hidden">
                        @if($intern->photo_path)
                            <img src="{{ asset('storage/' . $intern->photo_path) }}" alt="Profile" class="w-full h-full object-cover">
                        @else
                            <span class="font-heading font-bold text-4xl text-white/10">ID</span>
                        @endif
                    </div>
                    <div class="absolute -bottom-2 -right-2 w-6 h-6 border-4 border-bg-card rounded-full 
                        {{ $status === 'working' ? 'bg-green-500 animate-pulse shadow-[0_0_10px_#22c55e]' : 
                           ($status === 'on_break' ? 'bg-yellow-500' : 'bg-red-500') }}"></div>
                </div>
                <div class="text-right">
                    <h2 class="text-2xl font-heading font-bold text-white tracking-wide">{{ $intern->full_name ?? auth()->user()->name }}</h2>
                    <p class="text-xs uppercase text-text-dim tracking-widest mt-1">Class: <span class="text-white">{{ $intern->batch->name ?? 'UNKNOWN' }}</span></p>
                    <p class="text-xs uppercase text-text-dim tracking-widest">ID: <span class="text-primary">{{ $intern->intern_code }}</span></p>
                </div>
            </div>
            
           <div class="mt-8 grid grid-cols-3 gap-4">
    {{-- 1. XP SCORE CORE --}}
    <div class="relative group/stat p-3 bg-slate-900/50 border border-white/5 backdrop-blur-md overflow-hidden transition-all duration-300 hover:border-system-blue/50 hover:shadow-[0_0_15px_rgba(0,168,255,0.15)]"
         style="clip-path: polygon(0 0, 100% 0, 100% calc(100% - 10px), calc(100% - 10px) 100%, 0 100%);">
        {{-- Technical corner accent --}}
        <div class="absolute top-0 left-0 w-2 h-[1px] bg-system-blue opacity-50"></div>
        <div class="absolute top-0 left-0 w-[1px] h-2 bg-system-blue opacity-50"></div>
        
        <span class="block text-[9px] font-heading font-black uppercase text-system-blue tracking-[0.2em] mb-1 group-hover/stat:text-white transition-colors">XP_Score</span>
        <div class="flex items-baseline gap-1">
            <span class="text-2xl font-heading font-black text-white animate-count" data-value="{{ $totalXp }}">0</span>
            <span class="text-[8px] text-white/20 font-mono">pts</span>
        </div>
        {{-- Bottom glow strip --}}
        <div class="absolute bottom-0 left-0 w-full h-[1px] bg-gradient-to-r from-transparent via-system-blue/30 to-transparent"></div>
    </div>

    {{-- 2. RANK CORE (DYNAMIC GLOW) --}}
    <div class="relative group/stat p-3 bg-slate-900/50 border border-white/5 backdrop-blur-md overflow-hidden transition-all duration-300 hover:border-{{ $intern->rank === 'S' ? 'system-gold' : 'system-blue' }}/50 hover:shadow-[0_0_20px_rgba(255,215,0,0.1)]"
         style="clip-path: polygon(0 0, 100% 0, 100% calc(100% - 10px), calc(100% - 10px) 100%, 0 100%);">
        
        <span class="block text-[9px] font-heading font-black uppercase text-text-dim tracking-[0.2em] mb-1">Hunter_Rank</span>
        <div class="relative">
            <span class="block text-3xl font-heading font-black leading-none {{ $intern->rank === 'S' ? 'text-system-gold drop-shadow-[0_0_10px_rgba(255,215,0,0.5)]' : 'text-white' }} animate-decode" 
                  data-value="{{ $intern->rank }}">{{ $intern->rank }}</span>
        </div>
        {{-- Rank decoration --}}
        <div class="absolute -right-2 -bottom-2 w-8 h-8 opacity-5 rotate-12">
            <svg fill="currentColor" viewBox="0 0 24 24" class="text-white"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
        </div>
    </div>

    {{-- 3. BATCH RANK CORE --}}
    <div class="relative group/stat p-3 bg-slate-900/50 border border-white/5 backdrop-blur-md overflow-hidden transition-all duration-300 hover:border-purple-500/50 hover:shadow-[0_0_15px_rgba(168,85,247,0.15)]"
         style="clip-path: polygon(0 0, 100% 0, 100% calc(100% - 10px), calc(100% - 10px) 100%, 0 100%);">
        
        <span class="block text-[9px] font-heading font-black uppercase text-purple-400 tracking-[0.2em] mb-1 group-hover/stat:text-white transition-colors">Sector_Rank</span>
        <div class="flex items-center gap-0.5">
            <span class="text-xs font-bold text-purple-400/50">#</span>
            <span class="text-2xl font-heading font-black text-white animate-count" data-value="{{ $myRank }}" data-pad="2">00</span>
        </div>
        {{-- Scanline effect --}}
        <div class="absolute inset-0 bg-gradient-to-b from-transparent via-white/[0.02] to-transparent h-[20%] w-full animate-scan-slow pointer-events-none"></div>
    </div>
</div>
        </div>

        {{-- PROFILE COMPLETION HUD (SIMPLIFIED) --}}
        <div class="glass-panel p-5 rounded-xl relative overflow-hidden border border-system-blue/30 hover:border-system-blue/50 transition-all group bg-gradient-to-br from-slate-950 to-slate-900">
            {{-- Header --}}
            <div class="flex justify-between items-center mb-3">
                <h3 class="text-[10px] font-black uppercase tracking-[0.2em] text-system-blue flex items-center gap-2">
                    <span class="w-0.5 h-3 bg-system-blue shadow-[0_0_8px_#00A8FF]"></span>
                    PROFILE_SYNC
                </h3>
                <a href="{{ route('intern.profile') }}" class="text-[8px] text-white/50 hover:text-system-blue uppercase font-bold tracking-widest transition-colors flex items-center gap-1">
                    UPDATE
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>

            @php
                // Simple calculation
                $profileProgress = 0;
                if(isset($intern)) {
                    $total = 14;
                    $filled = 0;
                    if($intern->photo_path) $filled++;
                    if($intern->full_name) $filled++;
                    if($intern->date_of_birth) $filled++;
                    if($intern->phone_number) $filled++;
                    if($intern->whatsapp_number) $filled++;
                    if($intern->province_id) $filled++;
                    if($intern->regency_id) $filled++;
                    if($intern->district_id) $filled++;
                    if($intern->village_id) $filled++;
                    if($intern->address) $filled++;
                    if($intern->rt) $filled++;
                    if($intern->rw) $filled++;
                    if($intern->instagram_username) $filled++;
                    if($intern->ktp_path) $filled++;
                    $profileProgress = round(($filled / $total) * 100);
                }
            @endphp

            {{-- Progress Bar Container --}}
            <div class="relative">
                {{-- Background Track --}}
                <div class="h-6 bg-black/50 border border-system-blue/20 relative overflow-hidden"
                     style="clip-path: polygon(6px 0, 100% 0, 100% calc(100% - 6px), calc(100% - 6px) 100%, 0 100%, 0 6px);">
                    
                    {{-- Grid Pattern --}}
                    <div class="absolute inset-0 opacity-10" style="background: repeating-linear-gradient(90deg, transparent, transparent 3px, rgba(0,168,255,0.3) 3px, rgba(0,168,255,0.3) 4px);"></div>
                    
                    {{-- Filled Bar --}}
                    <div class="absolute inset-0 bg-gradient-to-r from-cyan-500 via-system-blue to-blue-600 transition-all duration-1000 shadow-[inset_0_0_20px_rgba(0,168,255,0.5)]"
                         style="width: {{ $profileProgress }}%; clip-path: polygon(6px 0, 100% 0, 100% calc(100% - 6px), calc(100% - 6px) 100%, 0 100%, 0 6px);">
                        {{-- Shine Effect --}}
                        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent animate-shine"></div>
                    </div>
                    
                    {{-- Percentage Text --}}
                    <div class="absolute inset-0 flex items-center justify-center">
                        <span class="text-[10px] font-mono font-black text-white drop-shadow-[0_0_4px_rgba(0,0,0,0.8)] tracking-wider z-10">
                            {{ $profileProgress }}%
                        </span>
                    </div>
                </div>
                
                {{-- Corner Brackets --}}
                <div class="absolute -top-1 -left-1 w-2 h-2 border-t border-l border-cyan-400 group-hover:border-cyan-300 transition-colors"></div>
                <div class="absolute -bottom-1 -right-1 w-2 h-2 border-b border-r border-cyan-400 group-hover:border-cyan-300 transition-colors"></div>
            </div>

            {{-- Status Info --}}
            <div class="mt-2 flex items-center justify-between text-[8px]">
                <div class="flex items-center gap-1">
                    <div class="w-1 h-1 rounded-full bg-cyan-400 animate-pulse shadow-[0_0_4px_#00A8FF]"></div>
                    <span class="text-cyan-400/80 font-mono">ACTIVE</span>
                </div>
                <span class="text-white/30 font-mono uppercase">{{ $profileProgress }}/100</span>
            </div>
        </div>

        {{-- Attendance Status --}}
        <div class="glass-panel p-6 rounded-2xl relative overflow-hidden border border-white/5 hover:border-system-blue/30 transition-all">
             <div class="flex justify-between items-center mb-4">
                <h3 class="text-xs font-heading font-bold uppercase tracking-widest text-text-dim">Attendance Protocol</h3>
                <span class="px-2 py-0.5 rounded text-[8px] uppercase font-bold 
                    {{ $status === 'working' ? 'bg-green-500/20 text-green-500 border border-green-500/30' : 
                       ($status === 'overtime' ? 'bg-orange-500/20 text-orange-500 border border-orange-500/30 animate-pulse-slow' : 
                       ($status === 'on_break' ? 'bg-yellow-500/20 text-yellow-500 border border-yellow-500/30' : 
                       ($status === 'finished' ? 'bg-white/10 text-white/50' : 'bg-system-blue/20 text-system-blue'))) }}">
                    {{ str_replace('_', ' ', strtoupper($status)) }}
                </span>
            </div>
            
            <div class="flex flex-col items-center">
                <div class="relative w-40 h-40 mb-6 rounded-full {{ $status === 'overtime' ? 'shadow-[0_0_30px_rgba(249,115,22,0.2)]' : '' }}" 
                     id="attendance-timer" 
                     data-seconds="{{ $totalSeconds ?? 0 }}" 
                     data-status="{{ $status }}"
                     data-work-end="{{ $rules->work_end_time->format('H:i') }}">
                    <svg class="w-full h-full transform -rotate-90">
                        <circle cx="80" cy="80" r="70" stroke="currentColor" stroke-width="8" fill="transparent" class="text-white/5" />
                        <circle id="progress-ring" cx="80" cy="80" r="70" stroke="currentColor" stroke-width="8" fill="transparent"
                                stroke-dasharray="440" stroke-dashoffset="440" stroke-linecap="round"
                                class="{{ $status === 'overtime' ? 'text-orange-500' : 'text-primary' }} transition-all duration-1000" />
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span id="timer-display" class="text-2xl font-heading font-bold text-white font-mono tracking-wider {{ $status === 'overtime' ? 'text-orange-400' : '' }}">
                            00:00:00
                        </span>
                        <span class="text-[9px] uppercase tracking-widest text-text-dim mt-1 font-black">
                            @if($status === 'working') <span class="text-green-500 animate-pulse">● REGULAR</span>
                            @elseif($status === 'overtime') <span class="text-orange-500 animate-pulse">● OVERTIME</span>
                            @elseif($status === 'on_break') <span class="text-yellow-500">II PAUSED</span>
                            @elseif($status === 'standby') <span class="text-system-blue">STANDBY</span>
                            @else READY
                            @endif
                        </span>
                    </div>
                </div>
                
                @if($status === 'overtime')
                <div class="mb-4 px-3 py-1 bg-orange-500/10 border border-orange-500/20 rounded-full animate-bounce">
                    <span class="text-[9px] font-black text-orange-500 uppercase tracking-tighter">Bonus: {{ $rules->overtime_xp }} XP / Hour</span>
                </div>
                @endif


                <div class="relative w-full text-center">
                    @if($status === 'not_started')
                        <div class="space-y-3">
                            <button disabled class="w-full py-3 bg-white/5 border border-white/10 text-white/20 font-heading font-bold uppercase tracking-widest rounded cursor-not-allowed flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                START WORK
                            </button>
                            <p class="text-[8px] text-system-danger font-black uppercase tracking-widest animate-pulse">
                                [ SYSTEM_LOCKED: Awaiting Entry Scan from Petugas ]
                            </p>
                        </div>
                    @elseif($status === 'standby')
                        <div class="w-full">
                            @if($totalSeconds >= 28800)
                                <form action="{{ route('intern.attendance.overtime_start') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full py-3 bg-purple-500 text-bg-deep font-heading font-bold uppercase tracking-widest rounded hover:bg-white transition-all shadow-lg hover:shadow-[0_0_20px_#a855f7] animate-pulse">
                                        LEMBUR?
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('intern.attendance.work_start') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full py-3 bg-green-500 text-bg-deep font-heading font-bold uppercase tracking-widest rounded hover:bg-white transition-all shadow-lg hover:shadow-[0_0_20px_#22c55e]">
                                        START WORK
                                    </button>
                                </form>
                            @endif
                        </div>
                    @elseif($status === 'working' || $status === 'overtime')
                        <div class="w-full space-y-3">
                            <!-- Work Protocol: Break Controls -->
                            <div class="w-full">
                                @if($status === 'working')
                                    @if($canTakeBreak)
                                        <form action="{{ route('intern.attendance.break_start') }}" method="POST">
                                            @csrf
                                            <button type="submit" class="w-full py-3 bg-yellow-500/10 border border-yellow-500 text-yellow-500 font-heading font-bold uppercase tracking-widest rounded hover:bg-yellow-500 hover:text-black transition-all shadow-lg hover:shadow-[0_0_15px_rgba(234,179,8,0.3)] flex items-center justify-center gap-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                TAKE BREAK
                                            </button>
                                        </form>
                                    @elseif($hasTakenBreak)
                                        <div class="w-full py-3 bg-white/5 border border-white/10 text-white/20 font-heading font-bold uppercase tracking-widest rounded cursor-not-allowed flex items-center justify-center gap-2">
                                            <svg class="w-3 h-3 text-green-500/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                            BREAK COMPLETED
                                        </div>
                                    @else
                                        <div class="w-full py-3 bg-white/5 border border-white/10 text-white/20 font-heading font-bold uppercase tracking-widest rounded cursor-not-allowed flex items-center justify-center gap-2">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            SCHEDULED BREAK ({{ \Carbon\Carbon::parse($rules->break_start_time)->format('H:i') }})
                                        </div>
                                    @endif
                                @endif
                            </div>

                            <!-- Work Protocol: Termination -->
                            <form action="{{ route('intern.attendance.work_stop') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full py-3 bg-red-500/10 border border-red-500 text-red-500 font-heading font-bold uppercase tracking-widest rounded hover:bg-red-500 hover:text-white transition-all shadow-lg hover:shadow-[0_0_15px_rgba(239,68,68,0.3)] flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    STOP WORK
                                </button>
                            </form>
                        </div>
                    @elseif($status === 'on_break')
                        <div class="w-full">
                            <form action="{{ route('intern.attendance.break_end') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full py-3 bg-green-500 text-bg-deep font-heading font-bold uppercase tracking-widest rounded hover:bg-white transition-all shadow-[0_0_20px_#22c55e] animate-pulse flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    RESUME WORK
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="py-3 bg-white/5 border border-white/10 text-text-dim font-heading font-bold uppercase tracking-widest rounded cursor-not-allowed">
                            SHIFT ENDED
                        </div>
                    @endif
                </div>
            </div>
            
            @if(session('success'))
                <div class="absolute inset-0 bg-black/80 flex items-center justify-center z-20 backdrop-blur-sm animate-fade-in-out" onclick="this.style.display='none'">
                     <div class="text-center p-6">
                        <div class="w-16 h-16 bg-system-blue/20 rounded-full flex items-center justify-center mx-auto mb-4 border border-system-blue/50">
                            <svg class="w-8 h-8 text-system-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <h3 class="text-system-blue font-bold text-xl font-heading mb-2 uppercase tracking-tighter">PROTOCOL_UPDATED</h3>
                        <p class="text-xs text-white max-w-[200px] mx-auto">{{ session('success') }}</p>
                        <p class="text-[8px] text-text-dim mt-6 uppercase tracking-widest animate-pulse">Click to dismiss</p>
                     </div>
                </div>
            @endif

            <template id="overtime-alert">
                <div class="absolute inset-0 bg-orange-600/90 flex items-center justify-center z-50 backdrop-blur-md animate-system-boot">
                     <div class="text-center p-6">
                        <div class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-6 border-4 border-white animate-bounce-slow">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h3 class="text-white font-black text-2xl font-heading mb-2 uppercase tracking-tighter shadow-black">OVERTIME_PROTOCOL</h3>
                        <p class="text-sm text-white/90 font-bold max-w-[240px] mx-auto mb-8">Standard shift ended. Overtime mode engaged. Earn bonus XP now.</p>
                        <button onclick="window.location.reload()" class="px-8 py-3 bg-white text-orange-600 font-black uppercase text-xs rounded-full shadow-2xl hover:scale-110 transition-transform">ACKNOWLEDGE</button>
                     </div>
                </div>
            </template>
        </div>
    </div>

    <div class="md:col-span-12 lg:col-span-8 space-y-6">
        
        <div class="glass-panel p-6 rounded-2xl relative overflow-hidden bg-gradient-to-br from-bg-glass via-system-blue/5 to-bg-glass border border-system-blue/30 hover:border-system-blue/60 hover:shadow-[0_0_40px_rgba(0,168,255,0.25)] transition-all duration-500 group">
            
            <div class="absolute inset-0 z-0 pointer-events-none">
                <div class="absolute inset-0 bg-gradient-to-t from-system-blue/10 via-transparent to-transparent opacity-40"></div>
                <div class="absolute inset-0 bg-gradient-to-b from-transparent via-system-blue/20 to-transparent h-full animate-scan-slow"></div>
                <div class="absolute inset-0 opacity-5" style="background-image: linear-gradient(rgba(0,168,255,0.3) 1px, transparent 1px), linear-gradient(90deg, rgba(0,168,255,0.3) 1px, transparent 1px); background-size: 20px 20px;"></div>
            </div>

            <div class="absolute top-0 left-0 w-8 h-8 border-t-2 border-l-2 border-system-blue z-10 opacity-60 group-hover:opacity-100 transition-opacity"></div>
            <div class="absolute top-0 right-0 w-8 h-8 border-t-2 border-r-2 border-system-blue z-10 opacity-60 group-hover:opacity-100 transition-opacity"></div>
            <div class="absolute bottom-0 left-0 w-8 h-8 border-b-2 border-l-2 border-system-blue z-10 opacity-60 group-hover:opacity-100 transition-opacity"></div>
            <div class="absolute bottom-0 right-0 w-8 h-8 border-b-2 border-r-2 border-system-blue z-10 opacity-60 group-hover:opacity-100 transition-opacity"></div>

            <div class="absolute top-0 right-0 p-4 opacity-10 z-0">
                @if($currentMissionMember)
                    <div class="relative">
                        <img src="{{ asset('images/logo.webp') }}" class="w-24 h-24 object-contain grayscale brightness-200 animate-pulse-slow">
                        <span class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 text-[10px] font-black text-white">0%</span>
                    </div>
                @else
                    <img src="{{ asset('images/logo.webp') }}" class="w-32 h-32 object-contain grayscale brightness-200 animate-spin-slow">
                @endif
            </div>
            
            <div class="flex items-center justify-between mb-3 relative z-10 animate-slide-in-right">
                <h3 class="text-xs font-heading font-bold uppercase tracking-widest text-system-blue flex items-center gap-2">
                    <span class="w-1 h-4 bg-system-blue shadow-[0_0_10px_rgba(0,168,255,0.8)]"></span>
                    Current Operation
                </h3>
                @if($currentMissionMember)
                    <span class="px-2 py-0.5 rounded text-[8px] uppercase font-bold bg-system-blue/20 text-system-blue border border-system-blue/30 animate-pulse shadow-[0_0_10px_rgba(0,168,255,0.3)]">
                        ● Active
                    </span>
                @else
                    <span class="px-2 py-0.5 rounded text-[8px] uppercase font-bold bg-white/5 text-text-dim border border-white/10">
                        Standby
                    </span>
                @endif
            </div>

            @if($currentMissionMember)
                <h2 class="text-2xl font-heading font-bold text-white mb-6 uppercase relative z-10 animate-slide-in-right delay-100 text-shadow-[0_0_20px_rgba(0,168,255,0.5)]">
                    {{ $currentMissionMember->mission->title }}
                </h2>
            @else
                <div class="relative z-10 mb-6 animate-slide-in-right delay-100">
                    <h2 class="text-2xl font-heading font-bold uppercase text-white/30 tracking-widest">
                        NO_ACTIVE_MISSION
                    </h2>
                    <p class="text-xs text-text-dim uppercase tracking-widest mt-2 flex items-center gap-2">
                        <span class="inline-block w-2 h-2 bg-yellow-500/60 rounded-full animate-pulse"></span>
                        Awaiting Orders...
                    </p>
                </div>
            @endif
            
            @if($currentMissionMember)
                <div class="space-y-2 mb-6 relative z-10 animate-slide-in-right delay-200">
                    <div class="flex justify-between text-[10px] uppercase font-bold tracking-widest text-text-dim">
                        <span>Progress</span>
                        <span class="text-system-blue">0%</span>
                    </div>
                    <div class="w-full h-2 bg-white/5 rounded-full overflow-hidden border border-white/10">
                        <div class="h-full bg-gradient-to-r from-system-blue to-system-purple w-[0%] shadow-[0_0_15px_rgba(0,168,255,0.8)] relative overflow-hidden transition-all duration-1000">
                            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/40 to-transparent -translate-x-full animate-[shimmer_2s_infinite]"></div>
                        </div>
                    </div>
                </div>
            @endif
            
            <div class="flex gap-3 relative z-10 animate-slide-in-right delay-300">
                <button class="flex-1 bg-white/5 border border-white/20 hover:border-system-blue hover:bg-system-blue/20 text-white py-3 rounded-lg text-xs font-heading font-bold uppercase tracking-widest transition-all hover:shadow-[0_0_20px_rgba(0,168,255,0.3)] group/btn relative overflow-hidden">
                    <span class="relative z-10">View Brief</span>
                    <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/10 to-transparent -translate-x-full group-hover/btn:translate-x-full transition-transform duration-700"></div>
                </button>
                
                @if($currentMissionMember)
                    @if($currentMissionMember->status === 'joined')
                        <button onclick="document.getElementById('submit-modal').classList.remove('hidden')" class="flex-1 bg-system-blue/20 border border-system-blue text-system-blue py-3 rounded-lg text-xs font-heading font-bold uppercase tracking-widest transition-all hover:bg-system-blue hover:text-white hover:shadow-[0_0_25px_rgba(0,168,255,0.5)] relative overflow-hidden group/btn">
                            <span class="relative z-10">Submit Log</span>
                            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent -translate-x-full group-hover/btn:translate-x-full transition-transform duration-700"></div>
                        </button>
                    @elseif($currentMissionMember->status === 'pending')
                        <button disabled class="flex-1 bg-yellow-500/10 border border-yellow-500/30 text-yellow-500 py-3 rounded-lg text-xs font-heading font-bold uppercase tracking-widest cursor-not-allowed">
                            Pending Review
                        </button>
                    @elseif($currentMissionMember->status === 'approved')
                        <button disabled class="flex-1 bg-green-500/10 border border-green-500/30 text-green-500 py-3 rounded-lg text-xs font-heading font-bold uppercase tracking-widest cursor-not-allowed">
                            Mission Clear
                        </button>
                    @else
                        <button onclick="document.getElementById('submit-modal').classList.remove('hidden')" class="flex-1 bg-system-blue/20 border border-system-blue text-system-blue py-3 rounded-lg text-xs font-heading font-bold uppercase tracking-widest transition-all hover:bg-system-blue hover:text-white hover:shadow-[0_0_25px_rgba(0,168,255,0.5)]">
                            Submit Log
                        </button>
                    @endif
                @else
                    <button disabled class="flex-1 bg-white/5 border border-white/10 text-text-dim py-3 rounded-lg text-xs font-heading font-bold uppercase tracking-widest opacity-50 cursor-not-allowed">
                        No Active Mission
                    </button>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <a href="{{ route('intern.history') }}?tab=wallet" class="glass-panel p-6 rounded-2xl relative overflow-hidden group hover:border-secondary/50 hover:shadow-[0_0_20px_rgba(33,230,193,0.2)] transition-all block border border-white/5">
                <h3 class="text-[10px] font-heading font-black uppercase tracking-[0.2em] text-text-dim mb-4 flex items-center gap-2">
                    <span class="w-1 h-3 bg-secondary"></span>
                    Financial Unit
                </h3>
                <div class="flex items-baseline gap-1">
                    <span class="text-sm text-text-dim font-bold">Rp</span>
                    <span class="text-3xl font-heading font-bold text-white">{{ number_format($personalWallet->balance ?? 0, 0, ',', '.') }}</span>
                </div>
                <div class="mt-4 pt-4 border-t border-white/5 flex justify-between items-center group-hover:border-secondary/20 transition-colors">
                    <span class="text-[10px] uppercase text-text-dim tracking-widest">Savings <span class="text-secondary">Rp {{ number_format($farewellWallet->balance ?? 0, 0, ',', '.') }}</span></span>
                    <div class="flex items-center gap-1 text-[8px] font-bold text-secondary uppercase opacity-0 group-hover:opacity-100 transition-all translate-x-2 group-hover:translate-x-0">
                        View_Log
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </div>
                </div>
            </a>

            <div class="glass-panel p-6 rounded-2xl relative overflow-hidden">
                <h3 class="text-xs font-heading font-bold uppercase tracking-widest text-text-dim mb-4">Recent Logs</h3>
                <div class="space-y-3">
                    @forelse($recentLogs as $log)
                        <div class="flex items-center gap-3">
                            <div class="w-1.5 h-1.5 rounded-full {{ $log->scan_type === 'check_in' ? 'bg-green-500' : ($log->scan_type === 'check_out' ? 'bg-primary' : 'bg-yellow-500') }}"></div>
                            <p class="text-[10px] uppercase tracking-wide text-text-dim">
                                {{ str_replace('_', ' ', $log->scan_type) }} 
                                <span class="text-white ml-2">{{ $log->scan_time->format('H:i') }}</span>
                            </p>
                        </div>
                    @empty
                        <p class="text-[10px] text-text-dim italic">NO_LOGS_DETECTED</p>
                    @endforelse
                </div>
            </div>

            <div class="glass-panel p-6 rounded-2xl relative overflow-hidden md:col-span-2">
                <div class="flex justify-between items-end mb-6">
                    <div>
                        <h3 class="text-xs font-heading font-bold uppercase tracking-widest text-text-dim">Batch Ranking</h3>
                        <p class="text-[10px] text-white/50">Real-time performance metrics</p>
                    </div>
                    <div class="px-2 py-1 bg-white/5 rounded text-[10px] text-white border border-white/10">
                        Top 10 / {{ count($leaderboard) }} Players
                    </div>
                </div>
                
                <div class="space-y-2 max-h-[400px] overflow-y-auto pr-2 custom-scrollbar">
                    @foreach($leaderboard as $rankIdx => $entry)
                        @php
                            $rank = $rankIdx + 1;
                            $isMe = $entry->id === $intern->id;
                            $xp = $entry->total_points ?? 0;
                            // Calculate progress relative to the top player or a fixed max
                            $maxXP = $leaderboard->first()->total_points ?? 1;
                            $progress = $maxXP > 0 ? ($xp / $maxXP) * 100 : 0;
                            
                            $rankColor = match($rank) {
                                1 => 'text-system-gold border-system-gold bg-system-gold/10',
                                2 => 'text-system-blue border-system-blue bg-system-blue/10',
                                3 => 'text-system-purple border-system-purple bg-system-purple/10',
                                default => 'text-text-dim border-white/10 bg-white/5'
                            };
                        @endphp
                        
                        <div class="flex items-center gap-4 p-3 rounded border {{ $isMe ? 'border-primary bg-primary/10' : 'border-white/5 hover:bg-white/5' }} transition-all group">
                            <div class="w-8 h-8 flex items-center justify-center rounded font-heading font-bold border {{ $rankColor }} {{ $rank <= 3 ? 'shadow-lg' : '' }}">
                                #{{ $rank }}
                            </div>

                            <div class="flex-1">
                                <div class="flex justify-between items-center mb-1">
                                    <span class="text-xs font-bold {{ $isMe ? 'text-primary' : 'text-white' }}">
                                        {{ $isMe ? ($entry->full_name ?? $entry->user->name) . ' (YOU)' : ($entry->full_name ?? $entry->user->name) }}
                                    </span>
                                    <span class="text-[10px] font-heading {{ $rank <= 3 ? 'text-white' : 'text-text-dim' }}">{{ number_format($xp) }} XP</span>
                                </div>
                                <div class="w-full h-1.5 bg-bg-deep rounded-full overflow-hidden">
                                    <div class="h-full {{ $rank === 1 ? 'bg-system-gold' : ($isMe ? 'bg-primary' : 'bg-white/20') }}" style="width: {{ $progress }}%"></div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

{{-- 2. MODALS (SUBMIT & RANK UP) --}}
@if($currentMissionMember && ($currentMissionMember->status === 'joined' || $currentMissionMember->status === 'rejected'))
<div id="submit-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm hidden">
    <div class="bg-bg-deep border border-primary/30 w-full max-w-md rounded-2xl overflow-hidden shadow-[0_0_50px_rgba(230,30,37,0.2)] animate-system-boot">
        <div class="p-6 border-b border-white/10 flex justify-between items-center">
            <div>
                <h3 class="text-white font-heading font-bold uppercase tracking-widest">Transmit Evidence</h3>
                <p class="text-[8px] text-text-dim mt-1">SECURE CONNECTION ESTABLISHED</p>
            </div>
            <button onclick="document.getElementById('submit-modal').classList.add('hidden')" class="text-text-dim hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        <form action="{{ route('intern.mission_members.submit', $currentMissionMember->id) }}" method="POST" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-[10px] uppercase font-bold text-text-dim mb-2 tracking-widest">Execution Log</label>
                <textarea name="submission_text" required rows="4" class="w-full bg-white/5 border border-white/10 rounded-lg p-3 text-white text-sm focus:border-primary outline-none transition-all placeholder:text-white/10" placeholder="Describe the steps taken to finalize the objective..."></textarea>
            </div>
            <div>
                <label class="block text-[10px] uppercase font-bold text-text-dim mb-2 tracking-widest">Direct Link (Proof)</label>
                <input type="url" name="submission_link" class="w-full bg-white/5 border border-white/10 rounded-lg p-3 text-white text-sm focus:border-primary outline-none transition-all placeholder:text-white/10" placeholder="https://github.com/repository-link">
            </div>
            
            <div class="pt-4">
                <button type="submit" class="w-full group relative overflow-hidden bg-primary text-white font-heading font-extrabold py-4 rounded-lg uppercase tracking-[0.2em] shadow-[0_10px_20px_rgba(230,30,37,0.3)] hover:shadow-[0_15px_30px_rgba(230,30,37,0.5)] transition-all">
                    <span class="relative z-10">Execute_Submission</span>
                    <div class="absolute inset-0 bg-white/20 -translate-x-full group-hover:translate-x-0 transition-transform duration-500"></div>
                </button>
                <p class="text-[8px] text-center text-text-dim mt-4 uppercase tracking-widest">Warning: Fraudulent data will result in penalty zone transfer</p>
            </div>
        </form>
    </div>
</div>
@endif

@if($rankUpNotification)
<div id="rank-up-modal" class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-bg-deep/90 backdrop-blur-2xl animate-fade-in">
    <div class="relative w-full max-w-lg overflow-hidden glass-panel border border-system-gold/50 rounded-3xl shadow-[0_0_100px_rgba(255,215,0,0.2)] p-12 text-center transform transition-all animate-system-boot">
        
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-64 h-64 bg-system-gold opacity-10 rounded-full blur-[100px]"></div>
        
        <div class="relative z-10 mx-auto w-32 h-32 mb-8 animate-bounce-slow">
            <svg class="w-full h-full text-system-gold drop-shadow-[0_0_20px_#FFD700]" fill="currentColor" viewBox="0 0 20 20">
                <path d="M5 4a2 2 0 012-2h6a2 2 0 012 2v14l-5-2.5L5 18V4z"></path>
            </svg>
            <div class="absolute inset-0 flex items-center justify-center">
                <span class="text-4xl font-heading font-black text-bg-deep">{{ $rankUpNotification->data['new_rank'] ?? '?' }}</span>
            </div>
        </div>

        <h2 class="relative z-10 text-3xl font-heading font-black text-white uppercase tracking-[0.3em] mb-4">
            PROMOTION_DETECTED
        </h2>
        
        <p class="relative z-10 text-text-dim uppercase tracking-widest text-[10px] mb-8 leading-relaxed max-w-sm mx-auto">
            Hanya Elite yang bisa mencapai titik ini. Operative <span class="text-white font-bold">{{ auth()->user()->name }}</span> kini telah diakui sebagai kelas hunter yang lebih tinggi.
        </p>

        <div class="relative z-10 p-6 bg-white/5 border border-white/10 rounded-2xl mb-10">
            <span class="block text-[10px] uppercase text-text-dim mb-1">New_Access_Level</span>
            <span class="block text-2xl font-black text-system-gold tracking-widest">{{ $rankUpNotification->data['new_rank'] ?? '?' }}-RANK</span>
        </div>

        <button onclick="dismissRankUp('{{ $rankUpNotification->id }}')" class="relative z-10 w-full py-5 bg-system-gold text-bg-deep font-heading font-black uppercase tracking-[0.3em] rounded-xl hover:shadow-[0_0_30px_#FFD700] transition-all transform hover:scale-[1.02] active:scale-[0.98]">
            ACCEPT_PROMOTION
        </button>

        <div class="absolute bottom-4 left-0 right-0 text-center opacity-20">
            <span class="text-[8px] font-mono whitespace-nowrap overflow-hidden">RANK_UP_PROTOCOL_V.4.0_AUTH_SUCCESS_RANK_UP_PROTOCOL_V.4.0_AUTH_SUCCESS</span>
        </div>
    </div>
</div>
@endif

{{-- 3. SYSTEM COMPANION — CHIBI JIN-WOO (STATIONARY + SIDE BUBBLE) --}}
<div x-data="{
        showBubble: false,
        currentMsg: '',
        isScrolled: false,
        msgs: [
            'Semangat Hunter! Jangan lupa istirahat.',
            'Misi harian belum selesai? Gas!',
            'Rank S sudah di depan mata...',
            'Ingat minum air. +10 Stamina.',
            'Error adalah guru terbaik.',
            'Arise. Your potential is limitless.'
        ],
        speak() {
            this.currentMsg = this.msgs[Math.floor(Math.random() * this.msgs.length)];
            this.showBubble = true;
            setTimeout(() => { this.showBubble = false; }, 5000);
        },
        init() {
            // Auto-speak every 15 seconds
            setInterval(() => {
                if (!this.showBubble) {
                    this.speak();
                }
            }, 15000);

            // Track scroll position untuk efek visual (opsional)
            window.addEventListener('scroll', () => {
                this.isScrolled = window.scrollY > 100;
            });
        }
     }"
     {{-- 
        KUNCI PERBAIKAN:
        - `fixed` → chibi selalu terlihat saat scroll (mengikuti viewport)
        - `bottom-6 right-6` → pojok kanan bawah
        - `z-40` (bukan z-[999]) → tidak overlap navbar/modal penting
        - `pointer-events-none` pada wrapper, `pointer-events-auto` pada elemen interaktif
        - Pada mobile (layar kecil), chibi diperkecil dengan `scale-75` agar tidak nutupin bottom nav
     --}}
     class="fixed bottom-6 right-4 md:right-6 z-40 flex items-end gap-3 pointer-events-none"
     :class="{ 'bottom-20 md:bottom-6': true }"
     style="bottom: calc(1.5rem + env(safe-area-inset-bottom, 0px));">

    {{-- SPEECH BUBBLE (muncul di sebelah kiri chibi) --}}
    <div x-show="showBubble"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-x-4 scale-90"
         x-transition:enter-end="opacity-100 translate-x-0 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 translate-x-4 scale-90"
         class="relative pointer-events-auto max-w-[180px] md:max-w-[220px] mb-6 md:mb-8">
        
        <div class="bg-white rounded-2xl rounded-br-none px-3 py-2 md:px-4 md:py-3 border-[3px] border-black shadow-[-4px_4px_0px_#000] relative">
            <p class="text-black text-[10px] md:text-xs font-bold leading-tight font-mono" x-text="currentMsg"></p>
            <a href="{{ route('intern.ai_chat') }}"
               class="mt-2 flex items-center justify-center gap-1 text-[9px] md:text-[10px] bg-[#00A8FF] text-white rounded-full px-2 py-1 md:px-3 font-heading uppercase tracking-wider hover:bg-[#33BBFF] transition-colors">
                <span>Chat with me</span>
                <svg class="w-2.5 h-2.5 md:w-3 md:h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
        
        {{-- Ekor Bubble (Nunjuk ke arah Chibi di kanan) --}}
        <div class="absolute bottom-4 -right-[12px] w-0 h-0 border-t-[8px] border-b-[8px] border-l-[12px] border-t-transparent border-b-transparent border-l-black"
             style="filter: drop-shadow(2px 0 0 #000);">
            <div class="absolute -top-[8px] -left-[14px] w-0 h-0 border-t-[8px] border-b-[8px] border-l-[12px] border-t-transparent border-b-transparent border-l-white"></div>
        </div>
    </div>

    {{-- CHIBI CHARACTER --}}
    <button @click="speak()" class="pointer-events-auto group relative w-20 h-28 md:w-24 md:h-32 cursor-pointer focus:outline-none shrink-0">
        {{-- Aura glow di bawah kaki --}}
        <div class="absolute bottom-2 left-1/2 -translate-x-1/2 w-12 h-6 md:w-16 md:h-8 bg-[#00A8FF]/20 rounded-full blur-xl group-hover:bg-[#00A8FF]/40 transition-all animate-pulse"></div>
        
        {{-- Chibi Image --}}
        <img src="{{ asset('assets/img/Chibi.png') }}"
             alt="System AI"
             class="relative w-full h-full object-contain drop-shadow-[0_0_10px_rgba(0,168,255,0.5)] animate-float">
             
        {{-- Online Status Indicator --}}
        <div class="absolute top-2 right-2 w-2.5 h-2.5 md:w-3 md:h-3 bg-green-500 rounded-full border-2 border-[#050914] shadow-[0_0_8px_#22c55e]"></div>
    </button>
</div>

{{-- 4. SCRIPTS & STYLES --}}
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // --- ATTENDANCE TIMER LOGIC ---
        const container = document.getElementById('attendance-timer');
        if (container) {
            const ring = document.getElementById('progress-ring');
            const display = document.getElementById('timer-display');
            let totalSeconds = parseInt(container.dataset.seconds);
            let status = container.dataset.status;
            let workEndTime = container.dataset.workEnd; // e.g. "17:00"
            const targetSeconds = 28800; // 8 Hours (Used for circle progress only)
            const circumference = 440;

            function checkOvertimeTransition() {
                if (status === 'working') {
                    const now = new Date();
                    const [hEnd, mEnd] = workEndTime.split(':').map(Number);
                    const graceLimit = new Date();
                    graceLimit.setHours(hEnd, mEnd + 10, 0, 0); // Grace period: 10 mins

                    if (now > graceLimit) {
                        // REVEAL OVERTIME MODAL
                        const template = document.getElementById('overtime-alert');
                        const clone = template.content.cloneNode(true);
                        container.closest('.glass-panel').appendChild(clone);
                        status = 'overtime'; // Prevent multiple triggers
                    }
                }
            }

            function updateUI() {
                const h = Math.floor(totalSeconds / 3600).toString().padStart(2, '0');
                const m = Math.floor((totalSeconds % 3600) / 60).toString().padStart(2, '0');
                const s = (totalSeconds % 60).toString().padStart(2, '0');
                display.textContent = `${h}:${m}:${s}`;
                const progress = Math.min(totalSeconds / targetSeconds, 1);
                const offset = circumference - (progress * circumference);
                ring.style.strokeDashoffset = offset;
            }
            updateUI(); 
            if (status === 'working' || status === 'overtime') {
                setInterval(() => {
                    totalSeconds++;
                    updateUI();
                    
                    // Check for dynamic transitions every minute
                    if (totalSeconds % 60 === 0) {
                        checkOvertimeTransition();
                    }

                    // Auto-stop mechanics: Max 4 hours overtime (14400s)
                    if (status === 'overtime' && {{ $overtimeMinutes ?? 0 }} >= 240) {
                        fetch(`{{ route('intern.attendance.auto_stop') }}`, {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                        }).then(() => window.location.reload());
                    }
                }, 1000);
            }
        }

        // --- ANIMATIONS ---
        document.querySelectorAll('.animate-count').forEach(el => {
            const target = parseInt(el.dataset.value);
            const pad = parseInt(el.dataset.pad) || 0;
            const duration = 800; 
            const stepTime = 20;
            const steps = duration / stepTime;
            const increment = target / steps;
            let current = 0;
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                let formatted = Math.floor(current).toLocaleString('en-US');
                if (pad > 0) {
                    formatted = Math.floor(current).toString().padStart(pad, '0');
                }
                el.textContent = formatted;
            }, stepTime);
        });

        const chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
        document.querySelectorAll('.animate-decode').forEach(el => {
            const originalText = el.dataset.value;
            let iterations = 0;
            const interval = setInterval(() => {
                el.innerText = originalText.split('').map((letter, index) => {
                        if (index < iterations) return originalText[index];
                        return chars[Math.floor(Math.random() * chars.length)];
                    }).join('');
                if (iterations >= originalText.length) clearInterval(interval);
                iterations += 1; 
            }, 50);
        });

        const typeElements = document.querySelectorAll('.type-effect');
        typeElements.forEach(el => {
            const text = el.dataset.text;
            const delay = parseInt(el.dataset.delay) || 0;
            el.innerText = '';  
            el.classList.add('typing-cursor');
            setTimeout(() => {
                let i = 0;
                const interval = setInterval(() => {
                    el.innerText += text.charAt(i);
                    i++;
                    if (i >= text.length) clearInterval(interval);
                }, 50); 
            }, delay);
        });
    });

    function dismissRankUp(id) {
        const modal = document.getElementById('rank-up-modal');
        modal.classList.add('opacity-0');
        fetch('/notifications/' + id + '/read', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        }).then(() => {
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        });
    }
</script>

<style>
@keyframes scan-horizontal { 0% { transform: translateX(-100%); } 100% { transform: translateX(400%); } }
.animate-scan-horizontal { animation: scan-horizontal 3s linear infinite; }
@keyframes shine { 0% { transform: translateX(-100%); } 100% { transform: translateX(200%); } }
.animate-shine { animation: shine 2s ease-in-out infinite; }
@keyframes blink { 0%, 90%, 100% { transform: translate(-50%, 0) scaleY(1); } 95% { transform: translate(-50%, 0) scaleY(0.1); } }
.animate-blink { animation: blink 4s infinite; }
/* Pastikan chibi tidak overlap bottom navigation di mobile */
@media (max-width: 767px) {
    /* Jika ada bottom nav (pb-24 di wrapper), chibi naik di atasnya */
    .chibi-wrapper {
        bottom: 5.5rem !important; /* 88px = tinggi bottom nav mobile */
    }
}

/* Konten utama diberi ruang di kanan agar tidak tertutup chibi */
@media (min-width: 768px) {
    .dashboard-content-wrapper {
        padding-right: 7rem; /* 112px — lebar chibi + gap */
    }
}

/* Animasi float tetap sama */
@keyframes float-y { 
    0%, 100% { transform: translateY(0); } 
    50% { transform: translateY(-10px); } 
}
.animate-float { animation: float-y 6s ease-in-out infinite; }
/* Subtle head shake (geleng-geleng) */
@keyframes head-shake {
    0%, 100% { transform: rotate(0deg); }
    25% { transform: rotate(-3deg); }
    75% { transform: rotate(3deg); }
}
.animate-head-shake {
    animation: head-shake 4s ease-in-out infinite;
}

/* CHIBI COMIC MARQUEE — text scrolls sideways inside bubble */
@keyframes chibi-scroll {
    0% { transform: translateX(100%); }
    100% { transform: translateX(-100%); }
}
.chibi-marquee {
    display: inline-block;
    animation: chibi-scroll 6s linear infinite;
}
</style>

@endsection