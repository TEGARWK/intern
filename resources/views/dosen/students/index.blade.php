@extends('layouts.app')

@section('content')
<div class="space-y-6 animate-system-boot">
    
    <!-- Header Protocol -->
    <div class="flex flex-col md:flex-row justify-between items-end gap-4 border-b border-white/10 pb-4 relative">
        <div class="absolute inset-0 bg-[linear-gradient(transparent_50%,rgba(0,168,255,0.02)_50%)] bg-[length:100%_4px] pointer-events-none mix-blend-screen -z-10"></div>
        
        <div>
            <h1 class="text-3xl font-heading font-bold text-white flex items-center gap-2">
                <span class="w-1.5 h-8 bg-system-blue shadow-[0_0_15px_#00A8FF]"></span>
                SUPERVISOR_COMMAND_NET
            </h1>
            <p class="text-xs text-text-dim font-heading uppercase tracking-widest mt-1">
                Assigned Operatives Roster // Sector: <span class="text-system-blue">{{ Auth::user()->batch->name ?? 'ALL_SECTORS' }}</span>
            </p>
        </div>

        <div class="flex flex-col sm:flex-row items-center gap-3 w-full md:w-auto">
            <!-- Search Access -->
            <form action="{{ route('dosen.students.index') }}" method="GET" class="relative group w-full sm:w-64">
                <input type="hidden" name="type" value="{{ $viewType }}">
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Search_Operative..." 
                       class="w-full bg-white/5 border border-white/10 rounded-lg py-2 pl-10 pr-4 text-xs font-mono text-white focus:outline-none focus:border-system-blue/50 focus:bg-white/10 transition-all">
                <svg class="absolute left-3 top-2.5 w-4 h-4 text-text-dim group-focus-within:text-system-blue transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </form>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="flex border-b border-white/5 mb-6">
        <a href="{{ route('dosen.students.index', ['type' => 'assigned']) }}" 
           class="px-6 py-3 text-[10px] uppercase font-black tracking-[0.2em] transition-all border-b-2 {{ $viewType === 'assigned' ? 'border-system-blue text-system-blue bg-system-blue/5' : 'border-transparent text-text-dim hover:text-white hover:bg-white/5' }}">
            My_Assigned_Students
        </a>
        <a href="{{ route('dosen.students.index', ['type' => 'all_batch']) }}" 
           class="px-6 py-3 text-[10px] uppercase font-black tracking-[0.2em] transition-all border-b-2 {{ $viewType === 'all_batch' ? 'border-system-blue text-system-blue bg-system-blue/5' : 'border-transparent text-text-dim hover:text-white hover:bg-white/5' }}">
            All_Batch_Operatives
        </a>
    </div>

    <!-- Student Table -->
    <div class="glass-panel rounded-2xl overflow-hidden relative">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white/5 border-b border-white/10 text-glow-blue">
                        <th class="p-4 text-xs uppercase font-bold text-text-dim tracking-widest w-2/5">Operative</th>
                        <th class="p-4 text-xs uppercase font-bold text-text-dim tracking-widest">Sector / Institution</th>
                        <th class="p-4 text-xs uppercase font-bold text-text-dim tracking-widest">Cohort (Batch)</th>
                        <th class="p-4 text-xs uppercase font-bold text-text-dim tracking-widest text-right">Access</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5 relative">
                    <!-- Scanline subtle -->
                    <div class="absolute inset-0 bg-[linear-gradient(transparent_50%,rgba(0,168,255,0.01)_50%)] bg-[length:100%_4px] pointer-events-none mix-blend-screen"></div>

                    @forelse ($students as $student)
                        <tr class="hover:bg-white/5 transition-colors group relative z-10">
                            <td class="p-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded border border-white/10 overflow-hidden bg-bg-deep shrink-0 flex items-center justify-center font-bold text-white/50">
                                        @if($student->photo_path)
                                            <img src="{{ asset('storage/' . $student->photo_path) }}" class="w-full h-full object-cover">
                                        @else
                                            {{ substr($student->full_name, 0, 1) }}
                                        @endif
                                    </div>
                                    <div class="flex flex-col min-w-0">
                                        <span class="text-sm font-bold text-white truncate group-hover:text-system-blue transition-colors">{{ $student->full_name }}</span>
                                        <span class="text-[10px] text-text-dim font-mono tracking-tighter">{{ $student->user->email ?? 'NO_COMM_LINK' }}</span>
                                    </div>
                                </div>
                            </td>
                            
                            <td class="p-4">
                                <span class="text-sm text-gray-300 font-mono">{{ $student->school_name }}</span>
                            </td>

                            <td class="p-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-system-blue/10 text-system-blue border border-system-blue/30">
                                    {{ $student->batch->name ?? 'UNASSIGNED' }}
                                </span>
                            </td>

                            <td class="p-4 text-right">
                                <a href="{{ route('dosen.students.show', $student->id) }}" 
                                   class="inline-flex items-center gap-2 px-3 py-1.5 bg-white/5 hover:bg-system-blue/20 rounded border border-white/10 hover:border-system-blue/50 text-text-dim hover:text-system-blue transition-all text-xs font-bold uppercase tracking-widest">
                                    Inspect_Logs
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-12 text-center relative z-10">
                                <div class="w-12 h-12 border border-white/10 rounded-full flex items-center justify-center mx-auto mb-4 opacity-20">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0a2 2 0 01-2 2H6a2 2 0 01-2-2m16 0l-8 4-8-4"></path></svg>
                                </div>
                                <p class="text-[10px] text-text-dim italic uppercase tracking-widest opacity-60">NO_OPERATIVES_ASSIGNED_TO_YOUR_ID</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($students->hasPages())
        <div class="p-4 bg-white/5 border border-white/10 rounded-xl">
            {{ $students->links() }}
        </div>
    @endif
</div>
@endsection