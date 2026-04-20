@extends('layouts.app')

@section('content')
<div class="space-y-6 animate-system-boot pb-20">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-end gap-4 border-b border-white/10 pb-4">
        <div>
            <h1 class="text-3xl font-heading font-bold text-white flex items-center gap-2">
                <span class="w-1.5 h-8 bg-white/20"></span>
                ALUMNI_ARCHIVE
            </h1>
            <p class="text-xs text-text-dim font-heading uppercase tracking-widest mt-1">Retired Operatives // Digital Hall of Fame</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="glass-panel p-4 rounded-xl">
        <form action="{{ route('admin.alumni.index') }}" method="GET" class="flex flex-wrap gap-4">
            <div class="flex-1 min-w-[200px]">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by Name or Code..." 
                    class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-2 text-xs text-white outline-none focus:border-white/30">
            </div>
            <div class="w-48">
                <select name="batch_id" class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-2 text-xs text-white outline-none focus:border-white/30">
                    <option value="">All Regions</option>
                    @foreach($batches as $batch)
                        <option value="{{ $batch->id }}" {{ request('batch_id') == $batch->id ? 'selected' : '' }}>{{ $batch->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="px-6 py-2 bg-white/5 border border-white/10 rounded-lg text-[10px] font-bold text-white uppercase hover:bg-white/10 transition-all">
                Access_Archive
            </button>
        </form>
    </div>

    <!-- Alumni List -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($alumni as $alum)
            <div class="glass-panel p-6 rounded-2xl relative overflow-hidden group hover:border-white/30 transition-all grayscale hover:grayscale-0">
                <div class="absolute top-0 right-0 p-4">
                    <span class="px-2 py-0.5 bg-white/10 text-white/40 text-[8px] font-bold rounded uppercase">VETERAN</span>
                </div>

                <div class="flex items-center gap-4 mb-6">
                    <div class="w-14 h-14 rounded-xl bg-bg-deep border border-white/10 flex items-center justify-center font-bold text-xl text-white/10 overflow-hidden">
                        @if($alum->photo_path)
                            <img src="{{ asset('storage/'.$alum->photo_path) }}" class="w-full h-full object-cover opacity-60 group-hover:opacity-100 transition-opacity">
                        @else
                            {{ substr($alum->user->name, 0, 1) }}
                        @endif
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-white leading-tight uppercase group-hover:text-glow transition-all">{{ $alum->user->name }}</h3>
                        <span class="text-[9px] text-text-dim font-mono tracking-tighter">{{ $alum->intern_code }}</span>
                    </div>
                </div>

                <div class="space-y-3 mb-6">
                    <div class="flex justify-between text-[9px] uppercase font-bold tracking-widest text-text-dim">
                        <span>Deployment_Sector</span>
                        <span class="text-white">{{ $alum->batch->name }}</span>
                    </div>
                    <div class="flex justify-between text-[9px] uppercase font-bold tracking-widest text-text-dim">
                        <span>Service_Duration</span>
                        <span class="text-white">{{ $alum->joined_at->diffInMonths($alum->updated_at) }} Months</span>
                    </div>
                </div>

                <div class="flex gap-2 pt-4 border-t border-white/5">
                    <a href="{{ route('admin.interns.show', $alum->id) }}" class="flex-1 py-2 bg-white/5 border border-white/10 text-center text-[10px] font-bold text-white uppercase rounded hover:bg-white/10 transition-all">
                        View_File
                    </a>
                    <a href="{{ route('admin.alumni.certificate', $alum->id) }}" class="flex-1 py-2 bg-white/10 border border-white/20 text-center text-[10px] font-bold text-white uppercase rounded hover:bg-white/20 transition-all">
                        Certificate
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full py-20 text-center glass-panel rounded-2xl">
                <p class="text-sm text-text-dim italic">ARCHIVE_IS_EMPTY // NO_VETERANS_LOGGED</p>
            </div>
        @endforelse
    </div>

    @if($alumni->hasPages())
        <div class="p-4 bg-white/5 rounded-xl border border-white/5">
            {{ $alumni->links() }}
        </div>
    @endif
</div>
@endsection
