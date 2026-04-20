@extends('layouts.app')

@section('content')
<div class="space-y-6 animate-system-boot pb-20">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-end gap-4 border-b border-white/10 pb-4">
        <div>
            <h1 class="text-3xl font-heading font-bold text-white flex items-center gap-2">
                <span class="w-1.5 h-8 bg-system-blue shadow-[0_0_15px_#00A8FF]"></span>
                QUEST_BOARD
            </h1>
            <p class="text-xs text-text-dim font-heading uppercase tracking-widest mt-1">Operative Missions // Sector Directive</p>
        </div>
        
        <div class="flex gap-2">
            <a href="{{ route('admin.missions.create') }}" class="px-4 py-2 bg-system-blue text-xs font-heading font-bold text-white rounded uppercase tracking-widest hover:shadow-[0_0_15px_#00A8FF] transition-all">
                + Initialise Quest
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="glass-panel p-4 rounded-xl">
        <form action="{{ route('admin.missions.index') }}" method="GET" class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by Mission Title..." 
                    class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-2 text-sm text-white focus:border-system-blue outline-none transition-all">
            </div>
            <div class="w-full md:w-48">
                <select name="status" class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-2 text-sm text-white outline-none focus:border-system-blue transition-all">
                    <option value="">All Directives</option>
                    <option value="open" {{ request('status') == 'open' ? 'selected' : '' }}>Open</option>
                    <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
            </div>
            <button type="submit" class="px-6 py-2 bg-white/5 border border-white/10 rounded-lg text-xs font-bold text-white uppercase hover:bg-white/10 transition-all">
                Sync_Board
            </button>
        </form>
    </div>

    <!-- Missions Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($missions as $mission)
            <div class="glass-panel p-6 rounded-2xl relative overflow-hidden group hover:border-system-blue transition-all">
                <div class="flex justify-between items-start mb-4">
                    <div class="w-12 h-12 bg-bg-deep border border-white/10 rounded-xl flex items-center justify-center font-heading font-bold text-2xl 
                        {{ $mission->rank === 'S' ? 'text-system-gold text-shadow-gold' : ($mission->rank === 'A' ? 'text-system-danger' : 'text-system-blue') }}">
                        {{ $mission->rank }}
                    </div>
                    <span class="px-2 py-0.5 rounded text-[8px] font-bold uppercase 
                        {{ $mission->status === 'open' ? 'bg-green-500/10 text-green-500 border border-green-500/30' : 'bg-white/10 text-white/40 border border-white/10' }}">
                        {{ $mission->status }}
                    </div>
                </div>

                <h3 class="text-lg font-bold text-white mb-2 leading-tight uppercase group-hover:text-system-blue transition-colors">{{ $mission->title }}</h3>
                <p class="text-xs text-text-dim line-clamp-2 mb-6">{{ $mission->description }}</p>

                <div class="flex items-center justify-between p-3 bg-white/5 rounded-xl border border-white/5 mb-6">
                    <div class="text-center flex-1">
                        <span class="block text-sm font-bold text-white">{{ number_format($mission->xp_reward) }}</span>
                        <span class="text-[8px] text-text-dim uppercase tracking-widest">XP_Gain</span>
                    </div>
                    <div class="h-6 w-px bg-white/10"></div>
                    <div class="text-center flex-1">
                        <span class="block text-sm font-bold text-system-gold">Rp {{ number_format($mission->total_reward, 0, ',', '.') }}</span>
                        <span class="text-[8px] text-text-dim uppercase tracking-widest">Credits</span>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex flex-col">
                        <span class="text-[10px] text-text-dim uppercase font-bold tracking-tighter">Clears: {{ $mission->members_count }}</span>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.missions.show', $mission->id) }}" class="p-2 bg-white/5 hover:bg-white/10 rounded border border-white/10 text-white/50 hover:text-white transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        </a>
                        <a href="{{ route('admin.missions.edit', $mission->id) }}" class="p-2 bg-white/5 hover:bg-white/10 rounded border border-white/10 text-white/50 hover:text-white transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        </a>
                        <form action="{{ route('admin.missions.destroy', $mission->id) }}" method="POST" onsubmit="return confirm('// WARNING //\n\nDeleting this directive will purge all associated records, including operative logs and milestones.\n\nAre you sure you want to proceed?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 bg-white/5 hover:bg-system-danger/20 rounded border border-white/10 text-white/50 hover:text-system-danger transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-20 text-center glass-panel rounded-2xl">
                <p class="text-sm text-text-dim italic">NO_QUESTS_CURRENTLY_INITIALIZED</p>
                <a href="{{ route('admin.missions.create') }}" class="mt-4 inline-block text-xs font-bold text-system-blue uppercase hover:underline">Start_First_Quest</a>
            </div>
        @endforelse
    </div>
</div>
@endsection
