@extends('layouts.app')

@section('content')
<div class="space-y-8 animate-system-boot">
    <!-- Header -->
    <div class="border-b border-system-blue/30 pb-4">
        <h1 class="text-3xl font-heading font-bold text-white flex items-center gap-2">
            <span class="w-1.5 h-8 bg-system-danger"></span>
            SYSTEM CONFIGURATION
        </h1>
        <p class="text-sm text-text-dim font-heading uppercase tracking-widest mt-1">Global Parameters Setup</p>
    </div>

    @if(session('success'))
        <div class="bg-green-500/10 border border-green-500/30 text-green-500 p-4 rounded text-xs font-heading font-bold uppercase tracking-widest flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Settings Form -->
        <div class="glass-panel p-8 rounded-2xl relative overflow-hidden">
            <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6">
                @csrf
                
                <!-- Work Hours -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="text-[10px] font-heading font-bold uppercase text-text-dim tracking-widest">Start Time</label>
                        <input type="time" name="work_start_time" value="{{ $rule->work_start_time }}" class="w-full bg-bg-deep border border-white/10 rounded p-3 text-white focus:border-system-blue outline-none transition-all font-mono">
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-heading font-bold uppercase text-text-dim tracking-widest">End Time</label>
                        <input type="time" name="work_end_time" value="{{ $rule->work_end_time }}" class="w-full bg-bg-deep border border-white/10 rounded p-3 text-white focus:border-system-blue outline-none transition-all font-mono">
                    </div>
                </div>

                <!-- Tolerances -->
                <div class="grid grid-cols-2 gap-4">
                     <div class="space-y-2">
                        <label class="text-[10px] font-heading font-bold uppercase text-text-dim tracking-widest">Late Tolerance</label>
                        <div class="relative">
                            <input type="number" name="late_tolerance_minutes" value="{{ $rule->late_tolerance_minutes }}" class="w-full bg-bg-deep border border-white/10 rounded p-3 text-white focus:border-system-blue outline-none transition-all font-mono pl-10">
                            <span class="absolute left-3 top-3.5 text-text-dim text-xs">MIN</span>
                        </div>
                    </div>
                     <div class="space-y-2">
                        <label class="text-[10px] font-heading font-bold uppercase text-text-dim tracking-widest">Target Work Duration</label>
                         <div class="relative">
                            <input type="number" name="min_work_minutes" value="{{ $rule->min_work_minutes }}" class="w-full bg-bg-deep border border-white/10 rounded p-3 text-white focus:border-system-blue outline-none transition-all font-mono pl-10">
                            <span class="absolute left-3 top-3.5 text-text-dim text-xs">MIN</span>
                        </div>
                    </div>
                </div>

                <div class="pt-6 border-t border-white/5">
                    <button type="submit" class="w-full py-4 bg-system-danger text-white font-heading font-bold uppercase tracking-widest hover:bg-red-600 transition-all shadow-[0_0_20px_rgba(255,0,0,0.3)]">
                        UPDATE PROTOCOLS
                    </button>
                </div>
            </form>
        </div>

        <!-- Info Panel -->
        <div class="space-y-6">
            <div class="bg-system-blue/10 border border-system-blue/30 p-6 rounded-2xl">
                <h3 class="text-system-blue font-heading font-bold text-lg mb-2">Protocol Logic</h3>
                <ul class="space-y-3 text-xs text-text-dim">
                    <li class="flex gap-2">
                        <span class="text-system-blue">•</span>
                        <span>Check-in after <b>Start Time + Tolerance</b> will increase Penalty Score.</span>
                    </li>
                    <li class="flex gap-2">
                        <span class="text-system-blue">•</span>
                        <span>Total Work Duration includes active working time only (excluding Breaks).</span>
                    </li>
                    <li class="flex gap-2">
                        <span class="text-system-blue">•</span>
                        <span>If Duration < Target, XP Reward is reduced proportionally.</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
