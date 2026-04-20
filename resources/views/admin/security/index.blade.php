@extends('layouts.app')

@section('content')
<div class="space-y-6 animate-system-boot pb-20">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-end gap-4 border-b border-system-danger/30 pb-4">
        <div>
            <h1 class="text-3xl font-heading font-bold text-white flex items-center gap-2">
                <span class="w-1.5 h-8 bg-system-danger shadow-[0_0_15px_#E61E25]"></span>
                SECURITY_FIREWALL
            </h1>
            <p class="text-xs text-text-dim font-heading uppercase tracking-widest mt-1">Transmission Monitoring // OTP Analytics // Global Overwatch</p>
        </div>
        
        <form action="{{ route('admin.security.purge') }}" method="POST" onsubmit="return confirm('WARNING: ALL USERS WILL BE LOGGED OUT. PROCEED?')">
            @csrf
            <button type="submit" class="px-4 py-2 bg-system-danger text-xs font-heading font-bold text-white rounded uppercase tracking-widest hover:shadow-[0_0_15px_#E61E25] transition-all">
                Global_Session_Purge
            </button>
        </form>
    </div>

    <!-- Security KPI -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="glass-panel p-6 rounded-2xl border-l-4 border-l-system-blue">
            <span class="block text-[10px] uppercase font-bold text-text-dim mb-1">Active_Sessions</span>
            <span class="text-3xl font-heading font-bold text-white">{{ $activeSessions }}</span>
        </div>
        <div class="glass-panel p-6 rounded-2xl border-l-4 border-l-system-gold">
            <span class="block text-[10px] uppercase font-bold text-text-dim mb-1">OTP_24H_Load</span>
            <span class="text-3xl font-heading font-bold text-white">{{ $stats['total_24h'] }}</span>
        </div>
        <div class="glass-panel p-6 rounded-2xl border-l-4 border-l-green-500">
            <span class="block text-[10px] uppercase font-bold text-text-dim mb-1">Verified_Transmissions</span>
            <span class="text-3xl font-heading font-bold text-white">{{ $stats['success_rate'] }}</span>
        </div>
        <div class="glass-panel p-6 rounded-2xl border-l-4 border-l-system-danger">
            <span class="block text-[10px] uppercase font-bold text-text-dim mb-1">Denied_Attempts</span>
            <span class="text-3xl font-heading font-bold text-white">{{ $stats['failed_attempts'] }}</span>
        </div>
    </div>

    <!-- Transmission Log -->
    <div class="glass-panel rounded-2xl overflow-hidden">
        <div class="p-6 border-b border-white/10 bg-white/5">
            <h3 class="text-xs font-heading font-bold text-white uppercase tracking-widest">Live_Transmission_Feed (Recent 50)</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white/5 border-b border-white/10">
                        <th class="p-4 text-[10px] uppercase font-bold text-text-dim tracking-widest">Timestamp</th>
                        <th class="p-4 text-[10px] uppercase font-bold text-text-dim tracking-widest">Operative</th>
                        <th class="p-4 text-[10px] uppercase font-bold text-text-dim tracking-widest">Channel</th>
                        <th class="p-4 text-[10px] uppercase font-bold text-text-dim tracking-widest">Status</th>
                        <th class="p-4 text-[10px] uppercase font-bold text-text-dim tracking-widest text-right">Attempts</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($otps as $otp)
                        <tr class="hover:bg-white/5 transition-colors group">
                            <td class="p-4">
                                <span class="text-xs font-mono text-white">{{ $otp->created_at->format('H:i:s') }}</span>
                                <span class="block text-[8px] text-text-dim uppercase">{{ $otp->created_at->format('d M') }}</span>
                            </td>
                            <td class="p-4">
                                <div class="flex flex-col">
                                    <span class="text-sm font-bold text-white">{{ $otp->intern->user->name }}</span>
                                    <span class="text-[9px] text-text-dim font-mono">{{ $otp->intern->intern_code }}</span>
                                </div>
                            </td>
                            <td class="p-4">
                                <span class="px-2 py-0.5 rounded text-[8px] font-bold border uppercase
                                    {{ $otp->channel === 'telegram' ? 'bg-system-blue/10 text-system-blue border-system-blue/30' : 'bg-system-gold/10 text-system-gold border-system-gold/30' }}">
                                    {{ $otp->channel }}
                                </span>
                            </td>
                            <td class="p-4">
                                @if($otp->verified_at)
                                    <span class="text-[10px] text-green-500 font-bold uppercase tracking-widest">VERIFIED</span>
                                @elseif($otp->expired_at < now())
                                    <span class="text-[10px] text-text-dim font-bold uppercase tracking-widest">EXPIRED</span>
                                @else
                                    <span class="text-[10px] text-system-gold font-bold uppercase tracking-widest">PENDING</span>
                                @endif
                            </td>
                            <td class="p-4 text-right">
                                <span class="text-sm font-mono {{ $otp->attempts > 3 ? 'text-system-danger font-bold' : 'text-white' }}">
                                    {{ $otp->attempts }}/5
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-12 text-center text-sm text-text-dim italic">NO_SECURITY_EVENTS_DETECTED</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
