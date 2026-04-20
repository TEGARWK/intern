@extends('layouts.app')

@section('content')
<div class="space-y-6 animate-system-boot">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-end gap-4 border-b border-white/10 pb-4">
        <div>
            <h1 class="text-3xl font-heading font-bold text-white flex items-center gap-2">
                <span class="w-1.5 h-8 bg-secondary shadow-[0_0_15px_#9D00FF]"></span>
                ANGKATAN_COMMAND
            </h1>
            <p class="text-xs text-text-dim font-heading uppercase tracking-widest mt-1">Batch Serialization & Cohort Management</p>
        </div>
        
        <div class="flex gap-2">
            <a href="{{ route('admin.batches.create') }}" class="px-4 py-2 bg-secondary text-xs font-heading font-bold text-white rounded uppercase tracking-widest hover:shadow-[0_0_15px_#9D00FF] transition-all">
                + New Sector
            </a>
        </div>
    </div>

    <!-- Batch Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($batches as $batch)
            <div class="glass-panel p-6 rounded-2xl relative overflow-hidden group hover:border-secondary transition-all">
                <div class="flex justify-between items-start mb-6">
                    <div class="space-y-1">
                        <h3 class="text-lg font-heading font-bold text-white">{{ $batch->name }}</h3>
                        <span class="text-[10px] text-text-dim uppercase tracking-widest">Sector_ID: #{{ str_pad($batch->id, 3, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <form action="{{ route('admin.batches.toggle', $batch->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-2 py-1 rounded text-[8px] font-bold uppercase transition-all
                            {{ $batch->is_active ? 'bg-green-500/20 text-green-500 border border-green-500/30' : 'bg-red-500/20 text-red-500 border border-red-500/30 text-glow-red' }}">
                            {{ $batch->is_active ? 'OPERATIONAL' : 'OFFLINE' }}
                        </button>
                    </form>
                </div>

                <div class="flex items-center justify-between p-4 bg-white/5 rounded-xl border border-white/5 mb-6">
                    <div class="text-center flex-1">
                        <span class="block text-2xl font-heading font-bold text-white">{{ $batch->interns_count }}</span>
                        <span class="text-[8px] text-text-dim uppercase tracking-widest">Operatives</span>
                    </div>
                    <div class="h-8 w-px bg-white/10"></div>
                    <div class="text-center flex-1">
                        <span class="block text-2xl font-heading font-bold text-system-gold">LVL_1</span>
                        <span class="text-[8px] text-text-dim uppercase tracking-widest">Avg_Rank</span>
                    </div>
                </div>

                <div class="flex justify-end gap-2">
                    <a href="{{ route('admin.batches.edit', $batch->id) }}" class="p-2 bg-white/5 hover:bg-white/10 rounded border border-white/10 text-white/50 hover:text-white transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    </a>
                    
                    <form action="{{ route('admin.batches.destroy', $batch->id) }}" method="POST" onsubmit="return confirm('CRITICAL WARNING: This will permanently delete this batch, all its interns ({{ $batch->interns_count }}), their accounts, and ALL historical logs. This action is IRREVERSIBLE. Continue?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 bg-white/5 hover:bg-system-danger/20 rounded border border-white/10 text-white/50 hover:text-system-danger transition-all" title="Purge Sector">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </form>
                </div>
                
                <div class="absolute -right-4 -bottom-4 w-20 h-20 bg-secondary/5 blur-2xl rounded-full pointer-events-none"></div>
            </div>
        @empty
            <div class="col-span-full py-20 text-center glass-panel rounded-2xl">
                <p class="text-sm text-text-dim italic">NO_BATCH_SECTORS_INITIALIZED</p>
                <a href="{{ route('admin.batches.create') }}" class="mt-4 inline-block text-xs font-bold text-secondary uppercase hover:underline">Start_First_Sector</a>
            </div>
        @endforelse
    </div>
</div>
@endsection
