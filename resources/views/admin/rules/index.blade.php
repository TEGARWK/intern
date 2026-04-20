@extends('layouts.app')

@section('content')
<div class="space-y-6 animate-system-boot pb-20">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-end gap-4 border-b border-white/10 pb-4">
        <div>
            <h1 class="text-3xl font-heading font-bold text-white flex items-center gap-2">
                <span class="w-1.5 h-8 bg-system-gold shadow-[0_0_15px_#FFD700]"></span>
                PROTOCOL_COMMANDS
            </h1>
            <p class="text-xs text-text-dim font-heading uppercase tracking-widest mt-1">System Rules // Boundary Calibration // Holomaps</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Attendance Rules -->
        <div class="space-y-6">
            <h2 class="text-xs font-heading font-bold text-white uppercase tracking-widest flex items-center gap-2">
                <svg class="w-4 h-4 text-system-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Timing_Protocols
            </h2>
            
            <div class="glass-panel p-8 rounded-2xl relative overflow-hidden">
                <form action="{{ route('admin.settings.protocols') }}" method="POST" class="space-y-6">
                    @csrf
                    <div class="grid grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest">Shift_Start</label>
                            <input type="time" name="work_start_time" value="{{ \Carbon\Carbon::parse($rule->work_start_time)->format('H:i') }}" required
                                class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
                        </div>
                        <div class="space-y-2">
                            <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest">Shift_End</label>
                            <input type="time" name="work_end_time" value="{{ \Carbon\Carbon::parse($rule->work_end_time)->format('H:i') }}" required
                                class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest">Late_Tolerance (Minutes)</label>
                        <input type="number" name="late_tolerance_minutes" value="{{ $rule->late_tolerance_minutes }}" required
                            class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
                    </div>

                    <h3 class="text-[10px] font-bold text-white uppercase tracking-widest mt-8 border-l-2 border-system-gold pl-2">Geofence_Parameters</h3>
                    
                    <div class="grid grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest">Latitude</label>
                            <input type="text" name="latitude" value="{{ $rule->latitude }}" placeholder="-6.2088"
                                class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
                        </div>
                        <div class="space-y-2">
                            <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest">Longitude</label>
                            <input type="text" name="longitude" value="{{ $rule->longitude }}" placeholder="106.8456"
                                class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest">Detection_Radius (Meters)</label>
                        <input type="number" name="radius_meters" value="{{ $rule->radius_meters }}" required
                            class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
                    </div>

                    <input type="hidden" name="min_work_minutes" value="{{ $rule->min_work_minutes }}">
                    <input type="hidden" name="early_leave_tolerance_minutes" value="{{ $rule->early_leave_tolerance_minutes }}">

                    <div class="pt-4">
                        <button type="submit" class="w-full py-4 bg-system-gold text-sm font-heading font-bold text-bg-deep uppercase tracking-widest rounded-xl hover:shadow-[0_0_20px_#FFD700] transition-all">
                            SYNC_PROTOCOLS
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Holiday Calendar -->
        <div class="space-y-6">
            <h2 class="text-xs font-heading font-bold text-white uppercase tracking-widest flex items-center gap-2">
                <svg class="w-4 h-4 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002-2z"></path></svg>
                Temporal_Anomalies (Holidays)
            </h2>

            <div class="glass-panel p-6 rounded-2xl">
                <form action="{{ route('admin.settings.holidays') }}" method="POST" class="flex gap-4 mb-8">
                    @csrf
                    <div class="flex-1 space-y-2">
                        <input type="text" name="name" required placeholder="Event Name (e.g. Eid al-Fitr)"
                            class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-2 text-xs text-white focus:border-secondary outline-none transition-all">
                        <input type="date" name="date" required
                            class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-2 text-xs text-white focus:border-secondary outline-none transition-all">
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="px-6 py-full bg-secondary text-[10px] font-bold text-white uppercase tracking-widest rounded-lg hover:shadow-[0_0_15px_#9D00FF] transition-all h-full">
                            ENLIST
                        </button>
                    </div>
                </form>

                <div class="space-y-4 max-h-[400px] overflow-y-auto pr-2 custom-scrollbar">
                    @forelse($holidays as $holiday)
                        <div class="flex items-center justify-between p-4 bg-white/5 rounded-xl border border-white/5 group">
                            <div class="flex flex-col">
                                <span class="text-xs font-bold text-white uppercase">{{ $holiday->name }}</span>
                                <span class="text-[10px] text-text-dim font-mono">{{ $holiday->date->format('d F Y') }}</span>
                            </div>
                            <form action="{{ route('admin.settings.holidays.destroy', $holiday->id) }}" method="POST" onsubmit="return confirm('DANGER: This will restore normal attendance for this date. Proceed?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-text-dim hover:text-system-danger transition-colors opacity-0 group-hover:opacity-100">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </div>
                    @empty
                        <p class="py-8 text-center text-xs text-text-dim italic uppercase">No_Temporal_Anomalies_Logged</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
