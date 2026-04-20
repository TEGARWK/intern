@extends('layouts.app')

@section('content')
<div class="space-y-6 animate-system-boot">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-end gap-4 border-b border-white/10 pb-4">
        <div>
            <h1 class="text-3xl font-heading font-bold text-white flex items-center gap-2">
                <span class="w-1.5 h-8 bg-system-gold shadow-[0_0_15px_#FFD700]"></span>
                OPERATIVE_DIRECTORY
            </h1>
            <p class="text-xs text-text-dim font-heading uppercase tracking-widest mt-1">Personnel Registry & Status Control</p>
        </div>
        
        <div class="flex gap-2">
            <a href="{{ route('admin.interns.create') }}" class="px-4 py-2 bg-system-gold text-xs font-heading font-bold text-bg-deep rounded uppercase tracking-widest hover:shadow-[0_0_15px_#FFD700] transition-all">
                + Enlist Hunter
            </a>
        </div>
    </div>

    <!-- Advanced Filters -->
    <div class="glass-panel p-4 rounded-xl">
        <form action="{{ route('admin.interns.index') }}" method="GET" class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by Code, Name, or Email..." 
                    class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-2 text-sm text-white focus:border-system-gold outline-none transition-all">
            </div>
            <div class="grid grid-cols-2 md:flex gap-4">
                <div class="w-full md:w-40">
                    <select name="batch_id" class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-2 text-sm text-white outline-none focus:border-system-gold transition-all">
                        <option value="">All Batches</option>
                        @foreach($batches as $batch)
                            <option value="{{ $batch->id }}" {{ request('batch_id') == $batch->id ? 'selected' : '' }}>{{ $batch->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="w-full md:w-40">
                    <select name="status" class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-2 text-sm text-white outline-none focus:border-system-gold transition-all">
                        <option value="">All Status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="alumni" {{ request('status') == 'alumni' ? 'selected' : '' }}>Alumni</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="px-6 py-2 bg-white/5 border border-white/10 rounded-lg text-xs font-bold text-white uppercase hover:bg-white/10 transition-all">
                Sync_Directory
            </button>
        </form>
    </div>

    <!-- Intern Table -->
    <div class="glass-panel rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white/5 border-b border-white/10 text-glow-gold">
                        <th class="p-4 text-xs uppercase font-bold text-text-dim tracking-widest">Operative</th>
                        <th class="p-4 text-xs uppercase font-bold text-text-dim tracking-widest">Rank/XP</th>
                        <th class="p-4 text-xs uppercase font-bold text-text-dim tracking-widest">Batch</th>
                        <th class="p-4 text-xs uppercase font-bold text-text-dim tracking-widest">Status</th>
                        <th class="p-4 text-xs uppercase font-bold text-text-dim tracking-widest text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($interns as $intern)
                        <tr class="hover:bg-white/5 transition-colors group">
                            <td class="p-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded border border-white/10 overflow-hidden bg-bg-deep shrink-0">
                                        @if($intern->photo_path)
                                            <img src="{{ asset('storage/'.$intern->photo_path) }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center font-bold text-white/10">?</div>
                                        @endif
                                    </div>
                                    <div class="flex flex-col min-w-0">
                                        <span class="text-sm font-bold text-white truncate">{{ $intern->full_name }}</span>
                                        <span class="text-[10px] text-text-dim font-mono tracking-tighter">{{ $intern->intern_code }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="p-4">
                                <div class="flex flex-col">
                                    <span class="text-sm font-heading font-bold text-system-gold">{{ number_format($intern->total_points) }} XP</span>
                                    <span class="text-[9px] text-text-dim uppercase tracking-widest">LEVEL_{{ floor(($intern->total_points ?? 0) / 1000) + 1 }}</span>
                                </div>
                            </td>
                            <td class="p-4">
                                <span class="text-xs text-white/70">{{ $intern->batch->name }}</span>
                            </td>
                            <td class="p-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase 
                                    {{ $intern->status === 'active' ? 'bg-green-500/10 text-green-500 border border-green-500/30' : 'bg-white/10 text-white/40 border border-white/10' }}">
                                    {{ $intern->status }}
                                </span>
                            </td>
                            <td class="p-4 text-right">
                                <div class="flex justify-end gap-2 opacity-60 group-hover:opacity-100 transition-opacity">
                                    <a href="{{ route('admin.interns.show', $intern->id) }}" class="p-2 bg-white/5 hover:bg-white/10 rounded border border-white/10 text-white" title="View Profile">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    </a>
                                    <a href="{{ route('admin.interns.id_card', $intern->id) }}" class="p-2 bg-white/5 hover:bg-system-blue/20 rounded border border-white/10 text-system-blue" title="Download ID Card">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                                    </a>
                                    @if($intern->status === 'active')
                                        <form action="{{ route('admin.interns.migrate', $intern->id) }}" method="POST" onsubmit="return confirm('Promote this operative to ALUMNI status?')">
                                            @csrf
                                            <button type="submit" class="p-2 bg-white/5 hover:bg-system-gold/20 rounded border border-white/10 text-system-gold" title="Promote to Alumni">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
                                            </button>
                                        </form>
                                    @endif
                                    <form action="{{ route('admin.interns.destroy', $intern->id) }}" method="POST" onsubmit="return confirm('DELETE this operative permanently? This cannot be undone!')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 bg-white/5 hover:bg-red-500/20 rounded border border-white/10 text-red-500" title="Delete Operative">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-sm text-text-dim italic">NO_OPERATIVES_ENROLLED_IN_THIS_SECTOR</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($interns->hasPages())
            <div class="p-4 bg-white/5 border-t border-white/10">
                {{ $interns->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
