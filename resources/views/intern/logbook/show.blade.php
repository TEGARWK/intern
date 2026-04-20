@extends('layouts.app')

@section('content')
<div class="space-y-6 animate-system-boot">
    
    <!-- Header Protocol -->
    <div class="flex flex-col md:flex-row justify-between items-end gap-4 border-b border-white/10 pb-4 relative">
        <div class="absolute inset-0 bg-[linear-gradient(transparent_50%,rgba(0,168,255,0.02)_50%)] bg-[length:100%_4px] pointer-events-none mix-blend-screen -z-10"></div>
        
        <div>
            <div class="flex items-center gap-3 mb-2">
                <a href="{{ route('intern.logbook.index') }}" class="text-white/50 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
                <h1 class="text-3xl font-heading font-bold text-white flex items-center gap-2">
                    <span class="w-1.5 h-8 bg-system-blue shadow-[0_0_15px_#00A8FF]"></span>
                    OPERATIVE_ACTIVITY_LOG 
                    <span class="text-system-blue opacity-50 ml-2">[{{ $weeklyReport->week_number }}]</span>
                </h1>
            </div>
            <p class="text-xs text-text-dim font-heading uppercase tracking-widest mt-1">
                Week {{ $weeklyReport->week_number }} Cycle: <span class="text-system-gold">{{ $startOfWeek->format('d M') }} - {{ $endOfWeek->format('d M Y') }}</span>
            </p>
        </div>
        
        <div class="flex items-center gap-3">
            @if(in_array($weeklyReport->status, ['submitted', 'approved']))
                <a href="{{ route('intern.logbook.weekly.pdf', $weeklyReport->id) }}" target="_blank" class="px-3 py-2 text-[10px] md:text-xs font-bold uppercase tracking-widest rounded transition-all bg-system-blue/10 hover:bg-system-blue/20 text-system-blue border border-system-blue/50 flex items-center gap-2 shadow-[0_0_10px_rgba(0,168,255,0.2)]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    EXPORT_PDF
                </a>
            @endif
            <span class="px-4 py-2 text-xs font-bold uppercase tracking-widest rounded transition-all border 
                {{ $weeklyReport->status == 'draft' ? 'bg-bg-deep text-text-dim border-white/10' : 
                  ($weeklyReport->status == 'submitted' ? 'bg-system-blue/20 text-system-blue border-system-blue shadow-[0_0_10px_rgba(0,168,255,0.3)]' : 
                  ($weeklyReport->status == 'revision' ? 'bg-system-danger/20 text-system-danger border-system-danger shadow-[0_0_10px_rgba(230,30,37,0.3)]' : 
                  'bg-green-500/20 text-green-400 border-green-500 shadow-[0_0_10px_rgba(34,197,94,0.3)]')) }}">
                STATUS: [{{ $weeklyReport->status }}]
            </span>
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
    @if($weeklyReport->status === 'revision')
        <div class="bg-system-danger/10 border border-system-danger/30 p-5 rounded-lg mb-6 relative overflow-hidden">
            <div class="absolute inset-0 bg-[linear-gradient(45deg,transparent_25%,rgba(230,30,37,0.05)_50%,transparent_75%)] bg-[length:10px_10px] pointer-events-none"></div>
            <div class="flex items-center gap-2 mb-3 relative z-10">
                <span class="w-2 h-2 rounded-full bg-system-danger animate-pulse shadow-[0_0_5px_#e61e25]"></span>
                <h4 class="font-heading font-bold text-system-danger uppercase tracking-widest text-sm">REVISION_REQUIRED</h4>
            </div>
            <p class="text-[11px] text-gray-400 font-mono mb-4 leading-relaxed tracking-wide relative z-10">
                Central command has requested modifications to your activity log before final approval.
            </p>
            <div class="mt-4 pt-3 border-t border-system-danger/20 relative z-10">
                <span class="text-[10px] text-system-danger/70 font-mono uppercase">>> Supervisor Notes:</span>
                <p class="text-sm text-red-200 mt-1 italic whitespace-pre-line border-l-2 border-system-danger/30 pl-2"> "{{ $weeklyReport->review_notes }}" </p>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Left Column: Daily Logs per day -->
        <div class="lg:col-span-2 space-y-4">
            
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-heading font-bold text-system-blue tracking-widest uppercase flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Daily_Data_Stream
                </h3>
            </div>

            @for($i = 0; $i < 5; $i++)
                @php
                    $currentDate = $startOfWeek->copy()->addDays($i);
                    $dateString = $currentDate->toDateString();
                    $logsForDay = $dailyLogs->get($dateString, collect());
                    $isFuture = $currentDate->isAfter($today);
                    $isEditable = !$isFuture && in_array($weeklyReport->status, ['draft', 'revision']);
                @endphp

                <div class="glass-panel rounded-xl border-l-2 {{ $logsForDay->count() > 0 ? 'border-l-system-gold' : 'border-l-white/10' }} {{ $isFuture ? 'opacity-50' : '' }} relative overflow-hidden transition-all">
                    
                    <!-- Day Header -->
                    <div class="flex items-center justify-between px-5 pt-4 pb-3 border-b border-white/5">
                        <div class="flex items-center gap-3">
                            <span class="w-2 h-2 rounded-full {{ $logsForDay->count() > 0 ? 'bg-system-gold shadow-[0_0_5px_#FFD700]' : ($isFuture ? 'bg-white/10' : 'bg-white/20') }}"></span>
                            <div>
                                <span class="font-heading font-bold text-white uppercase tracking-[0.1em] text-sm">
                                    {{ $currentDate->translatedFormat('l') }}
                                </span>
                                <span class="text-xs text-text-dim font-mono block">{{ $currentDate->format('d M Y') }}</span>
                            </div>
                        </div>
                        @if($logsForDay->count() > 0)
                            <span class="text-[10px] text-system-gold bg-system-gold/10 border border-system-gold/20 px-2 py-0.5 rounded font-mono tracking-wider">
                                {{ $logsForDay->count() }} ACTIVIT{{ $logsForDay->count() > 1 ? 'IES' : 'Y' }}
                            </span>
                        @endif
                    </div>

                    <div class="px-5 py-4 space-y-3 relative z-10">

                        @if($isFuture)
                            <!-- Future Lock -->
                            <div class="h-12 flex items-center justify-center border border-dashed border-white/10 rounded-lg bg-bg-deep/50">
                                <span class="text-xs font-mono text-white/30 uppercase tracking-widest"><< TEMPORAL_LOCK_ACTIVE >></span>
                            </div>
                        @else
                            {{-- Display existing activities --}}
                            @forelse($logsForDay as $log)
                                <div class="flex items-start gap-3 bg-bg-deep border border-system-gold/15 p-3 rounded-lg group relative">
                                    <!-- Time badge -->
                                    <div class="flex-shrink-0 text-center">
                                        <span class="inline-block text-[10px] text-system-blue bg-system-blue/10 px-2 py-1 rounded border border-system-blue/20 font-mono tracking-wider whitespace-nowrap">
                                            {{ \Carbon\Carbon::parse($log->start_time)->format('H:i') }}<br>–<br>{{ \Carbon\Carbon::parse($log->end_time)->format('H:i') }}
                                        </span>
                                    </div>
                                    <!-- Activity text -->
                                    <p class="text-sm text-gray-300 whitespace-pre-line leading-relaxed flex-1">{{ $log->activity }}</p>
                                    <!-- Delete button (only draft/revision) -->
                                    @if($isEditable)
                                        <form action="{{ route('intern.logbook.daily.delete', $log->id) }}" method="POST" class="flex-shrink-0" onsubmit="return confirm('Hapus aktivitas ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Hapus Aktivitas" class="text-white/20 hover:text-system-danger transition-colors p-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @empty
                                @if(!$isEditable)
                                    <div class="h-12 flex items-center justify-center border border-dashed border-white/10 rounded-lg bg-bg-deep/50">
                                        <span class="text-xs font-mono text-white/30 uppercase tracking-widest"><< LOCKED_NO_LOG >></span>
                                    </div>
                                @endif
                            @endforelse

                            {{-- Add Activity Form (if editable) --}}
                            @if($isEditable)
                                <div x-data="{ open: false }" class="mt-2">
                                    <button @click="open = !open" type="button"
                                        class="w-full flex items-center justify-center gap-2 py-2 border border-dashed border-system-blue/30 rounded-lg text-system-blue text-xs font-mono uppercase tracking-widest hover:border-system-blue/60 hover:bg-system-blue/5 transition-all">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                        <span x-text="open ? 'CANCEL' : 'ADD_ACTIVITY'"></span>
                                    </button>

                                    <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="mt-3">
                                        <form action="{{ route('intern.logbook.daily.save') }}" method="POST" class="bg-bg-deep border border-white/10 p-4 rounded-lg space-y-3">
                                            @csrf
                                            <input type="hidden" name="weekly_report_id" value="{{ $weeklyReport->id }}">
                                            <input type="hidden" name="date" value="{{ $dateString }}">
                                            
                                            <div class="grid grid-cols-2 gap-3">
                                                <div>
                                                    <label class="block text-[10px] tracking-widest text-text-dim uppercase mb-1">T-Start</label>
                                                    <input type="time" name="start_time" required value="08:00" class="w-full bg-white/5 border border-white/10 text-white text-xs rounded p-2 focus:border-system-blue focus:ring-1 focus:ring-system-blue outline-none transition-all font-mono">
                                                </div>
                                                <div>
                                                    <label class="block text-[10px] tracking-widest text-text-dim uppercase mb-1">T-End</label>
                                                    <input type="time" name="end_time" required value="17:00" class="w-full bg-white/5 border border-white/10 text-white text-xs rounded p-2 focus:border-system-blue focus:ring-1 focus:ring-system-blue outline-none transition-all font-mono">
                                                </div>
                                            </div>
                                            
                                            <div>
                                                <textarea name="activity" rows="3" required placeholder="Transmit activity details..." class="w-full bg-white/5 border border-white/10 text-white text-sm rounded p-3 focus:border-system-blue focus:ring-1 focus:ring-system-blue outline-none transition-all custom-scrollbar placeholder-white/20"></textarea>
                                            </div>
                                            
                                            <div class="flex justify-end">
                                                <button type="submit" class="px-4 py-2 border border-system-blue text-system-blue hover:bg-system-blue hover:text-bg-deep transition-all rounded text-[10px] font-bold uppercase tracking-widest">
                                                    Commit_Log
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @endif
                        @endif

                    </div>
                </div>
            @endfor
        </div>

        <!-- Right Column: Transmit Protocol -->
        <div class="lg:col-span-1">
            <div class="glass-panel p-6 rounded-xl lg:sticky top-[100px] border border-system-blue/30 relative overflow-hidden">
                <div class="absolute inset-0 bg-grid-animate opacity-10 mix-blend-screen pointer-events-none"></div>

                <h3 class="text-sm font-heading font-bold text-system-blue mb-4 border-b border-white/10 pb-3 tracking-widest uppercase flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    Transmission_Gateway
                </h3>
                
                <p class="text-[11px] text-text-dim font-mono mb-6 leading-relaxed">
                    Weekly data packages must be finalized and transmitted to central command at the end of every cycle (Friday/Weekend).
                </p>

                @if(in_array($weeklyReport->status, ['draft', 'revision']))
                    @php
                        $isWeekend = $today->isFriday() || $today->isSaturday() || $today->isSunday();
                        $hasLogs = $dailyLogs->flatten()->count() > 0;
                    @endphp

                    @if(!$hasLogs)
                        <div class="p-4 bg-white/5 border border-white/10 rounded-lg text-center">
                            <span class="text-xs text-text-dim uppercase tracking-widest opacity-50">NO_DATA_TO_TRANSMIT</span>
                        </div>
                    @elseif(!$isWeekend && config('app.env') !== 'local' && !request()->has('force')) 
                        {{-- (Trik = tambahkan ?force=1 di URL jika ingin bypass saat testing) --}}
                        <div class="p-4 bg-system-danger/5 border border-system-danger/20 rounded-lg text-center">
                            <span class="block w-2 h-2 rounded-full bg-system-danger mx-auto mb-2 opacity-50"></span>
                            <span class="text-[10px] text-system-danger uppercase tracking-widest opacity-80 decoration-system-danger/50">TRANSMISSION_LOCKED</span>
                            <p class="text-[9px] text-text-dim mt-2 font-mono">Gateway only opens on Friday/Saturday/Sunday.</p>
                        </div>
                    @else
                        <form action="{{ route('intern.logbook.weekly.submit', $weeklyReport->id) }}" method="POST" onsubmit="return confirm('Initiate final transmission? Modifying logs will be restricted after submission.')" class="relative z-10">
                            @csrf
                            <button type="submit" class="w-full relative group bg-system-blue text-bg-deep font-heading font-bold uppercase tracking-widest py-3 rounded overflow-hidden transition-all hover:shadow-[0_0_20px_rgba(0,168,255,0.4)]">
                                <span class="relative z-10 flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                                    INITIATE_TRANSMISSION
                                </span>
                                <div class="absolute inset-0 bg-white/20 translate-y-full group-hover:translate-y-0 transition-transform flex items-center justify-center"></div>
                            </button>
                        </form>
                    @endif
                @else
                    <div class="bg-white/5 p-5 rounded-lg border border-white/10 text-center">
                        <span class="w-12 h-12 flex items-center justify-center bg-system-blue/10 rounded-full mx-auto mb-3">
                            <svg class="w-6 h-6 text-system-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </span>
                        <h4 class="font-heading font-bold text-white uppercase tracking-widest text-sm mb-1">PACKAGE_SECURED</h4>
                        <p class="text-[10px] text-text-dim font-mono">Status: [{{ strtoupper($weeklyReport->status) }}]</p>
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection
