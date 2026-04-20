@extends('layouts.app')

@section('content')
<div class="space-y-6 animate-system-boot pb-20">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-end gap-4 border-b border-white/10 pb-4">
        <div>
            <h1 class="text-3xl font-heading font-bold text-white flex items-center gap-2">
                <span class="w-1.5 h-8 bg-system-blue shadow-[0_0_15px_#00A8FF]"></span>
                TRANSMISSION_ARCHIVE
            </h1>
            <p class="text-xs text-text-dim font-heading uppercase tracking-widest mt-1">System-Wide Forensic Logs // Action Audits</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="glass-panel p-4 rounded-xl">
        <form action="{{ route('admin.audit.index') }}" method="GET" class="flex flex-wrap gap-4">
            <div class="w-48">
                <select name="user_id" class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-2 text-xs text-white outline-none focus:border-system-blue">
                    <option value="">All Administrators</option>
                    @foreach($admins as $admin)
                        <option value="{{ $admin->id }}" {{ request('user_id') == $admin->id ? 'selected' : '' }}>{{ $admin->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex-1 min-w-[150px]">
                <input type="text" name="action" value="{{ request('action') }}" placeholder="Search Action..." 
                    class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-2 text-xs text-white outline-none focus:border-system-blue">
            </div>
            <div class="w-40">
                <input type="date" name="date" value="{{ request('date') }}"
                    class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-2 text-xs text-white outline-none focus:border-system-blue">
            </div>
            <button type="submit" class="px-6 py-2 bg-white/5 border border-white/10 rounded-lg text-[10px] font-bold text-white uppercase hover:bg-white/10 transition-all">
                Search_Archive
            </button>
        </form>
    </div>

    <!-- Audit Feed -->
    <div class="glass-panel rounded-2xl overflow-hidden">
        <div class="p-6 border-b border-white/10 bg-white/5 flex justify-between items-center">
            <h3 class="text-xs font-heading font-bold text-white uppercase tracking-widest">Forensic_Data_Stream</h3>
            <span class="text-[10px] text-text-dim uppercase tracking-tighter">Real-time Persistence Synchronized</span>
        </div>
        
        <div class="divide-y divide-white/5">
            @forelse($logs as $log)
                <div class="p-6 hover:bg-white/5 transition-all group relative overflow-hidden">
                    <div class="flex flex-col md:flex-row gap-6">
                        <!-- Timestamp -->
                        <div class="w-24 shrink-0 flex flex-col">
                            <span class="text-lg font-heading font-bold text-white leading-tight">{{ $log->created_at->format('H:i') }}</span>
                            <span class="text-[9px] text-text-dim uppercase font-bold tracking-widest">{{ $log->created_at->format('d M Y') }}</span>
                        </div>

                        <!-- Content -->
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <span class="px-2 py-0.5 bg-system-blue/10 text-system-blue border border-system-blue/30 rounded text-[9px] font-bold uppercase tracking-widest">
                                    {{ $log->action }}
                                </span>
                                <span class="text-sm font-bold text-white uppercase tracking-tight">
                                    {{ $log->user->name }}
                                </span>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="bg-black/20 p-3 rounded-lg border border-white/5">
                                    <span class="block text-[8px] uppercase text-text-dim mb-1 tracking-widest">Target_Meta</span>
                                    <span class="text-[10px] text-white font-mono truncate block">
                                        {{ $log->target_table }} #{{ $log->target_id ?: 'SYSTEM' }}
                                    </span>
                                </div>
                                <div class="bg-black/20 p-3 rounded-lg border border-white/5">
                                    <span class="block text-[8px] uppercase text-text-dim mb-1 tracking-widest">Origin_Address</span>
                                    <span class="text-[10px] text-white font-mono block">
                                        {{ $log->ip_address ?: 'INTERNAL_COMMAND_LINE' }}
                                    </span>
                                </div>
                            </div>

                            @if($log->metadata)
                                <div class="mt-4 p-4 bg-bg-deep rounded-xl border border-white/5 relative overflow-hidden">
                                     <span class="absolute top-0 right-0 p-2 text-[8px] font-bold text-white/5 uppercase select-none">DATA_PAYLOAD</span>
                                     <pre class="text-[10px] text-text-dim font-mono leading-relaxed overflow-x-auto">{{ json_encode($log->metadata, JSON_PRETTY_PRINT) }}</pre>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-20 text-center italic text-text-dim uppercase text-sm tracking-widest">
                    NO_ARCHIVED_TRANSMISSIONS_DETECTED
                </div>
            @endforelse
        </div>

        @if($logs->hasPages())
            <div class="p-6 border-t border-white/10 bg-white/5">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
