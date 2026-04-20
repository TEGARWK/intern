@extends('layouts.app')

@section('content')
<div class="space-y-6 animate-system-boot">

    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-end gap-4 border-b border-white/10 pb-4">
        <div>
            <h1 class="text-3xl font-heading font-bold text-white flex items-center gap-2">
                <span class="w-1.5 h-8 bg-system-gold shadow-[0_0_15px_#FFD700]"></span>
                INSTITUTION_DATABASE
            </h1>
            <p class="text-xs text-text-dim font-heading uppercase tracking-widest mt-1">Registry of Partner Universities & Institutions</p>
        </div>
        
        <div class="flex gap-2">
            <a href="{{ route('admin.universities.create') }}" class="px-4 py-2 bg-system-gold text-xs font-heading font-bold text-bg-deep rounded uppercase tracking-widest hover:shadow-[0_0_15px_#FFD700] transition-all">
                + Add Institution
            </a>
        </div>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="px-4 py-3 rounded-lg bg-green-500/10 border border-green-500/30 text-green-400 text-sm">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="px-4 py-3 rounded-lg bg-red-500/10 border border-red-500/30 text-red-400 text-sm">
            {{ session('error') }}
        </div>
    @endif

    <!-- Advanced Filters -->
    <div class="glass-panel p-4 rounded-xl">
        <form action="{{ route('admin.universities.index') }}" method="GET" class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by Institution Name or City..." 
                    class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-2 text-sm text-white focus:border-system-gold outline-none transition-all">
            </div>
            <div class="w-full md:w-48">
                <select name="type" class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-2 text-sm text-white outline-none focus:border-system-gold transition-all">
                    <option value="">All Types</option>
                    @foreach($types as $key => $label)
                        <option value="{{ $key }}" {{ request('type') == $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="px-6 py-2 bg-white/5 border border-white/10 rounded-lg text-xs font-bold text-white uppercase hover:bg-white/10 transition-all font-heading tracking-widest">
                Sync_Database
            </button>
            @if(request('search') || request('type'))
                <a href="{{ route('admin.universities.index') }}" class="px-4 py-2 flex items-center justify-center text-xs text-text-dim hover:text-white transition-colors uppercase font-heading tracking-widest border border-white/5 rounded-lg">
                    Reset
                </a>
            @endif
        </form>
    </div>

    {{-- Table --}}
    <div class="glass-panel rounded-2xl border border-white/5 overflow-x-auto">
        <table class="w-full text-sm min-w-[800px]">
            <thead>
                <tr class="bg-white/5 border-b border-white/10 text-glow-gold">
                    <th class="text-left px-6 py-4 text-xs uppercase font-bold text-text-dim tracking-widest">Institution_Matrix</th>
                    <th class="text-left px-6 py-4 text-xs uppercase font-bold text-text-dim tracking-widest">Type</th>
                    <th class="text-left px-6 py-4 text-xs uppercase font-bold text-text-dim tracking-widest">Sector_City</th>
                    <th class="text-center px-6 py-4 text-xs uppercase font-bold text-text-dim tracking-widest">Total_Interns</th>
                    <th class="text-right px-6 py-4 text-xs uppercase font-bold text-text-dim tracking-widest">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse($universities as $university)
                    <tr class="hover:bg-white/[0.03] transition-colors group">
                        <td class="p-4">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded border border-white/10 flex items-center justify-center bg-bg-deep shrink-0 font-heading font-black text-white/10 text-xs">
                                    UNIV
                                </div>
                                <div class="flex flex-col min-w-0">
                                    <span class="text-sm font-bold text-white flex items-center gap-2">
                                        {{ $university->name }}
                                        <div class="w-1.5 h-1.5 rounded-full {{ $university->interns_count > 0 ? 'bg-green-500 shadow-[0_0_5px_#22c55e]' : 'bg-white/10' }}"></div>
                                    </span>
                                    <span class="text-[10px] text-text-dim font-mono tracking-tighter uppercase">ID_{{ str_pad($university->id, 4, '0', STR_PAD_LEFT) }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="p-4">
                            <span class="px-2.5 py-1 rounded text-[10px] font-heading font-bold uppercase tracking-widest border
                                {{ in_array($university->type, ['universitas','institut','sekolah tinggi','politeknik','akademi'])
                                    ? 'bg-system-blue/10 border-system-blue/30 text-system-blue'
                                    : 'bg-system-gold/10 border-system-gold/30 text-system-gold' }}">
                                {{ ucfirst($university->type) }}
                            </span>
                        </td>
                        <td class="p-4 text-text-dim font-mono text-xs">
                            {{ $university->city ?? 'Unknown_Location' }}
                        </td>
                        <td class="p-4 text-center">
                            <div class="inline-flex flex-col items-center justify-center">
                                <span class="text-sm font-heading font-bold text-white">{{ $university->interns_count }}</span>
                                <span class="text-[9px] text-text-dim uppercase tracking-widest">HUNTERS</span>
                            </div>
                        </td>
                        <td class="p-4 text-right">
                            <div class="flex items-center justify-end gap-2 opacity-60 group-hover:opacity-100 transition-opacity">
                                <a href="{{ route('admin.universities.edit', $university->id) }}"
                                   class="p-2 bg-white/5 hover:bg-system-blue/20 rounded border border-white/10 text-system-blue transition-all" title="Edit Matrix">
                                   <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>
                                @if($university->interns_count === 0)
                                    <form method="POST" action="{{ route('admin.universities.destroy', $university->id) }}"
                                          onsubmit="return confirm('Purge institution {{ addslashes($university->name) }} from system database?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="p-2 bg-white/5 hover:bg-red-500/20 rounded border border-white/10 text-red-500 transition-all" title="Purge Record">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                @else
                                    <span class="p-2 bg-white/5 border border-white/5 text-white/10 rounded cursor-not-allowed" title="Protected: Interns Detected">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                    </span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center justify-center text-text-dim/50">
                                <svg class="w-12 h-12 mb-4 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                <p class="font-heading uppercase tracking-widest text-xs">DATABASE_KOSONG</p>
                                <p class="text-[10px] font-mono mt-1">Belum ada institusi pendidikan yang terdaftar di sistem.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($universities->hasPages())
        <div class="mt-4">
            {{ $universities->links() }}
        </div>
    @endif

</div>
@endsection
