@extends('layouts.app')

@section('content')
<style>
    /* 1. Efek Cahaya Mengalir (Energy Flow) */
    @keyframes energy-flow {
        0% { background-position: -200% 0; }
        100% { background-position: 200% 0; }
    }

    .xp-energy-line {
        height: 2px;
        width: 100%;
        margin-top: 4px;
        background-size: 200% 100%;
        animation: energy-flow 2s linear infinite;
        border-radius: 2px;
    }

    .line-green {
        background: linear-gradient(90deg, transparent, rgba(34, 197, 94, 0.6), transparent);
    }

    .line-red {
        background: linear-gradient(90deg, transparent, rgba(239, 68, 68, 0.6), transparent);
        animation-duration: 1.2s; /* Lebih cepat untuk kesan warning */
    }

    .line-blue {
        background: linear-gradient(90deg, transparent, rgba(0, 168, 255, 0.6), transparent);
    }

    /* 2. Efek Kerlap-kerlip (Sparkle) */
    @keyframes sparkle {
        0%, 100% { opacity: 1; filter: brightness(1) drop-shadow(0 0 5px currentColor); }
        50% { opacity: 0.7; filter: brightness(1.4) drop-shadow(0 0 12px currentColor); }
    }

    .animate-sparkle {
        animation: sparkle 1.8s infinite ease-in-out;
    }

    /* 3. Staggered List Animation */
    @keyframes list-slide-up {
        0% { opacity: 0; transform: translateY(20px); filter: blur(5px); }
        100% { opacity: 1; transform: translateY(0); filter: blur(0); }
    }

    .history-item {
        opacity: 0;
        animation: list-slide-up 0.5s ease-out forwards;
    }
</style>

<div class="space-y-6 pb-20">
    <div class="flex items-center justify-between border-b border-white/10 pb-4 animate-slide-in-right">
        <div>
            <h1 class="text-3xl font-heading font-bold text-white flex items-center gap-2">
                <span class="w-1.5 h-8 bg-system-gold shadow-[0_0_15px_#FFD700]"></span>
                <span data-typewriter>XP_HISTORY_LOG</span>
            </h1>
            <p class="text-xs text-text-dim font-heading uppercase tracking-[0.2em] mt-1 italic">
                <span data-typewriter>Accessing database record: {{ $intern->intern_code }}</span>
            </p>
        </div>
        <div class="text-right">
            <span class="block text-[10px] font-heading uppercase text-text-dim tracking-widest">Total Accumulation</span>
            <span class="text-2xl font-heading font-bold text-system-gold drop-shadow-[0_0_10px_rgba(255,215,0,0.5)] tabular-nums">{{ number_format($logs->sum('points')) }} XP</span>
        </div>
    </div>

    <div x-data="{ activeTab: '{{ request('tab', 'xp') }}' }" class="space-y-6">
        <div class="flex gap-2 p-1 bg-white/5 border border-white/10 rounded-xl w-full max-w-sm">
            <button @click="activeTab = 'xp'" :class="activeTab === 'xp' ? 'bg-system-gold text-bg-deep shadow-[0_0_15px_#FFD700]' : 'text-text-dim hover:text-white'" class="flex-1 py-2 text-[10px] font-black uppercase tracking-widest rounded-lg transition-all">
                XP_LOGS
            </button>
            <button @click="activeTab = 'wallet'" :class="activeTab === 'wallet' ? 'bg-system-blue text-bg-deep shadow-[0_0_15px_#00A8FF]' : 'text-text-dim hover:text-white'" class="flex-1 py-2 text-[10px] font-black uppercase tracking-widest rounded-lg transition-all">
                FINANCIAL_LOGS
            </button>
        </div>

        <div x-show="activeTab === 'xp'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
            <div class="glass-panel p-6 rounded-2xl bg-bg-deep/80 backdrop-blur-md border border-white/5 relative overflow-hidden">
                <div class="absolute inset-0 bg-grid-animate opacity-10 pointer-events-none"></div>
                
                <div class="space-y-3 relative z-10">
                    @forelse($logs as $index => $log)
                        <div class="history-item flex items-center justify-between p-4 bg-black/40 rounded-r-xl border-l-2 {{ $log->points > 0 ? 'border-green-500' : 'border-red-500' }} border-y border-r border-white/5 hover:bg-white/5 hover:scale-[1.01] transition-all group"
                             style="animation-delay: {{ $index * 0.05 }}s">
                            
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-lg flex items-center justify-center 
                                    {{ $log->points > 0 ? 'bg-green-500/10 text-green-500' : 'bg-red-500/10 text-red-500' }}">
                                    @if($log->source === 'manual_adjustment')
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                    @else
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <h4 class="text-xs font-bold font-heading text-white uppercase tracking-widest truncate group-hover:text-system-gold transition-colors">
                                        {{ str_replace('_', ' ', strtoupper($log->source)) }}
                                    </h4>
                                    <p class="text-[10px] text-text-dim font-mono italic">
                                        {{ $log->created_at->format('d M Y // H:i') }}
                                    </p>
                                </div>
                            </div>

                            <div class="text-right flex flex-col items-end min-w-[100px]">
                                <span class="text-base font-bold font-mono inline-block {{ $log->points > 0 ? 'text-green-500 animate-sparkle' : 'text-red-500' }}">
                                    {{ $log->points > 0 ? '+' : '' }}{{ number_format($log->points) }} XP
                                </span>
                                <div class="xp-energy-line {{ $log->points > 0 ? 'line-green' : 'line-red' }}"></div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12 border border-dashed border-white/10 rounded-xl">
                            <p class="text-[10px] text-text-dim italic uppercase tracking-widest">No XP Data Detected</p>
                        </div>
                    @endforelse
                </div>

                <div class="mt-8">
                    {{ $logs->appends(['wallet_page' => request('wallet_page'), 'tab' => 'xp'])->links('pagination::simple-tailwind') }}
                </div>
            </div>
        </div>

        <div x-show="activeTab === 'wallet'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" style="display: none;">
            <div class="glass-panel p-6 rounded-2xl bg-bg-deep/80 backdrop-blur-md border border-white/5 relative overflow-hidden">
                <div class="absolute inset-0 bg-grid-animate opacity-10 pointer-events-none"></div>

                <div class="space-y-3 relative z-10">
                    @forelse($walletTransactions as $index => $tx)
                        <div class="history-item flex items-center justify-between p-4 bg-black/40 rounded-r-xl border-l-2 {{ $tx->direction === 'credit' ? 'border-system-blue' : 'border-red-500' }} border-y border-r border-white/5 hover:bg-white/5 hover:scale-[1.01] transition-all group"
                             style="animation-delay: {{ $index * 0.05 }}s">
                            
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-lg flex items-center justify-center 
                                    {{ $tx->direction === 'credit' ? 'bg-system-blue/10 text-system-blue' : 'bg-red-500/10 text-red-500' }}">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <div class="min-w-0">
                                    <h4 class="text-xs font-bold font-heading text-white uppercase tracking-widest truncate group-hover:text-system-blue transition-colors">
                                        {{ $tx->description }}
                                    </h4>
                                    <p class="text-[9px] text-text-dim font-mono italic">{{ $tx->created_at->format('d M Y, H:i') }}</p>
                                </div>
                            </div>

                            <div class="text-right flex flex-col items-end min-w-[120px]">
                                <span class="text-base font-bold font-mono {{ $tx->direction === 'credit' ? 'text-system-blue animate-sparkle' : 'text-red-500' }}">
                                    {{ $tx->direction === 'credit' ? '+' : '-' }}Rp {{ number_format($tx->amount) }}
                                </span>
                                <div class="xp-energy-line {{ $tx->direction === 'credit' ? 'line-blue' : 'line-red' }}"></div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12 border border-dashed border-white/10 rounded-xl">
                            <p class="text-[10px] text-text-dim italic uppercase tracking-widest">No Financial Log Detected</p>
                        </div>
                    @endforelse
                </div>

                <div class="mt-8">
                    @if($walletTransactions instanceof \Illuminate\Pagination\LengthAwarePaginator)
                        {{ $walletTransactions->appends(['xp_page' => request('xp_page'), 'tab' => 'wallet'])->links('pagination::simple-tailwind') }}
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection